<?php $wolfSeoPage = 'tiktok-shop-automation.php';
include __DIR__ . '/header.php'; ?>

<!-- Font Awesome 6 CDN for Real Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- =====================================================================
     PAGE SPECIFIC CSS (Only for TikTok Shop Automation Page)
========================================================================= -->
<style>
    /* ----- ROOT VARIABLES (Exact Homepage Match) ----- */
    :root {
        --bg: #000000;
        --pink: #07D6A0;
        --ink: #ffffff;
        --muted: #9db3ac;
        --line: rgba(255, 255, 255, 0.09);
    }

    /* ----- PAGE SPACING UTILITIES ----- */
    .section-padding {
        padding: 60px 0 60px;
    }

    .section-padding-sm {
        padding: 60px 0 60px;
    }

    .container-custom {
        max-width: 1450px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* ----- PREMIUM BUTTONS ----- */
    .btn-primary-wolf {
        display: inline-block;
        padding: 16px 44px;
        border-radius: 100px;
        background: #fff;
        color: #000;
        font-weight: 600;
        font-size: 15px;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.2, 0.9, 0.3, 1.2);
        box-shadow: 0 0 20px rgba(7, 214, 160, 0.2);
        border: none;
        cursor: pointer;
    }

    .btn-primary-wolf:hover {
        transform: scale(1.05);
        box-shadow: 0 0 50px rgba(7, 214, 160, 0.4);
        background: #06c08e;
    }

    .btn-outline-wolf {
        display: inline-block;
        padding: 16px 44px;
        border-radius: 100px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: var(--ink);
        font-weight: 600;
        font-size: 15px;
        text-decoration: none;
        transition: all 0.3s;
        background: transparent;
    }

    .btn-outline-wolf:hover {
        border-color: var(--pink);
        color: var(--pink);
        transform: scale(1.05);
    }

    /* =====================================================================
       SECTION 1: PREMIUM HERO (Cinematic Storytelling)
    ====================================================================== */
    .tt-hero {
        position: relative;
        width: 100%;
        min-height: 100vh;
        min-height: 93vh;
        display: flex;
        align-items: center;
        padding: 170px 0 60px;
        overflow: hidden;
        isolation: isolate;
    }

    /* Subtle Background Particles (Secondary, not main) */
    .tt-hero__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 40%, rgba(7, 214, 160, 0.08), transparent 70%);
    }

    .tt-hero__bg::before {
        content: '';
        position: absolute;
        inset: -50%;
        background: conic-gradient(from 0deg at 50% 50%, transparent 0deg, rgba(7, 214, 160, 0.03) 60deg, transparent 120deg, rgba(7, 214, 160, 0.03) 180deg, transparent 240deg, rgba(7, 214, 160, 0.03) 300deg, transparent 360deg);
        animation: hero-spin 30s linear infinite;
        opacity: 0.5;
    }

    @keyframes hero-spin {
        to {
            transform: rotate(360deg);
        }
    }

    .tt-hero__inner {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 60px;
    }

    .tt-hero__content {
        flex: 1 1 50%;
        opacity: 0;
        transform: translateY(30px);
    }

    .tt-hero__badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-family: 'Poppins', sans-serif;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: var(--pink);
        margin-bottom: 24px;
    }

    .tt-hero__badge::before,
    .tt-hero__badge::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .tt-hero__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(42px, 5vw, 72px);
        line-height: 1.05;
        letter-spacing: -0.02em;
        color: var(--ink);
        margin-bottom: 24px;
    }

    .tt-hero__title span {
        color: var(--pink);
        text-shadow: 0 0 40px rgba(7, 214, 160, 0.15);
    }

    .tt-hero__desc {
        font-family: 'Poppins', sans-serif;
        font-size: clamp(16px, 1.1vw, 18px);
        line-height: 1.7;
        color: var(--muted);
        max-width: 520px;
        margin-bottom: 36px;
    }

    .tt-hero__cta-group {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
    }

    /* Primary Visual: Premium Illustration */
    .tt-hero__visual {
        flex: 1 1 45%;
        position: relative;
        height: 500px;
        display: flex;
        align-items: center;
        justify-content: center;
        perspective: 1200px;
        opacity: 0;
        transform: translateX(30px);
    }

    .tt-hero__visual img {
        width: 120%;
        max-width: 900px;
        height: auto;
        border-radius: 32px;
        /* box-shadow: 0 30px 80px rgba(0, 0, 0, 0.6), 0 0 60px rgba(7, 214, 160, 0.05); */
        transform: rotateY(-5deg) rotateX(5deg);
        transition: transform 0.6s ease;
    }

    .tt-hero__visual:hover img {
        transform: rotateY(0deg) rotateX(0deg) scale(1.02);
    }

    @media (max-width: 1024px) {
        .tt-hero {
            min-height: auto;
        }

        .tt-hero__inner {
            flex-direction: column;
            text-align: center;
        }

        .tt-hero__desc {
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
        }

        .tt-hero__cta-group {
            justify-content: center;
        }

        .tt-hero__visual {
            height: auto;
            margin-top: 40px;
        }

        .tt-hero__visual img {
            max-width: 80%;
            transform: none;
        }

        .tt-hero__visual:hover img {
            transform: scale(1.02);
        }
    }

    /* =====================================================================
       SECTION 2: WHAT IS TIKTOK SHOP AUTOMATION (Split Layout)
    ====================================================================== */
    .tt-what-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
    }

    .tt-what-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 70% 50% at 10% 50%, rgba(7, 214, 160, 0.04), transparent 60%);
    }

    .tt-what-section__inner {
        display: flex;
        align-items: center;
        gap: 80px;
    }

    .tt-what-content {
        flex: 1;
        opacity: 0;
        transform: translateX(-30px);
    }

    .tt-what-content__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-family: 'Poppins', sans-serif;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: var(--pink);
        margin-bottom: 20px;
    }

    .tt-what-content__eyebrow::before,
    .tt-what-content__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .tt-what-content__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(36px, 4vw, 52px);
        line-height: 1.08;
        color: var(--ink);
        margin-bottom: 20px;
    }

    .tt-what-content__title span {
        color: var(--pink);
    }

    .tt-what-content__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 16px;
        line-height: 1.7;
        color: var(--muted);
        margin-bottom: 24px;
    }

    .tt-what-visual {
        flex: 1;
        opacity: 0;
        transform: translateX(30px);
    }

    .tt-what-visual img {
        width: 100%;
        border-radius: 32px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    @media (max-width: 1024px) {
        .tt-what-section__inner {
            flex-direction: column-reverse;
            gap: 50px;
            text-align: center;
        }

        .tt-what-content__desc {
            max-width: 100%;
        }

        .tt-what-content__eyebrow {
            justify-content: center;
        }
    }

    /* =====================================================================
       SECTION 3: WHY CHOOSE US (Comparison Cards)
    ====================================================================== */
    .tt-why-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
    }

    .tt-why-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 30%, rgba(7, 214, 160, 0.06), transparent 70%);
    }

    .tt-why-header {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 60px;
        opacity: 0;
        transform: translateY(30px);
    }

    .tt-why-header__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-family: 'Poppins', sans-serif;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: var(--pink);
        margin-bottom: 18px;
    }

    .tt-why-header__eyebrow::before,
    .tt-why-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .tt-why-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 50px);
        line-height: 1.08;
        color: var(--ink);
    }

    .tt-why-header__title span {
        color: var(--pink);
    }

    .tt-why-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }

    .tt-why-card {
        position: relative;
        padding: 40px 30px;
        border-radius: 28px;
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.04), rgba(255, 255, 255, 0.01));
        border: 1px solid rgba(255, 255, 255, 0.04);
        backdrop-filter: blur(12px);
        transform: translateY(40px);
        opacity: 0;
        transition: all 0.6s cubic-bezier(0.2, 0.9, 0.3, 1.2);
        overflow: hidden;
    }

    .tt-why-card::before {
        content: '';
        position: absolute;
        inset: -1px;
        border-radius: 28px;
        padding: 1px;
        background: conic-gradient(from 0deg, transparent 0deg, rgba(7, 214, 160, 0.15) 60deg, transparent 120deg, rgba(7, 214, 160, 0.15) 180deg, transparent 240deg, rgba(7, 214, 160, 0.15) 300deg, transparent 360deg);
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.6s ease;
        animation: border-spin 10s linear infinite;
    }

    @keyframes border-spin {
        to {
            transform: rotate(360deg);
        }
    }

    .tt-why-card:hover {
        transform: translateY(-8px) scale(1.02);
        border-color: rgba(7, 214, 160, 0.1);
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5), 0 0 40px rgba(7, 214, 160, 0.05);
    }

    .tt-why-card:hover::before {
        opacity: 1;
    }

    .tt-why-card__icon {
        font-size: 32px;
        display: block;
        margin-bottom: 16px;
        transition: transform 0.5s;
    }

    .tt-why-card__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 22px;
        color: var(--ink);
        margin-bottom: 10px;
    }

    .tt-why-card__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        color: var(--muted);
        line-height: 1.6;
    }

    @media (max-width: 1024px) {
        .tt-why-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .tt-why-grid {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       SECTION 4: GROWTH PROCESS (Redesigned Zig-Zag Timeline)
    ====================================================================== */
    .tt-process-section {
        background: linear-gradient(45deg, #0d40378f, transparent);
        position: relative;
        overflow: hidden;
        isolation: isolate;
        padding: 80px 0 80px;
    }

    .tt-process-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 70% 50% at 50% 50%, rgba(7, 214, 160, 0.05), transparent 70%);
    }

    .tt-process-header {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 60px;
        opacity: 0;
        transform: translateY(30px);
    }

    .tt-process-header__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-family: 'Poppins', sans-serif;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: var(--pink);
        margin-bottom: 18px;
    }

    .tt-process-header__eyebrow::before,
    .tt-process-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .tt-process-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08;
        color: var(--ink);
    }

    .tt-process-header__title span {
        color: var(--pink);
    }

    /* --- ZIG-ZAG TIMELINE LAYOUT --- */
    .tt-process-timeline {
        position: relative;
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 0;
    }

    /* Central Vertical Line */
    .tt-process-timeline::before {
        content: '';
        position: absolute;
        left: 50%;
        top: 0;
        bottom: 0;
        width: 3px;
        background: linear-gradient(to bottom, var(--pink), rgba(7, 214, 160, 0.1));
        transform: translateX(-50%);
        box-shadow: 0 0 20px rgba(7, 214, 160, 0.3);
        opacity: 0.5;
    }

    /* Top Glowing Node */
    .tt-process-timeline::after {
        content: '';
        position: absolute;
        left: 50%;
        top: -10px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: var(--pink);
        box-shadow: 0 0 40px rgba(7, 214, 160, 0.6);
        transform: translateX(-50%) scale(1);
        animation: timeline-dot-pulse 2s ease-in-out infinite;
        z-index: 2;
    }
    @keyframes timeline-dot-pulse {
        0%, 100% { transform: translateX(-50%) scale(0.9); opacity: 0.7; }
        50% { transform: translateX(-50%) scale(1.2); opacity: 1; }
    }

    /* Step Row Container */
    .tt-process-step {
        position: relative;
        width: 50%;
        padding: 0 60px 60px 0;
        opacity: 0;
        transform: translateY(40px) scale(0.95);
        transition: all 0.4s;
    }

    /* Alternate Layout (Zig-Zag) */
    .tt-process-step:nth-child(odd) {
        margin-left: 0;
        padding: 0 60px 60px 0;
        text-align: right;
    }
    .tt-process-step:nth-child(even) {
        margin-left: 50%;
        padding: 0 0 60px 60px;
        text-align: left;
    }

    /* Step Cards */
    .tt-process-step__card {
        position: relative;
        padding: 30px 32px 28px;
        border-radius: 24px;
        background: linear-gradient(160deg, rgba(255,255,255,0.04), rgba(255,255,255,0.01));
        border: 1px solid rgba(255,255,255,0.04);
        backdrop-filter: blur(12px);
        box-shadow: 0 20px 50px #00000059;
        transition: all 0.5s cubic-bezier(0.2, 0.9, 0.3, 1.2);
        transform-style: preserve-3d;
    }
    .tt-process-step__card:hover {
        transform: translateY(-6px) scale(1.02);
        border-color: rgba(7, 214, 160, 0.15);
        box-shadow: 0 30px 70px rgba(0,0,0,0.5), 0 0 40px rgba(7, 214, 160, 0.05);
    }

    /* Step Number Badge (Left/Right aligned) */
    .tt-process-step__badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: rgba(7, 214, 160, 0.1);
        border: 1px solid rgba(7, 214, 160, 0.2);
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 14px;
        color: var(--pink);
        margin-bottom: 14px;
        transition: all 0.4s;
    }
    .tt-process-step__card:hover .tt-process-step__badge {
        background: rgba(7, 214, 160, 0.2);
        box-shadow: 0 0 30px rgba(7,214,160,0.2);
        transform: scale(1.05) rotate(-5deg);
    }

    /* Alternate Badge Alignment */
    .tt-process-step:nth-child(odd) .tt-process-step__badge {
        float: right;
        margin-left: 14px;
        margin-right: 0;
    }
    .tt-process-step:nth-child(even) .tt-process-step__badge {
        float: left;
        margin-right: 14px;
        margin-left: 0;
    }

    /* Text Wrapper to clear float */
    .tt-process-step__text-wrapper {
        overflow: hidden; /* Clearfix for float */
    }

    .tt-process-step__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 22px;
        color: var(--ink);
        margin-bottom: 6px;
        display: block;
    }

    .tt-process-step__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        color: var(--muted);
        line-height: 1.6;
        display: block;
    }

    /* Connecting Dots on the Line */
    .tt-process-step::before {
        content: '';
        position: absolute;
        top: 30px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: var(--pink);
        box-shadow: 0 0 20px rgba(7, 214, 160, 0.4);
        border: 2px solid var(--bg);
        z-index: 1;
    }
    .tt-process-step:nth-child(odd)::before { right: -7px; }
    .tt-process-step:nth-child(even)::before { left: -7px; }

    /* Connector Lines to the Center */
    .tt-process-step::after {
        content: '';
        position: absolute;
        top: 36px;
        height: 2px;
        width: 30px;
        background: rgba(7, 214, 160, 0.2);
    }
    .tt-process-step:nth-child(odd)::after { right: -22px; }
    .tt-process-step:nth-child(even)::after { left: -22px; }

    /* --- Responsive: Tablet & Mobile --- */
    @media (max-width: 1024px) {
        .tt-process-step {
            width: 100%;
            padding: 0 0 40px 0 !important;
            margin-left: 0 !important;
            text-align: left !important;
        }
        .tt-process-timeline::before { left: 20px; }
        .tt-process-timeline::after { left: 20px; transform: translateX(-50%); }
        .tt-process-step::before { left: 12px !important; right: auto !important; top: 22px; }
        .tt-process-step::after { display: none; }
        .tt-process-step__card { padding: 24px 20px 20px 40px; }
        .tt-process-step__badge { float: none !important; margin: 0 0 12px 0 !important; }
    }

    /* =====================================================================
       SECTION 5: WHAT WE AUTOMATE (Icon Grid)
    ====================================================================== */
    .tt-features-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
    }

    .tt-features-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 90% 30%, rgba(7, 214, 160, 0.05), transparent 60%);
    }

    .tt-features-header {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 60px;
        opacity: 0;
        transform: translateY(30px);
    }

    .tt-features-header__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-family: 'Poppins', sans-serif;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: var(--pink);
        margin-bottom: 18px;
    }

    .tt-features-header__eyebrow::before,
    .tt-features-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .tt-features-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08;
        color: var(--ink);
    }

    .tt-features-header__title span {
        color: var(--pink);
    }

    .tt-features-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .tt-feature-card {
        padding: 30px 24px;
        border-radius: 24px;
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.03), rgba(255, 255, 255, 0.005));
        border: 1px solid rgba(255, 255, 255, 0.04);
        text-align: center;
        transform: translateY(30px) scale(0.95);
        opacity: 0;
        transition: all 0.5s cubic-bezier(0.2, 0.9, 0.3, 1.2);
    }

    .tt-feature-card:hover {
        transform: translateY(-6px) scale(1.02);
        border-color: rgba(7, 214, 160, 0.1);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
    }

    .tt-feature-card__icon {
        font-size: 36px;
        display: block;
        margin-bottom: 12px;
        transition: transform 0.5s;
    }

    .tt-feature-card:hover .tt-feature-card__icon {
        transform: scale(1.2) rotateY(-15deg);
    }

    .tt-feature-card__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 18px;
        color: var(--ink);
        margin-bottom: 6px;
    }

    .tt-feature-card__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        color: var(--muted);
        line-height: 1.5;
    }

    @media (max-width: 1024px) {
        .tt-features-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .tt-features-grid {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       SECTION 6: AI DASHBOARD (Visual Mockup)
    ====================================================================== */
    .tt-dashboard-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
        padding: 60px 0 60px;
    }

    .tt-dashboard-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 50%, rgba(7, 214, 160, 0.08), transparent 70%);
    }

    .tt-dashboard-header {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 50px;
        opacity: 0;
        transform: translateY(30px);
    }

    .tt-dashboard-header__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-family: 'Poppins', sans-serif;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: var(--pink);
        margin-bottom: 18px;
    }

    .tt-dashboard-header__eyebrow::before,
    .tt-dashboard-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .tt-dashboard-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08;
        color: var(--ink);
    }

    .tt-dashboard-header__title span {
        color: var(--pink);
    }

    /* CSS-Coded Dashboard Mockup (Replaces Illustration) */
    .tt-dashboard-mockup {
        position: relative;
        max-width: 1100px;
        margin: 0 auto;
        border-radius: 32px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(12px);
        padding: 40px;
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5);
        transform: translateY(30px);
        opacity: 0;
        perspective: 1200px;
    }

    .tt-dashboard-mockup:hover {
        transform: rotateX(2deg) scale(1.01);
        border-color: rgba(7, 214, 160, 0.1);
    }

    .tt-dashboard-mockup__header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        padding-bottom: 20px;
    }

    .tt-dashboard-mockup__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 20px;
        color: var(--ink);
    }

    .tt-dashboard-mockup__status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 16px;
        border-radius: 100px;
        background: rgba(7, 214, 160, 0.1);
        border: 1px solid rgba(7, 214, 160, 0.15);
        font-size: 12px;
        font-weight: 600;
        color: var(--pink);
    }

    .tt-dashboard-mockup__status::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--pink);
        animation: pulse-dot 1.5s ease-in-out infinite;
    }

    @keyframes pulse-dot {

        0%,
        100% {
            opacity: 0.4;
            transform: scale(0.8);
        }

        50% {
            opacity: 1;
            transform: scale(1.2);
        }
    }

    .tt-dashboard-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .tt-dash-widget {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.04);
        border-radius: 20px;
        padding: 20px;
        transition: all 0.4s;
    }

    .tt-dash-widget:hover {
        border-color: rgba(7, 214, 160, 0.1);
        background: rgba(255, 255, 255, 0.04);
        transform: translateY(-4px);
    }

    .tt-dash-widget__label {
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .tt-dash-widget__value {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 28px;
        color: var(--ink);
        display: block;
        margin: 8px 0 4px;
    }

    .tt-dash-widget__change {
        font-size: 13px;
        font-weight: 600;
        color: var(--pink);
    }

    .tt-dash-widget__graph {
        display: flex;
        align-items: flex-end;
        gap: 4px;
        height: 30px;
        margin-top: 10px;
    }

    .tt-dash-widget__graph span {
        width: 4px;
        border-radius: 2px;
        background: rgba(7, 214, 160, 0.2);
        height: 10px;
    }

    @media (max-width: 1024px) {
        .tt-dashboard-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .tt-dashboard-mockup {
            padding: 20px;
        }

        .tt-dashboard-grid {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       SECTION 7: TRUST & STATISTICS (Animated Counters)
    ====================================================================== */
    .tt-trust-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
        padding: 60px 0 60px;
    }

    .tt-trust-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 70% 50% at 50% 30%, rgba(7, 214, 160, 0.04), transparent 70%);
    }

    .tt-trust-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
        text-align: center;
        max-width: 1280px;
        margin: 0 auto;
    }

    .tt-trust-stat {
        padding: 40px 20px;
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.04);
        transform: translateY(30px);
        opacity: 0;
        transition: all 0.4s;
    }

    .tt-trust-stat:hover {
        transform: translateY(-4px);
        border-color: rgba(7, 214, 160, 0.1);
    }

    .tt-trust-stat__number {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(32px, 3vw, 48px);
        color: var(--ink);
        display: block;
        margin-bottom: 4px;
    }

    .tt-trust-stat__number span {
        color: var(--pink);
    }

    .tt-trust-stat__label {
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    @media (max-width: 1024px) {
        .tt-trust-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .tt-trust-stats {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       SECTION 8: CLIENT SUCCESS (Premium Testimonials)
    ====================================================================== */
    .tt-testimonials-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
    }

    .tt-testimonials-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 50% 40% at 70% 30%, rgba(7, 214, 160, 0.04), transparent 70%);
    }

    .tt-testimonials-header {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 60px;
        opacity: 1;
        transform: translateY(30px);
    }

    .tt-testimonials-header__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-family: 'Poppins', sans-serif;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: var(--pink);
        margin-bottom: 18px;
    }

    .tt-testimonials-header__eyebrow::before,
    .tt-testimonials-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .tt-testimonials-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08;
        color: var(--ink);
    }

    .tt-testimonials-header__title span {
        color: var(--pink);
    }

    .tt-testimonials-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
        max-width: 1100px;
        margin: 0 auto;
    }

    .tt-testimonial-card {
        padding: 40px;
        border-radius: 28px;
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.04), rgba(255, 255, 255, 0.01));
        border: 1px solid rgba(255, 255, 255, 0.04);
        backdrop-filter: blur(12px);
        transform: translateY(30px);
        opacity: 0;
        transition: all 0.5s;
    }

    .tt-testimonial-card:hover {
        transform: translateY(-6px);
        border-color: rgba(7, 214, 160, 0.1);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
    }

    .tt-testimonial-card__stars {
        color: var(--pink);
        font-size: 18px;
        margin-bottom: 14px;
    }

    .tt-testimonial-card__quote {
        font-family: 'Poppins', sans-serif;
        font-size: 16px;
        font-style: italic;
        color: var(--muted);
        line-height: 1.7;
        margin-bottom: 20px;
    }

    .tt-testimonial-card__author {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .tt-testimonial-card__avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(7, 214, 160, 0.2), rgba(7, 214, 160, 0.05));
        border: 1px solid rgba(7, 214, 160, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: var(--pink);
    }

    .tt-testimonial-card__name {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        color: var(--ink);
        display: block;
    }

    .tt-testimonial-card__role {
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        color: var(--muted);
    }

    @media (max-width: 760px) {
        .tt-testimonials-grid {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       SECTION 9: FAQ (Premium Accordion)
    ====================================================================== */
    .tt-faq-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
        padding: 60px 0 60px;
    }

    .tt-faq-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 20%, rgba(7, 214, 160, 0.04), transparent 70%);
    }

    .tt-faq-inner {
        max-width: 800px;
        margin: 0 auto;
    }

    .tt-faq-header {
        text-align: center;
        margin-bottom: 50px;
        opacity: 0;
        transform: translateY(30px);
    }

    .tt-faq-header__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-family: 'Poppins', sans-serif;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: var(--pink);
        margin-bottom: 18px;
    }

    .tt-faq-header__eyebrow::before,
    .tt-faq-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .tt-faq-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 48px);
        line-height: 1.08;
        color: var(--ink);
    }

    .tt-faq-header__title span {
        color: var(--pink);
    }

    .tt-faq-item {
        border-bottom: 1px solid rgba(255, 255, 255, 0.04);
        transition: border-color 0.3s;
    }

    .tt-faq-item:hover {
        border-color: rgba(7, 214, 160, 0.15);
    }

    .tt-faq-question {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 0;
        cursor: pointer;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 17px;
        color: var(--ink);
        transition: color 0.3s;
        user-select: none;
    }

    .tt-faq-question:hover {
        color: var(--pink);
    }

    .tt-faq-question .icon {
        font-size: 24px;
        color: var(--pink);
        transition: transform 0.4s cubic-bezier(0.2, 0.9, 0.3, 1.2);
        flex-shrink: 0;
        margin-left: 16px;
    }

    .tt-faq-item.active .tt-faq-question .icon {
        transform: rotate(45deg);
    }

    .tt-faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.5s cubic-bezier(0.2, 0.9, 0.3, 1.2), opacity 0.4s ease, padding 0.4s ease;
        opacity: 0;
        padding: 0 0 0 0;
    }

    .tt-faq-item.active .tt-faq-answer {
        max-height: 200px;
        opacity: 1;
        padding: 0 0 24px 0;
    }

    .tt-faq-answer p {
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        color: var(--muted);
        line-height: 1.7;
    }

    /* =====================================================================
       SECTION 10: FINAL CTA
    ====================================================================== */
    .tt-cta-section {
        position: relative;
        width: 100%;
        padding: 60px 0;
        background: linear-gradient(45deg, #0d40378f, transparent);
        overflow: hidden;
        isolation: isolate;
        text-align: center;
    }

    .tt-cta-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 50%, rgba(7, 214, 160, 0.08), transparent 70%);
    }

    .tt-cta-section__bg::before {
        content: '';
        position: absolute;
        inset: -50%;
        background: conic-gradient(from 0deg at 50% 50%, transparent 0deg, rgba(7, 214, 160, 0.04) 60deg, transparent 120deg, rgba(7, 214, 160, 0.04) 180deg, transparent 240deg, rgba(7, 214, 160, 0.04) 300deg, transparent 360deg);
        animation: cta-spin 25s linear infinite;
    }

    @keyframes cta-spin {
        to {
            transform: rotate(360deg);
        }
    }

    .tt-cta-inner {
        max-width: 800px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
        opacity: 0;
        transform: translateY(30px);
    }

    .tt-cta-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(36px, 5vw, 48px);
        line-height: 1.08;
        color: var(--ink);
        margin-bottom: 20px;
    }

    .tt-cta-title span {
        color: var(--pink);
    }

    .tt-cta-desc {
        font-family: 'Poppins', sans-serif;
        font-size: 18px;
        color: var(--muted);
        line-height: 1.7;
        margin-bottom: 40px;
    }

    /* ----- RESPONSIVE TWEAKS ----- */
    @media (min-width: 1300px) and (max-width: 1468px) {
        .container-custom {
            max-width: 1200px;
        }
    }

    @media (max-width: 576px) {
        .section-padding {
            padding: 60px 0 0px;
        }
        .tt-hero__visual{
            margin-top: 0px;
        }
        .tt-hero__visual img{
            max-width: 100%;
        }
        .tt-hero{
            padding: 170px 0 10px;
        }
        .tt-hero__title {
            font-size: 28px;
        }
        .tt-what-section__inner{
            flex-direction: column;
        }
        .tt-why-card,
        .tt-feature-card,
        .tt-testimonial-card {
            padding: 24px 16px;
        }
        .tt-process-step__title{
            font-size: 20px;
        }
        .tt-process-step__desc{
            font-size: 14px;
        }
        .tt-dashboard-mockup {
            padding: 16px;
        }
        .tt-trust-section{
            padding: 0px 0 0px;
        }
        .tt-cta-title {
            font-size: 26px;
        }
        .tt-cta-desc {
            font-size: 14px;
        }

        .btn-primary-wolf,
        .btn-outline-wolf {
            width: 100%;
            text-align: center;
        }
    }

    /* The photograph stays in its original flex slot until WebGL has painted. */
    .tt-hero__visual[data-tt-engine-fit] { min-width: 0; }
    .tt-hero__visual[data-tt-engine-ready] > img { visibility: hidden; }

    .tt-hero__visual .tt-engine {
        position: absolute;
        inset: 0;
        z-index: 1;
        display: grid;
        grid-template-rows: auto minmax(0, 1fr) auto auto auto;
        box-sizing: border-box;
        padding: 12px 0;
        font-family: 'Poppins', sans-serif;
        text-align: left;
        color: var(--ink);
        visibility: hidden;
        isolation: isolate;
        pointer-events: none;
    }
    .tt-hero__visual[data-tt-engine-ready] .tt-engine { visibility: visible; }
    .tt-engine .tt-engine__row {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 8px;
        padding: 0 4%;
        min-width: 0;
    }
    .tt-engine .tt-engine__row--lower { align-items: flex-start; }
    .tt-engine .tt-engine__module {
        box-sizing: border-box;
        flex: 1 1 0;
        max-width: 218px;
        display: grid;
        grid-template-columns: 22px minmax(0,1fr);
        gap: 8px;
        align-items: center;
        min-width: 0;
        padding: 9px 11px;
        border: 1px solid var(--line);
        border-radius: 10px;
        background: linear-gradient(135deg, rgba(20,32,30,.96), rgba(6,13,12,.92));
        box-shadow: inset 0 1px rgba(255,255,255,.035), 0 5px 14px rgba(0,0,0,.22);
        transition: border-color .32s ease;
    }
    .tt-engine .tt-engine__module[data-signal] { border-color: rgba(7,214,160,.46); }
    .tt-engine .tt-engine__icon {
        display: block;
        width: 21px;
        height: 21px;
        fill: none;
        stroke: var(--pink);
        stroke-width: 1.4;
        stroke-linecap: round;
        stroke-linejoin: round;
    }
    .tt-engine .tt-engine__name,
    .tt-engine .tt-engine__detail { display: block; white-space: nowrap; }
    .tt-engine .tt-engine__name { font-size: 12px; font-weight: 600; line-height: 1.35; color: var(--ink); }
    .tt-engine .tt-engine__detail { margin-top: 2px; font-size: 10px; font-weight: 400; line-height: 1.4; color: var(--muted); }
    .tt-engine .tt-engine__module[data-signal] .tt-engine__detail { color: #b6e4d6; }
    .tt-engine .tt-engine__field {
        position: relative;
        min-width: 0;
        min-height: 0;
        background: radial-gradient(ellipse 62% 49% at 50% 62%, rgba(7,214,160,.11), transparent 79%);
    }
    .tt-engine .tt-engine__canvas, .tt-engine .tt-engine__wires {
        position: absolute;
        inset: 0;
        display: block;
        width: 100%;
        height: 100%;
    }
    .tt-engine .tt-engine__wire { fill: none; stroke: #36685b; stroke-width: 1; }
    .tt-engine .tt-engine__packet {
        fill: none;
        stroke: var(--pink);
        stroke-width: 1.45;
        stroke-linecap: round;
        stroke-dasharray: .075 .925;
        opacity: 0;
        animation: tt-engine-wire 2.2s linear infinite;
    }
    .tt-engine [data-signal] > .tt-engine__packet { opacity: .86; }
    .tt-engine .tt-engine__terminal { fill: var(--pink); stroke: #14382e; stroke-width: 1; }
    @keyframes tt-engine-wire { to { stroke-dashoffset: -1; } }
    .tt-engine:not([data-running]) .tt-engine__packet { animation-play-state: paused; }
    .tt-engine .tt-engine__control {
        position: relative;
        z-index: 3;
        flex: 0 0 38px;
        align-self: center;
        display: grid;
        place-items: center;
        padding: 0;
        width: 38px;
        height: 38px;
        background: rgba(7,17,14,.88);
        color: var(--muted);
        border: 1px solid var(--line);
        border-radius: 50%;
        cursor: pointer;
        pointer-events: auto;
        touch-action: manipulation;
    }
    .tt-engine .tt-engine__control:hover, .tt-engine .tt-engine__control:focus-visible {
        border-color: var(--pink);
        color: var(--pink);
    }
    .tt-engine .tt-engine__control:focus-visible { outline: 2px solid var(--pink); outline-offset: 2px; }
    .tt-engine .tt-engine__control svg { display: block; width: 13px; height: 13px; fill: currentColor; }
    .tt-engine .tt-engine__control [data-play],
    .tt-engine .tt-engine__control[data-paused] [data-pause] { display: none; }
    .tt-engine .tt-engine__control[data-paused] [data-play] { display: inline; }
    @media (max-width: 1024px) {
        .tt-hero__visual[data-tt-engine-fit] {
            flex: none;
            width: min(100%, 710px);
            height: clamp(350px, 65vw, 500px);
        }
        .tt-hero__visual .tt-engine { padding: 13px 0; }
    }
    @media (max-width: 576px) {
        .tt-hero__visual[data-tt-engine-fit] { height: clamp(390px, 105vw, 490px); }
        .tt-hero__visual .tt-engine { padding: 4px 0 9px; }
        .tt-engine .tt-engine__row { padding: 0 1px; gap: 4px; }
        .tt-engine .tt-engine__module { grid-template-columns: minmax(0,1fr); gap: 5px; padding: 7px; border-radius: 8px; }
        .tt-engine .tt-engine__icon { display: none; }
        .tt-engine .tt-engine__name { font-size: 11px; }
        .tt-engine .tt-engine__detail { font-size: 10px; }
        .tt-engine .tt-engine__control { flex-basis: 36px; width: 36px; height: 36px; }
    }
    @media (max-width: 360px) {
        .tt-engine .tt-engine__module { grid-template-columns: minmax(0,1fr); padding-inline: 5px; }
        .tt-engine .tt-engine__name { font-size: 10px; }
        .tt-engine .tt-engine__icon { display: none; }
    }
    @media (prefers-reduced-motion: reduce) {
        .tt-engine .tt-engine__module { transition: none; }
    }

    .tt-engine .tt-engine__meter {
        grid-column: 1 / -1;
        display: block;
        height: 2px;
        overflow: hidden;
        border-radius: 2px;
        background: rgba(157,179,172,.12);
    }
    .tt-engine .tt-engine__meter > span {
        display: block;
        width: 100%;
        height: 100%;
        background: var(--pink);
        transform: scaleX(.05);
        transform-origin: left;
    }
    .tt-engine .tt-engine__status {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 9px;
        padding-top: 10px;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.4;
    }
    .tt-engine .tt-engine__demo {
        padding-right: 9px;
        border-right: 1px solid rgba(157,179,172,.25);
    }
    .tt-engine .tt-engine__stage { min-width: 106px; color: #b5d2c7; }
    @media (max-width: 576px) {
        .tt-engine .tt-engine__status { font-size: 9px; padding-top: 8px; }
        .tt-engine .tt-engine__stage { min-width: 99px; }
    }

    .tt-engine .tt-engine__analytics {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 10px 8px 0;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.4;
    }
    .tt-engine .tt-engine__analytics b { font-weight: 500; color: #d0e9de; }
    .tt-engine .tt-engine__spark { display: block; width: 80px; height: 22px; }
    .tt-engine .tt-engine__status { padding-top: 5px; }
    @media (max-width: 576px) {
        .tt-engine .tt-engine__analytics { font-size: 9px; gap: 8px; padding-top: 8px; }
        .tt-engine .tt-engine__spark { width: 64px; height: 18px; }
    }

    .tt-hero__visual[data-tt-engine-no-gsap] { opacity: 1; transform: none; }
    .tt-engine .tt-engine__control::before { content: ""; position: absolute; inset: -4px; }
</style>

<!-- =====================================================================
     SECTION 1: PREMIUM HERO
====================================================================== -->
<section class="tt-hero">
    <div class="tt-hero__bg"></div>
    <div class="container-custom tt-hero__inner">
        <div class="tt-hero__content">
            <span class="tt-hero__badge">TikTok Shop Automation</span>
            <h1 class="tt-hero__title">Dominate <span>TikTok Shop</span></h1>
            <p class="tt-hero__desc">
                Full-spectrum TikTok Shop management with AI-driven product trends, video content optimization, and social commerce automation.
                Take back your time while we scale your viral sales.
            </p>
            <div class="tt-hero__cta-group">
                <a href="#cta" class="btn-primary-wolf">Start Scaling</a>
                <a href="#process" class="btn-outline-wolf">See the Process</a>
            </div>
        </div>
        <div class="tt-hero__visual">
            <img src="assets/tiktok-shop.png" alt="TikTok Shop Automation Hero">
            <div class="tt-engine" aria-hidden="true">
                <div class="tt-engine__row">
                    <div class="tt-engine__module" data-module="discovery" aria-hidden="true">
                        <svg class="tt-engine__icon" viewBox="0 0 24 24"><path d="M3 18l5-6 4 3 8-10 M15 5h5v5"/></svg>
                        <div><span class="tt-engine__name">Product discovery</span><span class="tt-engine__detail">Product analyzed</span></div>
                        <span class="tt-engine__meter"><span></span></span>
                    </div>
                    <button class="tt-engine__control" type="button" aria-label="Pause animation" title="Pause animation">
                        <svg viewBox="0 0 16 16" aria-hidden="true"><path data-pause d="M3 2h3v12H3z M10 2h3v12h-3z"/><path data-play d="M4 2v12l10-6z"/></svg>
                    </button>
                    <div class="tt-engine__module" data-module="content" aria-hidden="true">
                        <svg class="tt-engine__icon" viewBox="0 0 24 24"><rect x="6" y="2" width="12" height="20" rx="3"/><path d="m10 8 5 4-5 4z"/></svg>
                        <div><span class="tt-engine__name">Video & tags</span><span class="tt-engine__detail">Preparing content</span></div>
                        <span class="tt-engine__meter"><span></span></span>
                    </div>
                </div>
                <div class="tt-engine__field" role="img" aria-label="Illustrative TikTok Shop social-commerce workflow. A skincare product moves through discovery, vertical video preparation, shoppable tagging, creator campaign coordination, inventory synchronization and parcel fulfillment. All activity and orders are simulated.">
                    <canvas class="tt-engine__canvas" aria-hidden="true"></canvas>
                    <svg class="tt-engine__wires" aria-hidden="true" focusable="false"></svg>
                </div>
                <div class="tt-engine__row tt-engine__row--lower" aria-hidden="true">
                    <div class="tt-engine__module" data-module="campaign">
                        <svg class="tt-engine__icon" viewBox="0 0 24 24"><circle cx="9" cy="7" r="3"/><path d="M3 20v-3c0-5 12-5 12 0v3 M17 4a3 3 0 0 1 0 6 M18 14c3 0 3 3 3 6"/></svg>
                        <div><span class="tt-engine__name">Creator campaigns</span><span class="tt-engine__detail">Matching product</span></div>
                        <span class="tt-engine__meter"><span></span></span>
                    </div>
                    <div class="tt-engine__module" data-module="fulfillment">
                        <svg class="tt-engine__icon" viewBox="0 0 24 24"><path d="m3 8 9-5 9 5-9 5z M3 8v9l9 5 9-5V8 M12 13v9"/></svg>
                        <div><span class="tt-engine__name">Orders & stock</span><span class="tt-engine__detail">Awaiting order</span></div>
                        <span class="tt-engine__meter"><span></span></span>
                    </div>
                </div>
                <div class="tt-engine__analytics" aria-hidden="true">
                    <span>Orders processed</span>
                    <svg viewBox="0 0 88 22" class="tt-engine__spark" aria-hidden="true"><path d="M2 20H86" stroke="#28453a" fill="none"/><path class="tt-engine__trend" d="M2 18 14 14 26 15 38 10 50 12 62 7 74 8 86 3" stroke="#07D6A0" fill="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <span><b data-demo-orders>0</b>orders</span>
                </div>
                <div class="tt-engine__status" aria-hidden="true"><span class="tt-engine__demo">Illustrative</span><span class="tt-engine__stage">Product analyzed</span></div>
            </div>
        </div>
    </div>
</section>

<!-- TikTok Shop hero WebGL enhancement -->
<script>
(() => {
    'use strict';
    const host = document.querySelector('.tt-hero__visual');
    const root = host && host.querySelector('.tt-engine');
    if (!root || root.dataset.initialized) return;
    root.dataset.initialized = 'true';
    const canvas = root.querySelector('canvas');
    const field = root.querySelector('.tt-engine__field');
    const wires = root.querySelector('.tt-engine__wires');
    const control = root.querySelector('.tt-engine__control');
    const stageLabel = root.querySelector('.tt-engine__stage');
    const trend = root.querySelector('.tt-engine__trend');
    const orderCount = root.querySelector('[data-demo-orders]');
    const photo = host.querySelector(':scope > img');
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    const finePointer = matchMedia('(hover: hover) and (pointer: fine)');
    const compact = matchMedia('(max-width: 576px)');
    const lean =
        navigator.connection?.saveData ||
        (navigator.hardwareConcurrency || 8) <= 4 ||
        compact.matches;
    const events = new AbortController();
    const eventOptions = { signal: events.signal };
    let engine = null;
    let library = null;
    let loading = false;
    let failed = false;
    let destroyed = false;
    let contextLost = false;
    let pageActive = true;
    let nearby = false;
    let inView = false;
    let manualPause = null;
    let frame = 0;
    let previous = 0;
    let elapsed = 1.8;
    let dirty = true;
    let width = 0;
    let height = 0;
    let pixelRatio = 0;
    let pixelCap = lean ? 1.25 : 1.75;
    let frameInterval = lean ? 1000 / 30 : 0;
    let nextHudUpdate = 0;
    let sampledFrames = 0;
    let sampleDuration = 0;
    let targetX = 0,
        targetY = 0,
        pointerX = 0,
        pointerY = 0;
    let entrance = null;
    let seen = false;
    let nearObserver, viewObserver, resizeObserver;
    const modules = Array.from(root.querySelectorAll('[data-module]')).map(
        (element) => ({
            element,
            name: element.dataset.module,
            detail: element.querySelector('.tt-engine__detail'),
            meter: element.querySelector('.tt-engine__meter > span'),
            progress: -1,
            message: '',
            active: null,
            wire: null,
            track: null,
            packet: null,
            terminal: null,
        }),
    );
    const svgNS = 'http://www.w3.org/2000/svg';
    for (const item of modules) {
        item.wire = document.createElementNS(svgNS, 'g');
        for (const kind of ['track', 'packet', 'terminal']) {
            const element = document.createElementNS(
                svgNS,
                kind === 'terminal' ? 'circle' : 'path',
            );
            element.setAttribute(
                'class',
                'tt-engine__' + (kind === 'track' ? 'wire' : kind),
            );
            if (kind === 'packet') element.setAttribute('pathLength', '1');
            if (kind === 'terminal') element.setAttribute('r', '2.5');
            item[kind] = element;
            item.wire.append(element);
        }
        wires.append(item.wire);
    }

    const playing = () =>
        manualPause === null ? !motion.matches : !manualPause;
    const visible = () =>
        inView && pageActive && !document.hidden && !contextLost;
    function stop() {
        cancelAnimationFrame(frame);
        frame = 0;
        previous = 0;
        root.removeAttribute('data-running');
        if (entrance) entrance.pause();
    }
    function refreshState() {
        if (destroyed || failed) return;
        const paused = !playing();
        control.toggleAttribute('data-paused', paused);
        control.setAttribute(
            'aria-label',
            paused ? 'Play animation' : 'Pause animation',
        );
        control.title = paused ? 'Play animation' : 'Pause animation';
        if (!visible() || !engine) {
            stop();
            return;
        }
        root.toggleAttribute('data-running', !paused);
        if (entrance) {
            if (paused) entrance.progress(1);
            else entrance.resume();
        }
        if (!frame && (dirty || !paused)) frame = requestAnimationFrame(tick);
    }
    function fallback() {
        failed = true;
        stop();
        host.removeAttribute('data-tt-engine-ready');
        host.removeAttribute('data-tt-engine-fit');
        root.setAttribute('aria-hidden', 'true');
        photo.removeAttribute('aria-hidden');
        if (engine) {
            engine.dispose();
            engine = null;
        }
        if (entrance) {
            entrance.kill();
            entrance = null;
        }
        events.abort();
        nearObserver?.disconnect();
        viewObserver?.disconnect();
        resizeObserver?.disconnect();
    }
    function connectWires() {
        if (!engine || width < 1 || height < 1) return;
        // offset measurements are independent of the parent's GSAP entrance transform.
        for (const item of modules) {
            const projected = engine.anchors[item.name]
                .clone()
                .project(engine.camera);
            const endX = ((projected.x + 1) * width) / 2;
            const endY = ((1 - projected.y) * height) / 2;
            const top = item.name === 'discovery' || item.name === 'content';
            const startX =
                item.element.offsetLeft + item.element.offsetWidth / 2;
            const startY = top ? 0 : height;
            const elbowY = top
                ? Math.min(endY - 9, 24)
                : Math.max(endY + 9, height - 23);
            const route =
                'M' +
                startX.toFixed(1) +
                ',' +
                startY +
                ' V' +
                elbowY.toFixed(1) +
                ' L' +
                endX.toFixed(1) +
                ',' +
                endY.toFixed(1);
            item.track.setAttribute('d', route);
            item.packet.setAttribute('d', route);
            item.terminal.setAttribute('cx', endX.toFixed(1));
            item.terminal.setAttribute('cy', endY.toFixed(1));
        }
    }
    function resize() {
        if (!engine || destroyed || failed) return;
        const w = Math.round(field.clientWidth),
            h = Math.round(field.clientHeight);
        const dpr = Math.min(
            window.devicePixelRatio || 1,
            pixelCap,
            compact.matches ? 1.25 : 1.75,
        );
        if (
            w < 1 ||
            h < 1 ||
            (w === width && h === height && dpr === pixelRatio)
        )
            return;
        width = w;
        height = h;
        pixelRatio = dpr;
        try {
            engine.fit(width, height, pixelRatio);
            wires.setAttribute('viewBox', '0 0 ' + width + ' ' + height);
            connectWires();
            dirty = true;
            refreshState();
        } catch (_) {
            fallback();
        }
    }
    function updateHud() {
        for (const item of modules) {
            const active = engine.signals[item.name] > 0.35;
            if (item.active !== active) {
                item.active = active;
                item.element.toggleAttribute('data-signal', active);
                item.wire.toggleAttribute('data-signal', active);
            }
            const status = engine.workflow[item.name];
            const progress = Math.round(status.progress * 100) / 100;
            if (item.progress !== progress) {
                item.meter.style.transform =
                    'scaleX(' + Math.max(0.035, progress) + ')';
                item.progress = progress;
            }
            if (item.message !== status.message) {
                item.detail.textContent = status.message;
                item.message = status.message;
            }
        }
        if (stageLabel.textContent !== engine.workflow.stage)
            stageLabel.textContent = engine.workflow.stage;
        let line = '';
        for (let i = 0; i < engine.analytics.length; i++) {
            line +=
                (i ? ' L' : 'M') +
                (2 + (i * 84) / (engine.analytics.length - 1)).toFixed(1) +
                ',' +
                engine.analytics[i].toFixed(1);
        }
        trend.setAttribute('d', line);
        const completed = String(engine.workflow.completed);
        if (orderCount.textContent !== completed)
            orderCount.textContent = completed;
    }
    function tick(stamp) {
        frame = 0;
        if (!engine || destroyed || failed || !visible()) {
            stop();
            return;
        }
        if (!host.isConnected) {
            destroy();
            return;
        }
        const delta = previous ? stamp - previous : 0;
        if (!dirty && frameInterval && delta < frameInterval - 1) {
            frame = requestAnimationFrame(tick);
            return;
        }
        const seconds = Math.min(delta / 1000, 0.12);
        if (playing()) elapsed += seconds;
        const ease = 1 - Math.exp(-seconds * 5.5);
        pointerX += (targetX - pointerX) * ease;
        pointerY += (targetY - pointerY) * ease;
        try {
            engine.draw(elapsed, pointerX, pointerY);
            if (engine.lost()) return;
            if (!seen) {
                seen = true;
                host.setAttribute('data-tt-engine-ready', '');
                root.setAttribute('aria-hidden', 'false');
                photo.setAttribute('aria-hidden', 'true');
                // GSAP owns the outer entrance. This optional tween touches only the child modules.
                if (window.gsap && playing()) {
                    entrance = window.gsap.fromTo(
                        modules.map((item) => item.element),
                        { opacity: 0, y: 5 },
                        {
                            opacity: 1,
                            y: 0,
                            duration: 0.48,
                            stagger: 0.045,
                            ease: 'power2.out',
                        },
                    );
                }
            } else if (!host.hasAttribute('data-tt-engine-ready')) {
                host.setAttribute('data-tt-engine-ready', '');
                root.setAttribute('aria-hidden', 'false');
                photo.setAttribute('aria-hidden', 'true');
            }
            if (stamp >= nextHudUpdate || dirty) {
                updateHud();
                nextHudUpdate = stamp + 100;
            }
            // Sustained frame pressure lowers this component's resolution and cadence once.
            if (playing() && delta > 0 && !frameInterval) {
                sampleDuration += Math.min(delta, 100);
                sampledFrames++;
                if (sampledFrames >= 90) {
                    if (sampleDuration / sampledFrames > 29) {
                        pixelCap = 1;
                        frameInterval = 1000 / 30;
                        resize();
                    }
                    sampledFrames = 0;
                    sampleDuration = 0;
                }
            }
        } catch (_) {
            fallback();
            return;
        }
        previous = stamp;
        dirty = false;
        if (playing() && !frame) frame = requestAnimationFrame(tick);
    }
    async function initialize() {
        if (
            loading ||
            engine ||
            failed ||
            destroyed ||
            !nearby ||
            document.hidden ||
            !pageActive
        )
            return;
        loading = true;
        try {
            // Fixed ESM version, no globals or bundler, and no dependency on the site's GSAP instance.
            library ||= import(
                'https://cdn.jsdelivr.net/npm/three@0.160.1/build/three.module.min.js'
            );
            const THREE = await library;
            if (
                destroyed ||
                failed ||
                document.hidden ||
                !pageActive ||
                !nearby
            )
                return;
            engine = buildSocialStudio(THREE, canvas, lean);
            host.setAttribute('data-tt-engine-fit', '');
            resize();
            if (window.ResizeObserver) {
                resizeObserver = new ResizeObserver(resize);
                resizeObserver.observe(field);
            }
            refreshState();
        } catch (_) {
            if (!destroyed) fallback();
        } finally {
            loading = false;
        }
    }
    function visibilityChanged() {
        dirty = true;
        if (!document.hidden) initialize();
        refreshState();
    }
    function resetPointer() {
        targetX = 0;
        targetY = 0;
    }
    function destroy() {
        destroyed = true;
        stop();
        events.abort();
        nearObserver?.disconnect();
        viewObserver?.disconnect();
        resizeObserver?.disconnect();
        if (entrance) entrance.kill();
        if (engine) {
            engine.dispose();
            engine = null;
        }
    }
    control.addEventListener(
        'click',
        () => {
            manualPause = playing();
            resetPointer();
            dirty = true;
            previous = 0;
            refreshState();
        },
        eventOptions,
    );
    motion.addEventListener(
        'change',
        () => {
            manualPause = null;
            resetPointer();
            pointerX = 0;
            pointerY = 0;
            dirty = true;
            previous = 0;
            refreshState();
        },
        eventOptions,
    );
    finePointer.addEventListener('change', resetPointer, eventOptions);
    host.addEventListener(
        'pointermove',
        (event) => {
            if (
                !finePointer.matches ||
                !playing() ||
                !engine ||
                event.pointerType !== 'mouse'
            )
                return;
            const rect = host.getBoundingClientRect();
            targetX = Math.max(
                -1,
                Math.min(
                    1,
                    ((event.clientX - rect.left) / rect.width - 0.5) * 2,
                ),
            );
            targetY = Math.max(
                -1,
                Math.min(
                    1,
                    ((event.clientY - rect.top) / rect.height - 0.5) * 2,
                ),
            );
        },
        { ...eventOptions, passive: true },
    );
    host.addEventListener('pointerleave', resetPointer, eventOptions);
    document.addEventListener(
        'visibilitychange',
        visibilityChanged,
        eventOptions,
    );
    window.addEventListener('resize', resize, {
        ...eventOptions,
        passive: true,
    });
    canvas.addEventListener(
        'webglcontextlost',
        (event) => {
            event.preventDefault();
            contextLost = true;
            stop();
            host.removeAttribute('data-tt-engine-ready');
            root.setAttribute('aria-hidden', 'true');
            photo.removeAttribute('aria-hidden');
        },
        eventOptions,
    );
    canvas.addEventListener(
        'webglcontextrestored',
        () => {
            contextLost = false;
            dirty = true;
            previous = 0;
            pixelRatio = 0;
            // Renderer restoration finishes in the same event before this scheduled frame runs.
            queueMicrotask(() => {
                if (!destroyed && !failed) {
                    resize();
                    refreshState();
                }
            });
        },
        eventOptions,
    );
    window.addEventListener(
        'pagehide',
        (event) => {
            pageActive = false;
            if (event.persisted) stop();
            else destroy();
        },
        eventOptions,
    );
    window.addEventListener(
        'pageshow',
        () => {
            pageActive = true;
            dirty = true;
            initialize();
            resize();
            refreshState();
        },
        eventOptions,
    );
    if (window.IntersectionObserver) {
        nearObserver = new IntersectionObserver(
            (entries) => {
                nearby = entries[0].isIntersecting;
                if (nearby) initialize();
            },
            { rootMargin: '220px 0px' },
        );
        viewObserver = new IntersectionObserver(
            (entries) => {
                inView =
                    entries[0].isIntersecting &&
                    entries[0].intersectionRatio > 0.015;
                dirty = true;
                refreshState();
            },
            { threshold: [0, 0.015] },
        );
        nearObserver.observe(host);
        viewObserver.observe(host);
    } else {
        // Older engines can still pause offscreen without a continuous layout-measurement loop.
        function checkVisibility() {
            const bounds = host.getBoundingClientRect();
            inView = bounds.bottom > 0 && bounds.top < innerHeight;
            nearby = bounds.bottom > -220 && bounds.top < innerHeight + 220;
            if (nearby) initialize();
            dirty = true;
            refreshState();
        }
        window.addEventListener('scroll', checkVisibility, {
            ...eventOptions,
            passive: true,
        });
        window.addEventListener('resize', checkVisibility, {
            ...eventOptions,
            passive: true,
        });
        checkVisibility();
    }
    function revealWithoutGsap() {
        if (!window.gsap || !window.ScrollTrigger)
            host.setAttribute('data-tt-engine-no-gsap', '');
    }
    if (document.readyState === 'complete') revealWithoutGsap();
    else window.addEventListener('load', revealWithoutGsap, { once: true });
    refreshState();
    if (document.fonts) {
        document.fonts.ready.then(() => {
            if (!destroyed && !failed && engine) connectWires();
        });
    }
    function buildSocialStudio(T, canvas, lean) {
        const geometries = new Set();
        const materials = new Set();
        const textures = new Set();
        const scene = new T.Scene();
        let renderer;
        function keep(set, resource) {
            set.add(resource);
            return resource;
        }
        function geometry(value) {
            return keep(geometries, value);
        }
        function material(value) {
            return keep(materials, value);
        }
        function texture(value) {
            return keep(textures, value);
        }
        function dispose() {
            scene.traverse((object) => {
                if (object.isInstancedMesh) object.dispose();
            });
            for (const resources of [geometries, materials, textures]) {
                for (const resource of resources) resource.dispose();
                resources.clear();
            }
            scene.clear();
            if (renderer) renderer.dispose();
        }

        try {
            renderer = new T.WebGLRenderer({
                canvas,
                alpha: true,
                antialias: !lean,
                powerPreference: 'default',
            });
            renderer.setClearColor(0x000000, 0);
            renderer.outputColorSpace = T.SRGBColorSpace;
            renderer.toneMapping = T.ACESFilmicToneMapping;
            renderer.toneMappingExposure = 1.08;
            renderer.localClippingEnabled = true;
            let shaderFailed = false;
            renderer.debug.onShaderError = () => {
                shaderFailed = true;
            };
            const camera = new T.PerspectiveCamera(31, 1, 0.15, 65);
            const TAU = Math.PI * 2;
            const halfPi = Math.PI / 2;
            const step = (a, b, v) => T.MathUtils.smoothstep(v, a, b);
            const metal = (color, metalness, roughness) =>
                material(
                    new T.MeshStandardMaterial({ color, metalness, roughness }),
                );
            const unlit = (color) =>
                material(new T.MeshBasicMaterial({ color, toneMapped: false }));
            const chassis = metal(0x354443, 0.5, 0.35);
            const graphite = metal(0x202b2c, 0.38, 0.43);
            const rubber = metal(0x111a1b, 0.06, 0.77);
            const alloy = metal(0xa2b4b4, 0.54, 0.32);
            const ceramic = metal(0xd1dcda, 0.33, 0.28);
            const inset = metal(0x516463, 0.37, 0.42);
            const green = unlit(0x07d6a0);
            const dimGreen = unlit(0x24765e);
            const lamp = material(
                new T.MeshStandardMaterial({
                    color: 0x75eac7,
                    emissive: 0x07d6a0,
                    emissiveIntensity: 0.8,
                    roughness: 0.28,
                }),
            );

            scene.add(new T.HemisphereLight(0xf3fff9, 0x566963, 1.63));
            const key = new T.DirectionalLight(0xfff4df, 3.35);
            key.position.set(-3, 7, 5);
            const rim = new T.DirectionalLight(0xbadfe4, 2.35);
            rim.position.set(4, 4, -5);
            scene.add(key, rim);

            const cube = geometry(new T.BoxGeometry(1, 1, 1));
            const drum = geometry(
                new T.CylinderGeometry(1, 1, 1, lean ? 20 : 36),
            );
            const panels = new Map();
            // Millimeter-like bevels retain their proportions on long rails and short covers.
            function panel(w, h, d, radius) {
                const id = [w, h, d, radius].join('/');
                if (panels.has(id)) return panels.get(id);
                const bevel = Math.min(
                    radius * 0.42,
                    h * 0.23,
                    w * 0.12,
                    d * 0.12,
                );
                const x = w / 2 - bevel,
                    z = d / 2 - bevel;
                const r = Math.min(radius - bevel, x * 0.85, z * 0.85);
                const path = new T.Shape();
                path.moveTo(-x + r, -z);
                path.lineTo(x - r, -z);
                path.quadraticCurveTo(x, -z, x, -z + r);
                path.lineTo(x, z - r);
                path.quadraticCurveTo(x, z, x - r, z);
                path.lineTo(-x + r, z);
                path.quadraticCurveTo(-x, z, -x, z - r);
                path.lineTo(-x, -z + r);
                path.quadraticCurveTo(-x, -z, -x + r, -z);
                path.closePath();
                const g = geometry(
                    new T.ExtrudeGeometry(path, {
                        depth: h - 2 * bevel,
                        bevelEnabled: true,
                        bevelSize: bevel,
                        bevelThickness: bevel,
                        bevelSegments: lean ? 1 : 2,
                        curveSegments: 3,
                        steps: 1,
                    }),
                );
                g.rotateX(-halfPi).translate(0, -h / 2 + bevel, 0);
                panels.set(id, g);
                return g;
            }

            // Bake static machine parts by material. Detail adds triangles, not a draw call per bolt.
            const fixture = new T.Object3D();
            const normalMatrix = new T.Matrix3();
            const vertex = new T.Vector3(),
                normal = new T.Vector3();
            function part(
                batch,
                g,
                m,
                x,
                y,
                z,
                sx = 1,
                sy = 1,
                sz = 1,
                rx = 0,
                ry = 0,
                rz = 0,
            ) {
                let data = batch.get(m);
                if (!data) {
                    data = { positions: [], normals: [], uvs: [] };
                    batch.set(m, data);
                }
                fixture.position.set(x, y, z);
                fixture.rotation.set(rx, ry, rz);
                fixture.scale.set(sx, sy, sz);
                fixture.updateMatrix();
                normalMatrix.getNormalMatrix(fixture.matrix);
                const { position, normal: normals, uv } = g.attributes;
                const count = g.index ? g.index.count : position.count;
                for (let i = 0; i < count; i++) {
                    const j = g.index ? g.index.getX(i) : i;
                    vertex
                        .fromBufferAttribute(position, j)
                        .applyMatrix4(fixture.matrix);
                    normal
                        .fromBufferAttribute(normals, j)
                        .applyNormalMatrix(normalMatrix);
                    data.positions.push(vertex.x, vertex.y, vertex.z);
                    data.normals.push(normal.x, normal.y, normal.z);
                    data.uvs.push(uv.getX(j), uv.getY(j));
                }
            }
            function bake(batch, parent) {
                for (const [m, data] of batch) {
                    const g = geometry(new T.BufferGeometry());
                    g.setAttribute(
                        'position',
                        new T.Float32BufferAttribute(data.positions, 3),
                    );
                    g.setAttribute(
                        'normal',
                        new T.Float32BufferAttribute(data.normals, 3),
                    );
                    g.setAttribute(
                        'uv',
                        new T.Float32BufferAttribute(data.uvs, 2),
                    );
                    parent.add(new T.Mesh(g, m));
                }
                batch.clear();
            }
            const body = new Map();
            function block(m, x, y, z, w, h, d, bevel = 0) {
                if (bevel) part(body, panel(w, h, d, bevel), m, x, y, z);
                else part(body, cube, m, x, y, z, w, h, d);
            }
            function cylinder(m, x, y, z, r, h) {
                part(body, drum, m, x, y, z, r, h, r);
            }
            function inkMap(w, h, draw) {
                const paper = document.createElement('canvas');
                paper.width = w;
                paper.height = h;
                const ctx = paper.getContext('2d');
                if (!ctx) throw new Error('Canvas texture unavailable');
                draw(ctx, w, h);
                const map = texture(new T.CanvasTexture(paper));
                map.colorSpace = T.SRGBColorSpace;
                map.anisotropy = Math.min(
                    4,
                    renderer.capabilities.getMaxAnisotropy(),
                );
                return map;
            }

            const quad = geometry(new T.PlaneGeometry(1, 1));
            const sphere = geometry(
                new T.SphereGeometry(1, lean ? 12 : 20, lean ? 8 : 12),
            );
            const ring = geometry(
                new T.TorusGeometry(1, 0.019, 6, lean ? 40 : 72),
            );
            const faceCache = new Map();
            function face(w, h, depth, radius) {
                const id = [w, h, depth, radius].join('/');
                if (faceCache.has(id)) return faceCache.get(id);
                const r = radius,
                    x = w / 2,
                    y = h / 2;
                const shape = new T.Shape();
                shape.moveTo(-x + r, -y);
                shape.lineTo(x - r, -y);
                shape.quadraticCurveTo(x, -y, x, -y + r);
                shape.lineTo(x, y - r);
                shape.quadraticCurveTo(x, y, x - r, y);
                shape.lineTo(-x + r, y);
                shape.quadraticCurveTo(-x, y, -x, y - r);
                shape.lineTo(-x, -y + r);
                shape.quadraticCurveTo(-x, -y, -x + r, -y);
                const edge = Math.min(depth * 0.18, 0.016);
                const g = geometry(
                    new T.ExtrudeGeometry(shape, {
                        depth: depth - edge * 2,
                        bevelEnabled: true,
                        bevelSize: edge,
                        bevelThickness: edge,
                        bevelSegments: lean ? 1 : 2,
                        curveSegments: lean ? 5 : 9,
                    }),
                );
                g.translate(0, 0, -depth / 2 + edge);
                faceCache.set(id, g);
                return g;
            }
            function mesh(
                parent,
                g,
                m,
                x = 0,
                y = 0,
                z = 0,
                sx = 1,
                sy = 1,
                sz = 1,
                rx = 0,
                ry = 0,
                rz = 0,
            ) {
                const object = new T.Mesh(g, m);
                object.position.set(x, y, z);
                object.scale.set(sx, sy, sz);
                object.rotation.set(rx, ry, rz);
                parent.add(object);
                return object;
            }
            function surfaceText(
                label,
                width = 256,
                height = 80,
                color = '#c8ded4',
            ) {
                return inkMap(width, height, (ctx, w, h) => {
                    ctx.fillStyle = '#13201e';
                    ctx.fillRect(0, 0, w, h);
                    ctx.fillStyle = color;
                    ctx.font = '500 25px sans-serif';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(label, w / 2, h / 2);
                });
            }
            function decal(parent, map, x, y, z, w, h) {
                return mesh(
                    parent,
                    quad,
                    material(
                        new T.MeshBasicMaterial({ map, toneMapped: false }),
                    ),
                    x,
                    y,
                    z,
                    w,
                    h,
                );
            }
            const floorY = 0.44;
            const cutoff = new T.Plane(new T.Vector3(0, 1, 0), -floorY);
            const movingMaterial = (options) =>
                material(
                    new T.MeshStandardMaterial({
                        ...options,
                        clippingPlanes: [cutoff],
                    }),
                );
            const bottleGreen = movingMaterial({
                color: 0x386b5c,
                metalness: 0.27,
                roughness: 0.2,
            });
            const capSilver = movingMaterial({
                color: 0xa8bbb5,
                metalness: 0.72,
                roughness: 0.24,
            });
            const cream = movingMaterial({
                color: 0xe0e3d1,
                metalness: 0.03,
                roughness: 0.48,
            });
            const carton = movingMaterial({
                color: 0xa6a991,
                metalness: 0.02,
                roughness: 0.76,
            });
            const boxInner = movingMaterial({
                color: 0x48554a,
                metalness: 0.02,
                roughness: 0.8,
            });
            const strap = movingMaterial({
                color: 0x234f40,
                metalness: 0.1,
                roughness: 0.52,
            });

            // A one-time procedural reflection map adds soft studio highlights.
            const environmentMap = inkMap(512, 256, (ctx, w, h) => {
                ctx.fillStyle = '#23322e';
                ctx.fillRect(0, 0, w, h);
                const gradient = ctx.createLinearGradient(0, 0, 0, h);
                gradient.addColorStop(0, '#d2dbd2');
                gradient.addColorStop(0.4, '#38453e');
                gradient.addColorStop(1, '#0e1814');
                ctx.fillStyle = gradient;
                ctx.fillRect(0, 0, w, h);
                for (const x of [65, 290, 415]) {
                    const glow = ctx.createLinearGradient(x - 18, 0, x + 18, 0);
                    glow.addColorStop(0, '#6a7a70');
                    glow.addColorStop(0.5, '#ffffff');
                    glow.addColorStop(1, '#6a7a70');
                    ctx.fillStyle = glow;
                    ctx.fillRect(x - 18, 24, 36, 123);
                }
            });
            environmentMap.mapping = T.EquirectangularReflectionMapping;
            scene.environment = environmentMap;

            // Shallow stage, discovery platform and a narrow order-fulfillment lane.
            block(graphite, 0, 0.18, 0.1, 6.85, 0.42, 3.75, 0.24);
            block(chassis, 0, 0.405, 0.1, 6.72, 0.07, 3.62, 0.2);
            block(dimGreen, 0, 0.24, 1.974, 5.9, 0.025, 0.014);
            cylinder(graphite, -2.15, 0.52, 0.52, 0.78, 0.16);
            cylinder(alloy, -2.15, 0.615, 0.52, 0.72, 0.045);
            cylinder(rubber, -2.15, 0.65, 0.52, 0.65, 0.03);
            const researchRing = mesh(
                scene,
                ring,
                green,
                -2.15,
                0.66,
                0.52,
                0.68,
                0.68,
                0.68,
                halfPi,
            );
            researchRing.name = 'discovery-ring';
            const scanMaterial = material(
                new T.MeshBasicMaterial({
                    color: 0x07d6a0,
                    transparent: true,
                    opacity: 0.5,
                    depthWrite: false,
                }),
            );
            const scanner = mesh(
                scene,
                ring,
                scanMaterial,
                -2.15,
                1.4,
                0.52,
                0.35,
                0.35,
                0.35,
                halfPi,
            );
            scanner.name = 'product-scan';
            block(chassis, -2.15, 0.77, -0.45, 0.76, 0.38, 0.09, 0.05);
            decal(
                scene,
                surfaceText('DISCOVER'),
                -2.15,
                0.78,
                -0.395,
                0.64,
                0.19,
            );
            const researchBars = new T.InstancedMesh(cube, green, 5);
            researchBars.instanceMatrix.setUsage(T.DynamicDrawUsage);
            researchBars.frustumCulled = false;
            scene.add(researchBars);

            // Original vertical video layout, with a graphite frame and metal perimeter.
            const phone = new T.Group();
            phone.name = 'vertical-shopping-display';
            phone.position.set(-0.18, 2.73, -0.76);
            phone.rotation.y = -0.09;
            phone.rotation.x = -0.035;
            scene.add(phone);
            mesh(phone, face(2.28, 4.46, 0.23, 0.26), alloy);
            mesh(phone, face(2.2, 4.38, 0.18, 0.23), graphite, 0, 0, 0.057);
            mesh(phone, face(2.04, 4.16, 0.018, 0.19), rubber, 0, 0, 0.155);
            const screenMap = inkMap(384, 768, (ctx, w, h) => {
                const bg = ctx.createLinearGradient(0, 0, w, h);
                bg.addColorStop(0, '#0b1714');
                bg.addColorStop(0.55, '#2d5144');
                bg.addColorStop(1, '#081711');
                ctx.fillStyle = bg;
                ctx.fillRect(0, 0, w, h);
                ctx.strokeStyle = '#50705a';
                ctx.lineWidth = 1.2;
                for (let i = 0; i < 5; i++) {
                    ctx.beginPath();
                    ctx.ellipse(
                        200,
                        380,
                        90 + i * 33,
                        210 + i * 33,
                        -0.32,
                        0,
                        TAU,
                    );
                    ctx.stroke();
                }
                ctx.fillStyle = '#b4d3c3';
                ctx.font = '20px sans-serif';
                ctx.fillText('PRODUCT STORY', 27, 68);
                ctx.fillStyle = '#edf4e9';
                ctx.font = '500 51px sans-serif';
                ctx.fillText('FORM / 01', 25, 131);
                ctx.fillStyle = '#aac3b3';
                ctx.font = '19px sans-serif';
                ctx.fillText('Everyday essentials.', 27, 165);
                ctx.strokeStyle = '#b2d4bd';
                ctx.lineWidth = 2;
                ctx.beginPath();
                ctx.moveTo(333, 224);
                ctx.lineTo(351, 236);
                ctx.lineTo(333, 248);
                ctx.closePath();
                ctx.stroke();
                ctx.fillStyle = '#7b9c88';
                ctx.fillRect(27, 682, 330, 3);
                ctx.fillStyle = '#a7c8b6';
                ctx.font = '16px sans-serif';
                ctx.fillText('STUDIO PREVIEW', 27, 717);
            });
            const screenGeometry = geometry(new T.PlaneGeometry(1.96, 4.04));
            const screen = mesh(
                phone,
                screenGeometry,
                material(
                    new T.MeshBasicMaterial({
                        map: screenMap,
                        toneMapped: false,
                    }),
                ),
                0,
                0,
                0.17,
            );
            screen.name = 'video-preview';
            mesh(phone, face(0.55, 0.105, 0.018, 0.05), rubber, 0, 1.98, 0.184);
            mesh(phone, sphere, inset, 0.19, 1.98, 0.195, 0.025, 0.025, 0.012);
            mesh(phone, face(0.52, 0.027, 0.009, 0.012), alloy, 0, -1.99, 0.19);
            mesh(
                phone,
                face(0.032, 0.48, 0.09, 0.012),
                alloy,
                -1.153,
                0.74,
                -0.01,
            );
            mesh(
                phone,
                face(0.032, 0.28, 0.09, 0.012),
                alloy,
                1.153,
                0.42,
                -0.01,
            );
            const contentProgress = mesh(
                phone,
                cube,
                green,
                -0.845,
                -1.57,
                0.19,
                0.02,
                0.014,
                0.01,
            );
            contentProgress.name = 'content-readiness';
            const contentScan = mesh(
                phone,
                quad,
                material(
                    new T.MeshBasicMaterial({
                        color: 0x07d6a0,
                        transparent: true,
                        opacity: 0.2,
                        depthWrite: false,
                    }),
                ),
                0,
                0.5,
                0.195,
                1.89,
                0.014,
            );
            contentScan.name = 'content-scan';

            // The listing tag is a physical panel that slides forward from the display.
            const tag = new T.Group();
            tag.name = 'shoppable-product-tag';
            phone.add(tag);
            mesh(tag, face(1.75, 0.48, 0.035, 0.07), ceramic);
            const tagMap = inkMap(420, 100, (ctx, w, h) => {
                ctx.fillStyle = '#dae3d5';
                ctx.fillRect(0, 0, w, h);
                ctx.strokeStyle = '#254e3f';
                ctx.lineWidth = 3;
                ctx.strokeRect(16, 34, 32, 36);
                ctx.beginPath();
                ctx.arc(32, 34, 9, Math.PI, TAU);
                ctx.stroke();
                ctx.fillStyle = '#244335';
                ctx.font = '600 25px sans-serif';
                ctx.fillText('FORM / 01', 68, 41);
                ctx.font = '19px sans-serif';
                ctx.fillText('30 mL serum', 68, 72);
                ctx.textAlign = 'right';
                ctx.font = '600 28px sans-serif';
                ctx.fillText('$28', w - 19, 58);
            });
            decal(tag, tagMap, 0, 0, 0.024, 1.65, 0.395);
            const tap = mesh(
                phone,
                ring,
                green,
                0.63,
                -1.29,
                0.47,
                0.12,
                0.12,
                0.12,
            );
            tap.name = 'product-tag-selection';

            // An editorial light stand supports the short-form content studio.
            cylinder(chassis, -1.61, 0.55, -0.87, 0.31, 0.16);
            cylinder(alloy, -1.61, 1.69, -0.87, 0.028, 2.18);
            const lightRig = new T.Group();
            lightRig.position.set(-1.61, 2.77, -0.87);
            lightRig.rotation.y = 0.2;
            scene.add(lightRig);
            mesh(lightRig, face(0.45, 0.66, 0.1, 0.06), graphite);
            mesh(lightRig, face(0.38, 0.56, 0.012, 0.04), lamp, 0, 0, 0.058);

            // Three generic campaign profiles, connected to the product assignment slot.
            const creator = new T.Group();
            creator.name = 'creator-campaign';
            creator.position.set(2.05, 2.51, -0.85);
            creator.rotation.y = -0.22;
            scene.add(creator);
            mesh(creator, face(1.54, 1.19, 0.1, 0.1), chassis);
            mesh(creator, face(1.43, 1.08, 0.015, 0.08), graphite, 0, 0, 0.06);
            const creatorMap = inkMap(420, 280, (ctx, w, h) => {
                ctx.fillStyle = '#14221d';
                ctx.fillRect(0, 0, w, h);
                ctx.fillStyle = '#b8d0c1';
                ctx.font = '24px sans-serif';
                ctx.fillText('CREATOR CAMPAIGN', 23, 40);
                for (let i = 0; i < 3; i++) {
                    const x = 80 + i * 130;
                    ctx.fillStyle = ['#5c8875', '#759787', '#48715d'][i];
                    ctx.beginPath();
                    ctx.arc(x, 120, 42, 0, TAU);
                    ctx.fill();
                    ctx.fillStyle = '#b7cbb9';
                    ctx.beginPath();
                    ctx.arc(x, 112, 11, 0, TAU);
                    ctx.fill();
                    ctx.beginPath();
                    ctx.ellipse(x, 137, 20, 15, 0, Math.PI, TAU);
                    ctx.fill();
                }
                ctx.fillStyle = '#8eb8a1';
                ctx.font = '20px sans-serif';
                ctx.fillText('PRODUCT MATCH', 23, 222);
            });
            decal(creator, creatorMap, 0, 0, 0.073, 1.32, 0.88);
            const creatorLights = [];
            for (let i = 0; i < 3; i++) {
                const light = mesh(
                    creator,
                    sphere,
                    green,
                    -0.42 + i * 0.42,
                    -0.37,
                    0.1,
                    0.035,
                    0.035,
                    0.018,
                );
                creatorLights.push(light);
            }
            const matchToken = mesh(
                scene,
                face(0.24, 0.31, 0.035, 0.025),
                ceramic,
                0.95,
                2.05,
                -0.3,
            );
            matchToken.name = 'campaign-product-assignment';

            // Compact stock and order station remains secondary to the phone.
            block(graphite, 2.38, 0.6, -0.91, 1.25, 0.25, 0.7, 0.08);
            const stockMaterial = material(
                new T.MeshStandardMaterial({
                    color: 0x6b9d85,
                    emissive: 0x07d6a0,
                    emissiveIntensity: 0.1,
                    metalness: 0.15,
                    roughness: 0.45,
                }),
            );
            for (let i = 0; i < 3; i++) {
                block(
                    inset,
                    1.98 + i * 0.4,
                    0.94,
                    -0.91,
                    0.29,
                    0.45,
                    0.43,
                    0.025,
                );
                block(ceramic, 1.98 + i * 0.4, 0.96, -0.69, 0.17, 0.07, 0.009);
                block(
                    stockMaterial,
                    1.98 + i * 0.4,
                    0.68,
                    -0.54,
                    0.14,
                    0.025,
                    0.015,
                );
            }
            const order = new T.Group();
            order.name = 'order-confirmation';
            order.position.set(2.1, 1.56, -0.37);
            scene.add(order);
            mesh(order, face(1.09, 0.42, 0.035, 0.06), chassis);
            decal(
                order,
                surfaceText('ORDER RECEIVED', 384, 110, '#a2e1c1'),
                0,
                0,
                0.025,
                0.98,
                0.28,
            );

            // Packing lane with shared cylinders, a scanner gate and a covered dispatch dock.
            const laneX = 2.12;
            block(graphite, laneX, 0.55, 0.87, 1.24, 0.2, 1.99, 0.1);
            block(rubber, laneX, 0.668, 0.87, 1.05, 0.036, 1.93, 0.05);
            for (const side of [-1, 1])
                block(
                    alloy,
                    laneX + side * 0.59,
                    0.65,
                    0.87,
                    0.045,
                    0.15,
                    1.96,
                    0.02,
                );
            for (let i = 0; i < 10; i++) {
                part(
                    body,
                    drum,
                    inset,
                    laneX,
                    0.685,
                    0.02 + i * 0.188,
                    0.045,
                    1.04,
                    0.045,
                    0,
                    0,
                    halfPi,
                );
            }
            for (const x of [1.5, 2.74])
                block(chassis, x, 1.52, 1.3, 0.08, 1.7, 0.09, 0.025);
            block(chassis, laneX, 2.42, 1.3, 1.35, 0.12, 0.16, 0.03);
            block(green, laneX, 2.35, 1.3, 1.16, 0.02, 0.05);
            block(graphite, laneX, 0.48, 1.72, 1.36, 0.2, 0.48, 0.06);
            decal(
                scene,
                surfaceText('DISPATCH', 256, 80),
                laneX,
                0.39,
                1.969,
                0.65,
                0.17,
            );
            bake(body, scene);

            // One carefully modeled pump bottle, with a lathed shoulder and printed sleeve.
            const bottle = new T.Group();
            bottle.name = 'serum-product';
            scene.add(bottle);
            const silhouette = [
                [0, 0.015],
                [0.2, 0.015],
                [0.255, 0.035],
                [0.275, 0.09],
                [0.275, 0.86],
                [0.27, 0.94],
                [0.245, 1.0],
                [0.16, 1.075],
                [0.13, 1.095],
                [0.13, 1.16],
                [0, 1.16],
            ].map(([r, y]) => new T.Vector2(r, y));
            const vessel = geometry(
                new T.LatheGeometry(silhouette, lean ? 28 : 48),
            );
            mesh(bottle, vessel, bottleGreen);
            mesh(bottle, drum, capSilver, 0, 1.15, 0, 0.15, 0.12, 0.15);
            mesh(bottle, drum, cream, 0, 1.265, 0, 0.125, 0.12, 0.125);
            mesh(
                bottle,
                panel(0.3, 0.08, 0.135, 0.035),
                capSilver,
                0.045,
                1.34,
                0,
            );
            mesh(bottle, cube, rubber, 0.196, 1.328, 0, 0.014, 0.035, 0.08);
            const labelMap = inkMap(384, 256, (ctx, w, h) => {
                ctx.fillStyle = '#d6ddc7';
                ctx.fillRect(0, 0, w, h);
                ctx.textAlign = 'center';
                ctx.fillStyle = '#234a3a';
                ctx.font = '500 55px sans-serif';
                ctx.fillText('FORM', w / 2, 88);
                ctx.font = '30px sans-serif';
                ctx.fillText('/ 01', w / 2, 131);
                ctx.fillRect(112, 157, 160, 2);
                ctx.font = '23px sans-serif';
                ctx.fillText('SERUM', w / 2, 195);
                ctx.font = '17px sans-serif';
                ctx.fillText('30 mL', w / 2, 227);
            });
            const sleeve = geometry(
                new T.CylinderGeometry(
                    0.279,
                    0.279,
                    0.6,
                    lean ? 20 : 36,
                    1,
                    true,
                    -0.97,
                    1.94,
                ),
            );
            mesh(
                bottle,
                sleeve,
                material(
                    new T.MeshStandardMaterial({
                        map: labelMap,
                        roughness: 0.52,
                        clippingPlanes: [cutoff],
                    }),
                ),
                0,
                0.52,
                0,
            );
            const baseBand = mesh(
                bottle,
                drum,
                capSilver,
                0,
                0.07,
                0,
                0.276,
                0.033,
                0.276,
            );
            baseBand.name = 'bottle-base-band';

            // A product-size carton rises around the bottle. Hinged flaps close before shipping.
            const parcel = new T.Group();
            parcel.name = 'fulfillment-parcel';
            scene.add(parcel);
            const parcelParts = new Map();
            part(parcelParts, cube, carton, -0.36, 0.76, 0, 0.04, 1.5, 0.76);
            part(parcelParts, cube, carton, 0.36, 0.76, 0, 0.04, 1.5, 0.76);
            part(parcelParts, cube, carton, 0, 0.76, -0.36, 0.68, 1.5, 0.04);
            part(parcelParts, cube, carton, 0, 0.76, 0.36, 0.68, 1.5, 0.04);
            part(parcelParts, cube, boxInner, 0, 0.025, 0, 0.76, 0.05, 0.76);
            part(parcelParts, cube, strap, 0, 0.76, 0.382, 0.14, 1.5, 0.009);
            bake(parcelParts, parcel);
            const lids = [];
            for (const side of [-1, 1]) {
                const hinge = new T.Group();
                hinge.name = 'carton-flap-' + side;
                hinge.position.set(side * 0.36, 1.51, 0);
                parcel.add(hinge);
                mesh(hinge, cube, carton, -side * 0.18, 0, 0, 0.36, 0.03, 0.76);
                lids.push(hinge);
            }
            const shippingInk = inkMap(256, 192, (ctx, w, h) => {
                ctx.fillStyle = '#e7eddf';
                ctx.fillRect(0, 0, w, h);
                ctx.fillStyle = '#223b2e';
                ctx.font = '500 25px sans-serif';
                ctx.fillText('ORDER', 15, 36);
                ctx.fillStyle = '#647969';
                ctx.font = '19px sans-serif';
                ctx.fillText('FULFILLMENT', 15, 65);
                for (let i = 0; i < 26; i++)
                    ctx.fillRect(15 + i * 8, 90, 2 + (i % 3), 61);
            });
            const shippingLabel = mesh(
                parcel,
                quad,
                material(
                    new T.MeshBasicMaterial({
                        map: shippingInk,
                        clippingPlanes: [cutoff],
                        toneMapped: false,
                    }),
                ),
                0.14,
                0.89,
                0.386,
                0.31,
                0.38,
            );
            shippingLabel.name = 'shipping-label';

            // Contact shadows use small shared procedural textures.
            const shadowMap = inkMap(96, 96, (ctx, w, h) => {
                const grad = ctx.createRadialGradient(
                    w / 2,
                    h / 2,
                    1,
                    w / 2,
                    h / 2,
                    w * 0.48,
                );
                grad.addColorStop(0, 'rgba(0,0,0,.52)');
                grad.addColorStop(0.46, 'rgba(0,0,0,.30)');
                grad.addColorStop(1, 'rgba(0,0,0,0)');
                ctx.fillStyle = grad;
                ctx.fillRect(0, 0, w, h);
            });
            const shadowMat = material(
                new T.MeshBasicMaterial({
                    map: shadowMap,
                    transparent: true,
                    depthWrite: false,
                }),
            );
            const shadow = mesh(
                scene,
                quad,
                shadowMat,
                -2.15,
                0.67,
                0.52,
                1.3,
                1.3,
                1,
                -halfPi,
            );
            mesh(
                scene,
                quad,
                shadowMat,
                -0.18,
                0.448,
                -0.55,
                3.25,
                2.15,
                1,
                -halfPi,
            );

            // Embedded data traces have moving 3D pulses and link each physical station.
            const routes = [
                new T.CatmullRomCurve3([
                    new T.Vector3(-2.15, 0.47, 0.52),
                    new T.Vector3(-1.6, 0.47, 1.35),
                    new T.Vector3(-0.18, 0.47, 1.35),
                    new T.Vector3(-0.18, 0.47, -0.5),
                ]),
                new T.CatmullRomCurve3([
                    new T.Vector3(-0.18, 0.47, -0.6),
                    new T.Vector3(0.8, 0.47, -1.38),
                    new T.Vector3(2.15, 0.47, -1.38),
                    new T.Vector3(2.15, 0.47, -0.9),
                ]),
                new T.CatmullRomCurve3([
                    new T.Vector3(2.15, 0.47, -0.9),
                    new T.Vector3(2.96, 0.47, -0.8),
                    new T.Vector3(2.96, 0.47, 0.6),
                    new T.Vector3(2.12, 0.47, 0.6),
                ]),
            ];
            for (const route of routes)
                mesh(
                    scene,
                    geometry(
                        new T.TubeGeometry(
                            route,
                            lean ? 20 : 36,
                            0.009,
                            4,
                            false,
                        ),
                    ),
                    dimGreen,
                );
            const pulses = new T.InstancedMesh(sphere, green, 6);
            pulses.instanceMatrix.setUsage(T.DynamicDrawUsage);
            pulses.frustumCulled = false;
            scene.add(pulses);
            const position = new T.Vector3();

            const signals = {
                discovery: 0,
                content: 0,
                campaign: 0,
                fulfillment: 0,
            };
            const workflow = {
                discovery: { progress: 0, message: '' },
                content: { progress: 0, message: '' },
                campaign: { progress: 0, message: '' },
                fulfillment: { progress: 0, message: '' },
                stage: '',
                completed: 0,
            };
            const analytics = new Float32Array(16);
            const milestones = [
                [0.14, 'Product analyzed'],
                [0.31, 'Content optimized'],
                [0.43, 'Product tagged'],
                [0.55, 'Campaign ready'],
                [0.66, 'New order'],
                [0.73, 'Stock synced'],
                [0.94, 'Processing fulfillment'],
                [1, 'Order processed'],
            ];
            const progress = (phase, start, end) =>
                Math.max(0, Math.min(1, (phase - start) / (end - start)));
            const gate = (p, a, b) =>
                step(a, a + 0.025, p) * (1 - step(b - 0.025, b, p));
            function animate(time) {
                const cycle = time / 24;
                const p = cycle % 1;
                const rise = step(0, 0.085, p),
                    toScreen = step(0.12, 0.235, p);
                const toPacking = step(0.665, 0.755, p),
                    leave = step(0.855, 0.94, p);
                const lower = step(0.955, 1, p);
                const x =
                    T.MathUtils.lerp(-2.15, -0.18, toScreen) + 2.3 * toPacking;
                const y =
                    0.68 -
                    2.6 * (1 - rise) +
                    1.03 * toScreen -
                    1.015 * toPacking -
                    2.6 * lower;
                const z =
                    T.MathUtils.lerp(0.52, -0.15, toScreen) +
                    0.66 * toPacking +
                    1.22 * leave;
                bottle.position.set(x, y, z);
                bottle.rotation.y =
                    0.2 + 0.3 * Math.sin(time * 0.62) * gate(p, 0.16, 0.665);
                // The two ends of the loop meet underneath the closed stage.
                parcel.position.set(
                    2.12,
                    0.695 - 2.65 * (1 - step(0.755, 0.805, p)) - 2.6 * lower,
                    0.51 + 1.22 * leave,
                );
                const closing = step(0.81, 0.85, p);
                lids[0].rotation.z = 1.95 * (1 - closing);
                lids[1].rotation.z = -1.95 * (1 - closing);
                shippingLabel.visible = p > 0.845;
                shippingLabel.scale.x = 0.31 * step(0.845, 0.868, p);
                shadow.position.set(x, p < 0.665 ? 0.67 : 0.701, z);
                shadow.scale.set(1.3, 1.3, 1);
                shadow.visible = p < 0.18 || p > 0.72;

                const discovery = gate(p, 0, 0.16),
                    content = gate(p, 0.14, 0.43);
                const campaign = gate(p, 0.43, 0.57),
                    commerce = gate(p, 0.55, 0.96);
                signals.discovery = discovery;
                signals.content = content;
                signals.campaign = campaign;
                signals.fulfillment = commerce;
                scanner.position.y =
                    0.86 + 0.98 * (0.5 + 0.5 * Math.sin(time * 3));
                scanner.visible = discovery > 0.04;
                scanMaterial.opacity = discovery * 0.56;
                researchRing.scale.setScalar(
                    0.68 + Math.sin(time * 2.8) * 0.012 * discovery,
                );
                lamp.emissiveIntensity = 0.35 + content * 0.75;
                contentScan.position.y = 1.25 - progress(p, 0.14, 0.31) * 2.62;
                contentScan.visible = p >= 0.14 && p < 0.31;
                const ready = progress(p, 0.14, 0.31);
                contentProgress.scale.x = 0.025 + 1.65 * ready;
                contentProgress.position.x =
                    -0.845 + contentProgress.scale.x / 2;
                const tagIn = step(0.315, 0.36, p),
                    tagOut = step(0.94, 1, p);
                tag.position.set(
                    0.1 * (1 - tagIn),
                    -1.28 - 0.18 * (1 - tagIn),
                    0.185 + 0.18 * tagIn,
                );
                tag.scale.setScalar(Math.max(0.001, tagIn * (1 - tagOut)));
                tap.visible = p > 0.555 && p < 0.605;
                tap.scale.setScalar(0.1 + 0.15 * progress(p, 0.555, 0.605));
                for (let i = 0; i < 3; i++)
                    creatorLights[i].scale.setScalar(
                        0.022 +
                            0.025 * step(0.43 + i * 0.025, 0.49 + i * 0.025, p),
                    );
                const matched = step(0.435, 0.515, p);
                matchToken.position.set(
                    0.95 + matched * 1.07,
                    2.03 + matched * 0.08,
                    -0.25 - matched * 0.47,
                );
                matchToken.scale.setScalar(
                    Math.max(0.001, gate(p, 0.43, 0.55)),
                );
                order.scale.setScalar(
                    Math.max(
                        0.001,
                        step(0.55, 0.575, p) * (1 - step(0.94, 1, p)),
                    ),
                );
                stockMaterial.emissiveIntensity =
                    0.12 + 1.15 * gate(p, 0.66, 0.74);

                fixture.rotation.set(0, 0, 0);
                for (let i = 0; i < 5; i++) {
                    const h =
                        0.05 +
                        (0.15 + i * 0.035) *
                            step(i * 0.015, 0.1 + i * 0.015, p);
                    fixture.position.set(-2.43 + i * 0.14, 0.97 + h / 2, -0.39);
                    fixture.scale.set(0.065, h, 0.024);
                    fixture.updateMatrix();
                    researchBars.setMatrixAt(i, fixture.matrix);
                }
                researchBars.instanceMatrix.needsUpdate = true;
                for (let i = 0; i < 6; i++) {
                    const route = routes[Math.floor(i / 2)],
                        t = (time * 0.15 + (i % 2) * 0.5) % 1;
                    route.getPointAt(t, position);
                    fixture.position.copy(position);
                    fixture.scale.setScalar(
                        0.028 * step(0, 0.05, t) * (1 - step(0.95, 1, t)),
                    );
                    fixture.updateMatrix();
                    pulses.setMatrixAt(i, fixture.matrix);
                }
                pulses.instanceMatrix.needsUpdate = true;
                workflow.discovery.progress = progress(p, 0, 0.14);
                workflow.discovery.message =
                    p < 0.11 ? 'Analyzing product' : 'Product selected';
                workflow.content.progress = ready;
                workflow.content.message =
                    p < 0.14
                        ? 'Preparing content'
                        : p < 0.31
                          ? 'Optimizing video'
                          : p < 0.36
                            ? 'Adding shop tag'
                            : 'Video shoppable';
                workflow.campaign.progress = progress(p, 0.43, 0.55);
                workflow.campaign.message =
                    p < 0.43
                        ? 'Matching product'
                        : p < 0.51
                          ? 'Assigning product'
                          : 'Campaign ready';
                workflow.fulfillment.progress = progress(p, 0.55, 0.96);
                workflow.fulfillment.message =
                    p < 0.55
                        ? 'Awaiting order'
                        : p < 0.66
                          ? 'Order received'
                          : p < 0.73
                            ? 'Stock synced'
                            : p < 0.85
                              ? 'Packing order'
                              : p < 0.94
                                ? 'Shipping order'
                                : 'Fulfillment updated';
                workflow.completed = Math.floor(cycle) + (p >= 0.94 ? 1 : 0);
                for (const [end, title] of milestones) {
                    if (p < end) {
                        workflow.stage = title;
                        break;
                    }
                }
                for (let i = 0; i < analytics.length; i++) {
                    const previousTime = Math.max(
                        0,
                        time - (analytics.length - 1 - i) * 4,
                    );
                    const c = previousTime / 24;
                    // Each completed simulated order contributes one smooth step to the chart.
                    const completions = Math.floor(c) + step(0.9, 0.96, c % 1);
                    const oldest = Math.max(0, (time - 60) / 24);
                    analytics[i] =
                        18 - Math.max(0, completions - Math.floor(oldest)) * 4;
                }
            }

            const target = new T.Vector3(0, 2.3, 0.05);
            const bounds = [];
            function corners(x0, x1, y0, y1, z0, z1) {
                for (const x of [x0, x1])
                    for (const y of [y0, y1])
                        for (const z of [z0, z1]) {
                            bounds.push(new T.Vector3(x, y, z).sub(target));
                        }
            }
            corners(-3.44, 3.44, -0.07, 0.45, -1.8, 2.0);
            corners(-1.47, 1.03, 0.47, 5.03, -1.0, -0.37);
            corners(-2.95, -1.4, 0.44, 2.22, -0.55, 1.29);
            corners(-1.92, -1.3, 0.45, 3.16, -1.1, -0.51);
            corners(1.13, 2.98, 0.44, 3.2, -1.05, 1.95);
            corners(-0.55, 0.25, 1.7, 3.1, -0.45, 0.22);
            const axis = new T.Vector3(),
                right = new T.Vector3(),
                up = new T.Vector3(),
                worldUp = new T.Vector3(0, 1, 0);
            let distance = 15;
            function pose(px, py) {
                const a = 0.24 + px * 0.04,
                    e = 0.25 + py * 0.022;
                axis.set(
                    Math.sin(a) * Math.cos(e),
                    Math.sin(e),
                    Math.cos(a) * Math.cos(e),
                );
                camera.position.copy(target).addScaledVector(axis, distance);
                camera.lookAt(target);
                camera.updateMatrixWorld();
            }
            function fit(w, h, dpr) {
                renderer.setPixelRatio(dpr);
                renderer.setSize(w, h, false);
                camera.aspect = w / h;
                camera.updateProjectionMatrix();
                const vf = Math.tan(T.MathUtils.degToRad(camera.fov) / 2),
                    hf = vf * camera.aspect;
                let required = 0;
                for (const dx of [-1, 1])
                    for (const dy of [-1, 1]) {
                        pose(dx, dy);
                        right.crossVectors(worldUp, axis).normalize();
                        up.crossVectors(axis, right);
                        for (const point of bounds) {
                            const depth = point.dot(axis);
                            required = Math.max(
                                required,
                                depth + Math.abs(point.dot(right)) / hf,
                                depth + Math.abs(point.dot(up)) / vf,
                            );
                        }
                    }
                distance = required * 1.035;
                pose(0, 0);
            }
            const anchors = {
                discovery: new T.Vector3(-2.15, 1.1, -0.4),
                content: new T.Vector3(0.7, 4.95, -0.76),
                campaign: new T.Vector3(2.12, 1.91, -0.7),
                fulfillment: new T.Vector3(2.12, 0.44, 1.84),
            };
            return {
                fit,
                dispose,
                signals,
                workflow,
                analytics,
                anchors,
                camera,
                draw(time, px, py) {
                    animate(time);
                    pose(px, py);
                    renderer.render(scene, camera);
                    if (shaderFailed)
                        throw new Error(
                            'Social studio shader compilation failed',
                        );
                },
                lost() {
                    return renderer.getContext().isContextLost();
                },
            };
        } catch (error) {
            dispose();
            throw error;
        }
    }
})();
</script>

<!-- =====================================================================
     SECTION 2: WHAT IS TIKTOK SHOP AUTOMATION
====================================================================== -->
<section class="tt-what-section section-padding" id="process">
    <div class="tt-what-section__bg"></div>
    <div class="container-custom tt-what-section__inner">
        <div class="tt-what-content">
            <span class="tt-what-content__eyebrow">The System</span>
            <h2 class="tt-what-content__title">What is <span>TikTok Shop Automation</span>?</h2>
            <p class="tt-what-content__desc">
                TikTok Shop Automation uses advanced AI and proprietary software to manage every aspect of your TikTok Shop—from
                product discovery and video marketing to inventory management, order fulfillment, and influencer collaboration.
            </p>
            <p class="tt-what-content__desc">
                We replace manual, error-prone tasks with a 24/7 autonomous engine that works tirelessly to grow your sales
                while you focus on creating engaging content.
            </p>
        </div>
        <div class="tt-what-visual">
            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=1000" alt="TikTok Shop Automation Dashboard">
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 3: WHY CHOOSE US (Font Awesome Icons Replaced)
====================================================================== -->
<section class="tt-why-section section-padding" id="why">
    <div class="tt-why-section__bg"></div>
    <div class="container-custom">
        <div class="tt-why-header">
            <span class="tt-why-header__eyebrow">The Wolf Advantage</span>
            <h2 class="tt-why-header__title">Why Choose <span>Our Automation</span></h2>
        </div>
        <div class="tt-why-grid">
            <div class="tt-why-card">
                <span class="tt-why-card__icon"><i class="fa-brands fa-tiktok"></i></span>
                <h3 class="tt-why-card__title">AI-Powered Intelligence</h3>
                <p class="tt-why-card__desc">Our algorithms analyze market data in real-time to adjust pricing, optimize PPC, and improve listing rankings.</p>
            </div>
            <div class="tt-why-card">
                <span class="tt-why-card__icon"><i class="fa-solid fa-shield-halved"></i></span>
                <h3 class="tt-why-card__title">Hands-Off Management</h3>
                <p class="tt-why-card__desc">We handle the daily operations—order processing, inventory alerts, customer support—so you can focus on growth.</p>
            </div>
            <div class="tt-why-card">
                <span class="tt-why-card__icon"><i class="fa-solid fa-chart-line"></i></span>
                <h3 class="tt-why-card__title">Proven Scalable Results</h3>
                <p class="tt-why-card__desc">From $0 to 6-figure months, our system is built to scale alongside your business, no matter how big you get.</p>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 4: TIKTOK SHOP GROWTH PROCESS (Redesigned Zig-Zag Layout)
====================================================================== -->
<section class="tt-process-section section-padding" id="process-flow">
    <div class="tt-process-section__bg"></div>
    <div class="container-custom">
        <div class="tt-process-header">
            <span class="tt-process-header__eyebrow">The Blueprint</span>
            <h2 class="tt-process-header__title">Your <span>Growth Process</span></h2>
        </div>
        
        <div class="tt-process-timeline">
            <!-- Step 1 -->
            <div class="tt-process-step">
                <div class="tt-process-step__card">
                    <span class="tt-process-step__badge">01</span>
                    <div class="tt-process-step__text-wrapper">
                        <h3 class="tt-process-step__title">Strategy & Product Research</h3>
                        <p class="tt-process-step__desc">We analyze your current catalog and use AI to identify high-margin opportunities and untapped niches.</p>
                    </div>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="tt-process-step">
                <div class="tt-process-step__card">
                    <span class="tt-process-step__badge">02</span>
                    <div class="tt-process-step__text-wrapper">
                        <h3 class="tt-process-step__title">Store & Listing Optimization</h3>
                        <p class="tt-process-step__desc">We optimize your product listings with premium imagery, SEO-rich keywords, and persuasive copywriting.</p>
                    </div>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="tt-process-step">
                <div class="tt-process-step__card">
                    <span class="tt-process-step__badge">03</span>
                    <div class="tt-process-step__text-wrapper">
                        <h3 class="tt-process-step__title">Automation Engine Deployment</h3>
                        <p class="tt-process-step__desc">Our core automation system is integrated, handling your pricing, advertising, inventory, and order fulfillment.</p>
                    </div>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="tt-process-step">
                <div class="tt-process-step__card">
                    <span class="tt-process-step__badge">04</span>
                    <div class="tt-process-step__text-wrapper">
                        <h3 class="tt-process-step__title">Ongoing Optimization & Scaling</h3>
                        <p class="tt-process-step__desc">We continuously A/B test, adjust PPC campaigns, and refine strategies to ensure maximum ROI and market share.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 5: WHAT WE AUTOMATE (Font Awesome Icons Replaced)
====================================================================== -->
<section class="tt-features-section section-padding" id="features">
    <div class="tt-features-section__bg"></div>
    <div class="container-custom">
        <div class="tt-features-header">
            <span class="tt-features-header__eyebrow">The Stack</span>
            <h2 class="tt-features-header__title">What We <span>Automate</span></h2>
        </div>
        <div class="tt-features-grid">
            <div class="tt-feature-card">
                <span class="tt-feature-card__icon"><i class="fa-solid fa-box-open"></i></span>
                <h3 class="tt-feature-card__title">Product Research</h3>
                <p class="tt-feature-card__desc">AI-driven analysis to uncover winning products with high demand and low competition.</p>
            </div>
            <div class="tt-feature-card">
                <span class="tt-feature-card__icon"><i class="fa-solid fa-pen-to-square"></i></span>
                <h3 class="tt-feature-card__title">Listing Optimization</h3>
                <p class="tt-feature-card__desc">Automatic keyword integration, high-conversion copy, and image optimization for top rankings.</p>
            </div>
            <div class="tt-feature-card">
                <span class="tt-feature-card__icon"><i class="fa-solid fa-warehouse"></i></span>
                <h3 class="tt-feature-card__title">Inventory Management</h3>
                <p class="tt-feature-card__desc">Real-time stock tracking, automated reorder alerts, and supply chain synchronization.</p>
            </div>
            <div class="tt-feature-card">
                <span class="tt-feature-card__icon"><i class="fa-solid fa-video"></i></span>
                <h3 class="tt-feature-card__title">Content & Video Marketing</h3>
                <p class="tt-feature-card__desc">Automated video scheduling, trend analysis, and content optimization for maximum engagement.</p>
            </div>
            <div class="tt-feature-card">
                <span class="tt-feature-card__icon"><i class="fa-solid fa-truck-fast"></i></span>
                <h3 class="tt-feature-card__title">Order Fulfillment</h3>
                <p class="tt-feature-card__desc">Seamless integration with fulfillment systems to automate shipping and tracking updates.</p>
            </div>
            <div class="tt-feature-card">
                <span class="tt-feature-card__icon"><i class="fa-regular fa-comments"></i></span>
                <h3 class="tt-feature-card__title">Customer Support</h3>
                <p class="tt-feature-card__desc">Automated response systems for common inquiries, ensuring 24/7 buyer satisfaction.</p>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 6: AI DASHBOARD
====================================================================== -->
<section class="tt-dashboard-section" id="dashboard">
    <div class="tt-dashboard-section__bg"></div>
    <div class="container-custom">
        <div class="tt-dashboard-header">
            <span class="tt-dashboard-header__eyebrow">Live Intelligence</span>
            <h2 class="tt-dashboard-header__title">The <span>AI Command Center</span></h2>
        </div>

        <div class="tt-dashboard-mockup">
            <div class="tt-dashboard-mockup__header">
                <div class="tt-dashboard-mockup__title">TikTok Shop Automation Hub</div>
                <div class="tt-dashboard-mockup__status">System Active</div>
            </div>
            <div class="tt-dashboard-grid">
                <div class="tt-dash-widget">
                    <span class="tt-dash-widget__label">Revenue</span>
                    <span class="tt-dash-widget__value">$42,580</span>
                    <span class="tt-dash-widget__change">+12.5% vs last month</span>
                    <div class="tt-dash-widget__graph">
                        <span style="height: 15px;"></span><span style="height: 22px;"></span><span style="height: 18px;"></span><span style="height: 30px;"></span><span style="height: 25px;"></span>
                    </div>
                </div>
                <div class="tt-dash-widget">
                    <span class="tt-dash-widget__label">Orders</span>
                    <span class="tt-dash-widget__value">1,284</span>
                    <span class="tt-dash-widget__change">+8.2% vs last month</span>
                    <div class="tt-dash-widget__graph">
                        <span style="height: 12px;"></span><span style="height: 18px;"></span><span style="height: 24px;"></span><span style="height: 15px;"></span><span style="height: 28px;"></span>
                    </div>
                </div>
                <div class="tt-dash-widget">
                    <span class="tt-dash-widget__label">Conversion Rate</span>
                    <span class="tt-dash-widget__value">9.8%</span>
                    <span class="tt-dash-widget__change">+1.4% vs last month</span>
                    <div class="tt-dash-widget__graph">
                        <span style="height: 10px;"></span><span style="height: 14px;"></span><span style="height: 20px;"></span><span style="height: 16px;"></span><span style="height: 22px;"></span>
                    </div>
                </div>
                <div class="tt-dash-widget">
                    <span class="tt-dash-widget__label">Inventory Health</span>
                    <span class="tt-dash-widget__value">92%</span>
                    <span class="tt-dash-widget__change">Optimal</span>
                    <div class="tt-dash-widget__graph">
                        <span style="height: 18px;"></span><span style="height: 24px;"></span><span style="height: 20px;"></span><span style="height: 28px;"></span><span style="height: 22px;"></span>
                    </div>
                </div>
                <div class="tt-dash-widget">
                    <span class="tt-dash-widget__label">ACOS (PPC)</span>
                    <span class="tt-dash-widget__value">14.2%</span>
                    <span class="tt-dash-widget__change">-2.1% vs last month</span>
                    <div class="tt-dash-widget__graph">
                        <span style="height: 8px;"></span><span style="height: 12px;"></span><span style="height: 16px;"></span><span style="height: 10px;"></span><span style="height: 6px;"></span>
                    </div>
                </div>
                <div class="tt-dash-widget">
                    <span class="tt-dash-widget__label">Active Listings</span>
                    <span class="tt-dash-widget__value">2,450</span>
                    <span class="tt-dash-widget__change">+45 New this week</span>
                    <div class="tt-dash-widget__graph">
                        <span style="height: 14px;"></span><span style="height: 20px;"></span><span style="height: 16px;"></span><span style="height: 26px;"></span><span style="height: 18px;"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 7: TRUST & STATISTICS
====================================================================== -->
<section class="tt-trust-section" id="trust">
    <div class="tt-trust-section__bg"></div>
    <div class="container-custom">
        <div class="tt-trust-stats">
            <div class="tt-trust-stat">
                <span class="tt-trust-stat__number"><span class="counter" data-target="500">0</span>+</span>
                <span class="tt-trust-stat__label">Brands Automated</span>
            </div>
            <div class="tt-trust-stat">
                <span class="tt-trust-stat__number">$<span class="counter" data-target="100">0</span>M+</span>
                <span class="tt-trust-stat__label">Revenue Managed</span>
            </div>
            <div class="tt-trust-stat">
                <span class="tt-trust-stat__number"><span class="counter" data-target="98">0</span>%</span>
                <span class="tt-trust-stat__label">Operational Efficiency</span>
            </div>
            <div class="tt-trust-stat">
                <span class="tt-trust-stat__number"><span class="counter" data-target="4.8">0</span>x</span>
                <span class="tt-trust-stat__label">Average ROI Growth</span>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 8: CLIENT SUCCESS STORIES
====================================================================== -->
<section class="tt-testimonials-section section-padding" id="testimonials">
    <div class="tt-testimonials-section__bg"></div>
    <div class="container-custom">
        <div class="tt-testimonials-header">
            <span class="tt-testimonials-header__eyebrow">Success Stories</span>
            <h2 class="tt-testimonials-header__title">What Our <span>Clients Say</span></h2>
        </div>
        <div class="tt-testimonials-grid">
            <div class="tt-testimonial-card">
                <div class="tt-testimonial-card__stars">★★★★★</div>
                <div class="tt-testimonial-card__quote">“Wolf Commerce transformed our TikTok Shop business. Sales tripled in 3 months. The automation is next-level.”</div>
                <div class="tt-testimonial-card__author">
                    <div class="tt-testimonial-card__avatar">JD</div>
                    <div>
                        <span class="tt-testimonial-card__name">James D.</span>
                        <span class="tt-testimonial-card__role">Founder, NutriBrand</span>
                    </div>
                </div>
            </div>
            <div class="tt-testimonial-card">
                <div class="tt-testimonial-card__stars">★★★★★</div>
                <div class="tt-testimonial-card__quote">“The AI-driven ad optimization alone saved us 30% on ad spend while doubling conversions. Worth every penny.”</div>
                <div class="tt-testimonial-card__author">
                    <div class="tt-testimonial-card__avatar">MT</div>
                    <div>
                        <span class="tt-testimonial-card__name">Marcus T.</span>
                        <span class="tt-testimonial-card__role">CMO, FitFuel</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 9: FAQ
====================================================================== -->
<section class="tt-faq-section" id="faq">
    <div class="tt-faq-section__bg"></div>
    <div class="container-custom tt-faq-inner">
        <div class="tt-faq-header">
            <span class="tt-faq-header__eyebrow">Questions</span>
            <h2 class="tt-faq-header__title">Frequently Asked <span>Questions</span></h2>
        </div>
        <div class="tt-faq-list">
            <div class="tt-faq-item active">
                <div class="tt-faq-question">What exactly does TikTok Shop Automation include? <span class="icon">+</span></div>
                <div class="tt-faq-answer">
                    <p>It includes full-spectrum management: product research, listing optimization, inventory sync, order fulfillment, content automation, and 24/7 account monitoring.</p>
                </div>
            </div>
            <div class="tt-faq-item">
                <div class="tt-faq-question">How long does setup take? <span class="icon">+</span></div>
                <div class="tt-faq-answer">
                    <p>Most stores are fully onboarded and automated within 2-4 weeks, depending on the size of your catalog.</p>
                </div>
            </div>
            <div class="tt-faq-item">
                <div class="tt-faq-question">Do I own my store and data? <span class="icon">+</span></div>
                <div class="tt-faq-answer">
                    <p>Absolutely. You retain full ownership. We simply provide the automation infrastructure and strategic support.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 10: FINAL CTA
====================================================================== -->
<section class="tt-cta-section" id="cta">
    <div class="tt-cta-section__bg"></div>
    <div class="container-custom tt-cta-inner">
        <h2 class="tt-cta-title">Ready to Dominate <br><span>Your TikTok Shop?</span></h2>
        <p class="tt-cta-desc">Join the brands that have already harnessed the power of autonomous TikTok Shop automation. Let's build your unfair advantage.</p>
        <a href="#" class="btn-primary-wolf">Start Your Automation Journey</a>
    </div>
</section>

<!-- =====================================================================
     PAGE SPECIFIC JAVASCRIPT (GSAP & Counters)
========================================================================= -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script>
    gsap.registerPlugin(ScrollTrigger);

    // 1. Hero Animations
    gsap.to('.tt-hero__content', {
        opacity: 1,
        y: 0,
        duration: 1,
        ease: 'power3.out'
    });
    gsap.to('.tt-hero__visual', {
        opacity: 1,
        x: 0,
        duration: 1,
        delay: 0.2,
        ease: 'power3.out'
    });

    // 2. Section 2: What is Automation
    gsap.to('.tt-what-content', {
        scrollTrigger: {
            trigger: '.tt-what-content',
            start: 'top 80%'
        },
        opacity: 1,
        x: 0,
        duration: 0.8,
        ease: 'power2.out'
    });
    gsap.to('.tt-what-visual', {
        scrollTrigger: {
            trigger: '.tt-what-visual',
            start: 'top 80%'
        },
        opacity: 1,
        x: 0,
        duration: 0.8,
        delay: 0.1,
        ease: 'power2.out'
    });

    // 3. Section 3: Why Choose Us & Section 5: Features
    gsap.utils.toArray('.tt-why-header, .tt-features-header, .tt-process-header').forEach(el => {
        gsap.to(el, {
            scrollTrigger: {
                trigger: el,
                start: 'top 80%'
            },
            opacity: 1,
            y: 0,
            duration: 0.8,
            ease: 'power3.out'
        });
    });

    gsap.utils.toArray('.tt-why-card, .tt-feature-card').forEach((card, i) => {
        gsap.to(card, {
            scrollTrigger: {
                trigger: card,
                start: 'top 85%'
            },
            opacity: 1,
            y: 0,
            scale: 1,
            duration: 0.7,
            delay: i * 0.08,
            ease: 'back.out(1.4)'
        });
    });

    // 4. Section 4: Process Timeline
    gsap.utils.toArray('.tt-process-step').forEach((step, i) => {
        gsap.to(step, {
            scrollTrigger: {
                trigger: step,
                start: 'top 85%'
            },
            opacity: 1,
            y: 0,
            scale: 1,
            duration: 0.6,
            delay: i * 0.1,
            ease: 'power2.out'
        });
    });

    // 5. Section 6: Dashboard
    gsap.to('.tt-dashboard-header', {
        scrollTrigger: {
            trigger: '.tt-dashboard-header',
            start: 'top 80%'
        },
        opacity: 1,
        y: 0,
        duration: 0.8,
        ease: 'power3.out'
    });
    gsap.to('.tt-dashboard-mockup', {
        scrollTrigger: {
            trigger: '.tt-dashboard-mockup',
            start: 'top 80%'
        },
        opacity: 1,
        y: 0,
        duration: 1,
        delay: 0.2,
        ease: 'power3.out'
    });

    // 6. Section 7: Trust Stats Counters
    gsap.utils.toArray('.tt-trust-stat').forEach((stat, i) => {
        gsap.to(stat, {
            scrollTrigger: {
                trigger: stat,
                start: 'top 85%'
            },
            opacity: 1,
            y: 0,
            duration: 0.6,
            delay: i * 0.1,
            ease: 'power2.out'
        });
    });

    // Animate Counters
    document.querySelectorAll('.counter').forEach(counter => {
        const target = +counter.getAttribute('data-target');
        gsap.fromTo(counter, {
            textContent: 0
        }, {
            textContent: target,
            duration: 2,
            ease: 'power2.inOut',
            scrollTrigger: {
                trigger: counter,
                start: 'top 85%',
                toggleActions: 'play none none none'
            },
            onUpdate: function() {
                counter.textContent = Math.floor(this.targets()[0].textContent);
            }
        });
    });

    // 7. Section 8: Testimonials
    gsap.utils.toArray('.tt-testimonial-card').forEach((card, i) => {
        gsap.to(card, {
            scrollTrigger: {
                trigger: card,
                start: 'top 85%'
            },
            opacity: 1,
            y: 0,
            duration: 0.7,
            delay: i * 0.1,
            ease: 'power2.out'
        });
    });

    // 8. Section 9: FAQ
    gsap.to('.tt-faq-header', {
        scrollTrigger: {
            trigger: '.tt-faq-header',
            start: 'top 80%'
        },
        opacity: 1,
        y: 0,
        duration: 0.8,
        ease: 'power3.out'
    });
    document.querySelectorAll('.tt-faq-question').forEach(question => {
        question.addEventListener('click', function() {
            const item = this.parentElement;
            const isActive = item.classList.contains('active');
            document.querySelectorAll('.tt-faq-item').forEach(i => i.classList.remove('active'));
            if (!isActive) item.classList.add('active');
        });
    });

    // 9. Section 10: Final CTA
    gsap.to('.tt-cta-inner', {
        scrollTrigger: {
            trigger: '.tt-cta-inner',
            start: 'top 80%'
        },
        opacity: 1,
        y: 0,
        duration: 1,
        ease: 'power3.out'
    });

    // Refresh ScrollTrigger on resize
    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => ScrollTrigger.refresh(), 200);
    });
</script>

<?php include 'footer.php'; ?>