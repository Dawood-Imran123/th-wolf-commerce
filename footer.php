<!-- Font Awesome 6 CDN for Real Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- =====================================================================
     SECTION 9 — FOOTER
====================================================================== -->
<style>
    .footer-section {
        position: relative;
        width: 100%;
        padding: 80px 5% 30px;
        background: var(--bg);
        border-top: 1px solid rgba(7, 214, 160, 0.06);
        overflow: hidden;
        isolation: isolate;
    }

    .footer-section__bg {
        position: absolute;
        inset: 0;
        pointer-events: none;
        background:
            radial-gradient(circle at 20% 20%, rgba(7, 214, 160, 0.03), transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(7, 214, 160, 0.02), transparent 50%);
    }

    .footer-section__inner {
        max-width: 1380px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: 1.5fr 0.8fr 1.2fr 1.4fr 1.5fr;
        gap: 30px;
    }

    .footer-brand {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .footer-brand__logo {
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        font-size: 22px;
        color: var(--ink);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .footer-brand__logo .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--pink);
        box-shadow: 0 0 12px var(--pink);
    }

    .footer-brand__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        color: var(--muted);
        line-height: 1.6;
        max-width: 300px;
    }

    .footer-social {
        display: flex;
        gap: 14px;
        margin-top: 6px;
    }

    .footer-social a {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.06);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--muted);
        font-size: 16px;
        transition: all 0.3s;
        text-decoration: none;
    }

    .footer-social a:hover {
        border-color: var(--pink);
        color: var(--pink);
        box-shadow: 0 0 20px rgba(7, 214, 160, 0.1);
    }

    .footer-col h4,
    .footer-newsletter h4 {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 15px;
        color: var(--ink);
        margin-bottom: 16px;
    }

    .footer-col ul {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 10px;
        padding: 0;
        margin: 0;
    }

    .footer-col ul a {
        color: var(--muted);
        text-decoration: none;
        font-size: 14px;
        transition: color 0.3s;
    }

    .footer-col ul a:hover {
        color: var(--pink);
    }

    /* ----- FOOTER CONTACT INFORMATION ----- */
    .footer-contact {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .footer-contact__item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        color: var(--muted);
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        line-height: 1.7;
    }

    .footer-contact__icon {
        flex: 0 0 34px;
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(7, 214, 160, 0.16);
        border-radius: 50%;
        color: var(--pink);
        font-size: 13px;
        transition: all 0.3s ease;
    }

    .footer-contact__item:hover .footer-contact__icon {
        background: rgba(7, 214, 160, 0.08);
        box-shadow: 0 0 18px rgba(7, 214, 160, 0.12);
    }

    .footer-contact__content {
        min-width: 0;
        flex: 1;
    }

    .footer-contact__content strong {
        display: block;
        color: var(--ink);
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 3px;
    }

    .footer-contact__content a,
    .footer-contact__content address {
        color: var(--muted);
        text-decoration: none;
        font-style: normal;
        transition: color 0.3s ease;
        overflow-wrap: anywhere;
    }

    .footer-contact__content a:hover {
        color: var(--pink);
    }

    .footer-contact__phones {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 3px;
        line-height: 1.9;
    }

    .footer-contact__phones .phone-separator {
        color: var(--pink);
        margin: 0 3px;
    }

    .footer-contact__map {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 5px;
        font-size: 12px;
        color: var(--pink) !important;
    }

    .footer-contact__map:hover {
        text-decoration: underline;
    }

    /* ----- NEWSLETTER ----- */
    .footer-newsletter p {
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        color: var(--muted);
        margin-bottom: 14px;
        line-height: 1.5;
        padding-top: 12px;
    }

    .footer-newsletter form {
        display: flex;
        gap: 10px;
    }

    .footer-newsletter input {
        flex: 1;
        min-width: 0;
        padding: 12px 16px;
        border-radius: 100px;
        border: 1px solid rgba(255, 255, 255, 0.06);
        background: rgba(255, 255, 255, 0.03);
        color: var(--ink);
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        outline: none;
        transition: border-color 0.3s;
    }

    .footer-newsletter input:focus {
        border-color: var(--pink);
    }

    .footer-newsletter button {
        padding: 12px 24px;
        border-radius: 100px;
        border: none;
        background: var(--pink);
        color: #000;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .footer-newsletter button:hover {
        transform: scale(1.04);
        box-shadow: 0 0 30px rgba(7, 214, 160, 0.2);
    }

    /* ----- FOOTER BOTTOM ----- */
    .footer-bottom {
        grid-column: 1 / -1;
        margin-top: 40px;
        padding-top: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.04);
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        color: var(--muted);
        gap: 15px;
    }

    /* ----- RESPONSIVE: LARGE DESKTOP ----- */
    @media (min-width: 1300px) and (max-width: 1468px) {
        .footer-section__inner {
            max-width: 1200px;
            grid-template-columns: 1.3fr 0.75fr 1.1fr 1.3fr 1.5fr;
            gap: 22px;
        }

        .footer-brand__desc {
            max-width: 250px;
        }

        .footer-contact__phones {
            gap: 2px;
        }
    }

    /* ----- RESPONSIVE: TABLET ----- */
    @media (max-width: 1024px) {
        .footer-section__inner {
            grid-template-columns: 1fr 1fr;
            gap: 35px 30px;
        }

        .footer-brand,
        .footer-contact {
            grid-column: span 1;
        }
    }

    /* ----- RESPONSIVE: MOBILE ----- */
    @media (max-width: 760px) {
        .footer-section {
            padding: 60px 5% 24px;
        }

        .footer-section__inner {
            grid-template-columns: 1fr;
            gap: 28px;
        }

        .footer-brand__desc {
            max-width: 100%;
        }

        .footer-newsletter form {
            flex-direction: column;
        }

        .footer-newsletter button {
            width: 100%;
        }

        .footer-contact__phones {
            gap: 2px;
        }

        .footer-bottom {
            flex-direction: column;
            gap: 10px;
            text-align: center;
        }
    }

    /* ----- SMALL MOBILE ----- */
    @media (max-width: 576px) {
        .footer-section {
            padding: 50px 5% 22px;
        }

        .footer-contact__item {
            gap: 10px;
        }

        .footer-contact__phones {
            font-size: 12px;
        }

        .footer-bottom {
            font-size: 12px;
        }
    }
</style>

<!-- =================================================================
     SECTION 9 — FOOTER HTML
================================================================== -->
<footer class="footer-section">

    <div class="footer-section__bg"></div>

    <div class="footer-section__inner">

        <!-- BRAND -->
        <div class="footer-brand">

            <div class="logo">
                <a href="./">
                    <img src="wolf-Logo.png"
                        width="255"
                        height="80"
                        alt="The Wolf Commerce Logo">
                </a>
            </div>

            <p class="footer-brand__desc">
                Autonomous eCommerce automation for brands that refuse to follow the pack.
            </p>

            <div class="footer-social">
                <a href="https://www.facebook.com/profile.php?id=61591653705961"
                    aria-label="Facebook"
                    target="_blank"
                    rel="noopener noreferrer">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>

                <a href="https://www.instagram.com/thewolfcommerce/"
                    aria-label="Instagram"
                    target="_blank"
                    rel="noopener noreferrer">
                    <i class="fa-brands fa-instagram"></i>
                </a>
            </div>

        </div>

        <!-- QUICK LINKS -->
        <div class="footer-col">

            <h4>Quick Links</h4>

            <ul>
                <li><a href="./">Home</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="privacy-policy.php">Privacy Policy</a></li>
                <li><a href="terms-and-conditions.php">Terms of Service</a></li>
            </ul>

        </div>

        <!-- SERVICES -->
        <div class="footer-col">

            <h4>Services</h4>

            <ul>
                <li><a href="amazon-automation.php">Amazon Automation</a></li>
                <li><a href="ebay-automation.php">Ebay Automation</a></li>
                <li><a href="etsy-automation.php">Etsy Automation</a></li>
                <li><a href="shopify-automation.php">Shopify Automation</a></li>
                <li><a href="tiktok-shop-automation.php">Tiktok Shop Automation</a></li>
                <li><a href="walmart-automation.php">Walmart Automation</a></li>
            </ul>

        </div>

        <!-- CONTACT INFORMATION -->
        <div class="footer-col footer-contact">

            <h4>Contact Information</h4>

            <!-- Phone Numbers -->
            <div class="footer-contact__item">

                <div class="footer-contact__icon">
                    <i class="fa-solid fa-phone"></i>
                </div>

                <div class="footer-contact__content">

                    <strong>Phone Numbers</strong>

                    <div class="footer-contact__phones">
                        <a href="tel:+16233242507">+1 225-463-0361</a>

                    </div>

                </div>

            </div>

            <!-- Email -->
            <div class="footer-contact__item">

                <div class="footer-contact__icon">
                    <i class="fa-solid fa-envelope"></i>
                </div>

                <div class="footer-contact__content">

                    <strong>Email Address</strong>
                    <a href="mailto:info@thewolfcommerce.com">
                        info@thewolfcommerce.com
                    </a>

                </div>

            </div>

            <!-- Business Address -->
            <div class="footer-contact__item">

                <div class="footer-contact__icon">
                    <i class="fa-solid fa-location-dot"></i>
                </div>

                <div class="footer-contact__content">

                    <strong>Business Address</strong>
                    <address>
                        216 walnut ln bossier city la 71111
                    </address>

                </div>

            </div>

        </div>

        <!-- NEWSLETTER -->
        <div class="footer-newsletter">

            <h4>Stay in the Know</h4>

            <p>
                Subscribe for insights, updates, and pack strategies.
            </p>

            <form action="#" method="post">

                <input type="email"
                    name="email"
                    placeholder="Your email"
                    aria-label="Your email address"
                    required>

                <button type="submit">
                    Subscribe
                </button>

            </form>

        </div>

        <!-- FOOTER BOTTOM -->
        <div class="footer-bottom">

            <span>
                &copy; 2025
                <a href="./"
                    style="color: var(--pink); text-decoration: none;">
                    The Wolf Commerce
                </a>
                All rights reserved.
            </span>

            <span>
                <a href="privacy-policy.php"
                    style="color: var(--muted); text-decoration: none;">
                    Privacy Policy
                </a>

                ·

                <a href="terms-and-conditions.php"
                    style="color: var(--muted); text-decoration: none;">
                    Terms of Service
                </a>
            </span>

        </div>

    </div>

