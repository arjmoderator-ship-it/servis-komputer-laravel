// FULL-PAGE SCROLL CRAFT
(function () {
    const root = document.getElementById('scrollCraft');
    if (!root) return;

    const scenes = {
        outside: root.querySelector('.sc-outside'),
        doorway: root.querySelector('.sc-doorway'),
        inside: root.querySelector('.sc-inside')
    };
    const doorL = root.querySelector('.sc-door-l');
    const doorR = root.querySelector('.sc-door-r');
    const doorLight = root.querySelector('.sc-door-light');
    const doorWrap = root.querySelector('.sc-door-wrap');
    const doorFrame = root.querySelector('.sc-door-frame');
    const building = root.querySelector('.sc-building');
    const copyOut = root.querySelector('.sc-outside .sc-copy');
    const dots = root.querySelectorAll('.sc-dots i');
    const bar = root.querySelector('.sc-bar-fill');

    function smooth(a, b, t) {
        if (t <= a) return 0;
        if (t >= b) return 1;
        const x = (t - a) / (b - a);
        return x * x * (3 - 2 * x);
    }

    function progress() {
        const rect = root.getBoundingClientRect();
        const total = root.offsetHeight - window.innerHeight;
        if (total <= 0) return 0;
        return Math.max(0, Math.min(1, -rect.top / total));
    }

    function render() {
        const p = progress();

        // Phase ranges (full page blend)
        // 0.00–0.30 outside
        // 0.20–0.60 doorway (zoom + open)
        // 0.55–1.00 inside
        const outOp = 1 - smooth(0.18, 0.35, p);
        const doorOp = smooth(0.18, 0.32, p) * (1 - smooth(0.55, 0.72, p));
        const inOp = smooth(0.55, 0.72, p);

        if (scenes.outside) {
            scenes.outside.style.opacity = outOp.toFixed(3);
            // parallax building slightly closer
            if (building) {
                const z = 1 + smooth(0, 0.3, p) * 0.25;
                building.style.transform = 'translateX(-50%) scale(' + z.toFixed(3) + ')';
            }
            if (copyOut) {
                copyOut.style.opacity = (1 - smooth(0.1, 0.28, p)).toFixed(3);
                copyOut.style.transform = 'translateY(' + (-30 * smooth(0.05, 0.3, p)).toFixed(1) + 'px)';
            }
        }
        if (scenes.doorway) {
            scenes.doorway.style.opacity = doorOp.toFixed(3);
        }
        if (scenes.inside) {
            scenes.inside.style.opacity = inOp.toFixed(3);
        }

        // Zoom into door
        const zoom = 1 + smooth(0.22, 0.55, p) * 1.15;
        if (doorWrap) doorWrap.style.transform = 'scale(' + zoom.toFixed(3) + ')';
        if (doorFrame) doorFrame.style.transform = 'scale(' + (1 + smooth(0.25, 0.5, p) * 0.15).toFixed(3) + ')';

        // Open doors
        const open = smooth(0.32, 0.58, p);
        if (doorL) doorL.style.transform = 'perspective(900px) rotateY(' + (-85 * open).toFixed(1) + 'deg)';
        if (doorR) doorR.style.transform = 'perspective(900px) rotateY(' + (85 * open).toFixed(1) + 'deg)';
        if (doorLight) doorLight.style.opacity = (open * 0.95).toFixed(3);

        // UI
        const phase = p < 0.32 ? 0 : p < 0.62 ? 1 : 2;
        dots.forEach(function (d, i) {
            d.classList.toggle('active', i === phase);
        });
        if (bar) bar.style.width = (p * 100).toFixed(1) + '%';
    }

    var ticking = false;
    function onScroll() {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(function () {
            render();
            ticking = false;
        });
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
    render();
})();
