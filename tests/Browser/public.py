"""Run after npm run build. Uses only disposable SQLite and synthetic identities."""
import os
from pathlib import Path
import secrets
import socket
import subprocess
import sys
import tempfile
import time

from playwright.sync_api import sync_playwright


def run(engine, directory):
    with socket.socket() as sock:
        sock.bind(('127.0.0.1', 0))
        port = sock.getsockname()[1]
    origin = f'http://127.0.0.1:{port}'
    db = directory / 'local.sqlite'
    db.touch()
    env = dict(os.environ, APP_ENV='local', APP_DEBUG='false', APP_URL=origin,
               APP_CONFIG_CACHE=str(directory / 'config.php'), DB_CONNECTION='sqlite',
               DB_DATABASE=str(db), DB_URL='', SESSION_DRIVER='database',
               CACHE_STORE='array', MAIL_MAILER='array', PUBLIC_REGISTRATION='false',
               RECAPTCHA_SITE_KEY='', RECAPTCHA_SECRET_KEY='', SESSION_SECURE_COOKIE='false')
    subprocess.run(['php', 'artisan', 'migrate'], env=env, check=True, stdout=subprocess.DEVNULL)
    server = subprocess.Popen(['php', '-S', f'127.0.0.1:{port}',
                               '../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php'],
                              cwd='public', env=env, stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
    try:
        with sync_playwright() as pw:
            launcher = getattr(pw, engine)
            browser = launcher.launch(executable_path=os.getenv('BROWSER_PATH', launcher.executable_path))
            print(engine, browser.version, flush=True)
            page = browser.new_page()
            page.set_default_timeout(5000)
            errors = []
            page.expose_function("recordCspViolation", lambda directive: errors.append(("CSP", directive)))
            page.add_init_script("""
                window.addEventListener("securitypolicyviolation", event =>
                    window.recordCspViolation(event.violatedDirective));
            """)
            page.on('pageerror', lambda e: errors.append(str(e)))
            page.on('console', lambda m: errors.append(m.text) if m.type == 'error' and '404' not in m.text else None)
            page.on('response', lambda r: errors.append(r.url) if r.status>=400 and r.url not in [origin+'/register',origin+'/missing'] else None)
            page.on('requestfailed', lambda r: errors.append(r.url))
            page.route('https://www.youtube-nocookie.com/**', lambda r: r.fulfill(body='Synthetic player',content_type='text/html'))
            widths = [320,375,768,1024,1440]
            output = Path(os.getenv('SHOTS', str(directory))) / engine
            output.mkdir(exist_ok=True,parents=True)

            def check(path, name, width, expected=200):
                page.set_viewport_size({'width':width,'height':850})
                response=page.goto(origin+path)
                assert response.status==expected,(path,response.status)
                page.wait_for_timeout(260)
                actual=page.evaluate('document.documentElement.scrollWidth')
                assert page.evaluate('Array.from(document.images).every(img => img.complete && img.naturalWidth > 0)'), (name,width,'broken image')
                if actual>width:
                    errors.append((name,width,actual))
                if engine=='chromium' and (name=='catalogue' or width==375):
                    page.screenshot(path=output/f'{name}-{width}.png', full_page=True)
                if expected==200:
                    page.keyboard.press('Tab')
                    assert page.evaluate("document.activeElement.matches(':focus-visible')"), (name,width,'keyboard')
            for w in widths:
                check('/','empty',w)
                assert page.locator('h1').inner_text()=='Application catalogue'
            password=secrets.token_urlsafe(24)
            subprocess.run(['php','-r',r"""
                require 'vendor/autoload.php';
                $app=require 'bootstrap/app.php';
                $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
                $rows=require 'tests/Database/fixtures.php';
                $rows['users'][0]['password']=password_hash(trim(fgets(STDIN)), PASSWORD_DEFAULT);
                foreach ($rows as $table=>$records) foreach ($records as $record) DB::table($table)->insert($record);
            """],input=password,text=True,env=env,check=True)
            for w in widths:
                check('/','catalogue',w)
                for text in ['Demo description','RM 15.00','Website pending verification']:
                    assert page.get_by_text(text,exact=True).first.is_visible(),text
                assert page.locator('a[href*="unapproved.invalid"]').count()==0
                page.locator('.yearlyBtn').first.click()
                assert '150.00' in page.locator('.price-value').first.inner_text()
                assert page.get_by_role('link',name='About',exact=True).get_attribute('href')=='/page/about'
                for path in ['/', '/demo/videos']:
                    if path!='/':
                        check(path,'videos',w)
                    page.locator('[data-tutorial]').first.focus()
                    page.keyboard.press('Enter')
                    page.locator('dialog[open] iframe').wait_for()
                    page.frame_locator('dialog iframe').get_by_text('Synthetic player').wait_for()
                    if engine=='chromium' and w==375 and path=='/demo/videos':
                        page.screenshot(path=output/'modal-375.png')
                    page.keyboard.press('Escape')
                    page.locator('dialog[open]').wait_for(state='detached')
                check('/page/about','page',w)
                assert page.get_by_text('About our demo').is_visible()
                check('/contact-us','contact',w)
                page.get_by_label('Your Name').fill('Demo')
                check('/register','register',w,404)
                check('/missing','error',w,404)
                check('/login','login',w)
                print('checked',w,errors,flush=True)
            page.locator('#email').fill('member@example.test')
            page.locator('#password').fill(password)
            page.locator('button[type=submit]').click()
            page.wait_for_url(origin+'/profile')
            for w in widths:
                check('/profile','profile',w)
                assert page.locator('#email').input_value()=='member@example.test'
            browser.close()
            assert not errors, errors
    finally:
        server.terminate()
        server.wait(timeout=5)


with tempfile.TemporaryDirectory() as tmp:
    run(sys.argv[1], Path(tmp))
