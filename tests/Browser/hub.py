"""Run after npm run build. Uses only disposable SQLite and synthetic identities."""
import os
import sqlite3
import base64
from pathlib import Path
import secrets
import socket
import subprocess
import sys
import tempfile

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
               APP_KEY='base64:'+base64.b64encode(secrets.token_bytes(32)).decode(),
               SESSION_ENCRYPT='true', CACHE_STORE='database', MAIL_MAILER='array', PUBLIC_REGISTRATION='false',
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
            page.set_default_timeout(9000)
            page.emulate_media(reduced_motion='reduce')
            password = secrets.token_urlsafe(32)
            subprocess.run(['php','-r',"""
                require 'vendor/autoload.php';
                $app=require 'bootstrap/app.php';
                $app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap();
                App\\Models\\User::factory()->create(['name'=>'Aina Malik','email'=>'member@example.test',
                    'password'=>stream_get_contents(STDIN)]);
            """], input=password.encode(), env=env, check=True)
            errors = []
            page.expose_function('recordViolation', lambda d: errors.append(('CSP', d)))
            page.add_init_script("addEventListener('securitypolicyviolation',e=>recordViolation(e.violatedDirective))")
            page.on('pageerror', lambda e: errors.append(str(e)))
            page.on('requestfailed', lambda r: errors.append(r.url))
            page.on('response', lambda r: errors.append(r.url) if r.status>=400 and r.status!=403 else None)
            output = Path(os.getenv('SHOTS', str(directory))) / engine
            output.mkdir(exist_ok=True, parents=True)

            def check(name, widths=(320,375,768,1024,1440)):
                print(name)
                for w in widths:
                    page.set_viewport_size(dict(width=w,height=900))
                    page.evaluate('document.fonts.ready')
                    assert page.evaluate('document.documentElement.scrollWidth<=innerWidth'),(name,w)
                    assert page.evaluate('Array.from(document.images).every(i=>i.complete && i.naturalWidth)')
                    if engine=='chromium' and w in (375,1440):
                        page.screenshot(path=output/f'{name}-{w}.png',full_page=True)
                        if os.getenv('AXE_PATH'):
                            page.evaluate(Path(os.environ['AXE_PATH']).read_text()+'\n;void 0')
                            issues=page.evaluate("""async()=> (await axe.run(document,{
                                runOnly:{type:'tag',values:['wcag2a','wcag2aa','wcag21a','wcag21aa','wcag22aa']}
                            })).violations.map(v=>[v.id,v.nodes[0].target])""")
                            if issues:
                                print(name,w,issues)
                                errors.append((name,w,issues))

            def click(selector):
                with page.expect_navigation():
                    page.click(selector)

            def login():
                page.goto(origin+'/login')
                page.fill('#email','member@example.test')
                page.fill('#password',password)
                click('button:text-is("Sign in")')
                assert page.url==origin+'/hub',page.url

            login()
            check('empty')
            with sqlite3.connect(db) as connection:
                connection.executemany('INSERT INTO solutions(name,slug,category,overview) VALUES (?,?,?,?)',[
                    ('Ledger Mate','ledger','Finance','Organise invoices, record expenses and review cash flow in one place.'),
                    ('Classroom Atlas','atlas','Education','Plan lessons, share resources and follow your students’ progress.'),
                    ('Team Canvas','team','Productivity','Bring tasks, project notes and shared deadlines together for your team.'),
                    ('Book Stack','books','Education','Catalogue your reading list and keep track of borrowed books.')])
                connection.execute("UPDATE solutions SET solution_content='<p>Create lesson plans and organise materials by class.</p>' WHERE id=2")
                connection.execute("INSERT INTO solution_features(solution_id,feature_name) VALUES(2,'Lesson planner')")
                connection.execute("INSERT INTO pricing_plans(solution_id,plan_name,monthly_price,yearly_price) VALUES(2,'Standard',15,150)")
            page.reload()
            page.keyboard.press('Tab')
            assert page.evaluate("document.activeElement.matches('.skip') && getComputedStyle(document.activeElement).outlineStyle!='none'")
            check('before')
            page.set_viewport_size(dict(width=375,height=900))
            page.click('.drawer-toggle')
            check('navigation',(320,375,768))
            page.keyboard.press('Escape')
            assert page.evaluate("document.activeElement.matches('.drawer-toggle') && !document.querySelector('#hub-nav.open')")
            click('button:text-is("Skip for now")')
            click('a:has-text("Resume setup")')
            check('onboarding')
            page.select_option('[name=purpose]','learning')
            page.select_option('[name=industry]','education')
            page.check('[value=training]')
            click('button:text-is("Complete setup")')
            check('after')
            click('#hub-nav a:text-is("Preferences")')
            assert page.is_checked('[value=training]')
            check('preferences')
            page.click('[data-clear]')
            click('button:text-is("Save preferences")')
            assert not page.is_checked('[value=training]')
            click('#hub-nav a:text-is("Applications")')
            check('directory')
            page.fill('[name=q]','Atlas')
            page.select_option('[name=category]','Education')
            click('.filters button')
            assert page.locator('.app-tile').count()==1
            check('filtered')
            click('.app-tile a')
            check('details')
            click('#hub-nav a:text-is("Discover")')
            check('discover')
            page.click('.member summary')
            check('account-menu')
            click('.member a:text-is("Account settings")')
            check('settings')
            for path in ('profile','security'):
                click(f'main a[href$="/{path}"] >> nth=0')
                assert page.url==origin+'/'+path
                page.goto(origin+'/hub/settings')
            assert page.goto(origin+'/admin/dashboard').status==403
            check('denied')
            page.goto(origin+'/hub')
            page.click('.member summary')
            click('.member button')
            page.goto(origin+'/hub')
            assert page.url==origin+'/login'
            login()
            with sqlite3.connect(db) as connection:
                connection.execute('DELETE FROM identity_sessions')
            page.goto(origin+'/hub')
            assert page.url==origin+'/login'
            assert not errors, errors
            browser.close()
            print('PASS')
    finally:
        server.terminate()
        server.wait()


if __name__ == '__main__':
    with tempfile.TemporaryDirectory() as directory:
        run(sys.argv[1], Path(directory))
