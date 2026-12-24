const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
const toggle = document.getElementById('menu-toggle');

function setSidebar(open) {
    sidebar?.classList.toggle('-translate-x-full', !open);
    overlay?.classList.toggle('hidden', !open);
    toggle?.setAttribute('aria-expanded', String(open));
}

toggle?.addEventListener('click', () => {
    setSidebar(toggle.getAttribute('aria-expanded') !== 'true');
});

overlay?.addEventListener('click', () => setSidebar(false));

const sidebarClose = document.getElementById('sidebar-close');
sidebarClose?.addEventListener('click', () => setSidebar(false));

// Sidebar menu website (tampilan pengguna)
const webSidebar = document.getElementById('website-sidebar');
const webOverlay = document.getElementById('website-overlay');
const webToggle = document.getElementById('website-menu-toggle');
const webMainWrapper = document.getElementById('user-main-wrapper');
const desktopQuery = window.matchMedia('(min-width: 1024px)');
let webSidebarOpen = desktopQuery.matches;

function setWebSidebar(open) {
    webSidebarOpen = open;
    const desktop = desktopQuery.matches;

    webSidebar?.classList.toggle('-translate-x-full', !open);
    webSidebar?.classList.toggle('lg:-translate-x-full', !open && desktop);
    webSidebar?.classList.toggle('lg:translate-x-0', open || !desktop);
    webOverlay?.classList.toggle('hidden', !open || desktop);
    webMainWrapper?.classList.toggle('lg:pl-0', !open && desktop);
    webMainWrapper?.classList.toggle('lg:pl-64', open || !desktop);
    webToggle?.setAttribute('aria-expanded', String(open));

    if (webSidebar) {
        webSidebar.inert = !open;
    }
}

setWebSidebar(webSidebarOpen);

desktopQuery.addEventListener('change', (event) => {
    setWebSidebar(event.matches);
});

webToggle?.addEventListener('click', () => {
    setWebSidebar(!webSidebarOpen);
});

webOverlay?.addEventListener('click', () => setWebSidebar(false));

const webSidebarClose = document.getElementById('website-sidebar-close');
webSidebarClose?.addEventListener('click', () => setWebSidebar(false));

document.getElementById('theme-toggle')?.addEventListener('click', () => {
    const dark = document.documentElement.classList.toggle('dark');

    try {
        localStorage.setItem('theme', dark ? 'dark' : 'light');
    } catch (e) {
        // localStorage bisa diblokir; tema tetap berlaku untuk sesi ini.
    }

    window.dispatchEvent(new Event('theme-changed'));
});

document.addEventListener('click', (event) => {
    document.querySelectorAll('details[data-dropdown][open]').forEach((dropdown) => {
        if (!dropdown.contains(event.target)) {
            dropdown.open = false;
        }
    });
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;

    setSidebar(false);
    setWebSidebar(false);
    document.querySelectorAll('details[data-dropdown]').forEach((dropdown) => {
        dropdown.open = false;
    });
});

const clock = document.getElementById('clock');
if (clock) {
    const tick = () => {
        clock.textContent = new Date().toLocaleString('id-ID', {
            timeZone: 'Asia/Jakarta',
            dateStyle: 'full',
            timeStyle: 'medium',
        });
    };

    tick();
    setInterval(tick, 1000);
}

const activityList = document.getElementById('activities');
if (activityList) {
    const activityLine = document.getElementById('activities-line');
    const avatarTones = [
        'bg-blue-600 text-white',
        'bg-indigo-600 text-white',
        'bg-violet-600 text-white',
        'bg-sky-600 text-white',
    ];
    let activityTimer = null;

    const loadActivities = async () => {
        try {
            const response = await fetch(activityList.dataset.url, {
                headers: { Accept: 'application/json' },
            });

            if (!response.ok) {
                throw new Error(response.status);
            }

            const data = await response.json();
            const renderActivity = (activity) => {
                const item = document.createElement('li');
                item.className = 'relative flex items-start gap-3 py-2.5';

                const nameText = activity.user || 'Pengguna';
                const toneSeed = [...nameText].reduce((sum, ch) => sum + ch.codePointAt(0), 0);
                const avatar = document.createElement('span');
                avatar.className = 'relative z-10 flex h-8 w-8 shrink-0 select-none items-center justify-center overflow-hidden rounded-full text-xs font-semibold ' + avatarTones[toneSeed % avatarTones.length];
                avatar.setAttribute('aria-hidden', 'true');
                avatar.textContent = nameText.trim().charAt(0).toUpperCase();

                if (activity.photo) {
                    const photo = document.createElement('img');
                    photo.src = activity.photo;
                    photo.alt = '';
                    photo.loading = 'lazy';
                    photo.className = 'absolute inset-0 h-full w-full object-cover';
                    photo.addEventListener('error', () => photo.remove());
                    avatar.append(photo);
                }

                const body = document.createElement('div');
                body.className = 'min-w-0 flex-1';

                const text = document.createElement('p');
                text.className = 'text-sm leading-snug text-slate-700 dark:text-slate-200';

                const name = document.createElement('span');
                name.className = 'font-semibold text-slate-900 dark:text-slate-50';
                name.textContent = nameText;

                text.append(name, ' ' + activity.description);

                const time = document.createElement('p');
                time.className = 'mt-0.5 text-xs text-muted-foreground';
                time.textContent = activity.time;

                body.append(text, time);
                item.append(avatar, body);

                return item;
            };

            const items = data.map(renderActivity);

            if (!items.length) {
                const item = document.createElement('li');
                item.className = 'py-8 text-center text-sm text-muted-foreground';
                item.textContent = 'Belum ada aktivitas.';
                items.push(item);
            }

            if (activityLine) {
                activityLine.classList.toggle('hidden', !data.length);
            }

            activityList.replaceChildren(...items);
        } catch (error) {
            console.error('Gagal memuat aktivitas', error);
        } finally {
            activityTimer = setTimeout(loadActivities, 10000);
        }
    };

    loadActivities();

    window.addEventListener('beforeunload', () => {
        if (activityTimer) clearTimeout(activityTimer);
    });
}
