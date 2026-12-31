{
const root = document.querySelector('.mra'), form = root && root.querySelector('form');
let dirty = false;
if (form) {
  const touch = () => { dirty = true; };
  form.addEventListener('input', touch);
  document.addEventListener('submit', () => { dirty = false; });
  addEventListener('beforeunload', e => { if (dirty) e.preventDefault(); });

  // Lists: add, remove, reorder. The order on screen is the order that is saved.
  const list = root.querySelector('.mra-rows');
  if (list) {
    let next = list.children.length;
    root.querySelector('.mra-add').onclick = () => {
      const box = document.createElement('div');
      box.innerHTML = root.querySelector('template').innerHTML.replaceAll('__i__', next++);
      const row = box.firstElementChild;
      list.prepend(row); touch();
      row.querySelector('input:not([type=hidden]), select').focus();
    };
    list.onclick = e => {
      const b = e.target, row = b.closest('.mra-row');
      if (b.matches('.mra-remove')) {
        const name = ['.f-title', '.f-name', '.f-role', '.f-cls'].map(c => row.querySelector(c + ' input')).filter(Boolean).map(i => i.value).find(Boolean) || 'this entry';
        if (confirm(`Remove ${name}? It goes away when you save.`)) { row.remove(); touch(); }
      } else if (b.matches('.mra-up') && row.previousElementSibling) { row.previousElementSibling.before(row); b.focus(); touch(); }
      else if (b.matches('.mra-down') && row.nextElementSibling) { row.nextElementSibling.after(row); b.focus(); touch(); }
    };
  }

  // Photos and logos: the usual WordPress media window.
  let frame, card;
  const show = (id, url, alt) => {
    const $ = c => card.querySelector(c);
    $('.mra-id').value = id; $('img').src = url; $('img').hidden = !url; $('.mra-preview span').hidden = !!url; $('.mra-clear').hidden = !id;
    if ($('.mra-alt')) $('.mra-alt').value = alt;
    touch();
  };
  form.addEventListener('click', e => {
    if (!e.target.matches('.mra-choose, .mra-clear')) return;
    card = e.target.closest('.mra-pick');
    if (e.target.matches('.mra-clear')) return show(0, '', '');
    if (!frame) {
      frame = wp.media({ title: 'Choose a picture', library: { type: 'image' }, button: { text: 'Use this picture' }, multiple: false });
      frame.on('select', () => { const p = frame.state().get('selection').first().toJSON(); show(p.id, (p.sizes && (p.sizes.medium_large || p.sizes.large || p.sizes.medium) || p).url, p.alt || ''); });
    }
    frame.open();
  });
}
}
