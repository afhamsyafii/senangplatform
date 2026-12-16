"""Development identity journey. All delivered links stay inside a disposable directory."""
import base64
import hashlib
import hmac
import os
from pathlib import Path
import secrets
import socket
import struct
import subprocess
import sys
import tempfile
import time
from playwright.sync_api import sync_playwright


def otp(key):
    counter = struct.pack('>Q', int(time.time()) // 30)
    digest = hmac.digest(base64.b32decode(key), counter, hashlib.sha1)
    start = digest[-1] & 15
    return f'{(int.from_bytes(digest[start:start+4],"big") & 0x7fffffff) % 1000000:06d}'


def run(engine, directory):
    with socket.socket() as sock:
        sock.bind(('127.0.0.1', 0))
        port = sock.getsockname()[1]
    origin = f'http://127.0.0.1:{port}'
    db = directory / 'local.sqlite'
    db.touch()
    link = directory / 'link'
    router = directory / 'server.php'
    router.write_text(r"""<?php
    if(is_file(getcwd().parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH)))return false;
    require '../vendor/autoload.php';
    $app=require '../bootstrap/app.php';
    $app->booted(function(){
        Illuminate\Support\Facades\Event::listen(Illuminate\Notifications\Events\NotificationSent::class,function($event){
            $url=$event->notification->toMail($event->notifiable)->actionUrl;
            if($url)file_put_contents(getenv('MOCK_INBOX'),$url);
        });
    });
    $app->handleRequest(Illuminate\Http\Request::capture());
    """)
    env = dict(os.environ, APP_ENV='local', APP_DEBUG='false', APP_URL=origin,
               APP_KEY='base64:'+base64.b64encode(secrets.token_bytes(32)).decode(),
               APP_CONFIG_CACHE=str(directory / 'config.php'), DB_CONNECTION='sqlite',
               DB_DATABASE=str(db), DB_URL='', SESSION_DRIVER='database',
               CACHE_STORE='database', MAIL_MAILER='array', PUBLIC_REGISTRATION='true',
               REGISTRATION_READY='true', REGISTRATION_TERMS_VERSION='development-fixture',
               MOCK_INBOX=str(link), SESSION_SECURE_COOKIE='false')
    subprocess.run(['php', 'artisan', 'migrate'], env=env, check=True, stdout=subprocess.DEVNULL)
    server = subprocess.Popen(['php','-S',f'127.0.0.1:{port}',str(router)],cwd='public',
                              env=env,stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL)
    try:
        with sync_playwright() as pw:
            launcher = getattr(pw, engine)
            browser = launcher.launch(executable_path=os.getenv('BROWSER_PATH', launcher.executable_path))
            print(engine, browser.version)
            page = browser.new_page()
            page.set_default_timeout(5500)
            errors = []
            page.expose_function('csp',lambda d: errors.append(d))
            page.add_init_script("addEventListener('securitypolicyviolation', e=>window.csp(e.violatedDirective))")
            page.on('pageerror',lambda e: errors.append(type(e).__name__))
            page.on('response',lambda r: errors.append(r.status) if r.status>=400 and r.status!=403 else None)
            page.on('requestfailed',lambda r: errors.append(r.resource_type))
            output=Path(os.getenv('SHOTS',str(directory))) / engine
            output.mkdir(parents=True,exist_ok=True)

            def check(name, capture=True):
                print(name,flush=True)
                page.locator('h1').first.wait_for()
                page.evaluate('document.fonts.ready')
                for w in (320,375,768,1024,1440):
                    page.set_viewport_size(dict(width=w,height=900))
                    assert page.evaluate('document.documentElement.scrollWidth')<=w, (name,w)
                    assert page.evaluate('Array.from(document.images).every(i=>i.complete && i.naturalWidth)')
                    if capture and engine=='chromium' and w in (375,1440):
                        page.screenshot(path=output/f'{name}-{w}.png',full_page=True)
                if engine=='chromium' and os.getenv('AXE_PATH'):
                    page.evaluate(Path(os.environ['AXE_PATH']).read_text()+'\n;void 0')
                    issues=page.evaluate("""async()=> (await axe.run(document,{
                        runOnly:{type:'tag',values:['wcag2a','wcag2aa','wcag21a','wcag21aa','wcag22aa']}
                    })).violations.map(v=>[v.id,v.nodes[0].target])""")
                    if issues:
                        print('axe',name,issues)
                        errors.append((name,issues))

            def field(name, value):
                page.locator(f'input[name="{name}"]:visible').fill(value)

            def click(label):
                with page.expect_navigation(wait_until='load'):
                    page.get_by_role('button',name=label,exact=True).click()

            def inbox(fragment):
                dest=link.read_text()
                assert dest.startswith(origin+fragment)
                assert page.goto(dest).status==200

            password=secrets.token_urlsafe(25)
            email='demo@example.test'
            page.goto(origin+'/register')
            check('registration')
            page.keyboard.press('Tab')
            assert page.evaluate("document.activeElement.matches(':focus-visible')")
            field('name','Example Member')
            field('email',email)
            field('password','short')
            field('password_confirmation','short')
            page.check('[name=terms]')
            click('Create account')
            page.locator('[role=alert]').wait_for()
            check('validation')
            field('password',password)
            field('password_confirmation',password)
            page.check('[name=terms]')
            click('Create account')
            check('acknowledgement')
            field('email',email)
            field('password',password)
            click('Sign in')
            page.goto(origin+'/verify-email')
            check('verification')
            inbox('/verify-email/')
            assert page.url==origin+'/hub'
            page.goto(origin+'/profile')
            check('profile')
            assert page.goto(origin+'/admin/dashboard').status==403
            check('denied')
            page.goto(origin+'/profile')
            email='updated@example.test'
            field('email',email)
            field('current_password',password)
            click('Save changes')
            check('pending')
            inbox('/profile/email/')
            check('email-confirmation')
            field('password',password)
            click('Confirm email change')
            assert page.locator('#email').input_value()==email
            page.goto(origin+'/security')
            other=browser.new_page()
            other.goto(origin+'/login')
            other.fill('#email', email)
            other.fill('#password',password)
            with other.expect_navigation(wait_until='load'):
                other.locator('button[type=submit]').click()
            page.reload()
            check('sessions')
            page.goto(origin+'/confirm-password')
            field('password',password)
            click('Confirm password')
            page.goto(origin+'/security')
            click('Revoke session')
            other.goto(origin+'/profile')
            assert other.url==origin+'/login'
            other.close()
            page.goto(origin+'/confirm-password')
            check('confirmation')
            field('password',password)
            click('Confirm password')
            page.goto(origin+'/security/setup')
            check('setup',False)
            secret=page.locator('code').inner_text()
            field('password',password)
            field('code',otp(secret))
            click('Enable two-step sign in')
            check('codes',False)
            assert page.locator('code').count()==10
            recovery=page.locator('code').first.inner_text()
            click('Sign out')
            page.goto(origin+'/forgot-password')
            check('forgot')
            field('email',email)
            click('Send reset link')
            inbox('/reset-password/')
            check('reset',False)
            password=secrets.token_urlsafe(24)
            field('password',password)
            field('password_confirmation',password)
            click('Reset password')
            check('login')
            field('email',email)
            field('password',password)
            click('Sign in')
            check('challenge')
            field('code',recovery)
            click('Continue')
            assert page.url==origin+'/hub'
            page.goto(origin+'/profile')
            page.get_by_text('Request account deletion',exact=True).click()
            check('deletion')
            page.check('[name=confirmation]')
            field('password',password)
            click('Request deletion')
            check('restricted')
            field('password',password)
            click('Cancel deletion request')
            page.goto(origin+'/security')
            page.get_by_text('Authenticator enabled.',exact=False).wait_for()
            check('enrolled')
            browser.close()
            assert not errors,errors
    finally:
        server.terminate()
        server.wait(timeout=5)


with tempfile.TemporaryDirectory() as tmp:
    run(sys.argv[1],Path(tmp))
