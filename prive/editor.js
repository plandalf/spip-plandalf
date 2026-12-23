(() => {
  const root = document.getElementById('pd-editor');
  const field = name => root.querySelector('#pd-' + name);
  const refresh = () => {
    for (const row of root.querySelectorAll('[data-for]')) {
      row.hidden = !!row.dataset.for && !row.dataset.for.split(' ').includes(field('kind').value);
    }
  };
  field('kind').onchange = refresh;
  refresh();
  root.querySelector('button').onclick = () => {
    const target = document.querySelector('textarea[name="texte"]');
    const kind = field('kind').value;
    const values = {};
    const error = root.querySelector('[role=alert]');
    error.hidden = false;
    for (const input of root.querySelectorAll('[data-for]:not([hidden]) :is(input,select)')) {
      const name = input.id.slice(3);
      let value = input.value.trim();
      if (name === 'kind' || (name === 'mode' && value === 'default')) continue;
      if (name === 'link' && /^https?:\/\//i.test(value)) {
        try {
          const url = new URL(value);
          if (url.username || url.password) return;
          value = url.pathname.split('/').filter(Boolean).pop() || '';
        } catch { return; }
      }
      if ((name === 'link' || (name === 'timer' && (value || kind === 'timer'))) &&
          !/^[\w-]+$/.test(value)) return;
      if (/[<>|{}\[\]\r\n]/.test(value)) return;
      if (value) values[name === 'display' ? 'frame' : name] = value;
    }
    if (!target) return;
    const args = Object.entries(values).map(([k,v]) => '|' + k + '=' + v).join('');
    target.setRangeText('\n\n<plandalf_' + kind + args + '>\n\n', target.selectionStart, target.selectionEnd, 'end');
    target.dispatchEvent(new Event('input', {bubbles:true}));
    target.focus();
    error.hidden = true;
  };
})();