</footer>

</div>

<!-- ===== SCRIPTS ===== -->
<script src="https://unpkg.com/lenis@1.3.25/dist/lenis.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

<!-- =====================================================================
     SECTION 1 — MAIN ANIMATION SCRIPT
====================================================================== -->
<script>
    (function() {
        if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;

        gsap.registerPlugin(ScrollTrigger);

        var heroPin = document.getElementById('heroPin');
        var marqueeTrack = document.getElementById('marqueeTrack');
        var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        ScrollTrigger.config({
            ignoreMobileResize: true
        });

        gsap.ticker.lagSmoothing(0);

        if (!prefersReducedMotion && typeof Lenis !== 'undefined') {
            var lenis = new Lenis({
                duration: 1.25,
                easing: function(t) {
                    return 1 - Math.pow(1 - t, 3);
                },
                smoothWheel: true
            });

            lenis.on('scroll', ScrollTrigger.update);

            gsap.ticker.add(function(time) {
                lenis.raf(time * 1000);
            });
        }

        var masterTimeline = null;
        var marqueeTween = null;
        var currentMarqueeDirection = 1;

        function setMarqueeDirection(direction) {
            if (!marqueeTween) return;
            if (direction !== 1 && direction !== -1) return;
            if (direction === currentMarqueeDirection) return;

            currentMarqueeDirection = direction;

            gsap.to(marqueeTween, {
                timeScale: direction === 1 ? 1 : -1,
                duration: 0.3,
                ease: 'power2.out',
                overwrite: true
            });
        }

        /* ----- WOLF IMAGE SEQUENCE ----- */
        var FRAME_COUNT = 15;
        var FRAME_PATH = 'assets/wolf-sequence/';
        var FRAME_PREFIX = 'ezgif-frame-';
        var FRAME_EXTENSION = '.png';
        var ENABLE_FRAME_BLEND = true;

        var canvasEl = null;
        var canvasCtx = null;
        var canvasWidth = 0;
        var canvasHeight = 0;

        var frameImages = new Array(FRAME_COUNT).fill(null);
        var frameLoaded = new Array(FRAME_COUNT).fill(false);
        var preloadPromise = null;

        var requestedFrameFloat = 0;
        var renderedFrameFloat = -1;
        var renderScheduled = false;

        /* ----- RESPONSIVE CONFIG ----- */
        var DESKTOP_BREAKPOINT = 1024;
        var MOBILE_BREAKPOINT = 760;

        var DESKTOP_FIT_MODE = 'cover';
        var TABLET_FIT_MODE = 'contain';
        var MOBILE_FIT_MODE = 'contain';

        var DESKTOP_FRAME_SCALE = 0.75;
        var TABLET_FRAME_SCALE = 0.70;
        var MOBILE_FRAME_SCALE = 0.65;

        var DESKTOP_POSITION_X = 0.5;
        var DESKTOP_POSITION_Y = 1;
        var TABLET_POSITION_X = 0.5;
        var TABLET_POSITION_Y = 0.48;
        var MOBILE_POSITION_X = 0.5;
        var MOBILE_POSITION_Y = 0.46;

        function getFrameRenderConfig() {
            var w = window.innerWidth;

            if (w > DESKTOP_BREAKPOINT) {
                return {
                    fitMode: DESKTOP_FIT_MODE,
                    scale: DESKTOP_FRAME_SCALE,
                    positionX: DESKTOP_POSITION_X,
                    positionY: DESKTOP_POSITION_Y
                };
            }

            if (w > MOBILE_BREAKPOINT) {
                return {
                    fitMode: TABLET_FIT_MODE,
                    scale: TABLET_FRAME_SCALE,
                    positionX: TABLET_POSITION_X,
                    positionY: TABLET_POSITION_Y
                };
            }

            return {
                fitMode: MOBILE_FIT_MODE,
                scale: MOBILE_FRAME_SCALE,
                positionX: MOBILE_POSITION_X,
                positionY: MOBILE_POSITION_Y
            };
        }

        function buildFrameSources() {
            var sources = [];

            for (var i = 1; i <= FRAME_COUNT; i++) {
                sources.push(
                    FRAME_PATH + FRAME_PREFIX +
                    String(i).padStart(3, '0') +
                    FRAME_EXTENSION
                );
            }

            return sources;
        }

        function preloadFrames() {
            if (preloadPromise) return preloadPromise;

            var sources = buildFrameSources();

            preloadPromise = Promise.all(sources.map(function(src, i) {

                return new Promise(function(resolve) {

                    var img = new Image();

                    img.onload = function() {

                        frameImages[i] = img;
                        frameLoaded[i] = true;

                        if (i === 0) requestFrameRender(0);

                        if (typeof createImageBitmap === 'function') {

                            createImageBitmap(img).then(function(bitmap) {
                                frameImages[i] = bitmap;
                                resolve();
                            }).catch(resolve);

                        } else {
                            resolve();
                        }
                    };

                    img.onerror = function() {
                        console.warn('[wolf-sequence] failed to load frame: ' + src);
                        frameLoaded[i] = false;
                        resolve();
                    };

                    img.src = src;
                });

            }));

            return preloadPromise;
        }

        function getFrameImage(index) {
            index = Math.min(FRAME_COUNT - 1, Math.max(0, index));

            if (frameLoaded[index] && frameImages[index]) {
                return frameImages[index];
            }

            for (var d = 1; d < FRAME_COUNT; d++) {

                var lo = index - d;
                var hi = index + d;

                if (lo >= 0 && frameLoaded[lo]) return frameImages[lo];
                if (hi < FRAME_COUNT && frameLoaded[hi]) return frameImages[hi];
            }

            return null;
        }

        function calculateFrameDrawRect(imgW, imgH, cw, ch, config) {

            var baseScale = config.fitMode === 'cover' ?
                Math.max(cw / imgW, ch / imgH) :
                Math.min(cw / imgW, ch / imgH);

            var scale = baseScale * config.scale;

            var drawWidth = imgW * scale;
            var drawHeight = imgH * scale;

            if (config.fitMode === 'contain' && drawWidth > cw) {
                var clampScale = cw / imgW;
                drawWidth = imgW * clampScale;
                drawHeight = imgH * clampScale;
            }

            return {
                drawWidth: drawWidth,
                drawHeight: drawHeight,
                offsetX: (cw - drawWidth) * config.positionX,
                offsetY: (ch - drawHeight) * config.positionY
            };
        }

        function drawImageResponsive(ctx, img, cw, ch, alpha, config) {

            var imgW = img.width || img.naturalWidth;
            var imgH = img.height || img.naturalHeight;

            if (!imgW || !imgH) return;

            var rect = calculateFrameDrawRect(imgW, imgH, cw, ch, config);

            ctx.globalAlpha = alpha;

            ctx.drawImage(
                img,
                rect.offsetX,
                rect.offsetY,
                rect.drawWidth,
                rect.drawHeight
            );
        }

        function renderFrameSequence(frameFloat) {

            if (!canvasCtx || canvasWidth === 0 || canvasHeight === 0) return;

            canvasCtx.clearRect(0, 0, canvasWidth, canvasHeight);

            var config = getFrameRenderConfig();

            if (ENABLE_FRAME_BLEND) {

                var lowerIndex = Math.floor(frameFloat);
                var blendAmount = frameFloat - lowerIndex;
                var upperIndex = Math.min(lowerIndex + 1, FRAME_COUNT - 1);

                var lowerImg = getFrameImage(lowerIndex);

                if (lowerImg) {
                    drawImageResponsive(
                        canvasCtx,
                        lowerImg,
                        canvasWidth,
                        canvasHeight,
                        1,
                        config
                    );
                }

                if (blendAmount > 0.001 && upperIndex !== lowerIndex) {

                    var upperImg = getFrameImage(upperIndex);

                    if (upperImg) {
                        drawImageResponsive(
                            canvasCtx,
                            upperImg,
                            canvasWidth,
                            canvasHeight,
                            blendAmount,
                            config
                        );
                    }
                }

            } else {

                var nearestIndex = Math.round(frameFloat);
                var img = getFrameImage(nearestIndex);

                if (img) {
                    drawImageResponsive(
                        canvasCtx,
                        img,
                        canvasWidth,
                        canvasHeight,
                        1,
                        config
                    );
                }
            }

            canvasCtx.globalAlpha = 1;
        }

        function requestFrameRender(frameFloat) {

            requestedFrameFloat = frameFloat;

            if (renderScheduled) return;

            renderScheduled = true;

            requestAnimationFrame(function() {

                renderScheduled = false;

                if (document.hidden) return;

                if (Math.abs(requestedFrameFloat - renderedFrameFloat) < 0.001) return;

                renderedFrameFloat = requestedFrameFloat;

                renderFrameSequence(requestedFrameFloat);
            });
        }

        document.addEventListener('visibilitychange', function() {

            if (!document.hidden) {
                renderedFrameFloat = -1;
                requestFrameRender(requestedFrameFloat);
            }

        });

        function resizeWolfCanvas() {

            var wrap = document.querySelector('.wolf-wrap');

            if (!wrap || !canvasEl) return;

            var rect = wrap.getBoundingClientRect();
            var dpr = Math.min(window.devicePixelRatio || 1, 2);

            var w = Math.max(1, Math.round(rect.width * dpr));
            var h = Math.max(1, Math.round(rect.height * dpr));

            if (w === canvasWidth && h === canvasHeight) return;

            canvasWidth = w;
            canvasHeight = h;

            canvasEl.width = canvasWidth;
            canvasEl.height = canvasHeight;

            renderFrameSequence(
                renderedFrameFloat >= 0 ? renderedFrameFloat : 0
            );
        }

        function revealCanvas() {
            if (canvasEl) canvasEl.classList.add('is-ready');
        }

        /* ----- MARQUEE ----- */
        function buildMarquee() {

            if (!marqueeTrack) return;

            if (prefersReducedMotion) {
                gsap.set(marqueeTrack, {
                    xPercent: 0
                });
                return;
            }

            marqueeTween = gsap.to(marqueeTrack, {
                xPercent: -50,
                duration: 50,
                ease: 'none',
                repeat: -1
            });

            currentMarqueeDirection = 1;

            document.addEventListener('visibilitychange', function() {

                if (!marqueeTween) return;

                if (document.hidden) marqueeTween.pause();
                else marqueeTween.play();

            });

            if ('IntersectionObserver' in window && heroPin) {

                var marqueeIO = new IntersectionObserver(function(entries) {

                    if (!marqueeTween) return;

                    if (entries[0].isIntersecting && !document.hidden) {
                        marqueeTween.play();
                    } else {
                        marqueeTween.pause();
                    }

                }, {
                    threshold: 0
                });

                marqueeIO.observe(heroPin);
            }
        }

        /* ----- INTRO ----- */
        function buildIntro() {

            var navLinks = document.querySelectorAll('.nav-links li');

            if (prefersReducedMotion) {

                gsap.set([
                    '.logo',
                    navLinks,
                    '.nav-cta',
                    '#marqueeWrapper',
                    '#heroBottomCopy',
                    '.scroll-cue'
                ], {
                    opacity: 1,
                    y: 0
                });

                return;
            }

            var intro = gsap.timeline({
                defaults: {
                    ease: 'power3.out'
                }
            });

            intro.from('.logo', {
                y: -14,
                opacity: 0,
                duration: 0.6
            }, 0.1);

            if (navLinks.length) {
                intro.from(navLinks, {
                    y: -10,
                    opacity: 0,
                    duration: 0.5,
                    stagger: 0.06
                }, 0.2);
            }

            intro.from('.nav-cta', {
                y: -10,
                opacity: 0,
                duration: 0.5
            }, 0.35);

            intro.from('#marqueeWrapper', {
                opacity: 0,
                y: 24,
                filter: 'blur(6px)',
                duration: 1
            }, 0.3);

            intro.from('#heroBottomCopy', {
                opacity: 0,
                y: 16,
                filter: 'blur(4px)',
                duration: 0.8
            }, 0.65);

            intro.from('.scroll-cue', {
                opacity: 0,
                y: 10,
                duration: 0.6
            }, 0.9);
        }

        var sequencePlayhead = {
            frame: 0
        };

        function buildScrollAnimation() {

            if (!heroPin) return;

            if (masterTimeline) {

                if (masterTimeline.scrollTrigger) {
                    masterTimeline.scrollTrigger.kill();
                }

                masterTimeline.kill();
                masterTimeline = null;
            }

            if (prefersReducedMotion) {

                requestFrameRender(Math.round((FRAME_COUNT - 1) * 0.4));

                ScrollTrigger.create({
                    trigger: heroPin,
                    start: 'top top',
                    end: '+=100',
                    pin: true,
                    anticipatePin: 1,
                    invalidateOnRefresh: true
                });

                return;
            }

            var allSections = document.querySelectorAll('.page > section');
            var sectionsArray = Array.from(allSections);
            var heroIndex = sectionsArray.indexOf(heroPin);
            var nextSections = sectionsArray.slice(heroIndex + 1);

            var tl = gsap.timeline({

                scrollTrigger: {
                    trigger: '#heroPin',
                    start: 'top top',
                    end: 'bottom top',
                    scrub: 1.2,
                    pin: true,
                    anticipatePin: 1,
                    invalidateOnRefresh: true,

                    onUpdate: function(self) {

                        setMarqueeDirection(self.direction);

                        var progress = self.progress;

                        var heroContent = document.querySelector(
                            '.marquee-wrapper, .hero-bottom-copy, .scroll-cue'
                        );

                        if (heroContent) {

                            var opacity = 1 - (progress * 0.5);

                            gsap.set(heroContent, {
                                opacity: Math.max(0, opacity)
                            });
                        }
                    }
                }
            });

            tl.to(sequencePlayhead, {

                frame: FRAME_COUNT - 1,
                ease: 'none',
                duration: 0.88,

                onUpdate: function() {
                    requestFrameRender(sequencePlayhead.frame);
                }

            }, 0);

            var heroElements = [
                document.querySelector('.marquee-wrapper'),
                document.querySelector('.hero-bottom-copy'),
                document.querySelector('.scroll-cue')
            ];

            heroElements.forEach(function(el) {

                if (!el) return;

                tl.to(el, {
                    opacity: 0,
                    y: -30,
                    duration: 0.4,
                    ease: 'power2.inOut'
                }, 0.3);

            });

            var wolfWrap = document.querySelector('.wolf-wrap');

            if (wolfWrap) {
                tl.to(wolfWrap, {
                    scale: 1.08,
                    duration: 0.5,
                    ease: 'power2.inOut'
                }, 0);
            }

            nextSections.forEach(function(section, index) {

                if (!section) return;

                gsap.set(section, {
                    y: '100%',
                    opacity: 0
                });

                tl.to(section, {
                    y: '0%',
                    opacity: 1,
                    duration: 0.6,
                    ease: 'power3.inOut',
                    clearProps: 'y'
                }, 0.3 + (index * 0.05));

            });

            tl.to({}, {
                duration: 0.12
            }, 0.88);

            masterTimeline = tl;
        }

        function initSequence() {

            canvasEl = document.getElementById('wolfCanvas');

            if (!canvasEl) return;

            canvasCtx = canvasEl.getContext('2d');

            resizeWolfCanvas();

            preloadFrames().then(function() {

                revealCanvas();

                buildScrollAnimation();

                ScrollTrigger.refresh();

            });
        }

        function initialize() {

            initSequence();
            buildMarquee();
            buildIntro();

            setTimeout(function() {
                ScrollTrigger.refresh();
            }, 500);
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initialize);
        } else {
            initialize();
        }

        var resizeTimer;

        window.addEventListener('resize', function() {

            clearTimeout(resizeTimer);

            resizeTimer = setTimeout(function() {
                resizeWolfCanvas();
                ScrollTrigger.refresh();
            }, 200);

        });

        window.addEventListener('orientationchange', function() {

            setTimeout(function() {
                resizeWolfCanvas();
                ScrollTrigger.refresh();
            }, 300);

        });

    })();
