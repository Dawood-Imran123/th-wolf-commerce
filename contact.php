<?php
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
if (empty($_SESSION['wolf_contact_csrf'])) { $_SESSION['wolf_contact_csrf'] = bin2hex(random_bytes(32)); }
$wolfFlash = $_SESSION['wolf_contact_flash'] ?? [];
unset($_SESSION['wolf_contact_flash']);
$wolfOld = $wolfFlash['old'] ?? [];
$wolfEsc = static function ($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); };
$wolfValue = static function ($key) use ($wolfOld, $wolfEsc): string { return $wolfEsc($wolfOld[$key] ?? ''); };
$wolfSelected = static function ($key, $value) use ($wolfOld): string { return ($wolfOld[$key] ?? '') === $value ? ' selected' : ''; };
$wolfSeoPage = 'contact.php';
include __DIR__ . '/header.php';
?>

<!-- =====================================================================
     PAGE SPECIFIC CSS (Only for Contact Page)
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
        padding: 80px 0 80px;
    }

    .section-padding-sm {
        padding: 80px 0 100px;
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
       SECTION 1: PREMIUM HERO
    ====================================================================== */
    .contact-hero {
        position: relative;
        width: 100%;
        min-height: 90vh;
        min-height: 90svh;
        display: flex;
        align-items: center;
        padding: 140px 0 80px;
        overflow: hidden;
        isolation: isolate;
    }

    .contact-hero__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 40%, rgba(7, 214, 160, 0.08), transparent 70%);
    }

    .contact-hero__bg::before {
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

    .contact-hero__inner {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 60px;
    }

    .contact-hero__content {
        flex: 1 1 50%;
        opacity: 0;
        transform: translateY(30px);
    }

    .contact-hero__badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-family: 'Inter', sans-serif;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: var(--pink);
        margin-bottom: 24px;
    }

    .contact-hero__badge::before,
    .contact-hero__badge::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .contact-hero__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(42px, 5vw, 68px);
        line-height: 1.05;
        letter-spacing: -0.02em;
        color: var(--ink);
        margin-bottom: 24px;
    }

    .contact-hero__title span {
        color: var(--pink);
        text-shadow: 0 0 40px rgba(7, 214, 160, 0.15);
    }

    .contact-hero__desc {
        font-family: 'Inter', sans-serif;
        font-size: clamp(16px, 1.1vw, 18px);
        line-height: 1.7;
        color: var(--muted);
        max-width: 520px;
        margin-bottom: 36px;
    }

    .contact-hero__cta-group {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
    }

    .contact-hero__visual {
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

    .contact-hero__visual img {
        width: 120%;
        max-width: 900px;
        height: auto;
        border-radius: 32px;
        transform: rotateY(-5deg) rotateX(5deg);
        transition: transform 0.6s ease;
    }

    .contact-hero__visual:hover img {
        transform: rotateY(0deg) rotateX(0deg) scale(1.02);
    }

    @media (max-width: 1024px) {
        .contact-hero {
            min-height: auto;
        }

        .contact-hero__inner {
            flex-direction: column;
            text-align: center;
        }

        .contact-hero__desc {
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
        }

        .contact-hero__cta-group {
            justify-content: center;
        }

        .contact-hero__visual {
            height: auto;
            margin-top: 40px;
        }

        .contact-hero__visual img {
            max-width: 80%;
            transform: none;
        }

        .contact-hero__visual:hover img {
            transform: scale(1.02);
        }
    }

    /* =====================================================================
       SECTION 2: CONTACT OPTIONS (Interactive Cards)
    ====================================================================== */
    .contact-options-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
    }

    .contact-options-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 70% 50% at 10% 50%, rgba(7, 214, 160, 0.04), transparent 60%);
    }

    .contact-options-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }

    .contact-option-card {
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
        text-align: center;
        height: 100%;
    }

    .contact-option-card::before {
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

    .contact-option-card:hover {
        transform: translateY(-8px) scale(1.02);
        border-color: rgba(7, 214, 160, 0.1);
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5), 0 0 40px rgba(7, 214, 160, 0.05);
    }

    .contact-option-card:hover::before {
        opacity: 1;
    }

    .contact-option-card__icon {
        font-size: 36px;
        display: block;
        margin-bottom: 16px;
        transition: transform 0.5s;
    }

    .contact-option-card:hover .contact-option-card__icon {
        transform: scale(1.15) rotate(-5deg);
    }

    .contact-option-card__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 20px;
        color: var(--ink);
        margin-bottom: 6px;
    }

    .contact-option-card__desc {
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        color: var(--muted);
        line-height: 1.6;
    }

    @media (max-width: 1024px) {
        .contact-options-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .contact-options-grid {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       SECTION 3: CONTACT FORM (Luxury Enterprise)
    ====================================================================== */
    .contact-form-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
    }

    .contact-form-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 30%, rgba(7, 214, 160, 0.06), transparent 70%);
    }

    .contact-form-section__inner {
        display: flex;
        gap: 80px;
        align-items: flex-start;
    }

    .contact-form-content {
        flex: 1;
        opacity: 0;
        transform: translateX(-30px);
    }

    .contact-form-content__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-family: 'Inter', sans-serif;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: var(--pink);
        margin-bottom: 20px;
    }

    .contact-form-content__eyebrow::before,
    .contact-form-content__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .contact-form-content__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(36px, 4vw, 52px);
        line-height: 1.08;
        color: var(--ink);
        margin-bottom: 20px;
    }

    .contact-form-content__title span {
        color: var(--pink);
    }

    .contact-form-content__desc {
        font-family: 'Inter', sans-serif;
        font-size: 16px;
        line-height: 1.7;
        color: var(--muted);
        margin-bottom: 30px;
    }

    /* Premium Form */
    .contact-form-wrapper {
        flex: 1.2;
        opacity: 0;
        transform: translateX(30px);
    }

    .contact-form {
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.03), rgba(255, 255, 255, 0.005));
        border: 1px solid rgba(255, 255, 255, 0.04);
        backdrop-filter: blur(16px);
        border-radius: 32px;
        padding: 48px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
    }

    .contact-form__row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }

    .contact-form__group {
        position: relative;
        margin-bottom: 20px;
    }

    .contact-form__label {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 500;
        color: var(--muted);
        margin-bottom: 8px;
    }

    .contact-form__input,
    .contact-form__select,
    .contact-form__textarea {
        width: 100%;
        padding: 14px 18px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.06);
        color: var(--ink);
        font-family: 'Inter', sans-serif;
        font-size: 15px;
        transition: all 0.3s ease;
        outline: none;
    }

    /* ---------- FIX: DROPDOWN OPTIONS BACKGROUND COLOR ---------- */
    .contact-form__select option {
        background-color: #000000;
        /* Solid black background for dropdown options */
        color: #ffffff;
        /* Ensure text is white for visibility */
    }

    /* ----------------------------------------------------------- */

    .contact-form__input:focus,
    .contact-form__select:focus,
    .contact-form__textarea:focus {
        border-color: var(--pink);
        box-shadow: 0 0 30px rgba(7, 214, 160, 0.05);
        background: rgba(255, 255, 255, 0.05);
    }

    .contact-form__input::placeholder,
    .contact-form__textarea::placeholder {
        color: rgba(255, 255, 255, 0.2);
    }

    .contact-form__textarea {
        min-height: 120px;
        resize: vertical;
    }

    .contact-form__select {
        appearance: none;
        cursor: pointer;
    }

    .contact-form__select-wrapper {
        position: relative;
    }

    .contact-form__select-wrapper::after {
        content: '▼';
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 10px;
        color: var(--muted);
        pointer-events: none;
    }

    .contact-form__submit {
        width: 100%;
        padding: 16px;
        border-radius: 14px;
        background: var(--pink);
        color: #000;
        font-weight: 700;
        font-size: 16px;
        border: none;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.2, 0.9, 0.3, 1.2);
        margin-top: 10px;
        box-shadow: 0 0 20px rgba(7, 214, 160, 0.1);
    }

    .contact-form__submit:hover {
        transform: scale(1.02);
        box-shadow: 0 0 50px rgba(7, 214, 160, 0.3);
        background: #06c08e;
    }

    @media (max-width: 1024px) {
        .contact-form-section__inner {
            flex-direction: column;
            gap: 50px;
        }
    }

    @media (max-width: 760px) {
        .contact-form {
            padding: 30px 20px;
        }

        .contact-form__row {
            grid-template-columns: 1fr;
            gap: 0;
        }
    }

    /* =====================================================================
       SECTION 4: WHY CONTACT US
    ====================================================================== */
    .contact-why-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
    }

    .contact-why-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 30%, rgba(7, 214, 160, 0.04), transparent 70%);
    }

    .contact-why-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .contact-why-card {
        padding: 30px 24px;
        border-radius: 24px;
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.03), rgba(255, 255, 255, 0.005));
        border: 1px solid rgba(255, 255, 255, 0.04);
        text-align: center;
        transform: translateY(30px) scale(0.95);
        opacity: 0;
        transition: all 0.5s cubic-bezier(0.2, 0.9, 0.3, 1.2);
    }

    .contact-why-card:hover {
        transform: translateY(-6px) scale(1.02);
        border-color: rgba(7, 214, 160, 0.1);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
    }

    .contact-why-card__icon {
        font-size: 32px;
        display: block;
        margin-bottom: 12px;
        transition: transform 0.5s;
    }

    .contact-why-card:hover .contact-why-card__icon {
        transform: scale(1.2) rotateY(-15deg);
    }

    .contact-why-card__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 18px;
        color: var(--ink);
        margin-bottom: 6px;
    }

    .contact-why-card__desc {
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        color: var(--muted);
        line-height: 1.5;
    }

    @media (max-width: 1024px) {
        .contact-why-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .contact-why-grid {
            grid-template-columns: 1fr;
        }
    }

    /* =====================================================================
       SECTION 5: CONSULTATION PROCESS (Horizontal Timeline)
    ====================================================================== */
    .contact-process-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
    }

    .contact-process-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 50%, rgba(7, 214, 160, 0.05), transparent 70%);
    }

    .contact-process-timeline {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 20px;
        position: relative;
        padding: 40px 0;
    }

    /* Central connecting line */
    .contact-process-timeline::before {
        content: '';
        position: absolute;
        left: 10%;
        right: 10%;
        top: 50%;
        height: 2px;
        background: linear-gradient(to right, var(--pink), rgba(7, 214, 160, 0.1));
        transform: translateY(-50%);
        opacity: 0.3;
    }

    .contact-process-step {
        text-align: center;
        position: relative;
        padding: 0 10px;
        opacity: 0;
        transform: translateY(30px);
    }

    .contact-process-step::before {
        content: '';
        position: absolute;
        left: 50%;
        top: 50%;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: var(--pink);
        box-shadow: 0 0 20px rgba(7, 214, 160, 0.5);
        transform: translate(-50%, -50%);
        z-index: 2;
        border: 2px solid var(--bg);
    }

    .contact-process-step__number {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 14px;
        color: var(--pink);
        margin-bottom: 8px;
        display: block;
    }

    .contact-process-step__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 16px;
        color: var(--ink);
        margin-bottom: 4px;
    }

    .contact-process-step__desc {
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        color: var(--muted);
        line-height: 1.4;
    }

    @media (max-width: 1024px) {
        .contact-process-timeline {
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
        }

        .contact-process-timeline::before {
            display: none;
        }
    }

    @media (max-width: 760px) {
        .contact-process-timeline {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .contact-process-step::before {
            display: none;
        }
    }

    /* =====================================================================
       SECTION 6: FAQ (Luxury Accordion)
    ====================================================================== */
    .contact-faq-section {
        background: var(--bg);
        position: relative;
        overflow: hidden;
        isolation: isolate;
        padding: 60px 0 80px;
    }

    .contact-faq-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 20%, rgba(7, 214, 160, 0.04), transparent 70%);
    }

    .contact-faq-inner {
        max-width: 800px;
        margin: 0 auto;
    }

    .contact-faq-item {
        border-bottom: 1px solid rgba(255, 255, 255, 0.04);
        transition: border-color 0.3s;
    }

    .contact-faq-item:hover {
        border-color: rgba(7, 214, 160, 0.15);
    }

    .contact-faq-question {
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

    .contact-faq-question:hover {
        color: var(--pink);
    }

    .contact-faq-question .icon {
        font-size: 24px;
        color: var(--pink);
        transition: transform 0.4s cubic-bezier(0.2, 0.9, 0.3, 1.2);
        flex-shrink: 0;
        margin-left: 16px;
    }

    .contact-faq-item.active .contact-faq-question .icon {
        transform: rotate(45deg);
    }

    .contact-faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.5s cubic-bezier(0.2, 0.9, 0.3, 1.2), opacity 0.4s ease, padding 0.4s ease;
        opacity: 0;
        padding: 0 0 0 0;
    }

    .contact-faq-item.active .contact-faq-answer {
        max-height: 200px;
        opacity: 1;
        padding: 0 0 24px 0;
    }

    .contact-faq-answer p {
        font-family: 'Inter', sans-serif;
        font-size: 15px;
        color: var(--muted);
        line-height: 1.7;
    }

    /* =====================================================================
       SECTION 7: FINAL CTA
    ====================================================================== */
    .contact-cta-section {
        position: relative;
        width: 100%;
        padding: 120px 0;
        background: var(--bg);
        overflow: hidden;
        isolation: isolate;
        text-align: center;
    }

    .contact-cta-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 50%, rgba(7, 214, 160, 0.08), transparent 70%);
    }

    .contact-cta-section__bg::before {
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

    .contact-cta-inner {
        max-width: 800px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
        opacity: 0;
        transform: translateY(30px);
    }

    .contact-cta-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(36px, 5vw, 64px);
        line-height: 1.08;
        color: var(--ink);
        margin-bottom: 20px;
    }

    .contact-cta-title span {
        color: var(--pink);
    }

    .contact-cta-desc {
        font-family: 'Inter', sans-serif;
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
            padding: 60px 0 10px;
        }

        .contact-form-content__title {
            font-size: 26px;
        }

        .contact-form-section__inner {
            align-items: normal;
        }

        .contact-form-content {
            padding: 0px 6px;
        }

        .contact-form-content__desc {
            font-size: 14px;
        }

        .contact-hero__visual {
            margin-top: 0px;
        }

        .contact-hero__visual img {
            max-width: 100%;
        }

        .contact-hero {
            padding: 140px 0 10px;
        }

        .contact-hero__title {
            font-size: 28px;
        }

        .contact-option-card,
        .contact-why-card {
            padding: 24px 16px;
        }

        .contact-cta-title {
            font-size: 28px;
        }

        .btn-primary-wolf,
        .btn-outline-wolf {
            width: 100%;
            text-align: center;
        }

        .contact-hero__visual img {
            padding: 10px;
        }
    }
    /* Contact submission feedback */
    .wolf-contact-feedback { padding: 15px 18px; margin-bottom: 22px; border-radius: 14px; border: 1px solid #07D6A0; color: #b5ffe8; background: rgba(7,214,160,.08); overflow-wrap: anywhere; }
    .wolf-contact-feedback.error { border-color: #f87171; color: #fecaca; background: rgba(248,113,113,.08); }
    .wolf-contact-feedback.saved { border-color: #eab308; color: #fde68a; background: rgba(234,179,8,.08); }
    .contact-form__submit:disabled { opacity: .65; cursor: wait; }
    .wolf-contact-hp { position:absolute; left:-10000px; width:1px; height:1px; overflow:hidden; }
</style>

<!-- =====================================================================
     SECTION 1: PREMIUM HERO
====================================================================== -->
<section class="contact-hero">
    <div class="contact-hero__bg"></div>
    <div class="container-custom contact-hero__inner">
        <div class="contact-hero__content">
            <span class="contact-hero__badge">Contact Us</span>
            <h1 class="contact-hero__title">Let's Build Your<br><span>Next Marketplace</span> Success</h1>
            <p class="contact-hero__desc">
                Ready to automate your eCommerce operations? Speak with our AI experts and discover how The Wolf Commerce can give your brand an unfair advantage across Amazon, Walmart, Shopify, and beyond.
            </p>
            <div class="contact-hero__cta-group">
                <a href="#form" class="btn-primary-wolf">Book Free Consultation</a>
            </div>
        </div>
        <div class="contact-hero__visual">
            <!-- Premium AI Communication Dashboard Illustration (Placeholder) -->
            <img src="assets/contact.png" alt="AI Commerce Consultation Dashboard">
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 2: CONTACT OPTIONS (Interactive Glass Cards)
====================================================================== -->
<section class="contact-options-section section-padding" id="options">
    <div class="contact-options-section__bg"></div>
    <div class="container-custom">
        <div class="contact-options-grid" id="contactOptionsGrid">
            <div class="contact-option-card">
                <span class="contact-option-card__icon"><i class="fa-regular fa-envelope"></i></span>
                <h3 class="contact-option-card__title">Email Us</h3>
                <p class="contact-option-card__desc">info@thewolfcommerce.com</p>
            </div>
            <div class="contact-option-card">
                <span class="contact-option-card__icon"><i class="fa-solid fa-location-dot"></i></span>
                <h3 class="contact-option-card__title">Address</h3>
                <p class="contact-option-card__desc">216 walnut ln bossier city la 71111</p>
            </div>
        </div>
    </div>
</section>

<!-- =====================================================================
     SECTION 3: CONTACT FORM (Luxury Enterprise Form)
====================================================================== -->
<section class="contact-form-section section-padding" id="form">
    <div class="contact-form-section__bg"></div>
    <div class="container-custom contact-form-section__inner">
        <div class="contact-form-content">
            <span class="contact-form-content__eyebrow">Get In Touch</span>
            <h2 class="contact-form-content__title">Let's Discuss Your<br><span>Automation Strategy</span></h2>
            <p class="contact-form-content__desc">
                Fill out the form below and our team of marketplace specialists will reach out within 24 hours to build a custom growth roadmap for your brand.
            </p>
        </div>
        <div class="contact-form-wrapper">
            <form class="contact-form" id="contactForm" action="contact-process.php" method="POST">
                <?php if (!empty($wolfFlash['message'])): ?>
                    <div class="wolf-contact-feedback <?= $wolfEsc($wolfFlash['status'] ?? 'error') ?>" role="status"><?= $wolfEsc($wolfFlash['message']) ?></div>
                <?php endif; ?>
                <input type="hidden" name="csrf_token" value="<?= $wolfEsc($_SESSION['wolf_contact_csrf']) ?>">
                <div class="wolf-contact-hp" aria-hidden="true"><label for="wolfWebsite">Leave blank</label><input id="wolfWebsite" name="website_check" tabindex="-1" autocomplete="off"></div>
                <div class="contact-form__row">
                    <div class="contact-form__group">
                        <label for="wolf-full_name" class="contact-form__label">Full Name</label>
                        <input type="text" name="full_name" id="wolf-full_name" maxlength="150" value="<?= $wolfValue('full_name') ?>" class="contact-form__input" placeholder="Enter your full name" required>
                    </div>
                    <div class="contact-form__group">
                        <label for="wolf-email" class="contact-form__label">Email Address</label>
                        <input type="email" name="email" id="wolf-email" maxlength="254" value="<?= $wolfValue('email') ?>" class="contact-form__input" placeholder="Enter your email" required>
                    </div>
                </div>
                <div class="contact-form__row">
                    <div class="contact-form__group">
                        <label for="wolf-phone" class="contact-form__label">Phone Number</label>
                        <input type="tel" name="phone" id="wolf-phone" maxlength="40" value="<?= $wolfValue('phone') ?>" class="contact-form__input" placeholder="Enter your phone number">
                    </div>
                    <div class="contact-form__group">
                        <label for="wolf-company_name" class="contact-form__label">Company Name</label>
                        <input type="text" name="company_name" id="wolf-company_name" maxlength="180" value="<?= $wolfValue('company_name') ?>" class="contact-form__input" placeholder="Enter your company name">
                    </div>
                </div>
                <div class="contact-form__row">
                    <div class="contact-form__group">
                        <label for="wolf-marketplace" class="contact-form__label">Primary Marketplace</label>
                        <div class="contact-form__select-wrapper">
                            <select name="marketplace" id="wolf-marketplace" class="contact-form__select">
                                <option value=""<?= $wolfSelected('marketplace', '') ?>>Select a platform</option>
                                <option value="Amazon"<?= $wolfSelected('marketplace', 'Amazon') ?>>Amazon Automation</option>
                                <option value="eBay"<?= $wolfSelected('marketplace', 'eBay') ?>>eBay Automation</option>
                                <option value="Etsy"<?= $wolfSelected('marketplace', 'Etsy') ?>>Etsy Automation</option>
                                <option value="Walmart"<?= $wolfSelected('marketplace', 'Walmart') ?>>Walmart Automation</option>
                                <option value="Shopify"<?= $wolfSelected('marketplace', 'Shopify') ?>>Shopify Automation</option>
                                <option value="TikTok Shop"<?= $wolfSelected('marketplace', 'TikTok Shop') ?>>TikTok Shop Automation</option>
                            </select>
                        </div>
                    </div>
                    <div class="contact-form__group">
                        <label for="wolf-monthly_revenue" class="contact-form__label">Monthly Revenue</label>
                        <div class="contact-form__select-wrapper">
                            <select name="monthly_revenue" id="wolf-monthly_revenue" class="contact-form__select">
                                <option value=""<?= $wolfSelected('monthly_revenue', '') ?>>Select a range</option>
                                <option value="0-10k"<?= $wolfSelected('monthly_revenue', '0-10k') ?>>$0 - $10k</option>
                                <option value="10k-50k"<?= $wolfSelected('monthly_revenue', '10k-50k') ?>>$10k - $50k</option>
                                <option value="50k-250k"<?= $wolfSelected('monthly_revenue', '50k-250k') ?>>$50k - $250k</option>
                                <option value="250k-1m"<?= $wolfSelected('monthly_revenue', '250k-1m') ?>>$250k - $1M</option>
                                <option value="1m+"<?= $wolfSelected('monthly_revenue', '1m+') ?>>$1M+</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="contact-form__group">
                    <label for="wolf-message" class="contact-form__label">Your Message</label>
                    <textarea name="message" id="wolf-message" maxlength="5000" class="contact-form__textarea" placeholder="Tell us about your goals and current marketplace challenges..." rows="4"><?= $wolfValue('message') ?></textarea>
                </div>
                <button type="submit" class="contact-form__submit">Send Message</button>
            </form>
        </div>
    </div>
</section>

<!-- =====================================================================
     PAGE SPECIFIC JAVASCRIPT (GSAP & ScrollTrigger)
========================================================================= -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script>
    // Submission works independently of the animation library.
    const wolfForm = document.getElementById('contactForm');
    const wolfSubmit = wolfForm.querySelector('button[type="submit"]');
    wolfForm.addEventListener('submit', () => { wolfSubmit.disabled = true; wolfSubmit.textContent = 'Sending...'; });
    window.addEventListener('pageshow', () => { wolfSubmit.disabled = false; wolfSubmit.textContent = 'Send Message'; });
    if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') {
        document.querySelectorAll('.contact-hero__content, .contact-hero__visual, .contact-option-card, .contact-form-content, .contact-form-wrapper').forEach(el => { el.style.opacity = '1'; el.style.transform = 'none'; });
    } else {
    gsap.registerPlugin(ScrollTrigger);

    // 1. Hero Animations
    gsap.to('.contact-hero__content', {
        opacity: 1,
        y: 0,
        duration: 1,
        ease: 'power3.out'
    });
    gsap.to('.contact-hero__visual', {
        opacity: 1,
        x: 0,
        duration: 1,
        delay: 0.2,
        ease: 'power3.out'
    });

    // 2. Contact Options Stagger
    gsap.utils.toArray('.contact-option-card').forEach((card, i) => {
        gsap.to(card, {
            scrollTrigger: {
                trigger: card,
                start: 'top 85%'
            },
            opacity: 1,
            y: 0,
            duration: 0.7,
            delay: i * 0.1,
            ease: 'back.out(1.4)'
        });
    });

    // 3. Form & Content Reveal
    gsap.to('.contact-form-content', {
        scrollTrigger: {
            trigger: '.contact-form-content',
            start: 'top 80%'
        },
        opacity: 1,
        x: 0,
        duration: 0.8,
        ease: 'power2.out'
    });
    gsap.to('.contact-form-wrapper', {
        scrollTrigger: {
            trigger: '.contact-form-wrapper',
            start: 'top 80%'
        },
        opacity: 1,
        x: 0,
        duration: 0.8,
        delay: 0.1,
        ease: 'power2.out'
    });

    // 4. Why Contact Stagger
    gsap.utils.toArray('.contact-why-card').forEach((card, i) => {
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

    // 5. Process Timeline Stagger
    gsap.utils.toArray('.contact-process-step').forEach((step, i) => {
        gsap.to(step, {
            scrollTrigger: {
                trigger: step,
                start: 'top 85%'
            },
            opacity: 1,
            y: 0,
            duration: 0.6,
            delay: i * 0.1,
            ease: 'power2.out'
        });
    });

    // 6. FAQ Accordion
    document.querySelectorAll('.contact-faq-question').forEach(question => {
        question.addEventListener('click', function() {
            const item = this.parentElement;
            const isActive = item.classList.contains('active');
            document.querySelectorAll('.contact-faq-item').forEach(i => i.classList.remove('active'));
            if (!isActive) item.classList.add('active');
        });
    });

    // 7. Final CTA
    gsap.to('.contact-cta-inner', {
        scrollTrigger: {
            trigger: '.contact-cta-inner',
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
    }
</script>

<?php include 'footer.php'; ?>