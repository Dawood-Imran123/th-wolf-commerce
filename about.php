<?php $wolfSeoPage = 'about.php';
include __DIR__ . '/header.php'; ?>

<!-- =====================================================================
     PAGE SPECIFIC CSS (Only for About Page)
========================================================================= -->
<style>
    /* ----- ROOT VARIABLES (EXACTLY AS HOMEPAGE) ----- */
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

    /* ----- RESET ----- */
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
        scroll-behavior: smooth;
    }

    ::selection {
        background: var(--pink);
        color: #000000;
    }

    .page {
        position: relative;
        width: 100%;
        overflow-x: hidden;
    }

    /* =====================================================================
       SECTION 1: PREMIUM HERO (Cinematic Storytelling)
    ====================================================================== */
    .about-hero {
        position: relative;
        width: 100%;
        height: 100vh;
        height: 100svh;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        isolation: isolate;
    }

    /* Animated Background */
    .about-hero__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 40%, rgba(7, 214, 160, 0.08), transparent 70%);
    }

    .about-hero__bg::before {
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

    /* Floating AI Particles */
    .about-hero__particles {
        position: absolute;
        inset: 0;
        z-index: 0;
        overflow: hidden;
    }

    .about-hero__particle {
        position: absolute;
        width: 4px;
        height: 4px;
        background: var(--pink);
        border-radius: 50%;
        filter: blur(1px);
        animation: float-particle 20s linear infinite;
        opacity: 0;
    }

    @keyframes float-particle {
        0% {
            transform: translate(0, 0) scale(0);
            opacity: 0;
        }
        20% {
            opacity: 0.8;
            transform: translate(40px, -40px) scale(1.5);
        }
        80% {
            opacity: 0.6;
            transform: translate(-30px, -100px) scale(0.8);
        }
        100% {
            transform: translate(0, 0) scale(0);
            opacity: 0;
        }
    }

    .about-hero__inner {
        position: relative;
        z-index: 2;
        width: 1000px;
        margin: 0 auto;
        padding: 0 5%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 60px;
    }

    .about-hero__content {
        flex: 1 1 50%;
            text-align: center;
    }

    .about-hero__badge {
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

    .about-hero__badge::before,
    .about-hero__badge::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .about-hero__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        font-size: clamp(42px, 5vw, 68px);
        line-height: 1.05;
        letter-spacing: -0.02em;
        color: var(--ink);
        margin-bottom: 24px;
    }

    .about-hero__title span {
        color: var(--pink);
        text-shadow: 0 0 40px rgba(7, 214, 160, 0.15);
    }

    .about-hero__desc {
        font-family: 'Poppins', sans-serif;
    font-size: clamp(16px, 1.1vw, 18px);
    line-height: 1.7;
    color: var(--muted);
    max-width: fit-content;
    margin-bottom: 36px;
    text-align: center;
    display: flex;
    justify-content: center;
    }

    .about-hero__cta-group {
        /*display: flex;*/
        gap: 16px;
        flex-wrap: wrap;
    }

    /* Premium CTA */
    .btn-primary {
        display: inline-block;
        padding: 16px 44px;
        border-radius: 100px;
        background: var(--pink);
        color: #000;
        font-weight: 600;
        font-size: 15px;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.2, 0.9, 0.3, 1.2);
        box-shadow: 0 0 20px rgba(7, 214, 160, 0.2);
        border: none;
        cursor: pointer;
    }

    .btn-primary:hover {
        transform: scale(1.05);
        box-shadow: 0 0 50px rgba(7, 214, 160, 0.4);
        background: #06c08e;
    }

    .btn-outline {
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

    .btn-outline:hover {
        border-color: var(--pink);
        color: var(--pink);
        transform: scale(1.05);
    }

    /* ================================================================
       ===== RIGHT SIDE VISUAL (IMAGE REPLACED) =====
       ================================================================ */
    .about-hero__visual {
        flex: 1 1 45%;
        position: relative;
        height: 500px;
        display: flex;
        align-items: center;
        justify-content: center;
        perspective: 1200px;
    }

    /* ----- HERO IMAGE (Replacing Animation) ----- */
    .about-hero__image {
        width: 100%;
        max-width: 550px;
        height: auto;
        border-radius: 24px;
        object-fit: cover;
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.6), 0 0 60px rgba(7, 214, 160, 0.05);
        border: 1px solid rgba(7, 214, 160, 0.08);
        transition: all 0.5s cubic-bezier(0.2, 0.9, 0.3, 1.2);
        animation: image-float 6s ease-in-out infinite alternate;
    }

    .about-hero__image:hover {
        transform: scale(1.02);
        box-shadow: 0 40px 100px rgba(0, 0, 0, 0.7), 0 0 80px rgba(7, 214, 160, 0.08);
        border-color: rgba(7, 214, 160, 0.2);
    }

    @keyframes image-float {
        0% {
            transform: translateY(0px) scale(1) rotateY(0deg);
        }
        50% {
            transform: translateY(-12px) scale(1.01) rotateY(2deg);
        }
        100% {
            transform: translateY(8px) scale(0.99) rotateY(-1deg);
        }
    }

    /* Glow behind image */
    .about-hero__image-glow {
        position: absolute;
        width: 80%;
        height: 80%;
        border-radius: 50%;
        background: radial-gradient(circle at 50% 50%, rgba(7, 214, 160, 0.08), transparent 70%);
        filter: blur(60px);
        z-index: -1;
        animation: glow-pulse 4s ease-in-out infinite alternate;
        pointer-events: none;
    }

    @keyframes glow-pulse {
        0% {
            transform: scale(0.9);
            opacity: 0.5;
        }
        100% {
            transform: scale(1.2);
            opacity: 1;
        }
    }

    /* ===== RESPONSIVE (Hero) ===== */
    @media (max-width: 1024px) {
        .about-hero {
            height: auto;
            min-height: 100vh;
            padding: 120px 0 80px;
        }

        .about-hero__inner {
            flex-direction: column;
            text-align: center;
            gap: 40px;
        }

        .about-hero__desc {
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
        }

        .about-hero__cta-group {
            justify-content: center;
        }

        .about-hero__visual {
            height: 350px;
        }

        .about-hero__image {
            max-width: 400px;
        }

        .about-hero__image-glow {
            width: 90%;
            height: 90%;
        }
    }

    @media (max-width: 600px) {
        .about-hero {
            padding: 100px 0 40px;
        }
        .about-hero__title {
            font-size: 2.4rem;
        }
        .about-hero__visual {
            height: 280px;
        }
        .about-hero__image {
            max-width: 300px;
        }
        .btn-primary,
        .btn-outline {
            width: 100%;
            text-align: center;
            padding: 14px 30px;
        }
    }

    /* =====================================================================
       SECTION 2: OUR STORY (Split Layout with Timeline)
    ====================================================================== */
    .story-section {
        position: relative;
        width: 100%;
        padding: 60px 5% 60px;
        background: var(--bg);
        overflow: hidden;
        isolation: isolate;
    }

    .story-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 70% 50% at 10% 50%, rgba(7, 214, 160, 0.04), transparent 60%);
    }

    .story-section__inner {
        max-width: 1280px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 80px;
        align-items: center;
    }

    .story-content {
        opacity: 0;
        transform: translateX(-30px);
    }

    .story-content__eyebrow {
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

    .story-content__eyebrow::before,
    .story-content__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .story-content__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        font-size: clamp(36px, 4vw, 52px);
        line-height: 1.08;
        color: var(--ink);
        margin-bottom: 20px;
    }

    .story-content__title span {
        color: var(--pink);
    }

    .story-content__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 16px;
        line-height: 1.7;
        color: var(--muted);
        margin-bottom: 20px;
    }

    /* Mini Timeline (Visual) */
    .story-timeline {
        position: relative;
        padding-left: 30px;
        border-left: 2px solid rgba(7, 214, 160, 0.2);
    }

    .story-timeline__item {
        margin-bottom: 30px;
        opacity: 0;
        transform: translateY(20px);
        position: relative;
    }

    .story-timeline__year {
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        font-size: 18px;
        color: var(--pink);
        display: block;
        margin-bottom: 4px;
    }

    .story-timeline__text {
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        color: var(--muted);
        line-height: 1.5;
    }

    .story-timeline__item::before {
        content: '';
        position: absolute;
        left: -36px;
        top: 4px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: var(--pink);
        box-shadow: 0 0 20px rgba(7, 214, 160, 0.3);
        border: 2px solid var(--bg);
    }

    @media (max-width: 1024px) {
        .story-section__inner {
            grid-template-columns: 1fr;
            gap: 50px;
        }
    }

    /* =====================================================================
       SECTION 3: MISSION & VISION (Split Cards)
    ====================================================================== */
    .mission-section {
        position: relative;
        width: 100%;
        padding: 60px 5% 60px;
        background: var(--bg);
        overflow: hidden;
        isolation: isolate;
    }

    .mission-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 90% 50%, rgba(7, 214, 160, 0.05), transparent 60%);
    }

    .mission-section__inner {
        max-width: 1280px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
    }

    .mission-card {
        position: relative;
        padding: 50px 40px;
        border-radius: 32px;
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.04), rgba(255, 255, 255, 0.01));
        border: 1px solid rgba(255, 255, 255, 0.04);
        backdrop-filter: blur(16px);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
        transition: all 0.6s cubic-bezier(0.2, 0.9, 0.3, 1.2);
        transform: translateY(40px);
        opacity: 0;
        overflow: hidden;
    }

    .mission-card::before {
        content: '';
        position: absolute;
        inset: -1px;
        border-radius: 32px;
        padding: 1px;
        background: conic-gradient(from 0deg, transparent 0deg, rgba(7, 214, 160, 0.15) 60deg, transparent 120deg, rgba(7, 214, 160, 0.15) 180deg, transparent 240deg, rgba(7, 214, 160, 0.15) 300deg, transparent 360deg);
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.6s ease;
        animation: border-spin 8s linear infinite;
    }

    @keyframes border-spin {
        to {
            transform: rotate(360deg);
        }
    }

    .mission-card:hover {
        transform: translateY(-6px) scale(1.02);
        border-color: rgba(7, 214, 160, 0.1);
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5), 0 0 40px rgba(7, 214, 160, 0.05);
    }

    .mission-card:hover::before {
        opacity: 1;
    }

    .mission-card__icon {
        font-size: 42px;
        margin-bottom: 20px;
        display: block;
        transition: transform 0.5s ease;
    }

    .mission-card__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 28px;
        color: var(--ink);
        margin-bottom: 12px;
    }

    .mission-card__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 16px;
        color: var(--muted);
        line-height: 1.7;
    }

    @media (max-width: 1024px) {
        .mission-section__inner {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 760px) {
        .mission-card {
            padding: 30px 20px;
        }
    }

    /* =====================================================================
       SECTION 4: WHY THE WOLF (Comparison Dashboard)
    ====================================================================== */
    .why-section {
        position: relative;
        width: 100%;
        padding: 60px 5% 60px;
        background: var(--bg);
        overflow: hidden;
        isolation: isolate;
    }

    .why-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 30%, rgba(7, 214, 160, 0.06), transparent 70%);
    }

    .why-section__inner {
        max-width: 1280px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
    }

    .why-header {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 60px;
        opacity: 0;
        transform: translateY(30px);
    }

    .why-header__eyebrow {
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

    .why-header__eyebrow::before,
    .why-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .why-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08;
        color: var(--ink);
    }

    .why-header__title span {
        color: var(--pink);
    }

    .why-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }

    .why-card {
        position: relative;
        padding: 40px 30px;
        border-radius: 28px;
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.03), rgba(255, 255, 255, 0.005));
        border: 1px solid rgba(255, 255, 255, 0.04);
        backdrop-filter: blur(12px);
        transform: translateY(40px);
        opacity: 0;
        transition: all 0.5s cubic-bezier(0.2, 0.9, 0.3, 1.2);
    }

    .why-card:hover {
        transform: translateY(-8px) scale(1.02);
        border-color: rgba(7, 214, 160, 0.1);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
    }

    .why-card__number {
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        font-size: 48px;
        color: rgba(7, 214, 160, 0.05);
        position: absolute;
        top: 20px;
        right: 24px;
        pointer-events: none;
    }

    .why-card__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 22px;
        color: var(--ink);
        margin-bottom: 10px;
        position: relative;
        z-index: 1;
    }

    .why-card__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        color: var(--muted);
        line-height: 1.6;
        position: relative;
        z-index: 1;
    }

    @media (max-width: 1024px) {
        .why-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .why-grid {
            grid-template-columns: 1fr;
        }
        .why-card__number {
            color: rgba(7, 214, 160, 0.31);
            top: 105px;
        }
    }

    /* =====================================================================
       SECTION 5: CORE VALUES (3D Tilt Cards)
    ====================================================================== */
    .values-section {
        position: relative;
        width: 100%;
        padding: 60px 5% 60px;
        background: var(--bg);
        overflow: hidden;
        isolation: isolate;
    }

    .values-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 80%, rgba(7, 214, 160, 0.05), transparent 70%);
    }

    .values-section__inner {
        max-width: 1280px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
    }

    .values-header {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 60px;
        opacity: 0;
        transform: translateY(30px);
    }

    .values-header__eyebrow {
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

    .values-header__eyebrow::before,
    .values-header__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .values-header__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08;
        color: var(--ink);
    }

    .values-header__title span {
        color: var(--pink);
    }

    .values-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
        perspective: 1200px;
    }

    .value-card {
        position: relative;
        padding: 40px 28px;
        border-radius: 28px;
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.05), rgba(255, 255, 255, 0.01));
        border: 1px solid rgba(255, 255, 255, 0.04);
        backdrop-filter: blur(12px);
        transform-style: preserve-3d;
        opacity: 0;
        transform: translateY(40px) scale(0.95) rotateX(6deg);
        transition: transform 0.5s cubic-bezier(0.2, 0.9, 0.3, 1.2), box-shadow 0.5s;
    }

    .value-card:hover {
        transform: translateY(-10px) scale(1.03) rotateX(0deg);
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5), 0 0 40px rgba(7, 214, 160, 0.04);
    }

    .value-card__icon {
        font-size: 36px;
        margin-bottom: 16px;
        display: block;
        transition: transform 0.5s;
    }

    .value-card__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 22px;
        color: var(--ink);
        margin-bottom: 8px;
    }

    .value-card__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        color: var(--muted);
        line-height: 1.6;
    }

    @media (max-width: 1024px) {
        .values-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .values-grid {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       SECTION 8: FINAL CTA
    ====================================================================== */
    .cta-section {
        position: relative;
        width: 100%;
        padding: 80px 5%;
        background: linear-gradient(45deg, rgba(13, 64, 55, 0.6), transparent);
        overflow: hidden;
        isolation: isolate;
        text-align: center;
    }

    .cta-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
    }

    .cta-section__bg::before {
        content: '';
        position: absolute;
        inset: -50%;
        background: conic-gradient(from 0deg at 50% 50%, transparent 0deg, rgba(7, 214, 160, 0.05) 60deg, transparent 120deg, rgba(7, 214, 160, 0.05) 180deg, transparent 240deg, rgba(7, 214, 160, 0.05) 300deg, transparent 360deg);
        animation: cta-spin 20s linear infinite;
    }

    @keyframes cta-spin {
        to {
            transform: rotate(360deg);
        }
    }

    .cta-section__inner {
        position: relative;
        z-index: 2;
        max-width: 800px;
        margin: 0 auto;
        opacity: 0;
        transform: translateY(30px);
    }

    .cta-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        font-size: clamp(36px, 5vw, 48px);
        line-height: 1.08;
        color: var(--ink);
        margin-bottom: 20px;
    }

    .cta-title span {
        color: var(--pink);
    }

    .cta-desc {
        font-family: 'Poppins', sans-serif;
        font-size: 18px;
        color: var(--muted);
        line-height: 1.7;
        margin-bottom: 40px;
    }

    .cta-btn {
        display: inline-block;
        padding: 18px 56px;
        border-radius: 100px;
        background: var(--pink);
        color: #000;
        font-weight: 600;
        font-size: 16px;
        text-decoration: none;
        transition: all 0.4s cubic-bezier(0.2, 0.9, 0.3, 1.2);
        box-shadow: 0 0 30px rgba(7, 214, 160, 0.15);
        border: none;
        cursor: pointer;
    }

    .cta-btn:hover {
        transform: scale(1.06);
        box-shadow: 0 0 60px rgba(7, 214, 160, 0.3);
        background: #06c08e;
    }

    /* ----- GLOBAL RESPONSIVE FIXES ----- */
    @media (min-width: 1300px) and (max-width: 1468px) {
        .about-hero__visual {
            height: 400px;
        }
    }

    @media (max-width: 576px) {
        .about-hero__title {
            font-size: clamp(28px, 7vw, 36px);
        }
        .about-hero__desc {
            font-size: 14px;
        }
        .mission-card,
        .why-card,
        .value-card {
            padding: 28px 20px;
        }
        .cta-title {
            font-size: 26px;
        }
        .cta-desc {
            font-size: 14px;
        }
        .mission-section {
            padding: 0px 5% 60px;
        }
        .story-section,
        .why-section,
        .values-section,
        .stats-section {
            padding: 60px 5% 60px;
        }
    }
