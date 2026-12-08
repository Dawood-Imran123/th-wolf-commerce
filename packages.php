<?php
// Shared header may use either the camelCase or snake_case page variables.
$pageTitle = $page_title = 'eCommerce & YouTube Automation Packages | The Wolf Commerce';
$pageDescription = $page_description = 'Compare The Wolf Commerce eCommerce and YouTube automation packages and request a free consultation.';
$pageCanonical = $page_canonical = 'https://thewolfcommerce.com/packages.php';
$page_schema_home = false;
$wolfSeoPage = 'packages.php';
include __DIR__ . '/header.php';
?>

<style>
/* ============================================================
   PACKAGES PAGE — PREMIUM ENTERPRISE DESIGN
============================================================ */
.wc-packages-page {
  --primary: #07d6a0;
  --primary-light: #52e9bc;
  --secondary: #8ff5d7;
  --success: #8ee6b0;
  --warning: #f5b942;
  --white: #ffffff;
  --bg: #080d0c;
  --bg-2: #0d1513;
  --glass: rgba(255,255,255,0.045);
  --glass-strong: rgba(255,255,255,0.07);
  --glass-border: rgba(255,255,255,0.09);
  --text: #ffffff;
  --text-dim: rgba(255,255,255,0.76);
  --text-dimmer: rgba(255,255,255,0.64);
  --font-display: "Poppins", sans-serif;
  --font-body: "Poppins", sans-serif;
  --font-mono: "JetBrains Mono", ui-monospace, monospace;
}

/* --- Hero / Banner --- */
.wc-packages-page .wc-packages-hero {
    position: relative;
    padding: 120px 0 64px;
    background: var(--bg);
    overflow: hidden;
    min-height: 38vh;
    display: flex;
    align-items: center;
}
.wc-packages-page .wc-packages-hero::before {
    content: "";
    position: absolute;
    width: 700px; height: 700px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(7, 214, 160, 0.12), transparent 70%);
    top: -250px; left: -200px;
    pointer-events: none;
}
.wc-packages-page .wc-packages-hero::after {
    content: "";
    position: absolute;
    width: 600px; height: 600px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(143, 245, 215, 0.10), transparent 70%);
    bottom: -250px; right: -200px;
    pointer-events: none;
}
.wc-packages-page .wc-packages-hero .wc-hero-particles {
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
    overflow: hidden;
}
.wc-packages-page .wc-packages-hero .wc-hero-particles span {
    position: absolute;
    display: block;
    width: 4px; height: 4px;
    background: var(--secondary);
    border-radius: 50%;
    opacity: 0;
    animation: wcPackagesParticleFloat 12s infinite ease-in-out;
    box-shadow: 0 0 10px rgba(143, 245, 215, 0.3);
}
.wc-packages-page .wc-packages-hero .wc-hero-particles span:nth-child(1) { left: 10%; animation-delay: 0s; animation-duration: 14s; }
.wc-packages-page .wc-packages-hero .wc-hero-particles span:nth-child(2) { left: 25%; animation-delay: 1.2s; animation-duration: 11s; width: 6px; height: 6px; }
.wc-packages-page .wc-packages-hero .wc-hero-particles span:nth-child(3) { left: 40%; animation-delay: 2.5s; animation-duration: 16s; }
.wc-packages-page .wc-packages-hero .wc-hero-particles span:nth-child(4) { left: 55%; animation-delay: 0.8s; animation-duration: 13s; width: 5px; height: 5px; background: var(--primary); }
.wc-packages-page .wc-packages-hero .wc-hero-particles span:nth-child(5) { left: 70%; animation-delay: 3.2s; animation-duration: 15s; }
.wc-packages-page .wc-packages-hero .wc-hero-particles span:nth-child(6) { left: 85%; animation-delay: 1.8s; animation-duration: 12s; width: 3px; height: 3px; }
.wc-packages-page .wc-packages-hero .wc-hero-particles span:nth-child(7) { left: 15%; top: 20%; animation-delay: 4s; animation-duration: 18s; width: 8px; height: 8px; background: var(--primary); opacity: 0.15; }
.wc-packages-page .wc-packages-hero .wc-hero-particles span:nth-child(8) { left: 65%; top: 15%; animation-delay: 2s; animation-duration: 10s; }
.wc-packages-page .wc-packages-hero .wc-hero-particles span:nth-child(9) { left: 45%; top: 10%; animation-delay: 3.5s; animation-duration: 14s; width: 7px; height: 7px; background: var(--secondary); opacity: 0.2; }
.wc-packages-page .wc-packages-hero .wc-hero-particles span:nth-child(10) { left: 90%; top: 30%; animation-delay: 1s; animation-duration: 17s; width: 5px; height: 5px; }
@keyframes wcPackagesParticleFloat {
    0% { opacity: 0; transform: translateY(0) scale(0.5); }
    10% { opacity: 1; transform: translateY(-20px) scale(1); }
    90% { opacity: 1; transform: translateY(-150px) scale(1); }
    100% { opacity: 0; transform: translateY(-200px) scale(0.3); }
}

