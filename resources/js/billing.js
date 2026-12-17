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
