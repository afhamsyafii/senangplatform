import './tutorials';

const menu = document.querySelector('.menu');
const nav = document.querySelector('#primary');
const resources = nav.querySelector('details');
const compact = matchMedia('(max-width: 1000px)');
const toggle = open => {
    nav.hidden = compact.matches && !open;
    menu.hidden = !compact.matches;
    menu.setAttribute('aria-expanded', String(open));
    resources.open = false;
};
toggle(false);
compact.addEventListener('change', () => toggle(false));
menu.addEventListener('click', () => toggle(nav.hidden));
document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    if (resources.open) {
        resources.open = false;
        resources.querySelector('summary').focus();
    } else if (compact.matches && !nav.hidden) {
        toggle(false);
        menu.focus();
    }
});
for (const event of ['click','focusin']) {
    document.addEventListener(event, e => {
        if (!resources.contains(e.target)) resources.open = false;
        if (!nav.contains(e.target) && !menu.contains(e.target)) toggle(false);
    });
}
document.querySelectorAll('[data-billing]').forEach(group => {
    const buttons = group.querySelectorAll('button');
    const select = button => {
        buttons.forEach(item => item.setAttribute('aria-pressed',String(item === button)));
        group.querySelectorAll('[data-period]').forEach(price => {
            price.hidden = price.dataset.period !== button.value;
        });
    };
    buttons.forEach(button => button.addEventListener('click', () => select(button)));
    group.querySelector('[role=group]').hidden = false;
    select(buttons[0]);
});

document.querySelectorAll('.credential button').forEach(button => {
    const field = document.getElementById(button.getAttribute('aria-controls'));
    button.hidden = false;
    button.addEventListener('click', () => {
        const show = field.type === 'password';
        field.type = show ? 'text' : 'password';
        button.textContent = show ? 'Hide' : 'Show';
        button.setAttribute('aria-pressed',String(show));
    });
});