</style>

<!-- =================================================================
     SECTION 1: PREMIUM HERO (WITH IMAGE)
================================================================= -->
<section class="about-hero" id="aboutHero">
    <div class="about-hero__bg"></div>
    <div class="about-hero__particles">
        <div class="about-hero__particle" style="left:10%;top:20%;animation-delay:0s;"></div>
        <div class="about-hero__particle" style="left:25%;top:70%;animation-delay:3s;"></div>
        <div class="about-hero__particle" style="left:50%;top:10%;animation-delay:6s;"></div>
        <div class="about-hero__particle" style="left:75%;top:40%;animation-delay:1.5s;"></div>
        <div class="about-hero__particle" style="left:90%;top:80%;animation-delay:4.5s;"></div>
        <div class="about-hero__particle" style="left:40%;top:85%;animation-delay:7.5s;"></div>
        <div class="about-hero__particle" style="left:5%;top:60%;animation-delay:2s;"></div>
        <div class="about-hero__particle" style="left:85%;top:15%;animation-delay:5s;"></div>
    </div>

    <div class="about-hero__inner">
        <div class="about-hero__content">
            <span class="about-hero__badge">About The Wolf</span>
            <h1 class="about-hero__title">We Don't Just <br><span>Automate</span> eCommerce. <br>We Redefine It.</h1>
            <p class="about-hero__desc">
                The Wolf Commerce is a collective of eCommerce engineers, data scientists, and marketplace strategists
                on a mission to build autonomous commerce systems that give brands an unfair advantage across every major platform.
            </p>
            <div class="about-hero__cta-group">
                <a href="#story" class="btn-primary">Discover Our Story</a>
                <a href="#values" class="btn-outline">Our Values</a>
            </div>
        </div>
    </div>
