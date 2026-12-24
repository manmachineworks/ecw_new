(() => {
  'use strict';
  const section = document.querySelector('#home-about');
  if (!section) return;
  const button = section.querySelector('.tvc-play-btn');
  const video = section.querySelector('#testimonialVideo');
  const thumbnail = section.querySelector('#tvcThumbnail');
  const status = section.querySelector('#aboutVideoStatus');
  const fallback = section.querySelector('.hab-video-fallback');
  if (button && video && thumbnail && status && fallback) {
    fallback.hidden = true;
    const report = message => {
      status.textContent = message;
      status.hidden = false;
      fallback.hidden = false;
    };
    button.addEventListener('click', () => {
      const source = video.querySelector('source');
      if (!source) return;
      if (!source.hasAttribute('src')) {
        source.src = source.dataset.src;
        video.load();
      }
      status.hidden = true;
      thumbnail.hidden = true;
      thumbnail.style.display = 'none';
      video.style.display = 'block';
      video.closest('.hab-media-frame').classList.add('is-playing');
      video.focus({ preventScroll: true });
      const playback = video.play();
      if (playback && playback.catch) playback.catch(() => report('Use the video controls to start playback, or open the studio video directly.'));
    });
    const onError = () => report('The video could not load. Please try opening the studio video directly.');
    video.addEventListener('error', onError);
    const source = video.querySelector('source');
    if (source) source.addEventListener('error', onError);
  }
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (!motion.matches && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => {
      if (!entries.some(entry => entry.isIntersecting)) return;
      section.classList.add('hab-enter');
      observer.disconnect();
    }, { threshold: .15 });
    observer.observe(section);
    motion.addEventListener('change', event => {
      if (event.matches) {
        observer.disconnect();
        section.classList.remove('hab-enter');
      }
    });
  }
})();
