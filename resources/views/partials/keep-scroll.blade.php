{{-- Garde la position de défilement après un rechargement ou l'envoi d'un formulaire
     qui revient sur la même page. Inclus dans les layouts et la landing. --}}
<script>
(function () {
    var KEY = 'keepScroll';
    var MAX_AGE = 60 * 1000; // on ne restaure que si l'on revient sur la page dans la minute

    function save() {
        try {
            var sidebar = document.querySelector('.sidebar');
            sessionStorage.setItem(KEY, JSON.stringify({
                path: location.pathname,
                y: window.scrollY,
                sidebar: sidebar ? sidebar.scrollTop : 0,
                t: Date.now()
            }));
        } catch (e) {}
    }

    function restore() {
        var data;
        try { data = JSON.parse(sessionStorage.getItem(KEY) || 'null'); } catch (e) { return; }
        if (!data || data.path !== location.pathname || Date.now() - data.t > MAX_AGE) return;
        if (location.hash) return; // une ancre (#contact…) garde la priorité

        var sidebar = document.querySelector('.sidebar');
        if (sidebar) sidebar.scrollTop = data.sidebar || 0;
        window.scrollTo({ top: data.y, left: 0, behavior: 'instant' });
    }

    // Bloque le retour en haut automatique du navigateur, on gère nous-mêmes
    if ('scrollRestoration' in history) history.scrollRestoration = 'manual';

    window.addEventListener('pagehide', save);
    window.addEventListener('beforeunload', save);
    document.addEventListener('submit', save, true);

    // Une première fois dès que le HTML est prêt, puis après les images/graphiques
    // (qui peuvent agrandir la page et décaler la position)
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', restore);
    } else {
        restore();
    }
    var userMoved = false;
    ['wheel', 'touchmove', 'keydown', 'mousedown'].forEach(function (ev) {
        window.addEventListener(ev, function () { userMoved = true; }, { once: true, passive: true });
    });
    window.addEventListener('load', function () {
        setTimeout(function () { if (!userMoved) restore(); }, 50);
    });
})();
</script>
