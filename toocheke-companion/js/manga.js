jQuery(document).ready(function ($) {

    // check native support
    jQuery('#support').text(jQuery.fullscreen.isNativelySupported() ? 'supports' : 'doesn\'t support');

    const $fsButton = jQuery('#btn-fullscreen');
    const fsIconHtml = $fsButton.find('svg').prop('outerHTML');
    const fsLabelText = $fsButton.find('.icon-text').text();
    const fsExitLabel = $fsButton.attr('data-exit-label') || 'Exit';
    const fsExitIconHtml = '<svg id="fullsreen-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="70" height="70" class="fullscreen-icon right"><path class="full-screen-path" d="M224 224 96 224 96 192 192 192 192 96 224 96ZM288 96 320 96 320 192 416 192 416 224 288 224ZM224 416 192 416 192 320 96 320 96 288 224 288ZM288 288 416 288 416 320 320 320 320 416 288 416ZM10.73 -10.73 223.73 202.27 202.27 223.73 -10.73 10.73ZM522.73 10.73 309.73 223.73 288.27 202.27 501.27 -10.73ZM-10.73 501.27 202.27 288.27 223.73 309.73 10.73 522.73ZM501.27 522.73 288.27 309.73 309.73 288.27 522.73 501.27Z"></path></svg>';

    $fsButton.on('click', function () {
        if (jQuery.fullscreen.isFullScreen()) {
            jQuery.fullscreen.exit();
        } else {
            jQuery('main').fullscreen();
        }
        return false;
    });

    jQuery(document).on('fscreenchange', function () {
        const isFull = jQuery.fullscreen.isFullScreen();
        $fsButton.find('svg').replaceWith(isFull ? fsExitIconHtml : fsIconHtml);
        $fsButton.find('.icon-text').text(isFull ? fsExitLabel : fsLabelText);
    });

    const swiperEl = document.getElementById('manga-swiper');
    const loader = document.getElementById('swiper-loader-container');
    const wrapperEl = document.getElementById('manga-swiper-wrapper');

    if (!swiperEl) {
        return;
    }

    const isRTL = swiperEl.dataset.rtl === '1';
    const desktopSlides = Math.max(parseInt(swiperEl.dataset.desktopSlides || '2', 10), 2);

    let currentMode = null;

    function isMobile() {
        return window.innerWidth < 768;
    }

    function getCurrentSlidesPerView() {
        if (isMobile()) {
            return 1;
        }
        return jQuery('.manga-reader-container').hasClass('two-pages') ? desktopSlides : 1;
    }

    function applyDirectionAttributes() {
        // On mobile we always use ltr to prevent Swiper's vertical mode
        // from inverting touch coordinates in RTL, which causes swipe to break.
        // On desktop we restore rtl if the setting is enabled.
        const dir = isMobile() ? 'ltr' : (isRTL ? 'rtl' : 'ltr');

        if (wrapperEl) {
            wrapperEl.setAttribute('dir', dir);
        }

        if (!isMobile() && isRTL) {
            swiperEl.setAttribute('rtl', 'true');
        } else {
            swiperEl.removeAttribute('rtl');
        }
    }

    function initSwiper() {
        applyDirectionAttributes();

        const slidesPerView = getCurrentSlidesPerView();

        Object.assign(swiperEl, {
            direction: isMobile() ? 'vertical' : 'horizontal',
            slidesPerView: slidesPerView,
            slidesPerGroup: slidesPerView,
            spaceBetween: 0,
            zoom: true,
            navigation: true,
            keyboard: { enabled: true },
            pagination: { type: 'progressbar' },
            simulateTouch: true,
            allowTouchMove: true,
            a11y: {
                enabled: true,
                slideLabelMessage: 'Page {{index}} of {{slidesLength}}',
            },
        });

        swiperEl.initialize();

        const swiper = swiperEl.swiper;
        if (!swiper) {
            return;
        }

        currentMode = isMobile() ? 'mobile' : 'desktop';
        setupSwiper(swiper);
    }

    function destroyAndReinit() {
        if (swiperEl.swiper && !swiperEl.swiper.destroyed) {
            swiperEl.swiper.destroy(true, true);
        }
        initSwiper();
    }

    function reInitIfModeChanged() {
        const newMode = isMobile() ? 'mobile' : 'desktop';
        if (newMode !== currentMode) {
            destroyAndReinit();
        }
    }

    function setupSwiper(swiper) {
        const totalSlides = jQuery('swiper-container swiper-slide').length;
        let current = swiper.realIndex + 1;

        jQuery('.swiper-pagination').text(current + '/' + totalSlides);

        swiper.on('realIndexChange', function () {
            current = swiper.realIndex + 1;
            if (current > totalSlides) {
                current = 1;
            }
            jQuery('.swiper-pagination').text(current + '/' + totalSlides);
        });

        swiper.on('tap', function (swiperInstance, e) {
            if (e.target && e.target.tagName.toLowerCase() === 'img') {
                jQuery('.manga-page-nav').toggleClass('d-block');
            }
        });

        bindLoader();
        markPageLoading();
        preloadAhead(swiper);
        swiper.on('slideChange', function () {
            preloadAhead(swiper);
        });
    }

    function markPageLoading() {
        swiperEl.querySelectorAll('swiper-slide img').forEach(img => {
            const box = img.closest('.swiper-zoom-container');
            if (!box || (img.complete && img.naturalWidth > 0)) {
                return;
            }
            box.classList.add('is-loading');
            const done = () => box.classList.remove('is-loading');
            img.addEventListener('load', done, { once: true });
            img.addEventListener('error', done, { once: true });
        });
    }

    function preloadAhead(swiper) {
        const slides = swiper.slides;
        const start = Math.max(0, swiper.activeIndex - 1);
        const end = Math.min(slides.length - 1, swiper.activeIndex + getCurrentSlidesPerView() + 2);
        for (let i = start; i <= end; i++) {
            const img = slides[i].querySelector('img');
            if (img && img.loading === 'lazy') {
                img.loading = 'eager';
            }
        }
    }

    function bindLoader() {
        const images = Array.from(swiperEl.querySelectorAll('swiper-slide img')).filter(img => img.loading !== 'lazy');
        let loadedCount = 0;

        if (images.length === 0) {
            hideLoader();
            return;
        }

        images.forEach(img => {
            if (img.complete) {
                increment();
            } else {
                img.addEventListener('load', increment, { once: true });
                img.addEventListener('error', increment, { once: true });
            }
        });

        function increment() {
            loadedCount++;
            if (loadedCount === images.length) {
                hideLoader();
            }
        }
    }

    function hideLoader() {
        if (loader) {
            loader.classList.add('loaded');
        }
    }

    const PAGE_MODE_KEY = 'toochekeMangaPageMode';

    function getSavedPageMode() {
        try {
            return window.localStorage.getItem(PAGE_MODE_KEY);
        } catch (e) {
            return null;
        }
    }

    function savePageMode(mode) {
        try {
            window.localStorage.setItem(PAGE_MODE_KEY, mode);
        } catch (e) {
            return;
        }
    }

    const savedPageMode = getSavedPageMode();
    if (savedPageMode === 'one') {
        jQuery('.manga-reader-container').removeClass('two-pages');
    } else if (savedPageMode === 'two' && !isMobile()) {
        jQuery('.manga-reader-container').addClass('two-pages');
    }

    // One page / two page toggle buttons
    jQuery("#btn-one-page").on("click", function () {
        savePageMode('one');
        jQuery('.manga-reader-container').removeClass('two-pages');
        if (swiperEl.swiper) {
            swiperEl.swiper.params.slidesPerView = 1;
            swiperEl.swiper.params.slidesPerGroup = 1;
            swiperEl.swiper.update();
        }
    });

    jQuery("#btn-two-pages").on("click", function () {
        if (isMobile()) {
            return; // two-page mode not applicable on mobile
        }
        savePageMode('two');
        jQuery('.manga-reader-container').addClass('two-pages');
        if (swiperEl.swiper) {
            swiperEl.swiper.params.slidesPerView = desktopSlides;
            swiperEl.swiper.params.slidesPerGroup = desktopSlides;
            swiperEl.swiper.update();
        }
    });

    // Initialize on page load
    initSwiper();

    // Reinitialize if viewport crosses the mobile/desktop boundary
    let resizeTimer;
    window.addEventListener('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(reInitIfModeChanged, 150);
    });

});