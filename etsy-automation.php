<?php $wolfSeoPage = 'etsy-automation.php';
include __DIR__ . '/header.php'; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- =====================================================================
     PAGE SPECIFIC CSS (Only for Etsy Automation Page)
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
    .et-hero {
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
    .et-hero__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 40%, rgba(7, 214, 160, 0.08), transparent 70%);
    }

    .et-hero__bg::before {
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

    .et-hero__inner {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 60px;
    }

    .et-hero__content {
        flex: 1 1 50%;
        opacity: 0;
        transform: translateY(30px);
    }

    .et-hero__badge {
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

    .et-hero__badge::before,
    .et-hero__badge::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .et-hero__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(42px, 5vw, 72px);
        line-height: 1.05;
        letter-spacing: -0.02em;
        color: var(--ink);
        margin-bottom: 24px;
    }

    .et-hero__title span {
        color: var(--pink);
        text-shadow: 0 0 40px rgba(7, 214, 160, 0.15);
    }

    .et-hero__desc {
        font-family: 'Poppins', sans-serif;
        font-size: clamp(16px, 1.1vw, 18px);
        line-height: 1.7;
        color: var(--muted);
        max-width: 520px;
        margin-bottom: 36px;
    }

    .et-hero__cta-group {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
    }

    /* Primary Visual: Premium Illustration */
    .et-hero__visual {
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

    .et-hero__visual img {
        width: 120%;
        max-width: 900px;
        height: auto;
        border-radius: 32px;
        /* box-shadow: 0 30px 80px rgba(0, 0, 0, 0.6), 0 0 60px rgba(7, 214, 160, 0.05); */
        transform: rotateY(-5deg) rotateX(5deg);
        transition: transform 0.6s ease;
    }

    .et-hero__visual:hover img {
        transform: rotateY(0deg) rotateX(0deg) scale(1.02);
    }

    @media (max-width: 1024px) {
        .et-hero {
            min-height: auto;
        }

        .et-hero__inner {
            flex-direction: column;
            text-align: center;
        }

        .et-hero__desc {
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
        }

        .et-hero__cta-group {
            justify-content: center;
        }

        .et-hero__visual {
            height: auto;
            margin-top: 40px;
        }

        .et-hero__visual img {
            max-width: 80%;
            transform: none;
        }

        .et-hero__visual:hover img {
            transform: scale(1.02);
        }
    }

    /* =====================================================================
       SECTION 2: WHAT IS ETSY AUTOMATION (Split Layout)
    ====================================================================== */
    .et-what-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
    }

    .et-what-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 70% 50% at 10% 50%, rgba(7, 214, 160, 0.04), transparent 60%);
    }

    .et-what-section__inner {
        display: flex;
        align-items: center;
        gap: 80px;
    }

    .et-what-content {
        flex: 1;
        opacity: 0;
        transform: translateX(-30px);
    }

    .et-what-content__eyebrow {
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

    .et-what-content__eyebrow::before,
    .et-what-content__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .et-what-content__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(36px, 4vw, 52px);
        line-height: 1.08;
        color: var(--ink);
        margin-bottom: 20px;
    }

    .et-what-content__title span {
        color: var(--pink);
    }

    .et-what-content__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 16px;
        line-height: 1.7;
        color: var(--muted);
        margin-bottom: 24px;
    }

    .et-what-visual {
        flex: 1;
        opacity: 0;
        transform: translateX(30px);
    }

    .et-what-visual img {
        width: 100%;
        border-radius: 32px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    @media (max-width: 1024px) {
        .et-what-section__inner {
            flex-direction: column-reverse;
            gap: 50px;
            text-align: center;
        }

        .et-what-content__desc {
            max-width: 100%;
        }

        .et-what-content__eyebrow {
            justify-content: center;
        }
    }

    /* =====================================================================
       SECTION 3: WHY CHOOSE US (Comparison Cards)
    ====================================================================== */
    .et-why-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
    }

    .et-why-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 30%, rgba(7, 214, 160, 0.06), transparent 70%);
    }

    .et-why-header {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 60px;
        opacity: 0;
        transform: translateY(30px);
    }

    .et-why-header__eyebrow {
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

    .et-why-header__eyebrow::before,
    .et-why-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .et-why-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 50px);
        line-height: 1.08;
        color: var(--ink);
    }

    .et-why-header__title span {
        color: var(--pink);
    }

    .et-why-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }

    .et-why-card {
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

    .et-why-card::before {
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

    .et-why-card:hover {
        transform: translateY(-8px) scale(1.02);
        border-color: rgba(7, 214, 160, 0.1);
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5), 0 0 40px rgba(7, 214, 160, 0.05);
    }

    .et-why-card:hover::before {
        opacity: 1;
    }

    .et-why-card__icon {
        font-size: 32px;
        display: block;
        margin-bottom: 16px;
        transition: transform 0.5s;
    }

    .et-why-card__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 22px;
        color: var(--ink);
        margin-bottom: 10px;
    }

    .et-why-card__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        color: var(--muted);
        line-height: 1.6;
    }

    @media (max-width: 1024px) {
        .et-why-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .et-why-grid {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       SECTION 4: GROWTH PROCESS (Redesigned Zig-Zag Timeline)
    ====================================================================== */
    .et-process-section {
        background: linear-gradient(45deg, #0d40378f, transparent);
        position: relative;
        overflow: hidden;
        isolation: isolate;
        padding: 80px 0 80px;
    }

    .et-process-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 70% 50% at 50% 50%, rgba(7, 214, 160, 0.05), transparent 70%);
    }

    .et-process-header {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 60px;
        opacity: 0;
        transform: translateY(30px);
    }

    .et-process-header__eyebrow {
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

    .et-process-header__eyebrow::before,
    .et-process-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .et-process-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08;
        color: var(--ink);
    }

    .et-process-header__title span {
        color: var(--pink);
    }

    /* --- ZIG-ZAG TIMELINE LAYOUT --- */
    .et-process-timeline {
        position: relative;
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 0;
    }

    /* Central Vertical Line */
    .et-process-timeline::before {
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
    .et-process-timeline::after {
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
    .et-process-step {
        position: relative;
        width: 50%;
        padding: 0 60px 60px 0;
        opacity: 0;
        transform: translateY(40px) scale(0.95);
        transition: all 0.4s;
    }

    /* Alternate Layout (Zig-Zag) */
    .et-process-step:nth-child(odd) {
        margin-left: 0;
        padding: 0 60px 60px 0;
        text-align: right;
    }
    .et-process-step:nth-child(even) {
        margin-left: 50%;
        padding: 0 0 60px 60px;
        text-align: left;
    }

    /* Step Cards */
    .et-process-step__card {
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
    .et-process-step__card:hover {
        transform: translateY(-6px) scale(1.02);
        border-color: rgba(7, 214, 160, 0.15);
        box-shadow: 0 30px 70px rgba(0,0,0,0.5), 0 0 40px rgba(7, 214, 160, 0.05);
    }

    /* Step Number Badge (Left/Right aligned) */
    .et-process-step__badge {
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
    .et-process-step__card:hover .et-process-step__badge {
        background: rgba(7, 214, 160, 0.2);
        box-shadow: 0 0 30px rgba(7,214,160,0.2);
        transform: scale(1.05) rotate(-5deg);
    }

    /* Alternate Badge Alignment */
    .et-process-step:nth-child(odd) .et-process-step__badge {
        float: right;
        margin-left: 14px;
        margin-right: 0;
    }
    .et-process-step:nth-child(even) .et-process-step__badge {
        float: left;
        margin-right: 14px;
        margin-left: 0;
    }

    /* Text Wrapper to clear float */
    .et-process-step__text-wrapper {
        overflow: hidden; /* Clearfix for float */
    }

    .et-process-step__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 22px;
        color: var(--ink);
        margin-bottom: 6px;
        display: block;
    }

    .et-process-step__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        color: var(--muted);
        line-height: 1.6;
        display: block;
    }

    /* Connecting Dots on the Line */
    .et-process-step::before {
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
    .et-process-step:nth-child(odd)::before { right: -7px; }
    .et-process-step:nth-child(even)::before { left: -7px; }

    /* Connector Lines to the Center */
    .et-process-step::after {
        content: '';
        position: absolute;
        top: 36px;
        height: 2px;
        width: 30px;
        background: rgba(7, 214, 160, 0.2);
    }
    .et-process-step:nth-child(odd)::after { right: -22px; }
    .et-process-step:nth-child(even)::after { left: -22px; }

    /* --- Responsive: Tablet & Mobile --- */
    @media (max-width: 1024px) {
        .et-process-step {
            width: 100%;
            padding: 0 0 40px 0 !important;
            margin-left: 0 !important;
            text-align: left !important;
        }
        .et-process-timeline::before { left: 20px; }
        .et-process-timeline::after { left: 20px; transform: translateX(-50%); }
        .et-process-step::before { left: 12px !important; right: auto !important; top: 22px; }
        .et-process-step::after { display: none; }
        .et-process-step__card { padding: 24px 20px 20px 40px; }
        .et-process-step__badge { float: none !important; margin: 0 0 12px 0 !important; }
    }

    /* =====================================================================
       SECTION 5: WHAT WE AUTOMATE (Icon Grid)
    ====================================================================== */
    .et-features-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
    }

    .et-features-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 90% 30%, rgba(7, 214, 160, 0.05), transparent 60%);
    }

    .et-features-header {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 60px;
        opacity: 0;
        transform: translateY(30px);
    }

    .et-features-header__eyebrow {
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

    .et-features-header__eyebrow::before,
    .et-features-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .et-features-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08;
        color: var(--ink);
    }

    .et-features-header__title span {
        color: var(--pink);
    }

    .et-features-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .et-feature-card {
        padding: 30px 24px;
        border-radius: 24px;
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.03), rgba(255, 255, 255, 0.005));
        border: 1px solid rgba(255, 255, 255, 0.04);
        text-align: center;
        transform: translateY(30px) scale(0.95);
        opacity: 0;
        transition: all 0.5s cubic-bezier(0.2, 0.9, 0.3, 1.2);
    }

    .et-feature-card:hover {
        transform: translateY(-6px) scale(1.02);
        border-color: rgba(7, 214, 160, 0.1);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
    }

    .et-feature-card__icon {
        font-size: 36px;
        display: block;
        margin-bottom: 12px;
        transition: transform 0.5s;
    }

    .et-feature-card:hover .et-feature-card__icon {
        transform: scale(1.2) rotateY(-15deg);
    }

    .et-feature-card__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 18px;
        color: var(--ink);
        margin-bottom: 6px;
    }

    .et-feature-card__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        color: var(--muted);
        line-height: 1.5;
    }

    @media (max-width: 1024px) {
        .et-features-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .et-features-grid {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       SECTION 6: AI DASHBOARD (Visual Mockup)
    ====================================================================== */
    .et-dashboard-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
        padding: 60px 0 60px;
    }

    .et-dashboard-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 50%, rgba(7, 214, 160, 0.08), transparent 70%);
    }

    .et-dashboard-header {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 50px;
        opacity: 0;
        transform: translateY(30px);
    }

    .et-dashboard-header__eyebrow {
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

    .et-dashboard-header__eyebrow::before,
    .et-dashboard-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .et-dashboard-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08;
        color: var(--ink);
    }

    .et-dashboard-header__title span {
        color: var(--pink);
    }

    /* CSS-Coded Dashboard Mockup (Replaces Illustration) */
    .et-dashboard-mockup {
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

    .et-dashboard-mockup:hover {
        transform: rotateX(2deg) scale(1.01);
        border-color: rgba(7, 214, 160, 0.1);
    }

    .et-dashboard-mockup__header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        padding-bottom: 20px;
    }

    .et-dashboard-mockup__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 20px;
        color: var(--ink);
    }

    .et-dashboard-mockup__status {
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

    .et-dashboard-mockup__status::before {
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

    .et-dashboard-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .et-dash-widget {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.04);
        border-radius: 20px;
        padding: 20px;
        transition: all 0.4s;
    }

    .et-dash-widget:hover {
        border-color: rgba(7, 214, 160, 0.1);
        background: rgba(255, 255, 255, 0.04);
        transform: translateY(-4px);
    }

    .et-dash-widget__label {
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .et-dash-widget__value {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 28px;
        color: var(--ink);
        display: block;
        margin: 8px 0 4px;
    }

    .et-dash-widget__change {
        font-size: 13px;
        font-weight: 600;
        color: var(--pink);
    }

    .et-dash-widget__graph {
        display: flex;
        align-items: flex-end;
        gap: 4px;
        height: 30px;
        margin-top: 10px;
    }

    .et-dash-widget__graph span {
        width: 4px;
        border-radius: 2px;
        background: rgba(7, 214, 160, 0.2);
        height: 10px;
    }

    @media (max-width: 1024px) {
        .et-dashboard-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .et-dashboard-mockup {
            padding: 20px;
        }

        .et-dashboard-grid {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       SECTION 7: TRUST & STATISTICS (Animated Counters)
    ====================================================================== */
    .et-trust-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
        padding: 60px 0 60px;
    }

    .et-trust-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 70% 50% at 50% 30%, rgba(7, 214, 160, 0.04), transparent 70%);
    }

    .et-trust-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
        text-align: center;
        max-width: 1280px;
        margin: 0 auto;
    }

    .et-trust-stat {
        padding: 40px 20px;
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.04);
        transform: translateY(30px);
        opacity: 0;
        transition: all 0.4s;
    }

    .et-trust-stat:hover {
        transform: translateY(-4px);
        border-color: rgba(7, 214, 160, 0.1);
    }

    .et-trust-stat__number {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(32px, 3vw, 48px);
        color: var(--ink);
        display: block;
        margin-bottom: 4px;
    }

    .et-trust-stat__number span {
        color: var(--pink);
    }

    .et-trust-stat__label {
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    @media (max-width: 1024px) {
        .et-trust-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .et-trust-stats {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       SECTION 8: CLIENT SUCCESS (Premium Testimonials)
    ====================================================================== */
    .et-testimonials-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
    }

    .et-testimonials-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 50% 40% at 70% 30%, rgba(7, 214, 160, 0.04), transparent 70%);
    }

    .et-testimonials-header {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 60px;
        opacity: 1;
        transform: translateY(30px);
    }

    .et-testimonials-header__eyebrow {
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

    .et-testimonials-header__eyebrow::before,
    .et-testimonials-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .et-testimonials-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08;
        color: var(--ink);
    }

    .et-testimonials-header__title span {
        color: var(--pink);
    }

    .et-testimonials-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
        max-width: 1100px;
        margin: 0 auto;
    }

    .et-testimonial-card {
        padding: 40px;
        border-radius: 28px;
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.04), rgba(255, 255, 255, 0.01));
        border: 1px solid rgba(255, 255, 255, 0.04);
        backdrop-filter: blur(12px);
        transform: translateY(30px);
        opacity: 0;
        transition: all 0.5s;
    }

    .et-testimonial-card:hover {
        transform: translateY(-6px);
        border-color: rgba(7, 214, 160, 0.1);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
    }

    .et-testimonial-card__stars {
        color: var(--pink);
        font-size: 18px;
        margin-bottom: 14px;
    }

    .et-testimonial-card__quote {
        font-family: 'Poppins', sans-serif;
        font-size: 16px;
        font-style: italic;
        color: var(--muted);
        line-height: 1.7;
        margin-bottom: 20px;
    }

    .et-testimonial-card__author {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .et-testimonial-card__avatar {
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

    .et-testimonial-card__name {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        color: var(--ink);
        display: block;
    }

    .et-testimonial-card__role {
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        color: var(--muted);
    }

    @media (max-width: 760px) {
        .et-testimonials-grid {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       SECTION 9: FAQ (Premium Accordion)
    ====================================================================== */
    .et-faq-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
        padding: 60px 0 60px;
    }

    .et-faq-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 20%, rgba(7, 214, 160, 0.04), transparent 70%);
    }

    .et-faq-inner {
        max-width: 800px;
        margin: 0 auto;
    }

    .et-faq-header {
        text-align: center;
        margin-bottom: 50px;
        opacity: 0;
        transform: translateY(30px);
    }

    .et-faq-header__eyebrow {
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

    .et-faq-header__eyebrow::before,
    .et-faq-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .et-faq-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 48px);
        line-height: 1.08;
        color: var(--ink);
    }

    .et-faq-header__title span {
        color: var(--pink);
    }

    .et-faq-item {
        border-bottom: 1px solid rgba(255, 255, 255, 0.04);
        transition: border-color 0.3s;
    }

    .et-faq-item:hover {
        border-color: rgba(7, 214, 160, 0.15);
    }

    .et-faq-question {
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

    .et-faq-question:hover {
        color: var(--pink);
    }

    .et-faq-question .icon {
        font-size: 24px;
        color: var(--pink);
        transition: transform 0.4s cubic-bezier(0.2, 0.9, 0.3, 1.2);
        flex-shrink: 0;
        margin-left: 16px;
    }

    .et-faq-item.active .et-faq-question .icon {
        transform: rotate(45deg);
    }

    .et-faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.5s cubic-bezier(0.2, 0.9, 0.3, 1.2), opacity 0.4s ease, padding 0.4s ease;
        opacity: 0;
        padding: 0 0 0 0;
    }

    .et-faq-item.active .et-faq-answer {
        max-height: 200px;
        opacity: 1;
        padding: 0 0 24px 0;
    }

    .et-faq-answer p {
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        color: var(--muted);
        line-height: 1.7;
    }

    /* =====================================================================
       SECTION 10: FINAL CTA
    ====================================================================== */
    .et-cta-section {
        position: relative;
        width: 100%;
        padding: 60px 0;
        background: linear-gradient(45deg, #0d40378f, transparent);
        overflow: hidden;
        isolation: isolate;
        text-align: center;
    }

    .et-cta-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 50%, rgba(7, 214, 160, 0.08), transparent 70%);
    }

    .et-cta-section__bg::before {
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

    .et-cta-inner {
        max-width: 800px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
        opacity: 0;
        transform: translateY(30px);
    }

    .et-cta-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(36px, 5vw, 48px);
        line-height: 1.08;
        color: var(--ink);
        margin-bottom: 20px;
    }

    .et-cta-title span {
        color: var(--pink);
    }

    .et-cta-desc {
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
        .et-process-step__title{
            font-size: 20px;
        }
        .et-process-step__desc{
            font-size: 14px;
        }
        .et-hero__visual{
            margin-top: 0px;
        }
        .et-hero__visual img{
            max-width: 100%;
        }
        .et-hero{
            padding: 170px 0 10px;
        }
        .et-hero__title {
            font-size: 28px;
        }
        .et-what-section__inner{
                    flex-direction: column;
        }
        .et-trust-section{
                padding: 0px 0 0px;
        }
        .et-why-card,
        .et-feature-card,
        .et-testimonial-card {
            padding: 24px 16px;
        }

        .et-dashboard-mockup {
            padding: 16px;
        }

        .et-cta-title {
            font-size: 26px;
        }
        .et-cta-desc{
            font-size: 14px;
        }

        .btn-primary-wolf,
        .btn-outline-wolf {
            width: 100%;
            text-align: center;
        }
    }

    /* The photograph stays in its original flex slot until WebGL has painted. */
    .et-hero__visual[data-et-engine-fit] { min-width: 0; }
    .et-hero__visual[data-et-engine-ready] > img { visibility: hidden; }

    .et-hero__visual .et-engine {
        position: absolute;
        inset: 0;
        z-index: 1;
        display: grid;
        grid-template-rows: auto minmax(0, 1fr) auto auto auto;
        box-sizing: border-box;
        padding: 22px 0;
        font-family: 'Poppins', sans-serif;
        text-align: left;
        color: var(--ink);
        visibility: hidden;
        isolation: isolate;
        pointer-events: none;
    }
    .et-hero__visual[data-et-engine-ready] .et-engine { visibility: visible; }
    .et-engine .et-engine__row {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 8px;
        padding: 0 4%;
        min-width: 0;
    }
    .et-engine .et-engine__row--lower { align-items: flex-start; }
    .et-engine .et-engine__module {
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
    .et-engine .et-engine__module[data-signal] { border-color: rgba(7,214,160,.46); }
    .et-engine .et-engine__icon {
        display: block;
        width: 21px;
        height: 21px;
        fill: none;
        stroke: var(--pink);
        stroke-width: 1.4;
        stroke-linecap: round;
        stroke-linejoin: round;
    }
    .et-engine .et-engine__name,
    .et-engine .et-engine__detail { display: block; white-space: nowrap; }
    .et-engine .et-engine__name { font-size: 12px; font-weight: 600; line-height: 1.35; color: var(--ink); }
    .et-engine .et-engine__detail { margin-top: 2px; font-size: 10px; font-weight: 400; line-height: 1.4; color: var(--muted); }
    .et-engine .et-engine__module[data-signal] .et-engine__detail { color: #b6e4d6; }
    .et-engine .et-engine__field {
        position: relative;
        min-width: 0;
        min-height: 0;
        background: radial-gradient(ellipse 62% 49% at 50% 62%, rgba(7,214,160,.11), transparent 79%);
    }
    .et-engine .et-engine__canvas, .et-engine .et-engine__wires {
        position: absolute;
        inset: 0;
        display: block;
        width: 100%;
        height: 100%;
    }
    .et-engine .et-engine__wire { fill: none; stroke: #36685b; stroke-width: 1; }
    .et-engine .et-engine__packet {
        fill: none;
        stroke: var(--pink);
        stroke-width: 1.45;
        stroke-linecap: round;
        stroke-dasharray: .075 .925;
        opacity: 0;
        animation: et-engine-wire 2.2s linear infinite;
    }
    .et-engine [data-signal] > .et-engine__packet { opacity: .86; }
    .et-engine .et-engine__terminal { fill: var(--pink); stroke: #14382e; stroke-width: 1; }
    @keyframes et-engine-wire { to { stroke-dashoffset: -1; } }
    .et-engine:not([data-running]) .et-engine__packet { animation-play-state: paused; }
    .et-engine .et-engine__control {
        position: relative;
        z-index: 3;
        flex: 0 0 35px;
        align-self: center;
        display: grid;
        place-items: center;
        padding: 0;
        width: 35px;
        height: 35px;
        background: rgba(7,17,14,.88);
        color: var(--muted);
        border: 1px solid var(--line);
        border-radius: 50%;
        cursor: pointer;
        pointer-events: auto;
        touch-action: manipulation;
    }
    .et-engine .et-engine__control:hover, .et-engine .et-engine__control:focus-visible {
        border-color: var(--pink);
        color: var(--pink);
    }
    .et-engine .et-engine__control:focus-visible { outline: 2px solid var(--pink); outline-offset: 2px; }
    .et-engine .et-engine__control svg { display: block; width: 13px; height: 13px; fill: currentColor; }
    .et-engine .et-engine__control [data-play],
    .et-engine .et-engine__control[data-paused] [data-pause] { display: none; }
    .et-engine .et-engine__control[data-paused] [data-play] { display: inline; }
    @media (max-width: 1024px) {
        .et-hero__visual[data-et-engine-fit] {
            flex: none;
            width: min(100%, 710px);
            height: clamp(260px, 60vw, 465px);
        }
        .et-hero__visual .et-engine { padding: 13px 0; }
    }
    @media (max-width: 576px) {
        .et-hero__visual[data-et-engine-fit] { height: clamp(345px, 96vw, 450px); }
        .et-hero__visual .et-engine { padding: 4px 0 9px; }
        .et-engine .et-engine__row { padding: 0 1px; gap: 4px; }
        .et-engine .et-engine__module { grid-template-columns: 16px auto; gap: 5px; padding: 7px; border-radius: 8px; }
        .et-engine .et-engine__icon { width: 16px; height: 16px; }
        .et-engine .et-engine__name { font-size: 11px; }
        .et-engine .et-engine__detail { font-size: 10px; }
        .et-engine .et-engine__control { flex-basis: 32px; width: 32px; height: 32px; }
    }
    @media (max-width: 360px) {
        .et-engine .et-engine__module { grid-template-columns: 1fr; }
        .et-engine .et-engine__icon { display: none; }
    }
    @media (prefers-reduced-motion: reduce) {
        .et-engine .et-engine__module { transition: none; }
    }

    .et-engine .et-engine__meter {
        grid-column: 1 / -1;
        display: block;
        height: 2px;
        overflow: hidden;
        border-radius: 2px;
        background: rgba(157,179,172,.12);
    }
    .et-engine .et-engine__meter > span {
        display: block;
        width: 100%;
        height: 100%;
        background: var(--pink);
        transform: scaleX(.05);
        transform-origin: left;
    }
    .et-engine .et-engine__status {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 9px;
        padding-top: 10px;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.4;
    }
    .et-engine .et-engine__demo {
        padding-right: 9px;
        border-right: 1px solid rgba(157,179,172,.25);
    }
    .et-engine .et-engine__stage { min-width: 106px; color: #b5d2c7; }
    @media (max-width: 576px) {
        .et-engine .et-engine__status { font-size: 9px; padding-top: 8px; }
        .et-engine .et-engine__stage { min-width: 99px; }
    }

    .et-engine .et-engine__analytics {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 10px 8px 0;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.4;
    }
    .et-engine .et-engine__analytics b { font-weight: 500; color: #d0e9de; }
    .et-engine .et-engine__spark { display: block; width: 80px; height: 22px; }
    .et-engine .et-engine__status { padding-top: 5px; }
    @media (max-width: 576px) {
        .et-engine .et-engine__analytics { font-size: 9px; gap: 8px; padding-top: 8px; }
        .et-engine .et-engine__spark { width: 64px; height: 18px; }
    }
</style>

<!-- =====================================================================
     SECTION 1: PREMIUM HERO
====================================================================== -->
<section class="et-hero">
    <div class="et-hero__bg"></div>
    <div class="container-custom et-hero__inner">
        <div class="et-hero__content">
            <span class="et-hero__badge">Etsy Automation</span>
            <h1 class="et-hero__title">Dominate the <span>Etsy</span> Marketplace</h1>
            <p class="et-hero__desc">
                Full-spectrum Etsy management with AI-driven listing optimization, inventory sync, and creative product automation.
                Take back your time while we scale your brand.
            </p>
            <div class="et-hero__cta-group">
                <a href="#cta" class="btn-primary-wolf">Start Scaling</a>
                <a href="#process" class="btn-outline-wolf">See the Process</a>
            </div>
        </div>
        <div class="et-hero__visual">
            <img src="assets/etsy-hero.png" width="1200" height="896" alt="Etsy Automation Hero">
            <div class="et-engine" aria-hidden="true">
                <div class="et-engine__row">
                    <div class="et-engine__module" data-module="creative" aria-hidden="true">
                        <svg class="et-engine__icon" viewBox="0 0 24 24"><path d="M3 7h4l2-3h6l2 3h4v13H3z"/><circle cx="12" cy="13" r="4"/><path d="M18 10h.1"/></svg>
                        <div><span class="et-engine__name">Creative studio</span><span class="et-engine__detail">Product analyzed</span></div>
                        <span class="et-engine__meter"><span></span></span>
                    </div>
                    <button class="et-engine__control" type="button" aria-label="Pause animation" title="Pause animation">
                        <svg viewBox="0 0 16 16" aria-hidden="true"><path data-pause d="M3 2h3v12H3z M10 2h3v12h-3z"/><path data-play d="M4 2v12l10-6z"/></svg>
                    </button>
                    <div class="et-engine__module" data-module="listing" aria-hidden="true">
                        <svg class="et-engine__icon" viewBox="0 0 24 24"><path d="M5 3.5h11l3 3v13H5z M8 8h4 M8 12h5 M8 16h3 M14 15l2 2 4-5"/></svg>
                        <div><span class="et-engine__name">AI listings</span><span class="et-engine__detail">Keywords ready</span></div>
                        <span class="et-engine__meter"><span></span></span>
                    </div>
                </div>
                <div class="et-engine__field" role="img" aria-label="Illustrative Etsy creative-commerce. A ceramic mug, scented candle and framed art move through product photography, listing preparation, stock synchronization and gift packaging. Orders, shop activity and all automation shown are simulated, with no connected Etsy account.">
                    <canvas class="et-engine__canvas" aria-hidden="true"></canvas>
                    <svg class="et-engine__wires" aria-hidden="true" focusable="false"></svg>
                </div>
                <div class="et-engine__row et-engine__row--lower" aria-hidden="true">
                    <div class="et-engine__module" data-module="inventory">
                        <svg class="et-engine__icon" viewBox="0 0 24 24"><path d="m3 8.5 9-5 9 5-9 5z M3 8.5v8l9 5 9-5v-8 M12 13.5v8 M7.5 6l9 5"/></svg>
                        <div><span class="et-engine__name">Inventory sync</span><span class="et-engine__detail">Stock synced</span></div>
                        <span class="et-engine__meter"><span></span></span>
                    </div>
                    <div class="et-engine__module" data-module="fulfillment">
                        <svg class="et-engine__icon" viewBox="0 0 24 24"><path d="M3 8h18v4H3z M5 12v9h14v-9 M12 8v13 M12 8C5 8 4 2 8 3c3 0 4 5 4 5z M12 8c7 0 8-6 4-5-3 0-4 5-4 5z"/></svg>
                        <div><span class="et-engine__name">Order fulfillment</span><span class="et-engine__detail">Gift note added</span></div>
                        <span class="et-engine__meter"><span></span></span>
                    </div>
                </div>
                <div class="et-engine__analytics" aria-hidden="true">
                    <span>Shop activity</span>
                    <svg viewBox="0 0 88 22" class="et-engine__spark" aria-hidden="true"><path d="M2 20H86" stroke="#28453a" fill="none"/><path class="et-engine__trend" d="M2 18 14 14 26 15 38 10 50 12 62 7 74 8 86 3" stroke="#07D6A0" fill="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <span><b>03</b> demo listings</span>
                </div>
                <div class="et-engine__status" aria-hidden="true"><span class="et-engine__demo">Illustrative</span><span class="et-engine__stage">Product analyzed</span></div>
            </div>
        </div>
    </div>
</section>

<!-- Etsy hero WebGL enhancement -->
<script>
(() => {
    'use strict';
    const host = document.querySelector('.et-hero__visual');
    const root = host && host.querySelector('.et-engine');
    if (!root || root.dataset.initialized) return;
    root.dataset.initialized = 'true';
    const canvas = root.querySelector('canvas');
    const field = root.querySelector('.et-engine__field');
    const wires = root.querySelector('.et-engine__wires');
    const control = root.querySelector('.et-engine__control');
    const stageLabel = root.querySelector('.et-engine__stage');
    const trend = root.querySelector('.et-engine__trend');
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
    let elapsed = 2.3;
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
            detail: element.querySelector('.et-engine__detail'),
            meter: element.querySelector('.et-engine__meter > span'),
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
                'et-engine__' + (kind === 'track' ? 'wire' : kind),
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
        host.removeAttribute('data-et-engine-ready');
        host.removeAttribute('data-et-engine-fit');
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
            const top = item.name === 'creative' || item.name === 'listing';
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
                host.setAttribute('data-et-engine-ready', '');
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
            } else if (!host.hasAttribute('data-et-engine-ready')) {
                host.setAttribute('data-et-engine-ready', '');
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
            engine = buildCreativeStudio(THREE, canvas, lean);
            host.setAttribute('data-et-engine-fit', '');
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
            host.removeAttribute('data-et-engine-ready');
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
    refreshState();
    if (document.fonts) {
        document.fonts.ready.then(() => {
            if (!destroyed && !failed && engine) connectWires();
        });
    }
    function buildCreativeStudio(T, canvas, lean) {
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
            const pin = geometry(new T.CylinderGeometry(1, 1, 1, 10));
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

            const floorY = 0.54;
            const cutoff = new T.Plane(new T.Vector3(0, 1, 0), -floorY);
            const productMaterial = (options) =>
                material(
                    new T.MeshStandardMaterial({
                        ...options,
                        clippingPlanes: [cutoff],
                    }),
                );
            const porcelain = productMaterial({
                color: 0xe6e1ce,
                roughness: 0.27,
                metalness: 0.04,
            });
            const stone = productMaterial({
                color: 0x73897e,
                roughness: 0.34,
                metalness: 0.03,
            });
            const oak = productMaterial({
                color: 0x998268,
                roughness: 0.66,
                metalness: 0.02,
            });
            const vessel = productMaterial({
                color: 0x586d60,
                roughness: 0.29,
                metalness: 0.12,
            });
            const wax = productMaterial({ color: 0xece4cb, roughness: 0.84 });
            const carton = productMaterial({
                color: 0xc5b79c,
                roughness: 0.74,
                metalness: 0.01,
            });
            const ribbon = productMaterial({
                color: 0x315f50,
                roughness: 0.46,
                metalness: 0.08,
            });
            const padMetal = productMaterial({
                color: 0x4d5e59,
                metalness: 0.55,
                roughness: 0.32,
            });
            const padTop = productMaterial({
                color: 0xbbc5bb,
                roughness: 0.48,
                metalness: 0.16,
            });
            const padGlow = material(
                new T.MeshBasicMaterial({
                    color: 0x07d6a0,
                    clippingPlanes: [cutoff],
                }),
            );
            const quad = geometry(new T.PlaneGeometry(1, 1));
            const ring = geometry(
                new T.TorusGeometry(1, 0.024, 6, lean ? 36 : 64),
            );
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
                const item = new T.Mesh(g, m);
                item.position.set(x, y, z);
                item.scale.set(sx, sy, sz);
                item.rotation.set(rx, ry, rz);
                parent.add(item);
                return item;
            }
            // One continuous, low-profile studio island; no factory conveyor or auction machinery.
            block(graphite, 0, 0.13, 0, 7.35, 0.31, 4.45, 0.28);
            block(chassis, 0, 0.33, 0, 7.14, 0.19, 4.23, 0.24);
            block(inset, 0, 0.45, 0, 6.99, 0.08, 4.08, 0.2);
            block(graphite, 0, 0.51, 0, 6.91, 0.06, 4.0, 0.19);
            for (const x of [-2.75, 2.75])
                for (const z of [-1.55, 1.55])
                    block(rubber, x, -0.09, z, 0.62, 0.19, 0.55, 0.08);
            block(dimGreen, 0, 0.24, 2.19, 5.8, 0.022, 0.012);
            for (let i = 0; i < 7; i++)
                block(green, -2.65 + i * 0.13, 0.24, 2.2, 0.055, 0.024, 0.012);

            const travelCurve = new T.CatmullRomCurve3(
                [
                    new T.Vector3(-2.12, floorY + 0.017, 0.26),
                    new T.Vector3(-1.1, floorY + 0.017, 0.07),
                    new T.Vector3(-0.1, floorY + 0.017, -0.24),
                    new T.Vector3(0.87, floorY + 0.017, -0.1),
                    new T.Vector3(1.9, floorY + 0.017, 0.54),
                    new T.Vector3(2.87, floorY + 0.017, 1.03),
                ],
                false,
                'catmullrom',
                0.18,
            );
            travelCurve.getLengths(120);
            const track = geometry(
                new T.TubeGeometry(travelCurve, 60, 0.016, 4, false),
            );
            scene.add(new T.Mesh(track, dimGreen));

            // Curved photographic cyclorama, open at the front and lit by two softboxes.
            const photoX = -2.12;
            const studioMat = metal(0xa5b2a5, 0.08, 0.56);
            const profile = [
                [0.555, 1.0],
                [0.555, -0.42],
            ];
            for (let i = 1; i <= 10; i++) {
                const a = (i / 10) * halfPi;
                profile.push([
                    0.555 + 0.34 * (1 - Math.cos(a)),
                    -0.42 - 0.34 * Math.sin(a),
                ]);
            }
            profile.push([2.28, -0.76]);
            const wallPositions = [],
                wallUV = [];
            for (let i = 0; i < profile.length - 1; i++) {
                const [y0, z0] = profile[i],
                    [y1, z1] = profile[i + 1];
                for (const [xx, yy, zz, u, v] of [
                    [-0.94, y0, z0, 0, 0],
                    [0.94, y0, z0, 1, 0],
                    [-0.94, y1, z1, 0, 1],
                    [0.94, y0, z0, 1, 0],
                    [0.94, y1, z1, 1, 1],
                    [-0.94, y1, z1, 0, 1],
                ]) {
                    wallPositions.push(photoX + xx, yy, zz);
                    wallUV.push(u, v);
                }
            }
            const wall = geometry(new T.BufferGeometry());
            wall.setAttribute(
                'position',
                new T.Float32BufferAttribute(wallPositions, 3),
            );
            wall.setAttribute('uv', new T.Float32BufferAttribute(wallUV, 2));
            wall.computeVertexNormals();
            studioMat.side = T.DoubleSide;
            scene.add(new T.Mesh(wall, studioMat));
            block(chassis, photoX, 1.42, -0.81, 1.98, 1.8, 0.075, 0.04);
            block(alloy, photoX, 2.34, -0.79, 1.96, 0.06, 0.09, 0.025);
            for (const x of [photoX - 0.98, photoX + 0.98])
                block(alloy, x, 1.45, -0.79, 0.045, 1.8, 0.065, 0.015);
            const studioTitle = inkMap(384, 64, (c, w, h) => {
                c.fillStyle = '#a5b2a5';
                c.fillRect(0, 0, w, h);
                c.fillStyle = '#344940';
                c.font = '500 23px sans-serif';
                c.fillText('C R E A T I V E   S T U D I O', 20, 41);
            });
            mesh(
                scene,
                quad,
                material(
                    new T.MeshBasicMaterial({
                        map: studioTitle,
                        toneMapped: false,
                    }),
                ),
                photoX,
                2.06,
                -0.748,
                1.62,
                0.27,
            );
            const diffuser = material(
                new T.MeshStandardMaterial({
                    color: 0xe9f1df,
                    emissive: 0xcddfc7,
                    emissiveIntensity: 0.2,
                    roughness: 0.6,
                }),
            );
            const lamps = [];
            for (const side of [-1, 1]) {
                const g = new T.Group();
                g.position.set(
                    photoX + side * 1.02,
                    1.49,
                    side === 1 ? -0.55 : 0.11,
                );
                g.rotation.y = -side * 0.55;
                scene.add(g);
                mesh(g, panel(0.3, 0.67, 0.09, 0.035), graphite);
                mesh(g, quad, diffuser, 0, 0, 0.048, 0.25, 0.59);
                cylinder(
                    alloy,
                    photoX + side * 1.02,
                    0.94,
                    side === 1 ? -0.55 : 0.11,
                    0.025,
                    0.78,
                );
                block(
                    graphite,
                    photoX + side * 1.02,
                    0.57,
                    side === 1 ? -0.55 : 0.11,
                    0.38,
                    0.045,
                    0.35,
                    0.04,
                );
                lamps.push(g);
            }
            const cameraRig = new T.Group();
            cameraRig.name = 'studio-camera';
            cameraRig.position.set(-2.9, 1.36, 1.18);
            cameraRig.rotation.y = -0.38;
            scene.add(cameraRig);
            mesh(cameraRig, panel(0.48, 0.29, 0.23, 0.05), graphite);
            mesh(
                cameraRig,
                drum,
                alloy,
                0.07,
                0,
                -0.18,
                0.12,
                0.14,
                0.12,
                halfPi,
            );
            mesh(
                cameraRig,
                drum,
                rubber,
                0.07,
                0,
                -0.259,
                0.095,
                0.026,
                0.095,
                halfPi,
            );
            mesh(
                cameraRig,
                drum,
                green,
                0.07,
                0,
                -0.275,
                0.053,
                0.008,
                0.053,
                halfPi,
            );
            mesh(
                cameraRig,
                cube,
                alloy,
                -0.09,
                0.168,
                0.015,
                0.13,
                0.035,
                0.09,
            );
            cylinder(alloy, -2.9, 0.94, 1.18, 0.027, 0.76);
            block(graphite, -2.9, 0.57, 1.18, 0.39, 0.04, 0.34, 0.04);
            const scanMat = material(
                new T.MeshBasicMaterial({
                    color: 0x07d6a0,
                    transparent: true,
                    opacity: 0.6,
                    depthWrite: false,
                }),
            );
            const scanner = mesh(
                scene,
                ring,
                scanMat,
                photoX,
                0.95,
                0.26,
                0.49,
                0.49,
                0.49,
                halfPi,
            );
            scanner.name = 'product-scan';

            // An abstract editorial listing screen, with a product preview and keyword chips.
            const screen = new T.Group();
            screen.position.set(-0.05, 1.77, -1.31);
            screen.rotation.x = -0.1;
            scene.add(screen);
            mesh(screen, panel(1.49, 0.99, 0.09, 0.07), alloy);
            mesh(screen, panel(1.4, 0.9, 0.018, 0.05), graphite, 0, 0, 0.054);
            cylinder(chassis, -0.05, 1.04, -1.34, 0.047, 0.95);
            block(chassis, -0.05, 0.57, -1.34, 0.77, 0.06, 0.52, 0.08);
            const listingInk = inkMap(384, 224, (c, w, h) => {
                c.fillStyle = '#111e19';
                c.fillRect(0, 0, w, h);
                c.fillStyle = '#c4dfd0';
                c.font = '500 18px sans-serif';
                c.fillText('LISTING / PREVIEW', 18, 28);
                c.fillStyle = '#c8c9b4';
                c.fillRect(18, 47, 118, 117);
                c.fillStyle = '#577366';
                c.beginPath();
                c.arc(77, 101, 34, Math.PI, 0);
                c.lineTo(111, 150);
                c.lineTo(43, 150);
                c.fill();
                c.fillStyle = '#e7e0cb';
                c.beginPath();
                c.arc(77, 92, 17, 0, TAU);
                c.fill();
                c.strokeStyle = '#4b6759';
                c.lineWidth = 2;
                c.strokeRect(155, 52, 202, 113);
                c.fillStyle = '#597466';
                c.font = '15px sans-serif';
                c.fillText('TITLE + TAGS', 157, 192);
            });
            mesh(
                screen,
                quad,
                material(
                    new T.MeshBasicMaterial({
                        map: listingInk,
                        toneMapped: false,
                    }),
                ),
                0,
                0,
                0.066,
                1.32,
                0.77,
            );
            const listingBars = new T.InstancedMesh(cube, green, 4);
            listingBars.instanceMatrix.setUsage(T.DynamicDrawUsage);
            listingBars.frustumCulled = false;
            screen.add(listingBars);
            const chipParts = new Map();
            for (let i = 0; i < 3; i++)
                part(
                    chipParts,
                    panel(0.19, 0.05, 0.009, 0.016),
                    dimGreen,
                    -0.42 + i * 0.28,
                    -0.31,
                    0.078,
                );
            bake(chipParts, screen);

            // Four stock positions share one compact rack and one instanced status indicator.
            block(chassis, 1.6, 0.64, -1.1, 1.62, 0.17, 0.64, 0.09);
            const stockLight = material(
                new T.MeshStandardMaterial({
                    color: 0x5ea88b,
                    emissive: 0x07d6a0,
                    emissiveIntensity: 0.3,
                    roughness: 0.35,
                }),
            );
            for (let i = 0; i < 4; i++) {
                block(
                    inset,
                    0.97 + i * 0.39,
                    0.94,
                    -1.1,
                    0.29,
                    0.45,
                    0.43,
                    0.035,
                );
                block(
                    ceramic,
                    0.97 + i * 0.39,
                    0.96,
                    -0.876,
                    0.19,
                    0.095,
                    0.012,
                    0.015,
                );
                block(
                    stockLight,
                    0.97 + i * 0.39,
                    0.67,
                    -0.767,
                    0.11,
                    0.026,
                    0.015,
                );
            }
            const ticket = new T.Group();
            ticket.name = 'order-ticket';
            ticket.position.set(2.13, 1.62, -0.67);
            ticket.rotation.y = -0.1;
            scene.add(ticket);
            mesh(ticket, panel(0.7, 0.49, 0.035, 0.045), alloy);
            const orderInk = inkMap(256, 160, (c, w, h) => {
                c.fillStyle = '#18372b';
                c.fillRect(0, 0, w, h);
                c.strokeStyle = '#90e9bf';
                c.lineWidth = 5;
                c.beginPath();
                c.moveTo(22, 70);
                c.lineTo(40, 88);
                c.lineTo(73, 47);
                c.stroke();
                c.fillStyle = '#d4e9dc';
                c.font = '500 22px sans-serif';
                c.fillText('ORDER', 98, 66);
                c.font = '17px sans-serif';
                c.fillStyle = '#91b9a4';
                c.fillText('DEMO', 98, 98);
            });
            mesh(
                ticket,
                quad,
                material(
                    new T.MeshBasicMaterial({
                        map: orderInk,
                        toneMapped: false,
                    }),
                ),
                0,
                0,
                0.025,
                0.62,
                0.4,
            );

            // Low central sync hub and a distinct gift-packing mat.
            cylinder(chassis, -0.15, 0.68, 1.12, 0.49, 0.26);
            cylinder(alloy, -0.15, 0.83, 1.12, 0.45, 0.06);
            cylinder(graphite, -0.15, 0.9, 1.12, 0.37, 0.08);
            cylinder(green, -0.15, 0.95, 1.12, 0.26, 0.014);
            const syncRing = mesh(
                scene,
                ring,
                green,
                -0.15,
                0.71,
                1.12,
                0.52,
                0.52,
                0.52,
                halfPi,
            );
            const coreRotor = new T.Group();
            coreRotor.position.set(-0.15, 1.02, 1.12);
            scene.add(coreRotor);
            const rotorParts = new Map();
            for (let i = 0; i < 8; i++) {
                const a = (i * TAU) / 8;
                part(
                    rotorParts,
                    cube,
                    alloy,
                    Math.sin(a) * 0.35,
                    0,
                    Math.cos(a) * 0.35,
                    0.1,
                    0.035,
                    0.08,
                    0,
                    a,
                );
            }
            bake(rotorParts, coreRotor);
            block(inset, 2.08, 0.558, 0.58, 1.57, 0.032, 1.57, 0.1);
            for (const x of [1.4, 2.76])
                block(dimGreen, x, 0.579, 0.58, 0.017, 0.009, 1.3);
            for (const z of [-0.08, 1.24])
                block(dimGreen, 2.08, 0.579, z, 1.38, 0.009, 0.017);
            const paperRoll = mesh(
                scene,
                drum,
                ceramic,
                1.28,
                0.75,
                1.63,
                0.14,
                0.5,
                0.14,
                0,
                0,
                halfPi,
            );
            mesh(
                scene,
                drum,
                rubber,
                1.02,
                0.75,
                1.63,
                0.055,
                0.017,
                0.055,
                0,
                0,
                halfPi,
            );
            block(alloy, 1.26, 0.58, 1.63, 0.65, 0.04, 0.4, 0.04);
            const tinyLabel = inkMap(512, 48, (c, w, h) => {
                c.fillStyle = '#354443';
                c.fillRect(0, 0, w, h);
                c.fillStyle = '#9db3ac';
                c.font = '16px sans-serif';
                c.fillText('CREATIVE COMMERCE  /  CONCEPT STUDIO', 34, 32);
            });
            mesh(
                scene,
                quad,
                material(
                    new T.MeshBasicMaterial({
                        map: tinyLabel,
                        toneMapped: false,
                    }),
                ),
                0,
                0.35,
                2.223,
                3.0,
                0.28,
            );
            bake(body, scene);

            const shadowMap = inkMap(64, 64, (c, w, h) => {
                const gradient = c.createRadialGradient(
                    w / 2,
                    h / 2,
                    1,
                    w / 2,
                    h / 2,
                    w / 2,
                );
                gradient.addColorStop(0, 'rgba(0,0,0,.58)');
                gradient.addColorStop(1, 'rgba(0,0,0,0)');
                c.fillStyle = gradient;
                c.fillRect(0, 0, w, h);
            });
            const shadowMat = material(
                new T.MeshBasicMaterial({
                    map: shadowMap,
                    transparent: true,
                    depthWrite: false,
                    toneMapped: false,
                }),
            );
            mesh(scene, quad, shadowMat, 0, -0.19, 0, 8.6, 5.6, 1, -halfPi);
            const mugProfile = [
                [0.02, 0.025],
                [0.22, 0.025],
                [0.265, 0.045],
                [0.287, 0.12],
                [0.31, 0.48],
                [0.325, 0.64],
                [0.324, 0.69],
                [0.302, 0.704],
                [0.28, 0.684],
                [0.278, 0.62],
                [0.266, 0.48],
                [0.249, 0.15],
                [0.229, 0.105],
                [0.02, 0.105],
            ];
            const mugShape = geometry(
                new T.LatheGeometry(
                    mugProfile.map((p) => new T.Vector2(...p)),
                    lean ? 32 : 48,
                ),
            );
            const handleShape = geometry(
                new T.TorusGeometry(
                    0.187,
                    0.047,
                    lean ? 6 : 10,
                    lean ? 20 : 32,
                ),
            );
            const jarShape = geometry(
                new T.LatheGeometry(
                    [
                        [0.01, 0.018],
                        [0.251, 0.018],
                        [0.292, 0.056],
                        [0.305, 0.13],
                        [0.305, 0.59],
                        [0.293, 0.65],
                        [0.267, 0.65],
                        [0.267, 0.57],
                        [0.01, 0.57],
                    ].map((p) => new T.Vector2(...p)),
                    lean ? 28 : 40,
                ),
            );
            const sleeveShape = geometry(
                new T.CylinderGeometry(1, 1, 1, 16, 1, true, -0.6, 1.2),
            );
            const candleInk = inkMap(256, 168, (c, w, h) => {
                c.fillStyle = '#dedbc4';
                c.fillRect(0, 0, w, h);
                c.fillStyle = '#3c594a';
                c.font = '500 32px serif';
                c.textAlign = 'center';
                c.fillText('BOTANICAL', w / 2, 63);
                c.font = '16px sans-serif';
                c.fillText('HAND POURED', w / 2, 99);
                c.fillRect(72, 122, 112, 2);
            });
            const candleLabel = material(
                new T.MeshBasicMaterial({
                    map: candleInk,
                    toneMapped: false,
                    clippingPlanes: [cutoff],
                }),
            );
            const artInk = inkMap(320, 384, (c, w, h) => {
                c.fillStyle = '#ddd8c4';
                c.fillRect(0, 0, w, h);
                c.fillStyle = '#728676';
                c.beginPath();
                c.arc(152, 185, 89, Math.PI, 0);
                c.lineTo(241, 337);
                c.lineTo(63, 337);
                c.fill();
                c.fillStyle = '#b7ad8e';
                c.beginPath();
                c.arc(205, 103, 39, 0, TAU);
                c.fill();
                c.strokeStyle = '#ded8c1';
                c.lineWidth = 2.5;
                for (let i = 0; i < 7; i++) {
                    c.beginPath();
                    c.moveTo(66 + i * 24, 342);
                    c.lineTo(66 + i * 24, 188);
                    c.stroke();
                }
                c.strokeStyle = '#4c6657';
                c.lineWidth = 6;
                c.beginPath();
                c.moveTo(58, 298);
                c.bezierCurveTo(132, 210, 98, 159, 149, 95);
                c.stroke();
                for (let i = 0; i < 5; i++) {
                    c.save();
                    c.translate(71 + i * 15, 273 - i * 34);
                    c.rotate(-0.55);
                    c.fillStyle = '#4c6657';
                    c.beginPath();
                    c.ellipse(0, 0, 22, 7, 0, 0, TAU);
                    c.fill();
                    c.restore();
                }
            });
            const artMat = material(
                new T.MeshBasicMaterial({
                    map: artInk,
                    toneMapped: false,
                    clippingPlanes: [cutoff],
                }),
            );
            const shippingInk = inkMap(256, 128, (c, w, h) => {
                c.fillStyle = '#f0eee1';
                c.fillRect(0, 0, w, h);
                c.fillStyle = '#233d30';
                c.font = '500 20px sans-serif';
                c.fillText('SHIP', 15, 27);
                c.fillRect(15, 40, 119, 3);
                c.fillRect(15, 49, 85, 2);
                for (let i = 0; i < 45; i++)
                    c.fillRect(15 + i * 4.9, 71, 1 + ((i * 11) % 3), 38);
                c.strokeStyle = '#233d30';
                c.lineWidth = 3;
                c.strokeRect(187, 12, 47, 42);
                c.fillRect(194, 19, 13, 11);
                c.fillRect(215, 36, 11, 11);
            });
            const shippingMat = material(
                new T.MeshBasicMaterial({
                    map: shippingInk,
                    toneMapped: false,
                    clippingPlanes: [cutoff],
                }),
            );
            const giftInk = inkMap(256, 128, (c, w, h) => {
                c.fillStyle = '#e6dfc9';
                c.fillRect(0, 0, w, h);
                c.fillStyle = '#315f50';
                c.textAlign = 'center';
                c.font = 'italic 31px serif';
                c.fillText('for you', w / 2, 59);
                c.font = '13px sans-serif';
                c.fillText('PERSONALIZED GIFT', w / 2, 91);
            });
            const giftMat = material(
                new T.MeshBasicMaterial({
                    map: giftInk,
                    toneMapped: false,
                    clippingPlanes: [cutoff],
                }),
            );
            const dimensions = [
                [1.2, 0.84, 1.04],
                [0.92, 0.8, 0.89],
                [1.16, 1.27, 0.48],
            ];
            const products = [];
            const plinths = [
                new T.InstancedMesh(drum, padMetal, 3),
                new T.InstancedMesh(drum, padTop, 3),
                new T.InstancedMesh(ring, padGlow, 3),
            ];
            for (const item of plinths) {
                item.instanceMatrix.setUsage(T.DynamicDrawUsage);
                item.frustumCulled = false;
                scene.add(item);
            }
            for (let index = 0; index < 3; index++) {
                const carrier = new T.Group();
                carrier.name = 'etsy-carrier-' + index;
                scene.add(carrier);
                const product = new T.Group();
                product.name = ['ceramic-mug', 'scented-candle', 'framed-art'][
                    index
                ];
                product.position.y = 0.127;
                carrier.add(product);
                if (index === 0) {
                    const mugParts = new Map();
                    part(mugParts, mugShape, porcelain, 0, 0, 0);
                    part(mugParts, handleShape, porcelain, 0.348, 0.39, 0);
                    part(
                        mugParts,
                        geometry(
                            new T.CylinderGeometry(
                                0.315,
                                0.313,
                                0.022,
                                lean ? 24 : 40,
                                1,
                                true,
                            ),
                        ),
                        stone,
                        0,
                        0.525,
                        0,
                    );
                    part(
                        mugParts,
                        drum,
                        stone,
                        0,
                        0.034,
                        0,
                        0.235,
                        0.015,
                        0.235,
                    );
                    bake(mugParts, product);
                } else if (index === 1) {
                    mesh(product, jarShape, vessel);
                    mesh(product, drum, wax, 0, 0.588, 0, 0.265, 0.018, 0.265);
                    mesh(
                        product,
                        cube,
                        ribbon,
                        0,
                        0.614,
                        0,
                        0.009,
                        0.034,
                        0.012,
                    );
                    mesh(
                        product,
                        sleeveShape,
                        candleLabel,
                        0,
                        0.352,
                        0,
                        0.31,
                        0.26,
                        0.31,
                    );
                    mesh(
                        product,
                        drum,
                        oak,
                        0.37,
                        0.039,
                        -0.13,
                        0.28,
                        0.065,
                        0.28,
                    ).name = 'candle-lid';
                } else {
                    product.rotation.x = -0.085;
                    const picture = new Map();
                    part(
                        picture,
                        cube,
                        oak,
                        0,
                        0.59,
                        -0.015,
                        1.02,
                        1.18,
                        0.095,
                    );
                    part(
                        picture,
                        cube,
                        porcelain,
                        0,
                        0.59,
                        0.036,
                        0.91,
                        1.07,
                        0.013,
                    );
                    part(picture, cube, oak, 0, 0.045, -0.1, 0.68, 0.073, 0.34);
                    bake(picture, product);
                    mesh(product, quad, artMat, 0, 0.59, 0.045, 0.8, 0.96);
                }
                const [w, h, d] = dimensions[index];
                const box = new T.Group();
                box.name = 'gift-box-' + index;
                carrier.add(box);
                const walls = new Map();
                part(walls, cube, carton, 0, 0.145, 0, w, 0.034, d);
                part(
                    walls,
                    cube,
                    carton,
                    -w / 2 + 0.018,
                    0.14 + h / 2,
                    0,
                    0.036,
                    h,
                    d,
                );
                part(
                    walls,
                    cube,
                    carton,
                    w / 2 - 0.018,
                    0.14 + h / 2,
                    0,
                    0.036,
                    h,
                    d,
                );
                part(
                    walls,
                    cube,
                    carton,
                    0,
                    0.14 + h / 2,
                    -d / 2 + 0.018,
                    w,
                    h,
                    0.036,
                );
                part(
                    walls,
                    cube,
                    carton,
                    0,
                    0.14 + h / 2,
                    d / 2 - 0.018,
                    w,
                    h,
                    0.036,
                );
                part(
                    walls,
                    cube,
                    ribbon,
                    0,
                    0.14 + h / 2,
                    d / 2 + 0.002,
                    0.12,
                    h,
                    0.012,
                );
                bake(walls, box);
                mesh(
                    box,
                    quad,
                    giftMat,
                    w * 0.19,
                    0.14 + h * 0.48,
                    d / 2 + 0.011,
                    w * 0.4,
                    h * 0.28,
                );
                const lid = new T.Group();
                lid.name = 'gift-lid-' + index;
                lid.position.set(0, 0.14 + h, -d / 2);
                box.add(lid);
                const lidParts = new Map();
                part(
                    lidParts,
                    panel(w + 0.045, 0.055, d + 0.045, 0.035),
                    carton,
                    0,
                    0.025,
                    d / 2,
                );
                part(
                    lidParts,
                    cube,
                    ribbon,
                    0,
                    0.055,
                    d / 2,
                    0.12,
                    0.008,
                    d + 0.045,
                );
                part(
                    lidParts,
                    cube,
                    ribbon,
                    0,
                    0.056,
                    d / 2,
                    w + 0.045,
                    0.008,
                    0.1,
                );
                bake(lidParts, lid);
                const label = mesh(
                    lid,
                    quad,
                    shippingMat,
                    -w * 0.2,
                    0.063,
                    d * 0.6,
                    w * 0.36,
                    d * 0.37,
                    -halfPi,
                );
                label.name = 'shipping-label-' + index;
                const shadow = mesh(
                    scene,
                    quad,
                    shadowMat,
                    0,
                    floorY + 0.004,
                    0,
                    1.53,
                    1.53,
                    1,
                    -halfPi,
                );
                products.push({
                    carrier,
                    product,
                    box,
                    lid,
                    label,
                    shadow,
                    jarLid: product.getObjectByName('candle-lid'),
                });
            }
            // A handful of moving signal dots follows the same route as the product displays.
            const dots = new T.InstancedMesh(
                geometry(new T.SphereGeometry(0.027, 8, 6)),
                green,
                5,
            );
            dots.instanceMatrix.setUsage(T.DynamicDrawUsage);
            dots.frustumCulled = false;
            scene.add(dots);
            const position = new T.Vector3();
            const signals = {
                creative: 0,
                listing: 0,
                inventory: 0,
                fulfillment: 0,
            };
            const workflow = {
                creative: { progress: 0, message: 'Product analyzed' },
                listing: { progress: 0, message: 'Keywords ready' },
                inventory: { progress: 0, message: 'Stock synced' },
                fulfillment: { progress: 0, message: 'Order received' },
                stage: 'Product analyzed',
            };
            const analytics = new Float32Array(16);
            const milestones = [
                [0.16, 'Product analyzed'],
                [0.3, 'Photos captured'],
                [0.52, 'Listing optimized'],
                [0.65, 'Inventory synced'],
                [0.74, 'Order received'],
                [0.83, 'Gift note added'],
                [0.9, 'Packed & labeled'],
                [1, 'Order processed'],
            ];
            function routeProgress(p) {
                if (p < 0.29) return 0;
                if (p < 0.44) return 0.35 * step(0.29, 0.44, p);
                if (p < 0.53) return 0.35;
                if (p < 0.62) return 0.35 + 0.22 * step(0.53, 0.62, p);
                if (p < 0.7) return 0.57;
                if (p < 0.79) return 0.57 + 0.2 * step(0.7, 0.79, p);
                if (p < 0.88) return 0.77;
                return 0.77 + 0.23 * step(0.88, 0.98, p);
            }
            function signalAt(p, center, width = 0.07) {
                return 1 - step(width * 0.35, width, Math.abs(p - center));
            }
            function stageProgress(p, start, length) {
                const age = (((p - start) % (1 / 3)) + 1 / 3) % (1 / 3);
                return Math.min(1, age / length);
            }
            function animate(time) {
                const lead = (time / 18) % 1;
                signals.creative =
                    signals.listing =
                    signals.inventory =
                    signals.fulfillment =
                        0;
                let research = 0,
                    photography = 0,
                    incoming = 0,
                    packing = 0;
                for (let i = 0; i < products.length; i++) {
                    const p = (lead + i / 3) % 1,
                        item = products[i];
                    const up = step(0.018, 0.105, p),
                        down = step(0.91, 0.995, p);
                    travelCurve.getPointAt(routeProgress(p), position);
                    item.carrier.position.set(
                        position.x,
                        floorY - 2.7 * (1 - up + down),
                        position.z,
                    );
                    fixture.rotation.set(0, 0, 0);
                    fixture.position.copy(item.carrier.position);
                    fixture.position.y += 0.052;
                    fixture.scale.set(0.62, 0.1, 0.62);
                    fixture.updateMatrix();
                    plinths[0].setMatrixAt(i, fixture.matrix);
                    fixture.position.y = item.carrier.position.y + 0.112;
                    fixture.scale.set(0.58, 0.025, 0.58);
                    fixture.updateMatrix();
                    plinths[1].setMatrixAt(i, fixture.matrix);
                    fixture.position.y = item.carrier.position.y + 0.074;
                    fixture.rotation.x = halfPi;
                    fixture.scale.setScalar(0.6);
                    fixture.updateMatrix();
                    plinths[2].setMatrixAt(i, fixture.matrix);
                    item.product.rotation.y = -0.18 + TAU * step(0.16, 0.29, p);
                    if (item.jarLid) {
                        const seal = step(0.67, 0.733, p);
                        item.jarLid.position.set(
                            0.37 * (1 - seal),
                            0.039 +
                                0.635 * seal +
                                Math.sin(Math.PI * seal) * 0.2,
                            -0.13 * (1 - seal),
                        );
                    }
                    // The open gift box rises around an already finished product; the lid then closes.
                    item.box.position.y = -2.9 * (1 - step(0.735, 0.79, p));
                    item.lid.rotation.x = -1.62 * (1 - step(0.8, 0.855, p));
                    const labelReveal = step(0.854, 0.88, p);
                    item.label.scale.set(
                        dimensions[i][0] * 0.36 * labelReveal,
                        dimensions[i][2] * 0.37,
                        1,
                    );
                    item.label.visible = labelReveal > 0;
                    item.shadow.position.set(
                        position.x,
                        floorY + 0.004,
                        position.z,
                    );
                    item.shadow.scale.setScalar(
                        1.53 * Math.max(0.001, up * (1 - down)),
                    );
                    item.shadow.visible = up > 0.03 && down < 0.97;
                    research = Math.max(research, signalAt(p, 0.12, 0.055));
                    photography = Math.max(
                        photography,
                        signalAt(p, 0.23, 0.075),
                    );
                    signals.creative = Math.max(
                        signals.creative,
                        signalAt(p, 0.2, 0.12),
                    );
                    signals.listing = Math.max(
                        signals.listing,
                        signalAt(p, 0.46, 0.09),
                    );
                    signals.inventory = Math.max(
                        signals.inventory,
                        signalAt(p, 0.59, 0.065),
                    );
                    incoming = Math.max(incoming, signalAt(p, 0.69, 0.045));
                    packing = Math.max(packing, signalAt(p, 0.82, 0.08));
                    signals.fulfillment = Math.max(
                        signals.fulfillment,
                        signalAt(p, 0.81, 0.13),
                    );
                }
                for (const item of plinths)
                    item.instanceMatrix.needsUpdate = true;
                scanner.visible = research > 0.06;
                scanner.position.y = 0.95 + 0.27 * (1 + Math.sin(time * 3));
                scanMat.opacity = research * 0.6;
                diffuser.emissiveIntensity = 0.18 + photography * 0.75;
                cameraRig.rotation.y =
                    -0.38 + Math.sin(time * 1.1) * 0.045 * photography;
                stockLight.emissiveIntensity = 0.25 + signals.inventory * 1.7;
                ticket.position.y = 1.57 + incoming * 0.15;
                ticket.rotation.z = -incoming * 0.028;
                coreRotor.rotation.y = time * 0.45;
                coreRotor.position.y = 1.02 + Math.sin(time * 1.6) * 0.015;
                syncRing.scale.setScalar(0.515 + 0.011 * Math.sin(time * 2.4));
                const cp = stageProgress(lead, 0.1, 0.2),
                    lp = stageProgress(lead, 0.34, 0.18),
                    ip = stageProgress(lead, 0.53, 0.13),
                    fp = stageProgress(lead, 0.68, 0.24);
                workflow.creative.progress = cp;
                workflow.creative.message =
                    cp < 0.31
                        ? 'Product analyzed'
                        : cp < 0.87
                          ? 'Capturing photos'
                          : 'Assets prepared';
                workflow.listing.progress = lp;
                workflow.listing.message =
                    lp < 0.36
                        ? 'Keywords ready'
                        : lp < 0.9
                          ? 'Optimizing listing'
                          : 'Listing optimized';
                workflow.inventory.progress = ip;
                workflow.inventory.message =
                    ip < 0.88 ? 'Syncing inventory' : 'Stock synced';
                workflow.fulfillment.progress = fp;
                workflow.fulfillment.message =
                    fp < 0.23
                        ? 'Order received'
                        : fp < 0.55
                          ? 'Gift note added'
                          : fp < 0.84
                            ? 'Packing order'
                            : 'Order processed';
                for (const [end, title] of milestones)
                    if (lead < end) {
                        workflow.stage = title;
                        break;
                    }
                fixture.rotation.set(0, 0, 0);
                for (let i = 0; i < 4; i++) {
                    const length =
                        0.045 +
                        (0.54 - i * 0.065) *
                            step(i * 0.17, i * 0.17 + 0.44, lp);
                    fixture.scale.set(length, 0.023, 0.007);
                    fixture.position.set(
                        -0.075 + length / 2,
                        0.15 - i * 0.102,
                        0.075,
                    );
                    fixture.updateMatrix();
                    listingBars.setMatrixAt(i, fixture.matrix);
                }
                listingBars.instanceMatrix.needsUpdate = true;
                for (let i = 0; i < analytics.length; i++) {
                    const x = i / (analytics.length - 1);
                    analytics[i] =
                        17 -
                        x * 12 +
                        Math.sin(x * 16 - time * 0.7) * 1.45 +
                        Math.cos(x * 23 + time * 0.4) * 0.55;
                }
                fixture.rotation.set(0, 0, 0);
                fixture.scale.set(1, 1, 1);
                for (let i = 0; i < 5; i++) {
                    const progress = (time * 0.08 + i / 5) % 1;
                    travelCurve.getPointAt(progress, position);
                    fixture.scale.setScalar(
                        step(0, 0.05, progress) * (1 - step(0.95, 1, progress)),
                    );
                    fixture.position.copy(position);
                    fixture.position.y += 0.018;
                    fixture.updateMatrix();
                    dots.setMatrixAt(i, fixture.matrix);
                }
                dots.instanceMatrix.needsUpdate = true;
            }
            const target = new T.Vector3(0, 1.13, 0.03);
            const bounds = [];
            function corners(x0, x1, y0, y1, z0, z1) {
                for (const x of [x0, x1])
                    for (const y of [y0, y1])
                        for (const z of [z0, z1])
                            bounds.push(new T.Vector3(x, y, z).sub(target));
            }
            corners(-3.7, 3.7, -0.2, 0.6, -2.25, 2.25);
            corners(-3.22, -1.03, 0.54, 2.4, -0.9, 1.4);
            corners(-0.85, 0.75, 0.54, 2.33, -1.5, -0.85);
            corners(0.7, 2.55, 0.54, 1.99, -1.5, -0.4);
            corners(-2.8, 1.35, 0.54, 2.01, -0.8, 0.95);
            corners(1.3, 2.75, 0.54, 2.64, -0.2, 1.3);
            corners(1.65, 3.53, 0.54, 2.02, 0, 1.65);
            const axis = new T.Vector3(),
                right = new T.Vector3(),
                up = new T.Vector3(),
                worldUp = new T.Vector3(0, 1, 0);
            const azimuth = 0.36,
                elevation = 0.55;
            let distance = 13;
            function pose(px, py) {
                const a = azimuth + px * 0.045,
                    e = elevation + py * 0.027;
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
                creative: new T.Vector3(-2.12, 2.3, -0.76),
                listing: new T.Vector3(-0.05, 2.25, -1.31),
                inventory: new T.Vector3(1.6, 1.16, -1.1),
                fulfillment: new T.Vector3(2.55, 0.59, 1.22),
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
                        throw new Error('Studio shader compilation failed');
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
     SECTION 2: WHAT IS ETSY AUTOMATION
====================================================================== -->
<section class="et-what-section section-padding" id="process">
    <div class="et-what-section__bg"></div>
    <div class="container-custom et-what-section__inner">
        <div class="et-what-content">
            <span class="et-what-content__eyebrow">The System</span>
            <h2 class="et-what-content__title">What is <span>Etsy Automation</span>?</h2>
            <p class="et-what-content__desc">
                Etsy Automation uses advanced AI and proprietary software to manage every aspect of your Etsy shop—from
                product research and listing optimization to inventory management, order fulfillment, and targeted ad campaigns.
            </p>
            <p class="et-what-content__desc">
                We replace manual, error-prone tasks with a 24/7 autonomous engine that works tirelessly to grow your sales
                while you focus on creating your craft.
            </p>
        </div>
        <div class="et-what-visual">
            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=1000" alt="Etsy Automation Dashboard">
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 3: WHY CHOOSE US (Font Awesome Icons Replaced)
====================================================================== -->
<section class="et-why-section section-padding" id="why">
    <div class="et-why-section__bg"></div>
    <div class="container-custom">
        <div class="et-why-header">
            <span class="et-why-header__eyebrow">The Wolf Advantage</span>
            <h2 class="et-why-header__title">Why Choose <span>Our Automation</span></h2>
        </div>
        <div class="et-why-grid">
            <div class="et-why-card">
                <span class="et-why-card__icon"><i class="fa-brands fa-etsy"></i></span>
                <h3 class="et-why-card__title">AI-Powered Intelligence</h3>
                <p class="et-why-card__desc">Our algorithms analyze market data in real-time to adjust pricing, optimize visibility, and improve listing rankings.</p>
            </div>
            <div class="et-why-card">
                <span class="et-why-card__icon"><i class="fa-solid fa-shield-halved"></i></span>
                <h3 class="et-why-card__title">Hands-Off Management</h3>
                <p class="et-why-card__desc">We handle the daily operations—order processing, inventory alerts, customer support—so you can focus on growth.</p>
            </div>
            <div class="et-why-card">
                <span class="et-why-card__icon"><i class="fa-solid fa-chart-line"></i></span>
                <h3 class="et-why-card__title">Proven Scalable Results</h3>
                <p class="et-why-card__desc">From $0 to 6-figure months, our system is built to scale alongside your business, no matter how big you get.</p>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 4: ETSY GROWTH PROCESS (Redesigned Zig-Zag Layout)
====================================================================== -->
<section class="et-process-section section-padding" id="process-flow">
    <div class="et-process-section__bg"></div>
    <div class="container-custom">
        <div class="et-process-header">
            <span class="et-process-header__eyebrow">The Blueprint</span>
            <h2 class="et-process-header__title">Your <span>Growth Process</span></h2>
        </div>
        
        <div class="et-process-timeline">
            <!-- Step 1 -->
            <div class="et-process-step">
                <div class="et-process-step__card">
                    <span class="et-process-step__badge">01</span>
                    <div class="et-process-step__text-wrapper">
                        <h3 class="et-process-step__title">Strategy & Product Research</h3>
                        <p class="et-process-step__desc">We analyze your current catalog and use AI to identify high-margin opportunities and untapped niches.</p>
                    </div>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="et-process-step">
                <div class="et-process-step__card">
                    <span class="et-process-step__badge">02</span>
                    <div class="et-process-step__text-wrapper">
                        <h3 class="et-process-step__title">Store & Listing Optimization</h3>
                        <p class="et-process-step__desc">We optimize your product listings with premium imagery, SEO-rich keywords, and persuasive copywriting.</p>
                    </div>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="et-process-step">
                <div class="et-process-step__card">
                    <span class="et-process-step__badge">03</span>
                    <div class="et-process-step__text-wrapper">
                        <h3 class="et-process-step__title">Automation Engine Deployment</h3>
                        <p class="et-process-step__desc">Our core automation system is integrated, handling your pricing, advertising, inventory, and order fulfillment.</p>
                    </div>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="et-process-step">
                <div class="et-process-step__card">
                    <span class="et-process-step__badge">04</span>
                    <div class="et-process-step__text-wrapper">
                        <h3 class="et-process-step__title">Ongoing Optimization & Scaling</h3>
                        <p class="et-process-step__desc">We continuously A/B test, adjust PPC campaigns, and refine strategies to ensure maximum ROI and market share.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 5: WHAT WE AUTOMATE (Font Awesome Icons Replaced)
====================================================================== -->
<section class="et-features-section section-padding" id="features">
    <div class="et-features-section__bg"></div>
    <div class="container-custom">
        <div class="et-features-header">
            <span class="et-features-header__eyebrow">The Stack</span>
            <h2 class="et-features-header__title">What We <span>Automate</span></h2>
        </div>
        <div class="et-features-grid">
            <div class="et-feature-card">
                <span class="et-feature-card__icon"><i class="fa-solid fa-box-open"></i></span>
                <h3 class="et-feature-card__title">Product Research</h3>
                <p class="et-feature-card__desc">AI-driven analysis to uncover winning products with high demand and low competition.</p>
            </div>
            <div class="et-feature-card">
                <span class="et-feature-card__icon"><i class="fa-solid fa-pen-to-square"></i></span>
                <h3 class="et-feature-card__title">Listing Optimization</h3>
                <p class="et-feature-card__desc">Automatic keyword integration, high-conversion copy, and image optimization for top rankings.</p>
            </div>
            <div class="et-feature-card">
                <span class="et-feature-card__icon"><i class="fa-solid fa-warehouse"></i></span>
                <h3 class="et-feature-card__title">Inventory Management</h3>
                <p class="et-feature-card__desc">Real-time stock tracking, automated reorder alerts, and supply chain synchronization.</p>
            </div>
            <div class="et-feature-card">
                <span class="et-feature-card__icon"><i class="fa-solid fa-paintbrush"></i></span>
                <h3 class="et-feature-card__title">Creative Content Automation</h3>
                <p class="et-feature-card__desc">Smart tools for managing digital products, variations, and creative asset optimization.</p>
            </div>
            <div class="et-feature-card">
                <span class="et-feature-card__icon"><i class="fa-solid fa-truck-fast"></i></span>
                <h3 class="et-feature-card__title">Order Fulfillment</h3>
                <p class="et-feature-card__desc">Seamless integration with fulfillment systems to automate shipping and tracking updates.</p>
            </div>
            <div class="et-feature-card">
                <span class="et-feature-card__icon"><i class="fa-regular fa-comments"></i></span>
                <h3 class="et-feature-card__title">Customer Support</h3>
                <p class="et-feature-card__desc">Automated response systems for common inquiries, ensuring 24/7 buyer satisfaction.</p>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 6: AI DASHBOARD
====================================================================== -->
<section class="et-dashboard-section" id="dashboard">
    <div class="et-dashboard-section__bg"></div>
    <div class="container-custom">
        <div class="et-dashboard-header">
            <span class="et-dashboard-header__eyebrow">Live Intelligence</span>
            <h2 class="et-dashboard-header__title">The <span>AI Command Center</span></h2>
        </div>

        <div class="et-dashboard-mockup">
            <div class="et-dashboard-mockup__header">
                <div class="et-dashboard-mockup__title">Etsy Automation Hub</div>
                <div class="et-dashboard-mockup__status">System Active</div>
            </div>
            <div class="et-dashboard-grid">
                <div class="et-dash-widget">
                    <span class="et-dash-widget__label">Revenue</span>
                    <span class="et-dash-widget__value">$42,580</span>
                    <span class="et-dash-widget__change">+12.5% vs last month</span>
                    <div class="et-dash-widget__graph">
                        <span style="height: 15px;"></span><span style="height: 22px;"></span><span style="height: 18px;"></span><span style="height: 30px;"></span><span style="height: 25px;"></span>
                    </div>
                </div>
                <div class="et-dash-widget">
                    <span class="et-dash-widget__label">Orders</span>
                    <span class="et-dash-widget__value">1,284</span>
                    <span class="et-dash-widget__change">+8.2% vs last month</span>
                    <div class="et-dash-widget__graph">
                        <span style="height: 12px;"></span><span style="height: 18px;"></span><span style="height: 24px;"></span><span style="height: 15px;"></span><span style="height: 28px;"></span>
                    </div>
                </div>
                <div class="et-dash-widget">
                    <span class="et-dash-widget__label">Conversion Rate</span>
                    <span class="et-dash-widget__value">9.8%</span>
                    <span class="et-dash-widget__change">+1.4% vs last month</span>
                    <div class="et-dash-widget__graph">
                        <span style="height: 10px;"></span><span style="height: 14px;"></span><span style="height: 20px;"></span><span style="height: 16px;"></span><span style="height: 22px;"></span>
                    </div>
                </div>
                <div class="et-dash-widget">
                    <span class="et-dash-widget__label">Inventory Health</span>
                    <span class="et-dash-widget__value">92%</span>
                    <span class="et-dash-widget__change">Optimal</span>
                    <div class="et-dash-widget__graph">
                        <span style="height: 18px;"></span><span style="height: 24px;"></span><span style="height: 20px;"></span><span style="height: 28px;"></span><span style="height: 22px;"></span>
                    </div>
                </div>
                <div class="et-dash-widget">
                    <span class="et-dash-widget__label">ACOS (PPC)</span>
                    <span class="et-dash-widget__value">14.2%</span>
                    <span class="et-dash-widget__change">-2.1% vs last month</span>
                    <div class="et-dash-widget__graph">
                        <span style="height: 8px;"></span><span style="height: 12px;"></span><span style="height: 16px;"></span><span style="height: 10px;"></span><span style="height: 6px;"></span>
                    </div>
                </div>
                <div class="et-dash-widget">
                    <span class="et-dash-widget__label">Active Listings</span>
                    <span class="et-dash-widget__value">2,450</span>
                    <span class="et-dash-widget__change">+45 New this week</span>
                    <div class="et-dash-widget__graph">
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
<section class="et-trust-section" id="trust">
    <div class="et-trust-section__bg"></div>
    <div class="container-custom">
        <div class="et-trust-stats">
            <div class="et-trust-stat">
                <span class="et-trust-stat__number"><span class="counter" data-target="500">0</span>+</span>
                <span class="et-trust-stat__label">Brands Automated</span>
            </div>
            <div class="et-trust-stat">
                <span class="et-trust-stat__number">$<span class="counter" data-target="100">0</span>M+</span>
                <span class="et-trust-stat__label">Revenue Managed</span>
            </div>
            <div class="et-trust-stat">
                <span class="et-trust-stat__number"><span class="counter" data-target="98">0</span>%</span>
                <span class="et-trust-stat__label">Operational Efficiency</span>
            </div>
            <div class="et-trust-stat">
                <span class="et-trust-stat__number"><span class="counter" data-target="4.8">0</span>x</span>
                <span class="et-trust-stat__label">Average ROI Growth</span>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 8: CLIENT SUCCESS STORIES
====================================================================== -->
<section class="et-testimonials-section section-padding" id="testimonials">
    <div class="et-testimonials-section__bg"></div>
    <div class="container-custom">
        <div class="et-testimonials-header">
            <span class="et-testimonials-header__eyebrow">Success Stories</span>
            <h2 class="et-testimonials-header__title">What Our <span>Clients Say</span></h2>
        </div>
        <div class="et-testimonials-grid">
            <div class="et-testimonial-card">
                <div class="et-testimonial-card__stars">★★★★★</div>
                <div class="et-testimonial-card__quote">“Wolf Commerce transformed our Etsy business. Sales tripled in 3 months. The automation is next-level.”</div>
                <div class="et-testimonial-card__author">
                    <div class="et-testimonial-card__avatar">JD</div>
                    <div>
                        <span class="et-testimonial-card__name">James D.</span>
                        <span class="et-testimonial-card__role">Founder, NutriBrand</span>
                    </div>
                </div>
            </div>
            <div class="et-testimonial-card">
                <div class="et-testimonial-card__stars">★★★★★</div>
                <div class="et-testimonial-card__quote">“The AI-driven ad optimization alone saved us 30% on ad spend while doubling conversions. Worth every penny.”</div>
                <div class="et-testimonial-card__author">
                    <div class="et-testimonial-card__avatar">MT</div>
                    <div>
                        <span class="et-testimonial-card__name">Marcus T.</span>
                        <span class="et-testimonial-card__role">CMO, FitFuel</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 9: FAQ
====================================================================== -->
<section class="et-faq-section" id="faq">
    <div class="et-faq-section__bg"></div>
    <div class="container-custom et-faq-inner">
        <div class="et-faq-header">
            <span class="et-faq-header__eyebrow">Questions</span>
            <h2 class="et-faq-header__title">Frequently Asked <span>Questions</span></h2>
        </div>
        <div class="et-faq-list">
            <div class="et-faq-item active">
                <div class="et-faq-question">What exactly does Etsy Automation include? <span class="icon">+</span></div>
                <div class="et-faq-answer">
                    <p>It includes full-spectrum management: product research, listing optimization, inventory sync, order fulfillment, creative content automation, and 24/7 account monitoring.</p>
                </div>
            </div>
            <div class="et-faq-item">
                <div class="et-faq-question">How long does setup take? <span class="icon">+</span></div>
                <div class="et-faq-answer">
                    <p>Most shops are fully onboarded and automated within 2-4 weeks, depending on the size of your catalog.</p>
                </div>
            </div>
            <div class="et-faq-item">
                <div class="et-faq-question">Do I own my store and data? <span class="icon">+</span></div>
                <div class="et-faq-answer">
                    <p>Absolutely. You retain full ownership. We simply provide the automation infrastructure and strategic support.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 10: FINAL CTA
====================================================================== -->
<section class="et-cta-section" id="cta">
    <div class="et-cta-section__bg"></div>
    <div class="container-custom et-cta-inner">
        <h2 class="et-cta-title">Ready to Dominate <br><span>Your Etsy Shop?</span></h2>
        <p class="et-cta-desc">Join the brands that have already harnessed the power of autonomous Etsy automation. Let's build your unfair advantage.</p>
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
    gsap.to('.et-hero__content', {
        opacity: 1,
        y: 0,
        duration: 1,
        ease: 'power3.out'
    });
    gsap.to('.et-hero__visual', {
        opacity: 1,
        x: 0,
        duration: 1,
        delay: 0.2,
        ease: 'power3.out'
    });

    // 2. Section 2: What is Automation
    gsap.to('.et-what-content', {
        scrollTrigger: {
            trigger: '.et-what-content',
            start: 'top 80%'
        },
        opacity: 1,
        x: 0,
        duration: 0.8,
        ease: 'power2.out'
    });
    gsap.to('.et-what-visual', {
        scrollTrigger: {
            trigger: '.et-what-visual',
            start: 'top 80%'
        },
        opacity: 1,
        x: 0,
        duration: 0.8,
        delay: 0.1,
        ease: 'power2.out'
    });

    // 3. Section 3: Why Choose Us & Section 5: Features
    gsap.utils.toArray('.et-why-header, .et-features-header, .et-process-header').forEach(el => {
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

    gsap.utils.toArray('.et-why-card, .et-feature-card').forEach((card, i) => {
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
    gsap.utils.toArray('.et-process-step').forEach((step, i) => {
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
    gsap.to('.et-dashboard-header', {
        scrollTrigger: {
            trigger: '.et-dashboard-header',
            start: 'top 80%'
        },
        opacity: 1,
        y: 0,
        duration: 0.8,
        ease: 'power3.out'
    });
    gsap.to('.et-dashboard-mockup', {
        scrollTrigger: {
            trigger: '.et-dashboard-mockup',
            start: 'top 80%'
        },
        opacity: 1,
        y: 0,
        duration: 1,
        delay: 0.2,
        ease: 'power3.out'
    });

    // 6. Section 7: Trust Stats Counters
    gsap.utils.toArray('.et-trust-stat').forEach((stat, i) => {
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
    gsap.utils.toArray('.et-testimonial-card').forEach((card, i) => {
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
    gsap.to('.et-faq-header', {
        scrollTrigger: {
            trigger: '.et-faq-header',
            start: 'top 80%'
        },
        opacity: 1,
        y: 0,
        duration: 0.8,
        ease: 'power3.out'
    });
    document.querySelectorAll('.et-faq-question').forEach(question => {
        question.addEventListener('click', function() {
            const item = this.parentElement;
            const isActive = item.classList.contains('active');
            document.querySelectorAll('.et-faq-item').forEach(i => i.classList.remove('active'));
            if (!isActive) item.classList.add('active');
        });
    });

    // 9. Section 10: Final CTA
    gsap.to('.et-cta-inner', {
        scrollTrigger: {
            trigger: '.et-cta-inner',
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