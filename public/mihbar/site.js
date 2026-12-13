const root = document.documentElement;
const byId = id => document.getElementById(id);
const sections = document.querySelector('.sections');
const desktop = matchMedia('(min-width: 960px)');
function resizeMenu() { sections.open = desktop.matches; }
resizeMenu();
desktop.addEventListener('change', resizeMenu);
const search = byId('search');
function closeMenus(target) {
    document.querySelectorAll('header details').forEach(menu => {
        if (!(menu === sections && desktop.matches) && !menu.contains(target)) menu.open = false;
    });
    if (!search.contains(target) && !byId('find').contains(target)) {
        search.hidden = true;
        byId('find').setAttribute('aria-expanded','false');
    }
}
document.addEventListener('click', event => closeMenus(event.target));
document.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
        if (!search.hidden) byId('find').focus();
        event.target.closest('details')?.querySelector('summary')?.focus();
        closeMenus(null);
    }
});
byId('find').onclick = () => {
    search.hidden = !search.hidden;
    byId('find').setAttribute('aria-expanded',String(!search.hidden));
    if (!search.hidden) search.querySelector('input').focus();
};
byId('theme').onclick = () => {
    const current = root.dataset.theme || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    root.dataset.theme = current === 'dark' ? 'light' : 'dark';
    try { localStorage.setItem('mihbar.theme', root.dataset.theme); } catch {}
};
function bookmarks() {
    try {
        return JSON.parse(localStorage.getItem('mihbar.saved') || '[]').filter(item =>
            new URL(item.url).origin === location.origin && new URL(item.image).origin === location.origin);
    } catch { return []; }
}
function persist(items) {
    try { localStorage.setItem('mihbar.saved', JSON.stringify(items)); }
    catch { alert('تعذّر الحفظ. تحقق من سماح المتصفح بالتخزين المحلي.'); }
    render();
}
const save = byId('save');
const list = byId('saved-list');
if (save) save.onclick = () => {
    const items = bookmarks();
    const filtered = items.filter(item => item.id !== save.dataset.id);
    if (filtered.length === items.length) filtered.unshift({
        id: save.dataset.id, url: location.origin + location.pathname,
        title: document.querySelector('h1').textContent, image: save.dataset.image
    });
    persist(filtered);
};
function render() {
    const items = bookmarks();
    if (save) {
        const active = items.some(item => item.id === save.dataset.id);
        save.setAttribute('aria-pressed',String(active));
        save.querySelector('span').textContent = active ? '✓ محفوظ' : 'حفظ';
    }
    if (!list) return;
    list.replaceChildren();
    byId('empty').hidden = items.length > 0;
    for (const item of items) {
        const card = document.createElement('div');
        const link = document.createElement('a');
        link.href = item.url;
        link.className = 'story';
        const img = new Image();
        img.src = item.image;
        img.alt = '';
        const title = document.createElement('h3');
        title.textContent = item.title;
        link.append(img, title);
        const remove = document.createElement('button');
        remove.textContent = 'إزالة من المحفوظات';
        remove.onclick = () => persist(bookmarks().filter(other => other.id !== item.id));
        card.append(link, remove);
        list.append(card);
    }
}
window.addEventListener('pageshow',render);
window.addEventListener('storage',render);
render();