</section>

<!-- =================================================================
     SECTION 2: OUR STORY
================================================================= -->
<section class="story-section" id="story">
    <div class="story-section__bg"></div>
    <div class="story-section__inner">
        <div class="story-content" id="storyContent">
            <span class="story-content__eyebrow">Our Journey</span>
            <h2 class="story-content__title">The Story Behind <span>The Wolf</span></h2>
            <p class="story-content__desc">
                Born from the frustration of fragmented eCommerce tools, The Wolf Commerce was founded to unify
                the chaos of multi-channel selling. We realized that brands were drowning in manual processes,
                disparate data, and missed opportunities.
            </p>
            <p class="story-content__desc">
                Our mission became clear: Build an autonomous, AI-driven engine that acts as an unfair advantage
                for brands, allowing them to scale across Amazon, Walmart, Shopify, and beyond—without the burnouts.
            </p>
            <a href="#cta" class="btn-primary" style="margin-top: 10px;">Join the Pack</a>
        </div>
        <div class="story-timeline" id="storyTimeline">
            <div class="story-timeline__item">
                <span class="story-timeline__year">2023</span>
                <span class="story-timeline__text">Conceptualized the unified automation core based on real marketplace pain points.</span>
            </div>
            <div class="story-timeline__item">
                <span class="story-timeline__year">2024</span>
                <span class="story-timeline__text">Launched beta automation for Amazon & Shopify. Achieved 98% efficiency for early partners.</span>
            </div>
            <div class="story-timeline__item">
                <span class="story-timeline__year">2025</span>
                <span class="story-timeline__text">Expanded to 6 major marketplaces. Hundreds of brands now trust the Wolf pack.</span>
            </div>
        </div>
    </div>
