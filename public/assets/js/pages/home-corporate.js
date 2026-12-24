(() => {
  const dialog = document.querySelector('.hcv-dialog');
  if (!dialog) return;
  const player = dialog.querySelector('video');
  const status = dialog.querySelector('.hcv-error');
  let trigger;
  document.querySelectorAll('[data-hcv-src]').forEach(button => {
    button.addEventListener('click', () => {
      trigger = button;
      dialog.querySelector('h2').textContent = button.dataset.hcvTitle;
      status.hidden = true;
      status.querySelector('a').href = button.dataset.hcvSrc;
      player.src = button.dataset.hcvSrc;
      dialog.showModal();
      player.play().catch(() => { status.hidden = false; });
    });
  });
  player.addEventListener('error', () => { status.hidden = false; });
  dialog.querySelector('.hcv-close').addEventListener('click', () => dialog.close());
  dialog.addEventListener('click', event => { if (event.target === dialog) { const r = dialog.getBoundingClientRect(); if (event.clientX < r.left || event.clientX > r.right || event.clientY < r.top || event.clientY > r.bottom) dialog.close(); } });
  dialog.addEventListener('close', () => { player.pause(); player.removeAttribute('src'); player.load(); trigger?.focus({ preventScroll: true }); });
})();
