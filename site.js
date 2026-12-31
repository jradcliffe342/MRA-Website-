{
const D = window.MRA, RECORDS = window.MRA_RECORDS, NEWS = window.MRA_NEWS;
const main = document.getElementById('main'), nav = document.getElementById('nav'), menu = document.getElementById('menu');
document.documentElement.classList.add('js');
const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const day = s => new Date(s + 'T12:00:00');
const fmt = (s, o) => day(s).toLocaleDateString('en-US', o || { month: 'short', day: 'numeric', year: 'numeric' });
const ext = 'target="_blank" rel="noopener"';

// ---- editor changes, kept in this browser only ----
const KEY = 'mra-prototype';
let saved = { images: {}, forms: null };
try { saved = Object.assign(saved, JSON.parse(localStorage.getItem(KEY) || '{}')); } catch (e) {}
const save = () => { try { localStorage.setItem(KEY, JSON.stringify(saved)); return true; } catch (e) { return false; } };
const image = k => Object.assign({}, D.images[k], saved.images[k]);
const forms = () => saved.forms || D.forms;
const pic = (k, lazy = true) => { const i = image(k); return `<img src="${esc(i.src)}" alt="${esc(i.alt)}"${lazy ? ' loading="lazy"' : ''}>`; };

// ---- shared pieces ----
const today = () => { const d = new Date(); return new Date(d.getFullYear(), d.getMonth(), d.getDate()); };
const nextEvent = () => D.events.find(e => day(e.date) >= today());
const plate = e => `<span class="plate${e.plate.length > 1 ? ' word' : ''}" aria-hidden="true">${e.plate}</span>`;
const formCard = f => `<a class="form${f.stage === 'during' ? ' urgent' : ''}" href="${f.show === 'embed' ? '#/forms/' + esc(f.id) : esc(f.url)}" ${f.show === 'embed' ? '' : ext}>
  <h3>${esc(f.title)}</h3><p>${esc(f.note)}</p>${f.show === 'embed' ? '' : `<small>Opens ${esc(host(f.url))}</small>`}</a>`;
const host = u => { try { return new URL(u).hostname.replace(/^www\./, ''); } catch (e) { return 'another site'; } };
const eventRow = e => `<li class="event${day(e.date) < today() ? ' past' : ''}">${plate(e)}<time datetime="${e.date}">${fmt(e.date, { weekday: 'long', month: 'long', day: 'numeric' })}</time>
  <div><h3>${e.title}, ${e.track}</h3><p>${e.extra.join('. ')}.</p></div>
  ${e.rv ? `<a class="btn" href="${e.rv}" ${ext}>RV and carports</a>` : '<span></span>'}</li>`;
const newsRow = n => `<li><time datetime="${n.date}">${fmt(n.date)}</time><a href="${esc(n.url)}" ${ext}>${esc(n.title)}</a></li>`;

// ---- pages ----
const pages = {
  '': () => {
    const n = nextEvent();
    return ['MRA website prototype', `
    <section class="hero">${pic('home', false)}
      <div class="words band"><div><h1>Motorcycle roadracing in Colorado</h1><p>Promoting safe roadracing events for enthusiasts in Colorado and the surrounding area.</p></div>
      ${n ? `<div class="next">${plate(n)}<div><h3>Next: ${n.title}</h3><p>${fmt(n.date, { weekday: 'long', month: 'long', day: 'numeric' })}<br>${n.track}</p>
        <div class="row"><a class="btn main" href="https://mra.motorsportreg.com/" ${ext}>Register</a></div></div></div>` : `<div><a class="btn main" href="#/schedule">See the schedule</a></div>`}</div></section>
    <section class="band"><div class="headrow"><h2>At the track right now?</h2><a href="#/race-day">Everything for race day</a></div>
      <div class="forms">${forms().filter(f => f.on && f.stage === 'during').map(formCard).join('')}
      ${D.raceday.slice(0, 2).map(q => `<a class="form" href="${q.url}" ${ext}><h3>${q.title}</h3><p>${q.note}</p></a>`).join('')}</div></section>
    <section class="band sky"><div class="headrow"><h2>2027 season</h2><a href="#/schedule">Full schedule</a></div><ul>${D.events.map(eventRow).join('')}</ul></section>
    <section class="band"><div class="ways">
      <div>${pic('school')}<h3>Learn to race</h3><p>The New Racers’ School is the fastest way to a race license.</p><a href="${D.site}/racers/new-racers-school/" ${ext}>About the school</a></div>
      <div>${pic('volunteer')}<h3>Join the safety crew</h3><p>Volunteers keep the racing safe, and get the best view of it.</p><a href="${D.site}/safetycrew/" ${ext}>How to volunteer</a></div>
      <div>${pic('spectate')}<h3>Come and watch</h3><p>Admission is free at every MRA race. Pick a round and bring a chair.</p><a href="#/schedule">Pick a round</a></div></div></section>
    <section class="band blue"><div class="headrow"><h2>Track records</h2><a href="#/history">Search all ${RECORDS.length} records</a></div>
      <ul class="quick">${RECORDS.filter(r => r.official).map(r => `<li><a href="#/history?track=${encodeURIComponent(r.track)}" style="display:block"><b>${esc(r.time)}</b>${esc(r.rider)}<br>${esc(r.track)}</a></li>`).join('')}</ul></section>
    <section class="band"><div class="headrow"><h2>Latest news</h2><a href="#/history?find=news">All ${NEWS.length} stories</a></div><ul class="news">${NEWS.slice(0, 5).map(newsRow).join('')}</ul></section>`];
  },

  'race-day': () => ['Race day', `
    <section class="split blue">${pic('raceday', false)}<div><h1>Race day</h1><p>Forms, grids and results for the weekend, all on one page.</p>
      <div class="quick" style="grid-template-columns:1fr 1fr">${D.raceday.map(q => `<a href="${q.url}" ${ext}><b>${q.title}</b>${q.note}</a>`).join('')}</div></div></section>
    <section class="band">${[['during', 'During the weekend'], ['before', 'Before you come'], ['after', 'After the race']].map(([s, t]) => {
      const list = forms().filter(f => f.on && f.stage === s);
      return list.length ? `<div class="stage"><h2>${t}</h2><div class="forms">${list.map(formCard).join('')}</div></div>` : '';
    }).join('')}</section>`],

  forms: id => {
    const f = forms().find(f => f.id === id && f.on);
    if (!f) return ['Form not found', `<section class="band"><h1>That form isn’t available</h1><p style="margin:14px 0 22px">It may have been turned off for this event.</p><a class="btn" href="#/race-day">All race day forms</a></section>`];
    const src = /docs\.google\.com\/forms/.test(f.url) ? f.url.split('?')[0] + '?embedded=true' : f.url;
    return [f.title, `<section class="band"><a class="back" href="#/race-day">Back to race day</a><h1>${esc(f.title)}</h1>
      <p style="margin:12px 0 0">${esc(f.note)} <a href="${esc(f.url)}" ${ext}>Open the form in its own tab</a> if it doesn’t load.</p>
      <iframe class="frame" title="${esc(f.title)} form" src="${esc(src)}"></iframe></section>`];
  },

  schedule: () => ['2027 schedule', `
    <section class="split sky">${pic('school', false)}<div><h1>2027 season schedule</h1><p>Five Sunday rounds, plus the New Racers’ School in April. Legion Moto Trackdays runs open lapping on the Saturdays.</p>
      <div class="row"><a class="btn main" href="https://mra.motorsportreg.com/" ${ext}>Register</a><a class="btn" href="https://calendar.google.com/calendar/ical/mra.racing.org%40gmail.com/public/basic.ics">Add to my calendar</a></div></div></section>
    <section class="band"><ul>${D.events.map(eventRow).join('')}</ul>
      <p style="margin-top:22px">Looking for last year? <a href="${D.site}/schedule/season-schedule/" ${ext}>See the 2026 schedule</a>.</p></section>`],

  history: () => ['History', `
    <section class="split sky">${pic('history', false)}<div><h1>MRA history</h1>
      <div class="search" style="margin-top:20px"><label for="q">Search riders, classes and news</label><input id="q" type="search" placeholder="Try Gagne, Supermoto or banquet" autocomplete="off"><p id="found" role="status" style="margin:10px 0 0;min-height:1.6em"></p></div>
      <p style="margin-bottom:0">Pictured: MRA founder Woody Witte. <a href="${D.site}/mra-founder-trautman-g-woody-witte-r-i-p/" ${ext}>Read the tribute</a></p></div></section>
    <section class="band" id="records"><h2 style="margin-bottom:18px">Track records</h2>
      <div class="filters"><div><label for="track">Track</label><select id="track"><option value="">All tracks</option>${[...new Set(RECORDS.map(r => r.track))].map(t => `<option>${esc(t)}</option>`).join('')}</select></div>
        <div><label for="group">Race type</label><select id="group"><option value="">All types</option>${[...new Set(RECORDS.map(r => r.group))].map(t => `<option>${esc(t)}</option>`).join('')}</select></div>
        <div><label for="sort">Order</label><select id="sort"><option value="class">As listed</option><option value="time">Fastest first</option><option value="date">Newest first</option></select></div></div>
      <p class="count" id="rc" role="status"></p><div class="wrap"><table class="recs"><thead><tr><th>Class</th><th>Rider</th><th>Lap time</th><th>Date</th><th>Track</th></tr></thead><tbody id="rows"></tbody></table></div>
      <p class="note" style="margin:22px 0 0">In 2026, GTO became Open and GTU became Middleweight, and older records were renamed to match. Searching for GTO or GTU still works. Heavyweight SuperBike(1) is the class of that name that ran before 2021.</p></section>
    <section class="band blue"><h2 style="margin-bottom:22px">Results and lap times</h2><div class="quick">${D.archive.map(a => `<a href="${a.url}" ${ext}><b>${a.title}</b>${a.note}</a>`).join('')}</div></section>
    <section class="band" id="news"><div class="filters" style="grid-template-columns:1fr minmax(0,220px);align-items:end"><h2>News archive</h2><div><label for="year">Year</label><select id="year"><option value="">All years</option>${[...new Set(NEWS.map(n => n.date.slice(0, 4)))].map(y => `<option>${y}</option>`).join('')}</select></div></div>
      <p class="count" id="nc" role="status"></p><ul class="news" id="stories"></ul><button id="more" style="margin-top:20px">Show more stories</button></section>
    <section class="band sky"><div class="docs">${D.documents.map(d => `<div><h2>${d.kind}</h2><div class="years">${d.items.map(([y, u]) => `<a class="btn" href="${u}" ${ext} aria-label="${y} ${d.kind}">${y}</a>`).join('')}</div></div>`).join('')}</div></section>`, historyUI],

  manage: () => ['Editor demo', `
    <section class="band sky"><h1>Editor demo</h1><p style="margin:12px 0 18px">This is how the board would keep the site current. Try it: change a photo or a form, then look at the pages. Changes stay in this browser and touch nothing on the real website.</p>
      <div class="row"><a class="btn" href="#/">See the home page</a><a class="btn" href="#/race-day">See race day</a><button id="reset">Undo all my changes</button></div></section>
    <section class="band"><h2 style="margin-bottom:20px">Photos</h2><div class="slots">${Object.keys(D.images).map(k => { const i = image(k); return `
      <div class="slot"><img src="${esc(i.src)}" alt=""><div><div><h3>${esc(i.label)}</h3><p>Used on: ${i.used.join(', ')}</p></div>
      <div><label for="alt-${k}">Description for screen readers</label><input id="alt-${k}" data-alt="${k}" value="${esc(i.alt)}"></div>
      <button class="main" data-swap="${k}">Change photo</button></div></div>`; }).join('')}</div></section>
    <section class="band"><h2 style="margin-bottom:6px">Forms</h2><p style="margin-bottom:18px">Paste the link from Google Forms or any other form tool. Turning a form off hides it everywhere.</p>
      <div id="flist">${forms().map((f, i) => `<div class="edit" data-i="${i}">
        <div><label for="ft${i}">Button text</label><input id="ft${i}" data-f="title" value="${esc(f.title)}"></div>
        <div><label for="fu${i}">Form link</label><input id="fu${i}" data-f="url" type="url" value="${esc(f.url)}"></div>
        <div><label for="fs${i}">When</label><select id="fs${i}" data-f="stage">${[['before', 'Before'], ['during', 'During'], ['after', 'After']].map(([v, t]) => `<option value="${v}"${v === f.stage ? ' selected' : ''}>${t}</option>`).join('')}</select></div>
        <div><label for="fh${i}">Show it</label><select id="fh${i}" data-f="show"><option value="embed"${f.show === 'embed' ? ' selected' : ''}>On our page</option><option value="link"${f.show === 'link' ? ' selected' : ''}>As a link</option></select></div>
        <button data-toggle="${i}" aria-pressed="${f.on}">${f.on ? 'Turn off' : 'Turn on'}</button></div>`).join('')}</div>
      <button class="main addbar" id="add">Add a form</button></section>
    <dialog id="dlg" aria-labelledby="dt"><h2 id="dt">Choose a photo</h2><p style="margin-top:8px">Upload one, or pick from photos already on the website. Large uploads are shrunk for you.</p>
      <div style="margin-top:16px"><label for="file">Upload a photo</label><input id="file" type="file" accept="image/*"></div>
      <div class="pick">${D.library.map(u => `<button data-pick="${esc(u)}" aria-label="Use ${esc(u.split('/').pop())}"><img src="${esc(u)}" alt="" loading="lazy"></button>`).join('')}</div>
      <button id="cancel">Cancel</button></dialog>`, manageUI]
};

// ---- history: one search over records and news ----
const norm = s => (' ' + s.toLowerCase() + ' ').replace(/[^a-z0-9:.]+/g, ' ').replace(/ (gtu|mw) /g, ' middleweight ').replace(/ (gto|o) /g, ' open ');
RECORDS.forEach(r => { r.hay = norm(`${r.cls} ${r.rider} ${r.num} ${r.group} ${r.track}`); const [m, d, y] = r.date.split('/'); r.iso = `20${y}-${m}-${d}`; const [mm, ss, f] = r.time.split(/[:.]/); r.sec = mm * 60 + parseFloat(ss + '.' + f); });
NEWS.forEach(n => { n.hay = norm(n.title); });
function historyUI(params) {
  const $ = id => document.getElementById(id);
  let limit = 12;
  $('track').value = params.get('track') || (params.has('find') ? '' : 'High Plains Raceway Full Course');
  const draw = () => {
    const words = norm($('q').value).trim().split(' ').filter(Boolean), hit = x => words.every(w => x.hay.includes(w));
    const t = $('track').value, g = $('group').value, y = $('year').value;
    let rs = RECORDS.filter(r => (!t || r.track === t) && (!g || r.group === g) && hit(r));
    if ($('sort').value === 'time') rs = [...rs].sort((a, b) => a.sec - b.sec);
    if ($('sort').value === 'date') rs = [...rs].sort((a, b) => b.iso.localeCompare(a.iso));
    $('rc').textContent = rs.length ? `${rs.length} record${rs.length === 1 ? '' : 's'}` : 'No records match. Try another track or a shorter search.';
    $('rows').innerHTML = rs.map(r => `<tr class="${r.official ? 'best' : ''}"><td class="c">${esc(r.cls)}${r.official ? '<small>Official track record</small>' : ''}</td><td class="r">${esc(r.rider)} <span class="num">#${esc(r.num)}</span></td><td class="t">${esc(r.time)}</td><td class="d">${fmt(r.iso)}</td><td class="k">${esc(r.track)}</td></tr>`).join('');
    const ns = NEWS.filter(n => (!y || n.date.startsWith(y)) && hit(n));
    $('nc').textContent = ns.length ? `${ns.length} stor${ns.length === 1 ? 'y' : 'ies'}` : 'No stories match.';
    $('stories').innerHTML = ns.slice(0, limit).map(newsRow).join('');
    $('found').innerHTML = words.length ? `Found <button class="jump" data-to="records">${rs.length} record${rs.length === 1 ? '' : 's'}</button> and <button class="jump" data-to="news">${ns.length} news stor${ns.length === 1 ? 'y' : 'ies'}</button>` : '';
    $('found').querySelectorAll('button').forEach(b => b.onclick = () => $(b.dataset.to).scrollIntoView());
    $('more').hidden = ns.length <= limit; $('more').style.display = ns.length <= limit ? 'none' : '';
  };
  $('q').oninput = () => { if ($('q').value) $('track').value = ''; draw(); };
  ['track', 'group', 'sort', 'year'].forEach(i => $(i).onchange = draw);
  $('more').onclick = () => { limit += 40; draw(); };
  draw();
  if (params.get('find') === 'news') $('news').scrollIntoView();
  else if (params.has('track')) $('records').scrollIntoView();
}

// ---- editor demo ----
let sayTimer;
function say(t) { let s = document.getElementById('said'); if (!s) { s = document.createElement('div'); s.id = 'said'; s.setAttribute('role', 'status'); document.body.append(s); } s.textContent = t; clearTimeout(sayTimer); sayTimer = setTimeout(() => s.textContent = '', 3500); }
async function shrink(file) {
  const b = await createImageBitmap(file), k = Math.min(1, 2000 / Math.max(b.width, b.height)), c = document.createElement('canvas');
  c.width = b.width * k; c.height = b.height * k; c.getContext('2d').drawImage(b, 0, 0, c.width, c.height);
  return c.toDataURL('image/jpeg', .7);
}
function manageUI() {
  const dlg = document.getElementById('dlg'); let slot;
  const again = t => { const y = scrollY; render(); scrollTo(0, y); say(t); };
  const setPhoto = src => {
    const before = saved.images[slot]; saved.images[slot] = Object.assign({}, before, { src });
    if (save()) { dlg.close(); again(`Photo changed on: ${D.images[slot].used.join(', ')}. Check the description still fits.`); }
    else { if (before) saved.images[slot] = before; else delete saved.images[slot]; dlg.close(); say('This browser is out of room for uploads. Undo your changes and try again.'); }
  };
  const editForms = fn => { saved.forms = forms().map(f => ({ ...f })); fn(saved.forms); return save(); };
  main.querySelectorAll('[data-swap]').forEach(b => b.onclick = () => { slot = b.dataset.swap; dlg.showModal(); });
  main.querySelectorAll('[data-pick]').forEach(b => b.onclick = () => setPhoto(b.dataset.pick));
  main.querySelectorAll('[data-alt]').forEach(i => i.onchange = () => { saved.images[i.dataset.alt] = Object.assign({}, saved.images[i.dataset.alt], { alt: i.value }); save(); say('Description saved'); });
  document.getElementById('cancel').onclick = () => dlg.close();
  document.getElementById('file').onchange = async e => { const f = e.target.files[0]; if (!f) return; try { setPhoto(await shrink(f)); } catch (x) { dlg.close(); say('That file could not be read as a photo. Try a JPG or PNG.'); } };
  main.querySelectorAll('[data-f]').forEach(i => i.onchange = () => {
    const n = +i.closest('.edit').dataset.i, k = i.dataset.f;
    if (k === 'url' && !/^https?:\/\/\S+$/i.test(i.value.trim())) { i.value = forms()[n].url; return say('That is not a full web link. It should start with https://'); }
    if (k === 'title' && !i.value.trim()) { i.value = forms()[n].title; return say('A form needs button text'); }
    editForms(l => l[n][k] = i.value.trim()); say('Form saved');
  });
  main.querySelectorAll('[data-toggle]').forEach(b => b.onclick = () => { const n = +b.dataset.toggle; if (!forms()[n].on && host(forms()[n].url) === 'another site') return say('Add the form link first'); editForms(l => l[n].on = !l[n].on); again(forms()[n].title + (forms()[n].on ? ' is on' : ' is off')); });
  document.getElementById('add').onclick = () => { editForms(l => l.push({ id: 'form-' + Date.now(), title: 'New form', note: '', url: 'https://', stage: 'during', show: 'link', on: false })); again('Added. Fill it in, then turn it on.'); };
  document.getElementById('reset').onclick = () => { saved = { images: {}, forms: null }; save(); again('Back to the original'); };
}

// ---- router ----
function render() {
  if (location.hash && !location.hash.startsWith('#/')) return;
  const [path, query] = location.hash.replace(/^#\/?/, '').split('?'), [name, arg] = path.split('/');
  const [title, html, ready] = (pages[name] || pages[''])(arg);
  document.title = title; main.innerHTML = html;
  nav.classList.remove('open'); menu.setAttribute('aria-expanded', 'false');
  nav.querySelectorAll('a').forEach(a => a.getAttribute('href') === '#/' + (name === 'forms' ? 'race-day' : name) ? a.setAttribute('aria-current', 'page') : a.removeAttribute('aria-current'));
  scrollTo(0, 0);
  if (ready) ready(new URLSearchParams(query || ''));
}
menu.onclick = () => menu.setAttribute('aria-expanded', nav.classList.toggle('open'));
document.querySelector('.skip').onclick = e => { e.preventDefault(); main.focus(); };
addEventListener('hashchange', () => { render(); main.focus({ preventScroll: true }); });
render();
}
