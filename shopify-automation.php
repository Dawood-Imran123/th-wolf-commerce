<?php $wolfSeoPage = 'shopify-automation.php';
include __DIR__ . '/header.php'; ?>

<!-- Font Awesome 6 CDN for Real Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- =====================================================================
     PAGE SPECIFIC CSS (Only for Shopify Automation Page)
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
    .sh-hero {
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
    .sh-hero__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 40%, rgba(7, 214, 160, 0.08), transparent 70%);
    }

    .sh-hero__bg::before {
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

    .sh-hero__inner {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 60px;
    }

    .sh-hero__content {
        flex: 1 1 50%;
        opacity: 0;
        transform: translateY(30px);
    }

    .sh-hero__badge {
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

    .sh-hero__badge::before,
    .sh-hero__badge::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .sh-hero__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(42px, 5vw, 72px);
        line-height: 1.05;
        letter-spacing: -0.02em;
        color: var(--ink);
        margin-bottom: 24px;
    }

    .sh-hero__title span {
        color: var(--pink);
        text-shadow: 0 0 40px rgba(7, 214, 160, 0.15);
    }

    .sh-hero__desc {
        font-family: 'Poppins', sans-serif;
        font-size: clamp(16px, 1.1vw, 18px);
        line-height: 1.7;
        color: var(--muted);
        max-width: 520px;
        margin-bottom: 36px;
    }

    .sh-hero__cta-group {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
    }

    /* Primary Visual: Premium Illustration */
    .sh-hero__visual {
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

    .sh-hero__visual img {
        width: 120%;
        max-width: 900px;
        height: auto;
        border-radius: 32px;
        /* box-shadow: 0 30px 80px rgba(0, 0, 0, 0.6), 0 0 60px rgba(7, 214, 160, 0.05); */
        transform: rotateY(-5deg) rotateX(5deg);
        transition: transform 0.6s ease;
    }

    .sh-hero__visual:hover img {
        transform: rotateY(0deg) rotateX(0deg) scale(1.02);
    }

    @media (max-width: 1024px) {
        .sh-hero {
            min-height: auto;
        }

        .sh-hero__inner {
            flex-direction: column;
            text-align: center;
        }

        .sh-hero__desc {
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
        }

        .sh-hero__cta-group {
            justify-content: center;
        }

        .sh-hero__visual {
            height: auto;
            margin-top: 40px;
        }

        .sh-hero__visual img {
            max-width: 80%;
            transform: none;
        }

        .sh-hero__visual:hover img {
            transform: scale(1.02);
        }
    }

    /* =====================================================================
       SECTION 2: WHAT IS SHOPIFY AUTOMATION (Split Layout)
    ====================================================================== */
    .sh-what-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
    }

    .sh-what-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 70% 50% at 10% 50%, rgba(7, 214, 160, 0.04), transparent 60%);
    }

    .sh-what-section__inner {
        display: flex;
        align-items: center;
        gap: 80px;
    }

    .sh-what-content {
        flex: 1;
        opacity: 0;
        transform: translateX(-30px);
    }

    .sh-what-content__eyebrow {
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

    .sh-what-content__eyebrow::before,
    .sh-what-content__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .sh-what-content__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(36px, 4vw, 52px);
        line-height: 1.08;
        color: var(--ink);
        margin-bottom: 20px;
    }

    .sh-what-content__title span {
        color: var(--pink);
    }

    .sh-what-content__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 16px;
        line-height: 1.7;
        color: var(--muted);
        margin-bottom: 24px;
    }

    .sh-what-visual {
        flex: 1;
        opacity: 0;
        transform: translateX(30px);
    }

    .sh-what-visual img {
        width: 100%;
        border-radius: 32px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    @media (max-width: 1024px) {
        .sh-what-section__inner {
            flex-direction: column-reverse;
            gap: 50px;
            text-align: center;
        }

        .sh-what-content__desc {
            max-width: 100%;
        }

        .sh-what-content__eyebrow {
            justify-content: center;
        }
    }

    /* =====================================================================
       SECTION 3: WHY CHOOSE US (Comparison Cards)
    ====================================================================== */
    .sh-why-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
    }

    .sh-why-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 30%, rgba(7, 214, 160, 0.06), transparent 70%);
    }

    .sh-why-header {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 60px;
        opacity: 0;
        transform: translateY(30px);
    }

    .sh-why-header__eyebrow {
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

    .sh-why-header__eyebrow::before,
    .sh-why-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .sh-why-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 50px);
        line-height: 1.08;
        color: var(--ink);
    }

    .sh-why-header__title span {
        color: var(--pink);
    }

    .sh-why-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }

    .sh-why-card {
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

    .sh-why-card::before {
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

    .sh-why-card:hover {
        transform: translateY(-8px) scale(1.02);
        border-color: rgba(7, 214, 160, 0.1);
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5), 0 0 40px rgba(7, 214, 160, 0.05);
    }

    .sh-why-card:hover::before {
        opacity: 1;
    }

    .sh-why-card__icon {
        font-size: 32px;
        display: block;
        margin-bottom: 16px;
        transition: transform 0.5s;
    }

    .sh-why-card__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 22px;
        color: var(--ink);
        margin-bottom: 10px;
    }

    .sh-why-card__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        color: var(--muted);
        line-height: 1.6;
    }

    @media (max-width: 1024px) {
        .sh-why-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .sh-why-grid {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       SECTION 4: GROWTH PROCESS (Redesigned Zig-Zag Timeline)
    ====================================================================== */
    .sh-process-section {
        background: linear-gradient(45deg, #0d40378f, transparent);
        position: relative;
        overflow: hidden;
        isolation: isolate;
        padding: 80px 0 80px;
    }

    .sh-process-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 70% 50% at 50% 50%, rgba(7, 214, 160, 0.05), transparent 70%);
    }

    .sh-process-header {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 60px;
        opacity: 0;
        transform: translateY(30px);
    }

    .sh-process-header__eyebrow {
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

    .sh-process-header__eyebrow::before,
    .sh-process-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .sh-process-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08;
        color: var(--ink);
    }

    .sh-process-header__title span {
        color: var(--pink);
    }

    /* --- ZIG-ZAG TIMELINE LAYOUT --- */
    .sh-process-timeline {
        position: relative;
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 0;
    }

    /* Central Vertical Line */
    .sh-process-timeline::before {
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
    .sh-process-timeline::after {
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
    .sh-process-step {
        position: relative;
        width: 50%;
        padding: 0 60px 60px 0;
        opacity: 0;
        transform: translateY(40px) scale(0.95);
        transition: all 0.4s;
    }

    /* Alternate Layout (Zig-Zag) */
    .sh-process-step:nth-child(odd) {
        margin-left: 0;
        padding: 0 60px 60px 0;
        text-align: right;
    }
    .sh-process-step:nth-child(even) {
        margin-left: 50%;
        padding: 0 0 60px 60px;
        text-align: left;
    }

    /* Step Cards */
    .sh-process-step__card {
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
    .sh-process-step__card:hover {
        transform: translateY(-6px) scale(1.02);
        border-color: rgba(7, 214, 160, 0.15);
        box-shadow: 0 30px 70px rgba(0,0,0,0.5), 0 0 40px rgba(7, 214, 160, 0.05);
    }

    /* Step Number Badge (Left/Right aligned) */
    .sh-process-step__badge {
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
    .sh-process-step__card:hover .sh-process-step__badge {
        background: rgba(7, 214, 160, 0.2);
        box-shadow: 0 0 30px rgba(7,214,160,0.2);
        transform: scale(1.05) rotate(-5deg);
    }

    /* Alternate Badge Alignment */
    .sh-process-step:nth-child(odd) .sh-process-step__badge {
        float: right;
        margin-left: 14px;
        margin-right: 0;
    }
    .sh-process-step:nth-child(even) .sh-process-step__badge {
        float: left;
        margin-right: 14px;
        margin-left: 0;
    }

    /* Text Wrapper to clear float */
    .sh-process-step__text-wrapper {
        overflow: hidden; /* Clearfix for float */
    }

    .sh-process-step__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 22px;
        color: var(--ink);
        margin-bottom: 6px;
        display: block;
    }

    .sh-process-step__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        color: var(--muted);
        line-height: 1.6;
        display: block;
    }

    /* Connecting Dots on the Line */
    .sh-process-step::before {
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
    .sh-process-step:nth-child(odd)::before { right: -7px; }
    .sh-process-step:nth-child(even)::before { left: -7px; }

    /* Connector Lines to the Center */
    .sh-process-step::after {
        content: '';
        position: absolute;
        top: 36px;
        height: 2px;
        width: 30px;
        background: rgba(7, 214, 160, 0.2);
    }
    .sh-process-step:nth-child(odd)::after { right: -22px; }
    .sh-process-step:nth-child(even)::after { left: -22px; }

    /* --- Responsive: Tablet & Mobile --- */
    @media (max-width: 1024px) {
        .sh-process-step {
            width: 100%;
            padding: 0 0 40px 0 !important;
            margin-left: 0 !important;
            text-align: left !important;
        }
        .sh-process-timeline::before { left: 20px; }
        .sh-process-timeline::after { left: 20px; transform: translateX(-50%); }
        .sh-process-step::before { left: 12px !important; right: auto !important; top: 22px; }
        .sh-process-step::after { display: none; }
        .sh-process-step__card { padding: 24px 20px 20px 40px; }
        .sh-process-step__badge { float: none !important; margin: 0 0 12px 0 !important; }
    }

    /* =====================================================================
       SECTION 5: WHAT WE AUTOMATE (Icon Grid)
    ====================================================================== */
    .sh-features-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
    }

    .sh-features-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 90% 30%, rgba(7, 214, 160, 0.05), transparent 60%);
    }

    .sh-features-header {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 60px;
        opacity: 0;
        transform: translateY(30px);
    }

    .sh-features-header__eyebrow {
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

    .sh-features-header__eyebrow::before,
    .sh-features-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .sh-features-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08;
        color: var(--ink);
    }

    .sh-features-header__title span {
        color: var(--pink);
    }

    .sh-features-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .sh-feature-card {
        padding: 30px 24px;
        border-radius: 24px;
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.03), rgba(255, 255, 255, 0.005));
        border: 1px solid rgba(255, 255, 255, 0.04);
        text-align: center;
        transform: translateY(30px) scale(0.95);
        opacity: 0;
        transition: all 0.5s cubic-bezier(0.2, 0.9, 0.3, 1.2);
    }

    .sh-feature-card:hover {
        transform: translateY(-6px) scale(1.02);
        border-color: rgba(7, 214, 160, 0.1);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
    }

    .sh-feature-card__icon {
        font-size: 36px;
        display: block;
        margin-bottom: 12px;
        transition: transform 0.5s;
    }

    .sh-feature-card:hover .sh-feature-card__icon {
        transform: scale(1.2) rotateY(-15deg);
    }

    .sh-feature-card__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 18px;
        color: var(--ink);
        margin-bottom: 6px;
    }

    .sh-feature-card__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        color: var(--muted);
        line-height: 1.5;
    }

    @media (max-width: 1024px) {
        .sh-features-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .sh-features-grid {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       SECTION 6: AI DASHBOARD (Visual Mockup)
    ====================================================================== */
    .sh-dashboard-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
        padding: 60px 0 60px;
    }

    .sh-dashboard-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 50%, rgba(7, 214, 160, 0.08), transparent 70%);
    }

    .sh-dashboard-header {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 50px;
        opacity: 0;
        transform: translateY(30px);
    }

    .sh-dashboard-header__eyebrow {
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

    .sh-dashboard-header__eyebrow::before,
    .sh-dashboard-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .sh-dashboard-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08;
        color: var(--ink);
    }

    .sh-dashboard-header__title span {
        color: var(--pink);
    }

    /* CSS-Coded Dashboard Mockup (Replaces Illustration) */
    .sh-dashboard-mockup {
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

    .sh-dashboard-mockup:hover {
        transform: rotateX(2deg) scale(1.01);
        border-color: rgba(7, 214, 160, 0.1);
    }

    .sh-dashboard-mockup__header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        padding-bottom: 20px;
    }

    .sh-dashboard-mockup__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 20px;
        color: var(--ink);
    }

    .sh-dashboard-mockup__status {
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

    .sh-dashboard-mockup__status::before {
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

    .sh-dashboard-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .sh-dash-widget {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.04);
        border-radius: 20px;
        padding: 20px;
        transition: all 0.4s;
    }

    .sh-dash-widget:hover {
        border-color: rgba(7, 214, 160, 0.1);
        background: rgba(255, 255, 255, 0.04);
        transform: translateY(-4px);
    }

    .sh-dash-widget__label {
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .sh-dash-widget__value {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 28px;
        color: var(--ink);
        display: block;
        margin: 8px 0 4px;
    }

    .sh-dash-widget__change {
        font-size: 13px;
        font-weight: 600;
        color: var(--pink);
    }

    .sh-dash-widget__graph {
        display: flex;
        align-items: flex-end;
        gap: 4px;
        height: 30px;
        margin-top: 10px;
    }

    .sh-dash-widget__graph span {
        width: 4px;
        border-radius: 2px;
        background: rgba(7, 214, 160, 0.2);
        height: 10px;
    }

    @media (max-width: 1024px) {
        .sh-dashboard-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .sh-dashboard-mockup {
            padding: 20px;
        }

        .sh-dashboard-grid {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       SECTION 7: TRUST & STATISTICS (Animated Counters)
    ====================================================================== */
    .sh-trust-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
        padding: 60px 0 60px;
    }

    .sh-trust-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 70% 50% at 50% 30%, rgba(7, 214, 160, 0.04), transparent 70%);
    }

    .sh-trust-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
        text-align: center;
        max-width: 1280px;
        margin: 0 auto;
    }

    .sh-trust-stat {
        padding: 40px 20px;
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.04);
        transform: translateY(30px);
        opacity: 0;
        transition: all 0.4s;
    }

    .sh-trust-stat:hover {
        transform: translateY(-4px);
        border-color: rgba(7, 214, 160, 0.1);
    }

    .sh-trust-stat__number {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(32px, 3vw, 48px);
        color: var(--ink);
        display: block;
        margin-bottom: 4px;
    }

    .sh-trust-stat__number span {
        color: var(--pink);
    }

    .sh-trust-stat__label {
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    @media (max-width: 1024px) {
        .sh-trust-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .sh-trust-stats {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       SECTION 8: CLIENT SUCCESS (Premium Testimonials)
    ====================================================================== */
    .sh-testimonials-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
    }

    .sh-testimonials-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 50% 40% at 70% 30%, rgba(7, 214, 160, 0.04), transparent 70%);
    }

    .sh-testimonials-header {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 60px;
        opacity: 1;
        transform: translateY(30px);
    }

    .sh-testimonials-header__eyebrow {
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

    .sh-testimonials-header__eyebrow::before,
    .sh-testimonials-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .sh-testimonials-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08;
        color: var(--ink);
    }

    .sh-testimonials-header__title span {
        color: var(--pink);
    }

    .sh-testimonials-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
        max-width: 1100px;
        margin: 0 auto;
    }

    .sh-testimonial-card {
        padding: 40px;
        border-radius: 28px;
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.04), rgba(255, 255, 255, 0.01));
        border: 1px solid rgba(255, 255, 255, 0.04);
        backdrop-filter: blur(12px);
        transform: translateY(30px);
        opacity: 0;
        transition: all 0.5s;
    }

    .sh-testimonial-card:hover {
        transform: translateY(-6px);
        border-color: rgba(7, 214, 160, 0.1);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
    }

    .sh-testimonial-card__stars {
        color: var(--pink);
        font-size: 18px;
        margin-bottom: 14px;
    }

    .sh-testimonial-card__quote {
        font-family: 'Poppins', sans-serif;
        font-size: 16px;
        font-style: italic;
        color: var(--muted);
        line-height: 1.7;
        margin-bottom: 20px;
    }

    .sh-testimonial-card__author {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .sh-testimonial-card__avatar {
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

    .sh-testimonial-card__name {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        color: var(--ink);
        display: block;
    }

    .sh-testimonial-card__role {
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        color: var(--muted);
    }

    @media (max-width: 760px) {
        .sh-testimonials-grid {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       SECTION 9: FAQ (Premium Accordion)
    ====================================================================== */
    .sh-faq-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
        padding: 60px 0 60px;
    }

    .sh-faq-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 20%, rgba(7, 214, 160, 0.04), transparent 70%);
    }

    .sh-faq-inner {
        max-width: 800px;
        margin: 0 auto;
    }

    .sh-faq-header {
        text-align: center;
        margin-bottom: 50px;
        opacity: 0;
        transform: translateY(30px);
    }

    .sh-faq-header__eyebrow {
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

    .sh-faq-header__eyebrow::before,
    .sh-faq-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .sh-faq-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 48px);
        line-height: 1.08;
        color: var(--ink);
    }

    .sh-faq-header__title span {
        color: var(--pink);
    }

    .sh-faq-item {
        border-bottom: 1px solid rgba(255, 255, 255, 0.04);
        transition: border-color 0.3s;
    }

    .sh-faq-item:hover {
        border-color: rgba(7, 214, 160, 0.15);
    }

    .sh-faq-question {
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

    .sh-faq-question:hover {
        color: var(--pink);
    }

    .sh-faq-question .icon {
        font-size: 24px;
        color: var(--pink);
        transition: transform 0.4s cubic-bezier(0.2, 0.9, 0.3, 1.2);
        flex-shrink: 0;
        margin-left: 16px;
    }

    .sh-faq-item.active .sh-faq-question .icon {
        transform: rotate(45deg);
    }

    .sh-faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.5s cubic-bezier(0.2, 0.9, 0.3, 1.2), opacity 0.4s ease, padding 0.4s ease;
        opacity: 0;
        padding: 0 0 0 0;
    }

    .sh-faq-item.active .sh-faq-answer {
        max-height: 200px;
        opacity: 1;
        padding: 0 0 24px 0;
    }

    .sh-faq-answer p {
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        color: var(--muted);
        line-height: 1.7;
    }

    /* =====================================================================
       SECTION 10: FINAL CTA
    ====================================================================== */
    .sh-cta-section {
        position: relative;
        width: 100%;
        padding: 60px 0;
        background: linear-gradient(45deg, #0d40378f, transparent);
        overflow: hidden;
        isolation: isolate;
        text-align: center;
    }

    .sh-cta-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 50%, rgba(7, 214, 160, 0.08), transparent 70%);
    }

    .sh-cta-section__bg::before {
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

    .sh-cta-inner {
        max-width: 800px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
        opacity: 0;
        transform: translateY(30px);
    }

    .sh-cta-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(36px, 5vw, 48px);
        line-height: 1.08;
        color: var(--ink);
        margin-bottom: 20px;
    }

    .sh-cta-title span {
        color: var(--pink);
    }

    .sh-cta-desc {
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
        .sh-hero__visual{
            margin-top: 0px;
        }
        .sh-hero__visual img{
            max-width: 100%;
        }
        .sh-process-step__title{
            font-size: 20px;
        }
        .sh-process-step__desc{
            font-size: 14px;
        }
        .sh-hero__title {
            font-size: 28px;
        }
        
        .sh-hero{
            padding: 170px 0 10px;
        }
        .sh-what-section__inner{
            flex-direction: column;
        }
        .sh-trust-section{
            padding: 0px 0 0px;
        }
        .sh-why-card,
        .sh-feature-card,
        .sh-testimonial-card {
            padding: 24px 16px;
        }

        .sh-dashboard-mockup {
            padding: 16px;
        }

        .sh-cta-title {
            font-size: 26px;
        }
        .sh-cta-desc {
            font-size: 14px;
        }

        .btn-primary-wolf,
        .btn-outline-wolf {
            width: 100%;
            text-align: center;
        }
    }

    /* The photograph stays in its original flex slot until WebGL has painted. */
    .sh-hero__visual[data-sh-commerce-fit] { min-width: 0; }
    .sh-hero__visual[data-sh-commerce-ready] > img { visibility: hidden; }

    .sh-hero__visual .sh-commerce {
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
    .sh-hero__visual[data-sh-commerce-ready] .sh-commerce { visibility: visible; }
    .sh-commerce .sh-commerce__row {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 8px;
        padding: 0 4%;
        min-width: 0;
    }
    .sh-commerce .sh-commerce__row--lower { align-items: flex-start; }
    .sh-commerce .sh-commerce__module {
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
    .sh-commerce .sh-commerce__module[data-signal] { border-color: rgba(7,214,160,.46); }
    .sh-commerce .sh-commerce__icon {
        display: block;
        width: 21px;
        height: 21px;
        fill: none;
        stroke: var(--pink);
        stroke-width: 1.4;
        stroke-linecap: round;
        stroke-linejoin: round;
    }
    .sh-commerce .sh-commerce__name,
    .sh-commerce .sh-commerce__detail { display: block; white-space: nowrap; }
    .sh-commerce .sh-commerce__name { font-size: 12px; font-weight: 600; line-height: 1.35; color: var(--ink); }
    .sh-commerce .sh-commerce__detail { margin-top: 2px; font-size: 10px; font-weight: 400; line-height: 1.4; color: var(--muted); }
    .sh-commerce .sh-commerce__module[data-signal] .sh-commerce__detail { color: #b6e4d6; }
    .sh-commerce .sh-commerce__field {
        position: relative;
        min-width: 0;
        min-height: 0;
        background: radial-gradient(ellipse 62% 49% at 50% 62%, rgba(7,214,160,.11), transparent 79%);
    }
    .sh-commerce .sh-commerce__canvas, .sh-commerce .sh-commerce__wires {
        position: absolute;
        inset: 0;
        display: block;
        width: 100%;
        height: 100%;
    }
    .sh-commerce .sh-commerce__wire { fill: none; stroke: #36685b; stroke-width: 1; }
    .sh-commerce .sh-commerce__packet {
        fill: none;
        stroke: var(--pink);
        stroke-width: 1.45;
        stroke-linecap: round;
        stroke-dasharray: .075 .925;
        opacity: 0;
        animation: sh-commerce-wire 2.2s linear infinite;
    }
    .sh-commerce [data-signal] > .sh-commerce__packet { opacity: .86; }
    .sh-commerce .sh-commerce__terminal { fill: var(--pink); stroke: #14382e; stroke-width: 1; }
    @keyframes sh-commerce-wire { to { stroke-dashoffset: -1; } }
    .sh-commerce:not([data-running]) .sh-commerce__packet { animation-play-state: paused; }
    .sh-commerce .sh-commerce__control {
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
    .sh-commerce .sh-commerce__control:hover, .sh-commerce .sh-commerce__control:focus-visible {
        border-color: var(--pink);
        color: var(--pink);
    }
    .sh-commerce .sh-commerce__control:focus-visible { outline: 2px solid var(--pink); outline-offset: 2px; }
    .sh-commerce .sh-commerce__control svg { display: block; width: 13px; height: 13px; fill: currentColor; }
    .sh-commerce .sh-commerce__control [data-play],
    .sh-commerce .sh-commerce__control[data-paused] [data-pause] { display: none; }
    .sh-commerce .sh-commerce__control[data-paused] [data-play] { display: inline; }
    @media (max-width: 1024px) {
        .sh-hero__visual[data-sh-commerce-fit] {
            flex: none;
            width: min(100%, 710px);
            height: clamp(350px, 65vw, 500px);
        }
        .sh-hero__visual .sh-commerce { padding: 13px 0; }
    }
    @media (max-width: 576px) {
        .sh-hero__visual[data-sh-commerce-fit] { height: clamp(390px, 105vw, 490px); }
        .sh-hero__visual .sh-commerce { padding: 4px 0 9px; }
        .sh-commerce .sh-commerce__row { padding: 0 1px; gap: 4px; }
        .sh-commerce .sh-commerce__module { grid-template-columns: minmax(0,1fr); gap: 5px; padding: 7px; border-radius: 8px; }
        .sh-commerce .sh-commerce__icon { display: none; }
        .sh-commerce .sh-commerce__name { font-size: 11px; }
        .sh-commerce .sh-commerce__detail { font-size: 10px; }
        .sh-commerce .sh-commerce__control { flex-basis: 36px; width: 36px; height: 36px; }
    }
    @media (max-width: 360px) {
        .sh-commerce .sh-commerce__module { grid-template-columns: minmax(0,1fr); padding-inline: 5px; }
        .sh-commerce .sh-commerce__name { font-size: 10px; }
        .sh-commerce .sh-commerce__icon { display: none; }
    }
    @media (prefers-reduced-motion: reduce) {
        .sh-commerce .sh-commerce__module { transition: none; }
    }

    .sh-commerce .sh-commerce__meter {
        grid-column: 1 / -1;
        display: block;
        height: 2px;
        overflow: hidden;
        border-radius: 2px;
        background: rgba(157,179,172,.12);
    }
    .sh-commerce .sh-commerce__meter > span {
        display: block;
        width: 100%;
        height: 100%;
        background: var(--pink);
        transform: scaleX(.05);
        transform-origin: left;
    }
    .sh-commerce .sh-commerce__status {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 9px;
        padding-top: 10px;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.4;
    }
    .sh-commerce .sh-commerce__demo {
        padding-right: 9px;
        border-right: 1px solid rgba(157,179,172,.25);
    }
    .sh-commerce .sh-commerce__stage { min-width: 106px; color: #b5d2c7; }
    @media (max-width: 576px) {
        .sh-commerce .sh-commerce__status { font-size: 9px; padding-top: 8px; }
        .sh-commerce .sh-commerce__stage { min-width: 99px; }
    }

    .sh-commerce .sh-commerce__analytics {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 10px 8px 0;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.4;
    }
    .sh-commerce .sh-commerce__analytics b { font-weight: 500; color: #d0e9de; }
    .sh-commerce .sh-commerce__spark { display: block; width: 80px; height: 22px; }
    .sh-commerce .sh-commerce__status { padding-top: 5px; }
    @media (max-width: 576px) {
        .sh-commerce .sh-commerce__analytics { font-size: 9px; gap: 8px; padding-top: 8px; }
        .sh-commerce .sh-commerce__spark { width: 64px; height: 18px; }
    }

    .sh-hero__visual[data-sh-commerce-no-gsap] { opacity: 1; transform: none; }
    .sh-commerce .sh-commerce__control::before { content: ""; position: absolute; inset: -4px; }
</style>

<!-- =====================================================================
     SECTION 1: PREMIUM HERO
====================================================================== -->
<section class="sh-hero">
    <div class="sh-hero__bg"></div>
    <div class="container-custom sh-hero__inner">
        <div class="sh-hero__content">
            <span class="sh-hero__badge">Shopify Automation</span>
            <h1 class="sh-hero__title">Dominate the <span>Shopify</span> Ecosystem</h1>
            <p class="sh-hero__desc">
                Full-spectrum Shopify management with AI-driven listing optimization, inventory sync, and multi-channel automation.
                Take back your time while we scale your storefront.
            </p>
            <div class="sh-hero__cta-group">
                <a href="contact.php#form" class="btn-primary-wolf">Start Scaling</a>
                <a href="#process-flow" class="btn-outline-wolf">See the Process</a>
            </div>
        </div>
        <div class="sh-hero__visual">
            <img src="assets/shopify2.png" alt="Shopify Automation Hero">
            <div class="sh-commerce" aria-hidden="true">
                <div class="sh-commerce__row">
                    <div class="sh-commerce__module" data-module="products" aria-hidden="true">
                        <svg class="sh-commerce__icon" viewBox="0 0 24 24"><path d="m4 8 8-5 8 5-8 5z M4 8v9l8 5 8-5V8 M12 13v9 M17 2v5 M14.5 4.5h5"/></svg>
                        <div><span class="sh-commerce__name">AI optimization</span><span class="sh-commerce__detail">Analyzing product</span></div>
                        <span class="sh-commerce__meter"><span></span></span>
                    </div>
                    <button class="sh-commerce__control" type="button" aria-label="Pause animation" title="Pause animation">
                        <svg viewBox="0 0 16 16" aria-hidden="true"><path data-pause d="M3 2h3v12H3z M10 2h3v12h-3z"/><path data-play d="M4 2v12l10-6z"/></svg>
                    </button>
                    <div class="sh-commerce__module" data-module="channels" aria-hidden="true">
                        <svg class="sh-commerce__icon" viewBox="0 0 24 24"><rect x="8" y="2" width="8" height="6" rx="1"/><path d="M12 8v5 M4 13h16 M4 13v3 M12 13v3 M20 13v3"/><rect x="1" y="16" width="6" height="5" rx="1"/><rect x="9" y="16" width="6" height="5" rx="1"/><rect x="17" y="16" width="6" height="5" rx="1"/></svg>
                        <div><span class="sh-commerce__name">Stock & channels</span><span class="sh-commerce__detail">Catalog pending</span></div>
                        <span class="sh-commerce__meter"><span></span></span>
                    </div>
                </div>
                <div class="sh-commerce__field" role="img" aria-label="Illustrative Shopify commerce workflow. Three original products move through analysis, listing optimization and a merchant-owned storefront. Inventory and four conceptual channels synchronize, a order is packed, customer messages are prepared and analytics feed back into the system. No live store or customer data is connected.">
                    <canvas class="sh-commerce__canvas" aria-hidden="true"></canvas>
                    <svg class="sh-commerce__wires" aria-hidden="true" focusable="false"></svg>
                </div>
                <div class="sh-commerce__row sh-commerce__row--lower" aria-hidden="true">
                    <div class="sh-commerce__module" data-module="growth">
                        <svg class="sh-commerce__icon" viewBox="0 0 24 24"><path d="M3 5h18v13H3z M3 5l9 8 9-8 M4 22l5-3 4 2 7-5"/></svg>
                        <div><span class="sh-commerce__name">Marketing & growth</span><span class="sh-commerce__detail">Workflow ready</span></div>
                        <span class="sh-commerce__meter"><span></span></span>
                    </div>
                    <div class="sh-commerce__module" data-module="orders">
                        <svg class="sh-commerce__icon" viewBox="0 0 24 24"><path d="M3 8h18l-1 13H4z M8 8V6a4 4 0 0 1 8 0v2 M8 14l3 3 5-6"/></svg>
                        <div><span class="sh-commerce__name">Orders & shipping</span><span class="sh-commerce__detail">Awaiting checkout</span></div>
                        <span class="sh-commerce__meter"><span></span></span>
                    </div>
                </div>
                <div class="sh-commerce__analytics" aria-hidden="true">
                    <span>Orders processed</span>
                    <svg viewBox="0 0 88 22" class="sh-commerce__spark"><path d="M2 20H86" stroke="#28453a" fill="none"/><path class="sh-commerce__trend" d="M2 18H86" stroke="#07D6A0" fill="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <span><b data-demo-orders>0</b> demo orders</span>
                </div>
                <div class="sh-commerce__status" aria-hidden="true"><span class="sh-commerce__demo">Illustrative</span><span class="sh-commerce__stage">Product analyzed</span></div>
            </div>
        </div>
    </div>
</section>

<!-- Shopify hero WebGL enhancement -->
<script>
(() => {
    'use strict';
    const host = document.querySelector('.sh-hero__visual');
    const root = host && host.querySelector('.sh-commerce');
    if (!root || root.dataset.initialized) return;
    root.dataset.initialized = 'true';
    const canvas = root.querySelector('canvas');
    const field = root.querySelector('.sh-commerce__field');
    const wires = root.querySelector('.sh-commerce__wires');
    const control = root.querySelector('.sh-commerce__control');
    const stageLabel = root.querySelector('.sh-commerce__stage');
    const trend = root.querySelector('.sh-commerce__trend');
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
    let elapsed = 1.5;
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
            detail: element.querySelector('.sh-commerce__detail'),
            meter: element.querySelector('.sh-commerce__meter > span'),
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
                'sh-commerce__' + (kind === 'track' ? 'wire' : kind),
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
        host.removeAttribute('data-sh-commerce-ready');
        host.removeAttribute('data-sh-commerce-fit');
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
            const top = item.name === 'products' || item.name === 'channels';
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
                host.setAttribute('data-sh-commerce-ready', '');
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
            } else if (!host.hasAttribute('data-sh-commerce-ready')) {
                host.setAttribute('data-sh-commerce-ready', '');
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
            engine = buildCommerceStudio(THREE, canvas, lean);
            host.setAttribute('data-sh-commerce-fit', '');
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
            host.removeAttribute('data-sh-commerce-ready');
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
            host.setAttribute('data-sh-commerce-no-gsap', '');
    }
    if (document.readyState === 'complete') revealWithoutGsap();
    else window.addEventListener('load', revealWithoutGsap, { once: true });
    refreshState();
    if (document.fonts) {
        document.fonts.ready.then(() => {
            if (!destroyed && !failed && engine) connectWires();
        });
    }
    function buildCommerceStudio(T, canvas, lean) {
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
            renderer.toneMappingExposure = 1.13;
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
            const ivory = movingMaterial({
                color: 0xdcd8cc,
                metalness: 0.08,
                roughness: 0.48,
            });
            const softWhite = movingMaterial({
                color: 0xedece5,
                metalness: 0.03,
                roughness: 0.64,
            });
            const darkLeather = movingMaterial({
                color: 0x202c2b,
                metalness: 0.05,
                roughness: 0.68,
            });
            const silver = movingMaterial({
                color: 0x9bada8,
                metalness: 0.72,
                roughness: 0.28,
            });
            const leather = movingMaterial({
                color: 0x826d51,
                metalness: 0.04,
                roughness: 0.56,
            });
            const stitching = movingMaterial({
                color: 0xc5b79e,
                metalness: 0.02,
                roughness: 0.7,
            });
            const carton = movingMaterial({
                color: 0xaaa38c,
                metalness: 0.02,
                roughness: 0.78,
            });
            const darkGreen = movingMaterial({
                color: 0x254c40,
                metalness: 0.12,
                roughness: 0.51,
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

            // Three original, reusable product models. Their small parts are baked by material.
            function headphones() {
                const group = new T.Group(),
                    batch = new Map();
                group.name = 'studio-headphones';
                const band = geometry(
                    new T.TorusGeometry(
                        0.49,
                        0.055,
                        8,
                        lean ? 24 : 42,
                        Math.PI,
                    ),
                );
                const cushion = geometry(
                    new T.TorusGeometry(
                        0.445,
                        0.038,
                        8,
                        lean ? 20 : 36,
                        Math.PI,
                    ),
                );
                part(batch, band, silver, 0, 0.59, 0, 1, 1, 1.8);
                part(batch, cushion, darkLeather, 0, 0.59, 0, 1, 1, 1.7);
                for (const side of [-1, 1]) {
                    part(
                        batch,
                        sphere,
                        ivory,
                        side * 0.5,
                        0.35,
                        0,
                        0.145,
                        0.32,
                        0.225,
                        0,
                        0,
                        side * 0.12,
                    );
                    part(
                        batch,
                        sphere,
                        darkLeather,
                        side * 0.398,
                        0.35,
                        0.005,
                        0.075,
                        0.265,
                        0.19,
                        0,
                        0,
                        side * 0.12,
                    );
                    part(
                        batch,
                        panel(0.05, 0.28, 0.07, 0.025),
                        silver,
                        side * 0.49,
                        0.62,
                        0,
                        1,
                        1,
                        1,
                        0,
                        0,
                        side * 0.15,
                    );
                    part(
                        batch,
                        sphere,
                        silver,
                        side * 0.51,
                        0.35,
                        0.205,
                        0.085,
                        0.19,
                        0.013,
                    );
                }
                bake(batch, group);
                return group;
            }
            function sneaker() {
                const group = new T.Group(),
                    batch = new Map();
                group.name = 'court-sneaker';
                const shape = new T.Shape();
                shape.moveTo(-0.6, -0.17);
                shape.quadraticCurveTo(-0.69, 0.02, -0.59, 0.19);
                shape.bezierCurveTo(-0.27, 0.25, 0.16, 0.3, 0.48, 0.23);
                shape.quadraticCurveTo(0.72, 0.17, 0.66, -0.08);
                shape.quadraticCurveTo(0.63, -0.25, 0.36, -0.25);
                shape.lineTo(-0.36, -0.21);
                shape.quadraticCurveTo(-0.54, -0.24, -0.6, -0.17);
                const sole = geometry(
                    new T.ExtrudeGeometry(shape, {
                        depth: 0.105,
                        bevelEnabled: true,
                        bevelThickness: 0.025,
                        bevelSize: 0.025,
                        bevelSegments: 2,
                        curveSegments: 8,
                    }),
                );
                sole.rotateX(-halfPi);
                part(batch, sole, softWhite, 0, 0.04, 0);
                part(batch, sole, darkGreen, 0, 0.025, 0, 1.01, 0.22, 1.01);
                const xs = [-0.615, -0.52, -0.32, -0.1, 0.15, 0.43, 0.62, 0.65];
                const widths = [
                    0.01, 0.19, 0.23, 0.25, 0.265, 0.235, 0.12, 0.01,
                ];
                const heights = [0.02, 0.29, 0.42, 0.35, 0.23, 0.15, 0.1, 0.01];
                const positions = [],
                    indices = [],
                    uvs = [],
                    segments = lean ? 8 : 14;
                for (let i = 0; i < xs.length; i++)
                    for (let j = 0; j <= segments; j++) {
                        const angle = (j / segments) * Math.PI;
                        positions.push(
                            xs[i],
                            0.17 + heights[i] * Math.sin(angle),
                            widths[i] * Math.cos(angle),
                        );
                        uvs.push(i / (xs.length - 1), j / segments);
                        if (i && j) {
                            const k = i * (segments + 1) + j;
                            indices.push(
                                k,
                                k - 1,
                                k - segments - 1,
                                k - 1,
                                k - segments - 2,
                                k - segments - 1,
                            );
                        }
                    }
                const upper = geometry(new T.BufferGeometry());
                upper.setAttribute(
                    'position',
                    new T.Float32BufferAttribute(positions, 3),
                );
                upper.setAttribute('uv', new T.Float32BufferAttribute(uvs, 2));
                upper.setIndex(indices);
                upper.computeVertexNormals();
                part(batch, upper, ivory, 0, 0, 0);
                for (const side of [-1, 1]) {
                    part(
                        batch,
                        panel(0.31, 0.024, 0.055, 0.025),
                        darkGreen,
                        -0.26,
                        0.32,
                        side * 0.224,
                        1,
                        1,
                        1,
                        side * halfPi,
                        0,
                        -0.35,
                    );
                    part(
                        batch,
                        panel(0.15, 0.035, 0.25, 0.03),
                        darkGreen,
                        -0.53,
                        0.31,
                        side * 0.045,
                        1,
                        1,
                        1,
                        0,
                        0,
                        0.15,
                    );
                }
                for (let i = 0; i < 5; i++)
                    part(
                        batch,
                        drum,
                        softWhite,
                        -0.22 + i * 0.075,
                        0.515 - i * 0.033,
                        0,
                        0.014,
                        0.24 - i * 0.019,
                        0.014,
                        halfPi,
                    );
                bake(batch, group);
                group.rotation.y = -0.3;
                return group;
            }
            function carryBag() {
                const group = new T.Group(),
                    batch = new Map();
                group.name = 'leather-carry-bag';
                part(batch, panel(0.92, 0.68, 0.38, 0.1), leather, 0, 0.4, 0);
                part(
                    batch,
                    face(0.73, 0.42, 0.025, 0.08),
                    leather,
                    0,
                    0.37,
                    0.205,
                );
                part(
                    batch,
                    panel(0.79, 0.018, 0.055, 0.02),
                    stitching,
                    0,
                    0.73,
                    0.02,
                );
                part(batch, cube, silver, 0.24, 0.75, 0.02, 0.06, 0.024, 0.06);
                const handle = geometry(
                    new T.TorusGeometry(
                        0.24,
                        0.025,
                        6,
                        lean ? 18 : 30,
                        Math.PI,
                    ),
                );
                for (const z of [-0.12, 0.13])
                    part(batch, handle, darkLeather, 0, 0.71, z, 1, 1.32, 1);
                const strapCurve = new T.CatmullRomCurve3([
                    new T.Vector3(-0.44, 0.62, 0),
                    new T.Vector3(-0.48, 1.12, -0.05),
                    new T.Vector3(0, 1.32, -0.07),
                    new T.Vector3(0.48, 1.12, -0.05),
                    new T.Vector3(0.44, 0.62, 0),
                ]);
                part(
                    batch,
                    geometry(
                        new T.TubeGeometry(
                            strapCurve,
                            lean ? 20 : 36,
                            0.021,
                            6,
                            false,
                        ),
                    ),
                    leather,
                    0,
                    0,
                    0,
                );
                for (const x of [-0.32, 0.32])
                    part(
                        batch,
                        sphere,
                        silver,
                        x,
                        0.64,
                        0.205,
                        0.025,
                        0.025,
                        0.012,
                    );
                part(
                    batch,
                    face(0.12, 0.045, 0.012, 0.008),
                    silver,
                    0,
                    0.43,
                    0.226,
                );
                bake(batch, group);
                group.scale.setScalar(0.86);
                return group;
            }
            const productTemplates = [headphones(), sneaker(), carryBag()];
            const productNames = ['STUDIO 01', 'COURT 02', 'CARRY 03'];
            const products = new T.Group();
            products.name = 'selected-product';
            scene.add(products);
            const selectedModels = productTemplates.map((template) => {
                const model = template.clone();
                products.add(model);
                return model;
            });

            // A merchant-owned storefront, with physical depth and a three-product catalog.
            block(graphite, 0, 0.18, 0.15, 8.15, 0.42, 4.5, 0.24);
            block(chassis, 0, 0.405, 0.15, 8.02, 0.07, 4.37, 0.21);
            block(dimGreen, 0, 0.27, 2.394, 6.9, 0.022, 0.012);
            const store = new T.Group();
            store.name = 'merchant-storefront';
            store.position.set(-0.45, 2.76, -1.08);
            scene.add(store);
            mesh(store, face(4.85, 2.92, 0.2, 0.16), alloy);
            mesh(store, face(4.77, 2.84, 0.16, 0.13), graphite, 0, 0, 0.05);
            mesh(store, face(4.58, 2.65, 0.014, 0.09), rubber, 0, 0, 0.14);
            const storeMap = inkMap(1024, 592, (ctx, w, h) => {
                ctx.fillStyle = '#0f1b17';
                ctx.fillRect(0, 0, w, h);
                ctx.fillStyle = '#e7ebdc';
                ctx.font = '600 35px sans-serif';
                ctx.fillText('STILL / STUDIO', 38, 53);
                ctx.font = '16px sans-serif';
                ctx.fillStyle = '#a8b7ac';
                ctx.fillText('SHOP     COLLECTIONS     ABOUT', 585, 49);
                ctx.strokeStyle = '#8fb8a1';
                ctx.lineWidth = 2;
                ctx.strokeRect(956, 29, 22, 23);
                ctx.beginPath();
                ctx.arc(967, 29, 7, Math.PI, TAU);
                ctx.stroke();
                ctx.strokeStyle = '#2a3d33';
                ctx.beginPath();
                ctx.moveTo(34, 78);
                ctx.lineTo(990, 78);
                ctx.stroke();
                ctx.font = '500 51px sans-serif';
                ctx.fillStyle = '#f0f1e7';
                ctx.fillText('Made for every day.', 37, 151);
                ctx.font = '17px sans-serif';
                ctx.fillStyle = '#a3b9aa';
                ctx.fillText(
                    'Considered objects. A collection that works together.',
                    39,
                    186,
                );
                const categories = ['AUDIO', 'FOOTWEAR', 'EVERYDAY'];
                for (let i = 0; i < 3; i++) {
                    const x = 35 + i * 325;
                    ctx.fillStyle = i === 1 ? '#293b32' : '#203329';
                    ctx.beginPath();
                    ctx.roundRect(x, 221, 305, 315, 13);
                    ctx.fill();
                    ctx.fillStyle = '#819b88';
                    ctx.font = '14px sans-serif';
                    ctx.fillText(categories[i], x + 17, 248);
                    ctx.fillStyle = '#e1e8dc';
                    ctx.font = '500 21px sans-serif';
                    ctx.fillText(productNames[i], x + 17, 494);
                    ctx.font = '15px sans-serif';
                    ctx.fillStyle = '#92baa1';
                    ctx.fillText('VIEW PRODUCT   →', x + 17, 521);
                }
                ctx.font = '13px sans-serif';
                ctx.fillStyle = '#839c8c';
                ctx.fillText(
                    'STOREFRONT  /  NO LIVE STORE CONNECTION',
                    37,
                    573,
                );
            });
            decal(store, storeMap, 0, 0, 0.154, 4.5, 2.6).name =
                'storefront-preview';
            block(chassis, -0.45, 1.03, -1.17, 0.28, 0.64, 0.24, 0.04);
            block(alloy, -0.45, 0.57, -0.98, 1.55, 0.11, 0.72, 0.09);
            const slots = [-1.9, -0.45, 1.0].map(
                (x) => new T.Vector3(x, 1.83, -0.72),
            );
            const catalogModels = productTemplates.map((template, i) => {
                const holder = new T.Group();
                holder.name = 'catalog-product-' + i;
                holder.position.copy(slots[i]);
                const model = template.clone();
                model.scale.multiplyScalar(0.8);
                holder.add(model);
                scene.add(holder);
                return holder;
            });
            const listingBars = new T.InstancedMesh(cube, green, 9);
            listingBars.name = 'catalog-readiness-bars';
            listingBars.instanceMatrix.setUsage(T.DynamicDrawUsage);
            listingBars.frustumCulled = false;
            scene.add(listingBars);
            const listingPanels = slots.map((slot, i) => {
                const group = new T.Group();
                group.name = 'listing-card-' + i;
                group.position.set(slot.x, 1.7, -0.705);
                scene.add(group);
                const edge = mesh(
                    group,
                    face(1.27, 1.14, 0.012, 0.065),
                    material(
                        new T.MeshBasicMaterial({
                            color: 0x07d6a0,
                            wireframe: false,
                            transparent: true,
                            opacity: 0.1,
                            depthWrite: false,
                        }),
                    ),
                    0,
                    0.48,
                    -0.08,
                );
                return { group, edge };
            });

            // Product intake, a compact automation core and a four-channel distribution board.
            cylinder(graphite, -3.0, 0.52, 1.1, 0.79, 0.16);
            cylinder(alloy, -3.0, 0.62, 1.1, 0.71, 0.045);
            cylinder(rubber, -3.0, 0.65, 1.1, 0.66, 0.035);
            const researchRing = mesh(
                scene,
                ring,
                green,
                -3,
                0.68,
                1.1,
                0.68,
                0.68,
                0.68,
                halfPi,
            );
            const scanMaterial = material(
                new T.MeshBasicMaterial({
                    color: 0x07d6a0,
                    transparent: true,
                    opacity: 0.45,
                    depthWrite: false,
                }),
            );
            const scanner = mesh(
                scene,
                ring,
                scanMaterial,
                -3,
                1.25,
                1.1,
                0.66,
                0.66,
                0.66,
                halfPi,
            );
            scanner.name = 'product-scan';
            decal(
                scene,
                surfaceText('PRODUCT INTAKE'),
                -3,
                0.57,
                1.9,
                1.2,
                0.15,
            );
            cylinder(graphite, -0.1, 0.55, 0.8, 0.68, 0.19);
            cylinder(alloy, -0.1, 0.67, 0.8, 0.57, 0.06);
            cylinder(rubber, -0.1, 0.71, 0.8, 0.48, 0.035);
            const core = mesh(
                scene,
                ring,
                green,
                -0.1,
                0.75,
                0.8,
                0.43,
                0.43,
                0.43,
                halfPi,
            );
            core.name = 'commerce-core';
            const coreDisc = mesh(
                scene,
                drum,
                lamp,
                -0.1,
                0.838,
                0.8,
                0.17,
                0.022,
                0.17,
            );
            block(chassis, -0.1, 0.76, 0.8, 0.45, 0.13, 0.45, 0.08);
            const corePins = new T.InstancedMesh(cube, alloy, 16);
            corePins.frustumCulled = false;
            scene.add(corePins);
            for (let i = 0; i < 16; i++) {
                const a = (i / 16) * TAU;
                fixture.position.set(
                    -0.1 + Math.cos(a) * 0.31,
                    0.77,
                    0.8 + Math.sin(a) * 0.31,
                );
                fixture.scale.set(0.07, 0.035, 0.035);
                fixture.rotation.set(0, -a, 0);
                fixture.updateMatrix();
                corePins.setMatrixAt(i, fixture.matrix);
            }
            corePins.instanceMatrix.needsUpdate = true;
            decal(
                scene,
                surfaceText('COMMERCE CORE', 256, 70),
                -0.1,
                0.51,
                1.5,
                1.03,
                0.18,
            );
            const channelBoard = new T.Group();
            channelBoard.name = 'channel-distribution';
            channelBoard.position.set(3, 2.72, -0.86);
            scene.add(channelBoard);
            mesh(channelBoard, face(1.72, 1.65, 0.1, 0.12), chassis);
            const channelsMap = inkMap(448, 420, (ctx, w, h) => {
                ctx.fillStyle = '#15231c';
                ctx.fillRect(0, 0, w, h);
                ctx.fillStyle = '#c6e0ce';
                ctx.font = '500 22px sans-serif';
                ctx.fillText('CHANNEL SYNC', 25, 38);
                const names = ['Online Store', 'Social', 'Marketplaces', 'POS'];
                for (let i = 0; i < 4; i++) {
                    const x = 21 + (i % 2) * 216,
                        y = 67 + Math.floor(i / 2) * 168;
                    ctx.fillStyle = '#243b2b';
                    ctx.beginPath();
                    ctx.roundRect(x, y, 190, 147, 12);
                    ctx.fill();
                    ctx.strokeStyle = '#8cb49b';
                    ctx.lineWidth = 3;
                    if (i === 0) {
                        ctx.strokeRect(x + 70, y + 28, 50, 40);
                        ctx.beginPath();
                        ctx.moveTo(x + 66, y + 27);
                        ctx.lineTo(x + 80, y + 12);
                        ctx.lineTo(x + 110, y + 12);
                        ctx.lineTo(x + 124, y + 27);
                        ctx.stroke();
                    }
                    if (i === 1) {
                        ctx.beginPath();
                        ctx.arc(x + 84, y + 35, 16, 0, TAU);
                        ctx.arc(x + 112, y + 51, 13, 0, TAU);
                        ctx.stroke();
                    }
                    if (i === 2) {
                        ctx.strokeRect(x + 67, y + 22, 56, 44);
                        ctx.beginPath();
                        ctx.moveTo(x + 67, y + 35);
                        ctx.lineTo(x + 123, y + 35);
                        ctx.stroke();
                    }
                    if (i === 3) {
                        ctx.strokeRect(x + 74, y + 16, 42, 52);
                        ctx.beginPath();
                        ctx.moveTo(x + 82, y + 35);
                        ctx.lineTo(x + 108, y + 35);
                        ctx.stroke();
                    }
                    ctx.fillStyle = '#c1d8c8';
                    ctx.font = '19px sans-serif';
                    ctx.textAlign = 'center';
                    ctx.fillText(names[i], x + 95, y + 101);
                    ctx.textAlign = 'left';
                }
                ctx.fillStyle = '#8ca997';
                ctx.font = '15px sans-serif';
                ctx.fillText('CONCEPT CHANNELS', 25, 399);
            });
            decal(channelBoard, channelsMap, 0, 0, 0.06, 1.61, 1.52);
            const channelLights = [];
            for (let i = 0; i < 4; i++) {
                const light = mesh(
                    channelBoard,
                    sphere,
                    green,
                    -0.41 + (i % 2) * 0.8,
                    0.12 - Math.floor(i / 2) * 0.62,
                    0.075,
                    0.035,
                    0.035,
                    0.014,
                );
                light.name = 'channel-sync-light-' + i;
                channelLights.push(light);
            }
            block(chassis, 3, 1.55, -0.9, 0.12, 0.75, 0.16, 0.04);

            // Inventory units slide into slots in front of the channel board.
            block(chassis, 3, 0.62, -0.6, 1.65, 0.16, 0.79, 0.09);
            const inventory = [];
            for (let i = 0; i < 3; i++) {
                const item = mesh(
                    scene,
                    panel(0.39, 0.42, 0.43, 0.035),
                    i === 1 ? ivory : inset,
                    2.48 + i * 0.51,
                    0.92,
                    -0.63,
                );
                item.name = 'stock-unit-' + i;
                inventory.push(item);
                block(
                    rubber,
                    2.48 + i * 0.51,
                    0.72,
                    -0.63,
                    0.43,
                    0.035,
                    0.47,
                    0.02,
                );
            }
            const inventoryStatus = mesh(
                scene,
                cube,
                lamp,
                3,
                0.62,
                -0.188,
                1.25,
                0.023,
                0.012,
            );

            // A merchant cart is separate from the compact fulfillment station.
            const basket = new T.Group();
            basket.name = 'checkout-bag';
            basket.position.set(1.37, 0.56, 0.92);
            scene.add(basket);
            const basketParts = new Map();
            part(
                basketParts,
                panel(1.05, 0.08, 0.76, 0.07),
                darkGreen,
                0,
                0.04,
                0,
            );
            part(
                basketParts,
                face(1.05, 0.62, 0.045, 0.055),
                darkGreen,
                0,
                0.36,
                0.36,
            );
            part(
                basketParts,
                face(1.05, 0.62, 0.045, 0.055),
                darkGreen,
                0,
                0.36,
                -0.36,
            );
            part(basketParts, cube, darkGreen, -0.5, 0.36, 0, 0.045, 0.62, 0.7);
            part(basketParts, cube, darkGreen, 0.5, 0.36, 0, 0.045, 0.62, 0.7);
            const bagHandle = geometry(
                new T.TorusGeometry(0.24, 0.018, 6, 24, Math.PI),
            );
            part(basketParts, bagHandle, alloy, 0, 0.65, 0.34);
            part(basketParts, bagHandle, alloy, 0, 0.65, -0.34);
            bake(basketParts, basket);
            const cartMap = inkMap(128, 128, (ctx, w, h) => {
                ctx.clearRect(0, 0, w, h);
                ctx.strokeStyle = '#bbdfcd';
                ctx.lineWidth = 5;
                ctx.strokeRect(31, 48, 66, 58);
                ctx.beginPath();
                ctx.arc(64, 47, 19, Math.PI, TAU);
                ctx.stroke();
            });
            mesh(
                basket,
                quad,
                material(
                    new T.MeshBasicMaterial({
                        map: cartMap,
                        transparent: true,
                        toneMapped: false,
                    }),
                ),
                0,
                0.37,
                0.386,
                0.3,
                0.3,
            );
            const order = new T.Group();
            order.name = 'checkout-confirmation';
            order.position.set(1.37, 1.65, 1.07);
            scene.add(order);
            mesh(order, face(1.42, 0.38, 0.026, 0.05), ceramic);
            decal(
                order,
                inkMap(360, 84, (ctx, w, h) => {
                    ctx.fillStyle = '#d7e4d7';
                    ctx.fillRect(0, 0, w, h);
                    ctx.fillStyle = '#1f4e39';
                    ctx.font = '600 22px sans-serif';
                    ctx.fillText('ORDER', 22, 36);
                    ctx.font = '15px sans-serif';
                    ctx.fillText('Confirmed · ready to process', 22, 63);
                }),
                0,
                0,
                0.02,
                1.35,
                0.31,
            );
            block(rubber, 2.92, 0.57, 1.3, 1.62, 0.2, 1.9, 0.09);
            for (const x of [2.12, 3.72])
                block(alloy, x, 0.68, 1.3, 0.065, 0.09, 1.9, 0.025);
            const rollerGeo = geometry(
                new T.CylinderGeometry(0.052, 0.052, 1.45, lean ? 10 : 16),
            );
            const rollers = new T.InstancedMesh(rollerGeo, chassis, 10);
            rollers.name = 'fulfillment-rollers';
            rollers.instanceMatrix.setUsage(T.DynamicDrawUsage);
            rollers.frustumCulled = false;
            scene.add(rollers);
            const parcel = new T.Group();
            parcel.name = 'fulfillment-parcel';
            scene.add(parcel);
            const parcelParts = new Map();
            part(
                parcelParts,
                panel(1.46, 0.055, 1.0, 0.035),
                carton,
                0,
                0.035,
                0,
            );
            part(parcelParts, cube, carton, -0.713, 0.69, 0, 0.035, 1.28, 1.0);
            part(parcelParts, cube, carton, 0.713, 0.69, 0, 0.035, 1.28, 1.0);
            part(parcelParts, cube, carton, 0, 0.69, -0.482, 1.46, 1.28, 0.035);
            part(parcelParts, cube, carton, 0, 0.69, 0.482, 1.46, 1.28, 0.035);
            bake(parcelParts, parcel);
            const lids = [];
            for (const sign of [-1, 1]) {
                const hinge = new T.Group();
                hinge.name = 'carton-flap-' + sign;
                hinge.position.set(sign * 0.73, 1.33, 0);
                parcel.add(hinge);
                mesh(
                    hinge,
                    cube,
                    carton,
                    -sign * 0.365,
                    0,
                    0,
                    0.73,
                    0.025,
                    1.0,
                );
                lids.push(hinge);
            }
            const labelMap = inkMap(256, 160, (ctx, w, h) => {
                ctx.fillStyle = '#e6eadf';
                ctx.fillRect(0, 0, w, h);
                ctx.fillStyle = '#233a2e';
                ctx.font = '600 20px sans-serif';
                ctx.fillText('STILL / STUDIO', 16, 29);
                ctx.font = '14px sans-serif';
                ctx.fillText('PACKED', 16, 53);
                for (let i = 0; i < 42; i++) {
                    ctx.fillRect(16 + i * 5, 75, i % 3 === 0 ? 3 : 1, 48);
                }
                ctx.font = '12px sans-serif';
                ctx.fillText('CONCEPT SHIPPING LABEL', 16, 145);
            });
            const shippingLabel = mesh(
                parcel,
                quad,
                material(
                    new T.MeshBasicMaterial({
                        map: labelMap,
                        toneMapped: false,
                        clippingPlanes: [cutoff],
                    }),
                ),
                0,
                1.349,
                0.03,
                0.68,
                0.43,
                1,
                -halfPi,
            );
            shippingLabel.name = 'shipping-label';

            // Customer lifecycle messages and a physical insight chart feed back to the core.
            const marketing = new T.Group();
            marketing.name = 'customer-engagement';
            marketing.position.set(-1.5, 1.08, 1.06);
            scene.add(marketing);
            mesh(marketing, face(1.32, 1.08, 0.09, 0.1), chassis);
            const messageMaps = [
                'WORKFLOW READY',
                'ORDER CONFIRMED',
                'SHIPMENT UPDATE',
                'THANK YOU',
            ].map((text, i) =>
                inkMap(384, 208, (ctx, w, h) => {
                    ctx.fillStyle = '#13221b';
                    ctx.fillRect(0, 0, w, h);
                    ctx.strokeStyle = '#9fceb0';
                    ctx.lineWidth = 4;
                    ctx.strokeRect(147, 25, 90, 62);
                    ctx.beginPath();
                    ctx.moveTo(147, 25);
                    ctx.lineTo(192, 62);
                    ctx.lineTo(237, 25);
                    ctx.stroke();
                    ctx.fillStyle = '#c8dfcb';
                    ctx.font = '500 24px sans-serif';
                    ctx.textAlign = 'center';
                    ctx.fillText(text, w / 2, 133);
                    ctx.font = '17px sans-serif';
                    ctx.fillStyle = '#88a995';
                    ctx.fillText(
                        i === 3 ? 'Follow-up prepared' : 'notification',
                        w / 2,
                        169,
                    );
                }),
            );
            const messageMaterial = material(
                new T.MeshBasicMaterial({
                    map: messageMaps[0],
                    toneMapped: false,
                }),
            );
            const message = mesh(
                marketing,
                quad,
                messageMaterial,
                0,
                0.2,
                0.055,
                1.2,
                0.65,
            );
            message.name = 'customer-message';
            const insightBars = new T.InstancedMesh(cube, green, 7);
            insightBars.name = 'analytics-bars';
            insightBars.frustumCulled = false;
            scene.add(insightBars);
            const notifyLight = mesh(
                marketing,
                sphere,
                green,
                0.51,
                0.44,
                0.07,
                0.026,
                0.026,
                0.014,
            );
            block(chassis, -1.5, 0.53, 1.03, 0.36, 0.16, 0.4, 0.045);

            // Restrained physical data paths and instanced pulses, with no DOM layout reads per frame.
            const paths = [
                [
                    new T.Vector3(-3, 0.46, 1.1),
                    new T.Vector3(-2.3, 0.46, 0.28),
                    new T.Vector3(-0.1, 0.46, 0.8),
                ],
                [
                    new T.Vector3(-0.1, 0.46, 0.8),
                    new T.Vector3(0.45, 0.46, -0.15),
                    new T.Vector3(3, 0.46, -0.6),
                ],
                [
                    new T.Vector3(-0.1, 0.46, 0.8),
                    new T.Vector3(0.9, 0.46, 1.64),
                    new T.Vector3(2.92, 0.46, 1.3),
                ],
                [
                    new T.Vector3(-1.5, 0.46, 1.06),
                    new T.Vector3(-0.8, 0.46, 1.72),
                    new T.Vector3(-0.1, 0.46, 0.8),
                ],
            ].map((points) => new T.CatmullRomCurve3(points));
            const channelRoutes = [];
            for (let i = 0; i < 4; i++)
                channelRoutes.push(
                    new T.CatmullRomCurve3([
                        new T.Vector3(-0.1, 0.82, 0.8),
                        new T.Vector3(2.16, 0.9, -0.35),
                        new T.Vector3(
                            3 - 0.41 + (i % 2) * 0.8,
                            2.84 - Math.floor(i / 2) * 0.62,
                            -0.78,
                        ),
                    ]),
                );
            for (const path of paths)
                part(
                    body,
                    geometry(new T.TubeGeometry(path, 24, 0.009, 4, false)),
                    dimGreen,
                    0,
                    0,
                    0,
                );
            const pulsePaths = [...paths, ...channelRoutes];
            const pulses = new T.InstancedMesh(
                sphere,
                green,
                pulsePaths.length * 2,
            );
            pulses.name = 'sync-data-pulses';
            pulses.instanceMatrix.setUsage(T.DynamicDrawUsage);
            pulses.frustumCulled = false;
            scene.add(pulses);
            const position = new T.Vector3();
            const shadowMap = inkMap(128, 128, (ctx, w, h) => {
                const g = ctx.createRadialGradient(
                    w / 2,
                    h / 2,
                    2,
                    w / 2,
                    h / 2,
                    w * 0.49,
                );
                g.addColorStop(0, 'rgba(0,0,0,.65)');
                g.addColorStop(0.55, 'rgba(0,0,0,.26)');
                g.addColorStop(1, 'rgba(0,0,0,0)');
                ctx.fillStyle = g;
                ctx.fillRect(0, 0, w, h);
            });
            const shadowMaterial = material(
                new T.MeshBasicMaterial({
                    map: shadowMap,
                    transparent: true,
                    depthWrite: false,
                    toneMapped: false,
                }),
            );
            mesh(
                scene,
                quad,
                shadowMaterial,
                -0.25,
                0.451,
                -0.8,
                6.25,
                1.8,
                1,
                -halfPi,
            );
            const productShadow = mesh(
                scene,
                quad,
                shadowMaterial,
                -3,
                0.674,
                1.1,
                1.5,
                1.1,
                1,
                -halfPi,
            );
            bake(body, scene);

            const signals = { products: 0, channels: 0, orders: 0, growth: 0 };
            const workflow = {
                products: { progress: 0, message: '' },
                channels: { progress: 0, message: '' },
                orders: { progress: 0, message: '' },
                growth: { progress: 0, message: '' },
                stage: '',
                completed: 0,
                sku: 0,
            };
            const analytics = new Float32Array(16);
            const milestones = [
                [0.12, 'Product analyzed'],
                [0.24, 'Listing optimized'],
                [0.33, 'Storefront updated'],
                [0.43, 'Stock synced'],
                [0.55, 'All channels synced'],
                [0.65, 'New order'],
                [0.81, 'Fulfillment ready'],
                [0.91, 'Customer notified'],
                [0.97, 'Insights updated'],
                [1, 'Next product queued'],
            ];
            const progress = (p, a, b) =>
                Math.max(0, Math.min(1, (p - a) / (b - a)));
            const gate = (p, a, b) =>
                step(a, a + 0.018, p) * (1 - step(b - 0.018, b, p));
            const intake = new T.Vector3(-3, 0.685, 1.1),
                checkout = new T.Vector3(1.37, 0.72, 0.92),
                packing = new T.Vector3(2.92, 0.745, 0.95);
            const productPosition = new T.Vector3();
            let lastMessage = -1;
            function animate(time) {
                const cycle = time / 30,
                    p = cycle % 1,
                    sku = Math.floor(cycle) % 3;
                const atStore = step(0.205, 0.325, p),
                    atCheckout = step(0.55, 0.625, p),
                    atPacking = step(0.65, 0.735, p);
                const dispatch = step(0.795, 0.855, p),
                    lower = step(0.865, 0.915, p),
                    renew = step(0.967, 1, p);
                productPosition
                    .copy(intake)
                    .lerp(slots[sku], atStore)
                    .lerp(checkout, atCheckout)
                    .lerp(packing, atPacking);
                productPosition.y -=
                    2.6 * (1 - step(0, 0.065, p)) + 2.6 * lower;
                productPosition.z += 1.1 * dispatch;
                products.position.copy(productPosition);
                products.scale.setScalar(
                    0.86 - 0.06 * atStore + 0.06 * atPacking,
                );
                products.rotation.y =
                    0.08 + Math.sin(time * 0.62) * 0.1 * gate(p, 0.065, 0.205);
                fixture.rotation.set(0, 0, 0);
                for (let i = 0; i < 3; i++) {
                    selectedModels[i].visible = i === sku;
                    // A preview stays in the catalog after the physical item is checked out.
                    // Fade the next selected preview out during intake, never swap visible geometry.
                    const s =
                        i === sku
                            ? 1 - step(0, 0.055, p) + step(0.66, 0.72, p)
                            : 1;
                    catalogModels[i].scale.setScalar(Math.max(0.001, s));
                    catalogModels[i].visible = s > 0.001;
                    const ready =
                        i === sku ? progress(p, 0.12, 0.24) * (1 - renew) : 1;
                    const panel = listingPanels[i];
                    panel.edge.material.opacity =
                        i === sku ? 0.05 + 0.15 * gate(p, 0.12, 0.35) : 0.025;
                    for (let j = 0; j < 3; j++) {
                        const length =
                            (0.94 - j * 0.18) *
                            step(j * 0.24, Math.min(1, 0.48 + j * 0.24), ready);
                        fixture.position.set(
                            slots[i].x - 0.52 + length / 2,
                            1.68 - j * 0.075,
                            -0.695,
                        );
                        fixture.scale.set(
                            Math.max(0.001, length),
                            0.022,
                            0.012,
                        );
                        fixture.updateMatrix();
                        listingBars.setMatrixAt(i * 3 + j, fixture.matrix);
                    }
                }
                listingBars.instanceMatrix.needsUpdate = true;
                scanner.visible = p < 0.12;
                scanner.position.y =
                    0.84 + (0.5 + 0.5 * Math.sin(time * 3.2)) * 0.95;
                scanMaterial.opacity = 0.52 * gate(p, 0, 0.13);
                researchRing.scale.setScalar(
                    0.68 + 0.012 * Math.sin(time * 2.2) * gate(p, 0, 0.2),
                );
                const syncing = gate(p, 0.33, 0.55);
                for (let i = 0; i < 3; i++) {
                    const s =
                        step(0.335 + i * 0.023, 0.395 + i * 0.016, p) *
                        (1 - renew);
                    inventory[i].position.set(
                        2.48 + i * 0.51,
                        0.755 + 0.21 * (0.18 + 0.82 * s),
                        -1.3 + 0.67 * s,
                    );
                    inventory[i].scale.setScalar(0.18 + 0.82 * s);
                }
                for (let i = 0; i < 4; i++) {
                    const s =
                        step(0.435 + i * 0.023, 0.477 + i * 0.023, p) *
                        (1 - renew);
                    channelLights[i].scale.set(
                        0.018 + 0.023 * s,
                        0.018 + 0.023 * s,
                        0.014,
                    );
                }
                inventoryStatus.scale.x =
                    0.3 + 0.95 * (step(0.33, 0.43, p) * (1 - renew));
                lamp.emissiveIntensity =
                    0.45 +
                    0.4 * syncing +
                    0.2 * Math.sin(time * 3) * gate(p, 0.91, 0.98);
                core.scale.setScalar(0.43 + 0.018 * Math.sin(time * 2.4));
                coreDisc.scale.y = 0.022 + 0.01 * syncing;
                basket.rotation.z =
                    0.025 * Math.sin(time * 5) * gate(p, 0.6, 0.65);
                const orderIn = step(0.615, 0.645, p),
                    orderOut = 1 - step(0.78, 0.82, p);
                order.scale.setScalar(Math.max(0.001, orderIn * orderOut));
                order.position.y = 1.82 + 0.1 * (1 - orderIn);
                const boxRise = step(0.727, 0.755, p);
                parcel.position.set(
                    2.92,
                    0.745 - 2.8 * (1 - boxRise) - 2.8 * lower,
                    0.95 + 1.1 * dispatch,
                );
                const closed = step(0.76, 0.794, p);
                lids[0].rotation.z = 1.95 * (1 - closed);
                lids[1].rotation.z = -1.95 * (1 - closed);
                shippingLabel.visible = p > 0.787;
                shippingLabel.scale.x = 0.68 * step(0.787, 0.803, p);
                for (let i = 0; i < 10; i++) {
                    fixture.position.set(2.92, 0.68, 0.47 + i * 0.18);
                    fixture.rotation.set(time * 2.1, 0, halfPi);
                    fixture.scale.set(1, 1, 1);
                    fixture.updateMatrix();
                    rollers.setMatrixAt(i, fixture.matrix);
                }
                rollers.instanceMatrix.needsUpdate = true;
                productShadow.position.set(
                    productPosition.x,
                    atPacking > 0.5 ? 0.727 : 0.675,
                    productPosition.z,
                );
                productShadow.visible = p < 0.205 || (p > 0.72 && p < 0.92);
                productShadow.scale.set(
                    1.5 * (1 - lower),
                    1.1 * (1 - lower),
                    1,
                );

                const messageIndex =
                    p < 0.81 ? 0 : p < 0.847 ? 1 : p < 0.886 ? 2 : 3;
                if (messageIndex !== lastMessage) {
                    messageMaterial.map = messageMaps[messageIndex];
                    lastMessage = messageIndex;
                }
                const notify = gate(p, 0.81, 0.915);
                const messagePulse =
                    notify * (0.96 + 0.04 * Math.sin(time * 4));
                const messageScale =
                    (0.96 + 0.04 * messagePulse) *
                    step(0, 0.025, p) *
                    (1 - renew);
                message.scale.set(1.2 * messageScale, 0.65 * messageScale, 1);
                notifyLight.scale.setScalar(0.026 + 0.013 * notify);
                fixture.rotation.set(0, 0, 0);
                for (let i = 0; i < 7; i++) {
                    const h =
                        0.045 +
                        (i * 0.018 +
                            0.11 *
                                step(0.91 + i * 0.005, 0.945 + i * 0.004, p)) *
                            (1 - renew);
                    fixture.position.set(-1.98 + i * 0.16, 0.6 + h / 2, 1.125);
                    fixture.scale.set(0.08, h, 0.018);
                    fixture.updateMatrix();
                    insightBars.setMatrixAt(i, fixture.matrix);
                }
                insightBars.instanceMatrix.needsUpdate = true;
                signals.products = gate(p, 0, 0.33);
                signals.channels = syncing;
                signals.orders = gate(p, 0.55, 0.865);
                signals.growth = gate(p, 0.81, 0.98);
                const amounts = [
                    signals.products,
                    signals.channels,
                    signals.orders,
                    signals.growth,
                ];
                for (let i = 0; i < pulsePaths.length * 2; i++) {
                    const pathIndex = Math.floor(i / 2),
                        path = pulsePaths[pathIndex];
                    const phase =
                        (time * 0.35 + (i % 2) * 0.5 + pathIndex * 0.11) % 1;
                    const t = i % 2 ? 1 - phase : phase;
                    path.getPointAt(t, position);
                    fixture.position.copy(position);
                    const intensity =
                        pathIndex < 4
                            ? amounts[pathIndex]
                            : gate(p, 0.43, 0.56);
                    fixture.scale.setScalar(
                        0.036 *
                            intensity *
                            step(0, 0.06, phase) *
                            (1 - step(0.94, 1, phase)),
                    );
                    fixture.updateMatrix();
                    pulses.setMatrixAt(i, fixture.matrix);
                }
                pulses.instanceMatrix.needsUpdate = true;
                workflow.products.progress = progress(p, 0, 0.33);
                workflow.products.message =
                    p < 0.12
                        ? 'Analyzing product'
                        : p < 0.24
                          ? 'Optimizing listing'
                          : p < 0.33
                            ? 'Publishing'
                            : 'Catalog ready';
                workflow.channels.progress = progress(p, 0.33, 0.55);
                workflow.channels.message =
                    p < 0.33
                        ? 'Catalog pending'
                        : p < 0.43
                          ? 'Syncing stock'
                          : p < 0.55
                            ? 'Syncing channels'
                            : '4 channels synced';
                workflow.orders.progress = progress(p, 0.55, 0.865);
                workflow.orders.message =
                    p < 0.55
                        ? 'Awaiting checkout'
                        : p < 0.65
                          ? 'checkout'
                          : p < 0.76
                            ? 'Packing order'
                            : p < 0.81
                              ? 'Label prepared'
                              : p < 0.865
                                ? 'Order dispatched'
                                : 'Fulfillment ready';
                workflow.growth.progress = progress(p, 0.81, 0.97);
                workflow.growth.message =
                    p < 0.81
                        ? 'Workflow ready'
                        : p < 0.847
                          ? 'Order message'
                          : p < 0.886
                            ? 'Shipment update'
                            : p < 0.91
                              ? 'Follow-up ready'
                              : 'Updating insights';
                workflow.sku = sku;
                workflow.completed = Math.floor(cycle) + (p >= 0.81 ? 1 : 0);
                for (const [end, title] of milestones)
                    if (p < end) {
                        workflow.stage = title;
                        break;
                    }
                const oldest = Math.floor(Math.max(0, (time - 60) / 30));
                for (let i = 0; i < analytics.length; i++) {
                    const historical =
                        Math.max(0, time - (analytics.length - 1 - i) * 4) / 30;
                    const completions =
                        Math.floor(historical) +
                        step(0.79, 0.83, historical % 1);
                    analytics[i] =
                        18 -
                        Math.min(3, Math.max(0, completions - oldest)) * 4.5;
                }
            }

            // Fit the actual world-space envelope at every permitted parallax extreme.
            const target = new T.Vector3(0, 2.05, 0.05),
                bounds = [];
            function corners(x0, x1, y0, y1, z0, z1) {
                for (const x of [x0, x1])
                    for (const y of [y0, y1])
                        for (const z of [z0, z1])
                            bounds.push(new T.Vector3(x, y, z).sub(target));
            }
            corners(-4.13, 4.13, -0.05, 0.46, -2.15, 2.46);
            corners(-2.93, 2.03, 0.55, 4.25, -1.23, -0.63);
            corners(-3.82, -2.2, 0.44, 2.08, 0.29, 1.91);
            corners(2.06, 3.92, 0.44, 3.6, -1.39, 2.48);
            corners(-2.23, 2.13, 0.44, 2.1, -0.8, 1.88);
            const axis = new T.Vector3(),
                right = new T.Vector3(),
                up = new T.Vector3(),
                worldUp = new T.Vector3(0, 1, 0);
            let distance = 16;
            function pose(px, py) {
                const a = 0.24 + px * 0.035,
                    e = 0.3 + py * 0.022;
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
                products: new T.Vector3(-2.6, 3.95, -1),
                channels: new T.Vector3(3, 3.55, -0.8),
                growth: new T.Vector3(-1.5, 0.6, 1.15),
                orders: new T.Vector3(3, 0.5, 2.24),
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
                            'Commerce scene shader compilation failed',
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
     SECTION 2: WHAT IS SHOPIFY AUTOMATION
====================================================================== -->
<section class="sh-what-section section-padding" id="process">
    <div class="sh-what-section__bg"></div>
    <div class="container-custom sh-what-section__inner">
        <div class="sh-what-content">
            <span class="sh-what-content__eyebrow">The System</span>
            <h2 class="sh-what-content__title">What is <span>Shopify Automation</span>?</h2>
            <p class="sh-what-content__desc">
                Shopify Automation uses advanced AI and proprietary software to manage every aspect of your Shopify store—from
                product research and listing optimization to inventory management, order fulfillment, and multi-channel sync.
            </p>
            <p class="sh-what-content__desc">
                We replace manual, error-prone tasks with a 24/7 autonomous engine that works tirelessly to grow your sales
                while you focus on building your brand.
            </p>
        </div>
        <div class="sh-what-visual">
            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=1000" alt="Shopify Automation Dashboard">
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 3: WHY CHOOSE US (Font Awesome Icons Replaced)
====================================================================== -->
<section class="sh-why-section section-padding" id="why">
    <div class="sh-why-section__bg"></div>
    <div class="container-custom">
        <div class="sh-why-header">
            <span class="sh-why-header__eyebrow">The Wolf Advantage</span>
            <h2 class="sh-why-header__title">Why Choose <span>Our Automation</span></h2>
        </div>
        <div class="sh-why-grid">
            <div class="sh-why-card">
                <span class="sh-why-card__icon"><i class="fa-brands fa-shopify"></i></span>
                <h3 class="sh-why-card__title">AI-Powered Intelligence</h3>
                <p class="sh-why-card__desc">Our algorithms analyze market data in real-time to adjust pricing, optimize PPC, and improve listing rankings.</p>
            </div>
            <div class="sh-why-card">
                <span class="sh-why-card__icon"><i class="fa-solid fa-shield-halved"></i></span>
                <h3 class="sh-why-card__title">Hands-Off Management</h3>
                <p class="sh-why-card__desc">We handle the daily operations—order processing, inventory alerts, customer support—so you can focus on growth.</p>
            </div>
            <div class="sh-why-card">
                <span class="sh-why-card__icon"><i class="fa-solid fa-chart-line"></i></span>
                <h3 class="sh-why-card__title">Proven Scalable Results</h3>
                <p class="sh-why-card__desc">From $0 to 6-figure months, our system is built to scale alongside your business, no matter how big you get.</p>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 4: SHOPIFY GROWTH PROCESS (Redesigned Zig-Zag Layout)
====================================================================== -->
<section class="sh-process-section section-padding" id="process-flow">
    <div class="sh-process-section__bg"></div>
    <div class="container-custom">
        <div class="sh-process-header">
            <span class="sh-process-header__eyebrow">The Blueprint</span>
            <h2 class="sh-process-header__title">Your <span>Growth Process</span></h2>
        </div>
        
        <div class="sh-process-timeline">
            <!-- Step 1 -->
            <div class="sh-process-step">
                <div class="sh-process-step__card">
                    <span class="sh-process-step__badge">01</span>
                    <div class="sh-process-step__text-wrapper">
                        <h3 class="sh-process-step__title">Strategy & Product Research</h3>
                        <p class="sh-process-step__desc">We analyze your current catalog and use AI to identify high-margin opportunities and untapped niches.</p>
                    </div>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="sh-process-step">
                <div class="sh-process-step__card">
                    <span class="sh-process-step__badge">02</span>
                    <div class="sh-process-step__text-wrapper">
                        <h3 class="sh-process-step__title">Store & Listing Optimization</h3>
                        <p class="sh-process-step__desc">We optimize your product listings with premium imagery, SEO-rich keywords, and persuasive copywriting.</p>
                    </div>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="sh-process-step">
                <div class="sh-process-step__card">
                    <span class="sh-process-step__badge">03</span>
                    <div class="sh-process-step__text-wrapper">
                        <h3 class="sh-process-step__title">Automation Engine Deployment</h3>
                        <p class="sh-process-step__desc">Our core automation system is integrated, handling your pricing, advertising, inventory, and order fulfillment.</p>
                    </div>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="sh-process-step">
                <div class="sh-process-step__card">
                    <span class="sh-process-step__badge">04</span>
                    <div class="sh-process-step__text-wrapper">
                        <h3 class="sh-process-step__title">Ongoing Optimization & Scaling</h3>
                        <p class="sh-process-step__desc">We continuously A/B test, adjust PPC campaigns, and refine strategies to ensure maximum ROI and market share.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 5: WHAT WE AUTOMATE (Font Awesome Icons Replaced)
====================================================================== -->
<section class="sh-features-section section-padding" id="features">
    <div class="sh-features-section__bg"></div>
    <div class="container-custom">
        <div class="sh-features-header">
            <span class="sh-features-header__eyebrow">The Stack</span>
            <h2 class="sh-features-header__title">What We <span>Automate</span></h2>
        </div>
        <div class="sh-features-grid">
            <div class="sh-feature-card">
                <span class="sh-feature-card__icon"><i class="fa-solid fa-box-open"></i></span>
                <h3 class="sh-feature-card__title">Product Research</h3>
                <p class="sh-feature-card__desc">AI-driven analysis to uncover winning products with high demand and low competition.</p>
            </div>
            <div class="sh-feature-card">
                <span class="sh-feature-card__icon"><i class="fa-solid fa-pen-to-square"></i></span>
                <h3 class="sh-feature-card__title">Listing Optimization</h3>
                <p class="sh-feature-card__desc">Automatic keyword integration, high-conversion copy, and image optimization for top rankings.</p>
            </div>
            <div class="sh-feature-card">
                <span class="sh-feature-card__icon"><i class="fa-solid fa-warehouse"></i></span>
                <h3 class="sh-feature-card__title">Inventory Management</h3>
                <p class="sh-feature-card__desc">Real-time stock tracking, automated reorder alerts, and supply chain synchronization.</p>
            </div>
            <div class="sh-feature-card">
                <span class="sh-feature-card__icon"><i class="fa-solid fa-store"></i></span>
                <h3 class="sh-feature-card__title">Multi-Channel Sync</h3>
                <p class="sh-feature-card__desc">Seamless integration with social media, marketplaces, and POS systems for unified sales management.</p>
            </div>
            <div class="sh-feature-card">
                <span class="sh-feature-card__icon"><i class="fa-solid fa-truck-fast"></i></span>
                <h3 class="sh-feature-card__title">Order Fulfillment</h3>
                <p class="sh-feature-card__desc">Seamless integration with fulfillment systems to automate shipping and tracking updates.</p>
            </div>
            <div class="sh-feature-card">
                <span class="sh-feature-card__icon"><i class="fa-regular fa-comments"></i></span>
                <h3 class="sh-feature-card__title">Customer Support</h3>
                <p class="sh-feature-card__desc">Automated response systems for common inquiries, ensuring 24/7 buyer satisfaction.</p>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 6: AI DASHBOARD
====================================================================== -->
<section class="sh-dashboard-section" id="dashboard">
    <div class="sh-dashboard-section__bg"></div>
    <div class="container-custom">
        <div class="sh-dashboard-header">
            <span class="sh-dashboard-header__eyebrow">Live Intelligence</span>
            <h2 class="sh-dashboard-header__title">The <span>AI Command Center</span></h2>
        </div>

        <div class="sh-dashboard-mockup">
            <div class="sh-dashboard-mockup__header">
                <div class="sh-dashboard-mockup__title">Shopify Automation Hub</div>
                <div class="sh-dashboard-mockup__status">System Active</div>
            </div>
            <div class="sh-dashboard-grid">
                <div class="sh-dash-widget">
                    <span class="sh-dash-widget__label">Revenue</span>
                    <span class="sh-dash-widget__value">$42,580</span>
                    <span class="sh-dash-widget__change">+12.5% vs last month</span>
                    <div class="sh-dash-widget__graph">
                        <span style="height: 15px;"></span><span style="height: 22px;"></span><span style="height: 18px;"></span><span style="height: 30px;"></span><span style="height: 25px;"></span>
                    </div>
                </div>
                <div class="sh-dash-widget">
                    <span class="sh-dash-widget__label">Orders</span>
                    <span class="sh-dash-widget__value">1,284</span>
                    <span class="sh-dash-widget__change">+8.2% vs last month</span>
                    <div class="sh-dash-widget__graph">
                        <span style="height: 12px;"></span><span style="height: 18px;"></span><span style="height: 24px;"></span><span style="height: 15px;"></span><span style="height: 28px;"></span>
                    </div>
                </div>
                <div class="sh-dash-widget">
                    <span class="sh-dash-widget__label">Conversion Rate</span>
                    <span class="sh-dash-widget__value">9.8%</span>
                    <span class="sh-dash-widget__change">+1.4% vs last month</span>
                    <div class="sh-dash-widget__graph">
                        <span style="height: 10px;"></span><span style="height: 14px;"></span><span style="height: 20px;"></span><span style="height: 16px;"></span><span style="height: 22px;"></span>
                    </div>
                </div>
                <div class="sh-dash-widget">
                    <span class="sh-dash-widget__label">Inventory Health</span>
                    <span class="sh-dash-widget__value">92%</span>
                    <span class="sh-dash-widget__change">Optimal</span>
                    <div class="sh-dash-widget__graph">
                        <span style="height: 18px;"></span><span style="height: 24px;"></span><span style="height: 20px;"></span><span style="height: 28px;"></span><span style="height: 22px;"></span>
                    </div>
                </div>
                <div class="sh-dash-widget">
                    <span class="sh-dash-widget__label">ACOS (PPC)</span>
                    <span class="sh-dash-widget__value">14.2%</span>
                    <span class="sh-dash-widget__change">-2.1% vs last month</span>
                    <div class="sh-dash-widget__graph">
                        <span style="height: 8px;"></span><span style="height: 12px;"></span><span style="height: 16px;"></span><span style="height: 10px;"></span><span style="height: 6px;"></span>
                    </div>
                </div>
                <div class="sh-dash-widget">
                    <span class="sh-dash-widget__label">Active Listings</span>
                    <span class="sh-dash-widget__value">2,450</span>
                    <span class="sh-dash-widget__change">+45 New this week</span>
                    <div class="sh-dash-widget__graph">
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
<section class="sh-trust-section" id="trust">
    <div class="sh-trust-section__bg"></div>
    <div class="container-custom">
        <div class="sh-trust-stats">
            <div class="sh-trust-stat">
                <span class="sh-trust-stat__number"><span class="counter" data-target="500">0</span>+</span>
                <span class="sh-trust-stat__label">Brands Automated</span>
            </div>
            <div class="sh-trust-stat">
                <span class="sh-trust-stat__number">$<span class="counter" data-target="100">0</span>M+</span>
                <span class="sh-trust-stat__label">Revenue Managed</span>
            </div>
            <div class="sh-trust-stat">
                <span class="sh-trust-stat__number"><span class="counter" data-target="98">0</span>%</span>
                <span class="sh-trust-stat__label">Operational Efficiency</span>
            </div>
            <div class="sh-trust-stat">
                <span class="sh-trust-stat__number"><span class="counter" data-target="4.8">0</span>x</span>
                <span class="sh-trust-stat__label">Average ROI Growth</span>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 8: CLIENT SUCCESS STORIES
====================================================================== -->
<section class="sh-testimonials-section section-padding" id="testimonials">
    <div class="sh-testimonials-section__bg"></div>
    <div class="container-custom">
        <div class="sh-testimonials-header">
            <span class="sh-testimonials-header__eyebrow">Success Stories</span>
            <h2 class="sh-testimonials-header__title">What Our <span>Clients Say</span></h2>
        </div>
        <div class="sh-testimonials-grid">
            <div class="sh-testimonial-card">
                <div class="sh-testimonial-card__stars">★★★★★</div>
                <div class="sh-testimonial-card__quote">“Wolf Commerce transformed our Shopify business. Sales tripled in 3 months. The automation is next-level.”</div>
                <div class="sh-testimonial-card__author">
                    <div class="sh-testimonial-card__avatar">JD</div>
                    <div>
                        <span class="sh-testimonial-card__name">James D.</span>
                        <span class="sh-testimonial-card__role">Founder, NutriBrand</span>
                    </div>
                </div>
            </div>
            <div class="sh-testimonial-card">
                <div class="sh-testimonial-card__stars">★★★★★</div>
                <div class="sh-testimonial-card__quote">“The AI-driven ad optimization alone saved us 30% on ad spend while doubling conversions. Worth every penny.”</div>
                <div class="sh-testimonial-card__author">
                    <div class="sh-testimonial-card__avatar">MT</div>
                    <div>
                        <span class="sh-testimonial-card__name">Marcus T.</span>
                        <span class="sh-testimonial-card__role">CMO, FitFuel</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 9: FAQ
====================================================================== -->
<section class="sh-faq-section" id="faq">
    <div class="sh-faq-section__bg"></div>
    <div class="container-custom sh-faq-inner">
        <div class="sh-faq-header">
            <span class="sh-faq-header__eyebrow">Questions</span>
            <h2 class="sh-faq-header__title">Frequently Asked <span>Questions</span></h2>
        </div>
        <div class="sh-faq-list">
            <div class="sh-faq-item active">
                <div class="sh-faq-question">What exactly does Shopify Automation include? <span class="icon">+</span></div>
                <div class="sh-faq-answer">
                    <p>It includes full-spectrum management: product research, listing optimization, inventory sync, order fulfillment, multi-channel sync, and 24/7 account monitoring.</p>
                </div>
            </div>
            <div class="sh-faq-item">
                <div class="sh-faq-question">How long does setup take? <span class="icon">+</span></div>
                <div class="sh-faq-answer">
                    <p>Most stores are fully onboarded and automated within 2-4 weeks, depending on the size of your catalog.</p>
                </div>
            </div>
            <div class="sh-faq-item">
                <div class="sh-faq-question">Do I own my store and data? <span class="icon">+</span></div>
                <div class="sh-faq-answer">
                    <p>Absolutely. You retain full ownership. We simply provide the automation infrastructure and strategic support.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 10: FINAL CTA
====================================================================== -->
<section class="sh-cta-section" id="cta">
    <div class="sh-cta-section__bg"></div>
    <div class="container-custom sh-cta-inner">
        <h2 class="sh-cta-title">Ready to Dominate <br><span>Your Shopify Store?</span></h2>
        <p class="sh-cta-desc">Join the brands that have already harnessed the power of autonomous Shopify automation. Let's build your unfair advantage.</p>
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
    gsap.to('.sh-hero__content', {
        opacity: 1,
        y: 0,
        duration: 1,
        ease: 'power3.out'
    });
    gsap.to('.sh-hero__visual', {
        opacity: 1,
        x: 0,
        duration: 1,
        delay: 0.2,
        ease: 'power3.out'
    });

    // 2. Section 2: What is Automation
    gsap.to('.sh-what-content', {
        scrollTrigger: {
            trigger: '.sh-what-content',
            start: 'top 80%'
        },
        opacity: 1,
        x: 0,
        duration: 0.8,
        ease: 'power2.out'
    });
    gsap.to('.sh-what-visual', {
        scrollTrigger: {
            trigger: '.sh-what-visual',
            start: 'top 80%'
        },
        opacity: 1,
        x: 0,
        duration: 0.8,
        delay: 0.1,
        ease: 'power2.out'
    });

    // 3. Section 3: Why Choose Us & Section 5: Features
    gsap.utils.toArray('.sh-why-header, .sh-features-header, .sh-process-header').forEach(el => {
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

    gsap.utils.toArray('.sh-why-card, .sh-feature-card').forEach((card, i) => {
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
    gsap.utils.toArray('.sh-process-step').forEach((step, i) => {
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
    gsap.to('.sh-dashboard-header', {
        scrollTrigger: {
            trigger: '.sh-dashboard-header',
            start: 'top 80%'
        },
        opacity: 1,
        y: 0,
        duration: 0.8,
        ease: 'power3.out'
    });
    gsap.to('.sh-dashboard-mockup', {
        scrollTrigger: {
            trigger: '.sh-dashboard-mockup',
            start: 'top 80%'
        },
        opacity: 1,
        y: 0,
        duration: 1,
        delay: 0.2,
        ease: 'power3.out'
    });

    // 6. Section 7: Trust Stats Counters
    gsap.utils.toArray('.sh-trust-stat').forEach((stat, i) => {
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
    gsap.utils.toArray('.sh-testimonial-card').forEach((card, i) => {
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
    gsap.to('.sh-faq-header', {
        scrollTrigger: {
            trigger: '.sh-faq-header',
            start: 'top 80%'
        },
        opacity: 1,
        y: 0,
        duration: 0.8,
        ease: 'power3.out'
    });
    document.querySelectorAll('.sh-faq-question').forEach(question => {
        question.addEventListener('click', function() {
            const item = this.parentElement;
            const isActive = item.classList.contains('active');
            document.querySelectorAll('.sh-faq-item').forEach(i => i.classList.remove('active'));
            if (!isActive) item.classList.add('active');
        });
    });

    // 9. Section 10: Final CTA
    gsap.to('.sh-cta-inner', {
        scrollTrigger: {
            trigger: '.sh-cta-inner',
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