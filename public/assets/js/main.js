// ===== ServisPro — main.js =====

// Scroll progress + navbar
function onScroll() {
    const scrollTop = document.documentElement.scrollTop || document.body.scrollTop;
    const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    const progress = scrollHeight > 0 ? (scrollTop / scrollHeight) * 100 : 0;
    const bar = document.getElementById('scrollProgress');
    if (bar) bar.style.width = progress + '%';

    const navbar = document.querySelector('.navbar-custom');
    if (navbar) {
        if (scrollTop > 40) navbar.classList.add('scrolled');
        else navbar.classList.remove('scrolled');
    }

    // Subtle parallax on layers
    document.querySelectorAll('.parallax-layer').forEach(el => {
        const speed = parseFloat(el.dataset.speed || '0.25');
        el.style.transform = `translate3d(0, ${scrollTop * speed}px, 0)`;
    });

    // Active nav link by section
    const sections = document.querySelectorAll('section[id]');
    let current = '';
    sections.forEach(sec => {
        const top = sec.offsetTop - 120;
        if (scrollTop >= top) current = sec.getAttribute('id');
    });
    document.querySelectorAll('.navbar-nav .nav-link[href^="#"]').forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === '#' + current) link.classList.add('active');
    });
}

window.addEventListener('scroll', onScroll, { passive: true });
onScroll();

// Smooth anchor scroll with easing feel
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const id = this.getAttribute('href');
        if (!id || id === '#') return;
        const target = document.querySelector(id);
        if (!target) return;
        e.preventDefault();
        const navH = document.querySelector('.navbar-custom')?.offsetHeight || 70;
        const y = target.getBoundingClientRect().top + window.pageYOffset - navH - 8;
        window.scrollTo({ top: y, behavior: 'smooth' });
    });
});

document.addEventListener('DOMContentLoaded', () => {
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 750,
            easing: 'ease-out-cubic',
            once: true,
            mirror: false,
            offset: 60,
            delay: 40
        });
    }

    // Button ripple
    document.querySelectorAll('.btn-animated').forEach(btn => {
        btn.addEventListener('click', function (e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const ripple = document.createElement('span');
            ripple.style.cssText = `
                position:absolute;width:18px;height:18px;background:rgba(255,255,255,0.45);
                border-radius:50%;left:${x}px;top:${y}px;transform:translate(-50%,-50%) scale(0);
                animation:ripple 0.55s ease-out;pointer-events:none;`;
            this.style.position = 'relative';
            this.appendChild(ripple);
            setTimeout(() => ripple.remove(), 550);
        });
    });
});

const rippleStyle = document.createElement('style');
rippleStyle.textContent = `@keyframes ripple{to{transform:translate(-50%,-50%) scale(14);opacity:0}}`;
document.head.appendChild(rippleStyle);

