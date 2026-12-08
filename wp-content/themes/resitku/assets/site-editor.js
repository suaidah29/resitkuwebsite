/* global resitkuEditor, wp */
(() => {
  'use strict';
  const $ = id => document.getElementById(id);
  const frame = $('rk-frame'), form = $('rk-form'), page = $('rk-page'), status = $('rk-status');
  const styles = ['color', 'background-color', 'font-size', 'font-family', 'font-weight', 'padding', 'margin', 'max-width', 'width', 'height', 'border-radius', 'background-image', 'text-align'];
  const attrs = ['href', 'src', 'alt', 'placeholder', 'aria-label', 'data-en-placeholder', 'data-en-aria-label', 'data-en-alt', 'data-ph-ms', 'data-ph-en', 'data-href-ms', 'data-href-en', 'data-id', 'data-frames', 'data-held'];
  let selected = null, changes = {}, dirty = false, baseline = {}, scroll = 0;
  const scope = () => page.selectedOptions[0].dataset.scope;
  async function api(mode, extra = {}) {
    const response = await fetch(resitkuEditor.ajax, { method: 'POST', credentials: 'same-origin', body: new URLSearchParams({action: 'resitku_editor', nonce: resitkuEditor.nonce, scope: scope(), mode, ...extra}) });
    const result = await response.json();
    if (!response.ok || !result.success) throw new Error(typeof result.data === 'string' ? result.data : 'Gagal menyimpan. Cuba lagi.');
    return result.data;
  }
  function reload() { scroll = frame.contentWindow.scrollY; frame.contentWindow.location.reload(); }
  function select(node) {
    if (dirty && !confirm('Buang perubahan yang belum disimpan?')) return;
    selected?.removeAttribute('data-rk-selected');
    selected = node; dirty = false; baseline = {};
    selected.setAttribute('data-rk-selected', '1');
    $('rk-selection').textContent = node.tagName.toLowerCase() + (node.id ? ' #' + node.id : '') + (node.className ? ' .' + String(node.className).trim().split(/\s+/).join('.') : '');
    $('rk-parent').disabled = !node.parentElement?.closest('[data-rk-key]');
    form.hidden = false;
    const saved = changes[node.dataset.rkKey] || {};
    // Editing container text would destroy controls/animations. Select a child instead.
    const canText = node.hasAttribute('data-ms') || (!node.querySelector('svg,img,input,button,a,div,section,article,ul,ol,form,iframe,video') && !['IMG','INPUT','IFRAME','VIDEO','SOURCE','SELECT','CANVAS','SVG'].includes(node.tagName.toUpperCase()));
    for (const name of ['html','data-en', ...attrs]) {
      const input = form.elements.namedItem(name);
      const applicable = name === 'html' ? canText : name === 'data-en' ? canText && node.hasAttribute('data-en') : node.hasAttribute(name) || (name === 'alt' && node.tagName === 'IMG');
      input.closest('label').hidden = !applicable; input.disabled = !applicable;
      let value = saved[name] ?? (name === 'html' ? node.getAttribute('data-ms') ?? node.innerHTML : node.getAttribute(name) ?? '');
      input.value = value; baseline[name] = value;
    }
    const css = document.createElement('div'); css.style.cssText = saved.css || '';
    styles.forEach(name => {
      let value = css.style.getPropertyValue(name);
      if (name === 'background-image') value = value.replace(/^url\(["']?/, '').replace(/["']?\)$/, '');
      form.elements.namedItem(name).value = value;
    });
    form.elements.hidden.checked = !!saved.hidden;
  }
  function listElements() {
    const query = $('rk-search').value.toLowerCase();
    $('rk-elements').replaceChildren();
    frame.contentDocument.querySelectorAll('[data-rk-key]').forEach(node => {
      const text = (node.getAttribute('data-ms') || node.getAttribute('alt') || node.getAttribute('aria-label') || node.textContent || '').replace(/\s+/g,' ').trim().slice(0,90);
      const label = `${node.tagName.toLowerCase()} ${node.id ? '#' + node.id : ''} ${text}`;
      if (!label.toLowerCase().includes(query)) return;
      const option = document.createElement('option'); option.value = node.dataset.rkKey; option.textContent = label; $('rk-elements').append(option);
    });
  }
  $('rk-search').oninput = listElements;
  $('rk-elements').onchange = e => { const node = frame.contentDocument.querySelector(`[data-rk-key="${e.target.value}"]`); if(node) { select(node); node.scrollIntoView({block:'center'}); } };
  async function setupFrame() {
    try {
      changes = await api('read') || {}; selected = null; dirty = false; form.hidden = true;
      const doc = frame.contentDocument;
      const style = doc.createElement('style');
      style.textContent = '[data-rk-key]:hover{outline:2px dashed #2271b1!important;outline-offset:2px}[data-rk-selected]{outline:3px solid #d63638!important}#wpadminbar{display:none!important}html{margin-top:0!important}';
      doc.head.append(style);
      // Reveal saved hidden elements only inside the editor so they remain selectable.
      doc.querySelectorAll('[data-rk-key]').forEach(node => { if (changes[node.dataset.rkKey]?.hidden) { node.style.removeProperty('display'); node.style.opacity = '.45'; } });
      doc.addEventListener('click', e => {
        const node = e.target.closest('[data-rk-key]');
        if (!node) return;
        e.preventDefault(); e.stopImmediatePropagation(); select(node);
      }, true);
      doc.addEventListener('submit', e => e.preventDefault(), true);
      doc.querySelectorAll('details').forEach(node => { node.removeAttribute('name'); node.open = true; });
      listElements();
      frame.contentWindow.scrollTo(0, scroll);
    } catch (error) { status.textContent = error.message; }
  }
  frame.addEventListener('load', setupFrame);
  if (frame.contentDocument?.readyState === 'complete') setupFrame();
  $('rk-parent').onclick = () => { const parent = selected?.parentElement?.closest('[data-rk-key]'); if (parent) select(parent); };
  form.addEventListener('input', () => { dirty = true; });
  form.onsubmit = async e => {
    e.preventDefault(); if (!selected) return;
    const saved = {...(changes[selected.dataset.rkKey] || {})};
    for (const name of ['html','data-en', ...attrs]) {
      const input = form.elements.namedItem(name);
      if (!input.disabled && input.value !== baseline[name]) saved[name] = input.value;
    }
    const css = document.createElement('div');
    styles.forEach(name => {
      let value = form.elements.namedItem(name).value.trim();
      if (name === 'background-image' && value) { try { const url = new URL(value, location.href); if (!['https:', 'http:'].includes(url.protocol)) throw new Error(); value = `url("${url.href.replace(/"/g, '%22')}")`; } catch { value = ''; } }
      css.style.setProperty(name, value);
    });
    saved.css = css.style.cssText; saved.hidden = form.elements.hidden.checked;
    status.textContent = 'Menyimpan…';
    try { await api('save', { key: selected.dataset.rkKey, changes: JSON.stringify(saved) }); dirty = false; status.textContent = 'Elemen berjaya disimpan.'; reload(); }
    catch (error) { status.textContent = error.message; }
  };
  $('rk-reset').onclick = async () => {
    if (!selected || !confirm('Pulihkan elemen ini kepada reka bentuk asal?')) return;
    try { await api('reset', {key: selected.dataset.rkKey}); dirty = false; status.textContent = 'Elemen asal dipulihkan.'; reload(); }
    catch (error) { status.textContent = error.message; }
  };
  $('rk-save-pricing').onclick = async () => {
    try { await api('pricing', {visible: $('rk-pricing').checked ? '1' : '0'}); status.textContent = $('rk-pricing').checked ? 'Harga dipaparkan kepada pengunjung.' : 'Harga disembunyikan daripada pengunjung.'; }
    catch (error) { status.textContent = error.message; }
  };
  $('rk-save-whatsapp').onclick = async () => {
    try { await api('whatsapp', {number: $('rk-whatsapp').value}); status.textContent = 'Nombor WhatsApp borang disimpan.'; }
    catch (error) { status.textContent = error.message; }
  };
  let previousPage = page.value;
  page.onchange = () => {
    if (dirty && !confirm('Buang perubahan yang belum disimpan?')) { page.value = previousPage; return; }
    previousPage = page.value; dirty = false; scroll = 0; frame.src = page.value;
  };
  $('rk-width').onchange = e => { frame.style.width = e.target.value; };
  function media(name) {
    const picker = wp.media({title: 'Pilih media Resitku', multiple: false, library: {type: 'image'}});
    picker.on('select', () => { form.elements.namedItem(name).value = picker.state().get('selection').first().toJSON().url; dirty = true; }); picker.open();
  }
  $('rk-media').onclick = () => media('src');
  $('rk-background').onclick = () => media('background-image');
  window.addEventListener('beforeunload', e => { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
})();
