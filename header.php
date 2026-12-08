<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <?php
    // SEO helper must be deployed alongside this header. Safe fallback if missing.
    if (is_file(__DIR__ . '/seo.php')) {
        require __DIR__ . '/seo.php';
    } else {
        echo '<title>' . htmlspecialchars((string) ($pageTitle ?? $page_title ?? 'The Wolf Commerce'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</title>';
    }
    ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <!-- Standard favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/favicon.png">
    <link rel="shortcut icon" href="assets/favicon.png" type="image/png">
    <!-- Font Awesome 6 CDN for Menu Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        /* ----- RESET & ROOT ----- */
        :root {
            --bg: #000000;
            --bg-deep: #000000;
            --pink: #07D6A0;
            --magenta: #0D4037;
            --violet: #0D4037;
            --ink: #ffffff;
            --muted: #9db3ac;
            --line: rgba(255, 255, 255, 0.09);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            background: var(--bg);
            color: var(--ink);
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            width: 100%;
            max-width: 100%;
        }

        ::selection {
            background: var(--pink);
            color: #000000;
        }

        .page {
            position: relative;
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
            overflow-y: hidden;
        }

        /* ----- NAV ----- */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 12%;
            background: linear-gradient(90deg, #000000, #000000a8);
            border-bottom: 1px solid rgb(7 214 160 / 32%);
        }

        .logo {
            font-family: 'Poppins', sans-serif;
            font-weight: 800;
            font-size: 19px;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--ink);
            white-space: nowrap;
        }

        .logo .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--pink);
            box-shadow: 0 0 12px 2px var(--pink);
            flex-shrink: 0;
        }

        /* ----- DESKTOP NAVIGATION LINKS ----- */
        .nav-links {
            display: flex;
            gap: 38px;
            list-style: none;
            align-items: center;
        }

        .nav-links>li {
            position: relative;
        }

        .nav-links>li>a {
            color: var(--muted);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            letter-spacing: 0.3px;
            transition: color 0.25s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .nav-links>li>a:hover {
            color: var(--ink);
        }

        /* ----- DESKTOP DROPDOWN MENU ----- */
        .nav-links .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 246px;
            background: rgba(0, 0, 0, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(7, 214, 160, 0.15);
            border-radius: 12px;
            padding: 12px 0;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s cubic-bezier(0.2, 0.9, 0.3, 1.2);
            z-index: 60;
            list-style: none;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
        }

        .nav-links>li:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-menu li a {
            display: block;
            padding: 10px 24px;
            color: var(--muted);
            text-decoration: none;
            font-size: 12.5px;
            font-weight: 500;
            transition: all 0.2s ease;
            letter-spacing: 0.3px;
        }

        .dropdown-menu li a:hover {
            color: var(--pink);
            background: rgba(7, 214, 160, 0.05);
        }

        .dropdown-menu li a i {
            margin-right: 10px;
            width: 18px;
            text-align: center;
        }

        .nav-cta {
            border: 1px solid var(--line);
            color: var(--ink);
            padding: 10px 22px;
            border-radius: 100px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            letter-spacing: 0.3px;
            transition: background 0.25s ease, border-color 0.25s ease;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .nav-cta:hover {
            background: var(--pink);
            border-color: var(--pink);
            color: #000000;
        }

        /* ----- HAMBURGER MENU ICON (Mobile) ----- */
        .hamburger-menu {
            display: none;
            font-size: 28px;
            color: var(--ink);
            cursor: pointer;
            transition: color 0.3s ease;
            z-index: 51;
        }

        .hamburger-menu:hover {
            color: var(--pink);
        }

        /* ----- MOBILE SIDEBAR (Off-Canvas) ----- */
        .mobile-sidebar {
            position: fixed;
            top: 0;
            right: -100%;
            /* Hidden off-screen */
            width: 320px;
            height: 100vh;
            height: 100svh;
            background: rgba(0, 0, 0, 0.96);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-left: 1px solid rgba(7, 214, 160, 0.2);
            z-index: 100;
            padding: 30px 25px;
            display: flex;
            flex-direction: column;
            gap: 25px;
            transition: right 0.4s cubic-bezier(0.2, 0.9, 0.3, 1.2);
            box-shadow: -10px 0 30px rgba(0, 0, 0, 0.5);
        }

        .mobile-sidebar.open {
            right: 0;
        }

        .mobile-sidebar__header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }

        .mobile-sidebar__logo img {
            max-width: 160px;
            height: auto;
            display: block;
        }

        .mobile-sidebar__close {
            font-size: 28px;
            color: var(--muted);
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .mobile-sidebar__close:hover {
            color: var(--pink);
        }

        .mobile-sidebar__links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .mobile-sidebar__links>li {
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
            padding: 12px 0;
        }

        .mobile-sidebar__links>li>a {
            color: var(--muted) !important;
            text-decoration: none !important;
            font-size: 17px;
            font-weight: 500;
            transition: color 0.3s ease;
            display: block;
            padding: 12px 0;
        }

        .mobile-sidebar__links>li>a:hover {
            color: var(--pink);
        }

        /* ----- MOBILE DROPDOWN ----- */
        .mobile-sidebar__links .dropdown-toggle {
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            text-decoration: none;
        }

        .mobile-sidebar__links .dropdown-toggle .arrow {
            transition: transform 0.3s ease;
            font-size: 14px;
        }

        .mobile-sidebar__links .dropdown-toggle.active .arrow {
            transform: rotate(180deg);
        }

        .mobile-sidebar__links .mobile-dropdown-menu {
            display: none;
            list-style: none;
            padding: 16px 0 16px 10px;
            flex-direction: column;
            gap: 2px;
        }

        .mobile-sidebar__links .mobile-dropdown-menu.open {
            display: flex;
        }

        .mobile-sidebar__links .mobile-dropdown-menu li a {
            color: var(--muted);
            text-decoration: none;
            font-size: 15px;
            font-weight: 400;
            transition: color 0.3s ease;
            display: block;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.02);
        }

        .mobile-sidebar__links .mobile-dropdown-menu li a:hover {
            color: var(--pink);
        }

        .mobile-sidebar__links .mobile-dropdown-menu li a i {
            margin-right: 10px;
            width: 18px;
            text-align: center;
        }

        .mobile-sidebar__cta {
            margin-top: auto;
        }

        .mobile-sidebar__cta .nav-cta {
            display: block;
            text-align: center;
            padding: 14px 20px;
            width: 100%;
        }

        .mobile-sidebar__overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            height: 100svh;
            background: rgba(0, 0, 0, 0.6);
            z-index: 99;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.4s ease;
        }

        .mobile-sidebar__overlay.active {
            opacity: 1;
            pointer-events: all;
        }

        /* ----- RESPONSIVE: LARGE DESKTOP (1300px - 1468px) ----- */
        @media (min-width: 1300px) and (max-width: 1468px) {
            nav {
                padding: 10px 5%;
            }

            .nav-links {
                gap: 28px;
            }

            .nav-links>li>a {
                font-size: 13px;
            }

            .dropdown-menu li a {
                font-size: 13px;
            }
        }

        /* ----- RESPONSIVE: TABLET (<= 1024px) ----- */
        @media (max-width: 1024px) {
            .hero-bottom-copy {
                width: min(380px, 46vw);
            }
        }

        @media (max-width: 900px) {
            nav {
                padding: 22px 5%;
            }
        }

        /* ----- RESPONSIVE: MOBILE (<= 760px) ----- */
        @media (max-width: 760px) {
            nav {
                padding: 18px 5%;
            }

            .logo {
                font-size: 16px;
                gap: 8px;
            }

            .nav-cta {
                padding: 9px 18px;
                font-size: 12.5px;
            }

            .wolf-wrap {
                opacity: 0.45;
            }

            .marquee-track span {
                font-size: clamp(38px, 8vw, 76px);
                -webkit-text-stroke: 1px rgba(255, 255, 255, 0.1);
                padding: 0 24px;
            }

            .hero-bottom-copy {
                left: 5%;
                right: 5%;
                bottom: 84px;
                width: auto;
            }

            .hero-bottom-copy h2 {
                font-size: clamp(20px, 6vw, 30px);
            }

            .hero-bottom-copy p {
                max-width: 340px;
                font-size: 13px;
            }

            .scroll-cue {
                bottom: 20px;
                right: 5%;
                font-size: 10.5px;
                gap: 8px;
            }

            .scroll-cue .line {
                height: 22px;
            }
        }

        /* ----- RESPONSIVE: MOBILE SMALL (<= 576px) - MENU ACTIVATES ----- */
        @media (max-width: 576px) {
            nav {
                padding: 14px 5%;
            }

            .nav-links {
                display: none;
                /* Hide desktop links */
            }

            .hamburger-menu {
                display: block;
                /* Show hamburger */
            }

            .nav-cta {
                display: none;
                /* Hide CTA button in main nav */
            }

            .logo {
                font-size: 15px;
                gap: 6px;
            }

            .logo .dot {
                width: 6px;
                height: 6px;
            }
        }

        /* ----- RESPONSIVE: MOBILE EXTRA SMALL (<= 480px) ----- */
        @media (max-width: 480px) {
            nav {
                padding: 12px 5%;
                gap: 8px;
            }

            .logo {
                font-size: 13px;
                gap: 6px;
                letter-spacing: 0.2px;
            }

            .logo .dot {
                width: 6px;
                height: 6px;
            }

            .marquee-track span {
                font-size: clamp(32px, 10vw, 56px);
                padding: 0 18px;
            }

            .hero-bottom-copy {
                bottom: 78px;
            }

            .hero-bottom-copy h2 {
                font-size: clamp(18px, 6.5vw, 24px);
            }

            .hero-bottom-copy p {
                max-width: none;
                font-size: 12.5px;
                line-height: 1.55;
            }

            .hero-bottom-copy::before {
                width: 28px;
                margin-bottom: 10px;
            }

            .scroll-cue {
                bottom: 16px;
                font-size: 9.5px;
                letter-spacing: 1.5px;
            }
        }

        @media (max-width: 360px) {
            .logo {
                font-size: 11.5px;
            }

            .hero-bottom-copy h2 {
                font-size: clamp(16px, 6.5vw, 21px);
            }

            .hero-bottom-copy p {
                font-size: 12px;
            }
        }

        @media (max-height: 480px) and (max-width: 900px) {
            .hero-bottom-copy {
                bottom: 54px;
            }

            .hero-bottom-copy p {
                display: none;
            }

            .scroll-cue {
                bottom: 14px;
            }

            .marquee-track span {
                font-size: clamp(28px, 7vw, 48px);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .scroll-cue .line {
                animation: none;
                opacity: 0.6;
            }
        }

        /* ----- HERO (with fresh #07d6a0 background) ----- */
        .hero-pin {
            position: relative;
            height: 100vh;
            height: 100svh;
            width: 100%;
            overflow: hidden;
            contain: layout paint;
            will-change: transform;
        }

        /* Ensure all sections stack properly */
        .page>section {
            position: relative;
            z-index: 1;
            will-change: transform;
        }

        /* Make sure hero content stays visible during scroll */
        .hero-pin .wolf-wrap,
        .hero-pin .wolf-glow,
        .hero-pin .hero-overlay,
        .hero-pin .grain,
        .hero-pin .marquee-wrapper,
        .hero-pin .hero-bottom-copy,
        .hero-pin .scroll-cue {
            will-change: transform, opacity;
        }

        /* subtle grain overlay */
        .grain {
            position: absolute;
            inset: 0;
            pointer-events: none;
            opacity: 0.05;
            mix-blend-mode: overlay;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='2' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
            z-index: 3;
        }

        .wolf-wrap {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            display: block;
            z-index: 1;
            pointer-events: none;
        }

        .wolf-glow {
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 80% 70% at 50% 40%, rgba(7, 214, 160, 0.30), transparent 70%);
            z-index: 1;
            pointer-events: none;
        }

        /* readability overlay (softer because of teal bg) */
        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(0, 0, 0, 0.65) 0%, rgb(0 0 0 / 28%) 14%, rgba(0, 0, 0, 0.15) 100%), linear-gradient(to top, rgba(0, 0, 0, 0.50), transparent 50%);
            z-index: 2;
            pointer-events: none;
        }

        /* ----- CANVAS (wolf sequence) ----- */
        .wolf-canvas {
            width: 100%;
            height: 100%;
            display: block;
            pointer-events: none;
            will-change: opacity;
            transform: translateZ(0);
            backface-visibility: hidden;
            contain: strict;
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        .wolf-canvas.is-ready {
            opacity: 1;
        }

        /* ----- MARQUEE (center hero) ----- */
        .marquee-wrapper {
            position: absolute;
            top: 50%;
            left: 0;
            width: 100%;
            transform: translateY(-50%);
            z-index: 4;
            overflow: hidden;
            pointer-events: none;
            opacity: 0.85;
            -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 8%, #000 92%, transparent 100%);
            mask-image: linear-gradient(90deg, transparent 0%, #000 8%, #000 92%, transparent 100%);
        }

        .marquee-track {
            display: flex;
            white-space: nowrap;
            will-change: transform;
            transform: translateZ(0);
        }

        .marquee-track span {
            font-family: 'Poppins', sans-serif;
            font-weight: 800;
            font-size: clamp(56px, 11vw, 150px);
            letter-spacing: 0.02em;
            color: #ffffff;
            -webkit-text-stroke: 1px rgba(255, 255, 255, 0.12);
            padding: 0 40px;
            text-transform: uppercase;
        }

        .marquee-track span .highlight {
            color: var(--pink);
            -webkit-text-stroke: 1px var(--pink);
        }

        /* ----- BOTTOM-LEFT COPY ----- */
        .hero-bottom-copy {
            position: absolute;
            left: 5%;
            bottom: 44px;
            z-index: 5;
            width: min(420px, 42vw);
            pointer-events: none;
        }

        .hero-bottom-copy::before {
            content: '';
            display: block;
            width: 36px;
            height: 1px;
            margin-bottom: 14px;
            background: var(--pink);
            box-shadow: 0 0 10px rgba(7, 214, 160, 0.45);
        }

        .hero-bottom-copy h2 {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: clamp(22px, 2.4vw, 32px);
            line-height: 1.15;
            letter-spacing: -0.01em;
            color: var(--ink);
        }

        .hero-bottom-copy p {
            font-family: 'Poppins', sans-serif;
            color: var(--muted);
            font-size: clamp(13px, 1vw, 15px);
            line-height: 1.6;
            margin-top: 10px;
            max-width: 420px;
        }

        /* ----- SCROLL CUE ----- */
        .scroll-cue {
            position: absolute;
            bottom: 34px;
            left: auto;
            right: 5%;
            z-index: 5;
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--muted);
            font-size: 11.5px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .scroll-cue .line {
            width: 1px;
            height: 34px;
            background: linear-gradient(var(--pink), transparent);
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 35;
            }

            50% {
                opacity: 1;
            }
        }
    </style>
</head>

<body>

    <div class="page">

        <!-- NAV -->
        <nav>
            <div class="logo"><a href="./"><img src="wolf-Logo.png" width="255px" height="80px" alt="The Wolf Commerce Logo" /></a></div>
            <ul class="nav-links">
                <li><a href="./">Home</a></li>
                <li><a href="about.php">About Us</a></li>
                <li>
                    <a href="#">Services <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i></a>
                    <!-- Desktop Dropdown -->
                    <ul class="dropdown-menu">
                        <li><a href="amazon-automation.php"><i class="fa-brands fa-amazon"></i> Amazon Automation</a></li>
                        <li><a href="ebay-automation.php"><i class="fa-brands fa-ebay"></i> eBay Automation</a></li>
                        <li><a href="etsy-automation.php"><i class="fa-brands fa-etsy"></i> Etsy Automation</a></li>
                        <li><a href="walmart-automation.php"><i class="fa-solid fa-cart-shopping"></i> Walmart Automation</a></li>
                        <li><a href="tiktok-shop-automation.php"><i class="fa-brands fa-tiktok"></i> TikTok Shop Automation</a></li>
                        <li><a href="shopify-automation.php"><i class="fa-brands fa-shopify"></i> Shopify Automation</a></li>
                    </ul>
                </li>
                <li><a href="packages.php">Packages</a></li>
                <li><a href="contact.php">Contact Us</a></li>
            </ul>
            <a href="contact.php" class="nav-cta">Get in Touch</a>

            <!-- Hamburger Menu Icon (Only shows on <= 576px) -->
            <div class="hamburger-menu" id="hamburgerMenu">
                <i class="fa-solid fa-bars"></i>
            </div>
        </nav>

        <!-- Mobile Sidebar Overlay -->
        <div class="mobile-sidebar__overlay" id="sidebarOverlay"></div>

        <!-- Mobile Sidebar (Off-Canvas Menu) -->
        <div class="mobile-sidebar" id="mobileSidebar">
            <div class="mobile-sidebar__header">
                <a href="./" class="mobile-sidebar__logo">
                    <img src="wolf-Logo.png" alt="The Wolf Commerce Logo" />
                </a>
                <div class="mobile-sidebar__close" id="closeSidebar">
                    <i class="fa-solid fa-xmark"></i>
                </div>
            </div>
            <ul class="mobile-sidebar__links">
                <li><a href="./">Home</a></li>
                <li><a href="about.php">About Us</a></li>
                <li>
                    <div class="dropdown-toggle">
                        <a href="#" style="text-decoration: none;color: var(--muted);font-weight: 500;">Services</a>
                        <span class="arrow"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>
                    <ul class="mobile-dropdown-menu">
                        <li><a href="amazon-automation.php"><i class="fa-brands fa-amazon"></i> Amazon Automation</a></li>
                        <li><a href="ebay-automation.php"><i class="fa-brands fa-ebay"></i> eBay Automation</a></li>
                        <li><a href="etsy-automation.php"><i class="fa-brands fa-etsy"></i> Etsy Automation</a></li>
                        <li><a href="walmart-automation.php"><i class="fa-solid fa-cart-shopping"></i> Walmart Automation</a></li>
                        <li><a href="tiktok-shop-automation.php"><i class="fa-brands fa-tiktok"></i> TikTok Shop Automation</a></li>
                        <li><a href="shopify-automation.php"><i class="fa-brands fa-shopify"></i> Shopify Automation</a></li>
                    </ul>
                </li>
                <li><a href="packages.php">Packages</a></li>
                <li><a href="contact.php">Contact Us</a></li>
            </ul>
            <div class="mobile-sidebar__cta">
                <a href="contact.php" class="nav-cta">Get in Touch</a>
            </div>
        </div>

        <!-- ===== JAVASCRIPT FOR MOBILE MENU ===== -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const hamburger = document.getElementById('hamburgerMenu');
                const sidebar = document.getElementById('mobileSidebar');
                const closeBtn = document.getElementById('closeSidebar');
                const overlay = document.getElementById('sidebarOverlay');

                // Function to open sidebar
                function openSidebar() {
                    sidebar.classList.add('open');
                    overlay.classList.add('active');
                    document.body.style.overflow = 'hidden'; // Prevent background scrolling
                }

                // Function to close sidebar
                function closeSidebar() {
                    sidebar.classList.remove('open');
                    overlay.classList.remove('active');
                    document.body.style.overflow = ''; // Restore background scrolling
                }

                // Event Listeners
                if (hamburger) {
                    hamburger.addEventListener('click', openSidebar);
                }
                if (closeBtn) {
                    closeBtn.addEventListener('click', closeSidebar);
                }
                if (overlay) {
                    overlay.addEventListener('click', closeSidebar);
                }

                // Close sidebar on Escape key press
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && sidebar.classList.contains('open')) {
                        closeSidebar();
                    }
                });

                // ----- MOBILE DROPDOWN TOGGLE -----
                const dropdownToggle = document.querySelector('.mobile-sidebar__links .dropdown-toggle');
                const mobileDropdown = document.querySelector('.mobile-sidebar__links .mobile-dropdown-menu');

                if (dropdownToggle && mobileDropdown) {
                    dropdownToggle.addEventListener('click', function(e) {
                        e.preventDefault();
                        this.classList.toggle('active');
                        mobileDropdown.classList.toggle('open');
                    });
                }
            });
        </script>