</section>

<!-- =================================================================
     SECTION 3: MISSION & VISION
================================================================= -->
<section class="mission-section" id="mission">
    <div class="mission-section__bg"></div>
    <div class="mission-section__inner">
        <div class="mission-card" data-mission="1">
            <span class="mission-card__icon">🚀</span>
            <h3 class="mission-card__title">Our Mission</h3>
            <p class="mission-card__desc">
                To liberate eCommerce brands from operational complexity. We build autonomous systems
                that handle the heavy lifting, so founders can focus on product and growth.
            </p>
        </div>
        <div class="mission-card" data-mission="2">
            <span class="mission-card__icon">🔭</span>
            <h3 class="mission-card__title">Our Vision</h3>
            <p class="mission-card__desc">
                A world where every brand, regardless of size, has access to enterprise-level automation,
                enabling them to compete and dominate on a global scale.
            </p>
        </div>
    </div>
</section>

<!-- =================================================================
     SECTION 4: WHY THE WOLF
================================================================= -->
<section class="why-section" id="whyWolf">
    <div class="why-section__bg"></div>
    <div class="why-section__inner">
        <div class="why-header" id="whyHeader">
            <span class="why-header__eyebrow">Why The Wolf</span>
            <h2 class="why-header__title">Why Brands Choose <span>The Wolf</span></h2>
        </div>
        <div class="why-grid" id="whyGrid">
            <div class="why-card">
                <span class="why-card__number">01</span>
                <h3 class="why-card__title">Unified Intelligence</h3>
                <p class="why-card__desc">Manage Amazon, Walmart, Shopify, TikTok, eBay, and Etsy from one AI-driven command center.</p>
            </div>
            <div class="why-card">
                <span class="why-card__number">02</span>
                <h3 class="why-card__title">Autonomous Operation</h3>
                <p class="why-card__desc">Our engine runs 24/7. Pricing, inventory, and ads are optimized in real-time without human intervention.</p>
            </div>
            <div class="why-card">
                <span class="why-card__number">03</span>
                <h3 class="why-card__title">Unfair Advantage</h3>
                <p class="why-card__desc">Built by marketplace veterans. We give you the same technology stack used by billion-dollar brands.</p>
            </div>
        </div>
    </div>
