<?php $wolfSeoPage = 'ebay-automation.php';
include __DIR__ . '/header.php'; ?>

<!-- Font Awesome 6 CDN for Real Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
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
    .eb-hero {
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
    .eb-hero__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 40%, rgba(7, 214, 160, 0.08), transparent 70%);
    }

    .eb-hero__bg::before {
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

    .eb-hero__inner {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 60px;
    }

    .eb-hero__content {
        flex: 1 1 50%;
        opacity: 0;
        transform: translateY(30px);
    }

    .eb-hero__badge {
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

    .eb-hero__badge::before,
    .eb-hero__badge::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .eb-hero__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(42px, 5vw, 72px);
        line-height: 1.05;
        letter-spacing: -0.02em;
        color: var(--ink);
        margin-bottom: 24px;
    }

    .eb-hero__title span {
        color: var(--pink);
        text-shadow: 0 0 40px rgba(7, 214, 160, 0.15);
    }

    .eb-hero__desc {
        font-family: 'Poppins', sans-serif;
        font-size: clamp(16px, 1.1vw, 18px);
        line-height: 1.7;
        color: var(--muted);
        max-width: 520px;
        margin-bottom: 36px;
    }

    .eb-hero__cta-group {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
    }

    /* Primary Visual: Premium Illustration */
    .eb-hero__visual {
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

    .eb-hero__visual img {
        width: 120%;
        max-width: 900px;
        height: auto;
        border-radius: 32px;
        /* box-shadow: 0 30px 80px rgba(0, 0, 0, 0.6), 0 0 60px rgba(7, 214, 160, 0.05); */
        transform: rotateY(-5deg) rotateX(5deg);
        transition: transform 0.6s ease;
    }

    .eb-hero__visual:hover img {
        transform: rotateY(0deg) rotateX(0deg) scale(1.02);
    }

    @media (max-width: 1024px) {
        .eb-hero {
            min-height: auto;
        }

        .eb-hero__inner {
            flex-direction: column;
            text-align: center;
        }

        .eb-hero__desc {
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
        }

        .eb-hero__cta-group {
            justify-content: center;
        }

        .eb-hero__visual {
            height: auto;
            margin-top: 40px;
        }

        .eb-hero__visual img {
            max-width: 80%;
            transform: none;
        }

        .eb-hero__visual:hover img {
            transform: scale(1.02);
        }
    }

    /* =====================================================================
       SECTION 2: WHAT IS EBAY AUTOMATION (Split Layout)
    ====================================================================== */
    .eb-what-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
    }

    .eb-what-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 70% 50% at 10% 50%, rgba(7, 214, 160, 0.04), transparent 60%);
    }

    .eb-what-section__inner {
        display: flex;
        align-items: center;
        gap: 80px;
    }

    .eb-what-content {
        flex: 1;
        opacity: 0;
        transform: translateX(-30px);
    }

    .eb-what-content__eyebrow {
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

    .eb-what-content__eyebrow::before,
    .eb-what-content__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .eb-what-content__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(36px, 4vw, 52px);
        line-height: 1.08;
        color: var(--ink);
        margin-bottom: 20px;
    }

    .eb-what-content__title span {
        color: var(--pink);
    }

    .eb-what-content__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 16px;
        line-height: 1.7;
        color: var(--muted);
        margin-bottom: 24px;
    }

    .eb-what-visual {
        flex: 1;
        opacity: 0;
        transform: translateX(30px);
    }

    .eb-what-visual img {
        width: 100%;
        border-radius: 32px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    @media (max-width: 1024px) {
        .eb-what-section__inner {
            flex-direction: column-reverse;
            gap: 50px;
            text-align: center;
        }

        .eb-what-content__desc {
            max-width: 100%;
        }

        .eb-what-content__eyebrow {
            justify-content: center;
        }
    }

    /* =====================================================================
       SECTION 3: WHY CHOOSE US (Comparison Cards)
    ====================================================================== */
    .eb-why-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
    }

    .eb-why-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 30%, rgba(7, 214, 160, 0.06), transparent 70%);
    }

    .eb-why-header {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 60px;
        opacity: 0;
        transform: translateY(30px);
    }

    .eb-why-header__eyebrow {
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

    .eb-why-header__eyebrow::before,
    .eb-why-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .eb-why-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 50px);
        line-height: 1.08;
        color: var(--ink);
    }

    .eb-why-header__title span {
        color: var(--pink);
    }

    .eb-why-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }

    .eb-why-card {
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

    .eb-why-card::before {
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

    .eb-why-card:hover {
        transform: translateY(-8px) scale(1.02);
        border-color: rgba(7, 214, 160, 0.1);
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5), 0 0 40px rgba(7, 214, 160, 0.05);
    }

    .eb-why-card:hover::before {
        opacity: 1;
    }

    .eb-why-card__icon {
        font-size: 32px;
        display: block;
        margin-bottom: 16px;
        transition: transform 0.5s;
    }

    .eb-why-card__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 22px;
        color: var(--ink);
        margin-bottom: 10px;
    }

    .eb-why-card__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        color: var(--muted);
        line-height: 1.6;
    }

    @media (max-width: 1024px) {
        .eb-why-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .eb-why-grid {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       SECTION 4: GROWTH PROCESS (Redesigned Zig-Zag Timeline)
    ====================================================================== */
    .eb-process-section {
        background: linear-gradient(45deg, #0d40378f, transparent);
        position: relative;
        overflow: hidden;
        isolation: isolate;
        padding: 80px 0 80px;
    }

    .eb-process-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 70% 50% at 50% 50%, rgba(7, 214, 160, 0.05), transparent 70%);
    }

    .eb-process-header {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 60px;
        opacity: 0;
        transform: translateY(30px);
    }

    .eb-process-header__eyebrow {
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

    .eb-process-header__eyebrow::before,
    .eb-process-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .eb-process-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08;
        color: var(--ink);
    }

    .eb-process-header__title span {
        color: var(--pink);
    }

    /* --- ZIG-ZAG TIMELINE LAYOUT --- */
    .eb-process-timeline {
        position: relative;
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 0;
    }

    /* Central Vertical Line */
    .eb-process-timeline::before {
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
    .eb-process-timeline::after {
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
    .eb-process-step {
        position: relative;
        width: 50%;
        padding: 0 60px 60px 0;
        opacity: 0;
        transform: translateY(40px) scale(0.95);
        transition: all 0.4s;
    }

    /* Alternate Layout (Zig-Zag) */
    .eb-process-step:nth-child(odd) {
        margin-left: 0;
        padding: 0 60px 60px 0;
        text-align: right;
    }
    .eb-process-step:nth-child(even) {
        margin-left: 50%;
        padding: 0 0 60px 60px;
        text-align: left;
    }

    /* Step Cards */
    .eb-process-step__card {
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
    .eb-process-step__card:hover {
        transform: translateY(-6px) scale(1.02);
        border-color: rgba(7, 214, 160, 0.15);
        box-shadow: 0 30px 70px rgba(0,0,0,0.5), 0 0 40px rgba(7, 214, 160, 0.05);
    }

    /* Step Number Badge (Left/Right aligned) */
    .eb-process-step__badge {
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
    .eb-process-step__card:hover .eb-process-step__badge {
        background: rgba(7, 214, 160, 0.2);
        box-shadow: 0 0 30px rgba(7,214,160,0.2);
        transform: scale(1.05) rotate(-5deg);
    }

    /* Alternate Badge Alignment */
    .eb-process-step:nth-child(odd) .eb-process-step__badge {
        float: right;
        margin-left: 14px;
        margin-right: 0;
    }
    .eb-process-step:nth-child(even) .eb-process-step__badge {
        float: left;
        margin-right: 14px;
        margin-left: 0;
    }

    /* Text Wrapper to clear float */
    .eb-process-step__text-wrapper {
        overflow: hidden; /* Clearfix for float */
    }

    .eb-process-step__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 22px;
        color: var(--ink);
        margin-bottom: 6px;
        display: block;
    }

    .eb-process-step__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        color: var(--muted);
        line-height: 1.6;
        display: block;
    }

    /* Connecting Dots on the Line */
    .eb-process-step::before {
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
    .eb-process-step:nth-child(odd)::before { right: -7px; }
    .eb-process-step:nth-child(even)::before { left: -7px; }

    /* Connector Lines to the Center */
    .eb-process-step::after {
        content: '';
        position: absolute;
        top: 36px;
        height: 2px;
        width: 30px;
        background: rgba(7, 214, 160, 0.2);
    }
    .eb-process-step:nth-child(odd)::after { right: -22px; }
    .eb-process-step:nth-child(even)::after { left: -22px; }

    /* --- Responsive: Tablet & Mobile --- */
    @media (max-width: 1024px) {
        .eb-process-step {
            width: 100%;
            padding: 0 0 40px 0 !important;
            margin-left: 0 !important;
            text-align: left !important;
        }
        .eb-process-timeline::before { left: 20px; }
        .eb-process-timeline::after { left: 20px; transform: translateX(-50%); }
        .eb-process-step::before { left: 12px !important; right: auto !important; top: 22px; }
        .eb-process-step::after { display: none; }
        .eb-process-step__card { padding: 24px 20px 20px 40px; }
        .eb-process-step__badge { float: none !important; margin: 0 0 12px 0 !important; }
    }

    /* =====================================================================
       SECTION 5: WHAT WE AUTOMATE (Icon Grid)
    ====================================================================== */
    .eb-features-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
    }

    .eb-features-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 90% 30%, rgba(7, 214, 160, 0.05), transparent 60%);
    }

    .eb-features-header {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 60px;
        opacity: 0;
        transform: translateY(30px);
    }

    .eb-features-header__eyebrow {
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

    .eb-features-header__eyebrow::before,
    .eb-features-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .eb-features-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08;
        color: var(--ink);
    }

    .eb-features-header__title span {
        color: var(--pink);
    }

    .eb-features-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .eb-feature-card {
        padding: 30px 24px;
        border-radius: 24px;
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.03), rgba(255, 255, 255, 0.005));
        border: 1px solid rgba(255, 255, 255, 0.04);
        text-align: center;
        transform: translateY(30px) scale(0.95);
        opacity: 0;
        transition: all 0.5s cubic-bezier(0.2, 0.9, 0.3, 1.2);
    }

    .eb-feature-card:hover {
        transform: translateY(-6px) scale(1.02);
        border-color: rgba(7, 214, 160, 0.1);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
    }

    .eb-feature-card__icon {
        font-size: 36px;
        display: block;
        margin-bottom: 12px;
        transition: transform 0.5s;
    }

    .eb-feature-card:hover .eb-feature-card__icon {
        transform: scale(1.2) rotateY(-15deg);
    }

    .eb-feature-card__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 18px;
        color: var(--ink);
        margin-bottom: 6px;
    }

    .eb-feature-card__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        color: var(--muted);
        line-height: 1.5;
    }

    @media (max-width: 1024px) {
        .eb-features-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .eb-features-grid {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       SECTION 6: AI DASHBOARD (Visual Mockup)
    ====================================================================== */
    .eb-dashboard-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
        padding: 60px 0 60px;
    }

    .eb-dashboard-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 50%, rgba(7, 214, 160, 0.08), transparent 70%);
    }

    .eb-dashboard-header {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 50px;
        opacity: 0;
        transform: translateY(30px);
    }

    .eb-dashboard-header__eyebrow {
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

    .eb-dashboard-header__eyebrow::before,
    .eb-dashboard-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .eb-dashboard-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08;
        color: var(--ink);
    }

    .eb-dashboard-header__title span {
        color: var(--pink);
    }

    /* CSS-Coded Dashboard Mockup (Replaces Illustration) */
    .eb-dashboard-mockup {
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

    .eb-dashboard-mockup:hover {
        transform: rotateX(2deg) scale(1.01);
        border-color: rgba(7, 214, 160, 0.1);
    }

    .eb-dashboard-mockup__header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        padding-bottom: 20px;
    }

    .eb-dashboard-mockup__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 20px;
        color: var(--ink);
    }

    .eb-dashboard-mockup__status {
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

    .eb-dashboard-mockup__status::before {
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

    .eb-dashboard-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .eb-dash-widget {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.04);
        border-radius: 20px;
        padding: 20px;
        transition: all 0.4s;
    }

    .eb-dash-widget:hover {
        border-color: rgba(7, 214, 160, 0.1);
        background: rgba(255, 255, 255, 0.04);
        transform: translateY(-4px);
    }

    .eb-dash-widget__label {
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .eb-dash-widget__value {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 28px;
        color: var(--ink);
        display: block;
        margin: 8px 0 4px;
    }

    .eb-dash-widget__change {
        font-size: 13px;
        font-weight: 600;
        color: var(--pink);
    }

    .eb-dash-widget__graph {
        display: flex;
        align-items: flex-end;
        gap: 4px;
        height: 30px;
        margin-top: 10px;
    }

    .eb-dash-widget__graph span {
        width: 4px;
        border-radius: 2px;
        background: rgba(7, 214, 160, 0.2);
        height: 10px;
    }

    @media (max-width: 1024px) {
        .eb-dashboard-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .eb-dashboard-mockup {
            padding: 20px;
        }

        .eb-dashboard-grid {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       SECTION 7: TRUST & STATISTICS (Animated Counters)
    ====================================================================== */
    .eb-trust-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
        padding: 60px 0 60px;
    }

    .eb-trust-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 70% 50% at 50% 30%, rgba(7, 214, 160, 0.04), transparent 70%);
    }

    .eb-trust-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
        text-align: center;
        max-width: 1280px;
        margin: 0 auto;
    }

    .eb-trust-stat {
        padding: 40px 20px;
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.04);
        transform: translateY(30px);
        opacity: 0;
        transition: all 0.4s;
    }

    .eb-trust-stat:hover {
        transform: translateY(-4px);
        border-color: rgba(7, 214, 160, 0.1);
    }

    .eb-trust-stat__number {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(32px, 3vw, 48px);
        color: var(--ink);
        display: block;
        margin-bottom: 4px;
    }

    .eb-trust-stat__number span {
        color: var(--pink);
    }

    .eb-trust-stat__label {
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    @media (max-width: 1024px) {
        .eb-trust-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .eb-trust-stats {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       SECTION 8: CLIENT SUCCESS (Premium Testimonials)
    ====================================================================== */
    .eb-testimonials-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
    }

    .eb-testimonials-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 50% 40% at 70% 30%, rgba(7, 214, 160, 0.04), transparent 70%);
    }

    .eb-testimonials-header {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 60px;
        opacity: 1;
        transform: translateY(30px);
    }

    .eb-testimonials-header__eyebrow {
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

    .eb-testimonials-header__eyebrow::before,
    .eb-testimonials-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .eb-testimonials-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08;
        color: var(--ink);
    }

    .eb-testimonials-header__title span {
        color: var(--pink);
    }

    .eb-testimonials-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
        max-width: 1100px;
        margin: 0 auto;
    }

    .eb-testimonial-card {
        padding: 40px;
        border-radius: 28px;
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.04), rgba(255, 255, 255, 0.01));
        border: 1px solid rgba(255, 255, 255, 0.04);
        backdrop-filter: blur(12px);
        transform: translateY(30px);
        opacity: 0;
        transition: all 0.5s;
    }

    .eb-testimonial-card:hover {
        transform: translateY(-6px);
        border-color: rgba(7, 214, 160, 0.1);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
    }

    .eb-testimonial-card__stars {
        color: var(--pink);
        font-size: 18px;
        margin-bottom: 14px;
    }

    .eb-testimonial-card__quote {
        font-family: 'Poppins', sans-serif;
        font-size: 16px;
        font-style: italic;
        color: var(--muted);
        line-height: 1.7;
        margin-bottom: 20px;
    }

    .eb-testimonial-card__author {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .eb-testimonial-card__avatar {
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

    .eb-testimonial-card__name {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        color: var(--ink);
        display: block;
    }

    .eb-testimonial-card__role {
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        color: var(--muted);
    }

    @media (max-width: 760px) {
        .eb-testimonials-grid {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       SECTION 9: FAQ (Premium Accordion)
    ====================================================================== */
    .eb-faq-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
        padding: 60px 0 60px;
    }

    .eb-faq-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 20%, rgba(7, 214, 160, 0.04), transparent 70%);
    }

    .eb-faq-inner {
        max-width: 800px;
        margin: 0 auto;
    }

    .eb-faq-header {
        text-align: center;
        margin-bottom: 50px;
        opacity: 0;
        transform: translateY(30px);
    }

    .eb-faq-header__eyebrow {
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

    .eb-faq-header__eyebrow::before,
    .eb-faq-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .eb-faq-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 48px);
        line-height: 1.08;
        color: var(--ink);
    }

    .eb-faq-header__title span {
        color: var(--pink);
    }

    .eb-faq-item {
        border-bottom: 1px solid rgba(255, 255, 255, 0.04);
        transition: border-color 0.3s;
    }

    .eb-faq-item:hover {
        border-color: rgba(7, 214, 160, 0.15);
    }

    .eb-faq-question {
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

    .eb-faq-question:hover {
        color: var(--pink);
    }

    .eb-faq-question .icon {
        font-size: 24px;
        color: var(--pink);
        transition: transform 0.4s cubic-bezier(0.2, 0.9, 0.3, 1.2);
        flex-shrink: 0;
        margin-left: 16px;
    }

    .eb-faq-item.active .eb-faq-question .icon {
        transform: rotate(45deg);
    }

    .eb-faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.5s cubic-bezier(0.2, 0.9, 0.3, 1.2), opacity 0.4s ease, padding 0.4s ease;
        opacity: 0;
        padding: 0 0 0 0;
    }

    .eb-faq-item.active .eb-faq-answer {
        max-height: 200px;
        opacity: 1;
        padding: 0 0 24px 0;
    }

    .eb-faq-answer p {
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        color: var(--muted);
        line-height: 1.7;
    }

    /* =====================================================================
       SECTION 10: FINAL CTA
    ====================================================================== */
    .eb-cta-section {
        position: relative;
        width: 100%;
        padding: 60px 0;
        background: linear-gradient(45deg, #0d40378f, transparent);
        overflow: hidden;
        isolation: isolate;
        text-align: center;
    }

    .eb-cta-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 50%, rgba(7, 214, 160, 0.08), transparent 70%);
    }

    .eb-cta-section__bg::before {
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

    .eb-cta-inner {
        max-width: 800px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
        opacity: 0;
        transform: translateY(30px);
    }

    .eb-cta-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(36px, 5vw, 48px);
        line-height: 1.08;
        color: var(--ink);
        margin-bottom: 20px;
    }

    .eb-cta-title span {
        color: var(--pink);
    }

    .eb-cta-desc {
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
        .eb-hero__visual{
            margin-top: 0px;
        }
        .eb-hero__visual img{
            max-width: 100%;
        }
        .eb-hero{
                padding: 170px 0 10px;
        }
        .eb-what-section__inner{
            flex-direction: column;
        }
        .eb-hero__title {
            font-size: 28px;
        }

        .eb-why-card,
        .eb-feature-card,
        .eb-testimonial-card {
            padding: 24px 16px;
        }

        .eb-dashboard-mockup {
            padding: 16px;
        }

        .eb-cta-title {
            font-size: 26px;
        }
        .eb-process-step__title{
            font-size: 20px;
        }
        .eb-cta-desc{
            font-size: 14px;
        }
        .eb-process-step__desc{
            font-size: 14px;
        }
        .eb-trust-section{
            padding: 0px 0 0px;
        }
        .btn-primary-wolf,
        .btn-outline-wolf {
            width: 100%;
            text-align: center;
        }
    }

    /* The photograph stays in its original flex slot until WebGL has painted. */
    .eb-hero__visual[data-eb-engine-fit] { min-width: 0; }
    .eb-hero__visual[data-eb-engine-ready] > img { visibility: hidden; }

    .eb-hero__visual .eb-engine {
        position: absolute;
        inset: 0;
        z-index: 1;
        display: grid;
        grid-template-rows: auto minmax(0, 1fr) auto auto;
        box-sizing: border-box;
        padding: 22px 0;
        font-family: 'Poppins', sans-serif;
        text-align: left;
        color: var(--ink);
        visibility: hidden;
        isolation: isolate;
        pointer-events: none;
    }
    .eb-hero__visual[data-eb-engine-ready] .eb-engine { visibility: visible; }
    .eb-engine .eb-engine__row {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 8px;
        padding: 0 4%;
        min-width: 0;
    }
    .eb-engine .eb-engine__row--lower { align-items: flex-start; }
    .eb-engine .eb-engine__module {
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
    .eb-engine .eb-engine__module[data-signal] { border-color: rgba(7,214,160,.46); }
    .eb-engine .eb-engine__icon {
        display: block;
        width: 21px;
        height: 21px;
        fill: none;
        stroke: var(--pink);
        stroke-width: 1.4;
        stroke-linecap: round;
        stroke-linejoin: round;
    }
    .eb-engine .eb-engine__name,
    .eb-engine .eb-engine__detail { display: block; white-space: nowrap; }
    .eb-engine .eb-engine__name { font-size: 12px; font-weight: 600; line-height: 1.35; color: var(--ink); }
    .eb-engine .eb-engine__detail { margin-top: 2px; font-size: 10px; font-weight: 400; line-height: 1.4; color: var(--muted); }
    .eb-engine .eb-engine__module[data-signal] .eb-engine__detail { color: #b6e4d6; }
    .eb-engine .eb-engine__field {
        position: relative;
        min-width: 0;
        min-height: 0;
        background: radial-gradient(ellipse 62% 49% at 50% 62%, rgba(7,214,160,.11), transparent 79%);
    }
    .eb-engine .eb-engine__canvas, .eb-engine .eb-engine__wires {
        position: absolute;
        inset: 0;
        display: block;
        width: 100%;
        height: 100%;
    }
    .eb-engine .eb-engine__wire { fill: none; stroke: #36685b; stroke-width: 1; }
    .eb-engine .eb-engine__packet {
        fill: none;
        stroke: var(--pink);
        stroke-width: 1.45;
        stroke-linecap: round;
        stroke-dasharray: .075 .925;
        opacity: 0;
        animation: eb-engine-wire 2.2s linear infinite;
    }
    .eb-engine [data-signal] > .eb-engine__packet { opacity: .86; }
    .eb-engine .eb-engine__terminal { fill: var(--pink); stroke: #14382e; stroke-width: 1; }
    @keyframes eb-engine-wire { to { stroke-dashoffset: -1; } }
    .eb-engine .eb-engine__sales {
        display: grid;
        grid-template-columns: minmax(0,1fr) 34px;
        gap: 8px;
        align-items: center;
    }
    .eb-engine .eb-engine__chart { display: block; width: 34px; height: 24px; overflow: visible; }
    .eb-engine .eb-engine__trace {
        stroke-dasharray: .18 .82;
        animation: eb-engine-wire 3.6s ease-in-out infinite;
    }
    .eb-engine:not([data-running]) .eb-engine__packet,
    .eb-engine:not([data-running]) .eb-engine__trace { animation-play-state: paused; }
    .eb-engine .eb-engine__control {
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
    .eb-engine .eb-engine__control:hover, .eb-engine .eb-engine__control:focus-visible {
        border-color: var(--pink);
        color: var(--pink);
    }
    .eb-engine .eb-engine__control:focus-visible { outline: 2px solid var(--pink); outline-offset: 2px; }
    .eb-engine .eb-engine__control svg { display: block; width: 13px; height: 13px; fill: currentColor; }
    .eb-engine .eb-engine__control [data-play],
    .eb-engine .eb-engine__control[data-paused] [data-pause] { display: none; }
    .eb-engine .eb-engine__control[data-paused] [data-play] { display: inline; }
    @media (max-width: 1024px) {
        .eb-hero__visual[data-eb-engine-fit] {
            flex: none;
            width: min(100%, 710px);
            height: clamp(260px, 60vw, 465px);
        }
        .eb-hero__visual .eb-engine { padding: 13px 0; }
    }
    @media (max-width: 576px) {
        .eb-hero__visual[data-eb-engine-fit] { height: clamp(300px, 85vw, 405px); }
        .eb-hero__visual .eb-engine { padding: 4px 0 9px; }
        .eb-engine .eb-engine__row { padding: 0 1px; gap: 4px; }
        .eb-engine .eb-engine__module { grid-template-columns: 16px auto; gap: 5px; padding: 7px; border-radius: 8px; }
        .eb-engine .eb-engine__icon { width: 16px; height: 16px; }
        .eb-engine .eb-engine__name { font-size: 11px; }
        .eb-engine .eb-engine__detail { font-size: 10px; }
        .eb-engine .eb-engine__sales { gap: 4px; grid-template-columns: auto 26px; }
        .eb-engine .eb-engine__chart { width: 26px; height: 18px; }
        .eb-engine .eb-engine__row--lower [data-module="pricing"] { flex: 1.16 1 0; }
        .eb-engine .eb-engine__row--lower [data-module="fulfillment"] { flex: .84 1 0; }
        .eb-engine .eb-engine__control { flex-basis: 32px; width: 32px; height: 32px; }
    }
    @media (max-width: 360px) {
        .eb-engine .eb-engine__module { grid-template-columns: 1fr; }
        .eb-engine .eb-engine__icon { display: none; }
        .eb-engine .eb-engine__sales { grid-template-columns: minmax(0,1fr) 19px; gap: 3px; }
        .eb-engine .eb-engine__chart { width: 19px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .eb-engine .eb-engine__module { transition: none; }
    }

    .eb-engine .eb-engine__meter {
        grid-column: 1 / -1;
        display: block;
        height: 2px;
        overflow: hidden;
        border-radius: 2px;
        background: rgba(157,179,172,.12);
    }
    .eb-engine .eb-engine__meter > span {
        display: block;
        width: 100%;
        height: 100%;
        background: var(--pink);
        transform: scaleX(.05);
        transform-origin: left;
    }
    .eb-engine .eb-engine__status {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 9px;
        padding-top: 10px;
        color: var(--muted);
        font-size: 10px;
        line-height: 1.4;
    }
    .eb-engine .eb-engine__demo {
        padding-right: 9px;
        border-right: 1px solid rgba(157,179,172,.25);
    }
    .eb-engine .eb-engine__stage { min-width: 106px; color: #b5d2c7; }
    @media (max-width: 576px) {
        .eb-engine .eb-engine__status { font-size: 9px; padding-top: 8px; }
        .eb-engine .eb-engine__stage { min-width: 99px; }
    }
</style>

<!-- =====================================================================
     SECTION 1: PREMIUM HERO
====================================================================== -->
<section class="eb-hero">
    <div class="eb-hero__bg"></div>
    <div class="container-custom eb-hero__inner">
        <div class="eb-hero__content">
            <span class="eb-hero__badge">eBay Automation</span>
            <h1 class="eb-hero__title">Dominate the <span>eBay</span> Marketplace</h1>
            <p class="eb-hero__desc">
                Full-spectrum eBay management with AI-driven listing optimization, inventory sync, and auction automation.
                Take back your time while we scale your revenue.
            </p>
            <div class="eb-hero__cta-group">
                <a href="#cta" class="btn-primary-wolf">Start Scaling</a>
                <a href="#process" class="btn-outline-wolf">See the Process</a>
            </div>
        </div>
        <div class="eb-hero__visual">
            <img src="assets/ebay-hero.png" width="1376" height="768" alt="eBay Automation Hero">
            <div class="eb-engine" aria-hidden="true">
                <div class="eb-engine__row">
                    <div class="eb-engine__module" data-module="listing" aria-hidden="true">
                        <svg class="eb-engine__icon" viewBox="0 0 24 24"><path d="M5 3.5h11l3 3v13H5z M8 8h4 M8 12h5 M8 16h3 M14 15l2 2 4-5"/></svg>
                        <div><span class="eb-engine__name">AI listings</span><span class="eb-engine__detail">Product analyzed</span></div>
                        <span class="eb-engine__meter"><span></span></span>
                    </div>
                    <button class="eb-engine__control" type="button" aria-label="Pause animation" title="Pause animation">
                        <svg viewBox="0 0 16 16" aria-hidden="true"><path data-pause d="M3 2h3v12H3z M10 2h3v12h-3z"/><path data-play d="M4 2v12l10-6z"/></svg>
                    </button>
                    <div class="eb-engine__module" data-module="inventory" aria-hidden="true">
                        <svg class="eb-engine__icon" viewBox="0 0 24 24"><path d="m3 8.5 9-5 9 5-9 5z M3 8.5v8l9 5 9-5v-8 M12 13.5v8 M7.5 6l9 5"/></svg>
                        <div><span class="eb-engine__name">Inventory sync</span><span class="eb-engine__detail">Stock synced</span></div>
                        <span class="eb-engine__meter"><span></span></span>
                    </div>
                </div>
                <div class="eb-engine__field" role="img" aria-label="Illustrative eBay automation. Products are analyzed, listings are optimized, stock is synchronized, prices and auction schedules are prepared, and simulated orders pass through scanning and shipping. All activity shown is simulated.">
                    <canvas class="eb-engine__canvas" aria-hidden="true"></canvas>
                    <svg class="eb-engine__wires" aria-hidden="true" focusable="false"></svg>
                </div>
                <div class="eb-engine__row eb-engine__row--lower" aria-hidden="true">
                    <div class="eb-engine__module" data-module="pricing">
                        <svg class="eb-engine__icon" viewBox="0 0 24 24"><path d="M3 19.5h18 M6 16v-4 M11 16V9 M16 16V6 M4 8l6-4"/></svg>
                        <div class="eb-engine__sales">
                            <div><span class="eb-engine__name">Pricing &amp; auctions</span><span class="eb-engine__detail">Price optimized</span></div>
                            <svg class="eb-engine__chart" viewBox="0 0 50 27" aria-hidden="true">
                                <path d="M1 24H49" fill="none" stroke="#34483f"/>
                                <path d="M2 21 9 17 15 18 23 12 28 14 34 9 39 10 48 3V24H2Z" fill="#07D6A0" opacity=".1"/>
                                <path d="M2 21 9 17 15 18 23 12 28 14 34 9 39 10 48 3" fill="none" stroke="#07D6A0" stroke-width="1.8" stroke-linejoin="round"/>
                                <path class="eb-engine__trace" d="M2 21 9 17 15 18 23 12 28 14 34 9 39 10 48 3" pathLength="1" fill="none" stroke="#ceffed" stroke-width="2" stroke-linecap="round"/>
                                <circle cx="48" cy="3" r="1.8" fill="#aaf6de"/>
                            </svg>
                        </div>
                        <span class="eb-engine__meter"><span></span></span>
                    </div>
                    <div class="eb-engine__module" data-module="fulfillment">
                        <svg class="eb-engine__icon" viewBox="0 0 24 24"><path d="M2.5 5.5H15v10H7 M15 9h4l3 4v2.5h-2 M3 10h6 M2 13h5"/><circle cx="7" cy="17" r="2"/><circle cx="17.5" cy="17" r="2"/></svg>
                        <div><span class="eb-engine__name">Fulfillment</span><span class="eb-engine__detail">Order received</span></div>
                        <span class="eb-engine__meter"><span></span></span>
                    </div>
                </div>
                <div class="eb-engine__status" aria-hidden="true"><span class="eb-engine__demo">Illustrative</span><span class="eb-engine__stage">Product analyzed</span></div>
            </div>
        </div>
    </div>
</section>

<!-- eBay hero WebGL enhancement -->
<script>
(() => {
    'use strict';
    const host = document.querySelector('.eb-hero__visual');
    const root = host && host.querySelector('.eb-engine');
    if (!root || root.dataset.initialized) return;
    root.dataset.initialized = 'true';
    const canvas = root.querySelector('canvas');
    const field = root.querySelector('.eb-engine__field');
    const wires = root.querySelector('.eb-engine__wires');
    const control = root.querySelector('.eb-engine__control');
    const stageLabel = root.querySelector('.eb-engine__stage');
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
            detail: element.querySelector('.eb-engine__detail'),
            meter: element.querySelector('.eb-engine__meter > span'),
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
                'eb-engine__' + (kind === 'track' ? 'wire' : kind),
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
        host.removeAttribute('data-eb-engine-ready');
        host.removeAttribute('data-eb-engine-fit');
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
            const top = item.name === 'inventory' || item.name === 'listing';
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
                host.setAttribute('data-eb-engine-ready', '');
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
            } else if (!host.hasAttribute('data-eb-engine-ready')) {
                host.setAttribute('data-eb-engine-ready', '');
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
            engine = buildWorkcell(THREE, canvas, lean);
            host.setAttribute('data-eb-engine-fit', '');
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
            host.removeAttribute('data-eb-engine-ready');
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
    function buildWorkcell(T, canvas, lean) {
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

            // A single atlas wraps all cartons. Its barcode, paper grain, seals and fold lines are procedural.
            const tile = lean ? 64 : 128;
            const cartonMap = inkMap(tile * 4, tile * 2, (ctx, w, h) => {
                let seed = 917;
                function random() {
                    seed = (Math.imul(seed, 1664525) + 1013904223) >>> 0;
                    return seed / 4294967296;
                }
                ctx.fillStyle = '#b88a58';
                ctx.fillRect(0, 0, w, h);
                for (let face = 0; face < 6; face++) {
                    ctx.save();
                    ctx.translate(
                        (face % 4) * tile,
                        Math.floor(face / 4) * tile,
                    );
                    ctx.scale(tile / 128, tile / 128);
                    ctx.fillStyle = [
                        '#bf9064',
                        '#bf9064',
                        '#c99e72',
                        '#aa815a',
                        '#c09266',
                        '#bc8e64',
                    ][face];
                    ctx.fillRect(0, 0, 128, 128);
                    for (let i = 0; i < 440; i++) {
                        ctx.fillStyle =
                            i % 2
                                ? 'rgba(57,31,12,.075)'
                                : 'rgba(255,244,211,.12)';
                        ctx.fillRect(
                            random() * 128,
                            random() * 128,
                            1 + random() * 1.8,
                            0.7,
                        );
                    }
                    ctx.strokeStyle = 'rgba(80,52,28,.24)';
                    ctx.strokeRect(1.5, 1.5, 125, 125);
                    if (face === 2 || face === 4 || face === 5) {
                        const length = face === 2 ? 128 : 23;
                        ctx.fillStyle = '#353b34';
                        ctx.fillRect(52, 0, 23, length);
                        ctx.fillStyle = '#636659';
                        ctx.fillRect(62, 0, 1, length);
                        for (let i = 5; i < length; i += 16) {
                            ctx.fillStyle = '#a5aa96';
                            ctx.fillRect(56, i, 3, 4);
                            ctx.fillRect(67, i, 3, 4);
                        }
                    }
                    if (face === 4 || face === 0 || face === 2) {
                        const lx = face === 2 ? 81 : 13,
                            ly = face === 2 ? 39 : 42;
                        ctx.fillStyle = '#eeeade';
                        ctx.fillRect(lx, ly, 37, 30);
                        ctx.fillStyle = '#2b302b';
                        ctx.fillRect(lx + 3, ly + 3, 17, 3);
                        ctx.fillRect(lx + 3, ly + 9, 26, 1.5);
                        let bx = lx + 3;
                        while (bx < lx + 33) {
                            const bw = random() > 0.53 ? 2 : 1;
                            ctx.fillRect(bx, ly + 14, bw, 10);
                            bx += bw + 1;
                        }
                    }
                    if (face === 0 || face === 4) {
                        ctx.fillStyle = '#514837';
                        ctx.font = 'bold 18px sans-serif';
                        ctx.fillText('↑↑', 84, 104);
                        ctx.fillRect(85, 106, 23, 1.7);
                    }
                    ctx.restore();
                }
            });
            const carton = material(
                new T.MeshStandardMaterial({
                    map: cartonMap,
                    roughness: 0.89,
                    metalness: 0.01,
                }),
            );
            const beltHeight = 0.99;
            const transitCarton = material(carton.clone());
            transitCarton.clippingPlanes = [
                new T.Plane(new T.Vector3(0, 1, 0), -beltHeight + 0.002),
            ];
            const cartonShape = geometry(new T.BoxGeometry(1, 1, 1, 3, 3, 3));
            const cartonUV = cartonShape.attributes.uv,
                cp = cartonShape.attributes.position,
                cn = cartonShape.attributes.normal;
            const core = new T.Vector3(),
                edge = new T.Vector3();
            const profile = (v) =>
                Math.abs(v) > 0.4 ? Math.sign(v) * 0.5 : Math.sign(v) * 0.474;
            const texCoord = (u) =>
                u < 0.01 ? 0.009 : u > 0.99 ? 0.991 : u < 0.5 ? 0.035 : 0.965;
            for (let i = 0; i < cp.count; i++) {
                vertex.set(
                    profile(cp.getX(i)),
                    profile(cp.getY(i)),
                    profile(cp.getZ(i)),
                );
                core.copy(vertex).clampScalar(-0.474, 0.474);
                edge.copy(vertex).sub(core).normalize();
                vertex.copy(core).addScaledVector(edge, 0.026);
                cp.setXYZ(i, vertex.x, vertex.y, vertex.z);
                cn.setXYZ(i, edge.x, edge.y, edge.z);
                const face = Math.floor(i / 16);
                cartonUV.setXY(
                    i,
                    ((face % 4) + texCoord(cartonUV.getX(i))) / 4,
                    1 -
                        (Math.floor(face / 4) +
                            1 -
                            texCoord(cartonUV.getY(i))) /
                            2,
                );
            }
            cartonShape.clearGroups();

            // Laminated, chamfered machine bed on four isolation feet.
            for (const x of [-2.85, 2.85])
                for (const z of [-1.22, 1.22]) {
                    block(rubber, x, -0.14, z, 0.74, 0.22, 0.52, 0.1);
                    block(inset, x, -0.035, z, 0.6, 0.08, 0.41, 0.07);
                }
            block(graphite, 0, 0.11, 0, 7.05, 0.36, 3.36, 0.3);
            block(inset, 0, 0.285, 0, 7.1, 0.075, 3.39, 0.29);
            block(chassis, 0, 0.38, 0, 7.1, 0.16, 3.39, 0.29);
            block(graphite, 0, 0.469, 0, 6.78, 0.055, 3.08, 0.2);
            block(dimGreen, -0.46, 0.29, 1.699, 4.75, 0.026, 0.018);
            block(green, -1.62, 0.295, 1.713, 1.52, 0.031, 0.014);
            for (const x of [-3.23, 3.23]) {
                for (const z of [-1.41, 1.41])
                    part(body, pin, alloy, x, 0.479, z, 0.058, 0.018, 0.058);
            }
            // Recessed intake and dispatch lifts bookend the moving slat conveyor.
            const laneZ = 0.6;
            block(rubber, 0, 0.69, laneZ, 6.7, 0.39, 1.3, 0.13);
            block(inset, 0, 0.875, laneZ, 6.74, 0.1, 1.34, 0.11);
            block(rubber, 0, 0.935, laneZ, 6.57, 0.064, 1.17, 0.075);
            for (const z of [laneZ - 0.66, laneZ + 0.66]) {
                block(alloy, 0, 0.94, z, 6.63, 0.13, 0.095, 0.045);
                block(graphite, 0, 0.78, z, 6.36, 0.12, 0.11, 0.028);
            }
            for (const x of [-2.91, 2.91]) {
                block(graphite, x, 0.965, laneZ, 0.94, 0.045, 1.19, 0.05);
                for (const z of [laneZ - 0.57, laneZ + 0.57])
                    block(dimGreen, x, 0.998, z, 0.77, 0.012, 0.023);
            }
            const slatCount = lean ? 23 : 32;
            const slatSpan = 4.88,
                slatPitch = slatSpan / slatCount;
            const slats = new T.InstancedMesh(cube, inset, slatCount);
            slats.instanceMatrix.setUsage(T.DynamicDrawUsage);
            slats.frustumCulled = false;
            scene.add(slats);

            // Stock pods sit between listing preparation and the central operations core.
            const rackX = -1.04,
                rackZ = -1.03;
            const stockLamp = material(
                new T.MeshStandardMaterial({
                    color: 0x76c6a9,
                    emissive: 0x07d6a0,
                    emissiveIntensity: 0.35,
                }),
            );
            for (const y of [0.65, 1.2]) {
                block(chassis, rackX, y, rackZ, 0.83, 0.085, 0.77, 0.055);
                part(
                    body,
                    cartonShape,
                    carton,
                    rackX,
                    y + 0.27,
                    rackZ,
                    0.52,
                    0.45,
                    0.52,
                    0,
                    0.05,
                );
                block(
                    stockLamp,
                    rackX,
                    y + 0.025,
                    rackZ + 0.39,
                    0.44,
                    0.025,
                    0.015,
                );
            }
            for (const x of [rackX - 0.36, rackX + 0.36]) {
                block(alloy, x, 1.01, rackZ - 0.32, 0.055, 1.04, 0.055, 0.015);
            }

            // Scanner gantry: contrasting insert panels, recessed lenses and an optical curtain.
            const gateX = 2.2;
            for (const z of [laneZ - 0.77, laneZ + 0.77]) {
                block(graphite, gateX, 0.625, z, 0.66, 0.3, 0.4, 0.085);
                block(ceramic, gateX, 1.49, z, 0.39, 1.52, 0.24, 0.065);
                block(inset, gateX, 1.55, z + 0.123, 0.24, 1.18, 0.022, 0.018);
                block(green, gateX - 0.064, 1.58, z + 0.137, 0.031, 0.77, 0.01);
                block(graphite, gateX, 1.01, z, 0.46, 0.24, 0.29, 0.055);
            }
            block(graphite, gateX, 2.25, laneZ, 0.6, 0.28, 1.86, 0.11);
            block(ceramic, gateX, 2.39, laneZ, 0.66, 0.2, 1.93, 0.115);
            block(inset, gateX, 2.5, laneZ, 0.32, 0.045, 1.4, 0.033);
            block(lamp, gateX, 2.095, laneZ, 0.22, 0.056, 1.23, 0.025);
            for (let i = 0; i < 5; i++)
                block(
                    graphite,
                    gateX + 0.035,
                    2.528,
                    laneZ - 0.38 + i * 0.14,
                    0.2,
                    0.013,
                    0.046,
                );
            const scanInk = inkMap(64, 128, (ctx, w, h) => {
                const grad = ctx.createLinearGradient(0, 0, 0, h);
                grad.addColorStop(0, 'rgba(7,214,160,.06)');
                grad.addColorStop(0.7, 'rgba(7,214,160,.34)');
                grad.addColorStop(1, 'rgba(55,255,194,.88)');
                ctx.fillStyle = grad;
                ctx.fillRect(0, 0, w, h);
                ctx.fillStyle = 'rgba(115,255,214,.34)';
                for (let y = 6; y < h; y += 14) ctx.fillRect(0, y, w, 1);
            });
            const veil = material(
                new T.MeshBasicMaterial({
                    map: scanInk,
                    side: T.DoubleSide,
                    transparent: true,
                    depthWrite: false,
                    blending: T.AdditiveBlending,
                    toneMapped: false,
                }),
            );
            veil.forceSinglePass = true;
            const curtain = new T.Mesh(
                geometry(new T.PlaneGeometry(1.28, 1.12)),
                veil,
            );
            curtain.rotation.y = halfPi;
            curtain.position.set(gateX, 1.54, laneZ);
            scene.add(curtain);
            const sweep = new T.Mesh(cube, lamp);
            sweep.scale.set(0.035, 0.031, 1.24);
            scene.add(sweep);

            // Magnetic operations core. The separate machined ring and its slots rotate as one assembly.
            const coreX = 0.18,
                coreZ = -0.94;
            cylinder(graphite, coreX, 0.58, coreZ, 0.78, 0.19);
            cylinder(alloy, coreX, 0.71, coreZ, 0.73, 0.09);
            cylinder(chassis, coreX, 0.8, coreZ, 0.65, 0.12);
            cylinder(green, coreX, 0.875, coreZ, 0.54, 0.028);
            cylinder(graphite, coreX, 0.91, coreZ, 0.48, 0.045);
            for (let i = 0; i < 12; i++) {
                const a = (i * TAU) / 12;
                part(
                    body,
                    cube,
                    inset,
                    coreX + Math.sin(a) * 0.632,
                    0.84,
                    coreZ + Math.cos(a) * 0.632,
                    0.064,
                    0.09,
                    0.11,
                    0,
                    a,
                );
            }
            const rotor = new T.Group();
            scene.add(rotor);
            const rotorParts = new Map();
            part(rotorParts, drum, graphite, 0, -0.16, 0, 0.46, 0.18, 0.46);
            part(rotorParts, drum, green, 0, -0.053, 0, 0.57, 0.045, 0.57);
            part(rotorParts, drum, alloy, 0, 0.02, 0, 0.6, 0.09, 0.6);
            part(rotorParts, drum, graphite, 0, 0.09, 0, 0.53, 0.06, 0.53);
            part(rotorParts, drum, inset, 0, 0.14, 0, 0.38, 0.055, 0.38);
            part(rotorParts, drum, lamp, 0, 0.174, 0, 0.2, 0.015, 0.2);
            for (let i = 0; i < (lean ? 6 : 10); i++) {
                const a = (i * TAU) / (lean ? 6 : 10);
                part(
                    rotorParts,
                    cube,
                    ceramic,
                    0.45 * Math.sin(a),
                    0.13,
                    0.45 * Math.cos(a),
                    0.1,
                    0.02,
                    0.15,
                    0,
                    a,
                );
            }
            bake(rotorParts, rotor);
            // Dispatch beacon and front service panel.
            block(chassis, 2.76, 0.7, -0.61, 0.49, 0.4, 0.43, 0.07);
            cylinder(alloy, 2.76, 1.01, -0.61, 0.075, 0.34);
            cylinder(rubber, 2.76, 1.24, -0.61, 0.13, 0.14);
            const beacon = material(
                new T.MeshStandardMaterial({
                    color: 0x78c7ab,
                    emissive: 0x07d6a0,
                    emissiveIntensity: 0.35,
                }),
            );
            cylinder(beacon, 2.76, 1.39, -0.61, 0.115, 0.2);
            cylinder(graphite, 2.76, 1.51, -0.61, 0.13, 0.05);
            for (let i = 0; i < (lean ? 6 : 11); i++)
                block(
                    rubber,
                    1.06 + i * 0.095,
                    0.145,
                    1.681,
                    0.046,
                    0.125,
                    0.015,
                );
            for (const x of [-2.75, -2.55, -2.35])
                block(dimGreen, x, 0.16, 1.685, 0.1, 0.032, 0.014);
            const plateMap = inkMap(256, 64, (ctx, w, h) => {
                ctx.fillStyle = '#1d2929';
                ctx.fillRect(0, 0, w, h);
                ctx.fillStyle = '#c5d4ce';
                ctx.font = '600 25px sans-serif';
                ctx.fillText('eBay ENGINE', 21, 40);
                ctx.fillStyle = '#07d6a0';
                ctx.fillRect(4, 15, 4, 34);
            });
            const plateMat = material(
                new T.MeshBasicMaterial({ map: plateMap, toneMapped: false }),
            );
            const quad = geometry(new T.PlaneGeometry(1, 1));
            part(body, quad, plateMat, 0.03, 0.158, 1.689, 1.18, 0.23, 1);
            // Product research and listing preparation use a dedicated display and intake sensor.
            const researchMat = material(
                new T.MeshStandardMaterial({
                    color: 0x84d9bd,
                    emissive: 0x07d6a0,
                    emissiveIntensity: 0.3,
                    roughness: 0.3,
                }),
            );
            for (const z of [laneZ - 0.56, laneZ + 0.56]) {
                block(graphite, -2.77, 1.08, z, 0.26, 0.3, 0.16, 0.035);
                block(researchMat, -2.77, 1.23, z, 0.16, 0.025, 0.1, 0.02);
            }
            const intakeScan = new T.Mesh(cube, researchMat);
            intakeScan.scale.set(0.025, 0.024, 1.07);
            scene.add(intakeScan);
            const terminalFace = geometry(new T.PlaneGeometry(1, 1));
            const terminalScreen = unlit(0x071c17);
            function terminal(x, label) {
                block(chassis, x, 0.62, -1.05, 0.62, 0.18, 0.62, 0.08);
                block(alloy, x, 1.01, -1.12, 0.11, 0.7, 0.13, 0.025);
                const display = new T.Group();
                display.position.set(x, 1.65, -1.05);
                display.rotation.x = -0.12;
                scene.add(display);
                const back = new T.Mesh(panel(1.28, 0.11, 0.97, 0.09), alloy);
                back.rotation.x = halfPi;
                display.add(back);
                const face = new T.Mesh(terminalFace, terminalScreen);
                face.position.z = 0.059;
                face.scale.set(1.15, 0.83, 1);
                display.add(face);
                const labelMap = inkMap(256, 48, (ctx, w, h) => {
                    ctx.fillStyle = '#071c17';
                    ctx.fillRect(0, 0, w, h);
                    ctx.fillStyle = '#a6c9bd';
                    ctx.font = '600 22px sans-serif';
                    ctx.fillText(label, 8, 32);
                    ctx.fillStyle = '#07D6A0';
                    ctx.fillRect(242, 20, 7, 7);
                });
                const labelMat = material(
                    new T.MeshBasicMaterial({
                        map: labelMap,
                        toneMapped: false,
                    }),
                );
                const title = new T.Mesh(terminalFace, labelMat);
                title.position.set(0, 0.31, 0.062);
                title.scale.set(1.06, 0.19, 1);
                display.add(title);
                return display;
            }
            const listingDisplay = terminal(-2.27, 'AI LISTING');
            const listingPreview = new T.Mesh(cartonShape, carton);
            listingPreview.scale.set(0.28, 0.26, 0.21);
            listingPreview.position.set(-0.34, -0.025, 0.17);
            listingPreview.rotation.set(0.05, -0.23, 0.03);
            listingDisplay.add(listingPreview);
            const listingBars = [];
            for (let i = 0; i < 3; i++) {
                const line = new T.Mesh(cube, i === 2 ? green : inset);
                line.position.set(0.09, 0.12 - i * 0.14, 0.069);
                line.scale.set(0.48, 0.035, 0.01);
                listingDisplay.add(line);
                listingBars.push(line);
            }
            const pricingDisplay = terminal(1.54, 'PRICE');
            const chartPoints = lean ? 14 : 22;
            const chartGeometry = geometry(new T.BufferGeometry());
            const chartCoordinates = new Float32Array(chartPoints * 3);
            chartGeometry.setAttribute(
                'position',
                new T.BufferAttribute(chartCoordinates, 3).setUsage(
                    T.DynamicDrawUsage,
                ),
            );
            const chartMaterial = material(
                new T.LineBasicMaterial({ color: 0x07d6a0, toneMapped: false }),
            );
            const priceChart = new T.Line(chartGeometry, chartMaterial);
            priceChart.frustumCulled = false;
            pricingDisplay.add(priceChart);
            const clockRing = new T.Mesh(
                geometry(new T.TorusGeometry(0.11, 0.013, 5, 20)),
                dimGreen,
            );
            clockRing.position.set(0.41, -0.28, 0.075);
            pricingDisplay.add(clockRing);
            const clockPivot = new T.Group();
            clockPivot.position.copy(clockRing.position);
            pricingDisplay.add(clockPivot);
            const clockHand = new T.Mesh(cube, green);
            clockHand.scale.set(0.014, 0.079, 0.01);
            clockHand.position.y = 0.037;
            clockPivot.add(clockHand);
            const shippingDots = new T.InstancedMesh(pin, green, 5);
            shippingDots.frustumCulled = false;
            shippingDots.instanceMatrix.setUsage(T.DynamicDrawUsage);
            scene.add(shippingDots);

            bake(body, scene);

            // Soft contact shadows are small shared stamps, including a traveling shadow per parcel.
            const shadowMap = inkMap(64, 64, (ctx, w, h) => {
                const grad = ctx.createRadialGradient(
                    w / 2,
                    h / 2,
                    0,
                    w / 2,
                    h / 2,
                    w / 2,
                );
                grad.addColorStop(0, 'rgba(0,0,0,.76)');
                grad.addColorStop(0.5, 'rgba(0,0,0,.46)');
                grad.addColorStop(1, 'rgba(0,0,0,0)');
                ctx.fillStyle = grad;
                ctx.fillRect(0, 0, w, h);
            });
            const shadowMat = material(
                new T.MeshBasicMaterial({
                    map: shadowMap,
                    transparent: true,
                    depthWrite: false,
                    toneMapped: false,
                }),
            );
            function shadow(x, y, z, w, d) {
                const mesh = new T.Mesh(quad, shadowMat);
                mesh.rotation.x = -halfPi;
                mesh.position.set(x, y, z);
                mesh.scale.set(w, d, 1);
                scene.add(mesh);
                return mesh;
            }
            shadow(0, -0.25, 0, 8.35, 4.9);
            shadow(coreX, 0.941, coreZ, 1.22, 1.22);
            const sizes = [
                [0.78, 0.61, 0.64],
                [0.91, 0.68, 0.72],
                [0.69, 0.55, 0.61],
            ];
            const parcelAngles = [0.018, -0.038, 0.022];
            const parcels = new T.InstancedMesh(
                cartonShape,
                transitCarton,
                sizes.length,
            );
            parcels.frustumCulled = false;
            parcels.instanceMatrix.setUsage(T.DynamicDrawUsage);
            scene.add(parcels);
            const shadows = sizes.map((s) =>
                shadow(0, beltHeight + 0.005, laneZ, s[0] * 1.52, s[2] * 1.6),
            );
            const signals = {
                listing: 0,
                inventory: 0,
                pricing: 0,
                fulfillment: 0,
            };
            const activity = {
                research: 0,
                listing: 0,
                inventory: 0,
                pricing: 0,
                auction: 0,
                orders: 0,
                fulfillment: 0,
            };
            const phaseCenters = {
                research: 0.155,
                listing: 0.29,
                inventory: 0.43,
                pricing: 0.55,
                auction: 0.64,
                orders: 0.75,
                fulfillment: 0.9,
            };
            const stageKeys = Object.keys(phaseCenters);
            const workflow = {
                listing: { progress: 0, message: 'Product analyzed' },
                inventory: { progress: 0, message: 'Stock synced' },
                pricing: { progress: 0, message: 'Price optimized' },
                fulfillment: { progress: 0, message: 'Order received' },
                stage: 'Product analyzed',
            };
            const milestones = [
                [0.15, 'Analyzing product'],
                [0.3, 'Product analyzed'],
                [0.44, 'Listing optimized'],
                [0.56, 'Inventory synced'],
                [0.66, 'Price optimized'],
                [0.76, 'Auction scheduled'],
                [0.9, 'Order received'],
                [1, 'Parcel dispatched'],
            ];
            const arrivalInterval = 1 / sizes.length;
            function processProgress(phase, start, duration) {
                const age =
                    (((phase - start) % arrivalInterval) + arrivalInterval) %
                    arrivalInterval;
                return Math.min(1, age / duration);
            }
            function animate(t) {
                let scan = 0;
                const leadPhase = (t / 14.4) % 1;
                for (const name of stageKeys) activity[name] = 0;
                for (let i = 0; i < sizes.length; i++) {
                    const p = (leadPhase + i / sizes.length) % 1;
                    const travel = step(0.1, 0.87, p);
                    const x = -2.91 + 5.82 * travel;
                    // Occluded vertical lifts allow the next loop to restart beneath the deck.
                    const lift =
                        step(0.01, 0.12, p) * (1 - step(0.87, 0.995, p));
                    const [w, h, d] = sizes[i];
                    fixture.rotation.set(0, parcelAngles[i], 0);
                    fixture.position.set(
                        x,
                        beltHeight + h / 2 - (1 - lift) * (h + 0.07),
                        laneZ,
                    );
                    fixture.scale.set(w, h, d);
                    fixture.updateMatrix();
                    parcels.setMatrixAt(i, fixture.matrix);
                    shadows[i].position.x = x;
                    shadows[i].visible = lift > 0.08;
                    scan = Math.max(
                        scan,
                        (1 - step(0.12, 0.66, Math.abs(x - gateX))) * lift,
                    );
                    for (const name of stageKeys) {
                        activity[name] = Math.max(
                            activity[name],
                            (1 -
                                step(
                                    0.025,
                                    0.085,
                                    Math.abs(p - phaseCenters[name]),
                                )) *
                                lift,
                        );
                    }
                }
                parcels.instanceMatrix.needsUpdate = true;
                signals.listing = Math.max(activity.research, activity.listing);
                signals.inventory = activity.inventory;
                signals.pricing = Math.max(activity.pricing, activity.auction);
                signals.fulfillment = Math.max(
                    activity.orders,
                    activity.fulfillment,
                );
                const lp = processProgress(leadPhase, 0.13, 0.18);
                const ip = processProgress(leadPhase, 0.34, 0.12);
                const pp = processProgress(leadPhase, 0.48, 0.19);
                const fp = processProgress(leadPhase, 0.7, 0.24);
                workflow.listing.progress = lp;
                workflow.listing.message =
                    lp < 0.25
                        ? 'Product analyzed'
                        : lp < 0.88
                          ? 'Optimizing listing'
                          : 'Listing optimized';
                workflow.inventory.progress = ip;
                workflow.inventory.message =
                    ip < 0.88 ? 'Syncing inventory' : 'Stock synced';
                workflow.pricing.progress = pp;
                workflow.pricing.message =
                    pp < 0.4
                        ? 'Pricing review'
                        : pp < 0.79
                          ? 'Price optimized'
                          : 'Auction scheduled';
                workflow.fulfillment.progress = fp;
                workflow.fulfillment.message =
                    fp < 0.22
                        ? 'Order received'
                        : fp < 0.66
                          ? 'Label ready'
                          : fp < 0.9
                            ? 'In transit'
                            : 'Dispatched';
                for (const [end, label] of milestones) {
                    if (leadPhase < end) {
                        workflow.stage = label;
                        break;
                    }
                }
                const offset = (t * 0.66) % slatPitch;
                fixture.rotation.set(0, 0, 0);
                fixture.scale.set(slatPitch * 0.81, 0.054, 1.12);
                for (let i = 0; i < slatCount; i++) {
                    fixture.position.set(
                        -slatSpan / 2 + i * slatPitch + offset,
                        beltHeight - 0.034,
                        laneZ,
                    );
                    fixture.updateMatrix();
                    slats.setMatrixAt(i, fixture.matrix);
                }
                slats.instanceMatrix.needsUpdate = true;
                rotor.position.set(
                    coreX,
                    1.38 + 0.042 * Math.sin(t * 1.6),
                    coreZ,
                );
                rotor.rotation.y = t * 0.55;
                const wave = (1 + Math.sin(t * 5.5)) * 0.5;
                curtain.position.x = gateX + (wave - 0.5) * 0.29;
                veil.opacity = 0.06 + 0.8 * scan;
                sweep.position.set(
                    curtain.position.x,
                    1.09 + wave * 0.94,
                    laneZ,
                );
                sweep.visible = scan > 0.13;
                lamp.emissiveIntensity = 0.55 + scan * 1.65;
                beacon.emissiveIntensity = 0.17 + activity.fulfillment * 2.9;
                stockLamp.emissiveIntensity = 0.25 + activity.inventory * 2.0;
                researchMat.emissiveIntensity = 0.3 + activity.research * 2.1;
                intakeScan.visible = activity.research > 0.08;
                intakeScan.position.set(
                    -2.8 + wave * 0.27,
                    1.28 + wave * 0.32,
                    laneZ,
                );
                listingPreview.rotation.y = -0.23 + 0.08 * Math.sin(t * 1.4);
                for (let i = 0; i < listingBars.length; i++) {
                    const amount = step(i * 0.18, i * 0.18 + 0.45, lp);
                    listingBars[i].scale.x = 0.13 + 0.37 * amount;
                    listingBars[i].position.x =
                        -0.14 + listingBars[i].scale.x / 2;
                }
                for (let i = 0; i < chartPoints; i++) {
                    const x = i / (chartPoints - 1);
                    chartCoordinates[i * 3] = -0.47 + x * 0.94;
                    chartCoordinates[i * 3 + 1] =
                        -0.17 + x * 0.31 + Math.sin(x * 15 + t * 0.8) * 0.037;
                    chartCoordinates[i * 3 + 2] = 0.072;
                }
                chartGeometry.attributes.position.needsUpdate = true;
                chartGeometry.setDrawRange(
                    0,
                    Math.max(2, Math.round(chartPoints * (0.32 + 0.68 * pp))),
                );
                clockPivot.rotation.z = -t * 0.44;
                for (let i = 0; i < 5; i++) {
                    const size = 0.025 + step(i / 5, (i + 1) / 5, fp) * 0.026;
                    fixture.rotation.set(halfPi, 0, 0);
                    fixture.position.set(2.24 + i * 0.16, 0.22, 1.7);
                    fixture.scale.set(size, 0.02, size);
                    fixture.updateMatrix();
                    shippingDots.setMatrixAt(i, fixture.matrix);
                }
                shippingDots.instanceMatrix.needsUpdate = true;
            }

            // Fit the deck, shelf and top of the gantry against BOTH perspective frustum axes.
            const target = new T.Vector3(0, 0.98, 0.04);
            const bounds = [];
            function corners(x0, x1, y0, y1, z0, z1) {
                for (const x of [x0, x1])
                    for (const y of [y0, y1])
                        for (const z of [z0, z1])
                            bounds.push(new T.Vector3(x, y, z).sub(target));
            }
            corners(-3.55, 3.55, -0.22, 0.52, -1.7, 1.7);
            corners(-3.32, 3.32, 0.59, 1.68, -0.12, 1.32);
            corners(-2.95, 2.2, 0.55, 2.15, -1.45, -0.44);
            corners(1.85, 2.55, 1.0, 2.55, -0.37, 1.59);
            corners(-0.55, 0.95, 0.85, 1.73, -1.64, -0.24);
            const axis = new T.Vector3(),
                right = new T.Vector3(),
                up = new T.Vector3(),
                worldUp = new T.Vector3(0, 1, 0);
            const azimuth = 0.43,
                elevation = 0.56;
            let distance = 12;
            function pose(px, py) {
                const a = azimuth + px * 0.046,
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
                        for (const p of bounds) {
                            const depth = p.dot(axis);
                            required = Math.max(
                                required,
                                depth + Math.abs(p.dot(right)) / hf,
                                depth + Math.abs(p.dot(up)) / vf,
                            );
                        }
                    }
                distance = required * 1.045;
                pose(0, 0);
            }
            const anchors = {
                listing: new T.Vector3(-2.27, 2.14, -1.0),
                inventory: new T.Vector3(-1.04, 1.74, -0.64),
                pricing: new T.Vector3(1.54, 1.49, -0.94),
                fulfillment: new T.Vector3(2.6, 0.98, 1.22),
            };
            return {
                fit,
                dispose,
                signals,
                workflow,
                anchors,
                camera,
                draw(time, px, py) {
                    animate(time);
                    pose(px, py);
                    renderer.render(scene, camera);
                    if (shaderFailed)
                        throw new Error('Hero shader compilation failed');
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
     SECTION 2: WHAT IS EBAY AUTOMATION
====================================================================== -->
<section class="eb-what-section section-padding" id="process">
    <div class="eb-what-section__bg"></div>
    <div class="container-custom eb-what-section__inner">
        <div class="eb-what-content">
            <span class="eb-what-content__eyebrow">The System</span>
            <h2 class="eb-what-content__title">What is <span>eBay Automation</span>?</h2>
            <p class="eb-what-content__desc">
                eBay Automation uses advanced AI and proprietary software to manage every aspect of your eBay store—from
                product research and listing optimization to inventory management, order fulfillment, and auction pricing.
            </p>
            <p class="eb-what-content__desc">
                We replace manual, error-prone tasks with a 24/7 autonomous engine that works tirelessly to grow your sales
                while you focus on your brand.
            </p>
        </div>
        <div class="eb-what-visual">
            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=1000" alt="eBay Automation Dashboard">
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 3: WHY CHOOSE US (Font Awesome Icons Replaced)
====================================================================== -->
<section class="eb-why-section section-padding" id="why">
    <div class="eb-why-section__bg"></div>
    <div class="container-custom">
        <div class="eb-why-header">
            <span class="eb-why-header__eyebrow">The Wolf Advantage</span>
            <h2 class="eb-why-header__title">Why Choose <span>Our Automation</span></h2>
        </div>
        <div class="eb-why-grid">
            <div class="eb-why-card">
                <span class="eb-why-card__icon"><i class="fa-brands fa-ebay"></i></span>
                <h3 class="eb-why-card__title">AI-Powered Intelligence</h3>
                <p class="eb-why-card__desc">Our algorithms analyze market data in real-time to adjust pricing, optimize auction timing, and improve listing rankings.</p>
            </div>
            <div class="eb-why-card">
                <span class="eb-why-card__icon"><i class="fa-solid fa-shield-halved"></i></span>
                <h3 class="eb-why-card__title">Hands-Off Management</h3>
                <p class="eb-why-card__desc">We handle the daily operations—order processing, inventory alerts, customer support—so you can focus on growth.</p>
            </div>
            <div class="eb-why-card">
                <span class="eb-why-card__icon"><i class="fa-solid fa-chart-line"></i></span>
                <h3 class="eb-why-card__title">Proven Scalable Results</h3>
                <p class="eb-why-card__desc">From $0 to 6-figure months, our system is built to scale alongside your business, no matter how big you get.</p>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 4: EBAY GROWTH PROCESS (Redesigned Zig-Zag Layout)
====================================================================== -->
<section class="eb-process-section section-padding" id="process-flow">
    <div class="eb-process-section__bg"></div>
    <div class="container-custom">
        <div class="eb-process-header">
            <span class="eb-process-header__eyebrow">The Blueprint</span>
            <h2 class="eb-process-header__title">Your <span>Growth Process</span></h2>
        </div>
        
        <div class="eb-process-timeline">
            <!-- Step 1 -->
            <div class="eb-process-step">
                <div class="eb-process-step__card">
                    <span class="eb-process-step__badge">01</span>
                    <div class="eb-process-step__text-wrapper">
                        <h3 class="eb-process-step__title">Strategy & Product Research</h3>
                        <p class="eb-process-step__desc">We analyze your current catalog and use AI to identify high-margin opportunities and untapped niches.</p>
                    </div>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="eb-process-step">
                <div class="eb-process-step__card">
                    <span class="eb-process-step__badge">02</span>
                    <div class="eb-process-step__text-wrapper">
                        <h3 class="eb-process-step__title">Store & Listing Optimization</h3>
                        <p class="eb-process-step__desc">We optimize your product listings with premium imagery, SEO-rich keywords, and persuasive copywriting.</p>
                    </div>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="eb-process-step">
                <div class="eb-process-step__card">
                    <span class="eb-process-step__badge">03</span>
                    <div class="eb-process-step__text-wrapper">
                        <h3 class="eb-process-step__title">Automation Engine Deployment</h3>
                        <p class="eb-process-step__desc">Our core automation system is integrated, handling your pricing, advertising, inventory, and order fulfillment.</p>
                    </div>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="eb-process-step">
                <div class="eb-process-step__card">
                    <span class="eb-process-step__badge">04</span>
                    <div class="eb-process-step__text-wrapper">
                        <h3 class="eb-process-step__title">Ongoing Optimization & Scaling</h3>
                        <p class="eb-process-step__desc">We continuously A/B test, adjust PPC campaigns, and refine strategies to ensure maximum ROI and market share.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 5: WHAT WE AUTOMATE (Font Awesome Icons Replaced)
====================================================================== -->
<section class="eb-features-section section-padding" id="features">
    <div class="eb-features-section__bg"></div>
    <div class="container-custom">
        <div class="eb-features-header">
            <span class="eb-features-header__eyebrow">The Stack</span>
            <h2 class="eb-features-header__title">What We <span>Automate</span></h2>
        </div>
        <div class="eb-features-grid">
            <div class="eb-feature-card">
                <span class="eb-feature-card__icon"><i class="fa-solid fa-box-open"></i></span>
                <h3 class="eb-feature-card__title">Product Research</h3>
                <p class="eb-feature-card__desc">AI-driven analysis to uncover winning products with high demand and low competition.</p>
            </div>
            <div class="eb-feature-card">
                <span class="eb-feature-card__icon"><i class="fa-solid fa-pen-to-square"></i></span>
                <h3 class="eb-feature-card__title">Listing Optimization</h3>
                <p class="eb-feature-card__desc">Automatic keyword integration, high-conversion copy, and image optimization for top rankings.</p>
            </div>
            <div class="eb-feature-card">
                <span class="eb-feature-card__icon"><i class="fa-solid fa-warehouse"></i></span>
                <h3 class="eb-feature-card__title">Inventory Management</h3>
                <p class="eb-feature-card__desc">Real-time stock tracking, automated reorder alerts, and supply chain synchronization.</p>
            </div>
            <div class="eb-feature-card">
                <span class="eb-feature-card__icon"><i class="fa-solid fa-gavel"></i></span>
                <h3 class="eb-feature-card__title">Auction & Price Automation</h3>
                <p class="eb-feature-card__desc">Smart bidding and auction timing strategies that maximize visibility and minimize spend.</p>
            </div>
            <div class="eb-feature-card">
                <span class="eb-feature-card__icon"><i class="fa-solid fa-truck-fast"></i></span>
                <h3 class="eb-feature-card__title">Order Fulfillment</h3>
                <p class="eb-feature-card__desc">Seamless integration with fulfillment systems to automate shipping and tracking updates.</p>
            </div>
            <div class="eb-feature-card">
                <span class="eb-feature-card__icon"><i class="fa-regular fa-comments"></i></span>
                <h3 class="eb-feature-card__title">Customer Support</h3>
                <p class="eb-feature-card__desc">Automated response systems for common inquiries, ensuring 24/7 buyer satisfaction.</p>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 6: AI DASHBOARD
====================================================================== -->
<section class="eb-dashboard-section" id="dashboard">
    <div class="eb-dashboard-section__bg"></div>
    <div class="container-custom">
        <div class="eb-dashboard-header">
            <span class="eb-dashboard-header__eyebrow">Live Intelligence</span>
            <h2 class="eb-dashboard-header__title">The <span>AI Command Center</span></h2>
        </div>

        <div class="eb-dashboard-mockup">
            <div class="eb-dashboard-mockup__header">
                <div class="eb-dashboard-mockup__title">eBay Automation Hub</div>
                <div class="eb-dashboard-mockup__status">System Active</div>
            </div>
            <div class="eb-dashboard-grid">
                <div class="eb-dash-widget">
                    <span class="eb-dash-widget__label">Revenue</span>
                    <span class="eb-dash-widget__value">$42,580</span>
                    <span class="eb-dash-widget__change">+12.5% vs last month</span>
                    <div class="eb-dash-widget__graph">
                        <span style="height: 15px;"></span><span style="height: 22px;"></span><span style="height: 18px;"></span><span style="height: 30px;"></span><span style="height: 25px;"></span>
                    </div>
                </div>
                <div class="eb-dash-widget">
                    <span class="eb-dash-widget__label">Orders</span>
                    <span class="eb-dash-widget__value">1,284</span>
                    <span class="eb-dash-widget__change">+8.2% vs last month</span>
                    <div class="eb-dash-widget__graph">
                        <span style="height: 12px;"></span><span style="height: 18px;"></span><span style="height: 24px;"></span><span style="height: 15px;"></span><span style="height: 28px;"></span>
                    </div>
                </div>
                <div class="eb-dash-widget">
                    <span class="eb-dash-widget__label">Conversion Rate</span>
                    <span class="eb-dash-widget__value">9.8%</span>
                    <span class="eb-dash-widget__change">+1.4% vs last month</span>
                    <div class="eb-dash-widget__graph">
                        <span style="height: 10px;"></span><span style="height: 14px;"></span><span style="height: 20px;"></span><span style="height: 16px;"></span><span style="height: 22px;"></span>
                    </div>
                </div>
                <div class="eb-dash-widget">
                    <span class="eb-dash-widget__label">Inventory Health</span>
                    <span class="eb-dash-widget__value">92%</span>
                    <span class="eb-dash-widget__change">Optimal</span>
                    <div class="eb-dash-widget__graph">
                        <span style="height: 18px;"></span><span style="height: 24px;"></span><span style="height: 20px;"></span><span style="height: 28px;"></span><span style="height: 22px;"></span>
                    </div>
                </div>
                <div class="eb-dash-widget">
                    <span class="eb-dash-widget__label">ACOS (PPC)</span>
                    <span class="eb-dash-widget__value">14.2%</span>
                    <span class="eb-dash-widget__change">-2.1% vs last month</span>
                    <div class="eb-dash-widget__graph">
                        <span style="height: 8px;"></span><span style="height: 12px;"></span><span style="height: 16px;"></span><span style="height: 10px;"></span><span style="height: 6px;"></span>
                    </div>
                </div>
                <div class="eb-dash-widget">
                    <span class="eb-dash-widget__label">Active Listings</span>
                    <span class="eb-dash-widget__value">2,450</span>
                    <span class="eb-dash-widget__change">+45 New this week</span>
                    <div class="eb-dash-widget__graph">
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
<section class="eb-trust-section" id="trust">
    <div class="eb-trust-section__bg"></div>
    <div class="container-custom">
        <div class="eb-trust-stats">
            <div class="eb-trust-stat">
                <span class="eb-trust-stat__number"><span class="counter" data-target="500">0</span>+</span>
                <span class="eb-trust-stat__label">Brands Automated</span>
            </div>
            <div class="eb-trust-stat">
                <span class="eb-trust-stat__number">$<span class="counter" data-target="100">0</span>M+</span>
                <span class="eb-trust-stat__label">Revenue Managed</span>
            </div>
            <div class="eb-trust-stat">
                <span class="eb-trust-stat__number"><span class="counter" data-target="98">0</span>%</span>
                <span class="eb-trust-stat__label">Operational Efficiency</span>
            </div>
            <div class="eb-trust-stat">
                <span class="eb-trust-stat__number"><span class="counter" data-target="4.8">0</span>x</span>
                <span class="eb-trust-stat__label">Average ROI Growth</span>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 8: CLIENT SUCCESS STORIES
====================================================================== -->
<section class="eb-testimonials-section section-padding" id="testimonials">
    <div class="eb-testimonials-section__bg"></div>
    <div class="container-custom">
        <div class="eb-testimonials-header">
            <span class="eb-testimonials-header__eyebrow">Success Stories</span>
            <h2 class="eb-testimonials-header__title">What Our <span>Clients Say</span></h2>
        </div>
        <div class="eb-testimonials-grid">
            <div class="eb-testimonial-card">
                <div class="eb-testimonial-card__stars">★★★★★</div>
                <div class="eb-testimonial-card__quote">“Wolf Commerce transformed our eBay business. Sales tripled in 3 months. The automation is next-level.”</div>
                <div class="eb-testimonial-card__author">
                    <div class="eb-testimonial-card__avatar">JD</div>
                    <div>
                        <span class="eb-testimonial-card__name">James D.</span>
                        <span class="eb-testimonial-card__role">Founder, NutriBrand</span>
                    </div>
                </div>
            </div>
            <div class="eb-testimonial-card">
                <div class="eb-testimonial-card__stars">★★★★★</div>
                <div class="eb-testimonial-card__quote">“The AI-driven ad optimization alone saved us 30% on ad spend while doubling conversions. Worth every penny.”</div>
                <div class="eb-testimonial-card__author">
                    <div class="eb-testimonial-card__avatar">MT</div>
                    <div>
                        <span class="eb-testimonial-card__name">Marcus T.</span>
                        <span class="eb-testimonial-card__role">CMO, FitFuel</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 9: FAQ
====================================================================== -->
<section class="eb-faq-section" id="faq">
    <div class="eb-faq-section__bg"></div>
    <div class="container-custom eb-faq-inner">
        <div class="eb-faq-header">
            <span class="eb-faq-header__eyebrow">Questions</span>
            <h2 class="eb-faq-header__title">Frequently Asked <span>Questions</span></h2>
        </div>
        <div class="eb-faq-list">
            <div class="eb-faq-item active">
                <div class="eb-faq-question">What exactly does eBay Automation include? <span class="icon">+</span></div>
                <div class="eb-faq-answer">
                    <p>It includes full-spectrum management: product research, listing optimization, inventory sync, order fulfillment, auction automation, and 24/7 account monitoring.</p>
                </div>
            </div>
            <div class="eb-faq-item">
                <div class="eb-faq-question">How long does setup take? <span class="icon">+</span></div>
                <div class="eb-faq-answer">
                    <p>Most stores are fully onboarded and automated within 2-4 weeks, depending on the size of your catalog.</p>
                </div>
            </div>
            <div class="eb-faq-item">
                <div class="eb-faq-question">Do I own my store and data? <span class="icon">+</span></div>
                <div class="eb-faq-answer">
                    <p>Absolutely. You retain full ownership. We simply provide the automation infrastructure and strategic support.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 10: FINAL CTA
====================================================================== -->
<section class="eb-cta-section" id="cta">
    <div class="eb-cta-section__bg"></div>
    <div class="container-custom eb-cta-inner">
        <h2 class="eb-cta-title">Ready to Dominate <br><span>Your eBay Store?</span></h2>
        <p class="eb-cta-desc">Join the brands that have already harnessed the power of autonomous eBay automation. Let's build your unfair advantage.</p>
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
    gsap.to('.eb-hero__content', {
        opacity: 1,
        y: 0,
        duration: 1,
        ease: 'power3.out'
    });
    gsap.to('.eb-hero__visual', {
        opacity: 1,
        x: 0,
        duration: 1,
        delay: 0.2,
        ease: 'power3.out'
    });

    // 2. Section 2: What is Automation
    gsap.to('.eb-what-content', {
        scrollTrigger: {
            trigger: '.eb-what-content',
            start: 'top 80%'
        },
        opacity: 1,
        x: 0,
        duration: 0.8,
        ease: 'power2.out'
    });
    gsap.to('.eb-what-visual', {
        scrollTrigger: {
            trigger: '.eb-what-visual',
            start: 'top 80%'
        },
        opacity: 1,
        x: 0,
        duration: 0.8,
        delay: 0.1,
        ease: 'power2.out'
    });

    // 3. Section 3: Why Choose Us & Section 5: Features
    gsap.utils.toArray('.eb-why-header, .eb-features-header, .eb-process-header').forEach(el => {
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

    gsap.utils.toArray('.eb-why-card, .eb-feature-card').forEach((card, i) => {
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
    gsap.utils.toArray('.eb-process-step').forEach((step, i) => {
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
    gsap.to('.eb-dashboard-header', {
        scrollTrigger: {
            trigger: '.eb-dashboard-header',
            start: 'top 80%'
        },
        opacity: 1,
        y: 0,
        duration: 0.8,
        ease: 'power3.out'
    });
    gsap.to('.eb-dashboard-mockup', {
        scrollTrigger: {
            trigger: '.eb-dashboard-mockup',
            start: 'top 80%'
        },
        opacity: 1,
        y: 0,
        duration: 1,
        delay: 0.2,
        ease: 'power3.out'
    });

    // 6. Section 7: Trust Stats Counters
    gsap.utils.toArray('.eb-trust-stat').forEach((stat, i) => {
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
    gsap.utils.toArray('.eb-testimonial-card').forEach((card, i) => {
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
    gsap.to('.eb-faq-header', {
        scrollTrigger: {
            trigger: '.eb-faq-header',
            start: 'top 80%'
        },
        opacity: 1,
        y: 0,
        duration: 0.8,
        ease: 'power3.out'
    });
    document.querySelectorAll('.eb-faq-question').forEach(question => {
        question.addEventListener('click', function() {
            const item = this.parentElement;
            const isActive = item.classList.contains('active');
            document.querySelectorAll('.eb-faq-item').forEach(i => i.classList.remove('active'));
            if (!isActive) item.classList.add('active');
        });
    });

    // 9. Section 10: Final CTA
    gsap.to('.eb-cta-inner', {
        scrollTrigger: {
            trigger: '.eb-cta-inner',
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