/* --- Section Utilities --- */
.wc-packages-page .wc-section-eyebrow {
    font-family: var(--font-mono);
    font-size: 0.7rem;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--secondary);
    background: rgba(143, 245, 215, 0.08);
    border: 1px solid rgba(143, 245, 215, 0.12);
    padding: 5px 18px;
    border-radius: 20px;
    display: inline-block;
    margin-bottom: 16px;
}
.wc-packages-page .wc-section-title {
    font-family: var(--font-display);
    font-weight: 600;
    color: var(--text);
    line-height: 1.2;
}
.wc-packages-page .wc-section-title .wc-accent {
    background: linear-gradient(120deg, #07d6a0 0%, #8ff5d7 55%, #07d6a0 100%);
    background-size: 220% 220%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.wc-packages-page .wc-section-subtitle {
    font-size: 1.02rem;
    color: var(--text-dim);
    line-height: 1.8;
}

/* --- Packages Section --- */
.wc-packages-page .wc-packages-section {
    background: var(--bg-2);
    padding: 80px 0;
    position: relative;
}
.wc-packages-page .wc-packages-section.wc-yt-packages {
    background: var(--bg);
}
.wc-packages-page .wc-packages-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 40px;
    position: relative;
    z-index: 2;
}

/* --- Individual Package Card --- */
.wc-packages-page .wc-package-card {
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid var(--glass-border);
    border-radius: 28px;
    padding: 44px 36px;
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    transition: all 0.4s ease;
    display: flex;
    flex-direction: column;
    height: 100%;
    position: relative;
    overflow: hidden;
}
.wc-packages-page .wc-package-card:hover {
    transform: translateY(-8px);
    border-color: rgba(143, 245, 215, 0.25);
    box-shadow: 0 30px 80px rgba(7, 214, 160, 0.08);
}
.wc-packages-page .wc-package-card .wc-card-glow {
    position: absolute;
    width: 300px;
    height: 300px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(143, 245, 215, 0.08), transparent 70%);
    top: -150px;
    right: -150px;
    pointer-events: none;
}
.wc-packages-page .wc-package-card.wc-featured .wc-card-glow {
    background: radial-gradient(circle, rgba(7, 214, 160, 0.15), transparent 70%);
}

/* Package Badge */
.wc-packages-page .wc-package-badge {
    display: inline-block;
    font-family: var(--font-mono);
    font-size: 0.6rem;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--secondary);
    background: rgba(143, 245, 215, 0.1);
    border: 1px solid rgba(143, 245, 215, 0.15);
    padding: 4px 14px;
    border-radius: 20px;
    margin-bottom: 12px;
    align-self: flex-start;
}
.wc-packages-page .wc-package-card.wc-featured .wc-package-badge {
    background: linear-gradient(135deg, rgba(7, 214, 160, 0.2), rgba(143, 245, 215, 0.1));
    border-color: var(--primary);
    color: var(--primary-light);
}

/* Package Title */
.wc-packages-page .wc-package-title {
    font-family: var(--font-display);
    font-size: 1.6rem;
    font-weight: 600;
    color: var(--text);
    margin-bottom: 4px;
}
.wc-packages-page .wc-package-subtitle {
    font-size: 0.9rem;
    color: var(--text-dim);
    margin-bottom: 20px;
}

