<?php $wolfSeoPage = 'walmart-automation.php';
include __DIR__ . '/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
    :root {
        --bg: #000000;
        --pink: #07D6A0;
        --ink: #ffffff;
        --muted: #9db3ac;
        --line: rgba(255, 255, 255, 0.09);
    }

    .section-padding { padding: 60px 0 60px; }
    .section-padding-sm { padding: 60px 0 60px; }
    .container-custom { max-width: 1450px; margin: 0 auto; padding: 0 20px; }

    .btn-primary-wolf {
        display: inline-block; padding: 16px 44px; border-radius: 100px;
        background: #fff; color: #000; font-weight: 600; font-size: 15px;
        text-decoration: none; transition: all 0.3s cubic-bezier(0.2, 0.9, 0.3, 1.2);
        box-shadow: 0 0 20px rgba(7, 214, 160, 0.2); border: none; cursor: pointer;
    }
    .btn-primary-wolf:hover {
        transform: scale(1.05); box-shadow: 0 0 50px rgba(7, 214, 160, 0.4); background: #06c08e;
    }
    .btn-outline-wolf {
        display: inline-block; padding: 16px 44px; border-radius: 100px;
        border: 1px solid rgba(255, 255, 255, 0.1); color: var(--ink); font-weight: 600;
        font-size: 15px; text-decoration: none; transition: all 0.3s; background: transparent;
    }
    .btn-outline-wolf:hover { border-color: var(--pink); color: var(--pink); transform: scale(1.05); }

    /* Hero */
    .wm-hero {
        position: relative; width: 100%; min-height: 100vh; min-height: 93vh;
        display: flex; align-items: center; padding: 170px 0 60px; overflow: hidden; isolation: isolate;
    }
    .wm-hero__bg {
        position: absolute; inset: 0; z-index: 0; pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 40%, rgba(7, 214, 160, 0.08), transparent 70%);
    }
    .wm-hero__bg::before {
        content: ''; position: absolute; inset: -50%;
        background: conic-gradient(from 0deg at 50% 50%, transparent 0deg, rgba(7,214,160,.03) 60deg, transparent 120deg, rgba(7,214,160,.03) 180deg, transparent 240deg, rgba(7,214,160,.03) 300deg, transparent 360deg);
        animation: hero-spin 30s linear infinite; opacity: .5;
    }
    @keyframes hero-spin { to { transform: rotate(360deg); } }

    .wm-hero__inner { position: relative; z-index: 2; display: flex; align-items: center; gap: 60px; }
    .wm-hero__content { flex: 1 1 50%; opacity: 0; transform: translateY(30px); }
    .wm-hero__badge {
        display: inline-flex; align-items: center; gap: 10px; font-family: 'Poppins', sans-serif;
        font-size: 11.5px; font-weight: 600; letter-spacing: 2.5px; text-transform: uppercase;
        color: var(--pink); margin-bottom: 24px;
    }
    .wm-hero__badge::before, .wm-hero__badge::after {
        content: ''; width: 22px; height: 1px; background: var(--pink); box-shadow: 0 0 8px rgba(7,214,160,.6);
    }
    .wm-hero__title {
        font-family: 'Poppins', sans-serif; font-weight: 600; font-size: clamp(42px, 5vw, 72px);
        line-height: 1.05; letter-spacing: -.02em; color: var(--ink); margin-bottom: 24px;
    }
    .wm-hero__title span { color: var(--pink); text-shadow: 0 0 40px rgba(7,214,160,.15); }
    .wm-hero__desc {
        font-family: 'Poppins', sans-serif; font-size: clamp(16px, 1.1vw, 18px);
        line-height: 1.7; color: var(--muted); max-width: 520px; margin-bottom: 36px;
    }
    .wm-hero__cta-group { display: flex; gap: 16px; flex-wrap: wrap; }
    .wm-hero__visual {
        flex: 1 1 45%; position: relative; height: 500px; display: flex; align-items: center;
        justify-content: center; perspective: 1200px; opacity: 0; transform: translateX(30px);
    }
    .wm-hero__visual img {
        width: 120%; max-width: 900px; height: auto; border-radius: 32px;
        transform: rotateY(-5deg) rotateX(5deg); transition: transform .6s ease;
    }
    .wm-hero__visual:hover img { transform: rotateY(0deg) rotateX(0deg) scale(1.02); }

    @media (max-width: 1024px) {
        .wm-hero { min-height: auto; }
        .wm-hero__inner { flex-direction: column; text-align: center; }
        .wm-hero__desc { max-width: 100%; margin-left: auto; margin-right: auto; }
        .wm-hero__cta-group { justify-content: center; }
        .wm-hero__visual { height: auto; margin-top: 40px; }
        .wm-hero__visual img { max-width: 80%; transform: none; }
        .wm-hero__visual:hover img { transform: scale(1.02); }
    }

    /* What is Walmart automation */
    .wm-what-section { background: var(--bg); position: relative; overflow: hidden; isolation: isolate; }
    .wm-what-section__bg {
        position: absolute; inset: 0; z-index: 0; pointer-events: none;
        background: radial-gradient(ellipse 70% 50% at 10% 50%, rgba(7,214,160,.04), transparent 60%);
    }
    .wm-what-section__inner { display: flex; align-items: center; gap: 80px; }
    .wm-what-content { flex: 1; opacity: 0; transform: translateX(-30px); }
    .wm-what-content__eyebrow {
        display: inline-flex; align-items: center; gap: 10px; font-family: 'Poppins', sans-serif;
        font-size: 11.5px; font-weight: 600; letter-spacing: 2.5px; text-transform: uppercase;
        color: var(--pink); margin-bottom: 20px;
    }
    .wm-what-content__eyebrow::before, .wm-what-content__eyebrow::after {
        content: ''; width: 22px; height: 1px; background: var(--pink); box-shadow: 0 0 8px rgba(7,214,160,.6);
    }
    .wm-what-content__title {
        font-family: 'Poppins', sans-serif; font-weight: 600; font-size: clamp(36px, 4vw, 52px);
        line-height: 1.08; color: var(--ink); margin-bottom: 20px;
    }
    .wm-what-content__title span { color: var(--pink); }
    .wm-what-content__desc {
        font-family: 'Poppins', sans-serif; font-size: 16px; line-height: 1.7;
        color: var(--muted); margin-bottom: 24px;
    }
    .wm-what-visual { flex: 1; opacity: 0; transform: translateX(30px); }
    .wm-what-visual img {
        width: 100%; border-radius: 32px; box-shadow: 0 20px 60px rgba(0,0,0,.5);
        border: 1px solid rgba(255,255,255,.05);
    }
    @media (max-width: 1024px) {
        .wm-what-section__inner { flex-direction: column-reverse; gap: 50px; text-align: center; }
        .wm-what-content__desc { max-width: 100%; }
        .wm-what-content__eyebrow { justify-content: center; }
    }

    /* Why choose us */
    .wm-why-section { background: var(--bg); position: relative; overflow: hidden; isolation: isolate; }
    .wm-why-section__bg {
        position: absolute; inset: 0; z-index: 0; pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 30%, rgba(7,214,160,.06), transparent 70%);
    }
    .wm-why-header { text-align: center; max-width: 640px; margin: 0 auto 60px; opacity: 0; transform: translateY(30px); }
    .wm-why-header__eyebrow {
        display: inline-flex; align-items: center; gap: 10px; font-family: 'Poppins', sans-serif;
        font-size: 11.5px; font-weight: 600; letter-spacing: 2.5px; text-transform: uppercase;
        color: var(--pink); margin-bottom: 18px;
    }
    .wm-why-header__eyebrow::before, .wm-why-header__eyebrow::after {
        content: ''; width: 22px; height: 1px; background: var(--pink); box-shadow: 0 0 8px rgba(7,214,160,.6);
    }
    .wm-why-header__title {
        font-family: 'Poppins', sans-serif; font-weight: 600; font-size: clamp(34px, 4.2vw, 50px);
        line-height: 1.08; color: var(--ink);
    }
    .wm-why-header__title span { color: var(--pink); }
    .wm-why-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }
    .wm-why-card {
        position: relative; padding: 40px 30px; border-radius: 28px;
        background: linear-gradient(160deg, rgba(255,255,255,.04), rgba(255,255,255,.01));
        border: 1px solid rgba(255,255,255,.04); backdrop-filter: blur(12px);
        transform: translateY(40px); opacity: 0;
        transition: all .6s cubic-bezier(.2,.9,.3,1.2); overflow: hidden;
    }
    .wm-why-card::before {
        content: ''; position: absolute; inset: -1px; border-radius: 28px; padding: 1px;
        background: conic-gradient(from 0deg, transparent 0deg, rgba(7,214,160,.15) 60deg, transparent 120deg, rgba(7,214,160,.15) 180deg, transparent 240deg, rgba(7,214,160,.15) 300deg, transparent 360deg);
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor; mask-composite: exclude; pointer-events: none;
        opacity: 0; transition: opacity .6s ease; animation: border-spin 10s linear infinite;
    }
    @keyframes border-spin { to { transform: rotate(360deg); } }
    .wm-why-card:hover {
        transform: translateY(-8px) scale(1.02); border-color: rgba(7,214,160,.1);
        box-shadow: 0 30px 80px rgba(0,0,0,.5), 0 0 40px rgba(7,214,160,.05);
    }
    .wm-why-card:hover::before { opacity: 1; }
    .wm-why-card__icon { font-size: 32px; display: block; margin-bottom: 16px; transition: transform .5s; }
    .wm-why-card__title { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 22px; color: var(--ink); margin-bottom: 10px; }
    .wm-why-card__desc { font-family: 'Poppins', sans-serif; font-size: 15px; color: var(--muted); line-height: 1.6; }
    @media (max-width: 1024px) { .wm-why-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 760px) { .wm-why-grid { grid-template-columns: 1fr; } }

    /* Growth process */
    .wm-process-section {
        background: linear-gradient(45deg, #0d40378f, transparent); position: relative;
        overflow: hidden; isolation: isolate; padding: 80px 0 80px;
    }
    .wm-process-section__bg {
        position: absolute; inset: 0; z-index: 0; pointer-events: none;
        background: radial-gradient(ellipse 70% 50% at 50% 50%, rgba(7,214,160,.05), transparent 70%);
    }
    .wm-process-header { text-align: center; max-width: 640px; margin: 0 auto 60px; opacity: 0; transform: translateY(30px); }
    .wm-process-header__eyebrow {
        display: inline-flex; align-items: center; gap: 10px; font-family: 'Poppins', sans-serif;
        font-size: 11.5px; font-weight: 600; letter-spacing: 2.5px; text-transform: uppercase;
        color: var(--pink); margin-bottom: 18px;
    }
    .wm-process-header__eyebrow::before, .wm-process-header__eyebrow::after {
        content: ''; width: 22px; height: 1px; background: var(--pink); box-shadow: 0 0 8px rgba(7,214,160,.6);
    }
    .wm-process-header__title {
        font-family: 'Poppins', sans-serif; font-weight: 600; font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08; color: var(--ink);
    }
    .wm-process-header__title span { color: var(--pink); }
    .wm-process-timeline { position: relative; max-width: 1200px; margin: 0 auto; padding: 40px 0; }
    .wm-process-timeline::before {
        content: ''; position: absolute; left: 50%; top: 0; bottom: 0; width: 3px;
        background: linear-gradient(to bottom, var(--pink), rgba(7,214,160,.1));
        transform: translateX(-50%); box-shadow: 0 0 20px rgba(7,214,160,.3); opacity: .5;
    }
    .wm-process-timeline::after {
        content: ''; position: absolute; left: 50%; top: -10px; width: 20px; height: 20px;
        border-radius: 50%; background: var(--pink); box-shadow: 0 0 40px rgba(7,214,160,.6);
        transform: translateX(-50%) scale(1); animation: timeline-dot-pulse 2s ease-in-out infinite; z-index: 2;
    }
    @keyframes timeline-dot-pulse {
        0%, 100% { transform: translateX(-50%) scale(.9); opacity: .7; }
        50% { transform: translateX(-50%) scale(1.2); opacity: 1; }
    }
    .wm-process-step { position: relative; width: 50%; padding: 0 60px 60px 0; opacity: 0; transform: translateY(40px) scale(.95); transition: all .4s; }
    .wm-process-step:nth-child(odd) { margin-left: 0; padding: 0 60px 60px 0; text-align: right; }
    .wm-process-step:nth-child(even) { margin-left: 50%; padding: 0 0 60px 60px; text-align: left; }
    .wm-process-step__card {
        position: relative; padding: 30px 32px 28px; border-radius: 24px;
        background: linear-gradient(160deg, rgba(255,255,255,.04), rgba(255,255,255,.01));
        border: 1px solid rgba(255,255,255,.04); backdrop-filter: blur(12px);
        box-shadow: 0 20px 50px #00000059; transition: all .5s cubic-bezier(.2,.9,.3,1.2); transform-style: preserve-3d;
    }
    .wm-process-step__card:hover {
        transform: translateY(-6px) scale(1.02); border-color: rgba(7,214,160,.15);
        box-shadow: 0 30px 70px rgba(0,0,0,.5), 0 0 40px rgba(7,214,160,.05);
    }
    .wm-process-step__badge {
        display: inline-flex; align-items: center; justify-content: center; width: 44px; height: 44px;
        border-radius: 50%; background: rgba(7,214,160,.1); border: 1px solid rgba(7,214,160,.2);
        font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 14px;
        color: var(--pink); margin-bottom: 14px; transition: all .4s;
    }
    .wm-process-step__card:hover .wm-process-step__badge { background: rgba(7,214,160,.2); box-shadow: 0 0 30px rgba(7,214,160,.2); transform: scale(1.05) rotate(-5deg); }
    .wm-process-step:nth-child(odd) .wm-process-step__badge { float: right; margin-left: 14px; margin-right: 0; }
    .wm-process-step:nth-child(even) .wm-process-step__badge { float: left; margin-right: 14px; margin-left: 0; }
    .wm-process-step__text-wrapper { overflow: hidden; }
    .wm-process-step__title { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 22px; color: var(--ink); margin-bottom: 6px; display: block; }
    .wm-process-step__desc { font-family: 'Poppins', sans-serif; font-size: 15px; color: var(--muted); line-height: 1.6; display: block; }
    .wm-process-step::before {
        content: ''; position: absolute; top: 30px; width: 14px; height: 14px; border-radius: 50%;
        background: var(--pink); box-shadow: 0 0 20px rgba(7,214,160,.4); border: 2px solid var(--bg); z-index: 1;
    }
    .wm-process-step:nth-child(odd)::before { right: -7px; }
    .wm-process-step:nth-child(even)::before { left: -7px; }
    .wm-process-step::after { content: ''; position: absolute; top: 36px; height: 2px; width: 30px; background: rgba(7,214,160,.2); }
    .wm-process-step:nth-child(odd)::after { right: -22px; }
    .wm-process-step:nth-child(even)::after { left: -22px; }
    @media (max-width: 1024px) {
        .wm-process-step { width: 100%; padding: 0 0 40px 0 !important; margin-left: 0 !important; text-align: left !important; }
        .wm-process-timeline::before { left: 20px; }
        .wm-process-timeline::after { left: 20px; transform: translateX(-50%); }
        .wm-process-step::before { left: 12px !important; right: auto !important; top: 22px; }
        .wm-process-step::after { display: none; }
        .wm-process-step__card { padding: 24px 20px 20px 40px; }
        .wm-process-step__badge { float: none !important; margin: 0 0 12px 0 !important; }
    }

    /* Features */
    .wm-features-section { background: var(--bg); position: relative; overflow: hidden; isolation: isolate; }
    .wm-features-section__bg {
        position: absolute; inset: 0; z-index: 0; pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 90% 30%, rgba(7,214,160,.05), transparent 60%);
    }
    .wm-features-header { text-align: center; max-width: 640px; margin: 0 auto 60px; opacity: 0; transform: translateY(30px); }
    .wm-features-header__eyebrow {
        display: inline-flex; align-items: center; gap: 10px; font-family: 'Poppins', sans-serif;
        font-size: 11.5px; font-weight: 600; letter-spacing: 2.5px; text-transform: uppercase;
        color: var(--pink); margin-bottom: 18px;
    }
    .wm-features-header__eyebrow::before, .wm-features-header__eyebrow::after {
        content: ''; width: 22px; height: 1px; background: var(--pink); box-shadow: 0 0 8px rgba(7,214,160,.6);
    }
    .wm-features-header__title { font-family: 'Poppins', sans-serif; font-weight: 600; font-size: clamp(34px, 4.2vw, 56px); line-height: 1.08; color: var(--ink); }
    .wm-features-header__title span { color: var(--pink); }
    .wm-features-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
    .wm-feature-card {
        padding: 30px 24px; border-radius: 24px;
        background: linear-gradient(160deg, rgba(255,255,255,.03), rgba(255,255,255,.005));
        border: 1px solid rgba(255,255,255,.04); text-align: center; transform: translateY(30px) scale(.95);
        opacity: 0; transition: all .5s cubic-bezier(.2,.9,.3,1.2);
    }
    .wm-feature-card:hover { transform: translateY(-6px) scale(1.02); border-color: rgba(7,214,160,.1); box-shadow: 0 20px 50px rgba(0,0,0,.4); }
    .wm-feature-card__icon { font-size: 36px; display: block; margin-bottom: 12px; transition: transform .5s; }
    .wm-feature-card:hover .wm-feature-card__icon { transform: scale(1.2) rotateY(-15deg); }
    .wm-feature-card__title { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 18px; color: var(--ink); margin-bottom: 6px; }
    .wm-feature-card__desc { font-family: 'Poppins', sans-serif; font-size: 14px; color: var(--muted); line-height: 1.5; }
    @media (max-width: 1024px) { .wm-features-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 760px) { .wm-features-grid { grid-template-columns: 1fr; } }

    /* Dashboard */
    .wm-dashboard-section { background: var(--bg); position: relative; overflow: hidden; isolation: isolate; padding: 60px 0 60px; }
    .wm-dashboard-section__bg {
        position: absolute; inset: 0; z-index: 0; pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 50%, rgba(7,214,160,.08), transparent 70%);
    }
    .wm-dashboard-header { text-align: center; max-width: 640px; margin: 0 auto 50px; opacity: 0; transform: translateY(30px); }
    .wm-dashboard-header__eyebrow {
        display: inline-flex; align-items: center; gap: 10px; font-family: 'Poppins', sans-serif;
        font-size: 11.5px; font-weight: 600; letter-spacing: 2.5px; text-transform: uppercase;
        color: var(--pink); margin-bottom: 18px;
    }
    .wm-dashboard-header__eyebrow::before, .wm-dashboard-header__eyebrow::after {
        content: ''; width: 22px; height: 1px; background: var(--pink); box-shadow: 0 0 8px rgba(7,214,160,.6);
    }
    .wm-dashboard-header__title { font-family: 'Poppins', sans-serif; font-weight: 600; font-size: clamp(34px, 4.2vw, 56px); line-height: 1.08; color: var(--ink); }
    .wm-dashboard-header__title span { color: var(--pink); }
    .wm-dashboard-mockup {
        position: relative; max-width: 1100px; margin: 0 auto; border-radius: 32px;
        background: rgba(255,255,255,.03); border: 1px solid rgba(255,255,255,.05);
        backdrop-filter: blur(12px); padding: 40px; box-shadow: 0 30px 80px rgba(0,0,0,.5);
        transform: translateY(30px); opacity: 0; perspective: 1200px;
    }
    .wm-dashboard-mockup:hover { transform: rotateX(2deg) scale(1.01); border-color: rgba(7,214,160,.1); }
    .wm-dashboard-mockup__header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 1px solid rgba(255,255,255,.05); padding-bottom: 20px; }
    .wm-dashboard-mockup__title { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 20px; color: var(--ink); }
    .wm-dashboard-mockup__status {
        display: inline-flex; align-items: center; gap: 8px; padding: 6px 16px; border-radius: 100px;
        background: rgba(7,214,160,.1); border: 1px solid rgba(7,214,160,.15);
        font-size: 12px; font-weight: 600; color: var(--pink);
    }
    .wm-dashboard-mockup__status::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: var(--pink); animation: pulse-dot 1.5s ease-in-out infinite; }
    @keyframes pulse-dot {
        0%, 100% { opacity: .4; transform: scale(.8); }
        50% { opacity: 1; transform: scale(1.2); }
    }
    .wm-dashboard-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
    .wm-dash-widget { background: rgba(255,255,255,.02); border: 1px solid rgba(255,255,255,.04); border-radius: 20px; padding: 20px; transition: all .4s; }
    .wm-dash-widget:hover { border-color: rgba(7,214,160,.1); background: rgba(255,255,255,.04); transform: translateY(-4px); }
    .wm-dash-widget__label { font-family: 'Poppins', sans-serif; font-size: 12px; color: var(--muted); text-transform: uppercase; letter-spacing: .5px; }
    .wm-dash-widget__value { font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 28px; color: var(--ink); display: block; margin: 8px 0 4px; }
    .wm-dash-widget__change { font-size: 13px; font-weight: 600; color: var(--pink); }
    .wm-dash-widget__graph { display: flex; align-items: flex-end; gap: 4px; height: 30px; margin-top: 10px; }
    .wm-dash-widget__graph span { width: 4px; border-radius: 2px; background: rgba(7,214,160,.2); height: 10px; }
    @media (max-width: 1024px) { .wm-dashboard-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 760px) {
        .wm-dashboard-mockup { padding: 20px; }
        .wm-dashboard-grid { grid-template-columns: 1fr; }
    }

    /* Trust statistics */
    .wm-trust-section { background: var(--bg); position: relative; overflow: hidden; isolation: isolate; padding: 60px 0 60px; }
    .wm-trust-section__bg {
        position: absolute; inset: 0; z-index: 0; pointer-events: none;
        background: radial-gradient(ellipse 70% 50% at 50% 30%, rgba(7,214,160,.04), transparent 70%);
    }
    .wm-trust-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; text-align: center; max-width: 1280px; margin: 0 auto; }
    .wm-trust-stat {
        padding: 40px 20px; border-radius: 24px; background: rgba(255,255,255,.02);
        border: 1px solid rgba(255,255,255,.04); transform: translateY(30px); opacity: 0; transition: all .4s;
    }
    .wm-trust-stat:hover { transform: translateY(-4px); border-color: rgba(7,214,160,.1); }
    .wm-trust-stat__number { font-family: 'Poppins', sans-serif; font-weight: 600; font-size: clamp(32px, 3vw, 48px); color: var(--ink); display: block; margin-bottom: 4px; }
    .wm-trust-stat__number span { color: var(--pink); }
    .wm-trust-stat__label { font-family: 'Poppins', sans-serif; font-size: 14px; color: var(--muted); text-transform: uppercase; letter-spacing: 1px; }
    @media (max-width: 1024px) { .wm-trust-stats { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 760px) { .wm-trust-stats { grid-template-columns: 1fr; } }

    /* Testimonials */
    .wm-testimonials-section { background: var(--bg); position: relative; overflow: hidden; isolation: isolate; }
    .wm-testimonials-section__bg {
        position: absolute; inset: 0; z-index: 0; pointer-events: none;
        background: radial-gradient(ellipse 50% 40% at 70% 30%, rgba(7,214,160,.04), transparent 70%);
    }
    .wm-testimonials-header { text-align: center; max-width: 640px; margin: 0 auto 60px; opacity: 1; transform: translateY(30px); }
    .wm-testimonials-header__eyebrow {
        display: inline-flex; align-items: center; gap: 10px; font-family: 'Poppins', sans-serif;
        font-size: 11.5px; font-weight: 600; letter-spacing: 2.5px; text-transform: uppercase;
        color: var(--pink); margin-bottom: 18px;
    }
    .wm-testimonials-header__eyebrow::before, .wm-testimonials-header__eyebrow::after {
        content: ''; width: 22px; height: 1px; background: var(--pink); box-shadow: 0 0 8px rgba(7,214,160,.6);
    }
    .wm-testimonials-header__title { font-family: 'Poppins', sans-serif; font-weight: 600; font-size: clamp(34px, 4.2vw, 56px); line-height: 1.08; color: var(--ink); }
    .wm-testimonials-header__title span { color: var(--pink); }
    .wm-testimonials-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px; max-width: 1100px; margin: 0 auto; }
    .wm-testimonial-card {
        padding: 40px; border-radius: 28px;
        background: linear-gradient(160deg, rgba(255,255,255,.04), rgba(255,255,255,.01));
        border: 1px solid rgba(255,255,255,.04); backdrop-filter: blur(12px);
        transform: translateY(30px); opacity: 0; transition: all .5s;
    }
    .wm-testimonial-card:hover { transform: translateY(-6px); border-color: rgba(7,214,160,.1); box-shadow: 0 20px 50px rgba(0,0,0,.4); }
    .wm-testimonial-card__stars { color: var(--pink); font-size: 18px; margin-bottom: 14px; }
    .wm-testimonial-card__quote { font-family: 'Poppins', sans-serif; font-size: 16px; font-style: italic; color: var(--muted); line-height: 1.7; margin-bottom: 20px; }
    .wm-testimonial-card__author { display: flex; align-items: center; gap: 14px; }
    .wm-testimonial-card__avatar {
        width: 48px; height: 48px; border-radius: 50%;
        background: linear-gradient(135deg, rgba(7,214,160,.2), rgba(7,214,160,.05));
        border: 1px solid rgba(7,214,160,.15); display: flex; align-items: center;
        justify-content: center; font-weight: 700; color: var(--pink);
    }
    .wm-testimonial-card__name { font-family: 'Poppins', sans-serif; font-weight: 700; color: var(--ink); display: block; }
    .wm-testimonial-card__role { font-family: 'Poppins', sans-serif; font-size: 12px; color: var(--muted); }
    @media (max-width: 760px) { .wm-testimonials-grid { grid-template-columns: 1fr; } }

    /* FAQ */
    .wm-faq-section { background: var(--bg); position: relative; overflow: hidden; isolation: isolate; padding: 60px 0 60px; }
    .wm-faq-section__bg {
        position: absolute; inset: 0; z-index: 0; pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 20%, rgba(7,214,160,.04), transparent 70%);
    }
    .wm-faq-inner { max-width: 800px; margin: 0 auto; }
    .wm-faq-header { text-align: center; margin-bottom: 50px; opacity: 0; transform: translateY(30px); }
    .wm-faq-header__eyebrow {
        display: inline-flex; align-items: center; gap: 10px; font-family: 'Poppins', sans-serif;
        font-size: 11.5px; font-weight: 600; letter-spacing: 2.5px; text-transform: uppercase;
        color: var(--pink); margin-bottom: 18px;
    }
    .wm-faq-header__eyebrow::before, .wm-faq-header__eyebrow::after {
        content: ''; width: 22px; height: 1px; background: var(--pink); box-shadow: 0 0 8px rgba(7,214,160,.6);
    }
    .wm-faq-header__title { font-family: 'Poppins', sans-serif; font-weight: 600; font-size: clamp(34px, 4.2vw, 48px); line-height: 1.08; color: var(--ink); }
    .wm-faq-header__title span { color: var(--pink); }
    .wm-faq-item { border-bottom: 1px solid rgba(255,255,255,.04); transition: border-color .3s; }
    .wm-faq-item:hover { border-color: rgba(7,214,160,.15); }
    .wm-faq-question {
        display: flex; justify-content: space-between; align-items: center; padding: 20px 0;
        cursor: pointer; font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 17px;
        color: var(--ink); transition: color .3s; user-select: none;
    }
    .wm-faq-question:hover { color: var(--pink); }
    .wm-faq-question .icon {
        font-size: 24px; color: var(--pink); transition: transform .4s cubic-bezier(.2,.9,.3,1.2);
        flex-shrink: 0; margin-left: 16px;
    }
    .wm-faq-item.active .wm-faq-question .icon { transform: rotate(45deg); }
    .wm-faq-answer {
        max-height: 0; overflow: hidden; transition: max-height .5s cubic-bezier(.2,.9,.3,1.2), opacity .4s ease, padding .4s ease;
        opacity: 0; padding: 0 0 0 0;
    }
    .wm-faq-item.active .wm-faq-answer { max-height: 200px; opacity: 1; padding: 0 0 24px 0; }
    .wm-faq-answer p { font-family: 'Poppins', sans-serif; font-size: 15px; color: var(--muted); line-height: 1.7; }

    /* Final CTA */
    .wm-cta-section {
        position: relative; width: 100%; padding: 60px 0; background: linear-gradient(45deg, #0d40378f, transparent);
        overflow: hidden; isolation: isolate; text-align: center;
    }
    .wm-cta-section__bg {
        position: absolute; inset: 0; z-index: 0; pointer-events: none;
        background: radial-gradient(ellipse 60% 50% at 50% 50%, rgba(7,214,160,.08), transparent 70%);
    }
    .wm-cta-section__bg::before {
        content: ''; position: absolute; inset: -50%;
        background: conic-gradient(from 0deg at 50% 50%, transparent 0deg, rgba(7,214,160,.04) 60deg, transparent 120deg, rgba(7,214,160,.04) 180deg, transparent 240deg, rgba(7,214,160,.04) 300deg, transparent 360deg);
        animation: cta-spin 25s linear infinite;
    }
    @keyframes cta-spin { to { transform: rotate(360deg); } }
    .wm-cta-inner { max-width: 800px; margin: 0 auto; position: relative; z-index: 2; opacity: 0; transform: translateY(30px); }
    .wm-cta-title { font-family: 'Poppins', sans-serif; font-weight: 600; font-size: clamp(36px, 5vw, 48px); line-height: 1.08; color: var(--ink); margin-bottom: 20px; }
    .wm-cta-title span { color: var(--pink); }
    .wm-cta-desc { font-family: 'Poppins', sans-serif; font-size: 18px; color: var(--muted); line-height: 1.7; margin-bottom: 40px; }

    @media (min-width: 1300px) and (max-width: 1468px) {
        .container-custom { max-width: 1200px; }
    }
    @media (max-width: 576px) {
        .section-padding { padding: 60px 0 0px; }
        .wm-trust-section { padding: 0px 0 0px; }
        .wm-process-step__title { font-size: 20px; }
        .wm-process-step__desc { font-size: 14px; }
        .wm-hero__cta-group { flex-direction: column; }
        .wm-hero__visual { margin-top: 0px; }
        .wm-hero__visual img { max-width: 100%; }
        .wm-hero { padding: 170px 0 10px; }
        .wm-hero__title { font-size: 28px; }
        .wm-what-section__inner { flex-direction: column; }
        .wm-why-card, .wm-feature-card, .wm-testimonial-card { padding: 24px 16px; }
        .wm-dashboard-mockup { padding: 16px; }
        .wm-cta-title { font-size: 26px !important; }
        .wm-cta-desc { font-size: 14px !important; }
        .wm-trust-section { padding: 0px 0px 0px; }
        .btn-primary-wolf, .btn-outline-wolf { width: 100%; text-align: center; }
    }

    /* Retail operations model — scoped to the existing hero visual. */
    .wm-hero__visual { min-width: 0; height: auto; }
    .wm-hero__visual .wr-hub {
        --mint: #07d6a0;
        box-sizing: border-box;
        width: 100%; max-width: 720px; min-width: 0;
        overflow: hidden; text-align: left; color: #edf6f2;
        background: linear-gradient(145deg, #1b2526, #111819 62%, #0c1112);
        border: 1px solid #354944; border-radius: 22px;
        box-shadow: 0 24px 60px #0007, inset 0 1px #ffffff0d;
        font: 500 13px/1.4 'Poppins', sans-serif;
        isolation: isolate;
    }
    .wr-hub *, .wr-hub *::before, .wr-hub *::after { box-sizing: border-box; }
    .wr-hub .wr-head, .wr-hub .wr-status {
        display: flex; align-items: center; justify-content: space-between;
        gap: 10px; padding: 12px clamp(12px, 1.5vw, 20px);
    }
    .wr-hub .wr-head { border-bottom: 1px solid #ffffff12; }
    .wr-hub .wr-head > div { min-width: 0; }
    .wr-hub .wr-head strong {
        display: block; margin-top: 3px; font-size: clamp(15px, 1.3vw, 19px);
        font-weight: 600; line-height: 1.25; letter-spacing: -.035em;
    }
    .wr-hub .wr-demo {
        display: inline-flex; align-items: center; gap: 6px;
        color: #8de1c7; font-size: 10px; letter-spacing: .04em;
    }
    .wr-hub .wr-demo::before {
        content: ''; width: 5px; height: 5px; border-radius: 50%; background: var(--mint);
        box-shadow: 0 0 10px #07d6a045;
    }
    .wr-hub .wr-motion {
        visibility: hidden; flex: none; min-width: 62px; min-height: 44px; padding: 0 10px;
        border: 1px solid #52665f; border-radius: 10px; color: #e8f2ee;
        background: #1a2825; font: 500 11px/1 'Poppins', sans-serif; cursor: pointer;
    }
    .wr-hub .wr-motion:hover { border-color: #07d6a0; background: #20382e; }
    .wr-hub .wr-motion:focus-visible { outline: 2px solid var(--mint); outline-offset: 3px; }
    .wr-hub[data-ready] .wr-motion { visibility: visible; }
    .wr-hub .wr-stage {
        position: relative; width: 100%; aspect-ratio: 1.72; min-height: 188px; max-height: 390px;
        overflow: hidden;
        background: radial-gradient(ellipse at 45% 43%, #31483e 0%, #172523 47%, #0d1616 85%);
    }
    .wr-hub .wr-stage canvas, .wm-hero__visual .wr-hub .wr-stage img {
        position: absolute; inset: 0; display: block; width: 100%; height: 100%; max-width: 100%;
        border-radius: 0; object-fit: contain; transform: none; transition: none;
    }
    .wr-hub .wr-stage canvas { visibility: hidden; pointer-events: none; }
    .wr-hub[data-ready] .wr-stage canvas { visibility: visible; }
    .wr-hub[data-ready] .wr-stage img { visibility: hidden; }
    .wr-hub .wr-status {
        min-height: 48px; gap: 8px; padding-block: 9px;
        border-block: 1px solid #ffffff12; background: #0e1918;
        font-size: 10px; color: #a7c4b9; font-variant-numeric: tabular-nums;
    }
    .wr-hub .wr-status > div { min-width: 0; }
    .wr-hub .wr-status strong { display: block; color: #edf9f3; font-size: 11px; font-weight: 500; }
    .wr-hub .wr-status [data-carton] { display: block; font-size: 9px; color: #8ea99e; }
    .wr-hub .wr-status [data-route] { flex: none; max-width: 44%; text-align: right; }
    .wr-hub .wr-modules {
        margin: 0; padding: 10px; display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 7px;
    }
    .wr-hub .wr-modules > div {
        position: relative; min-width: 0; padding: 8px 10px 9px;
        border: 1px solid #ffffff09; border-radius: 7px;
        background: #ffffff03; transition: background-color .25s, border-color .25s;
    }
    .wr-hub .wr-modules > div.wr-on { border-color: #07d6a047; background: #07d6a009; }
    .wr-hub dt { margin: 0 0 3px; color: #a7bdb4; font-size: 10px; line-height: 1.4; }
    .wr-hub dd {
        display: flex; align-items: center; justify-content: space-between; gap: 5px; margin: 0;
        color: #eff9f4; font-size: 13px; line-height: 1.5; font-variant-numeric: tabular-nums;
    }
    .wr-hub .wr-meter {
        display: block; height: 2px; margin-top: 6px; overflow: hidden; border-radius: 2px; background: #294137;
    }
    .wr-hub .wr-meter i {
        display: block; height: 100%; background: #07d6a0; transform: scaleX(0);
        transform-origin: left; transition: transform .2s linear; opacity: .7;
    }
    .wr-hub .wr-chart { flex: 0 1 46px; min-width: 30px; width: 46px; height: 16px; color: #49e3b3; }
    .wr-hub:not([data-running]) .wr-meter i { transition: none; }
    @media (max-width: 1024px) {
        .wm-hero__visual { flex: 0 1 auto; width: 100%; max-width: min(720px, calc(100vw - 40px)); }
    }
    @media (max-width: 359px) {
        .wr-hub .wr-head { padding-inline: 11px; }
        .wr-hub .wr-head strong { font-size: 14px; }
        .wr-hub .wr-status { padding-inline: 10px; }
        .wr-hub .wr-status strong { font-size: 10px; }
        .wr-hub .wr-modules { padding: 7px; gap: 5px; }
        .wr-hub .wr-modules > div { padding: 7px; }
        .wr-hub dd { font-size: 12px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .wm-hero__visual .wr-hub *, .wm-hero__visual .wr-hub *::before { transition: none !important; }
    }
</style>

<section class="wm-hero">
    <div class="wm-hero__bg"></div>
    <div class="container-custom wm-hero__inner">
        <div class="wm-hero__content">
            <span class="wm-hero__badge">Walmart Automation</span>
            <h1 class="wm-hero__title">Dominate the <span>Walmart</span> Marketplace</h1>
            <p class="wm-hero__desc">
                Full-spectrum Walmart Marketplace management with AI-driven listing optimization, inventory sync, and retail automation.
                Take back your time while we scale your revenue.
            </p>
            <div class="wm-hero__cta-group">
                <a href="#cta" class="btn-primary-wolf">Start Scaling</a>
                <a href="#process" class="btn-outline-wolf">See the Process</a>
            </div>
        </div>

        <div class="wm-hero__visual">
            <section class="wr-hub" aria-label="Walmart retail automation demonstration">
                <div class="wr-head">
                    <div>
                        <span class="wr-demo">Illustrative</span>
                        <strong>Retail command center</strong>
                    </div>
                    <button type="button" class="wr-motion" aria-label="Pause animation">Pause</button>
                </div>
                <div class="wr-stage" role="img" aria-label="An illustrative three-dimensional warehouse. Cartons pass catalog validation, inventory scanning, pricing, a working label press and a mechanical sorter before WFS or seller dispatch.">
                    <img src="assets/walmart-hero.png" alt="" width="1200" height="896" decoding="async">
                    <canvas aria-hidden="true"></canvas>
                </div>
                <div class="wr-status" aria-live="off">
                    <div><span data-carton>Tracked carton</span><strong data-stage>Retail workflow</strong></div>
                    <span data-route>WFS / Seller fulfillment</span>
                </div>
                <dl class="wr-modules">
                    <div data-module="listing"><dt>Listing quality</dt><dd data-listing>Ready to validate</dd><span class="wr-meter" aria-hidden="true"><i></i></span></div>
                    <div data-module="stock"><dt>Inventory sync</dt><dd data-stock>Ready to scan</dd><span class="wr-meter" aria-hidden="true"><i></i></span></div>
                    <div data-module="price"><dt>Pricing engine</dt><dd data-price>Ready to price</dd><span class="wr-meter" aria-hidden="true"><i></i></span></div>
                    <div data-module="fulfillment">
                        <dt>Fulfillment total</dt>
                        <dd>
                            <span data-shipped>0 shipped</span>
                            <svg class="wr-chart" viewBox="0 0 60 18" aria-hidden="true">
                                <polyline points="1,15 59,15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </dd>
                        <span class="wr-meter" aria-hidden="true"><i></i></span>
                    </div>
                </dl>
            </section>
            <noscript><style>.wm-hero__visual { opacity: 1; transform: none; }</style></noscript>
        </div>
    </div>
</section>

<section class="wm-what-section section-padding" id="process">
    <div class="wm-what-section__bg"></div>
    <div class="container-custom wm-what-section__inner">
        <div class="wm-what-content">
            <span class="wm-what-content__eyebrow">The System</span>
            <h2 class="wm-what-content__title">What is <span>Walmart Automation</span>?</h2>
            <p class="wm-what-content__desc">
                Walmart Automation uses advanced AI and proprietary software to manage every aspect of your Walmart Marketplace store—from
                product research and listing optimization to inventory management, order fulfillment, and retail analytics.
            </p>
            <p class="wm-what-content__desc">
                We replace manual, error-prone tasks with a 24/7 autonomous engine that works tirelessly to grow your sales
                while you focus on your brand.
            </p>
        </div>
        <div class="wm-what-visual">
            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=1000" alt="Walmart Automation Dashboard">
        </div>
    </div>
</section>

<section class="wm-why-section section-padding" id="why">
    <div class="wm-why-section__bg"></div>
    <div class="container-custom">
        <div class="wm-why-header">
            <span class="wm-why-header__eyebrow">The Wolf Advantage</span>
            <h2 class="wm-why-header__title">Why Choose <span>Our Automation</span></h2>
        </div>
        <div class="wm-why-grid">
            <div class="wm-why-card">
                <span class="wm-why-card__icon"><i class="fa-solid fa-cart-shopping"></i></span>
                <h3 class="wm-why-card__title">AI-Powered Intelligence</h3>
                <p class="wm-why-card__desc">Our algorithms analyze market data in real-time to adjust pricing, optimize PPC, and improve listing rankings.</p>
            </div>
            <div class="wm-why-card">
                <span class="wm-why-card__icon"><i class="fa-solid fa-shield-halved"></i></span>
                <h3 class="wm-why-card__title">Hands-Off Management</h3>
                <p class="wm-why-card__desc">We handle the daily operations—order processing, inventory alerts, customer support—so you can focus on growth.</p>
            </div>
            <div class="wm-why-card">
                <span class="wm-why-card__icon"><i class="fa-solid fa-chart-line"></i></span>
                <h3 class="wm-why-card__title">Proven Scalable Results</h3>
                <p class="wm-why-card__desc">From $0 to 6-figure months, our system is built to scale alongside your business, no matter how big you get.</p>
            </div>
        </div>
    </div>
</section>

<section class="wm-process-section section-padding" id="process-flow">
    <div class="wm-process-section__bg"></div>
    <div class="container-custom">
        <div class="wm-process-header">
            <span class="wm-process-header__eyebrow">The Blueprint</span>
            <h2 class="wm-process-header__title">Your <span>Growth Process</span></h2>
        </div>
        <div class="wm-process-timeline">
            <div class="wm-process-step">
                <div class="wm-process-step__card">
                    <span class="wm-process-step__badge">01</span>
                    <div class="wm-process-step__text-wrapper">
                        <h3 class="wm-process-step__title">Strategy & Product Research</h3>
                        <p class="wm-process-step__desc">We analyze your current catalog and use AI to identify high-margin opportunities and untapped niches.</p>
                    </div>
                </div>
            </div>
            <div class="wm-process-step">
                <div class="wm-process-step__card">
                    <span class="wm-process-step__badge">02</span>
                    <div class="wm-process-step__text-wrapper">
                        <h3 class="wm-process-step__title">Store & Listing Optimization</h3>
                        <p class="wm-process-step__desc">We optimize your product listings with premium imagery, SEO-rich keywords, and persuasive copywriting.</p>
                    </div>
                </div>
            </div>
            <div class="wm-process-step">
                <div class="wm-process-step__card">
                    <span class="wm-process-step__badge">03</span>
                    <div class="wm-process-step__text-wrapper">
                        <h3 class="wm-process-step__title">Automation Engine Deployment</h3>
                        <p class="wm-process-step__desc">Our core automation system is integrated, handling your pricing, advertising, inventory, and order fulfillment.</p>
                    </div>
                </div>
            </div>
            <div class="wm-process-step">
                <div class="wm-process-step__card">
                    <span class="wm-process-step__badge">04</span>
                    <div class="wm-process-step__text-wrapper">
                        <h3 class="wm-process-step__title">Ongoing Optimization & Scaling</h3>
                        <p class="wm-process-step__desc">We continuously A/B test, adjust PPC campaigns, and refine strategies to ensure maximum ROI and market share.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="wm-features-section section-padding" id="features">
    <div class="wm-features-section__bg"></div>
    <div class="container-custom">
        <div class="wm-features-header">
            <span class="wm-features-header__eyebrow">The Stack</span>
            <h2 class="wm-features-header__title">What We <span>Automate</span></h2>
        </div>
        <div class="wm-features-grid">
            <div class="wm-feature-card">
                <span class="wm-feature-card__icon"><i class="fa-solid fa-box-open"></i></span>
                <h3 class="wm-feature-card__title">Product Research</h3>
                <p class="wm-feature-card__desc">AI-driven analysis to uncover winning products with high demand and low competition.</p>
            </div>
            <div class="wm-feature-card">
                <span class="wm-feature-card__icon"><i class="fa-solid fa-pen-to-square"></i></span>
                <h3 class="wm-feature-card__title">Listing Optimization</h3>
                <p class="wm-feature-card__desc">Automatic keyword integration, high-conversion copy, and image optimization for top rankings.</p>
            </div>
            <div class="wm-feature-card">
                <span class="wm-feature-card__icon"><i class="fa-solid fa-warehouse"></i></span>
                <h3 class="wm-feature-card__title">Inventory Management</h3>
                <p class="wm-feature-card__desc">Real-time stock tracking, automated reorder alerts, and supply chain synchronization.</p>
            </div>
            <div class="wm-feature-card">
                <span class="wm-feature-card__icon"><i class="fa-solid fa-truck"></i></span>
                <h3 class="wm-feature-card__title">WFS & Order Fulfillment</h3>
                <p class="wm-feature-card__desc">Seamless integration with Walmart Fulfillment Services (WFS) and 3PL systems to automate shipping.</p>
            </div>
            <div class="wm-feature-card">
                <span class="wm-feature-card__icon"><i class="fa-solid fa-chart-simple"></i></span>
                <h3 class="wm-feature-card__title">Retail Analytics</h3>
                <p class="wm-feature-card__desc">Smart data insights and performance tracking to optimize your retail strategy and maximize ROI.</p>
            </div>
            <div class="wm-feature-card">
                <span class="wm-feature-card__icon"><i class="fa-regular fa-comments"></i></span>
                <h3 class="wm-feature-card__title">Customer Support</h3>
                <p class="wm-feature-card__desc">Automated response systems for common inquiries, ensuring 24/7 buyer satisfaction.</p>
            </div>
        </div>
    </div>
</section>

<section class="wm-dashboard-section" id="dashboard">
    <div class="wm-dashboard-section__bg"></div>
    <div class="container-custom">
        <div class="wm-dashboard-header">
            <span class="wm-dashboard-header__eyebrow">Live Intelligence</span>
            <h2 class="wm-dashboard-header__title">The <span>AI Command Center</span></h2>
        </div>
        <div class="wm-dashboard-mockup">
            <div class="wm-dashboard-mockup__header">
                <div class="wm-dashboard-mockup__title">Walmart Automation Hub</div>
                <div class="wm-dashboard-mockup__status">System Active</div>
            </div>
            <div class="wm-dashboard-grid">
                <div class="wm-dash-widget">
                    <span class="wm-dash-widget__label">Revenue</span>
                    <span class="wm-dash-widget__value">$42,580</span>
                    <span class="wm-dash-widget__change">+12.5% vs last month</span>
                    <div class="wm-dash-widget__graph">
                        <span style="height:15px"></span><span style="height:22px"></span><span style="height:18px"></span><span style="height:30px"></span><span style="height:25px"></span>
                    </div>
                </div>
                <div class="wm-dash-widget">
                    <span class="wm-dash-widget__label">Orders</span>
                    <span class="wm-dash-widget__value">1,284</span>
                    <span class="wm-dash-widget__change">+8.2% vs last month</span>
                    <div class="wm-dash-widget__graph">
                        <span style="height:12px"></span><span style="height:18px"></span><span style="height:24px"></span><span style="height:15px"></span><span style="height:28px"></span>
                    </div>
                </div>
                <div class="wm-dash-widget">
                    <span class="wm-dash-widget__label">Conversion Rate</span>
                    <span class="wm-dash-widget__value">9.8%</span>
                    <span class="wm-dash-widget__change">+1.4% vs last month</span>
                    <div class="wm-dash-widget__graph">
                        <span style="height:10px"></span><span style="height:14px"></span><span style="height:20px"></span><span style="height:16px"></span><span style="height:22px"></span>
                    </div>
                </div>
                <div class="wm-dash-widget">
                    <span class="wm-dash-widget__label">Inventory Health</span>
                    <span class="wm-dash-widget__value">92%</span>
                    <span class="wm-dash-widget__change">Optimal</span>
                    <div class="wm-dash-widget__graph">
                        <span style="height:18px"></span><span style="height:24px"></span><span style="height:20px"></span><span style="height:28px"></span><span style="height:22px"></span>
                    </div>
                </div>
                <div class="wm-dash-widget">
                    <span class="wm-dash-widget__label">ACOS (PPC)</span>
                    <span class="wm-dash-widget__value">14.2%</span>
                    <span class="wm-dash-widget__change">-2.1% vs last month</span>
                    <div class="wm-dash-widget__graph">
                        <span style="height:8px"></span><span style="height:12px"></span><span style="height:16px"></span><span style="height:10px"></span><span style="height:6px"></span>
                    </div>
                </div>
                <div class="wm-dash-widget">
                    <span class="wm-dash-widget__label">Active Listings</span>
                    <span class="wm-dash-widget__value">2,450</span>
                    <span class="wm-dash-widget__change">+45 New this week</span>
                    <div class="wm-dash-widget__graph">
                        <span style="height:14px"></span><span style="height:20px"></span><span style="height:16px"></span><span style="height:26px"></span><span style="height:18px"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="wm-trust-section" id="trust">
    <div class="wm-trust-section__bg"></div>
    <div class="container-custom">
        <div class="wm-trust-stats">
            <div class="wm-trust-stat">
                <span class="wm-trust-stat__number"><span class="counter" data-target="500">0</span>+</span>
                <span class="wm-trust-stat__label">Brands Automated</span>
            </div>
            <div class="wm-trust-stat">
                <span class="wm-trust-stat__number">$<span class="counter" data-target="100">0</span>M+</span>
                <span class="wm-trust-stat__label">Revenue Managed</span>
            </div>
            <div class="wm-trust-stat">
                <span class="wm-trust-stat__number"><span class="counter" data-target="98">0</span>%</span>
                <span class="wm-trust-stat__label">Operational Efficiency</span>
            </div>
            <div class="wm-trust-stat">
                <span class="wm-trust-stat__number"><span class="counter" data-target="4.8">0</span>x</span>
                <span class="wm-trust-stat__label">Average ROI Growth</span>
            </div>
        </div>
    </div>
</section>

<section class="wm-testimonials-section section-padding" id="testimonials">
    <div class="wm-testimonials-section__bg"></div>
    <div class="container-custom">
        <div class="wm-testimonials-header">
            <span class="wm-testimonials-header__eyebrow">Success Stories</span>
            <h2 class="wm-testimonials-header__title">What Our <span>Clients Say</span></h2>
        </div>
        <div class="wm-testimonials-grid">
            <div class="wm-testimonial-card">
                <div class="wm-testimonial-card__stars">★★★★★</div>
                <div class="wm-testimonial-card__quote">“Wolf Commerce transformed our Walmart business. Sales tripled in 3 months. The automation is next-level.”</div>
                <div class="wm-testimonial-card__author">
                    <div class="wm-testimonial-card__avatar">JD</div>
                    <div>
                        <span class="wm-testimonial-card__name">James D.</span>
                        <span class="wm-testimonial-card__role">Founder, NutriBrand</span>
                    </div>
                </div>
            </div>
            <div class="wm-testimonial-card">
                <div class="wm-testimonial-card__stars">★★★★★</div>
                <div class="wm-testimonial-card__quote">“The AI-driven ad optimization alone saved us 30% on ad spend while doubling conversions. Worth every penny.”</div>
                <div class="wm-testimonial-card__author">
                    <div class="wm-testimonial-card__avatar">MT</div>
                    <div>
                        <span class="wm-testimonial-card__name">Marcus T.</span>
                        <span class="wm-testimonial-card__role">CMO, FitFuel</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="wm-faq-section" id="faq">
    <div class="wm-faq-section__bg"></div>
    <div class="container-custom wm-faq-inner">
        <div class="wm-faq-header">
            <span class="wm-faq-header__eyebrow">Questions</span>
            <h2 class="wm-faq-header__title">Frequently Asked <span>Questions</span></h2>
        </div>
        <div class="wm-faq-list">
            <div class="wm-faq-item active">
                <div class="wm-faq-question">What exactly does Walmart Automation include? <span class="icon">+</span></div>
                <div class="wm-faq-answer">
                    <p>It includes full-spectrum management: product research, listing optimization, inventory sync, order fulfillment, retail analytics, and 24/7 account monitoring.</p>
                </div>
            </div>
            <div class="wm-faq-item">
                <div class="wm-faq-question">How long does setup take? <span class="icon">+</span></div>
                <div class="wm-faq-answer">
                    <p>Most stores are fully onboarded and automated within 2-4 weeks, depending on the size of your catalog.</p>
                </div>
            </div>
            <div class="wm-faq-item">
                <div class="wm-faq-question">Do I own my store and data? <span class="icon">+</span></div>
                <div class="wm-faq-answer">
                    <p>Absolutely. You retain full ownership. We simply provide the automation infrastructure and strategic support.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="wm-cta-section" id="cta">
    <div class="wm-cta-section__bg"></div>
    <div class="container-custom wm-cta-inner">
        <h2 class="wm-cta-title">Ready to Dominate <br><span>Your Walmart Store?</span></h2>
        <p class="wm-cta-desc">Join the brands that have already harnessed the power of autonomous Walmart automation. Let's build your unfair advantage.</p>
        <a href="#" class="btn-primary-wolf">Start Your Automation Journey</a>
    </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script>
    gsap.registerPlugin(ScrollTrigger);

    gsap.to('.wm-hero__content', { opacity: 1, y: 0, duration: 1, ease: 'power3.out' });
    gsap.to('.wm-hero__visual', { opacity: 1, x: 0, duration: 1, delay: 0.2, ease: 'power3.out' });

    gsap.to('.wm-what-content', {
        scrollTrigger: { trigger: '.wm-what-content', start: 'top 80%' },
        opacity: 1, x: 0, duration: 0.8, ease: 'power2.out'
    });
    gsap.to('.wm-what-visual', {
        scrollTrigger: { trigger: '.wm-what-visual', start: 'top 80%' },
        opacity: 1, x: 0, duration: 0.8, delay: 0.1, ease: 'power2.out'
    });

    gsap.utils.toArray('.wm-why-header, .wm-features-header, .wm-process-header').forEach(el => {
        gsap.to(el, {
            scrollTrigger: { trigger: el, start: 'top 80%' },
            opacity: 1, y: 0, duration: 0.8, ease: 'power3.out'
        });
    });
    gsap.utils.toArray('.wm-why-card, .wm-feature-card').forEach((card, i) => {
        gsap.to(card, {
            scrollTrigger: { trigger: card, start: 'top 85%' },
            opacity: 1, y: 0, scale: 1, duration: 0.7, delay: i * 0.08, ease: 'back.out(1.4)'
        });
    });
    gsap.utils.toArray('.wm-process-step').forEach((step, i) => {
        gsap.to(step, {
            scrollTrigger: { trigger: step, start: 'top 85%' },
            opacity: 1, y: 0, scale: 1, duration: 0.6, delay: i * 0.1, ease: 'power2.out'
        });
    });

    gsap.to('.wm-dashboard-header', {
        scrollTrigger: { trigger: '.wm-dashboard-header', start: 'top 80%' },
        opacity: 1, y: 0, duration: 0.8, ease: 'power3.out'
    });
    gsap.to('.wm-dashboard-mockup', {
        scrollTrigger: { trigger: '.wm-dashboard-mockup', start: 'top 80%' },
        opacity: 1, y: 0, duration: 1, delay: 0.2, ease: 'power3.out'
    });

    gsap.utils.toArray('.wm-trust-stat').forEach((stat, i) => {
        gsap.to(stat, {
            scrollTrigger: { trigger: stat, start: 'top 85%' },
            opacity: 1, y: 0, duration: 0.6, delay: i * 0.1, ease: 'power2.out'
        });
    });
    document.querySelectorAll('.counter').forEach(counter => {
        const target = +counter.getAttribute('data-target');
        gsap.fromTo(counter, { textContent: 0 }, {
            textContent: target, duration: 2, ease: 'power2.inOut',
            scrollTrigger: { trigger: counter, start: 'top 85%', toggleActions: 'play none none none' },
            onUpdate: function () {
                counter.textContent = Math.floor(this.targets()[0].textContent);
            }
        });
    });

    gsap.utils.toArray('.wm-testimonial-card').forEach((card, i) => {
        gsap.to(card, {
            scrollTrigger: { trigger: card, start: 'top 85%' },
            opacity: 1, y: 0, duration: 0.7, delay: i * 0.1, ease: 'power2.out'
        });
    });
    gsap.to('.wm-faq-header', {
        scrollTrigger: { trigger: '.wm-faq-header', start: 'top 80%' },
        opacity: 1, y: 0, duration: 0.8, ease: 'power3.out'
    });
    document.querySelectorAll('.wm-faq-question').forEach(question => {
        question.addEventListener('click', function () {
            const item = this.parentElement;
            const isActive = item.classList.contains('active');
            document.querySelectorAll('.wm-faq-item').forEach(i => i.classList.remove('active'));
            if (!isActive) item.classList.add('active');
        });
    });
    gsap.to('.wm-cta-inner', {
        scrollTrigger: { trigger: '.wm-cta-inner', start: 'top 80%' },
        opacity: 1, y: 0, duration: 1, ease: 'power3.out'
    });

    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => ScrollTrigger.refresh(), 200);
    });
</script>

<script type="module">
(() => {
    'use strict';
    const RETAIL_PERIOD = 24;
    const RETAIL_START = 1.2;
    const ROUTE_ANGLE = Math.atan2(1.6, 3.15);
    const smooth = (a, b, value) => {
        const t = Math.max(0, Math.min(1, (value - a) / (b - a)));
        return t * t * (3 - 2 * t);
    };
    const mix = (a, b, t) => a + (b - a) * t;

    // Reuse one sample per carton. No frame-by-frame object/array allocation.
    function parcelAt(seconds, lane, out) {
        const turns = seconds / RETAIL_PERIOD + lane / 3;
        const lap = Math.floor(turns);
        const p = turns - lap;
        const serial = lap * 3 + 2 - lane;
        const side = serial % 2 ? 1 : -1;
        let x, z = 0, yaw = 0;
        if (p < .14) x = mix(-4.35, -3.0, smooth(.035, .14, p));
        else if (p < .19) x = -3.0;
        else if (p < .31) x = mix(-3.0, -1.95, smooth(.19, .31, p));
        else if (p < .36) x = -1.95;
        else if (p < .47) x = mix(-1.95, -.95, smooth(.36, .47, p));
        else if (p < .54) x = mix(-.95, -.15, smooth(.47, .54, p));
        else if (p < .64) x = -.15;
        else if (p < .72) x = mix(-.15, .95, smooth(.64, .72, p));
        else if (p < .78) {
            x = .95;
            yaw = -side * ROUTE_ANGLE * smooth(.72, .78, p);
        } else {
            const travel = smooth(.78, .94, p);
            x = mix(.95, 4.1, travel); z = side * 1.6 * travel;
            yaw = -side * ROUTE_ANGLE;
        }
        // Handoffs take place inside opaque loading/dispatch housings, below deck.
        let base = .82;
        if (p < .035) base = mix(-.75, .82, smooth(0, .035, p));
        if (p >= .94) base = mix(.82, -.75, smooth(.952, .982, p));
        out.phase = p; out.lap = lap; out.serial = serial; out.side = side;
        out.x = x; out.z = z; out.yaw = yaw; out.base = base;
        out.label = p >= .585;
        out.stage = p < .14 ? 0 : p < .25 ? 1 : p < .36 ? 2 : p < .47 ? 3 :
            p < .54 ? 4 : p < .64 ? 5 : p < .78 ? 6 : p < .94 ? 7 : p < .98 ? 8 : 9;
        return out;
    }
    function dispatchedAt(seconds) {
        let count = 0;
        for (let lane = 0; lane < 3; lane++) {
            count += Math.floor(seconds / RETAIL_PERIOD + lane / 3 + .06 + 1e-9) -
                Math.floor(RETAIL_START / RETAIL_PERIOD + lane / 3 + .06 + 1e-9);
        }
        return Math.max(0, count);
    }

    function makeWarehouse(T, canvas, lean) {
        const geometries = new Set(), materials = new Set(), textures = new Set();
        const scene = new T.Scene();
        let renderer;
        function geometry(g) { geometries.add(g); return g; }
        function material(m) { materials.add(m); return m; }
        function texture(t) { textures.add(t); return t; }
        function dispose() {
            scene.traverse(object => { if (object.isInstancedMesh) object.dispose(); });
            for (const collection of [geometries, materials, textures]) {
                for (const resource of collection) resource.dispose();
                collection.clear();
            }
            scene.clear();
            if (renderer) renderer.dispose();
        }
        try {
            renderer = new T.WebGLRenderer({ canvas, alpha: true, antialias: !lean, powerPreference: 'default' });
            renderer.setClearColor(0x000000, 0);
            renderer.outputColorSpace = T.SRGBColorSpace;
            renderer.toneMapping = T.ACESFilmicToneMapping;
            renderer.toneMappingExposure = 1.07;
            renderer.localClippingEnabled = true;
            let shaderFailed = false;
            renderer.debug.onShaderError = () => { shaderFailed = true; };
            const camera = new T.OrthographicCamera(-6, 6, 3.5, -3.5, .1, 60);
            const target = new T.Vector3(0, 1, -.05);
            camera.position.set(4.6, 9, 12.8); camera.lookAt(target);
            const halfPi = Math.PI / 2;
            const metal = (color, metalness, roughness) => material(new T.MeshStandardMaterial({ color, metalness, roughness }));
            const unlit = color => material(new T.MeshBasicMaterial({ color, toneMapped: false }));
            const graphite = metal(0x2d3735, .58, .38);
            const chassis = metal(0x65736e, .62, .32);
            const dark = metal(0x142321, .30, .50);
            const rubber = metal(0x111c1a, .05, .78);
            const alloy = metal(0xadbdb4, .76, .27);
            const bolts = metal(0x758e83, .78, .28);
            const shell = metal(0xa1aaa5, .62, .32);
            const green = unlit(0x07d6a0), dimGreen = unlit(0x246b52), blue = unlit(0x72c5ef);
            const cream = unlit(0xc6e4d7);
            scene.add(new T.HemisphereLight(0xf0fff2, 0x536e61, 1.55));
            const key = new T.DirectionalLight(0xffefd7, 3.15); key.position.set(-3, 8, 6);
            const rim = new T.DirectionalLight(0xa8dded, 2.15); rim.position.set(3, 5, -4);
            scene.add(key, rim);
            const cube = geometry(new T.BoxGeometry(1, 1, 1));
            const drum = geometry(new T.CylinderGeometry(1, 1, 1, lean ? 20 : 32));
            const quad = geometry(new T.PlaneGeometry(1, 1));
            const panels = new Map();
            function panel(w, h, d, radius) {
                const id = [w, h, d, radius].join('/');
                if (panels.has(id)) return panels.get(id);
                const bevel = Math.min(radius * .42, h * .23, w * .12, d * .12);
                const x = w / 2 - bevel, z = d / 2 - bevel;
                const r = Math.min(radius - bevel, x * .85, z * .85);
                const shape = new T.Shape();
                shape.moveTo(-x + r, -z); shape.lineTo(x - r, -z);
                shape.quadraticCurveTo(x, -z, x, -z + r); shape.lineTo(x, z - r);
                shape.quadraticCurveTo(x, z, x - r, z); shape.lineTo(-x + r, z);
                shape.quadraticCurveTo(-x, z, -x, z - r); shape.lineTo(-x, -z + r);
                shape.quadraticCurveTo(-x, -z, -x + r, -z); shape.closePath();
                const g = geometry(new T.ExtrudeGeometry(shape, {
                    depth: h - 2 * bevel, bevelEnabled: true, bevelSize: bevel, bevelThickness: bevel,
                    bevelSegments: lean ? 1 : 2, curveSegments: 3, steps: 1
                }));
                g.rotateX(-halfPi).translate(0, -h / 2 + bevel, 0);
                panels.set(id, g); return g;
            }
            const fixture = new T.Object3D(), normalMatrix = new T.Matrix3();
            const vertex = new T.Vector3(), normal = new T.Vector3();
            // Bake static details by material; hundreds of fasteners do not add draw calls.
            function part(batch, g, m, x, y, z, sx = 1, sy = 1, sz = 1, rx = 0, ry = 0, rz = 0) {
                let data = batch.get(m);
                if (!data) { data = { positions: [], normals: [], uvs: [] }; batch.set(m, data); }
                fixture.position.set(x, y, z); fixture.rotation.set(rx, ry, rz); fixture.scale.set(sx, sy, sz);
                fixture.updateMatrix(); normalMatrix.getNormalMatrix(fixture.matrix);
                const { position, normal: normals, uv } = g.attributes;
                const count = g.index ? g.index.count : position.count;
                for (let i = 0; i < count; i++) {
                    const j = g.index ? g.index.getX(i) : i;
                    vertex.fromBufferAttribute(position, j).applyMatrix4(fixture.matrix);
                    normal.fromBufferAttribute(normals, j).applyNormalMatrix(normalMatrix);
                    data.positions.push(vertex.x, vertex.y, vertex.z);
                    data.normals.push(normal.x, normal.y, normal.z);
                    data.uvs.push(uv.getX(j), uv.getY(j));
                }
            }
            function bakedGeometry(data) {
                const g = geometry(new T.BufferGeometry());
                g.setAttribute('position', new T.Float32BufferAttribute(data.positions, 3));
                g.setAttribute('normal', new T.Float32BufferAttribute(data.normals, 3));
                g.setAttribute('uv', new T.Float32BufferAttribute(data.uvs, 2));
                g.computeBoundingSphere(); return g;
            }
            function bake(batch, parent) {
                for (const [m, data] of batch) parent.add(new T.Mesh(bakedGeometry(data), m));
                batch.clear();
            }
            const body = new Map();
            function block(m, x, y, z, w, h, d, bevel = 0) {
                if (bevel) part(body, panel(w, h, d, bevel), m, x, y, z);
                else part(body, cube, m, x, y, z, w, h, d);
            }
            function cylinder(m, x, y, z, r, h) { part(body, drum, m, x, y, z, r, h, r); }
            function mesh(parent, g, m, x = 0, y = 0, z = 0, sx = 1, sy = 1, sz = 1, rx = 0, ry = 0, rz = 0) {
                const object = new T.Mesh(g, m);
                object.position.set(x, y, z); object.scale.set(sx, sy, sz); object.rotation.set(rx, ry, rz);
                parent.add(object); return object;
            }
            function inkMap(w, h, draw) {
                const paper = document.createElement('canvas'); paper.width = w; paper.height = h;
                const ctx = paper.getContext('2d');
                if (!ctx) throw new Error('Canvas texture unavailable');
                draw(ctx, w, h);
                const map = texture(new T.CanvasTexture(paper));
                map.colorSpace = T.SRGBColorSpace;
                map.anisotropy = Math.min(4, renderer.capabilities.getMaxAnisotropy());
                return map;
            }
            const environment = inkMap(512, 256, (ctx, w, h) => {
                const gradient = ctx.createLinearGradient(0, 0, 0, h);
                gradient.addColorStop(0, '#d0d9d3'); gradient.addColorStop(.44, '#58615b'); gradient.addColorStop(1, '#161d1a');
                ctx.fillStyle = gradient; ctx.fillRect(0, 0, w, h);
                for (const x of [70, 285, 435]) {
                    const strip = ctx.createLinearGradient(x - 20, 0, x + 20, 0);
                    strip.addColorStop(0, '#6e887a'); strip.addColorStop(.5, '#f4ffed'); strip.addColorStop(1, '#6e887a');
                    ctx.fillStyle = strip; ctx.fillRect(x - 20, 20, 40, 145);
                }
            });
            environment.mapping = T.EquirectangularReflectionMapping; scene.environment = environment;
            const shadowMap = inkMap(128, 128, (ctx, w, h) => {
                const glow = ctx.createRadialGradient(w / 2, h / 2, 8, w / 2, h / 2, w / 2);
                glow.addColorStop(0, '#000b'); glow.addColorStop(.42, '#0007'); glow.addColorStop(1, '#0000');
                ctx.fillStyle = glow; ctx.fillRect(0, 0, w, h);
            });
            const shadowMaterial = material(new T.MeshBasicMaterial({ map: shadowMap, transparent: true, depthWrite: false, toneMapped: false }));
            mesh(scene, quad, shadowMaterial, 0, -.075, .1, 12.2, 7.5, 1, -halfPi);
            block(dark, 0, .12, .03, 9.85, .30, 5.28, .30);
            block(graphite, 0, .29, .03, 9.70, .09, 5.13, .25);
            block(dimGreen, 0, .105, 2.67, 8.6, .025, .014);
            block(green, -3.65, .105, 2.68, .65, .025, .014);
            // Recesses, perimeter screws and a subtle front identification plate.
            for (const x of [-4.4, -2.2, 0, 2.2, 4.4]) {
                for (const z of [-2.25, 2.30]) cylinder(bolts, x, .343, z, .035, .017);
            }
            for (let i = 0; i < 12; i++) block(rubber, -1.0 + i * .16, .15, 2.68, .055, .075, .008);
            const beltMap = inkMap(256, 64, (ctx, w, h) => {
                ctx.fillStyle = '#20332b'; ctx.fillRect(0, 0, w, h);
                for (let x = 0; x < w; x += 16) {
                    ctx.fillStyle = '#405347'; ctx.fillRect(x, 0, 1, h);
                    ctx.fillStyle = '#15231b'; ctx.fillRect(x + 2, 0, 2, h);
                }
                ctx.fillStyle = '#53725f'; ctx.fillRect(0, 3, w, 1); ctx.fillRect(0, h - 4, w, 1);
            });
            beltMap.wrapS = beltMap.wrapT = T.RepeatWrapping;
            const beltMaterial = material(new T.MeshStandardMaterial({ map: beltMap, roughness: .86, metalness: .12 }));
            function belt(x1, z1, x2, z2, railStart = 0) {
                const dx = x2 - x1, dz = z2 - z1, len = Math.hypot(dx, dz);
                const ux = dx / len, uz = dz / len, yaw = -Math.atan2(dz, dx);
                const cx = (x1 + x2) / 2, cz = (z1 + z2) / 2;
                part(body, panel(len, .16, .83, .045), chassis, cx, .695, cz, 1, 1, 1, 0, yaw);
                part(body, cube, rubber, cx, .777, cz, len, .035, .65, 0, yaw);
                const surface = geometry(new T.PlaneGeometry(len, .65));
                const uv = surface.attributes.uv;
                for (let i = 0; i < uv.count; i++) uv.setX(i, uv.getX(i) * len / 1.5);
                part(body, surface, beltMaterial, cx, .806, cz, 1, 1, 1, -halfPi, 0, yaw);
                const start = Math.max(.1, railStart);
                const railLen = len - start;
                for (const side of [-1, 1]) {
                    const rx = x1 + ux * (start + railLen / 2) - uz * side * .405;
                    const rz = z1 + uz * (start + railLen / 2) + ux * side * .405;
                    part(body, panel(railLen, .09, .055, .018), alloy, rx, .885, rz, 1, 1, 1, 0, yaw);
                    if (side > 0) part(body, cube, dimGreen, rx, .665, rz + .008, railLen, .018, .025, 0, yaw);
                    for (let t = start + .12; t < len; t += .52) {
                        part(body, cube, bolts, x1 + ux * t - uz * side * .39, .811, z1 + uz * t + ux * side * .39, .04, .15, .045, 0, yaw);
                    }
                }
                for (const t of [.18, len - .22]) {
                    for (const side of [-1, 1]) {
                        const x = x1 + ux * t - uz * side * .29, z = z1 + uz * t + ux * side * .29;
                        part(body, cube, dark, x, .49, z, .10, .35, .12, 0, yaw);
                        part(body, panel(.23, .045, .25, .025), bolts, x, .35, z);
                    }
                }
                for (let t = .08; t < len; t += .28) {
                    const x = x1 + ux * t, z = z1 + uz * t;
                    part(body, drum, alloy, x, .745, z, .055, .88, .055, halfPi, 0, -yaw);
                }
                part(body, drum, dark, x1 + ux * .3 - uz * .58, .66, z1 + uz * .3 + ux * .58, .13, .23, .13, halfPi, 0, -yaw);
            }
            belt(-4.65, 0, .32, 0);
            for (const side of [-1, 1]) {
                const distance = Math.hypot(3.15, 1.6);
                belt(.95 + .54 * 3.15 / distance, side * .54 * 1.6 / distance, 4.45, side * 1.78, .25);
            }
            // Two open-front stock racks establish inventory depth without hiding the line.
            for (const x of [-4.25, -2.95]) {
                for (const edge of [-.49, .49]) {
                    block(chassis, x + edge, 1.17, -1.77, .075, 1.61, .075, .012);
                    block(chassis, x + edge, 1.17, -1.13, .075, 1.61, .075, .012);
                }
                for (const y of [.63, 1.28, 1.92]) {
                    block(alloy, x, y, -1.46, 1.11, .055, .82, .015);
                    block(dark, x, y + .02, -1.46, 1.03, .02, .73);
                }
                for (const y of [.65, 1.30]) for (const offset of [-.26, .26]) {
                    block(shell, x + offset, y + .20, -1.45, .39, .38, .50, .025);
                    block(dimGreen, x + offset, y + .21, -1.193, .19, .065, .008);
                }
            }
            // Opaque intake / dispatch hoods conceal the loop's below-deck handoff.
            function hood(x, z, yaw, tint, intake = false) {
                const group = new T.Group(); group.position.set(x, 0, z); group.rotation.y = yaw; scene.add(group);
                const b = new Map();
                part(b, panel(1.05, .13, 1.04, .07), graphite, 0, 1.78, 0);
                for (const side of [-1, 1]) {
                    part(b, panel(1.05, 1.35, .105, .035), chassis, 0, 1.06, side * .48);
                    part(b, cube, tint, intake ? .52 : -.52, 1.58, side * .47, .018, .18, .047);
                }
                const back = intake ? -.47 : .47;
                part(b, panel(.10, 1.35, 1.04, .03), dark, back, 1.06, 0);
                part(b, cube, tint, intake ? .53 : -.53, 1.75, 0, .015, .035, .91);
                for (let i = 0; i < 5; i++) part(b, cube, rubber, 0, 1.851, -.27 + i * .135, .55, .01, .048);
                bake(b, group); return group;
            }
            hood(-4.35, 0, 0, green, true);
            hood(4.1, -1.6, ROUTE_ANGLE, blue);
            hood(4.1, 1.6, -ROUTE_ANGLE, green);

            function sign(text, x, y, z, width, tint = '#9fc1b1', sub = '') {
                const map = inkMap(384, 144, (ctx, w, h) => {
                    ctx.fillStyle = '#11231d'; ctx.fillRect(0, 0, w, h);
                    ctx.fillStyle = tint; ctx.fillRect(15, 20, 5, h - 40);
                    ctx.font = '600 35px sans-serif'; ctx.textBaseline = 'middle'; ctx.fillText(text, 38, sub ? 54 : 73);
                    if (sub) { ctx.font = '22px sans-serif'; ctx.fillStyle = '#8ca69a'; ctx.fillText(sub, 38, 101); }
                });
                block(graphite, x, y, z - .06, width + .09, .54, .115, .035);
                mesh(scene, quad, material(new T.MeshBasicMaterial({ map, toneMapped: false })), x, y, z + .003, width, .46);
            }
            sign('CATALOG', -3.08, 2.19, -1.11, 1.35, '#a8dfc2', 'SKU / VERIFIED');
            sign('WFS', 3.64, 2.11, -1.38, 1.0, '#88cff3', 'FULFILLMENT');
            sign('SELLER', 3.94, 2.11, 1.87, 1.05, '#76e6bb', 'DISPATCH');
            // Catalog vision camera points down at the first dwell station.
            block(graphite, -3.0, 1.29, -.66, .12, 1.10, .12, .02);
            block(chassis, -3.0, 1.83, -.31, .14, .11, .79, .025);
            block(shell, -3.0, 1.76, .03, .30, .19, .28, .035);
            cylinder(rubber, -3.0, 1.64, .03, .095, .07);
            cylinder(dimGreen, -3.0, 1.60, .03, .065, .008);
            // Inventory portal with a moving vertical laser sheet.
            for (const z of [-.58, .58]) {
                block(graphite, -1.95, 1.32, z, .27, 1.15, .18, .045);
                block(alloy, -1.95, 1.30, z > 0 ? .477 : -.477, .16, .96, .024, .009);
            }
            block(chassis, -1.95, 1.92, 0, .40, .18, 1.40, .06);
            block(green, -1.732, 1.925, 0, .015, .036, .78);
            const scanMaterial = material(new T.MeshBasicMaterial({ color: 0x07d6a0, transparent: true, opacity: .09, depthWrite: false, side: T.DoubleSide }));
            const laser = mesh(scene, quad, scanMaterial, -1.95, 1.34, 0, 1.0, .98, 1, 0, halfPi);
            const laserEdge = mesh(scene, cube, green, -1.95, 1.35, .42, .02, .97, .02);
            // Pricing terminal and order signal; each has a real phase-controlled indicator.
            block(chassis, -.9, .96, -1.36, .10, 1.21, .10, .015);
            sign('SMART PRICE', -.90, 1.76, -1.28, 1.42, '#97ebc6', 'RULES / OPTIMIZED');
            const bars = new T.InstancedMesh(cube, green, 5); bars.instanceMatrix.setUsage(T.DynamicDrawUsage);
            bars.frustumCulled = false; scene.add(bars);
            const pulse = mesh(scene, cube, green, -.95, 1.42, -.51, .09, .09, .09);
            block(dark, -.76, .86, -.53, .49, .07, .10, .02);
            // Label applicator: chrome guide rods, actuator, platen and a paper feed.
            for (const z of [-.52, .52]) {
                block(chassis, -.15, 1.42, z, .14, 1.26, .14, .025);
                cylinder(alloy, -.15, 1.68, z, .033, .84);
            }
            block(shell, -.15, 2.18, 0, .61, .18, 1.26, .055);
            cylinder(dark, -.15, 2.35, 0, .15, .20);
            cylinder(alloy, -.15, 2.04, 0, .046, .20);
            const press = new T.Group(); scene.add(press); press.position.set(-.15, 1.90, 0);
            const pressBatch = new Map();
            part(pressBatch, panel(.48, .095, .40, .027), graphite, 0, 0, 0);
            part(pressBatch, cube, rubber, 0, -.057, 0, .41, .025, .34);
            part(pressBatch, drum, alloy, 0, .15, 0, .041, .28, .041);
            part(pressBatch, cube, green, .242, .012, 0, .009, .023, .28);
            bake(pressBatch, press);
            part(body, drum, alloy, -.15, 1.82, -.80, .18, .23, .18, halfPi);
            part(body, drum, cream, -.15, 1.82, -.80, .145, .255, .145, halfPi);
            block(cream, -.15, 1.70, -.62, .24, .018, .24);
            // A physical rotary table holds, turns, and releases one carton at a time.
            cylinder(dark, .95, .56, 0, .57, .44);
            cylinder(chassis, .95, .765, 0, .68, .10);
            const sorter = new T.Group(); sorter.position.set(.95, .811, 0); scene.add(sorter);
            const sorterBatch = new Map();
            part(sorterBatch, drum, dark, 0, -.025, 0, .65, .055, .65);
            for (let i = -3; i <= 3; i++) {
                part(sorterBatch, drum, alloy, i * .155, -.018, 0, .029, .86, .029, halfPi);
            }
            for (const z of [-.49, .49]) part(sorterBatch, panel(.76, .065, .035, .01), dimGreen, 0, .055, z);
            bake(sorterBatch, sorter);
            const gate = mesh(scene, cube, green, .95, .36, .62, .36, .025, .018);
            // Soft contact patches, baked into one transparent mesh.
            for (const x of [-4.35, -3, -1.95, -.15, .95, 4.1]) {
                part(body, quad, shadowMaterial, x, .345, x === 4.1 ? 1.6 : 0, 1.6, 1.6, 1, -halfPi);
            }
            part(body, quad, shadowMaterial, 4.1, .345, -1.6, 1.6, 1.6, 1, -halfPi);
            bake(body, scene);

            // Kraft, tape, corrugation and barcodes are all generated locally, with no model downloads.
            const cutoff = new T.Plane(new T.Vector3(0, 1, 0), -.34);
            const kraftMap = inkMap(128, 128, (ctx, w, h) => {
                ctx.fillStyle = '#a77a48'; ctx.fillRect(0, 0, w, h);
                let seed = 6839;
                for (let i = 0; i < 3500; i++) {
                    seed = (seed * 16807) % 2147483647; const x = seed % w;
                    seed = (seed * 16807) % 2147483647; const y = seed % h;
                    ctx.fillStyle = i % 2 ? '#caa36a55' : '#684e2833'; ctx.fillRect(x, y, 1 + i % 3, 1);
                }
                ctx.fillStyle = '#5d4a3038'; ctx.fillRect(0, h / 2, w, 1);
            });
            const kraft = material(new T.MeshStandardMaterial({ map: kraftMap, bumpMap: kraftMap, bumpScale: .007, roughness: .91, metalness: 0, clippingPlanes: [cutoff] }));
            const tape = material(new T.MeshStandardMaterial({ color: 0xd9b47b, metalness: .05, roughness: .34, clippingPlanes: [cutoff] }));
            const seam = material(new T.MeshStandardMaterial({ color: 0x795834, roughness: .9, clippingPlanes: [cutoff] }));
            function barcodeMap(shipping) {
                return inkMap(256, 160, (ctx, w, h) => {
                    ctx.fillStyle = '#eee9d6'; ctx.fillRect(0, 0, w, h);
                    ctx.fillStyle = '#26382e'; ctx.font = 'bold 20px sans-serif'; ctx.fillText(shipping ? 'DISPATCH' : 'SKU / 024', 15, 29);
                    ctx.font = '12px monospace'; ctx.fillText(shipping ? 'TRACKED' : 'CATALOG VERIFIED', 15, 49);
                    for (let i = 0, x = 16; x < 236; i++) { const b = 1 + (i * 7 % 4); ctx.fillRect(x, 66, b, 53); x += b + 1 + i % 3; }
                    ctx.font = '14px monospace'; ctx.fillText('0 024 128 000', 15, 144);
                });
            }
            const sideLabel = material(new T.MeshBasicMaterial({ map: barcodeMap(false), toneMapped: false, clippingPlanes: [cutoff] }));
            const shippingLabel = material(new T.MeshBasicMaterial({ map: barcodeMap(true), toneMapped: false, clippingPlanes: [cutoff] }));
            const packageBatch = new Map();
            part(packageBatch, panel(.68, .54, .56, .035), kraft, 0, .27, 0);
            part(packageBatch, cube, seam, 0, .542, 0, .64, .002, .008);
            part(packageBatch, cube, tape, 0, .545, 0, .115, .006, .54);
            for (const z of [-.282, .282]) part(packageBatch, cube, tape, 0, .39, z, .115, .29, .005);
            part(packageBatch, quad, sideLabel, -.17, .25, .283, .22, .145);
            const packageParts = [];
            for (const [m, data] of packageBatch) {
                const instance = new T.InstancedMesh(bakedGeometry(data), m, 3);
                instance.instanceMatrix.setUsage(T.DynamicDrawUsage); instance.frustumCulled = false;
                scene.add(instance); packageParts.push(instance);
            }
            packageBatch.clear();
            const labels = new T.InstancedMesh(geometry(new T.PlaneGeometry(.30, .21)), shippingLabel, 3);
            labels.instanceMatrix.setUsage(T.DynamicDrawUsage); labels.frustumCulled = false; scene.add(labels);
            const contact = new T.InstancedMesh(quad, shadowMaterial, 3);
            contact.instanceMatrix.setUsage(T.DynamicDrawUsage); contact.frustumCulled = false; scene.add(contact);
            const samples = [{}, {}, {}];
            const stages = ['Product intake', 'Catalog validation', 'Inventory scanning', 'Pricing update', 'Order processing', 'Applying label', 'Sorting carton', 'Routing carton', 'Shipment confirmed', 'Next carton queued'];
            const workflow = {
                stage: '', carton: '', route: '', shipped: 0,
                listing: { value: '', progress: 0, active: false },
                stock: { value: '', progress: 0, active: false },
                price: { value: '', progress: 0, active: false },
                fulfillment: { value: '', progress: 0, active: false }
            };
            let lastHudKey = '';
            const axes = new T.Object3D();
            const matrix = new T.Matrix4();
            let pressDepth = 0, scan = 0, turn = 0;
            function update(seconds) {
                let labelPhase = -1, sortPhase = -1, sortingSide = -1, pricing = 0, order = false;
                scan = 0;
                for (let i = 0; i < samples.length; i++) {
                    const s = parcelAt(seconds, i, samples[i]);
                    fixture.position.set(s.x, s.base, s.z); fixture.rotation.set(0, s.yaw, 0); fixture.scale.set(1, 1, 1); fixture.updateMatrix();
                    for (const instance of packageParts) instance.setMatrixAt(i, fixture.matrix);
                    axes.position.set(.035, .551, -.02); axes.rotation.set(-halfPi, 0, 0);
                    axes.scale.set(s.label ? 1 : 0, s.label ? 1 : 0, 1); axes.updateMatrix();
                    matrix.multiplyMatrices(fixture.matrix, axes.matrix); labels.setMatrixAt(i, matrix);
                    axes.position.set(s.x, .814, s.z); axes.rotation.set(-halfPi, 0, s.yaw);
                    const shadowSize = s.base > .72 && s.phase < .952 ? 1 : 0;
                    axes.scale.set(.95 * shadowSize, .82 * shadowSize, 1); axes.updateMatrix(); contact.setMatrixAt(i, axes.matrix);
                    if (s.phase >= .54 && s.phase < .64) labelPhase = s.phase;
                    if (s.phase >= .72 && s.phase < .90) { sortPhase = s.phase; sortingSide = s.side; }
                    scan = Math.max(scan, 1 - Math.min(1, Math.abs(s.x + 1.95) / .40));
                    if (s.phase > .36 && s.phase < .49) pricing = 1;
                    if (s.stage === 4) { order = true; pulse.position.x = mix(-.95, -.15, smooth(.47, .54, s.phase)); }
                }
                for (const instance of packageParts) instance.instanceMatrix.needsUpdate = true;
                labels.instanceMatrix.needsUpdate = true; contact.instanceMatrix.needsUpdate = true;
                // The label sits fully under the platen; its surface is contacted before retraction.
                pressDepth = labelPhase < 0 ? 0 : smooth(.545, .568, labelPhase) * (1 - smooth(.604, .63, labelPhase));
                press.position.y = 1.90 - .4595 * pressDepth;
                turn = sortPhase < 0 ? 0 : -sortingSide * ROUTE_ANGLE * smooth(.72, .78, sortPhase) * (1 - smooth(.852, .898, sortPhase));
                sorter.rotation.y = turn;
                gate.material = sortingSide < 0 && sortPhase >= 0 ? blue : green;
                scanMaterial.opacity = .035 + scan * .17;
                laser.position.x = -1.95 + Math.sin(seconds * 4.6) * .20 * scan;
                laserEdge.position.x = laser.position.x;
                laserEdge.scale.y = scan ? .97 : .25;
                pulse.visible = order;
                beltMap.offset.x = -(seconds * .29) % 1;
                for (let i = 0; i < 5; i++) {
                    const h = .06 + (pricing ? .12 : .04) * (.5 + .5 * Math.sin(seconds * 2 + i * .9));
                    axes.position.set(-1.42 + i * .20, 1.39 + h / 2, -1.21); axes.rotation.set(0, 0, 0); axes.scale.set(.10, h, .012);
                    axes.updateMatrix(); bars.setMatrixAt(i, axes.matrix);
                }
                bars.instanceMatrix.needsUpdate = true;
                const s = samples[0];
                const shipped = dispatchedAt(seconds);
                const hudKey = s.serial + '/' + s.stage + '/' + shipped + '/' + (s.phase >= .19) + '/' + (s.phase >= .36);
                if (lastHudKey !== hudKey) {
                    lastHudKey = hudKey;
                    workflow.stage = stages[s.stage];
                    workflow.carton = 'Tracking #' + String(s.serial + 1).padStart(3, '0') + ' · demo';
                    workflow.route = (s.side < 0 ? 'WFS' : 'Seller') + (s.stage === 8 ? ' · dispatched' : ' · fulfillment');
                    workflow.shipped = shipped;
                    workflow.listing.value = s.phase < .14 ? 'SKU received' : s.phase < .19 ? 'Validating…' : (96 + s.serial % 3) + ' / 100';
                    workflow.stock.value = s.phase < .25 ? 'Awaiting scan' : s.phase < .36 ? 'Scanning SKU…' : (128 - shipped % 16) + ' units synced';
                    workflow.price.value = s.phase < .36 ? 'Rules ready' : s.phase < .47 ? 'Optimizing…' : '$' + (18.90 + .15 * (s.serial % 3)).toFixed(2);
                    workflow.fulfillment.value = shipped + ' shipped';
                }
                workflow.listing.progress = smooth(.14, .19, s.phase);
                workflow.stock.progress = smooth(.25, .36, s.phase);
                workflow.price.progress = smooth(.36, .47, s.phase);
                workflow.fulfillment.progress = smooth(.47, .94, s.phase);
                workflow.listing.active = s.stage <= 1; workflow.stock.active = s.stage === 2;
                workflow.price.active = s.stage === 3; workflow.fulfillment.active = s.stage >= 4 && s.stage <= 8;
            }
            const corner = new T.Vector3();
            function fit(width, height, pixelRatio) {
                renderer.setPixelRatio(pixelRatio); renderer.setSize(width, height, false);
                camera.position.set(4.6, 9, 12.8); camera.lookAt(target); camera.updateMatrixWorld();
                let minX = Infinity, maxX = -Infinity, minY = Infinity, maxY = -Infinity;
                // Include machine extremities and a margin for bounded camera parallax.
                for (const x of [-5.03, 5.03]) for (const y of [-.1, 2.50]) for (const z of [-2.68, 2.72]) {
                    corner.set(x, y, z).applyMatrix4(camera.matrixWorldInverse);
                    minX = Math.min(minX, corner.x); maxX = Math.max(maxX, corner.x);
                    minY = Math.min(minY, corner.y); maxY = Math.max(maxY, corner.y);
                }
                const aspect = width / height;
                const halfH = Math.max((maxY - minY) / 2 + .17, ((maxX - minX) / 2 + .18) / aspect);
                const halfW = halfH * aspect, cx = (minX + maxX) / 2, cy = (minY + maxY) / 2;
                camera.left = cx - halfW; camera.right = cx + halfW;
                camera.bottom = cy - halfH; camera.top = cy + halfH; camera.updateProjectionMatrix();
            }
            function draw(seconds, pointerX, pointerY) {
                update(seconds);
                camera.position.set(4.6 + pointerX * .24, 9 - pointerY * .16, 12.8);
                camera.lookAt(target); renderer.render(scene, camera);
                if (shaderFailed) throw new Error('Warehouse shader unavailable');
            }
            return { draw, fit, dispose, workflow, samples, camera, scene, renderer, press, sorter, labels,
                lost: () => renderer.getContext().isContextLost() };
        } catch (error) { dispose(); throw error; }
    }

    function startRetailHero() {
        const host = document.querySelector('.wm-hero__visual');
        const root = host && host.querySelector('.wr-hub');
        if (!root || root.dataset.initialized) return;
        root.dataset.initialized = 'true';
        const stage = root.querySelector('.wr-stage');
        const canvas = stage.querySelector('canvas');
        const button = root.querySelector('.wr-motion');
        const photo = stage.querySelector('img');
        const stageLabel = root.querySelector('[data-stage]');
        const cartonLabel = root.querySelector('[data-carton]');
        const routeLabel = root.querySelector('[data-route]');
        const chart = root.querySelector('.wr-chart polyline');
        const motion = matchMedia('(prefers-reduced-motion: reduce)');
        const finePointer = matchMedia('(hover: hover) and (pointer: fine)');
        const compact = matchMedia('(max-width: 576px)');
        const lean = !!navigator.connection?.saveData || (navigator.hardwareConcurrency || 8) <= 4 ||
            (navigator.deviceMemory || 8) <= 4 || compact.matches;
        const events = new AbortController(), cleanup = [];
        const eventOptions = { signal: events.signal };
        const modules = Array.from(root.querySelectorAll('[data-module]')).map(element => ({
            element, name: element.dataset.module, meter: element.querySelector('.wr-meter i'),
            value: element.querySelector('[data-listing], [data-stock], [data-price], [data-shipped]'),
            previous: '', progress: -1, active: null
        }));
        let engine = null, library = null, loading = false, failed = false, destroyed = false;
        let contextLost = false, pageActive = true, nearby = false, inView = false, manualPause = null;
        let frame = 0, previous = 0, elapsed = RETAIL_START, dirty = true;
        let width = 0, height = 0, pixelRatio = 0, pixelCap = lean ? 1.25 : 1.6;
        let frameInterval = 1000 / (lean ? 30 : 60), nextHudUpdate = 0;
        let sampledFrames = 0, sampleDuration = 0, qualityTier = lean ? 1 : 0;
        let targetX = 0, targetY = 0, pointerX = 0, pointerY = 0;
        let nearObserver, viewObserver, resizeObserver, chartCount = 0;
        const history = new Array(12).fill(0);
        const playing = () => manualPause === null ? !motion.matches : !manualPause;
        const visible = () => inView && pageActive && !document.hidden && !contextLost;
        function setText(element, value) { if (element.textContent !== value) element.textContent = value; }
        function listenMedia(query, handler) {
            if (query.addEventListener) query.addEventListener('change', handler, eventOptions);
            else { query.addListener(handler); cleanup.push(() => query.removeListener(handler)); }
        }
        function stop() {
            cancelAnimationFrame(frame); frame = 0; previous = 0;
            root.removeAttribute('data-running');
        }
        function refreshState() {
            if (destroyed || failed) return;
            const paused = !playing();
            setText(button, paused ? 'Play' : 'Pause');
            button.setAttribute('aria-label', paused ? 'Play animation' : 'Pause animation');
            button.title = paused ? 'Play animation' : 'Pause animation';
            if (!engine || !visible()) { stop(); return; }
            root.toggleAttribute('data-running', !paused);
            if (!frame && (dirty || !paused)) frame = requestAnimationFrame(draw);
        }
        function disconnect() {
            events.abort(); nearObserver?.disconnect(); viewObserver?.disconnect(); resizeObserver?.disconnect();
            for (const fn of cleanup) fn(); cleanup.length = 0;
        }
        function release() { if (engine) { engine.dispose(); engine = null; } }
        function showOriginal() {
            failed = true; stop(); root.removeAttribute('data-ready'); photo.removeAttribute('aria-hidden');
            setText(stageLabel, 'Retail workflow'); setText(cartonLabel, 'Illustrative preview');
            setText(routeLabel, 'WFS / Seller fulfillment');
            release(); disconnect();
        }
        function resize() {
            if (!engine || destroyed || failed || contextLost) return;
            // Layout is measured only on resize/lifecycle events, never inside the drawing loop.
            const w = Math.round(stage.clientWidth), h = Math.round(stage.clientHeight);
            const dpr = Math.min(window.devicePixelRatio || 1, pixelCap, compact.matches ? 1.25 : 1.6);
            if (w < 1 || h < 1 || (w === width && h === height && dpr === pixelRatio)) return;
            width = w; height = h; pixelRatio = dpr;
            try { engine.fit(width, height, pixelRatio); dirty = true; refreshState(); }
            catch (_) { showOriginal(); }
        }
        function updateHud() {
            const flow = engine.workflow;
            setText(stageLabel, flow.stage); setText(cartonLabel, flow.carton); setText(routeLabel, flow.route);
            for (const item of modules) {
                const state = flow[item.name];
                if (item.previous !== state.value) { setText(item.value, state.value); item.previous = state.value; }
                if (item.active !== state.active) { item.element.classList.toggle('wr-on', state.active); item.active = state.active; }
                const progress = Math.round(state.progress * 100) / 100;
                if (item.progress !== progress) {
                    item.meter.style.transform = 'scaleX(' + progress + ')'; item.progress = progress;
                }
            }
            // Only a completed dispatch creates a new point. This is a demo total, not sales revenue.
            if (chartCount !== flow.shipped) {
                chartCount = flow.shipped; history.shift(); history.push(chartCount);
                const low = history[0], span = Math.max(5, chartCount - low);
                let points = '';
                for (let i = 0; i < history.length; i++) {
                    points += (i ? ' ' : '') + (1 + i * 58 / 11).toFixed(1) + ',' +
                        (15 - (history[i] - low) * 12 / span).toFixed(1);
                }
                chart.setAttribute('points', points);
            }
        }
        // This is the component's only animation scheduler. No second GSAP/interval timeline.
        function draw(stamp) {
            frame = 0;
            if (!engine || destroyed || failed || !visible()) { stop(); return; }
            if (!root.isConnected) { destroy(); return; }
            const delta = previous ? stamp - previous : 0;
            if (!dirty && frameInterval && delta < frameInterval - 1) { frame = requestAnimationFrame(draw); return; }
            const seconds = Math.min(delta / 1000, .12);
            if (playing()) elapsed += seconds;
            const ease = 1 - Math.exp(-seconds * 5.5);
            pointerX += (targetX - pointerX) * ease; pointerY += (targetY - pointerY) * ease;
            try {
                engine.draw(elapsed, pointerX, pointerY);
                if (engine.lost()) { stop(); return; }
                // Preserve the original image until a valid WebGL frame has actually rendered.
                if (!root.hasAttribute('data-ready')) {
                    root.setAttribute('data-ready', ''); photo.setAttribute('aria-hidden', 'true');
                }
                if (stamp >= nextHudUpdate || dirty) { updateHud(); nextHudUpdate = stamp + 100; }
                if (playing() && delta > 0 && qualityTier < 2) {
                    sampleDuration += Math.min(delta, 120); sampledFrames++;
                    if (sampledFrames >= 90) {
                        const average = sampleDuration / sampledFrames;
                        const pressured = qualityTier === 0 ? average > 29 : average > 52;
                        if (pressured) {
                            qualityTier++;
                            pixelCap = qualityTier === 1 ? 1.0 : .85;
                            frameInterval = 1000 / (qualityTier === 1 ? 30 : 24);
                            // Resolution changes use cached dimensions; no layout read in this path.
                            pixelRatio = Math.min(window.devicePixelRatio || 1, pixelCap);
                            engine.fit(width, height, pixelRatio);
                        }
                        sampledFrames = 0; sampleDuration = 0;
                    }
                }
            } catch (_) { showOriginal(); return; }
            previous = stamp; dirty = false;
            if (playing() && !frame) frame = requestAnimationFrame(draw);
        }
        async function initialize() {
            if (loading || engine || failed || destroyed || !nearby || document.hidden || !pageActive) return;
            loading = true;
            try {
                library ||= import('https://cdn.jsdelivr.net/npm/three@0.160.1/build/three.module.min.js');
                const THREE = await library;
                if (destroyed || failed || document.hidden || !pageActive || !nearby) return;
                engine = makeWarehouse(THREE, canvas, lean);
                resize();
                if (!failed && window.ResizeObserver) { resizeObserver = new ResizeObserver(resize); resizeObserver.observe(stage); }
                refreshState();
            } catch (_) { if (!destroyed) showOriginal(); }
            finally { loading = false; }
        }
        function resetPointer() { targetX = 0; targetY = 0; }
        function destroy() {
            destroyed = true; stop(); disconnect(); release(); root.removeAttribute('data-ready');
        }
        button.addEventListener('click', () => {
            manualPause = playing(); resetPointer(); dirty = true; previous = 0; refreshState();
        }, eventOptions);
        listenMedia(motion, () => {
            manualPause = null; resetPointer(); pointerX = 0; pointerY = 0;
            dirty = true; previous = 0; refreshState();
        });
        listenMedia(finePointer, resetPointer);
        listenMedia(compact, resize);
        stage.addEventListener('pointermove', event => {
            if (!finePointer.matches || motion.matches || !playing() || !engine || event.pointerType !== 'mouse') return;
            const rect = stage.getBoundingClientRect();
            targetX = Math.max(-1, Math.min(1, ((event.clientX - rect.left) / rect.width - .5) * 2));
            targetY = Math.max(-1, Math.min(1, ((event.clientY - rect.top) / rect.height - .5) * 2));
        }, { ...eventOptions, passive: true });
        stage.addEventListener('pointerleave', resetPointer, eventOptions);
        document.addEventListener('visibilitychange', () => {
            dirty = true;
            if (!document.hidden) { initialize(); resize(); }
            refreshState();
        }, eventOptions);
        window.addEventListener('resize', resize, { ...eventOptions, passive: true });
        canvas.addEventListener('webglcontextlost', event => {
            event.preventDefault(); contextLost = true; stop();
            root.removeAttribute('data-ready'); photo.removeAttribute('aria-hidden');
        }, eventOptions);
        canvas.addEventListener('webglcontextrestored', () => {
            contextLost = false; dirty = true; previous = 0; pixelRatio = 0;
            queueMicrotask(() => { if (!destroyed && !failed) { resize(); refreshState(); } });
        }, eventOptions);
        window.addEventListener('pagehide', event => {
            pageActive = false;
            if (event.persisted) stop(); else destroy();
        }, eventOptions);
        window.addEventListener('pageshow', () => {
            pageActive = true; dirty = true; initialize(); resize(); refreshState();
        }, eventOptions);
        if (window.IntersectionObserver) {
            nearObserver = new IntersectionObserver(entries => {
                nearby = entries[0].isIntersecting; if (nearby) initialize();
            }, { rootMargin: '220px 0px' });
            viewObserver = new IntersectionObserver(entries => {
                inView = entries[0].isIntersecting && entries[0].intersectionRatio > .015;
                dirty = true; refreshState();
            }, { threshold: [0, .015] });
            nearObserver.observe(stage); viewObserver.observe(stage);
        } else {
            function measureVisibility() {
                const bounds = stage.getBoundingClientRect();
                inView = bounds.bottom > 0 && bounds.top < innerHeight;
                nearby = bounds.bottom > -220 && bounds.top < innerHeight + 220;
                if (nearby) initialize(); dirty = true; refreshState();
            }
            window.addEventListener('scroll', measureVisibility, { ...eventOptions, passive: true });
            window.addEventListener('resize', measureVisibility, { ...eventOptions, passive: true });
            measureVisibility();
        }
        // The site's original GSAP entrance owns the parent. Only handle its absence.
        function revealWithoutGsap() {
            if (!window.gsap || !window.ScrollTrigger) { host.style.opacity = '1'; host.style.transform = 'none'; }
        }
        if (document.readyState === 'complete') revealWithoutGsap();
        else window.addEventListener('load', revealWithoutGsap, { once: true, signal: events.signal });
        refreshState();
    }
    startRetailHero();

})();
</script>

<?php include 'footer.php'; ?>