</section>

<!-- =================================================================
     SECTION 5: CORE VALUES
================================================================= -->
<section class="values-section" id="values">
    <div class="values-section__bg"></div>
    <div class="values-section__inner">
        <div class="values-header" id="valuesHeader">
            <span class="values-header__eyebrow">The Code</span>
            <h2 class="values-header__title">Our Core <span>Values</span></h2>
        </div>
        <div class="values-grid" id="valuesGrid">
            <div class="value-card">
                <span class="value-card__icon">🛡️</span>
                <h3 class="value-card__title">Integrity</h3>
                <p class="value-card__desc">We build transparent systems. Your data is yours, and your success is our priority.</p>
            </div>
            <div class="value-card">
                <span class="value-card__icon">💡</span>
                <h3 class="value-card__title">Innovation</h3>
                <p class="value-card__desc">We are engineers at heart. We constantly evolve our AI to stay ahead of marketplace algorithms.</p>
            </div>
            <div class="value-card">
                <span class="value-card__icon">🔍</span>
                <h3 class="value-card__title">Transparency</h3>
                <p class="value-card__desc">No black boxes. We provide full visibility into every automated decision our system makes.</p>
            </div>
            <div class="value-card">
                <span class="value-card__icon">⚡</span>
                <h3 class="value-card__title">Automation</h3>
                <p class="value-card__desc">We are obsessed with efficiency. If a process can be automated, we build it to run perfectly.</p>
            </div>
            <div class="value-card">
                <span class="value-card__icon">📈</span>
                <h3 class="value-card__title">Growth</h3>
                <p class="value-card__desc">Our system is designed for one thing: exponential, sustainable growth for your brand.</p>
            </div>
            <div class="value-card">
                <span class="value-card__icon">🤝</span>
                <h3 class="value-card__title">Long-Term Partnership</h3>
                <p class="value-card__desc">We don't just onboard and leave. We grow, optimize, and scale alongside your business.</p>
            </div>
        </div>
    </div>
