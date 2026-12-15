"""Run after npm run build. Uses only disposable SQLite and synthetic identities."""
import os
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
            page.set_default_timeout(9000)
            page.emulate_media(reduced_motion='reduce')
            if engine == 'chromium':
                page.add_init_script("""
                    window.lcp = window.cls = 0;
                    new PerformanceObserver(list => window.lcp = list.getEntries().at(-1).startTime)
                        .observe({type:'largest-contentful-paint', buffered:true});
                    new PerformanceObserver(list => list.getEntries().forEach(entry => {
                        if (!entry.hadRecentInput) window.cls += entry.value;
                    })).observe({type:'layout-shift', buffered:true});
                """)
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
                if expected == 200 and name not in ('login','profile'):
                    assert "script-src 'self'" in response.headers['content-security-policy'], name
                page.evaluate("document.fonts.ready")
                page.wait_for_timeout(200)
                actual=page.evaluate('document.documentElement.scrollWidth')
                assert page.evaluate('Array.from(document.images).every(img => img.complete && img.naturalWidth > 0)'), (name,width,'broken image')
                if actual>width:
                    errors.append((name,width,actual))
                if engine=='chromium' and width in (375,1440):
                    page.screenshot(path=output/f'{name}-{width}.png', full_page=True)
                    if width == 1440 and name in ('home','catalogue','detail','faq','contact','knowledge','solutions','about'):
                        print('lab',name,page.evaluate('[window.lcp,window.cls,performance.getEntriesByType("navigation")[0].loadEventEnd]'))
                        if os.getenv('AXE_PATH'):
                            page.evaluate(Path(os.environ['AXE_PATH']).read_text() + '\n;void 0')
                            issues=page.evaluate("""async () => (await axe.run(document, {
                                runOnly:{type:'tag',values:['wcag2a','wcag2aa','wcag21a','wcag21aa','wcag22aa']}
                            })).violations.map(v=>[v.id,v.nodes[0].target])""")
                            print('axe',name,issues)
                            if issues:
                                errors.append((name,issues))
                if expected==200:
                    page.keyboard.press('Tab')
                    assert page.evaluate("document.activeElement.matches(':focus-visible')"), (name,width,'keyboard')
            for w in widths:
                check('/','empty',w)
                assert page.get_by_text('Application catalogue',exact=True).is_visible()
            password=secrets.token_urlsafe(24)
            subprocess.run(['php','-r',r"""
                require 'vendor/autoload.php';
                $app=require 'bootstrap/app.php';
                $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
                $rows=require 'tests/Database/fixtures.php';
                $rows['solutions'][0]['overview']='Explore sample lessons and compare teaching materials.';
                foreach ([
                    ['Ledger Studio','Accounting','Organise invoices and review monthly expenses.'],
                    ['Team Notes','Productivity','Keep project notes and meeting decisions together.'],
                    ['Market Desk','Commerce','Review orders and manage a digital storefront.'],
                    ['Classroom Atlas','Learning','Organise training sessions and course materials.'],
                    ['Neighbour Circle','Community','Coordinate local events and shared spaces.'],
                    ['Care Network','Welfare','Connect volunteers with community projects.'],
                    ['Link Studio','Networking','Share professional contact information.'],
                ] as [$name,$category,$description]) {
                    $rows['solutions'][]=array_replace($rows['solutions'][0],['name'=>$name,'slug'=>Str::slug($name),'category'=>$category,'overview'=>$description]);
                }
                for ($i=1;$i<=13;$i++) {
                    $rows['solutions'][]=array_replace($rows['solutions'][0],['slug'=>'unit-'.$i,
                        'name'=>$i===13?str_repeat('LongTitle',12):'Practice Unit '.$i,'overview'=>'Practice resources for module '.$i.'.','logo_path'=>'missing.png']);
                }
                $rows['users'][0]['password']=password_hash(trim(fgets(STDIN)), PASSWORD_DEFAULT);
                foreach ($rows as $table=>$records) foreach ($records as $record) DB::table($table)->insert($record);
            """],input=password,text=True,env=env,check=True)
            for w in widths:
                check('/','home',w)
                assert page.locator('.discovery .product').count()==8
                assert page.locator('footer a[href="/page/about"]').is_visible()
                assert page.locator('footer a[href="/page/about"]').inner_text()=='About — Company'
                assert page.locator('footer a').evaluate_all('links=>new Set(links.map(a=>a.href)).size===links.length')
                assert page.locator('#hub figcaption').inner_text()=='Coming in a future release — Concept preview.'
                assert page.locator('#hub a, #hub button').count()==0
                assert page.locator('.hero .btn').first.evaluate("el=>getComputedStyle(el).transitionDuration")=='0s'
                if engine=='chromium' and w in (375,1440):
                    page.locator('#hub').screenshot(path=output/f'hub-{w}.png')
                    page.locator('footer').screenshot(path=output/f'footer-{w}.png')
                    page.evaluate('window.scrollTo(0,0)')
                if w < 1001:
                    page.locator('.menu').click()
                    assert page.locator('#primary').is_visible()
                    if engine=='chromium' and w==375:
                        page.screenshot(path=output/'menu-375.png')
                    page.keyboard.press('Escape')
                    assert page.locator('.menu').evaluate("el=>el===document.activeElement")
                page.locator('.hero .btn').first.click()
                page.wait_for_url(origin+'/platforms')
                check('/platforms','catalogue',w)
                page.locator('[name=q]').fill('practice')
                page.locator('[name=category]').select_option('Education')
                page.locator('.filters button').click()
                page.wait_for_url('**/platforms?q=practice&category=Education*')
                assert page.locator('.product h3').first.inner_text()=='Practice Unit 1'
                page.locator('.product').first.wait_for()
                assert page.locator('.product').count()==12
                page.locator('[name=q]').fill('')
                page.locator('.filters button').click()
                page.wait_for_url('**/platforms?q=&category=Education*')
                page.locator('a[rel=next]').click()
                page.wait_for_url('**page=2*')
                assert 'category=Education' in page.url
                assert page.evaluate('document.documentElement.scrollWidth')<=w
                check('/platforms?q=nomatch','empty-search',w)
                assert page.get_by_text('No matching platforms').is_visible()
                page.locator('.empty a').click()
                page.locator('.product a').first.click()
                page.wait_for_url(origin+'/platforms/demo')
                check('/platforms/demo','detail',w)
                for text in ['Demo description','RM 15.00','Website pending verification.']:
                    assert page.get_by_text(text,exact=True).first.is_visible(),text
                assert page.locator('a[href*="unapproved.invalid"]').count()==0
                page.locator('button[value=yearly]').click()
                assert '150.00' in page.locator('.price-value:visible').first.inner_text()
                for path,name in [('/platforms/demo','detail'),('/','home'),('/demo/videos','videos')]:
                    if name!='detail':
                        check(path,name,w)
                    page.locator('[data-tutorial]').first.focus()
                    page.keyboard.press('Enter')
                    page.locator('dialog[open] iframe').wait_for()
                    page.frame_locator('dialog iframe').get_by_text('Synthetic player').wait_for()
                    if engine=='chromium' and w==375 and path=='/demo/videos':
                        page.screenshot(path=output/'modal-375.png')
                    page.keyboard.press('Escape')
                    page.locator('dialog[open]').wait_for(state='detached')
                    assert page.locator('[data-tutorial]').first.evaluate("el=>el===document.activeElement")
                check('/solutions','solutions',w)
                check('/about','about',w)
                check('/knowledge-centre','knowledge',w)
                page.locator('[name=topic]').select_option(label='Lessons')
                page.locator('.filters button').click()
                page.wait_for_url('**/knowledge-centre?*topic=1')
                assert page.locator('[name=topic]').input_value()=='1'
                page.get_by_text('Lesson one').wait_for()
                check('/faq','faq',w)
                page.locator('.list summary').first.focus()
                page.keyboard.press('Enter')
                assert page.locator('.list details[open]').count()==1
                check('/page/about','page',w)
                assert page.get_by_text('About our demo').is_visible()
                check('/contact-us','contact',w)
                page.get_by_label('Your Name').fill('Demo')
                assert not page.locator('form.panel').evaluate('form=>form.checkValidity()')
                assert page.locator('form.panel button').is_disabled()
                if w in (375,1440):
                    message='Please help me compare the training plans.\nWhich plan includes course materials?'
                    page.locator('#message').fill(message)
                    page.locator('#subject').fill('Training enquiry')
                    page.locator('#phone').fill('0123456789')
                    # Exercise server validation without a CAPTCHA token or a real recipient.
                    with page.expect_navigation(wait_until='load'):
                        page.locator('form.panel').evaluate('form=>form.submit()')
                    assert page.locator('#message').input_value()==message
                    assert page.locator('#email-error').inner_text().strip()
                    assert page.locator('form.panel button').is_disabled()
                    assert page.evaluate('document.documentElement.scrollWidth')<=w
                    if engine=='chromium':
                        page.screenshot(path=output/f'validation-{w}.png',full_page=True)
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
            if engine == "chromium":
                for w in (900, 1280, 1920):
                    check("/", "home", w)
                    check("/platforms", "catalogue", w)
                plain = browser.new_page(java_script_enabled=False, viewport={"width":375,"height":850})
                plain.goto(origin+"/platforms")
                plain.locator("[name=q]").fill("Ledger")
                plain.locator(".filters button").click()
                plain.get_by_text("Ledger Studio",exact=True).wait_for()
                assert plain.locator(".product").count()==1
                plain.goto(origin+"/platforms/demo")
                assert plain.locator(".price-value:visible").count()==2
                plain.close()
            browser.close()
            assert not errors, errors
    finally:
        server.terminate()
        server.wait(timeout=5)


with tempfile.TemporaryDirectory() as tmp:
    run(sys.argv[1], Path(tmp))