</script>

<!-- =====================================================================
     SECTION 2 SCRIPT — MARKETPLACE ECOSYSTEM
====================================================================== -->
<script>
    (function() {

        var section = document.getElementById('marketEco');
        var stage = document.getElementById('marketEcoStage');
        var orbit = document.getElementById('marketEcoOrbit');
        var bgCanvas = document.getElementById('marketEcoCanvas');

        if (!section || !stage || !orbit || !bgCanvas) return;

        var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var hasGSAP = typeof gsap !== 'undefined';

        if (hasGSAP && typeof ScrollTrigger !== 'undefined') {
            gsap.registerPlugin(ScrollTrigger);
        }

        var isMobileLayout = window.matchMedia('(max-width: 760px)').matches;

        var running = false;
        var rafId = null;
        var spinDeg = 0;

        var tiltX = 0;
        var tiltY = 0;
        var targetTiltX = 0;
        var targetTiltY = 0;

        function gsap_fallback() {

            var all = section.querySelectorAll(
                '.market-card, .market-eco__core, .market-eco__head > *'
            );

            all.forEach(function(el, i) {

                el.style.transition =
                    'opacity .6s ease ' + (i * 0.05) +
                    's, transform .6s ease ' + (i * 0.05) + 's';

                el.style.opacity = '0';
                el.style.transform = 'translateY(16px)';

            });

            requestAnimationFrame(function() {

                requestAnimationFrame(function() {

                    all.forEach(function(el) {
                        el.style.opacity = '1';
                        el.style.transform = 'none';
                    });

                });

            });
        }

        function buildEntrance() {

            var cards = section.querySelectorAll('.market-card');
            var core = section.querySelector('.market-eco__core');

            var head = section.querySelectorAll(
                '.market-eco__eyebrow, .market-eco__title, .market-eco__desc'
            );

            if (!hasGSAP) {
                gsap_fallback();
                return;
            }

            if (prefersReducedMotion) {

                gsap.set([head, core, cards], {
                    opacity: 1,
                    y: 0,
                    scale: 1
                });

                return;
            }

            gsap.set(cards, {
                opacity: 0,
                scale: 0.82
            });

            gsap.set(core, {
                opacity: 0,
                scale: 0.6
            });

            gsap.set(head, {
                opacity: 0,
                y: 22
            });

            var reveal = gsap.timeline({

                scrollTrigger: {
                    trigger: section,
                    start: 'top 78%',
                    once: true
                },

                defaults: {
                    ease: 'power3.out'
                }

            });

            reveal.to(head, {
                opacity: 1,
                y: 0,
                duration: 0.7,
                stagger: 0.08
            });

            reveal.to(core, {
                opacity: 1,
                scale: 1,
                duration: 0.8,
                ease: 'back.out(1.6)'
            }, '-=0.25');

            reveal.to(cards, {
                opacity: 1,
                scale: 1,
                duration: 0.7,
                stagger: 0.08,
                ease: 'back.out(1.5)'
            }, '-=0.5');
        }

        function drawBackground() {

            if (!cw || !ch) return;

            ctx.clearRect(0, 0, cw, ch);

            for (var i = 0; i < particles.length; i++) {

                var p = particles[i];

                p.x += p.vx;
                p.y += p.vy;

                if (p.x < 0) p.x = cw;
                if (p.x > cw) p.x = 0;
                if (p.y < 0) p.y = ch;
                if (p.y > ch) p.y = 0;

                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);

                ctx.fillStyle = 'rgba(7, 214, 160, ' + p.a + ')';
                ctx.fill();
            }
        }

        function tickSpin() {

            if (!running) return;

            if (!isMobileLayout && !prefersReducedMotion) {

                spinDeg = (spinDeg + 0.045) % 360;

                orbit.style.setProperty('--spin', spinDeg + 'deg');
            }

            tiltX += (targetTiltX - tiltX) * 0.06;
            tiltY += (targetTiltY - tiltY) * 0.06;

            orbit.style.setProperty('--tilt-x', tiltX.toFixed(3) + 'deg');
            orbit.style.setProperty('--tilt-y', tiltY.toFixed(3) + 'deg');

            drawBackground();

            rafId = requestAnimationFrame(tickSpin);
        }

        function startLoop() {

            if (running) return;

            running = true;

            rafId = requestAnimationFrame(tickSpin);
        }

        function stopLoop() {

            running = false;

            if (rafId) cancelAnimationFrame(rafId);

            rafId = null;
        }

        function onPointerMove(e) {

            if (isMobileLayout || prefersReducedMotion) return;

            var rect = stage.getBoundingClientRect();

            var px = (e.clientX - rect.left) / rect.width - 0.5;
            var py = (e.clientY - rect.top) / rect.height - 0.5;

            targetTiltY = px * 10;
            targetTiltX = -py * 10;
        }

        function onPointerLeave() {

            targetTiltX = 0;
            targetTiltY = 0;
        }

        var ctx = bgCanvas.getContext('2d');

        var dpr = Math.min(window.devicePixelRatio || 1, 2);

        var cw = 0;
        var ch = 0;

        var particles = [];
        var PARTICLE_COUNT = 46;

        function seedParticles() {

            particles = [];

            for (var i = 0; i < PARTICLE_COUNT; i++) {

                particles.push({
                    x: Math.random() * cw,
                    y: Math.random() * ch,
                    r: 0.6 + Math.random() * 1.6,
                    vx: (Math.random() - 0.5) * 0.12,
                    vy: (Math.random() - 0.5) * 0.12,
                    a: 0.15 + Math.random() * 0.35
                });

            }
        }

        function resizeBgCanvas() {

            var rect = section.getBoundingClientRect();

            cw = Math.max(1, Math.round(rect.width));
            ch = Math.max(1, Math.round(rect.height));

            bgCanvas.width = Math.round(cw * dpr);
            bgCanvas.height = Math.round(ch * dpr);

            bgCanvas.style.width = cw + 'px';
            bgCanvas.style.height = ch + 'px';

            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

            seedParticles();
        }

        if ('IntersectionObserver' in window) {

            var io = new IntersectionObserver(function(entries) {

                entries.forEach(function(entry) {

                    if (entry.isIntersecting) {
                        startLoop();
                    } else {
                        stopLoop();
                    }

                });

            }, {
                threshold: 0.05
            });

            io.observe(section);

        } else {
            startLoop();
        }

        function handleResize() {

            isMobileLayout = window.matchMedia('(max-width: 760px)').matches;

            resizeBgCanvas();

            if (hasGSAP && typeof ScrollTrigger !== 'undefined') {
                ScrollTrigger.refresh();
            }
        }

        var resizeTimer2;

        window.addEventListener('resize', function() {

            clearTimeout(resizeTimer2);

            resizeTimer2 = setTimeout(handleResize, 200);

        });

        stage.addEventListener('mousemove', onPointerMove);
        stage.addEventListener('mouseleave', onPointerLeave);

        function initialize() {
            resizeBgCanvas();
            buildEntrance();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initialize);
        } else {
            initialize();
        }

    })();
