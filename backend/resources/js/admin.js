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
            const items = data.map((activity) => {
                const item = document.createElement('li');
                item.className = 'flex items-start justify-between gap-3 border-b border-border/60 py-2 last:border-b-0';
                item.textContent = `${activity.user} ${activity.description} · ${activity.time}`;
                return item;
            });

            if (!items.length) {
                const item = document.createElement('li');
                item.className = 'py-2 text-sm text-muted-foreground';
                item.textContent = 'Belum ada aktivitas.';
                items.push(item);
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
