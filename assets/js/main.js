(() => {
    const menuToggle = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('.primary-navigation');

    if (menuToggle && navigation) {
        const closeMenu = () => {
            menuToggle.setAttribute('aria-expanded', 'false');
            menuToggle.setAttribute('aria-label', 'Open navigation menu');
            navigation.classList.remove('is-open');
        };

        menuToggle.addEventListener('click', () => {
            const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', String(!isOpen));
            menuToggle.setAttribute('aria-label', isOpen ? 'Open navigation menu' : 'Close navigation menu');
            navigation.classList.toggle('is-open', !isOpen);
            if (!isOpen) navigation.querySelector('a')?.focus();
        });

        navigation.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeMenu));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
                closeMenu();
                menuToggle.focus();
            }
        });
        document.addEventListener('click', (event) => {
            if (menuToggle.getAttribute('aria-expanded') === 'true'
                && !navigation.contains(event.target)
                && !menuToggle.contains(event.target)) closeMenu();
        });
    }

    const tabButtons = Array.from(document.querySelectorAll('[role="tab"]'));
    const tabPanels = Array.from(document.querySelectorAll('[role="tabpanel"]'));
    const selectTab = (selectedTab, moveFocus = false) => {
        tabButtons.forEach((tab) => {
            const isSelected = tab === selectedTab;
            tab.setAttribute('aria-selected', String(isSelected));
            tab.tabIndex = isSelected ? 0 : -1;
        });
        tabPanels.forEach((panel) => {
            panel.hidden = panel.id !== selectedTab.getAttribute('aria-controls');
        });
        if (moveFocus) selectedTab.focus();
    };

    tabButtons.forEach((tab, index) => {
        tab.addEventListener('click', () => selectTab(tab));
        tab.addEventListener('keydown', (event) => {
            let nextIndex = index;
            if (event.key === 'ArrowRight') nextIndex = (index + 1) % tabButtons.length;
            else if (event.key === 'ArrowLeft') nextIndex = (index - 1 + tabButtons.length) % tabButtons.length;
            else if (event.key === 'Home') nextIndex = 0;
            else if (event.key === 'End') nextIndex = tabButtons.length - 1;
            else return;
            event.preventDefault();
            selectTab(tabButtons[nextIndex], true);
        });
    });

    document.querySelectorAll('[data-preference]').forEach((link) => {
        link.addEventListener('click', () => {
            const preference = document.querySelector('#contact-preference');
            if (preference) preference.value = link.dataset.preference;
        });
    });

    document.querySelectorAll('.faq-item').forEach((item) => {
        const summary = item.querySelector('summary');
        const answer = item.querySelector('p');
        if (!summary || !answer) return;
        summary.addEventListener('click', (event) => {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            event.preventDefault();
            const willOpen = !item.open;
            if (willOpen) {
                item.open = true;
                const animation = answer.animate(
                    [{ height: '0px', opacity: 0, marginTop: '-1px' }, { height: `${answer.scrollHeight}px`, opacity: 1, marginTop: '0px' }],
                    { duration: 240, easing: 'ease-out' }
                );
                animation.onfinish = () => { answer.style.height = ''; answer.style.opacity = ''; answer.style.marginTop = ''; };
            } else {
                const animation = answer.animate(
                    [{ height: `${answer.offsetHeight}px`, opacity: 1 }, { height: '0px', opacity: 0 }],
                    { duration: 180, easing: 'ease-in' }
                );
                animation.onfinish = () => { item.open = false; answer.style.height = ''; answer.style.opacity = ''; };
            }
        });
    });

    const backToTop = document.querySelector('.back-to-top');
    if (backToTop) {
        const updateBackToTop = () => backToTop.classList.toggle('is-visible', window.scrollY > 500);
        window.addEventListener('scroll', updateBackToTop, { passive: true });
        updateBackToTop();
    }

    const revealElements = document.querySelectorAll('[data-reveal]');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if ('IntersectionObserver' in window && !reduceMotion) {
        const observer = new IntersectionObserver((entries, currentObserver) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    currentObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        revealElements.forEach((element) => observer.observe(element));
    } else {
        revealElements.forEach((element) => element.classList.add('is-visible'));
    }

    const galleryButtons = Array.from(document.querySelectorAll('[data-gallery-image]'));
    const lightbox = document.querySelector('.lightbox');
    const lightboxImage = document.querySelector('.lightbox-image');
    const lightboxCaption = document.querySelector('.lightbox-caption');
    if (galleryButtons.length && lightbox && lightboxImage && lightboxCaption) {
        let activeImage = 0;
        const showImage = (index) => {
            activeImage = (index + galleryButtons.length) % galleryButtons.length;
            const button = galleryButtons[activeImage];
            lightboxImage.src = button.dataset.galleryImage;
            lightboxImage.alt = button.dataset.galleryAlt || '';
            lightboxCaption.textContent = button.querySelector('.gallery-label')?.textContent || 'Illustrative image';
        };

        galleryButtons.forEach((button, index) => button.addEventListener('click', () => {
            showImage(index);
            lightbox.showModal();
        }));
        document.querySelector('.lightbox-close')?.addEventListener('click', () => lightbox.close());
        document.querySelector('.lightbox-prev')?.addEventListener('click', () => showImage(activeImage - 1));
        document.querySelector('.lightbox-next')?.addEventListener('click', () => showImage(activeImage + 1));
        lightbox.addEventListener('click', (event) => {
            if (event.target === lightbox) lightbox.close();
        });
        lightbox.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') showImage(activeImage - 1);
            if (event.key === 'ArrowRight') showImage(activeImage + 1);
        });
        lightbox.addEventListener('close', () => {
            lightboxImage.removeAttribute('src');
            galleryButtons[activeImage].focus();
        });
    }
})();