</script>

<!-- =====================================================================
     SECTION 3 SCRIPT — AUTOMATION SERVICES
====================================================================== -->
<script>
    (function() {

        var section = document.getElementById('servicesSection');
        var grid = document.getElementById('servicesGrid');

        if (!section || !grid) return;

        var hasGSAP = typeof gsap !== 'undefined' &&
            typeof ScrollTrigger !== 'undefined';

        if (!hasGSAP) {

            var fallbackCards = grid.querySelectorAll('.service-card');

            fallbackCards.forEach(function(c) {
                c.style.opacity = '1';
                c.style.transform = 'none';
            });

            return;
        }

        gsap.registerPlugin(ScrollTrigger);

        var prefersReducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        var cards = grid.querySelectorAll('.service-card');

        gsap.set(cards, {
            opacity: 0,
            y: 80,
            scale: 0.92,
            rotationX: 6,
            transformPerspective: 1200
        });

        if (prefersReducedMotion) {

            gsap.to(cards, {

                opacity: 1,
                y: 0,
                scale: 1,
                rotationX: 0,
                duration: 0.6,
                stagger: 0.1,

                scrollTrigger: {
                    trigger: section,
                    start: 'top 80%',
                    toggleActions: 'play none none none'
                }

            });

            return;
        }

        var tl = gsap.timeline({

            scrollTrigger: {
                trigger: section,
                start: 'top 75%',
                toggleActions: 'play none none none'
            },

            defaults: {
                ease: 'power3.out',
                duration: 1.2
            }

        });

        cards.forEach(function(card, i) {

            tl.to(card, {

                opacity: 1,
                y: 0,
                scale: 1,
                rotationX: 0,
                duration: 1.0 + i * 0.06,
                ease: 'power3.out'

            }, i * 0.12);

            tl.to(card, {

                boxShadow: '0 20px 50px rgba(0,0,0,0.5), 0 0 0 1px rgba(7,214,160,0.04)',
                duration: 0.3,
                ease: 'power1.out'

            }, i * 0.12 + 0.1);

        });

        var isMobile = window.matchMedia('(max-width: 760px)').matches;

        if (!isMobile && !prefersReducedMotion) {

            Array.from(cards).forEach(function(card) {

                card.addEventListener('mousemove', function(e) {

                    var rect = card.getBoundingClientRect();

                    var x = (e.clientX - rect.left) / rect.width - 0.5;
                    var y = (e.clientY - rect.top) / rect.height - 0.5;

                    gsap.to(card, {

                        rotationY: x * 6,
                        rotationX: -y * 4,
                        duration: 0.6,
                        ease: 'power2.out',
                        overwrite: 'auto'

                    });

                });

                card.addEventListener('mouseleave', function() {

                    gsap.to(card, {

                        rotationY: 0,
                        rotationX: 0,
                        duration: 0.5,
                        ease: 'power2.out',
                        overwrite: 'auto'

                    });

                });

            });
        }

        setTimeout(function() {
            ScrollTrigger.refresh();
        }, 400);

        var resizeTimer3;

        window.addEventListener('resize', function() {

            clearTimeout(resizeTimer3);

            resizeTimer3 = setTimeout(function() {
                ScrollTrigger.refresh();
            }, 300);

        });

    })();
