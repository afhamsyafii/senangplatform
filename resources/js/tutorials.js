const modal = document.querySelector('#tutorial');
if (modal) {
    const player = modal.querySelector('[data-player]');
    document.querySelectorAll('a[data-tutorial]').forEach(link => {
        link.addEventListener('click', event => {
            event.preventDefault();
            const local = link.pathname.startsWith('/storage/') && link.origin === location.origin;
            const media = document.createElement(local ? 'video' : 'iframe');
            if (local) media.controls = true;
            else media.referrerPolicy = 'strict-origin';
            media.title = link.textContent.trim();
            media.src = link.href;
            player.replaceChildren(media);
            modal.showModal();
        });
    });
    modal.addEventListener('close', () => player.replaceChildren());
}
