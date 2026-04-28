// =============================================
// FitZone - Main JavaScript
// =============================================

document.addEventListener('DOMContentLoaded', function () {

    // --- Mobile Nav Toggle ---
    const navToggle = document.getElementById('navToggle');
    const navLinks  = document.getElementById('navLinks');
    if (navToggle && navLinks) {
        navToggle.addEventListener('click', () => navLinks.classList.toggle('open'));
    }

    // --- Auto-dismiss flash messages ---
    const flash = document.querySelector('.flash');
    if (flash) setTimeout(() => flash.remove(), 5000);

    // --- Smooth scroll for anchor links ---
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', e => {
            const target = document.querySelector(a.getAttribute('href'));
            if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth' }); }
        });
    });

    // --- Animate stats counter ---
    const counters = document.querySelectorAll('.counter');
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                const target = parseInt(el.dataset.target);
                let count = 0;
                const step = Math.ceil(target / 60);
                const timer = setInterval(() => {
                    count += step;
                    if (count >= target) { el.textContent = target + (el.dataset.suffix || ''); clearInterval(timer); }
                    else el.textContent = count + (el.dataset.suffix || '');
                }, 20);
                observer.unobserve(el);
            }
        });
    });
    counters.forEach(c => observer.observe(c));

    // --- Confirm delete ---
    document.querySelectorAll('[data-confirm]').forEach(btn => {
        btn.addEventListener('click', e => {
            if (!confirm(btn.dataset.confirm || 'Are you sure?')) e.preventDefault();
        });
    });

    // --- Active nav link ---
    const currentPath = window.location.pathname;
    document.querySelectorAll('.nav-links a, .sidebar-nav a').forEach(a => {
        if (a.getAttribute('href') && currentPath.includes(a.getAttribute('href').split('/').pop().replace('.php',''))) {
            a.classList.add('active');
        }
    });
});