</script>

<!-- =====================================================================
     SECTION 4 — ABOUT US SCRIPT
====================================================================== -->
<script>
    (function() {

        var section = document.getElementById('aboutSection');
        var canvas = document.getElementById('aboutCanvas');

        if (!section || !canvas) return;

        var ctx = canvas.getContext('2d');
        var dpr = Math.min(window.devicePixelRatio || 1, 2);

        var w = 0;
        var h = 0;

        var nodes = [];
        var particles = [];

        var mouseX = 0.5;
        var mouseY = 0.5;

        var time = 0;

        function resize() {

            var rect = canvas.parentElement.getBoundingClientRect();

            w = Math.max(1, Math.round(rect.width));
            h = Math.max(1, Math.round(rect.height));

            canvas.width = Math.round(w * dpr);
            canvas.height = Math.round(h * dpr);

            canvas.style.width = w + 'px';
            canvas.style.height = h + 'px';

            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

            initNodes();
            initParticles();
        }

        function initNodes() {

            nodes = [];

            var count = 18;

            for (var i = 0; i < count; i++) {

                var angle = (i / count) * Math.PI * 2;
                var rad = 0.3 + Math.random() * 0.25;

                nodes.push({

                    x: 0.5 + Math.cos(angle) * rad,
                    y: 0.5 + Math.sin(angle) * rad,

                    rad: rad,
                    angle: angle,

                    speed: 0.002 + Math.random() * 0.004,
                    phase: Math.random() * 100,
                    size: 2 + Math.random() * 4

                });
            }

            nodes.push({

                x: 0.5,
                y: 0.5,

                rad: 0,
                angle: 0,
                speed: 0,
                phase: 0,
                size: 6,

                core: true

            });
        }

        function initParticles() {

            particles = [];

            for (var i = 0; i < 30; i++) {

                particles.push({

                    x: Math.random(),
                    y: Math.random(),

                    vx: (Math.random() - 0.5) * 0.001,
                    vy: (Math.random() - 0.5) * 0.001,

                    size: 0.5 + Math.random() * 1.5,
                    life: Math.random()

                });
            }
        }

        function draw() {

            if (!w || !h) return;

            ctx.clearRect(0, 0, w, h);

            nodes.forEach(function(n) {

                if (!n.core) {

                    n.angle += n.speed;

                    var radVar = n.rad +
                        Math.sin(time * 0.0005 + n.phase) * 0.02;

                    n.x = 0.5 + Math.cos(n.angle + time * 0.0002) * radVar;

                    n.y = 0.5 + Math.sin(n.angle + time * 0.0002) * radVar;
                }

            });

            for (var i = 0; i < nodes.length; i++) {

                for (var j = i + 1; j < nodes.length; j++) {

                    var dx = nodes[i].x - nodes[j].x;
                    var dy = nodes[i].y - nodes[j].y;

                    var dist = Math.sqrt(dx * dx + dy * dy);

                    if (dist < 0.35) {

                        var alpha = (1 - dist / 0.35) * 0.2;

                        ctx.beginPath();

                        ctx.moveTo(nodes[i].x * w, nodes[i].y * h);
                        ctx.lineTo(nodes[j].x * w, nodes[j].y * h);

                        ctx.strokeStyle = 'rgba(7,214,160,' + alpha + ')';
                        ctx.lineWidth = 0.8;

                        ctx.stroke();
                    }
                }
            }

            nodes.forEach(function(n) {

                var x = n.x * w;
                var y = n.y * h;

                var r = n.size || 3;

                var grad = ctx.createRadialGradient(x, y, 0, x, y, r * 3);

                if (n.core) {

                    grad.addColorStop(0, 'rgba(7,214,160,0.9)');
                    grad.addColorStop(1, 'rgba(7,214,160,0)');

                } else {

                    grad.addColorStop(0, 'rgba(7,214,160,0.5)');
                    grad.addColorStop(1, 'rgba(7,214,160,0)');

                }

                ctx.beginPath();
                ctx.arc(x, y, r * 3, 0, Math.PI * 2);

                ctx.fillStyle = grad;
                ctx.fill();

                ctx.beginPath();
                ctx.arc(x, y, r * 0.6, 0, Math.PI * 2);

                ctx.fillStyle = n.core ?
                    '#07D6A0' :
                    'rgba(255,255,255,0.6)';

                ctx.fill();

            });

            particles.forEach(function(p) {

                p.x += p.vx;
                p.y += p.vy;

                if (p.x < 0) p.x = 1;
                if (p.x > 1) p.x = 0;
                if (p.y < 0) p.y = 1;
                if (p.y > 1) p.y = 0;

                ctx.beginPath();

                ctx.arc(
                    p.x * w,
                    p.y * h,
                    p.size,
                    0,
                    Math.PI * 2
                );

                ctx.fillStyle = 'rgba(7,214,160,0.15)';
                ctx.fill();

            });

            time++;

            requestAnimationFrame(draw);
        }

        function onMouseMove(e) {

            var rect = canvas.getBoundingClientRect();

            mouseX = (e.clientX - rect.left) / rect.width;
            mouseY = (e.clientY - rect.top) / rect.height;
        }

        canvas.addEventListener('mousemove', onMouseMove);

        canvas.addEventListener('mouseleave', function() {
            mouseX = 0.5;
            mouseY = 0.5;
        });

        resize();
        draw();

        var resizeTimer4;

        window.addEventListener('resize', function() {

            clearTimeout(resizeTimer4);

            resizeTimer4 = setTimeout(resize, 200);

        });

        function gsap_fallback_about() {

            var content = section.querySelector('.about-content');
            var visual = section.querySelector('.about-visual');

            if (content) {
                content.style.opacity = '1';
                content.style.transform = 'none';
            }

            if (visual) {
                visual.style.opacity = '1';
                visual.style.transform = 'none';
            }
        }

        if (typeof gsap !== 'undefined' &&
            typeof ScrollTrigger !== 'undefined') {

            gsap.registerPlugin(ScrollTrigger);

            var content = section.querySelector('.about-content');
            var visual = section.querySelector('.about-visual');

            gsap.set(content, {
                opacity: 0,
                x: -30
            });

            gsap.set(visual, {
                opacity: 0,
                x: 30
            });

            var tl = gsap.timeline({

                scrollTrigger: {
                    trigger: section,
                    start: 'top 75%',
                    toggleActions: 'play none none none'
                }

            });

            tl.to(content, {
                opacity: 1,
                x: 0,
                duration: 0.8,
                ease: 'power2.out'
            });

            tl.to(visual, {
                opacity: 1,
                x: 0,
                duration: 0.8,
                ease: 'power2.out'
            }, '-=0.4');

        } else {
            gsap_fallback_about();
        }

    })();