/* Package Price */
.wc-packages-page .wc-package-price {
    font-size: 2.2rem;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 4px;
}
.wc-packages-page .wc-package-price .wc-currency {
    font-size: 1.2rem;
    color: var(--text-dim);
}
.wc-packages-page .wc-package-price .wc-period {
    font-size: 0.9rem;
    font-weight: 400;
    color: var(--text-dimmer);
}
.wc-packages-page .wc-package-price-note {
    font-size: 0.8rem;
    color: var(--text-dimmer);
    margin-bottom: 24px;
}

/* Package Features List */
.wc-packages-page .wc-package-features {
    list-style: none;
    padding: 0;
    margin: 0 0 28px 0;
    flex: 1;
}
.wc-packages-page .wc-package-features li {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 8px 0;
    color: var(--text-dim);
    font-size: 0.92rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.03);
}
.wc-packages-page .wc-package-features li:last-child {
    border-bottom: none;
}
.wc-packages-page .wc-package-features li .wc-feature-icon {
    color: var(--primary);
    font-size: 0.85rem;
    margin-top: 2px;
    flex-shrink: 0;
}
/* Make bolded feature labels stand out */
.wc-packages-page .wc-package-features li strong {
    color: var(--text);
    font-weight: 600;
}

/* YouTube Note Box (for Launch plan) */
.wc-packages-page .wc-yt-note {
    display: flex;
    gap: 10px;
    align-items: flex-start;
    font-size: 0.78rem;
    line-height: 1.55;
    color: var(--text-dimmer);
    background: rgba(7, 214, 160, 0.06);
    border: 1px dashed rgba(143, 245, 215, 0.25);
    border-radius: 12px;
    padding: 12px 14px;
    margin-bottom: 22px;
    position: relative;
    z-index: 1;
}
.wc-packages-page .wc-yt-note i {
    color: var(--secondary);
    font-size: 0.85rem;
    margin-top: 2px;
    flex-shrink: 0;
}
.wc-packages-page .wc-yt-note strong {
    color: var(--text);
    font-weight: 600;
}

/* Package Button */
.wc-packages-page .wc-package-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 14px 32px;
    border-radius: 14px;
    font-weight: 600;
    font-size: 0.95rem;
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    border: none;
    color: #07120e;
    text-decoration: none;
    transition: all 0.35s ease;
    box-shadow: 0 10px 34px rgba(7, 214, 160, 0.38);
    width: 100%;
    text-align: center;
    margin-top: auto;
}
.wc-packages-page .wc-package-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 16px 46px rgba(7, 214, 160, 0.55);
    color: #07120e;
    text-decoration: none;
}
.wc-packages-page .wc-package-btn .wc-arrow {
    transition: transform 0.3s ease;
}
.wc-packages-page .wc-package-btn:hover .wc-arrow {
    transform: translateX(4px);
}

