/**
 * FC Zlínsko - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function () {

    // =========================================
    // Mobile menu - build dropdown from nav links
    // =========================================
    const mobileToggle = document.querySelector('.mobile-toggle');
    const headerEl = document.querySelector('.header');
    if (mobileToggle && headerEl) {
        const dropdown = document.createElement('div');
        dropdown.className = 'mobile-dropdown';
        document.querySelectorAll('.nav-left a, .nav-right a').forEach(function (link) {
            const a = document.createElement('a');
            a.href = link.href;
            a.textContent = link.textContent;
            dropdown.appendChild(a);
        });
        headerEl.appendChild(dropdown);

        mobileToggle.addEventListener('click', function () {
            const isOpen = dropdown.classList.toggle('open');
            const spans = mobileToggle.querySelectorAll('span');
            if (isOpen) {
                spans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
                spans[1].style.opacity = '0';
                spans[2].style.transform = 'rotate(-45deg) translate(5px, -5px)';
            } else {
                spans[0].style.transform = '';
                spans[1].style.opacity = '';
                spans[2].style.transform = '';
            }
        });

        dropdown.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                dropdown.classList.remove('open');
                const spans = mobileToggle.querySelectorAll('span');
                spans[0].style.transform = '';
                spans[1].style.opacity = '';
                spans[2].style.transform = '';
            });
        });
    }

    // =========================================
    // Scroll reveal animation
    // =========================================
    const revealObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, { threshold: 0.15 });

    document.querySelectorAll('.reveal').forEach(function (el) {
        revealObserver.observe(el);
    });

    // =========================================
    // News carousel (supports multiple grids)
    // =========================================
    var carousels = {};
    document.querySelectorAll('.news-grid').forEach(function (grid) {
        var id = grid.id;
        if (!id) return;
        var cards = grid.querySelectorAll('.news-card');
        var dotsEl = document.getElementById(id.replace('newsGrid', 'dots'));
        if (!dotsEl || cards.length === 0) return;
        carousels[id] = { cards: cards, dotsEl: dotsEl, current: 0 };
        cards.forEach(function (card, i) {
            var dot = document.createElement('button');
            dot.className = 'carousel-dot' + (i === 0 ? ' active' : '');
            dot.onclick = function () { goToSlideFor(id, i); };
            dotsEl.appendChild(dot);
        });
    });

    window.goToSlideFor = function (gridId, index) {
        var c = carousels[gridId];
        if (!c) return;
        c.cards[c.current].classList.remove('carousel-active');
        c.dotsEl.children[c.current].classList.remove('active');
        c.current = (index + c.cards.length) % c.cards.length;
        c.cards[c.current].classList.add('carousel-active');
        c.dotsEl.children[c.current].classList.add('active');
    };

    window.changeSlideFor = function (gridId, dir) {
        var c = carousels[gridId];
        if (!c) return;
        goToSlideFor(gridId, c.current + dir);
    };

    // Auto-rotate every 5s
    Object.keys(carousels).forEach(function (id) {
        setInterval(function () { changeSlideFor(id, 1); }, 5000);
    });

});