</script>

<!-- =====================================================================
     SECTION 5 — HOW IT WORKS SCRIPT
====================================================================== -->
<script>
    (function() {

        var section = document.getElementById('workflowSection');
        var head = document.getElementById('workflowHead');
        var steps = document.querySelectorAll('.workflow-step');
        var progressFill = document.getElementById('progressFill');
        var timeline = document.getElementById('workflowTimeline');

        if (!section || !steps.length) return;

        var hasGSAP = typeof gsap !== 'undefined' &&
            typeof ScrollTrigger !== 'undefined';

        if (!hasGSAP) {

            steps.forEach(function(s) {
                s.style.opacity = '1';
                s.style.transform = 'none';
            });

            return;
        }

        gsap.registerPlugin(ScrollTrigger);

        var prefersReducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        if (head) {

            gsap.to(head, {

                opacity: 1,
                y: 0,
                duration: 0.8,
                ease: 'power3.out',

                scrollTrigger: {
                    trigger: head,
                    start: 'top 80%',
                    toggleActions: 'play none none none'
                }

            });
        }

        if (prefersReducedMotion) {

            gsap.set(steps, {
                opacity: 1,
                transform: 'none'
            });

            if (progressFill) {
                gsap.set(progressFill, {
                    height: '100%'
                });
            }

            return;
        }

        if (progressFill && timeline) {

            gsap.to(progressFill, {

                height: '100%',
                ease: 'none',

                scrollTrigger: {
                    trigger: timeline,
                    start: 'top 60%',
                    end: 'bottom 20%',
                    scrub: 1.2,
                    invalidateOnRefresh: true
                }

            });
        }

        steps.forEach(function(step, i) {

            gsap.set(step, {

                opacity: 1,
                scale: 0.88,
                y: 50,
                zIndex: i,
                rotateX: 4,
                transformPerspective: 1200,

                boxShadow: '0 20px 50px rgba(0,0,0,0.3)',
                borderColor: 'rgba(255,255,255,0.04)'

            });

            gsap.to(step, {

                opacity: 1,
                scale: 1,
                y: 0,
                rotateX: 0,
                ease: 'power2.out',

                scrollTrigger: {

                    trigger: step,
                    start: 'top 85%',
                    end: 'top 35%',
                    scrub: 1.2,
                    toggleActions: 'play none none reverse',
                    invalidateOnRefresh: true,

                    onEnter: function() {

                        step.classList.add('is-active');

                        var fill = step.querySelector(
                            '.workflow-step__mini-progress .fill'
                        );

                        if (fill) {
                            gsap.to(fill, {
                                width: '100%',
                                duration: 0.8,
                                ease: 'power2.out'
                            });
                        }

                        var dot = step.querySelector(
                            '.workflow-step__status .dot'
                        );

                        if (dot) {
                            gsap.to(dot, {
                                scale: 1.5,
                                duration: 0.4,
                                ease: 'power2.out',
                                yoyo: true,
                                repeat: 1
                            });
                        }
                    },

                    onLeave: function() {
                        step.classList.remove('is-active');
                    }

                }

            });

            step.addEventListener('mousemove', function(e) {

                var rect = step.getBoundingClientRect();

                var x = (e.clientX - rect.left) / rect.width - 0.5;
                var y = (e.clientY - rect.top) / rect.height - 0.5;

                gsap.to(step, {

                    rotationY: x * 6,
                    rotationX: -y * 4,
                    duration: 0.4,
                    ease: 'power2.out',
                    overwrite: 'auto',

                    boxShadow: '0 30px 80px rgba(0,0,0,0.5), 0 0 60px rgba(7,214,160,0.05)',
                    borderColor: 'rgba(7,214,160,0.12)'

                });

            });

            step.addEventListener('mouseleave', function() {

                gsap.to(step, {

                    rotationY: 0,
                    rotationX: 0,
                    duration: 0.5,
                    ease: 'power2.out',
                    overwrite: 'auto',

                    boxShadow: '0 20px 50px rgba(0,0,0,0.3)',
                    borderColor: 'rgba(255,255,255,0.04)'

                });

            });

            var badge = step.querySelector('.workflow-step__badge');

            if (badge) {

                step.addEventListener('mouseenter', function() {

                    gsap.to(badge, {
                        boxShadow: '0 0 60px rgba(7,214,160,0.2)',
                        duration: 0.4,
                        ease: 'power2.out'
                    });

                });

                step.addEventListener('mouseleave', function() {

                    gsap.to(badge, {
                        boxShadow: '0 0 30px rgba(7,214,160,0.05)',
                        duration: 0.4,
                        ease: 'power2.out'
                    });

                });
            }

        });

        var progressTrack = document.querySelector('.workflow-progress-track');

        if (progressTrack) {

            gsap.to(progressTrack, {

                '--pulse-top': '100%',
                duration: 0.01,
                ease: 'none',

                scrollTrigger: {
                    trigger: timeline,
                    start: 'top 60%',
                    end: 'bottom 20%',
                    scrub: 1
                }

            });
        }

        setTimeout(function() {
            ScrollTrigger.refresh();
        }, 400);

        var resizeTimer;

        window.addEventListener('resize', function() {

            clearTimeout(resizeTimer);

            resizeTimer = setTimeout(function() {
                ScrollTrigger.refresh();
            }, 300);

        });

    })();
</script>

<!-- =====================================================================
     SECTION 6 — KEY BENEFITS SCRIPT
====================================================================== -->
<script>
    (function() {

        var section = document.getElementById('benefitsSection');
        var head = document.getElementById('benefitsHead');
        var cards = document.querySelectorAll('.benefit-card');

        if (!section || !cards.length) return;

        var hasGSAP = typeof gsap !== 'undefined' &&
            typeof ScrollTrigger !== 'undefined';

        if (!hasGSAP) {

            cards.forEach(function(c) {
                c.style.opacity = '1';
                c.style.transform = 'none';
            });

            return;
        }

        gsap.registerPlugin(ScrollTrigger);

        var prefersReducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        if (head) {

            gsap.to(head, {

                opacity: 1,
                y: 0,
                duration: 0.8,
                ease: 'power3.out',

                scrollTrigger: {
                    trigger: head,
                    start: 'top 80%',
                    toggleActions: 'play none none none'
                }

            });
        }

        gsap.set(cards, {

            opacity: 0,
            y: 60,
            scale: 0.94,
            rotationX: 4,
            transformPerspective: 1200,

            boxShadow: '0 20px 50px rgba(0,0,0,0.3)',
            borderColor: 'rgba(255,255,255,0.04)'

        });

        if (prefersReducedMotion) {

            gsap.to(cards, {

                opacity: 1,
                y: 0,
                scale: 1,
                rotationX: 0,
                duration: 0.5,
                stagger: 0.08,

                scrollTrigger: {
                    trigger: section,
                    start: 'top 80%',
                    toggleActions: 'play none none none'
                }

            });

            return;
        }

        var tl = gsap.timeline({

            scrollTrigger: {
                trigger: section,
                start: 'top 72%',
                toggleActions: 'play none none none'
            },

            defaults: {
                ease: 'power3.out',
                duration: 0.9
            }

        });

        cards.forEach(function(card, i) {

            tl.to(card, {

                opacity: 1,
                y: 0,
                scale: 1,
                rotationX: 0,
                duration: 0.8 + i * 0.04,
                ease: 'back.out(1.4)',

                onStart: function() {

                    var bars = card.querySelectorAll(
                        '.benefit-card__graph-bar'
                    );

                    bars.forEach(function(bar, bIndex) {

                        var targetHeight = 12 + Math.random() * 24;

                        gsap.to(bar, {
                            height: targetHeight,
                            duration: 0.6,
                            delay: 0.3 + bIndex * 0.04,
                            ease: 'power2.out'
                        });

                    });
                }

            }, i * 0.08);

            tl.to(card, {

                boxShadow: '0 0 40px rgba(7,214,160,0.04)',
                duration: 0.3,
                ease: 'power1.out',

                onComplete: function() {

                    gsap.to(card, {
                        boxShadow: '0 20px 50px rgba(0,0,0,0.4)',
                        duration: 0.5,
                        ease: 'power1.inOut'
                    });

                }

            }, i * 0.08 + 0.1);

        });

        var isMobile = window.matchMedia('(max-width: 760px)').matches;

        if (!isMobile && !prefersReducedMotion) {

            cards.forEach(function(card) {

                card.addEventListener('mousemove', function(e) {

                    var rect = card.getBoundingClientRect();

                    var x = (e.clientX - rect.left) / rect.width - 0.5;
                    var y = (e.clientY - rect.top) / rect.height - 0.5;

                    gsap.to(card, {

                        rotationY: x * 6,
                        rotationX: -y * 4,
                        duration: 0.5,
                        ease: 'power2.out',
                        overwrite: 'auto',

                        boxShadow: '0 30px 80px rgba(0,0,0,0.5), 0 0 60px rgba(7,214,160,0.05)',
                        borderColor: 'rgba(7,214,160,0.08)'

                    });

                });

                card.addEventListener('mouseleave', function() {

                    gsap.to(card, {

                        rotationY: 0,
                        rotationX: 0,
                        duration: 0.5,
                        ease: 'power2.out',
                        overwrite: 'auto',

                        boxShadow: '0 20px 50px rgba(0,0,0,0.4)',
                        borderColor: 'rgba(255,255,255,0.04)'

                    });

                });

            });
        }

        if (!prefersReducedMotion) {

            cards.forEach(function(card) {

                card.addEventListener('mouseenter', function() {

                    var bars = card.querySelectorAll(
                        '.benefit-card__graph-bar'
                    );

                    bars.forEach(function(bar, i) {

                        var heights = [18, 28, 14, 32, 22, 36, 24];

                        gsap.to(bar, {
                            height: heights[i] || 20,
                            duration: 0.5,
                            delay: i * 0.04,
                            ease: 'power2.out'
                        });

                    });

                });

                card.addEventListener('mouseleave', function() {

                    var bars = card.querySelectorAll(
                        '.benefit-card__graph-bar'
                    );

                    bars.forEach(function(bar, i) {

                        var heights = [12, 20, 8, 24, 16, 28, 18];

                        gsap.to(bar, {
                            height: heights[i] || 16,
                            duration: 0.4,
                            delay: i * 0.03,
                            ease: 'power2.inOut'
                        });

                    });

                });

            });
        }

        cards.forEach(function(card) {

            var numberEl = card.querySelector('.benefit-card__number');

            if (!numberEl) return;

            var target = parseInt(numberEl.textContent.trim());

            if (isNaN(target)) return;

            gsap.from(numberEl, {

                textContent: 0,
                duration: 1.2,
                ease: 'power2.out',

                snap: {
                    textContent: 1
                },

                scrollTrigger: {
                    trigger: card,
                    start: 'top 85%',
                    toggleActions: 'play none none none'
                }

            });

        });

        setTimeout(function() {
            ScrollTrigger.refresh();
        }, 400);

        var resizeTimer;

        window.addEventListener('resize', function() {

            clearTimeout(resizeTimer);

            resizeTimer = setTimeout(function() {
                ScrollTrigger.refresh();
            }, 300);

        });

    })();