// ===== THREE.JS 3D LAPTOP =====
function init3DComputer(containerId) {
    const container = document.getElementById(containerId);
    if (!container || typeof THREE === 'undefined') return null;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(42, container.clientWidth / container.clientHeight, 0.1, 100);
    camera.position.set(0, 1.6, 5.2);

    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    container.appendChild(renderer.domElement);

    const ambient = new THREE.AmbientLight(0xffffff, 0.55);
    scene.add(ambient);

    const dirLight = new THREE.DirectionalLight(0xffffff, 0.85);
    dirLight.position.set(4, 8, 6);
    dirLight.castShadow = true;
    scene.add(dirLight);

    const pointLight = new THREE.PointLight(0x0ea5e9, 0.45);
    pointLight.position.set(-2.5, 2.5, 3);
    scene.add(pointLight);

    const laptopGroup = new THREE.Group();

    // Base
    const baseMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, metalness: 0.65, roughness: 0.35 });
    const base = new THREE.Mesh(new THREE.BoxGeometry(3.2, 0.12, 2.15), baseMat);
    base.position.y = 0;
    base.castShadow = true;
    laptopGroup.add(base);

    // Trackpad
    const trackpad = new THREE.Mesh(
        new THREE.BoxGeometry(1.1, 0.02, 0.7),
        new THREE.MeshStandardMaterial({ color: 0x334155, metalness: 0.4, roughness: 0.5 })
    );
    trackpad.position.set(0, 0.08, 0.35);
    laptopGroup.add(trackpad);

    // Keyboard area
    const keyboard = new THREE.Mesh(
        new THREE.BoxGeometry(2.8, 0.03, 1.0),
        new THREE.MeshStandardMaterial({ color: 0x0f172a, metalness: 0.3, roughness: 0.6 })
    );
    keyboard.position.set(0, 0.08, -0.35);
    laptopGroup.add(keyboard);

    // Screen hinge
    const hinge = new THREE.Mesh(
        new THREE.BoxGeometry(3.0, 0.08, 0.12),
        new THREE.MeshStandardMaterial({ color: 0x0f172a, metalness: 0.8, roughness: 0.2 })
    );
    hinge.position.set(0, 0.12, -1.05);
    laptopGroup.add(hinge);

    // Screen body
    const screenGroup = new THREE.Group();
    screenGroup.position.set(0, 0.16, -1.05);
    screenGroup.rotation.x = -0.35;

    const screenBack = new THREE.Mesh(
        new THREE.BoxGeometry(3.15, 2.05, 0.08),
        new THREE.MeshStandardMaterial({ color: 0x1e293b, metalness: 0.7, roughness: 0.3 })
    );
    screenBack.position.y = 1.05;
    screenBack.castShadow = true;
    screenGroup.add(screenBack);

    // Display (glow)
    const display = new THREE.Mesh(
        new THREE.PlaneGeometry(2.9, 1.8),
        new THREE.MeshStandardMaterial({
            color: 0x1a56db,
            emissive: 0x0ea5e9,
            emissiveIntensity: 0.35,
            metalness: 0.1,
            roughness: 0.4,
            transparent: true,
            opacity: 0.92
        })
    );
    display.position.set(0, 1.05, 0.05);
    screenGroup.add(display);

    // Bezel
    const bezel = new THREE.Mesh(
        new THREE.BoxGeometry(3.0, 1.9, 0.02),
        new THREE.MeshStandardMaterial({ color: 0x0f172a })
    );
    bezel.position.set(0, 1.05, 0.04);
    screenGroup.add(bezel);

    laptopGroup.add(screenGroup);

    // Simple particles around
    const particleGeo = new THREE.BufferGeometry();
    const count = 80;
    const positions = new Float32Array(count * 3);
    for (let i = 0; i < count * 3; i++) {
        positions[i] = (Math.random() - 0.5) * 10;
    }
    particleGeo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    const particles = new THREE.Points(
        particleGeo,
        new THREE.PointsMaterial({ color: 0x38bdf8, size: 0.04, transparent: true, opacity: 0.5 })
    );
    scene.add(particles);

    laptopGroup.position.set(0.3, -0.3, 0);
    scene.add(laptopGroup);

    // Drag rotate
    let isDragging = false;
    let prevX = 0;
    let targetRotY = 0.25;
    let currentRotY = 0.25;

    container.addEventListener('mousedown', e => {
        isDragging = true;
        prevX = e.clientX;
    });
    window.addEventListener('mouseup', () => { isDragging = false; });
    window.addEventListener('mousemove', e => {
        if (!isDragging) return;
        const dx = e.clientX - prevX;
        targetRotY += dx * 0.008;
        prevX = e.clientX;
    });

    // Touch
    container.addEventListener('touchstart', e => {
        isDragging = true;
        prevX = e.touches[0].clientX;
    }, { passive: true });
    window.addEventListener('touchend', () => { isDragging = false; });
    window.addEventListener('touchmove', e => {
        if (!isDragging) return;
        const dx = e.touches[0].clientX - prevX;
        targetRotY += dx * 0.01;
        prevX = e.touches[0].clientX;
    }, { passive: true });

    let autoRotate = true;
    setTimeout(() => {
        container.addEventListener('mousedown', () => { autoRotate = false; });
        container.addEventListener('touchstart', () => { autoRotate = false; }, { passive: true });
    }, 100);

    function animate() {
        requestAnimationFrame(animate);

        if (autoRotate) targetRotY += 0.003;
        currentRotY += (targetRotY - currentRotY) * 0.08;
        laptopGroup.rotation.y = currentRotY;
        laptopGroup.rotation.x = Math.sin(Date.now() * 0.0008) * 0.04;
        laptopGroup.position.y = -0.3 + Math.sin(Date.now() * 0.0012) * 0.06;

        particles.rotation.y += 0.0008;
        particles.rotation.x += 0.0003;

        display.material.emissiveIntensity = 0.28 + Math.sin(Date.now() * 0.0025) * 0.12;

        renderer.render(scene, camera);
    }
    animate();

    window.addEventListener('resize', () => {
        if (!container.clientWidth) return;
        camera.aspect = container.clientWidth / container.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(container.clientWidth, container.clientHeight);
    });

    return { scene, camera, renderer, laptopGroup };
}

document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('canvas-3d')) {
        init3DComputer('canvas-3d');
    }
});

function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;
    if (!form.checkValidity()) {
        form.classList.add('was-validated');
        return false;
    }
    return true;
}

function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-bg-${type} border-0 show position-fixed bottom-0 end-0 m-3`;
    toast.style.zIndex = 9999;
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>`;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3500);
}

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        let base = '/';
        if (window.location.pathname.includes('/pages/')) {
            base = window.location.pathname.split('/pages/')[0] + '/';
        } else if (window.location.pathname.endsWith('index.php') || window.location.pathname.endsWith('/')) {
            base = window.location.pathname.replace(/index\.php$/, '').replace(/\/?$/, '/');
        }
        navigator.serviceWorker.register(base + 'sw.js', { scope: base })
            .then(reg => console.log('SW registered:', reg.scope))
            .catch(err => console.log('SW failed:', err));
    });
}
