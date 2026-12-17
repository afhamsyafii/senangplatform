import './billing';

document.querySelectorAll('.market-actions form, .preview form').forEach(form => {
    form.addEventListener('submit', () => { form.querySelector('button').disabled = true; });
});
window.addEventListener('pageshow', () => {
    document.querySelectorAll('.market-actions button, .preview button').forEach(button => { button.disabled = false; });
});
const drawer = document.querySelector('#hub-nav');
const toggle = document.querySelector('.drawer-toggle');
const account = document.querySelector('.member');
const mobile = matchMedia('(max-width:900px)');
const links = drawer.querySelectorAll('button,a');
document.body.classList.add('js-hub');

function setDrawer(open) {
    document.querySelectorAll('.hub-bar,main,.skip').forEach(node => { node.inert = open; });
    document.body.classList.toggle('drawer-open',open);
    drawer.classList.toggle('open', open);
    toggle.setAttribute('aria-expanded',String(open));
    if (open) {
        account.open = false;
        links[0].focus();
    } else if (mobile.matches) {
        toggle.focus();
    }
}
links[0].addEventListener('click',()=>setDrawer(false));
toggle.addEventListener('click',()=>setDrawer(!drawer.classList.contains('open')));
mobile.addEventListener('change',()=>setDrawer(false));
document.addEventListener('click',event=>{
    if (!account.contains(event.target)) account.open=false;
    if (drawer.classList.contains('open') && !drawer.contains(event.target) && !toggle.contains(event.target)) setDrawer(false);
});
document.addEventListener('keydown',event=>{
    if (event.key==='Escape' && account.open) {
        account.open=false;
        account.querySelector('summary').focus();
    }
    if (!drawer.classList.contains('open')) return;
    if (event.key==='Escape') setDrawer(false);
    if (event.key==='Tab') {
        const last=links[links.length-1];
        if (event.shiftKey && document.activeElement===links[0]) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement===last) {
            event.preventDefault();
            links[0].focus();
        }
    }
});
const clear = document.querySelector('[data-clear]');
if (clear) {
    clear.hidden=false;
    clear.addEventListener('click',()=>{
        clear.form.querySelectorAll('select').forEach(select=>select.value='');
        clear.form.querySelectorAll('[type=checkbox]').forEach(checkbox=>checkbox.checked=false);
        clear.form.querySelector('select').focus();
    });
}

if (document.querySelector('#hub-nav [aria-current][href$="/recommendations"]')) {
    const feedback = document.querySelector('main [role="status"]');
    if (feedback) {
        feedback.tabIndex = -1;
        feedback.focus();
    }
}