</script>

<!-- =====================================================================
     SECTION 7 — TESTIMONIALS SCRIPT
====================================================================== -->
<script>
    (function() {

        var section = document.getElementById('testimonialsSection');
        var head = document.getElementById('testimonialsHead');
        var track = document.getElementById('testimonialsTrack');

        if (!track || !section) return;

        var hasGSAP = typeof gsap !== 'undefined' &&
            typeof ScrollTrigger !== 'undefined';

        var prefersReducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        if (hasGSAP) {

            gsap.registerPlugin(ScrollTrigger);

            if (head) {

                gsap.to(head, {

                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    ease: 'power3.out',

                    scrollTrigger: {
                        trigger: head,
                        start: 'top 80%',
                        toggleActions: 'play none none none'
                    }

                });
            }
        }

        if (!hasGSAP || prefersReducedMotion) {

            var fallbackCards = track.querySelectorAll('.testimonial-card');

            fallbackCards.forEach(function(c) {

                c.style.opacity = '1';
                c.style.transform = 'none';
                c.style.pointerEvents = 'auto';

            });

            return;
        }

        var cards = track.querySelectorAll('.testimonial-card');

        var cardWidth = cards[0] ?
            cards[0].offsetWidth + 30 :
            410;

        var cloneCount = 2;

        for (var i = 0; i < cloneCount; i++) {

            cards.forEach(function(card) {

                var clone = card.cloneNode(true);

                track.appendChild(clone);

            });
        }

        var allCards = track.querySelectorAll('.testimonial-card');

        gsap.set(allCards, {

            opacity: 1,
            scale: 0.92,
            rotationY: 4,
            transformPerspective: 1200,

            boxShadow: '0 20px 50px rgba(0,0,0,0.3)',
            borderColor: 'rgba(255,255,255,0.02)'

        });

        var totalWidth = allCards.length * cardWidth;
        var duration = 45;

        var tl = gsap.to(track, {

            x: -(totalWidth / 3) - 100,
            duration: duration,
            ease: 'none',
            repeat: -1,

            modifiers: {

                x: function(x) {

                    var max = totalWidth / 3;
                    var current = parseFloat(x);

                    if (current <= -max) return 0;

                    return x;
                }

            }

        });

        var isDragging = false;

        allCards.forEach(function(card) {

            card.addEventListener('mouseenter', function() {

                tl.pause();

                gsap.to(card, {

                    opacity: 1,
                    scale: 1.04,
                    rotationY: 0,
                    duration: 0.5,
                    ease: 'power2.out',

                    boxShadow: '0 30px 80px rgba(0,0,0,0.5), 0 0 60px rgba(7,214,160,0.06)',
                    borderColor: 'rgba(7,214,160,0.12)',

                    overwrite: 'auto'

                });

                var stars = card.querySelectorAll('.star');

                stars.forEach(function(star, i) {

                    gsap.fromTo(star, {

                        scale: 0.5,
                        opacity: 0.2

                    }, {

                        scale: 1,
                        opacity: 1,
                        duration: 0.3,
                        delay: i * 0.04,
                        ease: 'back.out(1.5)'

                    });

                });

                var status = card.querySelector('.testimonial-card__status');

                if (status) {

                    gsap.to(status, {
                        boxShadow: '0 0 30px rgba(7,214,160,0.08)',
                        duration: 0.4,
                        ease: 'power2.out'
                    });

                }

                var avatar = card.querySelector('.testimonial-card__avatar');

                if (avatar) {

                    gsap.to(avatar, {

                        boxShadow: '0 0 40px rgba(7,214,160,0.12)',
                        scale: 1.08,
                        duration: 0.4,
                        ease: 'power2.out'

                    });

                }

            });

            card.addEventListener('mouseleave', function() {

                if (!isDragging) tl.play();

                gsap.to(card, {

                    opacity: 1,
                    scale: 0.92,
                    rotationY: 4,
                    duration: 0.5,
                    ease: 'power2.inOut',

                    boxShadow: '0 20px 50px rgba(0,0,0,0.3)',
                    borderColor: 'rgba(255,255,255,0.02)',

                    overwrite: 'auto'

                });

                var avatar = card.querySelector('.testimonial-card__avatar');

                if (avatar) {

                    gsap.to(avatar, {

                        boxShadow: '0 0 0px rgba(7,214,160,0)',
                        scale: 1,
                        duration: 0.4,
                        ease: 'power2.inOut'

                    });

                }

                var status = card.querySelector('.testimonial-card__status');

                if (status) {

                    gsap.to(status, {

                        boxShadow: '0 0 0px rgba(7,214,160,0)',
                        duration: 0.4,
                        ease: 'power2.inOut'

                    });

                }

            });

        });

        var isMobile = window.matchMedia('(max-width: 760px)').matches;

        if (!isMobile && !prefersReducedMotion) {

            allCards.forEach(function(card) {

                card.addEventListener('mousemove', function(e) {

                    if (!card.matches(':hover')) return;

                    var rect = card.getBoundingClientRect();

                    var x = (e.clientX - rect.left) / rect.width - 0.5;
                    var y = (e.clientY - rect.top) / rect.height - 0.5;

                    gsap.to(card, {

                        rotationY: x * 5,
                        rotationX: -y * 3,
                        duration: 0.5,
                        ease: 'power2.out',
                        overwrite: 'auto',

                        boxShadow: '0 30px 80px rgba(0,0,0,0.5), 0 0 60px rgba(7,214,160,0.06)'

                    });

                });

            });
        }

        var startX = 0;
        var currentX = 0;
        var lastX = 0;
        var velocity = 0;

        track.addEventListener('mousedown', function(e) {

            isDragging = true;

            startX = e.clientX;

            currentX = parseFloat(
                track._gsTransform ? track._gsTransform.x : 0
            ) || 0;

            lastX = e.clientX;
            velocity = 0;

            tl.pause();

            track.style.cursor = 'grabbing';

        });

        window.addEventListener('mousemove', function(e) {

            if (!isDragging) return;

            var diff = e.clientX - startX;
            var newX = currentX + diff;

            var maxX = 0;
            var minX = -(totalWidth / 3);

            if (newX > maxX) newX = maxX;
            if (newX < minX) newX = minX;

            gsap.set(track, {
                x: newX
            });

            velocity = (e.clientX - lastX) * 0.2;

            lastX = e.clientX;

        });

        window.addEventListener('mouseup', function() {

            if (!isDragging) return;

            isDragging = false;

            track.style.cursor = 'grab';

            if (Math.abs(velocity) > 1) {

                var currentPos = gsap.getProperty(track, 'x');

                var targetX = currentPos + velocity * 15;

                var maxX = 0;
                var minX = -(totalWidth / 3);

                if (targetX > maxX) targetX = maxX;
                if (targetX < minX) targetX = minX;

                gsap.to(track, {

                    x: targetX,
                    duration: 1.2,
                    ease: 'power2.out',

                    onComplete: function() {

                        if (!track.matches(':hover')) {
                            tl.play();
                        }

                    }

                });

            } else {

                if (!track.matches(':hover')) {
                    tl.play();
                }

            }

        });

        var touchStartX = 0;
        var touchCurrentX = 0;
        var touchLastX = 0;
        var touchVelocity = 0;

        track.addEventListener('touchstart', function(e) {

            tl.pause();

            touchStartX = e.touches[0].clientX;
            touchCurrentX = gsap.getProperty(track, 'x') || 0;
            touchLastX = e.touches[0].clientX;

            touchVelocity = 0;

        }, {
            passive: true
        });

        track.addEventListener('touchmove', function(e) {

            var diff = e.touches[0].clientX - touchStartX;

            var newX = touchCurrentX + diff;

            var maxX = 0;
            var minX = -(totalWidth / 3);

            if (newX > maxX) newX = maxX;
            if (newX < minX) newX = minX;

            gsap.set(track, {
                x: newX
            });

            touchVelocity = (e.touches[0].clientX - touchLastX) * 0.2;

            touchLastX = e.touches[0].clientX;

        }, {
            passive: true
        });

        track.addEventListener('touchend', function() {

            if (Math.abs(touchVelocity) > 1) {

                var currentPos = gsap.getProperty(track, 'x');

                var targetX = currentPos + touchVelocity * 15;

                var maxX = 0;
                var minX = -(totalWidth / 3);

                if (targetX > maxX) targetX = maxX;
                if (targetX < minX) targetX = minX;

                gsap.to(track, {

                    x: targetX,
                    duration: 1.2,
                    ease: 'power2.out',

                    onComplete: function() {
                        tl.play();
                    }

                });

            } else {
                tl.play();
            }

        }, {
            passive: true
        });

        var resizeTimer5;

        window.addEventListener('resize', function() {

            clearTimeout(resizeTimer5);

            resizeTimer5 = setTimeout(function() {

                cardWidth = cards[0] ?
                    cards[0].offsetWidth + 30 :
                    410;

                totalWidth =
                    track.querySelectorAll('.testimonial-card').length *
                    cardWidth;

                var newDuration = 35 + Math.random() * 15;

                tl.duration(newDuration);

                ScrollTrigger.refresh();

            }, 300);

        });

    })();