</section>

<!-- =================================================================
     SECTION 8: FINAL CTA
================================================================= -->
<section class="cta-section" id="cta">
    <div class="cta-section__bg"></div>
    <div class="cta-section__inner">
        <h2 class="cta-title">Ready to Dominate <br><span>Your Digital Pack?</span></h2>
        <p class="cta-desc">Join the forward-thinking brands that have already harnessed the power of autonomous eCommerce. Let's build your unfair advantage.</p>
        <a href="#" class="cta-btn">Start Your Journey</a>
    </div>
</section>

<!-- ===== SCRIPTS ===== -->
<script src="https://unpkg.com/lenis@1.3.25/dist/lenis.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

<script>
    (function() {
        gsap.registerPlugin(ScrollTrigger);

        // ----- LENIS smooth scroll -----
        const lenis = new Lenis({
            duration: 1.25,
            easing: (t) => 1 - Math.pow(1 - t, 3),
            smoothWheel: true
        });
        lenis.on('scroll', ScrollTrigger.update);
        gsap.ticker.add((time) => lenis.raf(time * 1000));
        gsap.ticker.lagSmoothing(0);

        // ========================================================
        // 1. HERO ANIMATIONS
        // ========================================================
        const heroTL = gsap.timeline();
        heroTL.from('.about-hero__content', {
                opacity: 0,
                y: 40,
                duration: 1,
                ease: 'power3.out'
            })
            .from('.about-hero__image', {
                opacity: 0,
                scale: 0.85,
                duration: 1.2,
                ease: 'power3.out'
            }, '-=0.6')
            .from('.about-hero__image-glow', {
                opacity: 0,
                scale: 0.5,
                duration: 1,
                ease: 'power3.out'
            }, '-=0.8');

        // ========================================================
        // 2. STORY SECTION
        // ========================================================
        gsap.to('#storyContent', {
            scrollTrigger: {
                trigger: '#storyContent',
                start: 'top 80%'
            },
            opacity: 1,
            x: 0,
            duration: 0.8,
            ease: 'power2.out'
        });
        gsap.to('.story-timeline__item', {
            scrollTrigger: {
                trigger: '.story-timeline',
                start: 'top 80%'
            },
            opacity: 1,
            y: 0,
            duration: 0.6,
            stagger: 0.15,
            ease: 'power2.out'
        });

        // ========================================================
        // 3. MISSION & VALUES
        // ========================================================
        gsap.utils.toArray('.mission-card').forEach((card, i) => {
            gsap.to(card, {
                scrollTrigger: {
                    trigger: card,
                    start: 'top 85%'
                },
                opacity: 1,
                y: 0,
                duration: 0.8,
                delay: i * 0.1,
                ease: 'back.out(1.4)'
            });
        });

        gsap.utils.toArray('.value-card').forEach((card) => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                gsap.to(card, {
                    rotationY: x * 8,
                    rotationX: -y * 6,
                    duration: 0.5,
                    ease: 'power2.out'
                });
            });
            card.addEventListener('mouseleave', () => {
                gsap.to(card, {
                    rotationY: 0,
                    rotationX: 0,
                    duration: 0.5,
                    ease: 'power2.out'
                });
            });
        });

        // ========================================================
        // 4. WHY THE WOLF & VALUES HEADERS
        // ========================================================
        gsap.to('#whyHeader, #valuesHeader', {
            scrollTrigger: {
                trigger: '#whyHeader',
                start: 'top 85%'
            },
            opacity: 1,
            y: 0,
            duration: 0.8,
            ease: 'power3.out'
        });

        gsap.utils.toArray('.why-card, .value-card').forEach((card, i) => {
            gsap.to(card, {
                scrollTrigger: {
                    trigger: card,
                    start: 'top 85%'
                },
                opacity: 1,
                y: 0,
                scale: 1,
                rotateX: 0,
                duration: 0.7,
                delay: i * 0.08,
                ease: 'back.out(1.4)'
            });
        });

        // ========================================================
        // 5. FINAL CTA REVEAL
        // ========================================================
        gsap.to('.cta-section__inner', {
            scrollTrigger: {
                trigger: '.cta-section',
                start: 'top 80%'
            },
            opacity: 1,
            y: 0,
            duration: 1,
            ease: 'power3.out'
        });

        // ========================================================
        // 6. RESPONSIVE REFRESH
        // ========================================================
        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => ScrollTrigger.refresh(), 200);
        });
    })();
</script>

<?php include 'footer.php'; ?>