(() => {
  'use strict';
  const form = document.getElementById('blog-post-form');
  if (!form) return;
  const source = document.getElementById('content');
  let editor = null;
  // Saved content is sanitized by the server; invalid old input stays in source mode.
  // Parse through a detached document and strip executable elements / attributes before preview.
  function cleanForEditor(html) {
    const doc = new DOMParser().parseFromString(html, 'text/html');
    doc.querySelectorAll('script,style,object,embed,svg,math,form,input,button,link,meta,base').forEach(el => el.remove());
    doc.querySelectorAll('iframe').forEach(el => {
      if (!/^https:\/\/www\.youtube-nocookie\.com\/embed\/[\w-]{11}$/.test(el.getAttribute('src') || '')) el.remove();
    });
    doc.body.querySelectorAll('*').forEach(el => {
      [...el.attributes].forEach(attr => {
        if (!['href','src','alt','width','height','title'].includes(attr.name)) el.removeAttribute(attr.name);
        else if (['href','src'].includes(attr.name) && !/^(https?:\/\/|\/(?!\/)|#[\w-]+$)/i.test(attr.value)) el.removeAttribute(attr.name);
      });
    });
    return doc.body.innerHTML;
  }
  function sync() { if (editor && editor.status === 'ready') editor.updateElement(); }
  if (window.CKEDITOR) {
    // Never render rejected HTML from validation directly inside the editor.
    const initial = cleanForEditor(source.value);
    source.value = initial;
    editor = window.CKEDITOR.replace('content', {
      height: 340,
      width: '100%',
      resize_enabled: false,
      removePlugins: 'forms,flash,save,newpage,print,exportpdf',
      format_tags: 'p;h2;h3;h4;h5;h6;pre',
      toolbar: [
        { name: 'document', items: ['Source', '-', 'Maximize'] },
        { name: 'history', items: ['Undo', 'Redo'] },
        { name: 'format', items: ['Format'] },
        { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', '-', 'RemoveFormat'] },
        '/',
        { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', 'Blockquote'] },
        { name: 'links', items: ['Link', 'Unlink', 'Anchor'] },
        { name: 'insert', items: ['Image', 'Table', 'HorizontalRule', 'SpecialChar'] }
      ],
      contentsCss: [],
      on: {
        instanceReady: function () {
          source.required = false;
          this.document.appendStyleText('body{font-family:Arial,sans-serif;font-size:16px;line-height:1.8;color:#171717;padding:16px}img{max-width:100%;height:auto}table{max-width:100%}');
        },
        change: function () { sync(); markDirty(); }
      }
    });
  }
  let dirty = false;
  function markDirty() {
    dirty = true;
    document.getElementById('blog-save-status').textContent = 'You have unsaved changes';
  }
  form.addEventListener('input', markDirty);
  form.addEventListener('change', markDirty);
  window.addEventListener('beforeunload', event => {
    if (dirty) { event.preventDefault(); event.returnValue = ''; }
  });
  form.addEventListener('invalid', event => {
    const section = event.target.closest('details');
    if (section) section.open = true;
  }, true);
  form.addEventListener('submit', event => {
    sync();
    const documentContent = new DOMParser().parseFromString(source.value, 'text/html');
    if (!documentContent.body.textContent.trim() && !documentContent.querySelector('img,iframe,table')) {
      event.preventDefault();
      if (editor) editor.focus(); else source.focus();
      document.getElementById('blog-save-status').textContent = 'Add article content before saving';
      return;
    }
    dirty = false;
  });
  const status = document.getElementById('status');
  const publication = document.getElementById('published_at');
  function updateSchedule() { publication.required = status.value === 'scheduled'; }
  status.addEventListener('change', updateSchedule); updateSchedule();
  const field = id => document.getElementById(id);
  function preview() {
    document.querySelectorAll('[data-counter]').forEach(input => { document.querySelector('[data-count-for="'+input.id+'"]').textContent = input.value.length+' characters'; });
    field('seo-preview-title').textContent = field('meta_title').value || field('title').value || 'Article title';
    field('seo-preview-description').textContent = field('meta_description').value || field('excerpt').value || 'Your article summary will appear here.';
    field('seo-preview-url').textContent = field('canonical_url').value || document.querySelector('.blog-seo-preview').dataset.baseUrl+'/'+(field('slug').value || field('title').value.toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,''));
  }
  form.addEventListener('input', preview); preview();
})();