</script>

<!-- =====================================================================
     SECTION 8 — FAQ SCRIPT
====================================================================== -->
<script>
    (function() {

        var items = document.querySelectorAll('.faq-item');

        if (!items.length) return;

        items.forEach(function(item) {

            var question = item.querySelector('.faq-question');

            if (!question) return;

            question.addEventListener('click', function() {

                var isActive = item.classList.contains('active');

                items.forEach(function(i) {
                    i.classList.remove('active');
                });

                if (!isActive) {
                    item.classList.add('active');
                }

            });

        });

        items[0].classList.add('active');

        if (typeof gsap !== 'undefined') {

            items.forEach(function(item) {

                var answer = item.querySelector('.faq-answer');

                if (!answer) return;

                var observer = new MutationObserver(function() {

                    if (item.classList.contains('active')) {

                        gsap.to(answer, {

                            maxHeight: answer.scrollHeight + 40,
                            duration: 0.4,
                            ease: 'power2.out',
                            opacity: 1,
                            padding: '0 0 24px 0'

                        });

                    } else {

                        gsap.to(answer, {

                            maxHeight: 0,
                            duration: 0.35,
                            ease: 'power2.inOut',
                            opacity: 0,
                            padding: '0 0 0 0'

                        });

                    }

                });

                observer.observe(item, {
                    attributes: true,
                    attributeFilter: ['class']
                });

            });
        }

    })();
</script>

<!-- =====================================================================
     SECTION 9 — FOOTER PARTICLE SCRIPT
====================================================================== -->
<script>
    (function() {

        var footer = document.querySelector('.footer-section');

        if (!footer) return;

        var bg = footer.querySelector('.footer-section__bg');

        if (!bg) return;

        var canvas = document.createElement('canvas');

        canvas.style.position = 'absolute';
        canvas.style.inset = '0';
        canvas.style.width = '100%';
        canvas.style.height = '100%';
        canvas.style.pointerEvents = 'none';
        canvas.style.zIndex = '0';

        bg.appendChild(canvas);

        var ctx = canvas.getContext('2d');

        var dpr = Math.min(window.devicePixelRatio || 1, 2);

        var cw = 0;
        var ch = 0;

        var particles = [];

        function resizeCanvas() {

            var rect = footer.getBoundingClientRect();

            cw = Math.max(1, Math.round(rect.width));
            ch = Math.max(1, Math.round(rect.height));

            canvas.width = Math.round(cw * dpr);
            canvas.height = Math.round(ch * dpr);

            canvas.style.width = cw + 'px';
            canvas.style.height = ch + 'px';

            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

            seedParticles();
        }

        function seedParticles() {

            particles = [];

            for (var i = 0; i < 28; i++) {

                particles.push({

                    x: Math.random() * cw,
                    y: Math.random() * ch,

                    r: 0.4 + Math.random() * 1.2,

                    vx: (Math.random() - 0.5) * 0.08,
                    vy: (Math.random() - 0.5) * 0.08,

                    a: 0.04 + Math.random() * 0.08

                });

            }
        }

        function drawParticles() {

            if (!cw || !ch) {
                requestAnimationFrame(drawParticles);
                return;
            }

            ctx.clearRect(0, 0, cw, ch);

            particles.forEach(function(p) {

                p.x += p.vx;
                p.y += p.vy;

                if (p.x < 0) p.x = cw;
                if (p.x > cw) p.x = 0;

                if (p.y < 0) p.y = ch;
                if (p.y > ch) p.y = 0;

                ctx.beginPath();

                ctx.arc(
                    p.x,
                    p.y,
                    p.r,
                    0,
                    Math.PI * 2
                );

                ctx.fillStyle = 'rgba(7,214,160,' + p.a + ')';

                ctx.fill();

            });

            requestAnimationFrame(drawParticles);
        }

        resizeCanvas();
        drawParticles();

        var resizeTimer6;

        window.addEventListener('resize', function() {

            clearTimeout(resizeTimer6);

            resizeTimer6 = setTimeout(resizeCanvas, 200);

        });

    })();
</script>

<!-- =====================================================================
     TAWK.TO LIVE CHAT — THE WOLF COMMERCE
     Replace the placeholder with this property's official embed URL only.
====================================================================== -->
<script type="text/javascript">
    (function () {
        'use strict';

        var widgetUrl = 'https://embed.tawk.to/6b0778d860dc213cacdcec0e/1k8aj03s4';

        // Do not load an unconfigured or invalid widget URL.
        if (!/^https:\/\/embed\.tawk\.to\/[a-zA-Z0-9]+\/[a-zA-Z0-9]+$/.test(widgetUrl)) {
            return;
        }

        // Avoid loading a second Tawk.to widget on the same page.
        if (document.querySelector('script[src^="https://embed.tawk.to/"]')) {
            console.warn('[Tawk.to] A widget script is already present. Verify the property ID.');
            return;
        }

        window.Tawk_API = window.Tawk_API || {};
        window.Tawk_LoadStart = new Date();

        var script = document.createElement('script');
        script.async = true;
        script.src = widgetUrl;
        script.charset = 'UTF-8';
        script.setAttribute('crossorigin', '*');

        (document.head || document.body).appendChild(script);
    })();
</script>
<!-- END TAWK.TO LIVE CHAT -->

</body>

</html>