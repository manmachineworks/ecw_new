(function () {
    'use strict';

    var root = document.querySelector('.ecw-programs');
    if (!root) return;

    // Exclusive FAQ accordion behavior on native <details>
    var faqItems = root.querySelectorAll('.ep-faq-item');
    faqItems.forEach(function (item) {
        item.addEventListener('toggle', function () {
            if (!item.open) return;
            faqItems.forEach(function (other) {
                if (other !== item && other.open) {
                    other.removeAttribute('open');
                }
            });
        });
    });

    // Accessible YouTube Lightbox Dialog
    var dialog = root.querySelector('.ep-video-dialog');
    if (!dialog || typeof dialog.showModal !== 'function') return;

    var player = dialog.querySelector('.ep-player');
    var title = dialog.querySelector('#ep-video-title');
    var fallback = dialog.querySelector('.ep-youtube-fallback');
    var closeBtn = dialog.querySelector('.ep-video-close');
    var trigger = null;

    root.querySelectorAll('[data-ep-video]').forEach(function (link) {
        link.addEventListener('click', function (event) {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button !== 0) return;
            var id = link.dataset.epVideo;
            if (!/^[A-Za-z0-9_-]{11}$/.test(id)) return;
            event.preventDefault();
            trigger = link;
            player.replaceChildren();
            title.textContent = link.dataset.epTitle || 'Car wash video';
            fallback.href = link.href;

            var iframe = document.createElement('iframe');
            iframe.src = 'https://www.youtube-nocookie.com/embed/' + id + '?rel=0&autoplay=1';
            iframe.title = link.dataset.epTitle || 'Exppress Car Wash video';
            iframe.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
            iframe.allowFullscreen = true;
            iframe.referrerPolicy = 'strict-origin-when-cross-origin';
            player.appendChild(iframe);

            dialog.showModal();
            if (closeBtn) closeBtn.focus();
        });
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', function () {
            dialog.close();
        });
    }

    dialog.addEventListener('click', function (event) {
        if (event.target === dialog) {
            var rect = dialog.getBoundingClientRect();
            if (
                event.clientX < rect.left ||
                event.clientX > rect.right ||
                event.clientY < rect.top ||
                event.clientY > rect.bottom
            ) {
                dialog.close();
            }
        }
    });

    dialog.addEventListener('close', function () {
        player.replaceChildren();
        if (trigger) trigger.focus();
    });
})();