/* Featured Package */
.wc-packages-page .wc-package-card.wc-featured {
    border-color: rgba(7, 214, 160, 0.2);
    background: rgba(7, 214, 160, 0.04);
}
.wc-packages-page .wc-package-card.wc-featured .wc-package-title {
    background: linear-gradient(120deg, #07d6a0 0%, #8ff5d7 55%, #07d6a0 100%);
    background-size: 220% 220%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* --- Trust Indicators --- */
.wc-packages-page .wc-trust-indicators {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 40px;
    margin-top: 60px;
    padding: 20px 30px;
    border-top: 1px solid var(--glass-border);
    flex-wrap: wrap;
}
.wc-packages-page .wc-trust-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.82rem;
    color: var(--text-dimmer);
}
.wc-packages-page .wc-trust-item .wc-trust-icon {
    font-size: 1rem;
    color: var(--success);
}

/* --- Section Head (for YouTube packages) --- */
.wc-packages-page .wc-yt-section-head {
    text-align: center;
    max-width: 720px;
    margin: 0 auto 60px;
}
.wc-packages-page .wc-yt-section-head .wc-section-title {
    font-size: clamp(1.9rem, 3.4vw, 2.6rem);
    margin-bottom: 14px;
}

/* --- CTA Banner --- */
.wc-packages-page .wc-cta-section {
    background: var(--bg-2);
    padding: 80px 0;
}
.wc-packages-page .wc-about-cta {
    position: relative;
    margin: 0;
    border-radius: 32px;
    padding: 90px 60px;
    text-align: center;
    overflow: hidden;
    background: linear-gradient(135deg, rgba(7, 214, 160, 0.25), rgba(143, 245, 215, 0.12));
    border: 1px solid rgba(143, 245, 215, 0.2);
}
.wc-packages-page .wc-cta-glow {
    position: absolute;
    width: 400px;
    height: 400px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(143, 245, 215, 0.15), transparent 70%);
    top: -100px;
    left: 50%;
    transform: translateX(-50%);
    pointer-events: none;
}
.wc-packages-page .wc-hero-actions {
    display: flex;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
    position: relative;
    z-index: 1;
}
.wc-packages-page .wc-btn-cta {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 34px;
    border-radius: 14px;
    font-weight: 600;
    font-size: 0.95rem;
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    color: #07120e;
    border: none;
    text-decoration: none;
    box-shadow: 0 10px 34px rgba(7, 214, 160, 0.4);
    transition: all 0.35s ease;
}
.wc-packages-page .wc-btn-cta:hover {
    transform: translateY(-3px);
    box-shadow: 0 18px 50px rgba(7, 214, 160, 0.55);
    color: #07120e;
    text-decoration: none;
}
.wc-packages-page .wc-btn-outline-cta {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 30px;
    border-radius: 14px;
    font-weight: 600;
    font-size: 0.95rem;
    background: transparent;
    border: 1px solid var(--glass-border);
    color: var(--text);
    text-decoration: none;
    transition: all 0.35s ease;
}
.wc-packages-page .wc-btn-outline-cta:hover {
    background: rgba(7, 214, 160, 0.08);
    border-color: var(--primary);
    color: var(--text);
    text-decoration: none;
}

/* --- Responsive --- */
@media (max-width: 1199px) {
    .wc-packages-page .wc-packages-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 30px;
    }
}
@media (max-width: 991px) {
    .wc-packages-page .wc-packages-hero {
        padding: 104px 0 56px;
        min-height: auto;
    }
    .wc-packages-page .wc-packages-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 767px) {
    .wc-packages-page .wc-packages-hero {
        padding: 96px 0 40px;
    }
    .wc-packages-page .wc-packages-grid {
        grid-template-columns: 1fr;
        gap: 24px;
    }
    .wc-packages-page .wc-package-card {
        padding: 30px 24px;
        border-radius: 20px;
    }
    .wc-packages-page .wc-package-title {
        font-size: 1.3rem;
    }
    .wc-packages-page .wc-package-price {
        font-size: 1.8rem;
    }
    .wc-packages-page .wc-packages-section {
        padding: 50px 0;
    }
    .wc-packages-page .wc-about-cta {
        padding: 60px 28px;
        border-radius: 24px;
    }
    .wc-packages-page .wc-trust-indicators {
        gap: 16px 24px;
        padding: 14px 16px;
    }
    .wc-packages-page .wc-trust-item {
        font-size: 0.72rem;
    }
}
@media (min-width: 375px) and (max-width: 576px) {
    .wc-packages-page .wc-packages-hero {
        padding: 96px 0 30px;
    }
    .wc-packages-page .wc-package-card {
        padding: 24px 18px;
    }
    .wc-packages-page .wc-section-title {
        font-size: 1.5rem !important;
    }
    .wc-packages-page .wc-section-subtitle {
        font-size: 0.9rem !important;
    }
    .wc-packages-page .wc-packages-container {
        margin: 0 auto;
    }
}
@media (min-width: 1300px) and (max-width: 1468px) {
    .wc-packages-page .wc-packages-container {
        padding: 0 clamp(12px, 4vw, 5vw) !important;
    }
}

