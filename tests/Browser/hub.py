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
from synthetic import synthetic_destination


def run(engine, directory):
    with socket.socket() as sock:
        sock.bind(('127.0.0.1', 0))
        port = sock.getsockname()[1]
    origin = f'http://127.0.0.1:{port}'
    db = directory / 'local.sqlite'
    db.touch()
    env = dict(os.environ, APP_ENV='testing', APP_DEBUG='false', APP_URL=origin,
               APP_CONFIG_CACHE=str(directory / 'config.php'), DB_CONNECTION='sqlite',
               DB_DATABASE=str(db), DB_URL='', SESSION_DRIVER='database',
               APP_KEY='base64:'+base64.b64encode(secrets.token_bytes(32)).decode(),
               SESSION_ENCRYPT='true', CACHE_STORE='database', MAIL_MAILER='array', PUBLIC_REGISTRATION='false',
               RECAPTCHA_SITE_KEY='', RECAPTCHA_SECRET_KEY='', SESSION_SECURE_COOKIE='false')
    subprocess.run(['php', 'artisan', 'migrate'], env=env, check=True, stdout=subprocess.DEVNULL)
    # Only this disposable server reads the fixture configuration.
    subprocess.run(['php','artisan','config:cache'],env=env,check=True,stdout=subprocess.DEVNULL)
    subprocess.run(['php','-r',"""
        $file=getenv('APP_CONFIG_CACHE');
        $config=require $file;
        $config['platform']['synthetic_launch']=true;
        $config['platform']['product_links']=['atlas'=>['https://launch.example.test/open']];
        file_put_contents($file,'<?php return '.var_export($config,true).';');
    """],env=env,check=True)
    fixture=synthetic_destination(directory)
    server = subprocess.Popen(['php', '-S', f'127.0.0.1:{port}',
                               '../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php'],
                              cwd='public', env=env, stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
    try:
        with sync_playwright() as pw:
            launcher = getattr(pw, engine)
            browser = launcher.launch(proxy={'server':f'http://127.0.0.1:{fixture.server_port}','bypass':'localhost,127.0.0.1'},executable_path=os.getenv('BROWSER_PATH', launcher.executable_path))
            print(engine, browser.version, flush=True)
            page = browser.new_page(ignore_https_errors=True)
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
            page.on('requestfailed', lambda r: errors.append((r.url,r.failure)))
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
            subprocess.run(['php','-r',r"""
                require 'vendor/autoload.php';
                $app=require 'bootstrap/app.php';
                $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
                $otp=new PragmaRX\Google2FA\Google2FA;
                $data=['provider'=>'Atlas Learning Studio','access'=>'account','website'=>'https://launch.example.test/',
                    'launch'=>'https://launch.example.test/open','reason'=>'Fixture','evidence'=>'Synthetic'];
                foreach(['propose','approve','activate'] as $action){
                    $user=App\Models\User::factory()->create(['role'=>App\Identity\Role::Super,'totp_secret'=>$otp->generateSecretKey(32)]);
                    $data=App\Services\Registry::manage($user->id,'password',$otp->getCurrentOtp($user->totp_secret),$action,2,$data);
                    if(!$data)exit(1);
                }
            """],env=env,check=True)
            with sqlite3.connect(db) as connection:
                connection.executemany("""INSERT INTO recommendation_mappings
                    (solution_id,slug,interests,industries,featured,display_order,retired,actor,created_at)
                    VALUES(?,?,?,?,?,0,0,2,CURRENT_TIMESTAMP)""",[
                    (2,'atlas','["training"]','["education"]',1),
                    (3,'team','["training"]','[]',0),
                    (4,'books','[]','["education"]',0)])
            page.reload()
            page.keyboard.press('Tab')
            assert page.evaluate("document.activeElement.matches('.skip') && getComputedStyle(document.activeElement).outlineStyle!='none'")
            check('before')
            page.set_viewport_size(dict(width=375,height=900))
            page.click('.drawer-toggle')
            assert page.evaluate("document.querySelector('main').inert && document.querySelector('header').inert")
            page.keyboard.press('Shift+Tab')
            assert page.evaluate("document.activeElement.matches('.back-site')")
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
            assert page.locator('.suggestions .preview').count()==3
            with sqlite3.connect(db) as connection:
                connection.execute("UPDATE solutions SET name='Team Canvas for International Learning and Community Partnerships' WHERE id=3")
            click('#hub-nav a:text-is("Recommendations")')
            assert page.locator('.app-tile').count()==3
            assert 'Education and training' in page.locator('.suggestion-reason').first.inner_text()
            assert page.locator('.app-tile [action$="/launch"]').count()==1
            response=page.reload()
            assert all(k in response.headers['cache-control'] for k in ['private','no-store'])
            check('recommendations')
            page.locator('.dismiss-action').first.focus()
            with page.expect_navigation():
                page.keyboard.press('Enter')
            assert page.evaluate("document.activeElement.matches('[role=status]')")
            assert page.locator('.app-tile').count()==2
            check('dismissed')
            click('.dismissal-list button')
            assert page.locator('.app-tile').count()==3
            click('[action$="/settings/recommendations"] button')
            assert page.locator('.app-tile').count()==1 and 'Featured applications' in page.inner_text('main')
            check('featured')
            click('.dismiss-action')
            assert page.locator('.app-tile').count()==0
            check('no-suggestions')
            click('button:text-is("Restore all")')
            click('[action$="/settings/recommendations"] button')
            click('form[action$="/3/saved"] button')
            assert page.url==origin+'/hub/recommendations' and page.locator('.app-tile').count()==2
            click('#hub-nav a:text-is("My Applications")')
            click('form[action$="/3/saved"] button')
            with sqlite3.connect(db) as connection:
                connection.execute("UPDATE solutions SET name='Team Canvas' WHERE id=3")
            click('#hub-nav a:text-is("Preferences")')
            assert page.is_checked('[value=training]')
            check('preferences')
            page.click('[data-clear]')
            click('button:text-is("Save preferences")')
            assert not page.is_checked('[value=training]')
            click('#hub-nav a:text-is("All Applications")')
            check('directory')
            assert page.locator('.app-tile:has-text("Ledger Mate") [action$="/launch"]').count()==0
            page.select_option('[name=provider]','value:Atlas Learning Studio')
            page.select_option('[name=access]','account')
            page.fill('[name=q]','Atlas')
            page.select_option('[name=category]','Education')
            click('.filters button')
            assert page.locator('.app-tile').count()==1
            check('filtered')
            click('.app-tile a')
            check('details')
            click('#hub-nav a:text-is("My Applications")')
            check('empty-library')
            click('#hub-nav a:text-is("All Applications")')
            click('form[action$="/1/saved"] button')
            click('form[action$="/2/favourite"] button')
            click('#hub-nav a:text-is("My Applications")')
            assert page.locator('.app-tile').count()==2
            check('library')
            click('#hub-nav a:text-is("Favourites")')
            assert page.locator('.app-tile').count()==1
            check('favourites')
            launch_form=page.locator('form[action$="/launch"]').evaluate('f => Object.fromEntries(new FormData(f))')
            redirects = []
            page.on('response',lambda r: redirects.append(r.status) if r.url==origin+'/hub/apps/2/launch' else None)
            click('form[action$="/launch"] button')
            assert page.url=='https://launch.example.test/open', (redirects, errors, page.url)
            assert page.locator('h1').inner_text()=='Synthetic redirect received'
            # WebKit reports the POST as interrupted after a cross-origin navigation.
            interrupted=(origin+'/hub/apps/2/launch','Frame load interrupted')
            if engine=='webkit' and redirects==[] and interrupted in errors:
                errors.remove(interrupted)
                response=page.request.post(origin+'/hub/apps/2/launch',form=launch_form,max_redirects=0)
                assert response.status==303 and response.headers['location']==page.url
            else:
                assert redirects==[303],redirects
            check('synthetic-receipt',(375,1440))
            workspace=page.goto(origin+'/hub')
            assert 'no-store' in workspace.headers['cache-control'] and 'private' in workspace.headers['cache-control']
            assert workspace.headers['referrer-policy']=='no-referrer'
            assert page.locator('.preview-groups.paired .preview').count()==2
            assert page.locator('.activity').count()==1 and page.locator('.app-tile').count()==0
            assert page.locator('.preview-groups [action$="/launch"]').count()==1
            check('workspace')
            details=page.locator('.preview-groups a[href$="/atlas"]')
            details.focus()
            page.keyboard.press('Tab')
            assert page.evaluate("document.activeElement.matches('.preview button') && getComputedStyle(document.activeElement).outlineStyle!='none'")
            page.keyboard.press('Shift+Tab')
            with page.expect_navigation():
                page.keyboard.press('Enter')
            assert page.url==origin+'/hub/apps/atlas'
            click('#hub-nav a:text-is("All Applications")')
            click('form[action$="/3/favourite"] button')
            with sqlite3.connect(db) as connection:
                connection.execute("UPDATE solutions SET name='Team Canvas for International Learning and Community Partnerships' WHERE id=3")
            page.goto(origin+'/hub')
            assert page.locator('.preview-groups .pin').count()==2
            check('multiple-favourites')
            click('#hub-nav a:text-is("My Applications")')
            click('form[action$="/3/saved"] button')
            with sqlite3.connect(db) as connection:
                connection.execute("UPDATE destination_versions SET provider='Unreviewed Publisher' WHERE solution_id=2")
            page.goto(origin+'/hub')
            assert page.locator('.preview [action$="/launch"]').count()==0
            check('unavailable')
            page.goto(origin+'/hub/apps')
            assert 'Unreviewed Publisher' not in page.content() and 'Atlas Learning Studio' not in page.content()
            assert page.locator('[action$="/launch"]').count()==0
            check('unknown-metadata')
            click('#hub-nav a:text-is("Recently Accessed")')
            check('recent')
            page.click('.history-clear summary')
            page.check('[name=confirm]')
            check('clear-confirm')
            click('.history-clear button')
            assert page.locator('.app-tile').count()==0
            check('cleared')
            click('#hub-nav a:text-is("My Applications")')
            click('form[action$="/2/favourite"] button')
            click('form[action$="/1/saved"] button')
            assert page.locator('.app-tile').count()==1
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
        fixture.shutdown()
        fixture.server_close()
        server.terminate()
        server.wait()


if __name__ == '__main__':
    with tempfile.TemporaryDirectory() as directory:
        run(sys.argv[1], Path(directory))