/* Phone CTA only — keeps all existing package layouts untouched. */
.wc-packages-page .wc-packages-phone-link {
    white-space: nowrap;
    max-width: 100%;
    justify-content: center;
    min-width: 0;
}
@media (max-width: 575.98px) {
    .wc-packages-page .wc-hero-actions .wc-packages-phone-link {
        width: 100%;
        padding-left: 12px;
        padding-right: 12px;
        font-size: clamp(0.78rem, 3.6vw, 0.95rem);
    }
}
/* Page-only resilience and keyboard accessibility. */
.wc-packages-page { font-family: var(--font-body); background: var(--bg); color: var(--text); }
.wc-packages-page .wc-package-card { min-width: 0; }
.wc-packages-page .wc-package-btn:focus-visible,
.wc-packages-page .wc-btn-cta:focus-visible,
.wc-packages-page .wc-btn-outline-cta:focus-visible { outline: 2px solid #ffffff; outline-offset: 4px; }

.wc-packages-page .wc-package-btn,
.wc-packages-page .wc-btn-cta,
.wc-packages-page .wc-btn-outline-cta { max-width: 100%; }
.wc-packages-page .wc-package-features li { overflow-wrap: anywhere; }
@media (max-width: 575.98px) {
    .wc-packages-page .wc-hero-actions > a { width: 100%; justify-content: center; text-align: center; }
    .wc-packages-page .wc-packages-hero .wc-section-title { font-size: clamp(1.75rem, 7vw, 2.5rem) !important; }
    .wc-packages-page .wc-package-card { padding: 24px 18px; }
    .wc-packages-page .wc-packages-container { padding-left: 16px; padding-right: 16px; }
}
@media (prefers-reduced-motion: reduce) {
    .wc-packages-page .wc-hero-particles span { animation: none !important; }
     .wc-packages-page [data-wc-reveal] { animation: none !important; }
    .wc-packages-page .wc-package-card, .wc-packages-page a { transition: none !important; }
}


/* Independent page layout: no Bootstrap or AOS dependency. */
.wc-packages-page { width: 100%; min-width: 0; isolation: isolate; line-height: 1.6; }
.wc-packages-page *, .wc-packages-page *::before, .wc-packages-page *::after { box-sizing: border-box; }
.wc-packages-page .wc-packages-container { width: 100%; max-width: 1380px; margin-inline: auto; padding-inline: clamp(16px, 5vw, 64px); }
.wc-packages-page .wc-hero-copy { text-align: center; width: 100%; }
.wc-packages-page .wc-section-title { margin: 0 0 16px; }
.wc-packages-page .wc-section-subtitle { margin: 0; }
.wc-packages-page .wc-package-title, .wc-packages-page .wc-package-subtitle, .wc-packages-page .wc-package-price-note { margin-top: 0; }
.wc-packages-page .wc-package-card { isolation: isolate; }
.wc-packages-page .wc-package-card > :not(.wc-card-glow) { position: relative; z-index: 1; }
.wc-packages-page .wc-card-glow { z-index: 0; }
.wc-packages-page .wc-package-btn, .wc-packages-page .wc-btn-cta, .wc-packages-page .wc-btn-outline-cta { cursor: pointer; }
.wc-packages-page .wc-package-card.wc-featured { border-color: rgba(7,214,160,.45); }
.wc-packages-page .wc-package-badge { color: var(--secondary); }
.wc-packages-page .wc-package-btn, .wc-packages-page .wc-btn-cta { box-shadow: 0 10px 34px rgba(7,214,160,.18); }
.wc-packages-page .wc-package-btn:hover, .wc-packages-page .wc-btn-cta:hover { box-shadow: 0 16px 46px rgba(7,214,160,.28); }
.wc-packages-page .wc-hero-particles span { bottom: 0; }
/* Native scroll reveal: content is always visible if JavaScript is unavailable. */
@keyframes wcPackageFadeUp { from { opacity: 0; translate: 0 22px; } to { opacity: 1; translate: 0 0; } }
@keyframes wcPackageZoomIn { from { opacity: 0; scale: .97; } to { opacity: 1; scale: 1; } }
@media (min-width: 768px) and (prefers-reduced-motion: no-preference) {
    .wc-packages-page .wc-revealed[data-wc-reveal="fade-up"] { animation: wcPackageFadeUp 800ms ease both; animation-delay: var(--wc-delay,0ms); }
    .wc-packages-page .wc-revealed[data-wc-reveal="zoom-in"] { animation: wcPackageZoomIn 800ms ease both; animation-delay: var(--wc-delay,0ms); }
}
@media (max-width: 767px) { .wc-packages-page .wc-cta-section { padding: 50px 0; } .wc-packages-page .wc-yt-section-head { margin-bottom: 34px; } }
@media (max-width: 374px) { .wc-packages-page .wc-package-card { padding: 22px 15px; } .wc-packages-page .wc-package-btn { padding-inline: 14px; } }
</style>

<div class="wc-packages-page" id="wcPackagesPage">
<!-- ============================================================
   PACKAGES HERO
============================================================ -->
<section class="wc-packages-hero">
    <div class="wc-hero-particles">
        <span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span>
        <span></span><span></span>
    </div>

    <div class="wc-packages-container" style="position:relative; z-index:2;">
        <div class="wc-hero-row">
            <div class="wc-hero-copy" data-wc-reveal="fade-up">
                <div class="wc-section-eyebrow" style="justify-content:center;">Our Packages</div>
                <h1 class="wc-section-title" style="font-size:clamp(2.6rem,4.2vw,3.8rem); text-align:center;">
                    Choose Your <span class="wc-accent">Automation</span> Plan
                </h1>
                <p class="wc-section-subtitle" style="max-width:600px; margin:0 auto; font-size:1.05rem;">
                    Select the perfect package for your business. From eCommerce store automation to full YouTube channel management — we've got you covered.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
   ECOMMERCE PACKAGES SECTION
============================================================ -->
<section class="wc-packages-section">
    <div class="wc-packages-container">
        <div class="wc-packages-grid">

            <!-- PACKAGE 1 — E-COMMERCE STARTER -->
            <div class="wc-package-card" data-wc-reveal="fade-up" style="--wc-delay: 100ms;">
                <div class="wc-card-glow"></div>
                <span class="wc-package-badge">Starter</span>
                <h3 class="wc-package-title">E-Commerce Starter</h3>
                <p class="wc-package-subtitle">Any <strong>1</strong> Platform Setup</p>
                <div class="wc-package-price">
                    <span class="wc-currency">$</span>999 <span class="wc-period">/ one-time</span>
                </div>
                <p class="wc-package-price-note">Perfect for entrepreneurs launching their first online store.</p>

                <ul class="wc-package-features">
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Store Setup on Any 1 Platform</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Marketplace Product Listings</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Inventory Synchronization</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Multi-Channel Order Management</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Conversion Optimization</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Sales Performance Dashboard</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Basic SEO &amp; Store Optimization</li>
                </ul>

                <a href="contact.php" class="wc-package-btn">
                    Get Started <span class="wc-arrow"><i class="fas fa-arrow-right"></i></span>
                </a>
            </div>

            <!-- PACKAGE 2 — E-COMMERCE GROWTH [FEATURED] -->
            <div class="wc-package-card wc-featured" data-wc-reveal="fade-up" style="--wc-delay: 200ms;">
                <div class="wc-card-glow"></div>
                <span class="wc-package-badge">🌟 Most Popular</span>
                <h3 class="wc-package-title">E-Commerce Growth</h3>
                <p class="wc-package-subtitle">Any <strong>2</strong> Platforms Automation</p>
                <div class="wc-package-price">
                    <span class="wc-currency">$</span>1,999 <span class="wc-period">/ one-time</span>
                </div>
                <p class="wc-package-price-note">Ideal for businesses ready to expand across multiple sales channels.</p>

                <ul class="wc-package-features">
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Store Setup on Any 2 Platforms</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Marketplace Product Listings</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Inventory Synchronization</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Multi-Channel Order Management</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Conversion Optimization</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Sales Performance Dashboard</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Advanced SEO &amp; Store Optimization</li>
                </ul>

                <a href="contact.php" class="wc-package-btn">
                    Get Started <span class="wc-arrow"><i class="fas fa-arrow-right"></i></span>
                </a>
            </div>

            <!-- PACKAGE 3 — E-COMMERCE EMPIRE -->
            <div class="wc-package-card" data-wc-reveal="fade-up" style="--wc-delay: 300ms;">
                <div class="wc-card-glow"></div>
                <span class="wc-package-badge">Enterprise</span>
                <h3 class="wc-package-title">E-Commerce Empire</h3>
                <p class="wc-package-subtitle">Shopify + Amazon + Walmart + TikTok Shop + eBay + Etsy</p>
                <div class="wc-package-price">
                    <span class="wc-currency">$</span>3,999 <span class="wc-period">/ one-time</span>
                </div>
                <p class="wc-package-price-note">Complete multi-platform automation for serious eCommerce brands.</p>

                <ul class="wc-package-features">
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Full Multi-Platform Store Setup</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> AI-Powered Product Management</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Inventory &amp; Order Automation</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Marketplace Listing Optimization</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Advanced Analytics &amp; Reporting</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Dedicated Priority Support</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Advanced SEO &amp; Store Optimization</li>
                </ul>

                <a href="contact.php" class="wc-package-btn">
                    Get Started <span class="wc-arrow"><i class="fas fa-arrow-right"></i></span>
                </a>
            </div>

        </div>

        <!-- Trust Indicators -->
        <div class="wc-trust-indicators" data-wc-reveal="fade-up">
            <div class="wc-trust-item">
                <span class="wc-trust-icon"><i class="fas fa-check-circle"></i></span>
                <span>90-Day Guarantee</span>
            </div>
            <div class="wc-trust-item">
                <span class="wc-trust-icon"><i class="fas fa-headset"></i></span>
                <span>24/7 Dedicated Support</span>
            </div>
            <div class="wc-trust-item">
                <span class="wc-trust-icon"><i class="fas fa-shield-halved"></i></span>
                <span>Enterprise Grade Security</span>
            </div>
            <div class="wc-trust-item">
                <span class="wc-trust-icon"><i class="fas fa-rocket"></i></span>
                <span>Live in 7–10 Days</span>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
   YOUTUBE AUTOMATION PACKAGES SECTION
============================================================ -->
<section class="wc-packages-section wc-yt-packages" id="youtube-packages">
    <div class="wc-packages-container">

        <!-- Section Head -->
        <div class="wc-yt-section-head" data-wc-reveal="fade-up">
            <div class="wc-section-eyebrow">YouTube Automation</div>
            <h2 class="wc-section-title">
                Scale Your Channel with <span class="wc-accent">Done-For-You</span> Automation
            </h2>
            <p class="wc-section-subtitle">
                Launch, grow, and dominate YouTube with our fully managed automation packages — built for creators and brands who want consistent, hands-off growth.
            </p>
        </div>

        <div class="wc-packages-grid">

            <!-- ================================================
               YOUTUBE PACKAGE 1 — LAUNCH
            ================================================ -->
            <div class="wc-package-card" data-wc-reveal="fade-up" style="--wc-delay: 100ms;">
                <div class="wc-card-glow"></div>
                <span class="wc-package-badge">Launch</span>
                <h3 class="wc-package-title">YouTube Launch</h3>
                <p class="wc-package-subtitle">Perfect for new channels getting started</p>
                <div class="wc-package-price">
                    <span class="wc-currency">$</span>1,499 <span class="wc-period">/ one-time</span>
                </div>
                <p class="wc-package-price-note">6 months of hands-on support to launch and grow your channel.</p>

                <ul class="wc-package-features">
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> <strong>6 months of ongoing support</strong></li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> 10 long-form videos produced per month</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Complete channel setup, branding &amp; niche research</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Scripts, editing, thumbnails &amp; YouTube SEO</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Monthly performance report with growth insights</li>
                </ul>

                <div class="wc-yt-note">
                    <i class="fas fa-info-circle"></i>
                    <span>After 6 months, ongoing management is <strong>$499/month</strong> if you'd like us to continue.</span>
                </div>

                <a href="contact.php" class="wc-package-btn">
                    Get Started <span class="wc-arrow"><i class="fas fa-arrow-right"></i></span>
                </a>
            </div>

            <!-- ================================================
               YOUTUBE PACKAGE 2 — GROWTH [FEATURED]
            ================================================ -->
            <div class="wc-package-card wc-featured" data-wc-reveal="fade-up" style="--wc-delay: 200ms;">
                <div class="wc-card-glow"></div>
                <span class="wc-package-badge">🌟 Most Popular</span>
                <h3 class="wc-package-title">YouTube Growth</h3>
                <p class="wc-package-subtitle">Scale your channel with consistent output</p>
                <div class="wc-package-price">
                    <span class="wc-currency">$</span>2,499 <span class="wc-period">/ one-time</span>
                </div>
                <p class="wc-package-price-note">12 months of support with advanced growth systems.</p>

                <ul class="wc-package-features">
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> <strong>12 months of ongoing support</strong></li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> 15 long-form videos + 20 Shorts per month</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> <strong>Everything in Launch, plus:</strong></li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Monthly thumbnail &amp; title A/B testing</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Monthly report + 1-on-1 strategy call</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Training to run the channel yourself — recorded walkthroughs + 2 live sessions</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Basic filming &amp; on-camera editing support</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Guidance on affiliate &amp; sponsorship opportunities</li>
                </ul>

                <a href="contact.php" class="wc-package-btn">
                    Get Started <span class="wc-arrow"><i class="fas fa-arrow-right"></i></span>
                </a>
            </div>

            <!-- ================================================
               YOUTUBE PACKAGE 3 — AUTHORITY
            ================================================ -->
            <div class="wc-package-card" data-wc-reveal="fade-up" style="--wc-delay: 300ms;">
                <div class="wc-card-glow"></div>
                <span class="wc-package-badge">Authority</span>
                <h3 class="wc-package-title">YouTube Authority</h3>
                <p class="wc-package-subtitle">Full-scale domination with a dedicated manager</p>
                <div class="wc-package-price">
                    <span class="wc-currency">$</span>4,999 <span class="wc-period">/ one-time</span>
                </div>
                <p class="wc-package-price-note">For creators and brands ready to become the go-to authority in their niche.</p>

                <ul class="wc-package-features">
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> <strong>12 months of support with a dedicated manager</strong></li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> 20 long-form videos + 40 Shorts per month</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> <strong>Everything in Growth, plus:</strong></li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Ongoing thumbnail &amp; title testing</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> Weekly reports + 2 strategy calls per month</li>
                    <li><span class="wc-feature-icon"><i class="fas fa-check-circle"></i></span> One-on-one coaching + full on-camera support</li>
                </ul>

                <a href="contact.php" class="wc-package-btn">
                    Get Started <span class="wc-arrow"><i class="fas fa-arrow-right"></i></span>
                </a>
            </div>

        </div>
    </div>
</section>

<!-- ============================================================
   CTA BANNER
============================================================ -->
<section class="wc-cta-section">
    <div class="wc-packages-container">
        <div class="wc-about-cta" data-wc-reveal="zoom-in">
            <div class="wc-cta-glow"></div>
            <div class="wc-section-eyebrow" style="justify-content:center; position:relative; z-index:1;">Not sure which plan?</div>
            <h2 class="wc-section-title" style="font-size:clamp(1.8rem,3.4vw,2.6rem); margin-bottom:18px; position:relative; z-index:1;">
                Let's find the perfect <span class="wc-accent">fit for you</span>
            </h2>
            <p class="wc-section-subtitle" style="max-width:520px; margin:0 auto 34px; position:relative; z-index:1;">
                Book a free consultation and our experts will help you choose the right automation strategy for your business.
            </p>
            <div class="wc-hero-actions">
                <a href="contact.php" class="wc-btn-cta">
                    Book a Free Consultation <i class="fas fa-arrow-right"></i>
                </a>
                <a href="tel:+12254630361" class="wc-btn-outline-cta wc-packages-phone-link">
                    <i class="fas fa-phone"></i> +1 225-463-0361
                </a>
            </div>
        </div>
    </div>
</section>
</div><!-- /wc-packages-page -->

<script>
(function () {
    'use strict';
    var page = document.getElementById('wcPackagesPage');
    if (!page || !('IntersectionObserver' in window) ||
        window.matchMedia('(max-width: 767px), (prefers-reduced-motion: reduce)').matches) return;
    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('wc-revealed');
            observer.unobserve(entry.target);
        });
    }, { rootMargin: '0px 0px -25px 0px', threshold: 0.05 });
    page.querySelectorAll('[data-wc-reveal]').forEach(function (element) {
        observer.observe(element);
    });
})();
</script>

<?php include __DIR__ . '/footer.php'; ?>
