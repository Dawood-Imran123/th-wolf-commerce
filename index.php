<?php $wolfSeoPage = 'index.php';
include __DIR__ . '/header.php'; ?>

<style>
    /* ----- HERO (with fresh #07d6a0 background) ----- */
    .hero-pin {
        position: relative;
        height: 100vh;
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
        font-weight: 600;
        font-size: clamp(70px, 11vw, 26px);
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

    /* ----- RESPONSIVE ----- */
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

    @media (max-width: 480px) {
        nav {
            padding: 16px 5%;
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

        .nav-cta {
            padding: 8px 14px;
            font-size: 11.5px;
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

        .nav-cta {
            padding: 7px 12px;
            font-size: 11px;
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

    .market-eco {
        position: relative;
        width: 100%;
        padding: 60px 0 60px;
        background: var(--bg);
        overflow: hidden;
        isolation: isolate;
    }

    .market-eco__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
    }

    .market-eco__bg::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse 60% 55% at 50% 42%, rgba(7, 214, 160, 0.14), transparent 72%);
    }

    .market-eco__bg canvas {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        display: block;
        opacity: 0.9;
    }

    .market-eco__inner {
        position: relative;
        z-index: 2;
        max-width: 1280px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        gap: 200px;
    }

    /* ----- Heading (left) ----- */
    .market-eco__head {
        flex: 0 0 40%;
        max-width: 420px;
    }

    .market-eco__eyebrow {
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

    .market-eco__eyebrow::before,
    .market-eco__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .market-eco__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(32px, 4vw, 75px);
        line-height: 1.08;
        letter-spacing: -0.01em;
        color: var(--ink);
    }

    .market-eco__title span {
        color: var(--pink);
    }

    .market-eco__desc {
        margin-top: 20px;
        font-family: 'Poppins', sans-serif;
        font-size: clamp(14px, 1.05vw, 16px);
        line-height: 1.7;
        color: var(--muted);
    }

    /* ----- Stage (right) ----- */
    .market-eco__stage {
        flex: 1 1 60%;
        position: relative;
        width: 100%;
        max-width: 620px;
        aspect-ratio: 1 / 1;
        margin: 0 auto;
        perspective: 1400px;
    }

    .market-eco__orbit {
        position: absolute;
        inset: 0;
        transform-style: preserve-3d;
        --spin: 0deg;
        --tilt-x: 0deg;
        --tilt-y: 0deg;
        transform: rotateX(var(--tilt-x)) rotateY(var(--tilt-y));
        will-change: transform;
    }

    /* connection rays from core to each card slot */
    .market-ray {
        position: absolute;
        top: 50%;
        left: 50%;
        height: 1px;
        width: var(--radius, 280px);
        transform-origin: 0% 50%;
        transform: rotate(calc(var(--angle) + var(--spin)));
        background: linear-gradient(90deg, rgba(7, 214, 160, 0.55), rgba(7, 214, 160, 0));
        opacity: 0.45;
    }

    .market-ray::after {
        content: '';
        position: absolute;
        top: -1.5px;
        left: 0;
        width: 5px;
        height: 4px;
        border-radius: 50%;
        background: var(--pink);
        box-shadow: 0 0 8px 2px rgba(7, 214, 160, 0.8);
        animation: market-ray-travel 3.6s linear infinite;
        animation-delay: var(--ray-delay, 0s);
    }

    @keyframes market-ray-travel {
        0% {
            left: 6%;
            opacity: 0;
        }

        12% {
            opacity: 1;
        }

        88% {
            opacity: 1;
        }

        100% {
            left: 96%;
            opacity: 0;
        }
    }

    /* ----- Core network sphere (CSS, sits under canvas dots) ----- */
    .market-eco__core {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 120px;
        height: 120px;
        transform: translate(-50%, -50%);
        z-index: 1;
    }

    .market-eco__core-dot {
        position: absolute;
        inset: 38%;
        border-radius: 50%;
        background: radial-gradient(circle at 35% 30%, #d6fff3, var(--pink) 55%, #054f3c 100%);
        box-shadow: 0 0 30px 8px rgba(7, 214, 160, 0.55), 0 0 60px 20px rgba(7, 214, 160, 0.25);
    }

    .market-eco__core-pulse {
        position: absolute;
        inset: 30%;
        border-radius: 50%;
        border: 1px solid rgba(7, 214, 160, 0.5);
        animation: market-core-breathe 3.2s ease-in-out infinite;
    }

    .market-eco__core-ring {
        position: absolute;
        inset: 0;
        border-radius: 50%;
        border: 1px solid rgba(7, 214, 160, 0.22);
    }

    .market-eco__core-ring--1 {
        animation: market-spin 18s linear infinite;
        border-top-color: rgba(7, 214, 160, 0.65);
    }

    .market-eco__core-ring--2 {
        inset: -22px;
        border-style: dashed;
        border-color: rgba(255, 255, 255, 0.12);
        animation: market-spin-rev 26s linear infinite;
    }

    @keyframes market-core-breathe {

        0%,
        100% {
            transform: scale(0.85);
            opacity: 0.6;
        }

        50% {
            transform: scale(1.18);
            opacity: 1;
        }
    }

    @keyframes market-spin {
        to {
            transform: rotate(360deg);
        }
    }

    @keyframes market-spin-rev {
        to {
            transform: rotate(-360deg);
        }
    }

    /* ----- Marketplace cards ----- */
    .market-card {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 156px;
        margin: -44px 0 0 -78px;
        transform: rotate(calc(var(--angle) + var(--spin))) translateX(var(--radius, 280px)) rotate(calc(-1 * (var(--angle) + var(--spin))));
        opacity: 0;
    }

    .market-card__inner {
        position: relative;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        border-radius: 16px;
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.07), rgba(255, 255, 255, 0.015));
        border: 1px solid var(--line);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.45);
        transition: transform 0.35s ease, box-shadow 0.35s ease, border-color 0.35s ease, background 0.35s ease;
        cursor: default;
    }

    .market-card__inner::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: inherit;
        padding: 1px;
        background: linear-gradient(160deg, rgba(7, 214, 160, 0.4), transparent 60%);
        -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        opacity: 0.7;
        pointer-events: none;
    }

    .market-card:hover .market-card__inner,
    .market-card:focus-within .market-card__inner {
        transform: translateY(-4px) scale(1.045);
        border-color: rgba(7, 214, 160, 0.55);
        background: linear-gradient(160deg, rgba(7, 214, 160, 0.14), rgba(255, 255, 255, 0.02));
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.55), 0 0 26px rgba(7, 214, 160, 0.35);
    }

    .market-card__icon {
        flex-shrink: 0;
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid var(--line);
    }

    .market-card__icon svg {
        width: 20px;
        height: 20px;
    }

    .market-card__meta {
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
    }

    .market-card__name {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 14px;
        color: var(--ink);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .market-card__tag {
        font-family: 'Poppins', sans-serif;
        font-size: 10px;
        font-weight: 500;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        color: var(--pink);
        opacity: 0.85;
    }

    /* per-card angle + radius slots (desktop) */
    .market-card[data-market="amazon"] {
        --angle: 0deg;
        --radius: 280px;
    }

    .market-card[data-market="walmart"] {
        --angle: 60deg;
        --radius: 280px;
    }

    .market-card[data-market="shopify"] {
        --angle: 120deg;
        --radius: 280px;
    }

    .market-card[data-market="tiktok"] {
        --angle: 180deg;
        --radius: 280px;
    }

    .market-card[data-market="ebay"] {
        --angle: 240deg;
        --radius: 280px;
    }

    .market-card[data-market="etsy"] {
        --angle: 300deg;
        --radius: 280px;
    }

    .market-ray[data-market="amazon"] {
        --angle: 0deg;
        --radius: 260px;
        --ray-delay: 0s;
    }

    .market-ray[data-market="walmart"] {
        --angle: 60deg;
        --radius: 260px;
        --ray-delay: 0.5s;
    }

    .market-ray[data-market="shopify"] {
        --angle: 120deg;
        --radius: 260px;
        --ray-delay: 1s;
    }

    .market-ray[data-market="tiktok"] {
        --angle: 180deg;
        --radius: 260px;
        --ray-delay: 1.5s;
    }

    .market-ray[data-market="ebay"] {
        --angle: 240deg;
        --radius: 260px;
        --ray-delay: 2s;
    }

    .market-ray[data-market="etsy"] {
        --angle: 300deg;
        --radius: 260px;
        --ray-delay: 2.5s;
    }

    /* ----- Responsive: tablet — tighter orbit, stack below heading ----- */
    @media (max-width: 1024px) {
        .market-eco {
            padding: 80px 5% 0px;
        }

        .market-eco__inner {
            flex-direction: column;
            gap: 40px;
        }

        .market-eco__head {
            flex: none;
            max-width: 580px;
            text-align: center;
        }

        .market-eco__stage {
            max-width: 520px;
        }

        .market-card[data-market] {
            --radius: 220px;
        }

        .market-ray[data-market] {
            --radius: 200px;
        }

        .market-card {
            width: 136px;
            margin: -40px 0 0 -68px;
        }
    }

    /* ----- Responsive: mobile — stacked list, orbit retired ----- */
    @media (max-width: 760px) {
        .market-eco {
            padding: 70px 5% 0px;
        }

        .market-eco__head {
            max-width: 100%;
            text-align: left;
        }

        .market-eco__stage {
            max-width: 340px;
            aspect-ratio: auto;
            height: auto;
            min-height: 280px;
            perspective: none;
        }

        .market-eco__orbit {
            transform: none !important;
            position: relative;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
            padding: 10px 0;
        }

        .market-ray {
            display: none;
        }

        .market-eco__core {
            display: none;
        }

        .market-eco__grid {
            display: contents;
        }

        .market-card {
            position: relative;
            inset: auto;
            top: auto;
            left: auto;
            margin: 0;
            width: calc(50% - 6px);
            flex: 0 0 calc(50% - 6px);
            transform: none !important;
            opacity: 1 !important;
        }

        .market-card__inner {
            flex-direction: column;
            text-align: center;
            gap: 8px;
            padding: 16px 10px;
            background: rgba(255, 255, 255, 0.04);
        }

        .market-card__meta {
            align-items: center;
        }

        .market-card__icon {
            width: 38px;
            height: 38px;
        }

        .market-card__name {
            font-size: 13px;
        }
    }

    @media (max-width: 420px) {
        .market-card {
            width: calc(50% - 6px);
            flex: 0 0 calc(50% - 6px);
        }

        .market-card__inner {
            padding: 14px 8px;
        }

        .market-card__icon {
            width: 32px;
            height: 32px;
        }

        .market-card__name {
            font-size: 12px;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .market-eco__core-ring--1,
        .market-eco__core-ring--2,
        .market-eco__core-pulse,
        .market-ray::after {
            animation: none;
        }
    }
</style>

<!-- =====================================================================
     SECTION 3 STYLES — "Our Automation Services"
     Fully isolated under .services-* selectors.
     Reuses root tokens and design language. Apple-inspired stacking.
====================================================================== -->
<style>
    .services-section {
        position: relative;
        width: 100%;
        padding: 60px 0 60px;
        background: var(--bg);
        overflow: hidden;
        isolation: isolate;
    }

    .services-section__bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: radial-gradient(ellipse 70% 60% at 30% 30%, rgba(7, 214, 160, 0.07), transparent 70%),
            radial-gradient(ellipse 60% 70% at 70% 80%, rgba(7, 214, 160, 0.04), transparent 60%);
    }

    .services-section__inner {
        position: relative;
        z-index: 2;
        max-width: 1280px;
        margin: 0 auto;
    }

    /* ----- Heading (centered) ----- */
    .services-head {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 70px;
    }

    .services-head__eyebrow {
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

    .services-head__eyebrow::before,
    .services-head__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .services-head__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08;
        letter-spacing: -0.01em;
        color: var(--ink);
    }

    .services-head__title span {
        color: var(--pink);
    }

    .services-head__desc {
        margin-top: 18px;
        font-family: 'Poppins', sans-serif;
        font-size: clamp(14px, 1.1vw, 17px);
        line-height: 1.7;
        color: var(--muted);
    }

    /* ----- Cards Grid (Apple-style stacking reveal) ----- */
    .services-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 28px;
        perspective: 1200px;
    }

    .service-card {
        position: relative;
        border-radius: 24px;
        padding: 38px 28px 32px;
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.06), rgba(255, 255, 255, 0.01));
        border: 1px solid rgba(255, 255, 255, 0.06);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(7, 214, 160, 0.04);
        transition: transform 0.4s cubic-bezier(0.2, 0.9, 0.3, 1.2), box-shadow 0.5s ease;
        will-change: transform;
        cursor: default;
        overflow: hidden;
        transform-style: preserve-3d;
        /* initial stacked state (will be animated by GSAP) */
        opacity: 0;
        transform: translateY(80px) scale(0.92) rotateX(6deg);
    }

    /* animated gradient border */
    .service-card::before {
        content: '';
        position: absolute;
        inset: -1px;
        border-radius: 24px;
        padding: 1px;
        background: conic-gradient(from 0deg, rgba(7, 214, 160, 0.0), rgba(7, 214, 160, 0.15), rgba(7, 214, 160, 0.25), rgba(7, 214, 160, 0.15), rgba(7, 214, 160, 0.0));
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        pointer-events: none;
        animation: service-border-spin 8s linear infinite;
        opacity: 0.5;
        transition: opacity 0.5s;
    }

    @keyframes service-border-spin {
        to {
            transform: rotate(360deg);
        }
    }

    /* inner glow */
    .service-card::after {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 24px;
        background: radial-gradient(circle at 30% 20%, rgba(7, 214, 160, 0.06), transparent 60%);
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.6s ease;
    }

    .service-card:hover {
        transform: translateY(-8px) scale(1.02) rotateX(0deg);
        box-shadow: 0 30px 70px rgba(0, 0, 0, 0.6), 0 0 40px rgba(7, 214, 160, 0.08);
        border-color: rgba(7, 214, 160, 0.2);
    }

    .service-card:hover::before {
        opacity: 0.9;
    }

    .service-card:hover::after {
        opacity: 1;
    }

    .service-card__icon {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(7, 214, 160, 0.08);
        border: 1px solid rgba(7, 214, 160, 0.12);
        margin-bottom: 20px;
        transition: background 0.4s, box-shadow 0.4s;
    }

    .service-card__icon svg {
        width: 28px;
        height: 28px;
    }

    .service-card:hover .service-card__icon {
        background: rgba(7, 214, 160, 0.16);
        box-shadow: 0 0 30px rgba(7, 214, 160, 0.1);
    }

    .service-card__name {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 20px;
        color: var(--ink);
        margin-bottom: 8px;
        letter-spacing: -0.01em;
    }

    .service-card__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        line-height: 1.6;
        color: var(--muted);
        margin-bottom: 18px;
    }

    .service-card__cta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        font-weight: 500;
        color: var(--pink);
        text-decoration: none;
        letter-spacing: 0.3px;
        transition: gap 0.3s ease;
    }

    .service-card__cta::after {
        content: '→';
        font-size: 18px;
        transition: transform 0.3s ease;
    }

    .service-card:hover .service-card__cta::after {
        transform: translateX(4px);
    }

    /* Floating particles inside cards */
    .service-card__particles {
        position: absolute;
        inset: 0;
        pointer-events: none;
        overflow: hidden;
        border-radius: 24px;
    }

    .service-card__particle {
        position: absolute;
        width: 4px;
        height: 4px;
        background: rgba(7, 214, 160, 0.2);
        border-radius: 50%;
        filter: blur(1px);
        animation: card-particle-float 12s linear infinite;
    }

    @keyframes card-particle-float {
        0% {
            transform: translate(0, 0) scale(1);
            opacity: 0.2;
        }

        25% {
            transform: translate(20px, -30px) scale(1.4);
            opacity: 0.6;
        }

        50% {
            transform: translate(-10px, -50px) scale(0.8);
            opacity: 3;
        }

        75% {
            transform: translate(30px, -20px) scale(1.2);
            opacity: 0.7;
        }

        100% {
            transform: translate(0, 0) scale(1);
            opacity: 0.2;
        }
    }

    /* ----- Responsive: tablet 2-col ----- */
    @media (max-width: 1024px) {
        .services-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        .services-section {
            padding: 90px 5% 110px;
        }
    }

    /* ----- Responsive: mobile 1-col ----- */
    @media (max-width: 760px) {
        .services-section {
            padding: 70px 5% 50px;
        }

        .services-head {
            margin-bottom: 50px;
        }

        .services-grid {
            grid-template-columns: 1fr;
            gap: 20px;
            max-width: 480px;
            margin: 0 auto;
        }

        .service-card {
            padding: 30px 22px 26px;
        }

        .service-card__icon {
            width: 48px;
            height: 48px;
        }

        .service-card__icon svg {
            width: 24px;
            height: 24px;
        }

        .service-card__name {
            font-size: 18px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .service-card::before {
            animation: none;
        }

        .service-card__particle {
            animation: none;
            display: none;
        }
    }
</style>

<!-- =====================================================================
     SECTION 4 — ABOUT US (FIXED: Full Video Height & Better Content Layout)
====================================================================== -->
<style>
    .about-section {
        position: relative;
        width: 100%;
        /* Increased padding for better breathing room */
        padding: 60px 0 60px;
        background: var(--bg);
        overflow: hidden;
        isolation: isolate;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        /* Ensures full viewport height */
    }

    /* Dark overlay - Increased opacity so text pops more */
    .about-section::before {
        content: '';
        position: absolute;
        inset: 0;
        z-index: 1;
        background: rgba(0, 0, 0, 0.75);
        pointer-events: none;
    }

    /* Video background - FIXED HEIGHT ISSUE HERE */
    .about-section__video-bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        width: 100%;
        height: 100%;
        /* Changed from 'cover' to 'cover' but added 'object-position: center' 
           and ensured the container has 100vh min-height above. 
           If you want it to STRETCH fully without cropping, use: object-fit: fill; 
           But 'cover' is best visually. The issue was the container wasn't tall enough. */
        object-fit: fill;
        object-position: center center;
        opacity: 3;
        pointer-events: none;
    }

    /* Gradient overlay for depth */
    .about-section__gradient {
        position: absolute;
        inset: 0;
        z-index: 1;
        background:
            radial-gradient(ellipse 80% 60% at 30% 50%, rgba(7, 214, 160, 0.12), transparent 70%),
            radial-gradient(ellipse 60% 80% at 80% 40%, rgba(7, 214, 160, 0.08), transparent 60%);
        pointer-events: none;
    }

    .about-section__inner {
        position: relative;
        z-index: 2;
        max-width: 1280px;
        margin: 0 auto;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 60px;
    }

    .about-content {
        flex: 1 1 55%;
        /* background: rgba(0, 0, 0, 0.4); */
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        /* border: 1px solid rgba(255, 255, 255, 0.06); */
        /* border-radius: 24px; */
        padding: 48px 52px;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.6);
        transform: translateY(0);
        transition: transform 0.4s ease, box-shadow 0.4s ease;
    }

    .about-content:hover {
        transform: translateY(-4px);
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.8), 0 0 40px rgba(7, 214, 160, 0.05);
        border-color: rgba(7, 214, 160, 0.15);
    }

    .about-content__eyebrow {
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

    .about-content__eyebrow::before,
    .about-content__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .about-content__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(38px, 5vw, 62px);
        line-height: 1.05;
        letter-spacing: -0.01em;
        color: var(--ink);
        margin-bottom: 20px;
    }

    .about-content__title span {
        color: var(--pink);
        text-shadow: 0 0 30px rgba(7, 214, 160, 0.15);
    }

    .about-content__desc {
        font-family: 'Poppins', sans-serif;
        font-size: clamp(16px, 1.2vw, 18px);
        line-height: 1.8;
        color: rgba(255, 255, 255, 0.85);
        max-width: 600px;
        margin-bottom: 32px;
    }

    .about-content__cta {
        display: inline-block;
        padding: 16px 44px;
        border-radius: 100px;
        background: var(--pink);
        color: #000;
        font-weight: 600;
        font-size: 15px;
        letter-spacing: 0.5px;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.2, 0.9, 0.3, 1.2);
        border: none;
        cursor: pointer;
        box-shadow: 0 0 20px rgba(7, 214, 160, 0.2);
    }

    .about-content__cta:hover {
        transform: scale(1.05);
        box-shadow: 0 0 50px rgba(7, 214, 160, 0.4);
        background: #06c08e;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .about-section {
            padding: 60px 0 60px;
            min-height: auto;
        }

        .about-section__inner {
            flex-direction: column;
            gap: 40px;
            text-align: center;
        }

        .about-content {
            padding: 36px 30px;
            max-width: 700px;
            width: 100%;
        }

        .about-content__desc {
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
        }

        .about-content__title {
            font-size: clamp(32px, 6vw, 48px);
        }
    }

    @media (max-width: 760px) {
        .about-section {
            padding: 80px 5% 90px;
        }

        .about-content {
            padding: 28px 20px;
            backdrop-filter: blur(8px);
        }

        .about-content__title {
            font-size: clamp(28px, 8vw, 36px);
        }

        .about-content__desc {
            font-size: 15px;
        }

        .about-content__cta {
            padding: 14px 28px;
            font-size: 14px;
            width: 100%;
            text-align: center;
        }
    }
</style>

<!-- =====================================================================
     SECTION 5 — HOW IT WORKS (Premium Awwwards UI)
====================================================================== -->
<style>
    .workflow-section {
        position: relative;
        width: 100%;
        padding: 60px 0 60px;
        background: var(--bg);
        overflow: hidden;
        isolation: isolate;
    }

    /* ---- Premium Background Effects ---- */
    .workflow-section__bg {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 0;
    }

    .workflow-section__bg-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(7, 214, 160, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(7, 214, 160, 0.03) 1px, transparent 1px);
        background-size: 60px 60px;
        animation: grid-shift 30s linear infinite;
    }

    @keyframes grid-shift {
        0% {
            transform: translate(0, 0);
        }

        100% {
            transform: translate(60px, 60px);
        }
    }

    .workflow-section__bg-glow {
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 50% 40% at 20% 30%, rgba(7, 214, 160, 0.08), transparent 60%),
            radial-gradient(ellipse 40% 30% at 80% 70%, rgba(7, 214, 160, 0.05), transparent 50%),
            radial-gradient(ellipse 30% 20% at 50% 50%, rgba(7, 214, 160, 0.03), transparent 40%);
        animation: glow-pulse 8s ease-in-out infinite alternate;
    }

    @keyframes glow-pulse {
        0% {
            opacity: 0.6;
            transform: scale(1);
        }

        100% {
            opacity: 1;
            transform: scale(1.1);
        }
    }

    .workflow-section__bg-rays {
        position: absolute;
        inset: 0;
        background:
            linear-gradient(135deg, transparent 0%, rgba(7, 214, 160, 0.02) 20%, transparent 40%),
            linear-gradient(225deg, transparent 0%, rgba(7, 214, 160, 0.02) 30%, transparent 50%),
            linear-gradient(45deg, transparent 0%, rgba(7, 214, 160, 0.015) 25%, transparent 45%);
        animation: ray-move 20s linear infinite;
    }

    @keyframes ray-move {
        0% {
            transform: rotate(0deg) scale(1);
        }

        100% {
            transform: rotate(360deg) scale(1.2);
        }
    }

    /* Floating Particles */
    .workflow-section__particles {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 0;
        overflow: hidden;
    }

    .workflow-section__particle {
        position: absolute;
        width: 4px;
        height: 4px;
        background: rgb(7 214 160);
        border-radius: 50%;
        filter: blur(1px);
        animation: particle-float 20s linear infinite;
    }

    @keyframes particle-float {
        0% {
            transform: translate(0, 0) scale(1);
            opacity: 0.1;
        }

        25% {
            transform: translate(50px, -40px) scale(2);
            opacity: 0.5;
        }

        50% {
            transform: translate(-30px, -80px) scale(0.6);
            opacity: 0.2;
        }

        75% {
            transform: translate(40px, -120px) scale(1.5);
            opacity: 0.6;
        }

        100% {
            transform: translate(0, 0) scale(1);
            opacity: 0.1;
        }
    }

    .workflow-section__inner {
        max-width: 1280px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
    }

    .workflow-head {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 70px;
        opacity: 1;
        transform: translateY(30px);
    }

    .workflow-head__eyebrow {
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

    .workflow-head__eyebrow::before,
    .workflow-head__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .workflow-head__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08;
        color: var(--ink);
    }

    .workflow-head__title span {
        color: var(--pink);
    }

    .workflow-head__desc {
        margin-top: 18px;
        font-family: 'Poppins', sans-serif;
        font-size: clamp(14px, 1.1vw, 17px);
        color: var(--muted);
        line-height: 1.7;
    }

    /* ---- Timeline Container ---- */
    .workflow-timeline {
        position: relative;
        max-width: 800px;
        margin: 0 auto;
        padding: 20px 0 40px 40px;
        display: flex;
        flex-direction: column;
        gap: 30px;
    }

    /* ---- Premium Progress Line ---- */
    .workflow-progress-track {
        position: absolute;
        left: 20px;
        top: 0;
        bottom: 0;
        width: 3px;
        background: rgba(255, 255, 255, 0.04);
        border-radius: 4px;
        overflow: visible;
        z-index: 0;
    }

    .workflow-progress-track::before {
        content: '';
        position: absolute;
        inset: -2px -1px;
        border-radius: 4px;
        background: linear-gradient(to bottom, var(--pink), rgba(7, 214, 160, 0.1));
        opacity: 0.15;
        filter: blur(8px);
    }

    .workflow-progress-fill {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        height: 0%;
        background: linear-gradient(to bottom, var(--pink), rgba(7, 214, 160, 0.2));
        border-radius: 4px;
        box-shadow: 0 0 30px rgba(7, 214, 160, 0.3), 0 0 60px rgba(7, 214, 160, 0.1);
        transition: height 0.1s linear;
    }

    .workflow-progress-fill::after {
        content: '';
        position: absolute;
        top: -4px;
        left: 50%;
        transform: translateX(-50%);
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: var(--pink);
        box-shadow: 0 0 40px rgba(7, 214, 160, 0.5);
        animation: pulse-dot 2s ease-in-out infinite;
    }

    @keyframes pulse-dot {

        0%,
        100% {
            transform: translateX(-50%) scale(1);
            opacity: 1;
        }

        50% {
            transform: translateX(-50%) scale(1.5);
            opacity: 0.6;
        }
    }

    /* Energy pulse traveling along the line */
    .workflow-progress-track::after {
        content: '';
        position: absolute;
        left: -4px;
        top: 0;
        width: 11px;
        height: 11px;
        border-radius: 50%;
        background: var(--pink);
        box-shadow: 0 0 60px rgba(7, 214, 160, 0.6);
        opacity: 0;
        animation: energy-pulse 3s ease-in-out infinite;
    }

    @keyframes energy-pulse {
        0% {
            top: 0%;
            opacity: 0;
            transform: scale(0.5);
        }

        10% {
            opacity: 1;
            transform: scale(1);
        }

        90% {
            opacity: 1;
            transform: scale(1);
        }

        100% {
            top: 100%;
            opacity: 0;
            transform: scale(0.5);
        }
    }

    /* ---- Premium Step Cards ---- */
    .workflow-step {
        position: relative;
        z-index: 1;
        width: 100%;
        padding: 32px 36px 32px 32px;
        border-radius: 28px;
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.06), rgba(255, 255, 255, 0.01));
        border: 1px solid rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        box-shadow:
            0 20px 50px rgba(0, 0, 0, 0.4),
            inset 0 1px 0 rgba(255, 255, 255, 0.04);
        transition: transform 0.5s cubic-bezier(0.2, 0.9, 0.3, 1.2),
            box-shadow 0.5s ease,
            border-color 0.5s ease;
        transform-origin: center center;
        cursor: default;
        overflow: visible;
        transform-style: preserve-3d;
        perspective: 1200px;
    }

    /* Glass Reflection Effect */
    .workflow-step::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 28px;
        padding: 1px;
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.08), transparent 40%, rgba(7, 214, 160, 0.05));
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        pointer-events: none;
        opacity: 0.6;
        transition: opacity 0.5s ease;
    }

    /* Glass Reflection Sweep */
    .workflow-step::after {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 28px;
        background: linear-gradient(135deg,
                rgba(255, 255, 255, 0.08) 0%,
                transparent 30%,
                rgba(255, 255, 255, 0.02) 50%,
                transparent 70%,
                rgba(7, 214, 160, 0.03) 100%);
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.6s ease;
    }

    .workflow-step:hover::after {
        opacity: 1;
    }

    /* Noise Texture */
    .workflow-step__noise {
        position: absolute;
        inset: 0;
        border-radius: 28px;
        opacity: 0.03;
        pointer-events: none;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='1'/%3E%3C/svg%3E");
        background-size: 200px 200px;
    }

    .workflow-step:hover {
        transform: scale(1.02) translateY(-4px) !important;
        border-color: rgba(7, 214, 160, 0.15);
        box-shadow:
            0 30px 80px rgba(0, 0, 0, 0.5),
            0 0 60px rgba(7, 214, 160, 0.04),
            inset 0 1px 0 rgba(255, 255, 255, 0.06);
    }

    /* Active State */
    .workflow-step.is-active {
        border-color: rgba(7, 214, 160, 0.2);
        box-shadow:
            0 30px 80px rgba(0, 0, 0, 0.5),
            0 0 60px rgba(7, 214, 160, 0.08),
            inset 0 1px 0 rgba(255, 255, 255, 0.06);
    }

    .workflow-step.is-active::before {
        opacity: 1;
        background: linear-gradient(160deg, rgba(7, 214, 160, 0.15), transparent 40%, rgba(7, 214, 160, 0.08));
    }

    /* ---- Step Header ---- */
    .workflow-step__header {
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 10px;
    }

    /* Glowing Step Number Badge */
    .workflow-step__badge {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: rgba(7, 214, 160, 0.06);
        border: 1px solid rgba(7, 214, 160, 0.1);
        box-shadow: 0 0 30px rgba(7, 214, 160, 0.05);
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 15px;
        color: var(--pink);
        flex-shrink: 0;
        transition: all 0.5s cubic-bezier(0.2, 0.9, 0.3, 1.2);
        position: relative;
    }

    .workflow-step__badge::after {
        content: '';
        position: absolute;
        inset: -4px;
        border-radius: 50%;
        border: 1px solid rgba(7, 214, 160, 0.08);
        animation: badge-ring 3s ease-in-out infinite;
    }

    @keyframes badge-ring {

        0%,
        100% {
            transform: scale(1);
            opacity: 3;
        }

        50% {
            transform: scale(1.2);
            opacity: 0;
        }
    }

    .workflow-step:hover .workflow-step__badge {
        background: rgba(7, 214, 160, 0.12);
        box-shadow: 0 0 50px rgba(7, 214, 160, 0.15);
        transform: scale(1.08);
    }

    .workflow-step.is-active .workflow-step__badge {
        background: rgba(7, 214, 160, 0.15);
        box-shadow: 0 0 60px rgba(7, 214, 160, 0.2);
        border-color: rgba(7, 214, 160, 0.3);
    }

    .workflow-step__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: clamp(20px, 1.4vw, 24px);
        color: var(--ink);
        letter-spacing: -0.01em;
    }

    /* ---- Status Chip ---- */
    .workflow-step__status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 14px 4px 10px;
        border-radius: 100px;
        background: rgba(7, 214, 160, 0.06);
        border: 1px solid rgba(7, 214, 160, 0.06);
        font-family: 'Poppins', sans-serif;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--pink);
        transition: all 0.4s ease;
        margin-left: auto;
        flex-shrink: 0;
    }

    .workflow-step__status .dot {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: var(--pink);
        animation: status-pulse 1.5s ease-in-out infinite;
    }

    @keyframes status-pulse {

        0%,
        100% {
            opacity: 3;
            transform: scale(0.8);
        }

        50% {
            opacity: 1;
            transform: scale(1.2);
        }
    }

    .workflow-step:hover .workflow-step__status {
        background: rgba(7, 214, 160, 0.1);
        border-color: rgba(7, 214, 160, 0.15);
    }

    .workflow-step.is-active .workflow-step__status {
        background: rgba(7, 214, 160, 0.12);
        border-color: rgba(7, 214, 160, 0.2);
        box-shadow: 0 0 30px rgba(7, 214, 160, 0.05);
    }

    .workflow-step__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        line-height: 1.7;
        color: var(--muted);
        max-width: 600px;
        margin-left: 70px;
        padding-right: 10px;
    }

    /* ---- Bottom Row: Tags + Progress ---- */
    .workflow-step__bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 16px;
        margin-left: 70px;
        padding-top: 14px;
        border-top: 1px solid rgba(255, 255, 255, 0.04);
    }

    .workflow-step__tags {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .workflow-step__tag {
        padding: 2px 10px;
        border-radius: 100px;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.04);
        font-family: 'Poppins', sans-serif;
        font-size: 9px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--muted);
        transition: all 0.3s ease;
    }

    .workflow-step:hover .workflow-step__tag {
        background: rgba(7, 214, 160, 0.04);
        border-color: rgba(7, 214, 160, 0.06);
        color: var(--pink);
    }

    .workflow-step__mini-progress {
        display: flex;
        align-items: center;
        gap: 8px;
        font-family: 'Poppins', sans-serif;
        font-size: 10px;
        font-weight: 500;
        color: var(--muted);
        opacity: 0.5;
        transition: opacity 0.4s ease;
    }

    .workflow-step:hover .workflow-step__mini-progress {
        opacity: 0.8;
    }

    .workflow-step__mini-progress .bar {
        width: 60px;
        height: 2px;
        border-radius: 4px;
        background: rgba(255, 255, 255, 0.06);
        overflow: hidden;
    }

    .workflow-step__mini-progress .bar .fill {
        height: 100%;
        width: 0%;
        background: linear-gradient(90deg, var(--pink), rgba(7, 214, 160, 0.2));
        border-radius: 4px;
        transition: width 0.6s ease;
        box-shadow: 0 0 10px rgba(7, 214, 160, 0.2);
    }

    .workflow-step.is-active .workflow-step__mini-progress .bar .fill {
        width: 100%;
    }

    /* ---- Divider with Glow ---- */
    .workflow-step__divider {
        width: 30px;
        height: 2px;
        margin: 0 0 0 70px;
        background: linear-gradient(90deg, rgba(7, 214, 160, 0.15), transparent);
        border-radius: 4px;
        opacity: 3;
        transition: opacity 0.4s ease;
    }

    .workflow-step:hover .workflow-step__divider {
        opacity: 0.6;
    }

    /* ---- 3D Hover Tilt (JS enhanced) ---- */
    .workflow-step[data-tilt] {
        transition: transform 0.1s ease;
    }

    /* ---- Responsive ---- */
    @media (max-width: 1024px) {
        .workflow-step {
            padding: 28px 28px 24px;
        }

        .workflow-step__badge {
            width: 44px;
            height: 44px;
            font-size: 13px;
        }

        .workflow-step__desc {
            font-size: 14px;
        }

        .workflow-step__bottom {
            flex-wrap: wrap;
            gap: 10px;
        }
    }

    @media (max-width: 760px) {
        .workflow-section {
            padding: 80px 5% 0px;
        }

        .workflow-timeline {
            padding-left: 20px;
            gap: 24px;
        }

        .workflow-progress-track {
            left: 10px;
        }

        .workflow-step {
            padding: 20px 16px 18px;
            border-radius: 20px;
        }

        .workflow-step__header {
            gap: 12px;
            flex-wrap: wrap;
        }

        .workflow-step__badge {
            width: 36px;
            height: 36px;
            font-size: 11px;
        }

        .workflow-step__title {
            font-size: 17px;
        }

        .workflow-step__desc {
            font-size: 13px;
            margin-left: 48px;
        }

        .workflow-step__bottom {
            margin-left: 48px;
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .workflow-step__divider {
            margin-left: 48px;
        }

        .workflow-step__status {
            font-size: 9px;
            padding: 3px 10px 3px 8px;
        }

        .workflow-step__tag {
            font-size: 8px;
            padding: 2px 8px;
        }

        .workflow-step__mini-progress .bar {
            width: 40px;
        }

        .workflow-progress-track::after {
            display: none;
        }
    }

    @media (max-width: 480px) {
        .workflow-step {
            padding: 16px 14px 14px;
        }

        .workflow-step__title {
            font-size: 15px;
        }

        .workflow-step__desc {
            font-size: 12px;
            margin-left: 0;
        }

        .workflow-step__bottom {
            margin-left: 0;
        }

        .workflow-step__divider {
            margin-left: 0;
        }

        .workflow-step__header {
            flex-wrap: wrap;
        }

        .workflow-step__status {
            margin-left: 0;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .workflow-section__bg-grid,
        .workflow-section__bg-rays,
        .workflow-section__particle,
        .workflow-progress-fill::after,
        .workflow-progress-track::after,
        .workflow-step__badge::after {
            animation: none;
        }

        .workflow-step {
            transition: none !important;
        }

        .workflow-section__bg-glow {
            animation: none;
        }
    }
</style>

<!-- =====================================================================
     SECTION 6 — KEY BENEFITS (Premium AI Dashboard UI)
====================================================================== -->
<style>
    .benefits-section {
        position: relative;
        width: 100%;
        padding: 60px 0 60px;
        background: var(--bg);
        overflow: hidden;
        isolation: isolate;
    }

    /* ---- Premium Background Effects ---- */
    .benefits-section__bg {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 0;
    }

    .benefits-section__bg-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(7, 214, 160, 0.02) 1px, transparent 1px),
            linear-gradient(90deg, rgba(7, 214, 160, 0.02) 1px, transparent 1px);
        background-size: 50px 50px;
        animation: benefits-grid-shift 25s linear infinite;
    }

    @keyframes benefits-grid-shift {
        0% {
            transform: translate(0, 0);
        }

        100% {
            transform: translate(50px, 50px);
        }
    }

    .benefits-section__bg-glow {
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 50% 40% at 15% 25%, rgba(7, 214, 160, 0.07), transparent 60%),
            radial-gradient(ellipse 45% 35% at 85% 75%, rgba(7, 214, 160, 0.05), transparent 50%),
            radial-gradient(ellipse 30% 25% at 50% 50%, rgba(7, 214, 160, 0.03), transparent 40%);
        animation: benefits-glow-pulse 7s ease-in-out infinite alternate;
    }

    @keyframes benefits-glow-pulse {
        0% {
            opacity: 0.5;
            transform: scale(1);
        }

        100% {
            opacity: 1;
            transform: scale(1.08);
        }
    }

    .benefits-section__bg-blobs {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 0;
        overflow: hidden;
    }

    .benefits-section__blob {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        opacity: 0.15;
        animation: blob-float 12s ease-in-out infinite alternate;
    }

    .benefits-section__blob--1 {
        width: 300px;
        height: 300px;
        background: rgba(7, 214, 160, 0.15);
        top: -5%;
        left: -10%;
        animation-delay: 0s;
    }

    .benefits-section__blob--2 {
        width: 400px;
        height: 400px;
        background: rgba(7, 214, 160, 0.08);
        bottom: -10%;
        right: -15%;
        animation-delay: 4s;
    }

    .benefits-section__blob--3 {
        width: 250px;
        height: 250px;
        background: rgba(7, 214, 160, 0.06);
        top: 40%;
        left: 40%;
        animation-delay: 8s;
    }

    @keyframes blob-float {
        0% {
            transform: translate(0, 0) scale(1);
        }

        100% {
            transform: translate(60px, -40px) scale(1.2);
        }
    }

    /* Floating Data Particles */
    .benefits-section__particles {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 0;
        overflow: hidden;
    }

    .benefits-section__particle {
        position: absolute;
        width: 3px;
        height: 3px;
        background: rgba(7, 214, 160, 0.12);
        border-radius: 50%;
        filter: blur(1px);
        animation: benefits-particle-float 18s linear infinite;
    }

    @keyframes benefits-particle-float {
        0% {
            transform: translate(0, 0) scale(1);
            opacity: 0.1;
        }

        25% {
            transform: translate(40px, -35px) scale(2);
            opacity: 0.6;
        }

        50% {
            transform: translate(-25px, -70px) scale(0.5);
            opacity: 0.2;
        }

        75% {
            transform: translate(35px, -110px) scale(1.8);
            opacity: 0.7;
        }

        100% {
            transform: translate(0, 0) scale(1);
            opacity: 0.1;
        }
    }

    .benefits-section__inner {
        max-width: 1280px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
    }

    .benefits-head {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 70px;
        opacity: 0;
        transform: translateY(30px);
    }

    .benefits-head__eyebrow {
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

    .benefits-head__eyebrow::before,
    .benefits-head__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .benefits-head__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08;
        color: var(--ink);
    }

    .benefits-head__title span {
        color: var(--pink);
    }

    /* ---- Premium Benefits Grid ---- */
    .benefits-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 28px;
        perspective: 1200px;
    }

    .benefit-card {
        position: relative;
        padding: 40px 30px 32px;
        border-radius: 28px;
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.05), rgba(255, 255, 255, 0.005));
        border: 1px solid rgba(255, 255, 255, 0.04);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        box-shadow:
            0 20px 50px rgba(0, 0, 0, 0.4),
            inset 0 1px 0 rgba(255, 255, 255, 0.03);
        transform: translateY(60px) scale(0.94);
        opacity: 0;
        cursor: default;
        overflow: visible;
        transform-style: preserve-3d;
        perspective: 800px;
        transition: transform 0.5s cubic-bezier(0.2, 0.9, 0.3, 1.2),
            box-shadow 0.5s ease,
            border-color 0.5s ease;
    }

    /* Animated Gradient Border */
    .benefit-card::before {
        content: '';
        position: absolute;
        inset: -1px;
        border-radius: 28px;
        padding: 1px;
        background: conic-gradient(from 0deg,
                rgba(7, 214, 160, 0),
                rgba(7, 214, 160, 0.1) 15%,
                rgba(7, 214, 160, 0.25) 30%,
                rgba(7, 214, 160, 0.3) 50%,
                rgba(7, 214, 160, 0.25) 70%,
                rgba(7, 214, 160, 0.1) 85%,
                rgba(7, 214, 160, 0));
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        pointer-events: none;
        animation: benefit-border-spin 10s linear infinite;
        opacity: 3;
        transition: opacity 0.6s ease;
    }

    @keyframes benefit-border-spin {
        to {
            transform: rotate(360deg);
        }
    }

    /* Glass Reflection */
    .benefit-card::after {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 28px;
        background: linear-gradient(135deg,
                rgba(255, 255, 255, 0.06) 0%,
                transparent 30%,
                rgba(255, 255, 255, 0.02) 50%,
                transparent 70%,
                rgba(7, 214, 160, 0.02) 100%);
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.6s ease;
    }

    /* Noise Texture */
    .benefit-card__noise {
        position: absolute;
        inset: 0;
        border-radius: 28px;
        opacity: 0.03;
        pointer-events: none;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='1'/%3E%3C/svg%3E");
        background-size: 180px 180px;
    }

    .benefit-card:hover {
        transform: translateY(-10px) scale(1.03) !important;
        border-color: rgba(7, 214, 160, 0.12);
        box-shadow:
            0 30px 80px rgba(0, 0, 0, 0.5),
            0 0 60px rgba(7, 214, 160, 0.04),
            inset 0 1px 0 rgba(255, 255, 255, 0.05);
    }

    .benefit-card:hover::before {
        opacity: 0.8;
    }

    .benefit-card:hover::after {
        opacity: 1;
    }

    /* ---- Benefit Icon (Animated) ---- */
    .benefit-card__icon {
        width: 62px;
        height: 62px;
        border-radius: 18px;
        background: rgba(7, 214, 160, 0.06);
        border: 1px solid rgba(7, 214, 160, 0.08);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 18px;
        font-size: 30px;
        transition: all 0.5s cubic-bezier(0.2, 0.9, 0.3, 1.2);
        position: relative;
        will-change: transform;
    }

    .benefit-card__icon::after {
        content: '';
        position: absolute;
        inset: -4px;
        border-radius: 20px;
        border: 1px solid rgba(7, 214, 160, 0.05);
        animation: icon-ring 3s ease-in-out infinite;
    }

    @keyframes icon-ring {

        0%,
        100% {
            transform: scale(1);
            opacity: 0.2;
        }

        50% {
            transform: scale(1.15);
            opacity: 0;
        }
    }

    .benefit-card:hover .benefit-card__icon {
        background: rgba(7, 214, 160, 0.12);
        border-color: rgba(7, 214, 160, 0.2);
        box-shadow: 0 0 40px rgba(7, 214, 160, 0.08);
        transform: scale(1.05) rotateY(-5deg);
    }

    /* ---- AI Status Chip ---- */
    .benefit-card__status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 14px 4px 10px;
        border-radius: 100px;
        background: rgba(7, 214, 160, 0.04);
        border: 1px solid rgba(7, 214, 160, 0.05);
        font-family: 'Poppins', sans-serif;
        font-size: 9px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--pink);
        margin-bottom: 14px;
        transition: all 0.4s ease;
    }

    .benefit-card__status .dot {
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background: var(--pink);
        animation: status-pulse 1.2s ease-in-out infinite;
    }

    @keyframes status-pulse {

        0%,
        100% {
            opacity: 0.2;
            transform: scale(0.6);
        }

        50% {
            opacity: 1;
            transform: scale(1.2);
        }
    }

    .benefit-card:hover .benefit-card__status {
        background: rgba(7, 214, 160, 0.08);
        border-color: rgba(7, 214, 160, 0.12);
        box-shadow: 0 0 20px rgba(7, 214, 160, 0.04);
    }

    /* ---- Title ---- */
    .benefit-card__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 21px;
        color: var(--ink);
        margin-bottom: 8px;
        letter-spacing: -0.01em;
    }

    /* ---- Description ---- */
    .benefit-card__desc {
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        color: var(--muted);
        line-height: 1.7;
        margin-bottom: 18px;
    }

    /* ---- Decorative Divider ---- */
    .benefit-card__divider {
        width: 40px;
        height: 2px;
        background: linear-gradient(90deg, rgba(7, 214, 160, 0.15), transparent);
        border-radius: 4px;
        margin-bottom: 16px;
        transition: width 0.5s ease, opacity 0.5s ease;
    }

    .benefit-card:hover .benefit-card__divider {
        width: 60px;
        opacity: 0.8;
    }

    /* ---- Bottom Dashboard Row ---- */
    .benefit-card__bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 16px;
        border-top: 1px solid rgba(255, 255, 255, 0.04);
    }

    /* Mini Analytics Graph */
    .benefit-card__graph {
        display: flex;
        align-items: flex-end;
        gap: 3px;
        height: 28px;
    }

    .benefit-card__graph-bar {
        width: 4px;
        border-radius: 2px;
        background: rgba(7, 214, 160, 0.15);
        transition: all 0.6s ease;
        transform-origin: bottom;
    }

    .benefit-card__graph-bar:nth-child(1) {
        height: 12px;
    }

    .benefit-card__graph-bar:nth-child(2) {
        height: 20px;
    }

    .benefit-card__graph-bar:nth-child(3) {
        height: 8px;
    }

    .benefit-card__graph-bar:nth-child(4) {
        height: 24px;
    }

    .benefit-card__graph-bar:nth-child(5) {
        height: 16px;
    }

    .benefit-card__graph-bar:nth-child(6) {
        height: 28px;
    }

    .benefit-card__graph-bar:nth-child(7) {
        height: 18px;
    }

    .benefit-card:hover .benefit-card__graph-bar {
        background: rgba(7, 214, 160, 0.3);
    }

    .benefit-card:hover .benefit-card__graph-bar:nth-child(1) {
        height: 18px;
    }

    .benefit-card:hover .benefit-card__graph-bar:nth-child(2) {
        height: 28px;
    }

    .benefit-card:hover .benefit-card__graph-bar:nth-child(3) {
        height: 14px;
    }

    .benefit-card:hover .benefit-card__graph-bar:nth-child(4) {
        height: 32px;
    }

    .benefit-card:hover .benefit-card__graph-bar:nth-child(5) {
        height: 22px;
    }

    .benefit-card:hover .benefit-card__graph-bar:nth-child(6) {
        height: 36px;
    }

    .benefit-card:hover .benefit-card__graph-bar:nth-child(7) {
        height: 24px;
    }

    /* Mini Data Label */
    .benefit-card__data-label {
        font-family: 'Poppins', sans-serif;
        font-size: 10px;
        font-weight: 500;
        color: var(--muted);
        opacity: 0.5;
        transition: opacity 0.4s ease;
    }

    .benefit-card:hover .benefit-card__data-label {
        opacity: 0.8;
    }

    .benefit-card__data-value {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 13px;
        color: var(--pink);
        opacity: 0.6;
        transition: opacity 0.4s ease;
    }

    .benefit-card:hover .benefit-card__data-value {
        opacity: 1;
    }

    /* ---- Number (Keep existing) ---- */
    .benefit-card__number {
        position: absolute;
        bottom: 16px;
        right: 20px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 48px;
        color: rgba(255, 255, 255, 0.02);
        line-height: 1;
        pointer-events: none;
        transition: color 0.5s ease;
    }

    .benefit-card:hover .benefit-card__number {
        color: rgba(7, 214, 160, 0.04);
    }

    /* ---- Responsive ---- */
    @media (max-width: 1024px) {
        .benefits-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        .benefits-section {
            padding: 80px 5% 100px;
        }

        .benefit-card {
            padding: 34px 26px 28px;
        }
    }

    @media (max-width: 760px) {
        .benefits-section {
            padding: 60px 5% 30px;
        }

        .benefits-grid {
            grid-template-columns: 1fr;
            gap: 20px;
            max-width: 480px;
            margin: 0 auto;
        }

        .benefit-card {
            padding: 28px 22px 24px;
            border-radius: 24px;
        }

        .benefit-card__icon {
            width: 52px;
            height: 52px;
            font-size: 24px;
        }

        .benefit-card__title {
            font-size: 18px;
        }

        .benefit-card__desc {
            font-size: 13px;
        }

        .benefit-card__number {
            font-size: 36px;
            bottom: 12px;
            right: 16px;
        }

        .benefit-card__graph {
            height: 22px;
        }

        .benefit-card__graph-bar {
            width: 3px;
        }

        .benefits-section__blob {
            display: none;
        }
    }

    @media (max-width: 480px) {
        .benefit-card {
            padding: 22px 18px 20px;
        }

        .benefit-card__icon {
            width: 44px;
            height: 44px;
            font-size: 20px;
            border-radius: 14px;
        }

        .benefit-card__title {
            font-size: 16px;
        }

        .benefit-card__bottom {
            flex-wrap: wrap;
            gap: 10px;
        }

        .benefit-card__number {
            font-size: 28px;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .benefits-section__bg-grid,
        .benefits-section__bg-blobs,
        .benefits-section__particle,
        .benefit-card::before,
        .benefit-card__icon::after {
            animation: none;
        }

        .benefit-card {
            transition: none !important;
        }

        .benefits-section__bg-glow {
            animation: none;
        }
    }
</style>

<!-- =====================================================================
     SECTION 7 — TESTIMONIALS (Premium Client Success Showcase)
====================================================================== -->
<style>
    .testimonials-section {
        position: relative;
        width: 100%;
        padding: 60px 0 60px;
        background: var(--bg);
        overflow: hidden;
        isolation: isolate;
    }

    /* ---- Premium Background Effects ---- */
    .testimonials-section__bg {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 0;
    }

    .testimonials-section__bg-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(7, 214, 160, 0.015) 1px, transparent 1px),
            linear-gradient(90deg, rgba(7, 214, 160, 0.015) 1px, transparent 1px);
        background-size: 40px 40px;
        animation: testimonials-grid-shift 20s linear infinite;
    }

    @keyframes testimonials-grid-shift {
        0% {
            transform: translate(0, 0);
        }

        100% {
            transform: translate(40px, 40px);
        }
    }

    .testimonials-section__bg-glow {
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 45% 35% at 25% 30%, rgba(7, 214, 160, 0.06), transparent 60%),
            radial-gradient(ellipse 40% 30% at 75% 70%, rgba(7, 214, 160, 0.04), transparent 50%),
            radial-gradient(ellipse 25% 20% at 50% 50%, rgba(7, 214, 160, 0.02), transparent 40%);
        animation: testimonials-glow-pulse 6s ease-in-out infinite alternate;
    }

    @keyframes testimonials-glow-pulse {
        0% {
            opacity: 0.5;
            transform: scale(1);
        }

        100% {
            opacity: 1;
            transform: scale(1.05);
        }
    }

    /* Light Beams */
    .testimonials-section__bg-beams {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 0;
        overflow: hidden;
    }

    .testimonials-section__beam {
        position: absolute;
        width: 100%;
        height: 200%;
        background: linear-gradient(180deg,
                transparent 0%,
                rgba(7, 214, 160, 0.015) 40%,
                rgba(7, 214, 160, 0.03) 50%,
                rgba(7, 214, 160, 0.015) 60%,
                transparent 100%);
        transform-origin: center center;
        opacity: 3;
        animation: beam-sweep 12s ease-in-out infinite;
    }

    .testimonials-section__beam--1 {
        left: -20%;
        transform: rotate(-15deg);
        animation-delay: 0s;
    }

    .testimonials-section__beam--2 {
        right: -20%;
        transform: rotate(15deg);
        animation-delay: 4s;
    }

    .testimonials-section__beam--3 {
        left: 20%;
        transform: rotate(5deg);
        animation-delay: 8s;
    }

    @keyframes beam-sweep {

        0%,
        100% {
            opacity: 0.2;
            transform: translateY(-30%) rotate(var(--rotation, -15deg));
        }

        50% {
            opacity: 0.6;
            transform: translateY(30%) rotate(var(--rotation, -15deg));
        }
    }

    /* Floating Commerce Nodes */
    .testimonials-section__nodes {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 0;
        overflow: hidden;
    }

    .testimonials-section__node {
        position: absolute;
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: rgba(7, 214, 160, 0.08);
        border: 1px solid rgba(7, 214, 160, 0.05);
        animation: node-float 15s ease-in-out infinite;
    }

    .testimonials-section__node::after {
        content: '';
        position: absolute;
        inset: -2px;
        border-radius: 50%;
        border: 1px solid rgba(7, 214, 160, 0.04);
        animation: node-pulse 3s ease-in-out infinite;
    }

    @keyframes node-float {

        0%,
        100% {
            transform: translate(0, 0) scale(1);
        }

        33% {
            transform: translate(30px, -20px) scale(1.2);
        }

        66% {
            transform: translate(-20px, 30px) scale(0.8);
        }
    }

    @keyframes node-pulse {

        0%,
        100% {
            transform: scale(1);
            opacity: 3;
        }

        50% {
            transform: scale(1.8);
            opacity: 0;
        }
    }

    /* Data Particles */
    .testimonials-section__particles {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 0;
        overflow: hidden;
    }

    .testimonials-section__particle {
        position: absolute;
        width: 2px;
        height: 2px;
        background: rgba(7, 214, 160, 0.1);
        border-radius: 50%;
        filter: blur(1px);
        animation: data-particle-float 20s linear infinite;
    }

    @keyframes data-particle-float {
        0% {
            transform: translate(0, 0) scale(1);
            opacity: 0.1;
        }

        25% {
            transform: translate(30px, -30px) scale(2.5);
            opacity: 0.5;
        }

        50% {
            transform: translate(-20px, -60px) scale(0.5);
            opacity: 0.15;
        }

        75% {
            transform: translate(25px, -90px) scale(2);
            opacity: 0.6;
        }

        100% {
            transform: translate(0, 0) scale(1);
            opacity: 0.1;
        }
    }

    .testimonials-section__inner {
        max-width: 1450px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
    }

    .testimonials-head {
        text-align: center;
        max-width: 640px;
        margin: 0 auto 60px;
        opacity: 0;
        transform: translateY(30px);
    }

    .testimonials-head__eyebrow {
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

    .testimonials-head__eyebrow::before,
    .testimonials-head__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .testimonials-head__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 56px);
        line-height: 1.08;
        color: var(--ink);
    }

    .testimonials-head__title span {
        color: var(--pink);
    }

    /* ---- Testimonials Track ---- */
    .testimonials-track-wrap {
        overflow: hidden;
        padding: 30px 0;
        position: relative;
        -webkit-mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
        mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
    }

    .testimonials-track {
        display: flex;
        gap: 30px;
        will-change: transform;
        width: max-content;
        padding: 10px 0;
    }

    /* ---- Premium Testimonial Card ---- */
    .testimonial-card {
        flex: 0 0 380px;
        padding: 34px 32px 28px;
        border-radius: 30px;
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.06), rgba(255, 255, 255, 0.005));
        border: 1px solid rgba(255, 255, 255, 0.04);
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);
        box-shadow:
            0 20px 50px rgba(0, 0, 0, 0.4),
            inset 0 1px 0 rgba(255, 255, 255, 0.04);
        transform: rotateY(3deg) scale(0.95);
        opacity: 0.5;
        cursor: default;
        position: relative;
        overflow: visible;
        transform-style: preserve-3d;
        perspective: 1000px;
        transition: transform 0.5s cubic-bezier(0.2, 0.9, 0.3, 1.2),
            box-shadow 0.5s ease,
            opacity 0.5s ease,
            border-color 0.5s ease;
    }

    /* Animated Gradient Border */
    .testimonial-card::before {
        content: '';
        position: absolute;
        inset: -1px;
        border-radius: 30px;
        padding: 1px;
        background: conic-gradient(from 0deg,
                rgba(7, 214, 160, 0),
                rgba(7, 214, 160, 0.08) 20%,
                rgba(7, 214, 160, 0.2) 40%,
                rgba(7, 214, 160, 0.25) 50%,
                rgba(7, 214, 160, 0.2) 60%,
                rgba(7, 214, 160, 0.08) 80%,
                rgba(7, 214, 160, 0));
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        pointer-events: none;
        animation: testimonial-border-spin 12s linear infinite;
        opacity: 3;
        transition: opacity 0.6s ease;
    }

    @keyframes testimonial-border-spin {
        to {
            transform: rotate(360deg);
        }
    }

    /* Glass Reflection */
    .testimonial-card::after {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 30px;
        background: linear-gradient(135deg,
                rgba(255, 255, 255, 0.06) 0%,
                transparent 25%,
                rgba(255, 255, 255, 0.02) 45%,
                transparent 65%,
                rgba(7, 214, 160, 0.02) 100%);
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.6s ease;
    }

    /* Noise Texture */
    .testimonial-card__noise {
        position: absolute;
        inset: 0;
        border-radius: 30px;
        opacity: 0.025;
        pointer-events: none;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='1'/%3E%3C/svg%3E");
        background-size: 160px 160px;
    }

    .testimonial-card:hover {
        transform: rotateY(0deg) scale(1.03) translateY(-6px) !important;
        opacity: 1 !important;
        border-color: rgba(7, 214, 160, 0.12);
        box-shadow:
            0 30px 80px rgba(0, 0, 0, 0.5),
            0 0 60px rgba(7, 214, 160, 0.04),
            inset 0 1px 0 rgba(255, 255, 255, 0.06);
    }

    .testimonial-card:hover::before {
        opacity: 0.7;
    }

    .testimonial-card:hover::after {
        opacity: 1;
    }

    /* ---- Stars (Animated) ---- */
    .testimonial-card__stars {
        display: flex;
        gap: 4px;
        margin-bottom: 16px;
        font-size: 18px;
        letter-spacing: 2px;
        color: rgba(255, 255, 255, 0.15);
        position: relative;
    }

    .testimonial-card__stars .star {
        color: rgba(255, 255, 255, 0.1);
        transition: all 0.4s ease;
        display: inline-block;
    }

    .testimonial-card__stars .star.filled {
        color: var(--pink);
        text-shadow: 0 0 20px rgba(7, 214, 160, 0.3);
    }

    .testimonial-card:hover .testimonial-card__stars .star {
        animation: star-pop 0.4s ease forwards;
    }

    .testimonial-card:hover .testimonial-card__stars .star:nth-child(1) {
        animation-delay: 0s;
    }

    .testimonial-card:hover .testimonial-card__stars .star:nth-child(2) {
        animation-delay: 0.06s;
    }

    .testimonial-card:hover .testimonial-card__stars .star:nth-child(3) {
        animation-delay: 0.12s;
    }

    .testimonial-card:hover .testimonial-card__stars .star:nth-child(4) {
        animation-delay: 0.18s;
    }

    .testimonial-card:hover .testimonial-card__stars .star:nth-child(5) {
        animation-delay: 0.24s;
    }

    @keyframes star-pop {
        0% {
            transform: scale(0.5);
            opacity: 0.2;
        }

        50% {
            transform: scale(1.3);
        }

        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    /* ---- Quote ---- */
    .testimonial-card__quote {
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        line-height: 1.7;
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 20px;
        font-style: italic;
        position: relative;
        padding-left: 20px;
        border-left: 2px solid rgba(7, 214, 160, 0.08);
        transition: border-color 0.4s ease;
    }

    .testimonial-card:hover .testimonial-card__quote {
        border-color: rgba(7, 214, 160, 0.2);
    }

    /* ---- Divider ---- */
    .testimonial-card__divider {
        width: 30px;
        height: 1px;
        background: linear-gradient(90deg, rgba(7, 214, 160, 0.15), transparent);
        margin-bottom: 16px;
        transition: width 0.5s ease;
    }

    .testimonial-card:hover .testimonial-card__divider {
        width: 50px;
    }

    /* ---- Author Section ---- */
    .testimonial-card__author {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 12px;
    }

    /* Premium Avatar with Glow */
    .testimonial-card__avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(7, 214, 160, 0.15), rgba(7, 214, 160, 0.03));
        border: 1px solid rgba(7, 214, 160, 0.08);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 17px;
        color: var(--pink);
        flex-shrink: 0;
        position: relative;
        transition: all 0.5s ease;
        box-shadow: 0 0 0 0 rgba(7, 214, 160, 0);
    }

    .testimonial-card__avatar::after {
        content: '';
        position: absolute;
        inset: -3px;
        border-radius: 50%;
        border: 1px solid rgba(7, 214, 160, 0.05);
        animation: avatar-ring 3s ease-in-out infinite;
    }

    @keyframes avatar-ring {

        0%,
        100% {
            transform: scale(1);
            opacity: 3;
        }

        50% {
            transform: scale(1.15);
            opacity: 0;
        }
    }

    .testimonial-card:hover .testimonial-card__avatar {
        background: linear-gradient(135deg, rgba(7, 214, 160, 0.2), rgba(7, 214, 160, 0.05));
        border-color: rgba(7, 214, 160, 0.15);
        box-shadow: 0 0 30px rgba(7, 214, 160, 0.1);
        transform: scale(1.05);
    }

    .testimonial-card__name {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 15px;
        color: var(--ink);
        transition: color 0.3s ease;
    }

    .testimonial-card:hover .testimonial-card__name {
        color: var(--pink);
    }

    .testimonial-card__role {
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        color: var(--muted);
        opacity: 0.6;
        transition: opacity 0.3s ease;
    }

    .testimonial-card:hover .testimonial-card__role {
        opacity: 0.9;
    }

    /* ---- Success Status Chip ---- */
    .testimonial-card__status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 3px 12px 3px 8px;
        border-radius: 100px;
        background: rgba(7, 214, 160, 0.04);
        border: 1px solid rgba(7, 214, 160, 0.04);
        font-family: 'Poppins', sans-serif;
        font-size: 8px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--pink);
        transition: all 0.4s ease;
        margin-left: auto;
        flex-shrink: 0;
    }

    .testimonial-card__status .dot {
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background: var(--pink);
        animation: status-pulse 1.5s ease-in-out infinite;
    }

    @keyframes status-pulse {

        0%,
        100% {
            opacity: 0.2;
            transform: scale(0.6);
        }

        50% {
            opacity: 1;
            transform: scale(1.2);
        }
    }

    .testimonial-card:hover .testimonial-card__status {
        background: rgba(7, 214, 160, 0.08);
        border-color: rgba(7, 214, 160, 0.1);
        box-shadow: 0 0 20px rgba(7, 214, 160, 0.04);
    }

    /* ---- Success Metrics Row ---- */
    .testimonial-card__metrics {
        display: flex;
        gap: 20px;
        margin-top: 12px;
        padding-top: 14px;
        border-top: 1px solid rgba(255, 255, 255, 0.04);
    }

    .testimonial-card__metric {
        display: flex;
        flex-direction: column;
    }

    .testimonial-card__metric-value {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 16px;
        color: var(--pink);
        opacity: 0.7;
        transition: opacity 0.4s ease;
    }

    .testimonial-card:hover .testimonial-card__metric-value {
        opacity: 1;
    }

    .testimonial-card__metric-label {
        font-family: 'Poppins', sans-serif;
        font-size: 9px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--muted);
        opacity: 3;
        transition: opacity 0.4s ease;
    }

    .testimonial-card:hover .testimonial-card__metric-label {
        opacity: 0.7;
    }

    /* ---- Marketplace Tags ---- */
    .testimonial-card__tags {
        display: flex;
        gap: 4px;
        flex-wrap: wrap;
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid rgba(255, 255, 255, 0.03);
    }

    .testimonial-card__tag {
        padding: 2px 10px;
        border-radius: 100px;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.03);
        font-family: 'Poppins', sans-serif;
        font-size: 8px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--muted);
        opacity: 3;
        transition: all 0.3s ease;
    }

    .testimonial-card:hover .testimonial-card__tag {
        opacity: 0.8;
        background: rgba(7, 214, 160, 0.03);
        border-color: rgba(7, 214, 160, 0.05);
        color: var(--pink);
    }

    /* ---- Responsive ---- */
    @media (max-width: 1200px) {
        .testimonial-card {
            flex: 0 0 340px;
            padding: 30px 28px 24px;
        }
    }

    @media (max-width: 1024px) {
        .testimonials-section {
            padding: 80px 5% 100px;
        }

        .testimonial-card {
            flex: 0 0 320px;
            padding: 28px 24px 22px;
        }

        .testimonials-section__beam {
            display: none;
        }
    }

    @media (max-width: 760px) {
        .testimonials-section {
            padding: 60px 5% 0px;
        }

        .testimonials-head {
            margin-bottom: 40px;
        }

        .testimonial-card {
            flex: 0 0 280px;
            padding: 22px 18px 18px;
            border-radius: 24px;
        }

        .testimonial-card__stars {
            font-size: 15px;
            margin-bottom: 12px;
        }

        .testimonial-card__quote {
            font-size: 13px;
            padding-left: 14px;
            margin-bottom: 14px;
        }

        .testimonial-card__avatar {
            width: 40px;
            height: 40px;
            font-size: 14px;
        }

        .testimonial-card__name {
            font-size: 13px;
        }

        .testimonial-card__metrics {
            gap: 14px;
        }

        .testimonial-card__metric-value {
            font-size: 14px;
        }

        .testimonials-section__bg-grid,
        .testimonials-section__nodes,
        .testimonials-section__particles {
            display: none;
        }
    }

    @media (max-width: 480px) {
        .testimonial-card {
            flex: 0 0 302px;
            padding: 18px 14px 16px;
        }

        .testimonial-card__quote {
            font-size: 12px;
        }

        .testimonial-card__metrics {
            gap: 10px;
            flex-wrap: wrap;
        }

        .testimonial-card__status {
            font-size: 7px;
            padding: 2px 8px 2px 6px;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .testimonials-section__bg-grid,
        .testimonials-section__bg-beams,
        .testimonials-section__nodes,
        .testimonials-section__particle,
        .testimonial-card::before,
        .testimonial-card__avatar::after,
        .testimonial-card__stars .star {
            animation: none;
        }

        .testimonial-card {
            transition: none !important;
        }

        .testimonials-section__bg-glow {
            animation: none;
        }
    }
</style>

<!-- =====================================================================
     SECTION 8 — FAQ
====================================================================== -->
<style>
    .faq-section {
        position: relative;
        width: 100%;
        padding: 60px 0 60px;
        background: var(--bg);
        overflow: hidden;
        isolation: isolate;
    }

    .faq-section__bg {
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse 50% 40% at 70% 30%, rgba(7, 214, 160, 0.04), transparent 70%);
        pointer-events: none;
    }

    .faq-section__inner {
        max-width: 800px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
    }

    .faq-head {
        text-align: center;
        margin-bottom: 60px;
    }

    .faq-head__eyebrow {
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

    .faq-head__eyebrow::before,
    .faq-head__eyebrow::after {
        content: '';
        width: 22px;
        height: 1px;
        background: var(--pink);
        box-shadow: 0 0 8px rgba(7, 214, 160, 0.6);
    }

    .faq-head__title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: clamp(34px, 4.2vw, 48px);
        line-height: 1.08;
        color: var(--ink);
    }

    .faq-head__title span {
        color: var(--pink);
    }

    .faq-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .faq-item {
        border-bottom: 1px solid rgba(255, 255, 255, 0.04);
        transition: border-color 0.3s;
    }

    .faq-item:hover {
        border-color: rgba(7, 214, 160, 0.15);
    }

    .faq-question {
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

    .faq-question:hover {
        color: var(--pink);
    }

    .faq-question .icon {
        font-size: 24px;
        color: var(--pink);
        transition: transform 0.4s cubic-bezier(0.2, 0.9, 0.3, 1.2);
        flex-shrink: 0;
        margin-left: 16px;
    }

    .faq-item.active .faq-question .icon {
        transform: rotate(45deg);
    }

    .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.5s cubic-bezier(0.2, 0.9, 0.3, 1.2), opacity 0.4s ease, padding 0.4s ease;
        opacity: 0;
        padding: 0 0 0 0;
    }

    .faq-item.active .faq-answer {
        max-height: 200px;
        opacity: 1;
        padding: 0 0 24px 0;
    }

    .faq-answer p {
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        color: var(--muted);
        line-height: 1.7;
    }

    @media (max-width: 760px) {
        .faq-section {
            padding: 70px 5% 10px;
        }

        .faq-question {
            font-size: 15px;
            padding: 16px 0;
        }
    }
</style>

<!-- ============================================================
     PERFORMANCE + ACCESSIBILITY (non-visual / non-hero)
     - Suspend decorative CSS animations only outside the viewport.
     - Reduce permanent GPU-layer allocation on inactive sections.
     - Preserve all existing colors, fonts, spacing and animation styling.
============================================================ -->
<style>
    html.wolf-perf-ready :is(#marketEco, #servicesSection, #aboutSection,
        #workflowSection, #benefitsSection, #testimonialsSection, #faqSection)[data-wolf-visible="false"] *,
    html.wolf-perf-ready :is(#marketEco, #servicesSection, #aboutSection,
        #workflowSection, #benefitsSection, #testimonialsSection, #faqSection)[data-wolf-visible="false"] *::before,
    html.wolf-perf-ready :is(#marketEco, #servicesSection, #aboutSection,
        #workflowSection, #benefitsSection, #testimonialsSection, #faqSection)[data-wolf-visible="false"] *::after {
        animation-play-state: paused !important;
    }

    /* Keep the hero untouched. Section-wide permanent GPU promotion is expensive,
       particularly with the existing canvas, glass cards and video backgrounds. */
    html.wolf-perf-ready .page>section:not(#heroPin),
    html.wolf-perf-ready .service-card,
    html.wolf-perf-ready .benefit-card__icon {
        will-change: auto;
    }

    /* Section content is ready *before* it enters the viewport. The original
       typography, card appearance, hover effects and orbit geometry remain.
       Only the existing hidden entrance states are resolved in advance. */
    html.wolf-realtime-ready .market-card.wolf-revealed {
        opacity: 1;
        transition: opacity .28s ease-out;
    }

    html.wolf-realtime-ready .service-card.wolf-revealed {
        opacity: 1;
        transform: translateY(0) scale(1) rotateX(0deg);
        will-change: auto;
    }

    html.wolf-realtime-ready .service-card.wolf-revealed:hover {
        transform: translateY(-8px) scale(1.02) rotateX(0deg);
    }

    html.wolf-realtime-ready .benefit-card.wolf-revealed {
        opacity: 1;
        transform: translateY(0) scale(1);
    }

    html.wolf-realtime-ready :is(.benefits-head, .testimonials-head, .workflow-head).wolf-revealed {
        opacity: 1;
        transform: translateY(0);
        transition: transform .34s ease-out, opacity .34s ease-out;
    }

    @media (prefers-reduced-motion: reduce) {

        html.wolf-realtime-ready :is(.market-card, .service-card, .benefit-card,
            .benefits-head, .testimonials-head, .workflow-head).wolf-revealed {
            transition-duration: 0.01ms;
        }
    }

    /* The source design remains unchanged; visual feedback appears only for keyboard focus. */
    .faq-question:focus-visible,
    .about-content__cta:focus-visible,
    .service-card__cta a:focus-visible {
        outline: 2px solid var(--pink, #07d6a0);
        outline-offset: 4px;
        border-radius: 6px;
    }

    .faq-question,
    .about-content__cta,
    .service-card__cta a {
        touch-action: manipulation;
    }
</style>

<style>
    /* ================================================================
   WOLF COMMERCE V2.2 / FULL-WIDTH COMMERCE OS HERO
   Scope: #heroPin only. All downstream V2 components remain intact.
   ================================================================ */
    #heroPin.wc-hero {
        --hc-accent: #07d6a0;
        --hc-border: rgba(149, 213, 181, .16);
        --hc-text: #f2fff7;
        --hc-muted: #9db3ac;
        /* Keep #heroPin in normal document flow, even if a shared script sets inline position: fixed. */
        position: relative !important;
        display: block;
        box-sizing: border-box;
        width: 100%;
        height: auto;
        min-height: 0;
        margin: 0;
        padding: clamp(30px, 3.5vw, 56px) 0 clamp(52px, 5.1vw, 86px);
        overflow: hidden;
        isolation: isolate;
        contain: layout paint;
        will-change: auto;
        font-family: 'Poppins', sans-serif;
        color: var(--hc-text);
        background: radial-gradient(ellipse 52% 41% at 51% 26%, rgba(7, 214, 160, .105), transparent 90%),
            radial-gradient(ellipse 40% 66% at 0% 68%, rgba(4, 63, 49, .15), transparent 87%), #020706;
    }

    #heroPin.wc-hero,
    #heroPin.wc-hero *,
    #heroPin.wc-hero *::before,
    #heroPin.wc-hero *::after {
        box-sizing: border-box;
    }

    #heroPin .wc-hero__ambient {
        position: absolute;
        inset: 0;
        pointer-events: none;
        opacity: .66;
        background: linear-gradient(rgba(60, 165, 120, .028) 1px, transparent 1px), linear-gradient(90deg, rgba(60, 165, 120, .028) 1px, transparent 1px);
        background-size: 76px 76px;
        mask-image: linear-gradient(to bottom, rgba(0, 0, 0, .5), #000 36%, transparent 94%);
    }

    #heroPin .wc-hero__ambient::after {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse 62% 57% at 50% 25%, rgba(7, 214, 160, .06), transparent 76%);
    }

    /* Compatibility selectors remain resolvable for the unknown renderer in the
   shared includes. The legacy drawing is not displayed by this page. */
    #heroPin .wc-hero__legacy {
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        width: 1px !important;
        height: 1px !important;
        overflow: hidden !important;
        opacity: 0 !important;
        visibility: hidden !important;
        pointer-events: none !important;
        z-index: -1 !important;
        contain: strict !important;
    }

    #heroPin .wc-hero__legacy .wolf-wrap,
    #heroPin .wc-hero__legacy #wolfCanvas,
    #heroPin .wc-hero__legacy #marqueeWrapper,
    #heroPin .wc-hero__legacy #heroBottomCopy {
        position: absolute !important;
        inset: 0 !important;
        width: 1px !important;
        height: 1px !important;
        overflow: hidden !important;
        visibility: hidden !important;
        opacity: 0 !important;
        transform: none !important;
        pointer-events: none !important;
    }

    #heroPin .wc-hero__inner {
        width: min(1450px, calc(100% - clamp(28px, 5.6vw, 112px)));
        margin: 94px auto 0px !important;
        position: relative;
        z-index: 1;
        display: block;
        max-width: none;
    }

    #heroPin .wc-hero__visual {
        position: relative;
        min-width: 0;
        padding: 0;
        perspective: none;
    }

    #heroPin .wc-hero__visual::before {
        content: '';
        position: absolute;
        inset: 4% 4% 35%;
        pointer-events: none;
        background: radial-gradient(ellipse, rgba(7, 214, 160, .1), transparent 78%);
        filter: blur(30px);
    }

    #heroPin .wc-hero__window {
        position: relative;
        width: 100%;
        min-width: 0;
        overflow: hidden;
        border: 1px solid rgba(7, 214, 160, .27);
        border-radius: 22px;
        background: linear-gradient(135deg, #121e18 0%, #08110d 40%, #0c1812 100%);
        box-shadow: 0 28px 95px rgba(0, 0, 0, .53), 0 0 0 1px rgba(255, 255, 255, .025), inset 0 1px rgba(255, 255, 255, .06);
        transform: none;
        transition: border-color .3s ease, box-shadow .3s ease;
    }

    #heroPin .wc-hero__window * {
        min-width: 0;
    }

    #heroPin .wc-hero__window::before {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        top: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent 8%, rgba(7, 214, 160, .72), transparent 90%);
        z-index: 3;
        pointer-events: none;
    }

    #heroPin .wc-hero__topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        min-height: 72px;
        padding: 15px clamp(18px, 2.35vw, 34px);
        border-bottom: 1px solid var(--hc-border);
        background: linear-gradient(90deg, rgba(7, 214, 160, .05), rgba(255, 255, 255, .011) 55%, transparent);
    }

    #heroPin .wc-hero__appbrand {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    #heroPin .wc-hero__brandmark {
        display: grid;
        place-items: center;
        flex: none;
        width: 42px;
        height: 42px;
        border-radius: 11px;
        background: linear-gradient(135deg, #08deb0, #075640);
        color: #00170d;
        font: 800 26px/1 'Poppins', sans-serif;
        letter-spacing: -.1em;
        box-shadow: inset 0 1px rgba(255, 255, 255, .16);
    }

    #heroPin .wc-hero__appbrand h1 {
        color: #f2fff8;
        font-size: clamp(13px, 1.1vw, 17px);
        line-height: 1.28;
        letter-spacing: .045em;
        font-weight: 700;
        margin: 0;
    }

    #heroPin .wc-hero__appbrand small {
        display: block;
        margin-top: 3px;
        color: #91af9e;
        font-size: 10px;
        letter-spacing: .095em;
        text-transform: uppercase;
    }

    #heroPin .wc-hero__status-cluster {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 11px;
        flex-wrap: wrap;
    }

    #heroPin .wc-hero__sync-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: 1px solid rgba(7, 214, 160, .22);
        background: rgba(7, 214, 160, .055);
        border-radius: 999px;
        padding: 7px 11px;
        color: #a5e4c9;
        font-size: 10px;
    }

    #heroPin .wc-hero__demo-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #a9e2cb;
        font: 600 10px/1.5 'Poppins', sans-serif;
        letter-spacing: .02em;
        text-align: right;
    }

    #heroPin .wc-hero__pulse {
        display: inline-block;
        height: 7px;
        width: 7px;
        flex: none;
        border-radius: 50%;
        background: #07d6a0;
        box-shadow: 0 0 0 4px rgba(7, 214, 160, .07);
        animation: wc-hero-breathe 3.5s ease-in-out infinite;
    }

    @keyframes wc-hero-breathe {
        50% {
            box-shadow: 0 0 0 8px rgba(7, 214, 160, .015);
        }
    }

    #heroPin .wc-hero__inside {
        padding: clamp(17px, 2.15vw, 32px);
    }

    #heroPin .wc-hero__workspace {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 19px;
    }

    #heroPin .wc-hero__workspace h2 {
        font-size: clamp(21px, 2.1vw, 32px);
        line-height: 1.16;
        letter-spacing: -.055em;
        margin: 5px 0 0;
        color: #f1fff7;
        font-weight: 600;
    }

    #heroPin .wc-hero__workspace p {
        font-size: clamp(10px, .95vw, 12px);
        line-height: 1.7;
        max-width: 710px;
        margin: 7px 0 0;
        color: #97b6a4;
    }

    #heroPin .wc-hero__overline {
        display: block;
        color: #7fbd9e;
        font: 700 10px/1.4 'Poppins', sans-serif;
        letter-spacing: .15em;
        text-transform: uppercase;
    }

    #heroPin .wc-hero__workspace-meta {
        flex: none;
        display: flex;
        align-items: center;
        gap: 8px;
        color: #91baa7;
        border: 1px solid rgba(255, 255, 255, .09);
        padding: 10px 13px;
        border-radius: 8px;
        background: rgba(255, 255, 255, .025);
        font-size: 11px;
    }

    #heroPin .wc-hero__workspace-meta svg {
        width: 16px;
        height: 16px;
        flex: none;
        color: #07d6a0;
    }

    #heroPin .wc-hero__markets {
        display: flex;
        gap: 8px;
        margin: 0 0 18px;
        padding: 2px 0 6px;
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: #326c54 transparent;
    }

    #heroPin .wc-hero__market {
        flex: 1 0 auto;
        min-height: 41px;
        padding: 9px 14px;
        border-radius: 9px;
        background: rgba(255, 255, 255, .024);
        border: 1px solid rgba(255, 255, 255, .105);
        color: #afc9bb;
        font: 600 11px 'Poppins', sans-serif;
        white-space: nowrap;
        cursor: pointer;
        transition: color .2s, background .2s, border-color .2s, box-shadow .2s;
    }

    #heroPin .wc-hero__market:hover,
    #heroPin .wc-hero__market[aria-pressed="true"] {
        border-color: rgba(7, 214, 160, .56);
        color: #e0fff2;
        background: linear-gradient(120deg, rgba(7, 214, 160, .18), rgba(7, 214, 160, .035));
        box-shadow: inset 0 1px rgba(7, 214, 160, .14);
    }

    #heroPin .wc-hero__market[aria-pressed="true"]::before {
        content: '';
        display: inline-block;
        width: 6px;
        height: 6px;
        background: #07d6a0;
        border-radius: 50%;
        margin-right: 8px;
        vertical-align: 2px;
    }

    /* Top-level KPI strip: IDs were moved, not duplicated; original simulation updates them. */
    #heroPin .wc-hero__kpis {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 13px;
    }

    #heroPin .wc-hero__kpi {
        position: relative;
        overflow: hidden;
        min-height: 116px;
        padding: 16px 17px;
        border: 1px solid rgba(255, 255, 255, .105);
        border-radius: 13px;
        background: linear-gradient(141deg, rgba(29, 57, 42, .68), rgba(10, 22, 15, .76));
    }

    #heroPin .wc-hero__kpi:nth-child(1) {
        background: linear-gradient(134deg, rgba(15, 85, 59, .52), rgba(12, 31, 20, .76));
        border-color: rgba(7, 214, 160, .30);
    }

    #heroPin .wc-hero__kpi::after {
        content: '';
        pointer-events: none;
        position: absolute;
        top: -56px;
        right: -52px;
        width: 125px;
        height: 125px;
        border-radius: 50%;
        border: 1px solid rgba(7, 214, 160, .09);
        box-shadow: 0 0 0 23px rgba(7, 214, 160, .018);
    }

    #heroPin .wc-hero__kpi-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    #heroPin .wc-hero__kpi-top span {
        font-size: 10px;
        color: #a8c2b3;
        letter-spacing: .025em;
        font-weight: 600;
    }

    #heroPin .wc-hero__kpi-icon {
        color: #58d7aa !important;
        border: 1px solid rgba(7, 214, 160, .17);
        background: rgba(7, 214, 160, .045);
        border-radius: 8px;
        display: grid !important;
        place-items: center;
        width: 28px;
        height: 28px;
        flex: none;
    }

    #heroPin .wc-hero__kpi-icon svg {
        width: 16px;
        height: 16px;
        stroke: currentColor;
        fill: none;
        stroke-width: 1.6;
    }

    #heroPin .wc-hero__kpi-value {
        display: block;
        margin: 10px 0 1px;
        color: #f2fff7;
        font-size: clamp(24px, 2.1vw, 34px);
        line-height: 1.12;
        font-weight: 600;
        letter-spacing: -.055em;
        font-variant-numeric: tabular-nums;
    }

    #heroPin .wc-hero__kpi-note {
        font-size: 9px;
        color: #78ad94;
        display: flex;
        align-items: center;
        gap: 7px;
        margin-top: 4px;
    }

    #heroPin .wc-hero__kpi-note::before {
        content: '';
        display: inline-block;
        width: 5px;
        height: 5px;
        flex: none;
        background: #07d6a0;
        border-radius: 50%;
    }

    /* Primary analytical row: chart is visually dominant and activity is secondary. */
    #heroPin .wc-hero__modules {
        display: grid;
        grid-template-columns: minmax(0, 1.85fr) minmax(290px, .87fr);
        gap: 13px;
        align-items: stretch;
    }

    #heroPin .wc-hero__module {
        border: 1px solid rgba(255, 255, 255, .10);
        border-radius: 13px;
        background: linear-gradient(145deg, rgba(27, 49, 35, .57), rgba(6, 17, 11, .82));
        padding: 18px 20px;
        min-width: 0;
    }

    #heroPin .wc-hero__module-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
    }

    #heroPin .wc-hero__module h3 {
        color: #e7fcf0;
        margin: 0;
        font-weight: 600;
        font-size: clamp(12px, 1vw, 15px);
        letter-spacing: -.018em;
        line-height: 1.35;
    }

    #heroPin .wc-hero__module-note {
        font-size: 10px;
        color: #84b49b;
        white-space: nowrap;
    }

    #heroPin .wc-hero__chart-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        margin: -1px 0 5px;
        color: #829e8f;
        font-size: 10px;
    }

    #heroPin .wc-hero__ranges {
        display: flex;
        gap: 4px;
        flex: none;
    }

    #heroPin .wc-hero__range {
        border: 1px solid transparent;
        background: transparent;
        padding: 6px 10px;
        border-radius: 6px;
        color: #8fae9e;
        font: 600 10px 'Poppins', sans-serif;
        cursor: pointer;
    }

    #heroPin .wc-hero__range:hover {
        color: #ddffee;
    }

    #heroPin .wc-hero__range[aria-pressed="true"] {
        border-color: rgba(7, 214, 160, .21);
        background: rgba(7, 214, 160, .15);
        color: #baf9e2;
    }

    #heroPin .wc-hero__chart-wrap {
        height: clamp(195px, 20vw, 296px);
        position: relative;
        min-height: 0;
    }

    #heroPin .wc-hero__chart {
        display: block;
        width: 100%;
        height: 100%;
        overflow: visible;
    }

    #heroPin .wc-hero__gridline {
        stroke: rgba(162, 223, 195, .13);
        stroke-width: 1;
        stroke-dasharray: 3 6;
    }

    #heroPin .wc-hero__chart-line {
        fill: none;
        stroke: #11e2aa;
        stroke-width: 2.9;
        stroke-linecap: round;
        stroke-linejoin: round;
        filter: drop-shadow(0 0 3px rgba(7, 214, 160, .3));
        transition: stroke-dashoffset .75s ease;
    }

    #heroPin .wc-hero__chart-area {
        fill: url(#wcHeroGradient);
        opacity: .85;
        transition: opacity .3s;
    }

    #heroPin .wc-hero__chart-point {
        fill: #081d15;
        stroke: #34edb6;
        stroke-width: 2.2;
        cursor: pointer;
        outline: none;
    }

    #heroPin .wc-hero__chart-point:hover,
    #heroPin .wc-hero__chart-point:focus {
        fill: #73f9ca;
        stroke: #dffdf2;
        stroke-width: 3;
    }

    #heroPin .wc-hero__tooltip {
        position: absolute;
        bottom: 22px;
        left: 50%;
        transform: translateX(-50%);
        pointer-events: none;
        opacity: 0;
        transition: opacity .12s;
        background: #14392c;
        border: 1px solid #339876;
        color: #e7fff3;
        font-size: 10px;
        padding: 8px 10px;
        border-radius: 7px;
        white-space: nowrap;
        max-width: 96%;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    #heroPin .wc-hero__tooltip.is-visible {
        opacity: 1;
    }

    #heroPin .wc-hero__axis {
        display: flex;
        justify-content: space-between;
        color: #749e87;
        font: 500 10px 'Poppins', sans-serif;
        margin-top: 3px;
    }

    #heroPin .wc-hero__feed {
        display: flex;
        flex-direction: column;
        min-height: 0;
    }

    #heroPin .wc-hero__feed-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 12px;
        flex: 1;
    }

    #heroPin .wc-hero__event {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        min-width: 0;
        animation: wc-hero-event-in .35s ease both;
    }

    #heroPin .wc-hero__event-dot {
        height: 7px;
        width: 7px;
        flex: none;
        border-radius: 100%;
        background: #07d6a0;
        box-shadow: 0 0 7px rgba(7, 214, 160, .28);
        margin-top: 6px;
    }

    #heroPin .wc-hero__event--muted .wc-hero__event-dot {
        background: #527a65;
        box-shadow: none;
    }

    #heroPin .wc-hero__event-copy span {
        display: block;
        color: #d6efe1;
        font-size: 11px;
        line-height: 1.55;
    }

    #heroPin .wc-hero__event-copy small {
        display: block;
        color: #7a9a86;
        font-size: 9px;
        margin-top: 3px;
    }

    @keyframes wc-hero-event-in {
        from {
            opacity: .3;
            transform: translateY(5px)
        }

        to {
            opacity: 1;
            transform: none
        }
    }

    #heroPin .wc-hero__feed-foot {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 10px;
        color: #9dc6ae;
        padding-top: 13px;
        margin-top: 14px;
        border-top: 1px solid rgba(255, 255, 255, .07);
    }

    #heroPin .wc-hero__feed-foot b {
        font-weight: 600;
        color: #d5ffec;
    }

    #heroPin .wc-hero__lower {
        display: grid;
        grid-template-columns: 1fr 1fr .98fr;
        gap: 13px;
        margin-top: 13px;
    }

    #heroPin .wc-hero__progress-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        color: #9bc7ae;
        font-size: 10px;
        margin-top: 20px;
    }

    #heroPin .wc-hero__bar {
        height: 7px;
        border-radius: 999px;
        background: #1a3328;
        overflow: hidden;
        margin: 9px 0 15px;
    }

    #heroPin .wc-hero__bar span {
        display: block;
        height: 100%;
        border-radius: inherit;
        width: 25%;
        background: linear-gradient(90deg, #0c8b6b, #40eabb);
        transition: width .6s ease;
    }

    #heroPin .wc-hero__small-list {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        color: #8db4a0;
        font-size: 10px;
        margin-top: 9px;
    }

    #heroPin .wc-hero__small-list b {
        color: #d6ffee;
        font-size: 10px;
        font-weight: 600;
    }

    #heroPin .wc-hero__sparkbars {
        height: 61px;
        display: flex;
        align-items: end;
        gap: 8px;
        margin: 13px 0 12px;
    }

    #heroPin .wc-hero__sparkbars i {
        display: block;
        flex: 1;
        min-width: 0;
        height: 40%;
        border-radius: 4px 4px 0 0;
        background: linear-gradient(0deg, rgba(7, 214, 160, .13), #20d1a0);
        transition: height .5s ease;
    }

    #heroPin .wc-hero__routing-steps {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 6px;
        margin: 27px 0 17px;
    }

    #heroPin .wc-hero__routing-step {
        height: 8px;
        border-radius: 999px;
        background: #1d3b2a;
        border: 1px solid rgba(149, 211, 172, .08);
        transition: background .35s, border-color .35s, box-shadow .35s;
    }

    #heroPin .wc-hero__routing-step.is-active {
        background: #15c993;
        border-color: rgba(7, 214, 160, .56);
        box-shadow: 0 0 10px rgba(7, 214, 160, .23);
    }

    #heroPin .wc-hero__route-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        color: #98baa6;
        font-size: 10px;
    }

    #heroPin .wc-hero__route-summary b {
        color: #e5fff1;
        font-size: 11px;
        font-weight: 600;
    }

    #heroPin .wc-hero__footer {
        display: flex;
        justify-content: space-between;
        gap: 13px;
        align-items: center;
        padding: 14px clamp(18px, 2.35vw, 34px);
        border-top: 1px solid rgba(255, 255, 255, .075);
        color: #83ae99;
        font-size: 10px;
        letter-spacing: .01em;
    }

    #heroPin .wc-hero__footer b {
        color: #adf3d2;
        font-weight: 600;
    }

    #heroPin .wc-hero__market:focus-visible,
    #heroPin .wc-hero__range:focus-visible,
    #heroPin .wc-hero__chart-point:focus-visible {
        outline: 2px solid #d6ffeb;
        outline-offset: 3px;
    }

    /* Tablets retain the same modules, rearranged for a deliberate SaaS layout. */
    @media (max-width:1279px) {
        #heroPin.wc-hero {
            padding-top: 30px;
        }

        #heroPin .wc-hero__inner {
            width: calc(100% - 46px);
        }

        #heroPin .wc-hero__inside {
            padding: 21px;
        }

        #heroPin .wc-hero__modules {
            grid-template-columns: minmax(0, 1.6fr) minmax(250px, 1fr);
        }

        #heroPin .wc-hero__lower {
            gap: 10px;
        }

        #heroPin .wc-hero__module {
            padding: 15px;
        }
    }

    @media (max-width:1023px) {
        #heroPin .wc-hero__kpis {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        #heroPin .wc-hero__modules {
            grid-template-columns: minmax(0, 1fr);
        }

        #heroPin .wc-hero__feed-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        #heroPin .wc-hero__chart-wrap {
            height: 255px;
        }

        #heroPin .wc-hero__lower {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        #heroPin .wc-hero__lower> :last-child {
            grid-column: 1 / -1;
        }
    }

    @media (max-width:767px) {
        #heroPin.wc-hero {
            padding: 20px 0 58px;
        }

        #heroPin .wc-hero__inner {
            width: calc(100% - 26px);
        }

        #heroPin .wc-hero__window {
            border-radius: 15px;
        }

        #heroPin .wc-hero__topbar {
            min-height: 68px;
            padding: 12px 13px;
            gap: 9px;
        }

        #heroPin .wc-hero__brandmark {
            width: 34px;
            height: 34px;
            font-size: 22px;
            border-radius: 8px;
        }

        #heroPin .wc-hero__appbrand {
            gap: 8px;
        }

        #heroPin .wc-hero__appbrand h1 {
            font-size: 12px;
            letter-spacing: 0;
        }

        #heroPin .wc-hero__appbrand small {
            font-size: 8px;
            letter-spacing: .02em;
        }

        #heroPin .wc-hero__status-cluster {
            gap: 5px;
        }

        #heroPin .wc-hero__sync-chip {
            display: none;
        }

        #heroPin .wc-hero__demo-label {
            font-size: 9px;
            max-width: 122px;
        }

        #heroPin .wc-hero__inside {
            padding: 13px 11px;
        }

        #heroPin .wc-hero__workspace {
            margin-bottom: 13px;
            gap: 10px;
        }

        #heroPin .wc-hero__workspace h2 {
            font-size: 20px;
        }

        #heroPin .wc-hero__workspace p {
            font-size: 10px;
        }

        #heroPin .wc-hero__workspace-meta {
            display: none;
        }

        #heroPin .wc-hero__overline {
            font-size: 9px;
        }

        #heroPin .wc-hero__markets {
            margin-bottom: 12px;
            gap: 6px;
        }

        #heroPin .wc-hero__market {
            font-size: 10px;
            padding: 8px 11px;
            min-height: 38px;
        }

        #heroPin .wc-hero__kpis {
            gap: 8px;
            margin-bottom: 10px;
        }

        #heroPin .wc-hero__kpi {
            min-height: 108px;
            padding: 12px;
        }

        #heroPin .wc-hero__kpi-value {
            font-size: 24px;
        }

        #heroPin .wc-hero__kpi-top span {
            font-size: 9px;
        }

        #heroPin .wc-hero__kpi-icon {
            width: 25px;
            height: 25px;
        }

        #heroPin .wc-hero__kpi-icon svg {
            width: 14px;
            height: 14px;
        }

        #heroPin .wc-hero__kpi-note {
            font-size: 8px;
        }

        #heroPin .wc-hero__modules {
            gap: 9px;
        }

        #heroPin .wc-hero__module {
            padding: 13px;
        }

        #heroPin .wc-hero__module-head {
            margin-bottom: 10px;
        }

        #heroPin .wc-hero__chart-wrap {
            height: 193px;
        }

        #heroPin .wc-hero__feed-list {
            gap: 13px;
        }

        #heroPin .wc-hero__feed {
            min-height: 160px;
        }

        #heroPin .wc-hero__lower {
            gap: 9px;
            margin-top: 9px;
        }

        #heroPin .wc-hero__footer {
            padding: 12px;
            color: #86ab96;
            font-size: 9px;
            flex-wrap: wrap;
        }
    }

    @media (max-width:420px) {
        #heroPin .wc-hero__topbar {
            padding: 10px 11px;
        }

        #heroPin .wc-hero__appbrand h1 {
            font-size: 11px;
        }

        #heroPin .wc-hero__demo-label {
            font-size: 8px;
            max-width: 109px;
        }

        #heroPin .wc-hero__lower {
            grid-template-columns: minmax(0, 1fr);
        }

        #heroPin .wc-hero__lower> :last-child {
            grid-column: auto;
        }

        #heroPin .wc-hero__chart-wrap {
            height: 165px;
        }

        #heroPin .wc-hero__feed-list {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        #heroPin .wc-hero__event-copy span {
            font-size: 10px;
        }
    }

    @media (max-width:355px) {
        #heroPin .wc-hero__demo-label {
            font-size: 7.5px;
            max-width: 95px;
        }

        #heroPin .wc-hero__appbrand h1 {
            font-size: 10px;
        }

        #heroPin .wc-hero__appbrand small {
            font-size: 7.5px;
        }

        #heroPin .wc-hero__kpi-value {
            font-size: 22px;
        }

        #heroPin .wc-hero__kpi {
            padding: 10px;
        }

        #heroPin .wc-hero__market {
            font-size: 9px;
        }

        #heroPin .wc-hero__chart-wrap {
            height: 153px;
        }
    }

    @media (prefers-reduced-motion:reduce) {

        #heroPin .wc-hero__pulse,
        #heroPin .wc-hero__event {
            animation: none !important;
        }

        #heroPin .wc-hero__bar span,
        #heroPin .wc-hero__sparkbars i,
        #heroPin .wc-hero__chart-line,
        #heroPin .wc-hero__routing-step {
            transition: none !important;
        }
    }
</style>

<!-- Database-backed illustrative sales display: scoped to the existing first hero KPI. -->
<style>
    #heroPin.wc-hero .wc-hero__kpi:first-child .wc-hero__kpi-value {
        font-size: clamp(19px, 1.72vw, 29px);
        letter-spacing: -0.055em;
        font-variant-numeric: tabular-nums;
        overflow-wrap: anywhere;
    }

    @media (max-width: 760px) {
        #heroPin.wc-hero .wc-hero__kpi:first-child .wc-hero__kpi-value {
            font-size: clamp(16px, 4.3vw, 23px);
        }
    }
</style>

<!-- V2.2 / Full-width Wolf Commerce OS — the dashboard is the entire hero. -->
<section class="hero-pin wc-hero" id="heroPin" aria-labelledby="wcHeroTitle">
    <div class="wc-hero__ambient" aria-hidden="true"></div>
    <div class="wc-hero__inner">
        <div class="wc-hero__visual">
            <div class="wc-hero__window" id="wcHeroWindow" aria-label="Interactive preview of a simulated multi-marketplace operations dashboard">
                <div class="wc-hero__topbar">
                    <div class="wc-hero__appbrand">
                        <span class="wc-hero__brandmark" aria-hidden="true">W</span>
                        <span>
                            <h1 id="wcHeroTitle">WOLF COMMERCE OS</h1><small>Intelligent Multi-Marketplace Operations</small>
                        </span>
                    </div>
                    <div class="wc-hero__status-cluster">
                        <span class="wc-hero__demo-label" id="wcHeroSalesSource">Interactive Preview — Simulated Data</span>
                    </div>
                </div>
                <div class="wc-hero__inside">
                    <div class="wc-hero__workspace">
                        <div>
                            <span class="wc-hero__overline">Commerce Intelligence / Operations Overview</span>
                            <h2 id="wcHeroMarketTitle" aria-live="polite" aria-atomic="true">Amazon Operations</h2>
                            <p id="wcHeroMarketDescription">Listing, stock and fulfillment coordination for a sample Amazon storefront.</p>
                        </div>
                        <span class="wc-hero__workspace-meta" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7" rx="1" />
                                <rect x="14" y="3" width="7" height="7" rx="1" />
                                <rect x="3" y="14" width="7" height="7" rx="1" />
                                <rect x="14" y="14" width="7" height="7" rx="1" />
                            </svg>
                            Unified operation preview
                        </span>
                    </div>
                    <div class="wc-hero__markets" role="group" aria-label="Select a simulated marketplace">
                        <button type="button" class="wc-hero__market" data-wc-hero-market="amazon" aria-pressed="true">Amazon</button>
                        <button type="button" class="wc-hero__market" data-wc-hero-market="walmart" aria-pressed="false">Walmart</button>
                        <button type="button" class="wc-hero__market" data-wc-hero-market="shopify" aria-pressed="false">Shopify</button>
                        <button type="button" class="wc-hero__market" data-wc-hero-market="tiktok" aria-pressed="false">TikTok Shop</button>
                        <button type="button" class="wc-hero__market" data-wc-hero-market="ebay" aria-pressed="false">eBay</button>
                        <button type="button" class="wc-hero__market" data-wc-hero-market="etsy" aria-pressed="false">Etsy</button>
                    </div>

                    <div class="wc-hero__kpis" aria-label="Illustrative operation key performance indicators">
                        <div class="wc-hero__kpi">
                            <div class="wc-hero__kpi-top"><span>Sales overview</span><span class="wc-hero__kpi-icon" aria-hidden="true"><svg viewBox="0 0 24 24">
                                        <path d="M3 18l6-6 4 3 8-10" />
                                        <path d="M16 5h5v5" />
                                    </svg></span></div>
                            <b id="wcHeroRevenue" class="wc-hero__kpi-value">$1,763,218.00</b>
                            <small class="wc-hero__kpi-note" id="wcHeroKpiPeriod">Illustrative sales · initializing</small>
                        </div>
                        <div class="wc-hero__kpi">
                            <div class="wc-hero__kpi-top"><span>Orders processed</span><span class="wc-hero__kpi-icon" aria-hidden="true"><svg viewBox="0 0 24 24">
                                        <path d="M3 7l9-4 9 4v10l-9 4-9-4z" />
                                        <path d="M3 7l9 4 9-4m-9 4v10" />
                                    </svg></span></div>
                            <b id="wcHeroOrders" class="wc-hero__kpi-value">318</b>
                            <small class="wc-hero__kpi-note">Illustrative order events</small>
                        </div>
                        <div class="wc-hero__kpi">
                            <div class="wc-hero__kpi-top"><span>Inventory availability</span><span class="wc-hero__kpi-icon" aria-hidden="true"><svg viewBox="0 0 24 24">
                                        <rect x="3" y="4" width="18" height="16" rx="2" />
                                        <path d="M3 10h18M8 15h8" />
                                    </svg></span></div>
                            <b id="wcHeroStock" class="wc-hero__kpi-value">642</b>
                            <small class="wc-hero__kpi-note" id="wcHeroInventoryNote">Sample stock • sync queued</small>
                        </div>
                        <div class="wc-hero__kpi">
                            <div class="wc-hero__kpi-top"><span>Marketplace channels</span><span class="wc-hero__kpi-icon" aria-hidden="true"><svg viewBox="0 0 24 24">
                                        <circle cx="5" cy="12" r="2" />
                                        <circle cx="19" cy="6" r="2" />
                                        <circle cx="19" cy="18" r="2" />
                                        <path d="M7 11l10-4M7 13l10 4" />
                                    </svg></span></div>
                            <b class="wc-hero__kpi-value">06</b>
                            <small class="wc-hero__kpi-note" id="wcHeroCurrentChannel">Viewing Amazon sample</small>
                        </div>
                    </div>

                    <div class="wc-hero__modules">
                        <div class="wc-hero__module wc-hero__analytics">
                            <div class="wc-hero__module-head">
                                <div><span class="wc-hero__overline">Synthetic commerce analytics</span>
                                    <h3>Order &amp; Revenue Analytics</h3>
                                </div>
                                <div class="wc-hero__ranges" role="group" aria-label="Select analytics period">
                                    <button type="button" class="wc-hero__range" data-wc-hero-range="7" aria-pressed="true">7D</button>
                                    <button type="button" class="wc-hero__range" data-wc-hero-range="30" aria-pressed="false">30D</button>
                                    <button type="button" class="wc-hero__range" data-wc-hero-range="90" aria-pressed="false">90D</button>
                                </div>
                            </div>
                            <div class="wc-hero__chart-meta"><span id="wcHeroChartCaption">Illustrative activity trend</span><span>Order volume / Example</span></div>
                            <div class="wc-hero__chart-wrap">
                                <svg id="wcHeroChart" class="wc-hero__chart" viewBox="0 0 480 170" preserveAspectRatio="none" role="group" aria-label="Synthetic order activity trend for the chosen marketplace and date range">
                                    <defs>
                                        <linearGradient id="wcHeroGradient" x1="0" x2="0" y1="0" y2="1">
                                            <stop offset="0%" stop-color="#07d6a0" stop-opacity=".28" />
                                            <stop offset="100%" stop-color="#07d6a0" stop-opacity="0" />
                                        </linearGradient>
                                    </defs>
                                    <g aria-hidden="true">
                                        <line class="wc-hero__gridline" x1="10" x2="470" y1="30" y2="30" />
                                        <line class="wc-hero__gridline" x1="10" x2="470" y1="84" y2="84" />
                                        <line class="wc-hero__gridline" x1="10" x2="470" y1="138" y2="138" />
                                    </g>
                                    <path id="wcHeroChartArea" class="wc-hero__chart-area" d="M 10 138 L 470 138 L 470 160 L 10 160 Z" aria-hidden="true" />
                                    <path id="wcHeroChartLine" class="wc-hero__chart-line" d="M 10 138 L 470 138" aria-hidden="true" />
                                    <g id="wcHeroChartPoints"></g>
                                </svg>
                                <div id="wcHeroTooltip" class="wc-hero__tooltip" aria-hidden="true"></div>
                            </div>
                            <div class="wc-hero__axis" aria-hidden="true"><span id="wcHeroAxisStart">Day 1</span><span id="wcHeroAxisEnd">Day 7</span></div>
                        </div>
                        <div class="wc-hero__module wc-hero__feed">
                            <div class="wc-hero__module-head">
                                <div><span class="wc-hero__overline">Example event stream</span>
                                    <h3>Automation Activity</h3>
                                </div><span class="wc-hero__pulse" aria-hidden="true"></span>
                            </div>
                            <ul class="wc-hero__feed-list" id="wcHeroFeed" aria-label="Illustrative automation events">
                                <li class="wc-hero__event"><i class="wc-hero__event-dot" aria-hidden="true"></i>
                                    <div class="wc-hero__event-copy"><span>Order routed</span><small>Sample event · Step 01</small></div>
                                </li>
                                <li class="wc-hero__event wc-hero__event--muted"><i class="wc-hero__event-dot" aria-hidden="true"></i>
                                    <div class="wc-hero__event-copy"><span>Inventory synchronized</span><small>Sample event · Step 02</small></div>
                                </li>
                                <li class="wc-hero__event wc-hero__event--muted"><i class="wc-hero__event-dot" aria-hidden="true"></i>
                                    <div class="wc-hero__event-copy"><span>Fulfillment queued</span><small>Sample event · Step 03</small></div>
                                </li>
                                <li class="wc-hero__event wc-hero__event--muted"><i class="wc-hero__event-dot" aria-hidden="true"></i>
                                    <div class="wc-hero__event-copy"><span>Campaign reviewed</span><small>Sample event · Step 04</small></div>
                                </li>
                            </ul>
                            <div class="wc-hero__feed-foot"><span class="wc-hero__pulse" aria-hidden="true"></span><b>Automation preview</b> · State-driven updates</div>
                        </div>
                    </div>

                    <div class="wc-hero__lower">
                        <div class="wc-hero__module">
                            <div class="wc-hero__module-head">
                                <h3>Inventory &amp; Fulfillment</h3><span class="wc-hero__module-note">Simulated</span>
                            </div>
                            <span class="wc-hero__overline" id="wcHeroStage">Order received · scanning catalog</span>
                            <div class="wc-hero__progress-header"><span>Fulfillment workflow</span><span id="wcHeroProgressText">25%</span></div>
                            <div class="wc-hero__bar"><span id="wcHeroProgressBar" style="width:25%"></span></div>
                            <div class="wc-hero__small-list"><span>Selected channel <b id="wcHeroRouteChannel">Amazon</b></span><span>Sync <b id="wcHeroSync">In queue</b></span></div>
                        </div>
                        <div class="wc-hero__module">
                            <div class="wc-hero__module-head">
                                <h3>PPC &amp; Optimization</h3><span class="wc-hero__module-note">Simulated</span>
                            </div>
                            <span class="wc-hero__overline" id="wcHeroCampaign">Campaign pacing review</span>
                            <div class="wc-hero__sparkbars" id="wcHeroSparkBars" aria-hidden="true"><i style="height:37%"></i><i style="height:60%"></i><i style="height:43%"></i><i style="height:75%"></i><i style="height:55%"></i><i style="height:86%"></i><i style="height:68%"></i></div>
                            <div class="wc-hero__small-list"><span>Optimization</span><b id="wcHeroCampaignStatus">Review scheduled</b></div>
                        </div>
                        <div class="wc-hero__module">
                            <div class="wc-hero__module-head">
                                <h3>Order Routing</h3><span class="wc-hero__module-note">Illustrative</span>
                            </div>
                            <span class="wc-hero__overline">Connected commerce workflow</span>
                            <div class="wc-hero__routing-steps" aria-hidden="true"><span class="wc-hero__routing-step is-active" data-wc-hero-step="0"></span><span class="wc-hero__routing-step" data-wc-hero-step="1"></span><span class="wc-hero__routing-step" data-wc-hero-step="2"></span><span class="wc-hero__routing-step" data-wc-hero-step="3"></span></div>
                            <div class="wc-hero__route-summary"><span>Current operation</span><b id="wcHeroRoutingStage">01 / Order received</b></div>
                            <div class="wc-hero__small-list"><span>Queue status</span><b id="wcHeroRoutingStatus">Awaiting stock check</b></div>
                        </div>
                    </div>
                </div>
                <!-- <div class="wc-hero__footer"><span>DEMO ENVIRONMENT · No marketplace accounts connected</span><b id="wcHeroFooterStatus">Illustrative workflow active</b></div> -->
            </div>
        </div>
    </div>
    <!-- External renderer compatibility: preserved from the original source.
         This is not displayed and the new hero does not initialize it. -->
    <div class="wc-hero__legacy" aria-hidden="true" data-wolf-legacy="dormant">
        <div class="wolf-glow"></div>
        <div class="wolf-wrap"><canvas class="wolf-canvas" id="wolfCanvas" width="1" height="1"></canvas></div>
        <div class="hero-overlay"></div>
        <div class="grain"></div>
        <div class="marquee-wrapper" id="marqueeWrapper">
            <div class="marquee-track" id="marqueeTrack">
                <span>We Don't Follow Markets. <span class="highlight">We Hunt Them.</span></span>
                <span>We Don't Follow Markets. <span class="highlight">We Hunt Them.</span></span>
            </div>
        </div>
        <div class="hero-bottom-copy" id="heroBottomCopy">
            <h2>Built to Lead the Digital Pack.</h2>
        </div>
        <div class="scroll-cue"><span class="line"></span>Scroll</div>
    </div>
</section>

<!-- =================================================================
     SECTION 2 — MARKETPLACE ECOSYSTEM
================================================================== -->
<section class="market-eco" id="marketEco">
    <div class="market-eco__bg">
        <canvas id="marketEcoCanvas"></canvas>
    </div>

    <div class="market-eco__inner">
        <div class="market-eco__head">
            <span class="market-eco__eyebrow">One Pack. Every Marketplace.</span>
            <h2 class="market-eco__title">The Marketplace <span>Ecosystem</span></h2>
            <p class="market-eco__desc">
                A single automation core, wired into six hunting grounds.
                Amazon, Walmart, Shopify, TikTok Shop, eBay and Etsy — managed,
                synced and scaled from one command center.
            </p>
        </div>

        <div class="market-eco__stage" id="marketEcoStage">
            <div class="market-eco__orbit" id="marketEcoOrbit">
                <div class="market-ray" data-market="amazon"></div>
                <div class="market-ray" data-market="walmart"></div>
                <div class="market-ray" data-market="shopify"></div>
                <div class="market-ray" data-market="tiktok"></div>
                <div class="market-ray" data-market="ebay"></div>
                <div class="market-ray" data-market="etsy"></div>

                <div class="market-eco__core" aria-hidden="true">
                    <div class="market-eco__core-ring market-eco__core-ring--2"></div>
                    <div class="market-eco__core-ring market-eco__core-ring--1"></div>
                    <div class="market-eco__core-pulse"></div>
                    <div class="market-eco__core-dot"></div>
                </div>

                <div class="market-eco__grid">
                    <div class="market-card" data-market="amazon">
                        <div class="market-card__inner">
                            <span class="market-card__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M4 15.5c4.8 3 11.2 3 16 0" stroke="#07D6A0" stroke-width="1.6" stroke-linecap="round" />
                                    <path d="M17 14.2c1.4-.3 2.6-.7 3-1-.2 1.4-.7 2.9-1.3 3.6-.2.2-.4.1-.3-.1.3-.7.5-1.9.4-2.1-.1-.2-1 0-1.8.2-.2 0-.2-.5 0-.6Z" fill="#07D6A0" />
                                    <path d="M8.6 12.2V8.9c0-1.5 1.1-2.4 2.9-2.4 1.7 0 2.8.9 2.8 2.3v.3c0 .9-.4 1.4-1.3 1.9l-1.2.6c-.6.3-.8.6-.8 1.1v.2h3.2" stroke="#fff" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span class="market-card__meta">
                                <span class="market-card__name">Amazon</span>
                                <span class="market-card__tag">Automation</span>
                            </span>
                        </div>
                    </div>

                    <div class="market-card" data-market="walmart">
                        <div class="market-card__inner">
                            <span class="market-card__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M12 4v16M4 12h16M6.5 6.5l11 11M17.5 6.5l-11 11" stroke="#07D6A0" stroke-width="1.6" stroke-linecap="round" />
                                    <circle cx="12" cy="12" r="2.4" fill="#fff" />
                                </svg>
                            </span>
                            <span class="market-card__meta">
                                <span class="market-card__name">Walmart</span>
                                <span class="market-card__tag">Automation</span>
                            </span>
                        </div>
                    </div>

                    <div class="market-card" data-market="shopify">
                        <div class="market-card__inner">
                            <span class="market-card__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M7 8.5 8 5h8l1 3.5" stroke="#07D6A0" stroke-width="1.6" stroke-linejoin="round" />
                                    <path d="M6 8.5h12l-1 11H7L6 8.5Z" stroke="#fff" stroke-width="1.4" stroke-linejoin="round" />
                                    <path d="M9.5 11.5c0-1 .9-1.4 1.9-1 1 .4 1.9.1 1.9-1" stroke="#07D6A0" stroke-width="1.3" stroke-linecap="round" />
                                </svg>
                            </span>
                            <span class="market-card__meta">
                                <span class="market-card__name">Shopify</span>
                                <span class="market-card__tag">Automation</span>
                            </span>
                        </div>
                    </div>

                    <div class="market-card" data-market="tiktok">
                        <div class="market-card__inner">
                            <span class="market-card__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M14 4.5c.5 2.1 2 3.4 4.2 3.6v2.7c-1.5 0-2.9-.4-4.1-1.2v5.6c0 3-2.4 5-5.1 4.6-2.1-.3-3.7-2-3.9-4.1-.2-2.7 1.9-5 4.6-5 .3 0 .6 0 .9.1v2.8a2.1 2.1 0 1 0 1.6 2V4.5H14Z" stroke="#07D6A0" stroke-width="1.3" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span class="market-card__meta">
                                <span class="market-card__name">TikTok Shop</span>
                                <span class="market-card__tag">Automation</span>
                            </span>
                        </div>
                    </div>

                    <div class="market-card" data-market="ebay">
                        <div class="market-card__inner">
                            <span class="market-card__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <circle cx="6.5" cy="13" r="2.6" stroke="#07D6A0" stroke-width="1.4" />
                                    <circle cx="12" cy="13" r="2.6" stroke="#fff" stroke-width="1.4" />
                                    <path d="M17 10.4c1.6 0 2.7 1.1 2.7 2.7 0 1.5-1 2.6-2.5 2.6-.8 0-1.4-.3-1.8-.8" stroke="#07D6A0" stroke-width="1.4" stroke-linecap="round" />
                                </svg>
                            </span>
                            <span class="market-card__meta">
                                <span class="market-card__name">eBay</span>
                                <span class="market-card__tag">Automation</span>
                            </span>
                        </div>
                    </div>

                    <div class="market-card" data-market="etsy">
                        <div class="market-card__inner">
                            <span class="market-card__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M8 5.5h8.5l-.6 3" stroke="#07D6A0" stroke-width="1.4" stroke-linecap="round" />
                                    <path d="M8 5.5v13" stroke="#fff" stroke-width="1.4" />
                                    <path d="M8 12h5.5" stroke="#fff" stroke-width="1.4" stroke-linecap="round" />
                                    <path d="M8 18.5h8.5l.6-3" stroke="#07D6A0" stroke-width="1.4" stroke-linecap="round" />
                                </svg>
                            </span>
                            <span class="market-card__meta">
                                <span class="market-card__name">Etsy</span>
                                <span class="market-card__tag">Automation</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =================================================================
     SECTION 3 — OUR AUTOMATION SERVICES
================================================================== -->
<section class="services-section" id="servicesSection">
    <div class="services-section__bg"></div>
    <div class="services-section__inner">
        <div class="services-head">
            <span class="services-head__eyebrow">Six Channels. One Core.</span>
            <h2 class="services-head__title">Our <span>Automation</span> Services</h2>
            <p class="services-head__desc">
                Purpose-built automation for the world's most powerful eCommerce platforms.
                Each service is engineered for speed, accuracy, and scale.
            </p>
        </div>

        <div class="services-grid" id="servicesGrid">
            <!-- Amazon -->
            <div class="service-card" data-service="amazon">
                <div class="service-card__particles">
                    <div class="service-card__particle" style="left:10%;top:20%;animation-delay:0s;"></div>
                    <div class="service-card__particle" style="left:70%;top:10%;animation-delay:2s;"></div>
                    <div class="service-card__particle" style="left:85%;top:70%;animation-delay:4s;"></div>
                    <div class="service-card__particle" style="left:20%;top:80%;animation-delay:6s;"></div>
                </div>
                <div class="service-card__icon">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M4 15.5c4.8 3 11.2 3 16 0" stroke="#07D6A0" stroke-width="1.6" stroke-linecap="round" />
                        <path d="M17 14.2c1.4-.3 2.6-.7 3-1-.2 1.4-.7 2.9-1.3 3.6-.2.2-.4.1-.3-.1.3-.7.5-1.9.4-2.1-.1-.2-1 0-1.8.2-.2 0-.2-.5 0-.6Z" fill="#07D6A0" />
                        <path d="M8.6 12.2V8.9c0-1.5 1.1-2.4 2.9-2.4 1.7 0 2.8.9 2.8 2.3v.3c0 .9-.4 1.4-1.3 1.9l-1.2.6c-.6.3-.8.6-.8 1.1v.2h3.2" stroke="#fff" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
                <h3 class="service-card__name">Amazon Automation</h3>
                <p class="service-card__desc">Full-spectrum Amazon management with AI-driven listing optimization, inventory sync, and PPC automation.</p>
                <span class="service-card__cta"><a href="amazon-automation.php" aria-label="Learn more about Amazon Automation" style="text-decoration: none;color: var(--pink);"> Learn More </a></span>
            </div>

            <!-- Walmart -->
            <div class="service-card" data-service="walmart">
                <div class="service-card__particles">
                    <div class="service-card__particle" style="left:15%;top:30%;animation-delay:1s;"></div>
                    <div class="service-card__particle" style="left:65%;top:15%;animation-delay:3s;"></div>
                    <div class="service-card__particle" style="left:75%;top:75%;animation-delay:5s;"></div>
                    <div class="service-card__particle" style="left:25%;top:85%;animation-delay:7s;"></div>
                </div>
                <div class="service-card__icon">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M12 4v16M4 12h16M6.5 6.5l11 11M17.5 6.5l-11 11" stroke="#07D6A0" stroke-width="1.6" stroke-linecap="round" />
                        <circle cx="12" cy="12" r="2.4" fill="#fff" />
                    </svg>
                </div>
                <h3 class="service-card__name">Walmart Automation</h3>
                <p class="service-card__desc">End-to-end Walmart Marketplace automation including catalog management, repricing, and fulfillment sync.</p>
                <span class="service-card__cta"><a href="walmart-automation.php" aria-label="Learn more about Walmart Automation" style="text-decoration: none;color: var(--pink);"> Learn More </a></span>
            </div>

            <!-- Shopify -->
            <div class="service-card" data-service="shopify">
                <div class="service-card__particles">
                    <div class="service-card__particle" style="left:20%;top:10%;animation-delay:0.5s;"></div>
                    <div class="service-card__particle" style="left:80%;top:25%;animation-delay:2.5s;"></div>
                    <div class="service-card__particle" style="left:70%;top:80%;animation-delay:4.5s;"></div>
                    <div class="service-card__particle" style="left:10%;top:75%;animation-delay:6.5s;"></div>
                </div>
                <div class="service-card__icon">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M7 8.5 8 5h8l1 3.5" stroke="#07D6A0" stroke-width="1.6" stroke-linejoin="round" />
                        <path d="M6 8.5h12l-1 11H7L6 8.5Z" stroke="#fff" stroke-width="1.4" stroke-linejoin="round" />
                        <path d="M9.5 11.5c0-1 .9-1.4 1.9-1 1 .4 1.9.1 1.9-1" stroke="#07D6A0" stroke-width="1.3" stroke-linecap="round" />
                    </svg>
                </div>
                <h3 class="service-card__name">Shopify Automation</h3>
                <p class="service-card__desc">Intelligent Shopify automation for product sync, order routing, and multi-channel inventory management.</p>
                <span class="service-card__cta"><a href="shopify-automation.php" aria-label="Learn more about Shopify Automation" style="text-decoration: none;color: var(--pink);"> Learn More </a></span>
            </div>

            <!-- TikTok Shop -->
            <div class="service-card" data-service="tiktok">
                <div class="service-card__particles">
                    <div class="service-card__particle" style="left:12%;top:40%;animation-delay:0.8s;"></div>
                    <div class="service-card__particle" style="left:78%;top:12%;animation-delay:2.8s;"></div>
                    <div class="service-card__particle" style="left:88%;top:68%;animation-delay:4.8s;"></div>
                    <div class="service-card__particle" style="left:18%;top:90%;animation-delay:6.8s;"></div>
                </div>
                <div class="service-card__icon">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M14 4.5c.5 2.1 2 3.4 4.2 3.6v2.7c-1.5 0-2.9-.4-4.1-1.2v5.6c0 3-2.4 5-5.1 4.6-2.1-.3-3.7-2-3.9-4.1-.2-2.7 1.9-5 4.6-5 .3 0 .6 0 .9.1v2.8a2.1 2.1 0 1 0 1.6 2V4.5H14Z" stroke="#07D6A0" stroke-width="1.3" stroke-linejoin="round" />
                    </svg>
                </div>
                <h3 class="service-card__name">TikTok Shop Automation</h3>
                <p class="service-card__desc">Streamline TikTok Shop operations with automated catalog sync, order fulfillment, and performance tracking.</p>
                <span class="service-card__cta"><a href="tiktok-shop-automation.php" aria-label="Learn more about TikTok Shop Automation" style="text-decoration: none;color: var(--pink);"> Learn More </a></span>
            </div>

            <!-- eBay -->
            <div class="service-card" data-service="ebay">
                <div class="service-card__particles">
                    <div class="service-card__particle" style="left:25%;top:18%;animation-delay:0.3s;"></div>
                    <div class="service-card__particle" style="left:72%;top:35%;animation-delay:2.3s;"></div>
                    <div class="service-card__particle" style="left:65%;top:85%;animation-delay:4.3s;"></div>
                    <div class="service-card__particle" style="left:8%;top:65%;animation-delay:6.3s;"></div>
                </div>
                <div class="service-card__icon">
                    <svg viewBox="0 0 24 24" fill="none">
                        <circle cx="6.5" cy="13" r="2.6" stroke="#07D6A0" stroke-width="1.4" />
                        <circle cx="12" cy="13" r="2.6" stroke="#fff" stroke-width="1.4" />
                        <path d="M17 10.4c1.6 0 2.7 1.1 2.7 2.7 0 1.5-1 2.6-2.5 2.6-.8 0-1.4-.3-1.8-.8" stroke="#07D6A0" stroke-width="1.4" stroke-linecap="round" />
                    </svg>
                </div>
                <h3 class="service-card__name">eBay Automation</h3>
                <p class="service-card__desc">Smart eBay automation covering listing management, dynamic repricing, and inventory synchronization.</p>
                <span class="service-card__cta"><a href="ebay-automation.php" aria-label="Learn more about eBay Automation" style="text-decoration: none;color: var(--pink);"> Learn More </a></span>
            </div>

            <!-- Etsy -->
            <div class="service-card" data-service="etsy">
                <div class="service-card__particles">
                    <div class="service-card__particle" style="left:18%;top:28%;animation-delay:0.6s;"></div>
                    <div class="service-card__particle" style="left:82%;top:18%;animation-delay:2.6s;"></div>
                    <div class="service-card__particle" style="left:90%;top:78%;animation-delay:4.6s;"></div>
                    <div class="service-card__particle" style="left:12%;top:82%;animation-delay:6.6s;"></div>
                </div>
                <div class="service-card__icon">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M8 5.5h8.5l-.6 3" stroke="#07D6A0" stroke-width="1.4" stroke-linecap="round" />
                        <path d="M8 5.5v13" stroke="#fff" stroke-width="1.4" />
                        <path d="M8 12h5.5" stroke="#fff" stroke-width="1.4" stroke-linecap="round" />
                        <path d="M8 18.5h8.5l.6-3" stroke="#07D6A0" stroke-width="1.4" stroke-linecap="round" />
                    </svg>
                </div>
                <h3 class="service-card__name">Etsy Automation</h3>
                <p class="service-card__desc">Complete Etsy automation for product listing, order management, and multi-channel inventory sync.</p>
                <span class="service-card__cta"><a href="etsy-automation.php" aria-label="Learn more about Etsy Automation" style="text-decoration: none;color: var(--pink);"> Learn More </a></span>
            </div>
        </div>
    </div>
</section>

<!-- =================================================================
    SECTION 4 — ABOUT US (FIXED VIDEO + BETTER LAYOUT)
================================================================= -->
<section class="about-section" id="aboutSection">
    <!-- Video Background -->
    <video class="about-section__video-bg"
        data-src="assets/about-video.mp4"
        preload="none"
        autoplay
        muted
        loop
        playsinline></video>

    <!-- Gradient overlay -->
    <div class="about-section__gradient"></div>

    <div class="about-section__inner">
        <div class="about-content">
            <span class="about-content__eyebrow">About The Wolf</span>
            <h2 class="about-content__title">Built to <span>Dominate</span> the Digital Pack</h2>
            <p class="about-content__desc">
                The Wolf Commerce brings together eCommerce engineers, data scientists, and marketplace strategists.
                Our mission is to build autonomous commerce systems that give brands an unfair advantage
                across every major platform.
            </p>
            <a href="about.php" class="about-content__cta">Discover Our Story</a>
        </div>
    </div>
</section>

<!-- =================================================================
     SECTION 5 — HOW IT WORKS (Premium Awwwards UI)
================================================================== -->
<section class="workflow-section" id="workflowSection">
    <!-- Premium Background Effects -->
    <div class="workflow-section__bg">
        <div class="workflow-section__bg-grid"></div>
        <div class="workflow-section__bg-glow"></div>
        <div class="workflow-section__bg-rays"></div>
    </div>

    <!-- Floating Particles -->
    <div class="workflow-section__particles">
        <div class="workflow-section__particle" style="left:5%;top:15%;animation-delay:0s;"></div>
        <div class="workflow-section__particle" style="left:20%;top:45%;animation-delay:3s;"></div>
        <div class="workflow-section__particle" style="left:35%;top:8%;animation-delay:6s;"></div>
        <div class="workflow-section__particle" style="left:50%;top:65%;animation-delay:1.5s;"></div>
        <div class="workflow-section__particle" style="left:65%;top:25%;animation-delay:4.5s;"></div>
        <div class="workflow-section__particle" style="left:80%;top:55%;animation-delay:7.5s;"></div>
        <div class="workflow-section__particle" style="left:92%;top:12%;animation-delay:2.5s;"></div>
        <div class="workflow-section__particle" style="left:12%;top:85%;animation-delay:5.5s;"></div>
        <div class="workflow-section__particle" style="left:45%;top:90%;animation-delay:8.5s;"></div>
        <div class="workflow-section__particle" style="left:75%;top:78%;animation-delay:3.5s;"></div>
    </div>

    <div class="workflow-section__inner">
        <div class="workflow-head" id="workflowHead">
            <span class="workflow-head__eyebrow">Process</span>
            <h2 class="workflow-head__title">How It <span>Works</span></h2>
            <p class="workflow-head__desc">A systematic approach to building and scaling your automated commerce empire.</p>
        </div>

        <div class="workflow-timeline" id="workflowTimeline">
            <!-- Premium Progress Line -->
            <div class="workflow-progress-track">
                <div class="workflow-progress-fill" id="progressFill"></div>
            </div>

            <!-- Step 1 -->
            <div class="workflow-step" data-step="1" data-tilt>
                <div class="workflow-step__noise"></div>
                <div class="workflow-step__header">
                    <span class="workflow-step__badge">01</span>
                    <h3 class="workflow-step__title">Strategy Call</h3>
                    <span class="workflow-step__status">
                        <span class="dot"></span> AI Planning
                    </span>
                </div>
                <p class="workflow-step__desc">We align on your goals, platforms, and product catalog to build a custom automation roadmap.</p>
                <div class="workflow-step__divider"></div>
                <div class="workflow-step__bottom">
                    <div class="workflow-step__tags">
                        <span class="workflow-step__tag">Amazon</span>
                        <span class="workflow-step__tag">Shopify</span>
                    </div>
                    <div class="workflow-step__mini-progress">
                        <span>0%</span>
                        <div class="bar">
                            <div class="fill"></div>
                        </div>
                        <span>100%</span>
                    </div>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="workflow-step" data-step="2" data-tilt>
                <div class="workflow-step__noise"></div>
                <div class="workflow-step__header">
                    <span class="workflow-step__badge">02</span>
                    <h3 class="workflow-step__title">Store Setup</h3>
                    <span class="workflow-step__status">
                        <span class="dot"></span> Processing
                    </span>
                </div>
                <p class="workflow-step__desc">We configure your marketplace stores, connect payment gateways, and set up fulfillment integrations.</p>
                <div class="workflow-step__divider"></div>
                <div class="workflow-step__bottom">
                    <div class="workflow-step__tags">
                        <span class="workflow-step__tag">Walmart</span>
                        <span class="workflow-step__tag">eBay</span>
                    </div>
                    <div class="workflow-step__mini-progress">
                        <span>0%</span>
                        <div class="bar">
                            <div class="fill"></div>
                        </div>
                        <span>100%</span>
                    </div>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="workflow-step" data-step="3" data-tilt>
                <div class="workflow-step__noise"></div>
                <div class="workflow-step__header">
                    <span class="workflow-step__badge">03</span>
                    <h3 class="workflow-step__title">Product Research</h3>
                    <span class="workflow-step__status">
                        <span class="dot"></span> Optimizing
                    </span>
                </div>
                <p class="workflow-step__desc">Using AI-driven analytics, we identify high-margin products and optimize your catalog for each channel.</p>
                <div class="workflow-step__divider"></div>
                <div class="workflow-step__bottom">
                    <div class="workflow-step__tags">
                        <span class="workflow-step__tag">TikTok Shop</span>
                        <span class="workflow-step__tag">Etsy</span>
                    </div>
                    <div class="workflow-step__mini-progress">
                        <span>0%</span>
                        <div class="bar">
                            <div class="fill"></div>
                        </div>
                        <span>100%</span>
                    </div>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="workflow-step" data-step="4" data-tilt>
                <div class="workflow-step__noise"></div>
                <div class="workflow-step__header">
                    <span class="workflow-step__badge">04</span>
                    <h3 class="workflow-step__title">Automation System</h3>
                    <span class="workflow-step__status">
                        <span class="dot"></span> Automation Active
                    </span>
                </div>
                <p class="workflow-step__desc">We deploy our core automation engine — managing listings, inventory, pricing, and orders across all platforms.</p>
                <div class="workflow-step__divider"></div>
                <div class="workflow-step__bottom">
                    <div class="workflow-step__tags">
                        <span class="workflow-step__tag">Amazon</span>
                        <span class="workflow-step__tag">Walmart</span>
                        <span class="workflow-step__tag">Shopify</span>
                    </div>
                    <div class="workflow-step__mini-progress">
                        <span>0%</span>
                        <div class="bar">
                            <div class="fill"></div>
                        </div>
                        <span>100%</span>
                    </div>
                </div>
            </div>

            <!-- Step 5 -->
            <div class="workflow-step" data-step="5" data-tilt>
                <div class="workflow-step__noise"></div>
                <div class="workflow-step__header">
                    <span class="workflow-step__badge">05</span>
                    <h3 class="workflow-step__title">Growth Optimization</h3>
                    <span class="workflow-step__status">
                        <span class="dot"></span> Scaling
                    </span>
                </div>
                <p class="workflow-step__desc">Continuous A/B testing, ad optimization, and data-driven tweaks to maximize ROI and market share.</p>
                <div class="workflow-step__divider"></div>
                <div class="workflow-step__bottom">
                    <div class="workflow-step__tags">
                        <span class="workflow-step__tag">eBay</span>
                        <span class="workflow-step__tag">TikTok Shop</span>
                    </div>
                    <div class="workflow-step__mini-progress">
                        <span>0%</span>
                        <div class="bar">
                            <div class="fill"></div>
                        </div>
                        <span>100%</span>
                    </div>
                </div>
            </div>

            <!-- Step 6 -->
            <div class="workflow-step" data-step="6" data-tilt>
                <div class="workflow-step__noise"></div>
                <div class="workflow-step__header">
                    <span class="workflow-step__badge">06</span>
                    <h3 class="workflow-step__title">Scale Business</h3>
                    <span class="workflow-step__status">
                        <span class="dot"></span> Live
                    </span>
                </div>
                <p class="workflow-step__desc">With a proven system, we expand your presence to new marketplaces and scale your operation exponentially.</p>
                <div class="workflow-step__divider"></div>
                <div class="workflow-step__bottom">
                    <div class="workflow-step__tags">
                        <span class="workflow-step__tag">Multi-Channel</span>
                        <span class="workflow-step__tag">Global</span>
                    </div>
                    <div class="workflow-step__mini-progress">
                        <span>0%</span>
                        <div class="bar">
                            <div class="fill"></div>
                        </div>
                        <span>100%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =================================================================
     SECTION 6 — KEY BENEFITS (Premium AI Dashboard UI)
================================================================== -->
<section class="benefits-section" id="benefitsSection">
    <!-- Premium Background Effects -->
    <div class="benefits-section__bg">
        <div class="benefits-section__bg-grid"></div>
        <div class="benefits-section__bg-glow"></div>
    </div>

    <!-- Floating Blobs -->
    <div class="benefits-section__bg-blobs">
        <div class="benefits-section__blob benefits-section__blob--1"></div>
        <div class="benefits-section__blob benefits-section__blob--2"></div>
        <div class="benefits-section__blob benefits-section__blob--3"></div>
    </div>

    <!-- Floating Particles -->
    <div class="benefits-section__particles">
        <div class="benefits-section__particle" style="left:5%;top:10%;animation-delay:0s;"></div>
        <div class="benefits-section__particle" style="left:20%;top:35%;animation-delay:2.5s;"></div>
        <div class="benefits-section__particle" style="left:40%;top:5%;animation-delay:5s;"></div>
        <div class="benefits-section__particle" style="left:55%;top:55%;animation-delay:1.5s;"></div>
        <div class="benefits-section__particle" style="left:70%;top:20%;animation-delay:4s;"></div>
        <div class="benefits-section__particle" style="left:85%;top:45%;animation-delay:6.5s;"></div>
        <div class="benefits-section__particle" style="left:95%;top:8%;animation-delay:3s;"></div>
        <div class="benefits-section__particle" style="left:10%;top:75%;animation-delay:5.5s;"></div>
        <div class="benefits-section__particle" style="left:50%;top:85%;animation-delay:7.5s;"></div>
        <div class="benefits-section__particle" style="left:80%;top:70%;animation-delay:2s;"></div>
    </div>

    <div class="benefits-section__inner">
        <div class="benefits-head" id="benefitsHead">
            <span class="benefits-head__eyebrow">Advantages</span>
            <h2 class="benefits-head__title">Key <span>Benefits</span></h2>
        </div>

        <div class="benefits-grid" id="benefitsGrid">
            <!-- Benefit 1: AI Automation -->
            <div class="benefit-card" data-benefit="1">
                <div class="benefit-card__noise"></div>
                <div class="benefit-card__icon">⚡</div>
                <span class="benefit-card__status">
                    <span class="dot"></span> AI Powered
                </span>
                <h3 class="benefit-card__title">AI Automation</h3>
                <p class="benefit-card__desc">Intelligent algorithms manage pricing, inventory, and advertising in real-time.</p>
                <div class="benefit-card__divider"></div>
                <div class="benefit-card__bottom">
                    <div class="benefit-card__graph">
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                    </div>
                    <span class="benefit-card__data-label">Efficiency</span>
                    <span class="benefit-card__data-value">98%</span>
                </div>
                <span class="benefit-card__number">01</span>
            </div>

            <!-- Benefit 2: Higher Profit -->
            <div class="benefit-card" data-benefit="2">
                <div class="benefit-card__noise"></div>
                <div class="benefit-card__icon">📈</div>
                <span class="benefit-card__status">
                    <span class="dot"></span> Optimized
                </span>
                <h3 class="benefit-card__title">Higher Profit</h3>
                <p class="benefit-card__desc">Optimized pricing and reduced overhead lead to consistently higher margins.</p>
                <div class="benefit-card__divider"></div>
                <div class="benefit-card__bottom">
                    <div class="benefit-card__graph">
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                    </div>
                    <span class="benefit-card__data-label">ROI</span>
                    <span class="benefit-card__data-value">+42%</span>
                </div>
                <span class="benefit-card__number">02</span>
            </div>

            <!-- Benefit 3: 24/7 Management -->
            <div class="benefit-card" data-benefit="3">
                <div class="benefit-card__noise"></div>
                <div class="benefit-card__icon">🕒</div>
                <span class="benefit-card__status">
                    <span class="dot"></span> Live
                </span>
                <h3 class="benefit-card__title">24/7 Management</h3>
                <p class="benefit-card__desc">Your business runs around the clock with automated monitoring and adjustments.</p>
                <div class="benefit-card__divider"></div>
                <div class="benefit-card__bottom">
                    <div class="benefit-card__graph">
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                    </div>
                    <span class="benefit-card__data-label">Uptime</span>
                    <span class="benefit-card__data-value">99.9%</span>
                </div>
                <span class="benefit-card__number">03</span>
            </div>

            <!-- Benefit 4: Inventory Sync -->
            <div class="benefit-card" data-benefit="4">
                <div class="benefit-card__noise"></div>
                <div class="benefit-card__icon">🔄</div>
                <span class="benefit-card__status">
                    <span class="dot"></span> Synced
                </span>
                <h3 class="benefit-card__title">Inventory Sync</h3>
                <p class="benefit-card__desc">Real-time inventory synchronization across all channels eliminates overselling.</p>
                <div class="benefit-card__divider"></div>
                <div class="benefit-card__bottom">
                    <div class="benefit-card__graph">
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                    </div>
                    <span class="benefit-card__data-label">Accuracy</span>
                    <span class="benefit-card__data-value">100%</span>
                </div>
                <span class="benefit-card__number">04</span>
            </div>

            <!-- Benefit 5: Ad Optimization -->
            <div class="benefit-card" data-benefit="5">
                <div class="benefit-card__noise"></div>
                <div class="benefit-card__icon">🎯</div>
                <span class="benefit-card__status">
                    <span class="dot"></span> Targeting
                </span>
                <h3 class="benefit-card__title">Ad Optimization</h3>
                <p class="benefit-card__desc">AI-driven ad campaigns that maximize visibility and minimize spend.</p>
                <div class="benefit-card__divider"></div>
                <div class="benefit-card__bottom">
                    <div class="benefit-card__graph">
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                    </div>
                    <span class="benefit-card__data-label">CTR</span>
                    <span class="benefit-card__data-value">+56%</span>
                </div>
                <span class="benefit-card__number">05</span>
            </div>

            <!-- Benefit 6: Multi-Marketplace Scaling -->
            <div class="benefit-card" data-benefit="6">
                <div class="benefit-card__noise"></div>
                <div class="benefit-card__icon">🌐</div>
                <span class="benefit-card__status">
                    <span class="dot"></span> Scaling
                </span>
                <h3 class="benefit-card__title">Multi-Marketplace Scaling</h3>
                <p class="benefit-card__desc">Effortlessly expand from one platform to six with our unified automation core.</p>
                <div class="benefit-card__divider"></div>
                <div class="benefit-card__bottom">
                    <div class="benefit-card__graph">
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                        <div class="benefit-card__graph-bar"></div>
                    </div>
                    <span class="benefit-card__data-label">Reach</span>
                    <span class="benefit-card__data-value">6×</span>
                </div>
                <span class="benefit-card__number">06</span>
            </div>
        </div>
    </div>
</section>

<!-- =================================================================
     SECTION 7 — TESTIMONIALS (Premium Client Success Showcase)
================================================================== -->
<section class="testimonials-section" id="testimonialsSection">
    <!-- Premium Background Effects -->
    <div class="testimonials-section__bg">
        <div class="testimonials-section__bg-grid"></div>
        <div class="testimonials-section__bg-glow"></div>
    </div>

    <!-- Light Beams -->
    <div class="testimonials-section__bg-beams">
        <div class="testimonials-section__beam testimonials-section__beam--1" style="--rotation: -15deg;"></div>
        <div class="testimonials-section__beam testimonials-section__beam--2" style="--rotation: 15deg;"></div>
        <div class="testimonials-section__beam testimonials-section__beam--3" style="--rotation: 5deg;"></div>
    </div>

    <!-- Floating Commerce Nodes -->
    <div class="testimonials-section__nodes">
        <div class="testimonials-section__node" style="left:5%;top:20%;animation-delay:0s;"></div>
        <div class="testimonials-section__node" style="left:15%;top:70%;animation-delay:2s;"></div>
        <div class="testimonials-section__node" style="left:85%;top:15%;animation-delay:4s;"></div>
        <div class="testimonials-section__node" style="left:75%;top:80%;animation-delay:6s;"></div>
        <div class="testimonials-section__node" style="left:50%;top:50%;animation-delay:8s;"></div>
        <div class="testimonials-section__node" style="left:92%;top:50%;animation-delay:3s;"></div>
        <div class="testimonials-section__node" style="left:8%;top:40%;animation-delay:5s;"></div>
    </div>

    <!-- Data Particles -->
    <div class="testimonials-section__particles">
        <div class="testimonials-section__particle" style="left:10%;top:15%;animation-delay:0s;"></div>
        <div class="testimonials-section__particle" style="left:25%;top:40%;animation-delay:2.5s;"></div>
        <div class="testimonials-section__particle" style="left:40%;top:8%;animation-delay:5s;"></div>
        <div class="testimonials-section__particle" style="left:60%;top:60%;animation-delay:1.5s;"></div>
        <div class="testimonials-section__particle" style="left:75%;top:25%;animation-delay:4s;"></div>
        <div class="testimonials-section__particle" style="left:88%;top:50%;animation-delay:6.5s;"></div>
        <div class="testimonials-section__particle" style="left:15%;top:80%;animation-delay:5.5s;"></div>
        <div class="testimonials-section__particle" style="left:55%;top:90%;animation-delay:7.5s;"></div>
        <div class="testimonials-section__particle" style="left:85%;top:75%;animation-delay:3s;"></div>
    </div>

    <div class="testimonials-section__inner">
        <div class="testimonials-head" id="testimonialsHead">
            <span class="testimonials-head__eyebrow">Testimonials</span>
            <h2 class="testimonials-head__title">What Our <span>Clients Say</span></h2>
        </div>

        <div class="testimonials-track-wrap">
            <div class="testimonials-track" id="testimonialsTrack">
                <!-- Testimonial 1 -->
                <div class="testimonial-card" data-testimonial="1">
                    <div class="testimonial-card__noise"></div>
                    <div class="testimonial-card__stars">
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                    </div>
                    <div class="testimonial-card__quote">“Wolf Commerce transformed our Amazon business. Sales tripled in 3 months. The automation is next-level.”</div>
                    <div class="testimonial-card__divider"></div>
                    <div class="testimonial-card__author">
                        <div class="testimonial-card__avatar">JD</div>
                        <div>
                            <div class="testimonial-card__name">James D.</div>
                            <div class="testimonial-card__role">Founder, NutriBrand</div>
                        </div>
                        <span class="testimonial-card__status">
                            <span class="dot"></span> Verified Success
                        </span>
                    </div>
                    <div class="testimonial-card__metrics">
                        <div class="testimonial-card__metric">
                            <span class="testimonial-card__metric-value">+320%</span>
                            <span class="testimonial-card__metric-label">Revenue</span>
                        </div>
                        <div class="testimonial-card__metric">
                            <span class="testimonial-card__metric-value">3×</span>
                            <span class="testimonial-card__metric-label">Growth</span>
                        </div>
                    </div>
                    <div class="testimonial-card__tags">
                        <span class="testimonial-card__tag">Amazon</span>
                        <span class="testimonial-card__tag">Automation</span>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="testimonial-card" data-testimonial="2">
                    <div class="testimonial-card__noise"></div>
                    <div class="testimonial-card__stars">
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                    </div>
                    <div class="testimonial-card__quote">“Managing six marketplaces used to be a nightmare. Now it's seamless. The Wolf system is a game changer.”</div>
                    <div class="testimonial-card__divider"></div>
                    <div class="testimonial-card__author">
                        <div class="testimonial-card__avatar">SM</div>
                        <div>
                            <div class="testimonial-card__name">Sarah M.</div>
                            <div class="testimonial-card__role">CEO, LuxeHome</div>
                        </div>
                        <span class="testimonial-card__status">
                            <span class="dot"></span> Marketplace Leader
                        </span>
                    </div>
                    <div class="testimonial-card__metrics">
                        <div class="testimonial-card__metric">
                            <span class="testimonial-card__metric-value">6×</span>
                            <span class="testimonial-card__metric-label">Channels</span>
                        </div>
                        <div class="testimonial-card__metric">
                            <span class="testimonial-card__metric-value">+500%</span>
                            <span class="testimonial-card__metric-label">Reach</span>
                        </div>
                    </div>
                    <div class="testimonial-card__tags">
                        <span class="testimonial-card__tag">Amazon</span>
                        <span class="testimonial-card__tag">Walmart</span>
                        <span class="testimonial-card__tag">Shopify</span>
                        <span class="testimonial-card__tag">eBay</span>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="testimonial-card" data-testimonial="3">
                    <div class="testimonial-card__noise"></div>
                    <div class="testimonial-card__stars">
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                    </div>
                    <div class="testimonial-card__quote">“The level of support and technical expertise is unmatched. We finally feel in control of our eCommerce growth.”</div>
                    <div class="testimonial-card__divider"></div>
                    <div class="testimonial-card__author">
                        <div class="testimonial-card__avatar">RK</div>
                        <div>
                            <div class="testimonial-card__name">Raj K.</div>
                            <div class="testimonial-card__role">Operations, TechGear</div>
                        </div>
                        <span class="testimonial-card__status">
                            <span class="dot"></span> Growth Complete
                        </span>
                    </div>
                    <div class="testimonial-card__metrics">
                        <div class="testimonial-card__metric">
                            <span class="testimonial-card__metric-value">+240%</span>
                            <span class="testimonial-card__metric-label">Efficiency</span>
                        </div>
                        <div class="testimonial-card__metric">
                            <span class="testimonial-card__metric-value">2×</span>
                            <span class="testimonial-card__metric-label">Team Scale</span>
                        </div>
                    </div>
                    <div class="testimonial-card__tags">
                        <span class="testimonial-card__tag">TikTok Shop</span>
                        <span class="testimonial-card__tag">Etsy</span>
                    </div>
                </div>

                <!-- Testimonial 4 -->
                <div class="testimonial-card" data-testimonial="4">
                    <div class="testimonial-card__noise"></div>
                    <div class="testimonial-card__stars">
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                    </div>
                    <div class="testimonial-card__quote">“We were stuck on Shopify. Wolf helped us expand to Amazon and Walmart in weeks. Incredible results.”</div>
                    <div class="testimonial-card__divider"></div>
                    <div class="testimonial-card__author">
                        <div class="testimonial-card__avatar">AL</div>
                        <div>
                            <div class="testimonial-card__name">Alicia L.</div>
                            <div class="testimonial-card__role">Director, PureSkin</div>
                        </div>
                        <span class="testimonial-card__status">
                            <span class="dot"></span> Automation Active
                        </span>
                    </div>
                    <div class="testimonial-card__metrics">
                        <div class="testimonial-card__metric">
                            <span class="testimonial-card__metric-value">+400%</span>
                            <span class="testimonial-card__metric-label">Sales</span>
                        </div>
                        <div class="testimonial-card__metric">
                            <span class="testimonial-card__metric-value">3×</span>
                            <span class="testimonial-card__metric-label">Marketplaces</span>
                        </div>
                    </div>
                    <div class="testimonial-card__tags">
                        <span class="testimonial-card__tag">Shopify</span>
                        <span class="testimonial-card__tag">Amazon</span>
                        <span class="testimonial-card__tag">Walmart</span>
                    </div>
                </div>

                <!-- Testimonial 5 -->
                <div class="testimonial-card" data-testimonial="5">
                    <div class="testimonial-card__noise"></div>
                    <div class="testimonial-card__stars">
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                    </div>
                    <div class="testimonial-card__quote">“The AI-driven ad optimization alone saved us 30% on ad spend while doubling conversions. Worth every penny.”</div>
                    <div class="testimonial-card__divider"></div>
                    <div class="testimonial-card__author">
                        <div class="testimonial-card__avatar">MT</div>
                        <div>
                            <div class="testimonial-card__name">Marcus T.</div>
                            <div class="testimonial-card__role">CMO, FitFuel</div>
                        </div>
                        <span class="testimonial-card__status">
                            <span class="dot"></span> ROI Optimized
                        </span>
                    </div>
                    <div class="testimonial-card__metrics">
                        <div class="testimonial-card__metric">
                            <span class="testimonial-card__metric-value">-30%</span>
                            <span class="testimonial-card__metric-label">Ad Spend</span>
                        </div>
                        <div class="testimonial-card__metric">
                            <span class="testimonial-card__metric-value">2×</span>
                            <span class="testimonial-card__metric-label">Conversions</span>
                        </div>
                    </div>
                    <div class="testimonial-card__tags">
                        <span class="testimonial-card__tag">eBay</span>
                        <span class="testimonial-card__tag">TikTok Shop</span>
                    </div>
                </div>

                <!-- Testimonial 6 -->
                <div class="testimonial-card" data-testimonial="6">
                    <div class="testimonial-card__noise"></div>
                    <div class="testimonial-card__stars">
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                    </div>
                    <div class="testimonial-card__quote">“From zero to six figures in 4 months across 4 platforms. Wolf Commerce is the real deal.”</div>
                    <div class="testimonial-card__divider"></div>
                    <div class="testimonial-card__author">
                        <div class="testimonial-card__avatar">CR</div>
                        <div>
                            <div class="testimonial-card__name">Clara R.</div>
                            <div class="testimonial-card__role">Owner, ModernCraft</div>
                        </div>
                        <span class="testimonial-card__status">
                            <span class="dot"></span> Scaling
                        </span>
                    </div>
                    <div class="testimonial-card__metrics">
                        <div class="testimonial-card__metric">
                            <span class="testimonial-card__metric-value">6 figs</span>
                            <span class="testimonial-card__metric-label">Revenue</span>
                        </div>
                        <div class="testimonial-card__metric">
                            <span class="testimonial-card__metric-value">4×</span>
                            <span class="testimonial-card__metric-label">Platforms</span>
                        </div>
                    </div>
                    <div class="testimonial-card__tags">
                        <span class="testimonial-card__tag">Multi-Channel</span>
                        <span class="testimonial-card__tag">Scaling</span>
                    </div>
                </div>

                <!-- Duplicate for seamless loop -->
                <div class="testimonial-card" data-testimonial="7">
                    <div class="testimonial-card__noise"></div>
                    <div class="testimonial-card__stars">
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                        <span class="star filled">★</span>
                    </div>
                    <div class="testimonial-card__quote">“Wolf Commerce transformed our Amazon business. Sales tripled in 3 months. The automation is next-level.”</div>
                    <div class="testimonial-card__divider"></div>
                    <div class="testimonial-card__author">
                        <div class="testimonial-card__avatar">JD</div>
                        <div>
                            <div class="testimonial-card__name">James D.</div>
                            <div class="testimonial-card__role">Founder, NutriBrand</div>
                        </div>
                        <span class="testimonial-card__status">
                            <span class="dot"></span> Verified Success
                        </span>
                    </div>
                    <div class="testimonial-card__metrics">
                        <div class="testimonial-card__metric">
                            <span class="testimonial-card__metric-value">+320%</span>
                            <span class="testimonial-card__metric-label">Revenue</span>
                        </div>
                        <div class="testimonial-card__metric">
                            <span class="testimonial-card__metric-value">3×</span>
                            <span class="testimonial-card__metric-label">Growth</span>
                        </div>
                    </div>
                    <div class="testimonial-card__tags">
                        <span class="testimonial-card__tag">Amazon</span>
                        <span class="testimonial-card__tag">Automation</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =================================================================
     SECTION 8 — FAQ
================================================================== -->
<section class="faq-section" id="faqSection">
    <div class="faq-section__bg"></div>
    <div class="faq-section__inner">
        <div class="faq-head">
            <span class="faq-head__eyebrow">Questions</span>
            <h2 class="faq-head__title">Frequently Asked <span>Questions</span></h2>
        </div>
        <div class="faq-list" id="faqList">
            <div class="faq-item">
                <div class="faq-question">What is Amazon Automation? <span class="icon">+</span></div>
                <div class="faq-answer">
                    <p>Amazon Automation uses AI and software to manage your Amazon store—handling listings, pricing, inventory, and advertising with minimal human intervention.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">How long does setup take? <span class="icon">+</span></div>
                <div class="faq-answer">
                    <p>Most stores are fully onboarded and automated within 2-4 weeks, depending on the complexity of your catalog and number of platforms.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">Do I own my store? <span class="icon">+</span></div>
                <div class="faq-answer">
                    <p>Absolutely. You retain full ownership of your store and data. We provide the automation infrastructure and support.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">Can you automate multiple marketplaces? <span class="icon">+</span></div>
                <div class="faq-answer">
                    <p>Yes. Our core system is built to manage Amazon, Walmart, Shopify, eBay, Etsy, and TikTok Shop simultaneously from one dashboard.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">How do you manage inventory? <span class="icon">+</span></div>
                <div class="faq-answer">
                    <p>Our system syncs inventory in real-time across all channels, preventing overselling and ensuring accurate stock levels everywhere.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">Do you provide ongoing support? <span class="icon">+</span></div>
                <div class="faq-answer">
                    <p>Yes. We offer dedicated support, performance monitoring, and regular optimization check-ins as part of our managed service.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     GSAP + ScrollTrigger + Hero Pin Animation
============================================================ -->
<!-- GSAP CDN -->
<script defer src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script defer src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

<script>
    (function() {
        'use strict';

        function initializeWolfHome() {
            const doc = document;
            const hero = doc.querySelector('#heroPin');

            // HERO-ONLY FIX: An external/legacy ScrollTrigger may still pin #heroPin,
            // causing inline `position: fixed` and unwanted stationary scrolling.
            // Unpin only this element; preserve the navigation, workflow sticky area,
            // and every non-hero ScrollTrigger/animation.
            if (hero) {
                const restoreHeroFlow = () => {
                    const triggerApi = window.ScrollTrigger;
                    if (triggerApi && typeof triggerApi.getAll === 'function') {
                        triggerApi.getAll().forEach(trigger => {
                            if (trigger.pin === hero) trigger.kill(true);
                        });
                    }
                    if (hero.style.position === 'fixed') {
                        hero.style.removeProperty('position');
                    }
                };
                if (typeof MutationObserver !== 'undefined') {
                    const heroStyleObserver = new MutationObserver(() => {
                        if (hero.style.position === 'fixed') restoreHeroFlow();
                    });
                    heroStyleObserver.observe(hero, {
                        attributes: true,
                        attributeFilter: ['style']
                    });
                }
                restoreHeroFlow();
                window.addEventListener('load', restoreHeroFlow, {
                    once: true
                });
            }

            const sectionSelector = '#marketEco, #servicesSection, #aboutSection, #workflowSection, #benefitsSection, #testimonialsSection, #faqSection';
            const sections = Array.from(doc.querySelectorAll(sectionSelector));

            // PREWARM: Resume each section's original decorative animations well
            // before the user reaches it. The previous 240px threshold restarted
            // many animations at the precise moment the section was coming into
            // view, making them look like they were loading and causing frame drops.
            // The hero is excluded so its canvas/marquee behavior stays untouched.
            if ('IntersectionObserver' in window && sections.length) {
                const sectionObserver = new IntersectionObserver((entries) => {
                    for (const entry of entries) {
                        const visible = entry.isIntersecting ? 'true' : 'false';
                        if (entry.target.dataset.wolfVisible !== visible) {
                            entry.target.dataset.wolfVisible = visible;
                        }
                    }
                }, {
                    rootMargin: '900px 0px',
                    threshold: 0
                });

                for (const section of sections) {
                    section.dataset.wolfVisible = 'false';
                    sectionObserver.observe(section);
                }
                doc.documentElement.classList.add('wolf-perf-ready');
            }

            // INSTANT-READY CARD REVEALS: Some original styles start cards and
            // headings with opacity:0 and large transforms. They were not wired
            // to a reveal handler in this page, so they could remain invisible.
            // Reveal shortly before each element is onscreen (no artificial
            // stagger, timeout or heavy per-scroll calculations).
            const revealSelector = [
                '#marketEco .market-card',
                '#servicesSection .service-card',
                '#workflowSection .workflow-head',
                '#benefitsSection .benefits-head',
                '#benefitsSection .benefit-card',
                '#testimonialsSection .testimonials-head'
            ].join(', ');
            const revealElements = Array.from(doc.querySelectorAll(revealSelector));
            const reveal = element => element.classList.add('wolf-revealed');
            doc.documentElement.classList.add('wolf-realtime-ready');
            if ('IntersectionObserver' in window) {
                const revealObserver = new IntersectionObserver((entries, observer) => {
                    for (const entry of entries) {
                        if (entry.isIntersecting) {
                            reveal(entry.target);
                            observer.unobserve(entry.target);
                        }
                    }
                }, {
                    rootMargin: '350px 0px 550px 0px',
                    threshold: 0
                });
                revealElements.forEach(element => revealObserver.observe(element));
            } else {
                revealElements.forEach(reveal);
            }

            // PERFORMANCE: The off-screen About video is loaded ahead of arrival
            // but is decoded/played only near its actual section.
            const aboutVideo = doc.querySelector('#aboutSection .about-section__video-bg');
            if (aboutVideo) {
                const deferredSrc = aboutVideo.getAttribute('data-src');
                let nearVideo = false;
                let sourceLoaded = aboutVideo.hasAttribute('src');

                const ensureVideoSource = () => {
                    if (sourceLoaded || !deferredSrc) return;
                    sourceLoaded = true;
                    aboutVideo.preload = 'auto';
                    aboutVideo.setAttribute('src', deferredSrc);
                    aboutVideo.load();
                };

                const pauseVideo = () => {
                    if (!aboutVideo.paused) aboutVideo.pause();
                };

                const playVideo = () => {
                    if (!nearVideo || doc.hidden) return;
                    ensureVideoSource();
                    const playRequest = aboutVideo.play();
                    if (playRequest && typeof playRequest.catch === 'function') {
                        playRequest.catch(() => {
                            /* Autoplay can be blocked by browser policy. */ });
                    }
                };

                if ('IntersectionObserver' in window) {
                    const preloadObserver = new IntersectionObserver((entries, observer) => {
                        if (entries.some(entry => entry.isIntersecting)) {
                            ensureVideoSource();
                            observer.disconnect();
                        }
                    }, {
                        rootMargin: '1200px 0px',
                        threshold: 0
                    });

                    const playbackObserver = new IntersectionObserver((entries) => {
                        nearVideo = entries[0].isIntersecting;
                        if (nearVideo) playVideo();
                        else pauseVideo();
                    }, {
                        rootMargin: '120px 0px',
                        threshold: 0
                    });

                    preloadObserver.observe(aboutVideo);
                    playbackObserver.observe(aboutVideo);
                    aboutVideo.addEventListener('play', () => {
                        if (!nearVideo || doc.hidden) pauseVideo();
                    });
                    aboutVideo.addEventListener('canplay', playVideo);
                    doc.addEventListener('visibilitychange', () => {
                        if (doc.hidden) pauseVideo();
                        else playVideo();
                    });
                } else {
                    // Older browsers: retain the original autoplay behavior.
                    nearVideo = true;
                    ensureVideoSource();
                    playVideo();
                }
            }

            // GSAP setup may wait for deferred CDN scripts, but UI/reveal/FAQ
            // initialization must not be blocked by those network requests.
            function setupScrollAnimations() {
                if (window.gsap && window.ScrollTrigger) {
                    const gsap = window.gsap;
                    const ScrollTrigger = window.ScrollTrigger;
                    gsap.registerPlugin(ScrollTrigger);

                    if (hero && sections.length) {
                        // Full-width Commerce OS hero has natural document flow.
                        // The old wolf-only ScrollTrigger pin is intentionally not created.

                        // REAL-TIME SCROLL: The old 100vh translate + 0.65s scrub
                        // moved whole sections a full screen, and they visibly
                        // caught up long after scrolling. The reveal now uses a
                        // small compositor-friendly transform, starts before entry,
                        // and is synced to scroll without a catch-up delay.
                        // Content stays present and readable even if JS loads late.
                        const reducedMotion = window.matchMedia &&
                            window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                        if (!reducedMotion) {
                            sections.forEach((section) => {
                                gsap.fromTo(section, {
                                    y: 20,
                                    opacity: 0.94,
                                    scale: 0.995
                                }, {
                                    y: 0,
                                    opacity: 1,
                                    scale: 1,
                                    ease: 'none',
                                    immediateRender: false,
                                    scrollTrigger: {
                                        trigger: section,
                                        start: 'top 108%',
                                        end: 'top 88%',
                                        scrub: true,
                                        invalidateOnRefresh: true
                                    }
                                });
                            });
                        }

                        // Do not fade the Commerce OS hero or its dormant legacy canvas.
                        // All downstream section ScrollTriggers above are preserved.
                    }

                    // Refresh measurements after fonts load and the final layout
                    // settles; coalesce refresh requests into one animation frame.
                    let pendingRefresh = false;
                    const requestRefresh = () => {
                        if (pendingRefresh) return;
                        pendingRefresh = true;
                        requestAnimationFrame(() => {
                            pendingRefresh = false;
                            ScrollTrigger.refresh();
                        });
                    };
                    if (doc.readyState === 'complete') requestRefresh();
                    else window.addEventListener('load', requestRefresh, {
                        once: true
                    });
                    if (doc.fonts && doc.fonts.ready) {
                        doc.fonts.ready.then(requestRefresh).catch(() => {});
                    }
                } else {
                    // CDN failure fallback: section text/cards should remain usable.
                    sections.forEach((section) => {
                        section.style.opacity = '1';
                        section.style.transform = 'none';
                    });
                    revealElements.forEach(reveal);
                }
            } // end setupScrollAnimations

            // Existing FAQ functionality, now with keyboard interaction and
            // screen-reader state. Appearance, one-item-open rule and transitions
            // stay exactly as in the source file.
            const questions = Array.from(doc.querySelectorAll('.faq-question'));
            questions.forEach((question, index) => {
                const item = question.closest('.faq-item');
                const answer = item && item.querySelector('.faq-answer');
                question.setAttribute('role', 'button');
                question.tabIndex = 0;
                question.setAttribute('aria-expanded', item && item.classList.contains('active') ? 'true' : 'false');
                if (answer) {
                    if (!answer.id) answer.id = 'wolf-faq-answer-' + (index + 1);
                    question.setAttribute('aria-controls', answer.id);
                }

                question.addEventListener('click', function() {
                    const parent = this.closest('.faq-item');
                    if (!parent) return;
                    const shouldOpen = !parent.classList.contains('active');
                    doc.querySelectorAll('.faq-item').forEach((faqItem) => {
                        faqItem.classList.remove('active');
                        const faqQuestion = faqItem.querySelector('.faq-question');
                        if (faqQuestion) faqQuestion.setAttribute('aria-expanded', 'false');
                    });
                    if (shouldOpen) {
                        parent.classList.add('active');
                        this.setAttribute('aria-expanded', 'true');
                    }
                });

                question.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        question.click();
                    }
                });
            });

            // Only the GSAP phase waits for the external 'defer' libraries.
            if (doc.readyState === 'loading') {
                doc.addEventListener('DOMContentLoaded', setupScrollAnimations, {
                    once: true
                });
            } else {
                setupScrollAnimations();
            }
        }

        // All sections appear before this script; start reveal observers,
        // video and FAQ immediately rather than awaiting GSAP network latency.
        initializeWolfHome();
    }());
</script>

<!-- NEW COMMERCE OS HERO / SCOPED INTERACTION CONTROLLER -->
<script>
    /* THE WOLF COMMERCE / INTELLIGENT COMMERCE OS
   Hero-owned simulation; no shared V2 section state or live data connectors. */
    (() => {
        'use strict';
        const root = document.getElementById('heroPin');
        if (!root || !root.classList.contains('wc-hero') || root.dataset.wcHeroInitialized === 'yes') return;
        root.dataset.wcHeroInitialized = 'yes';
        const $ = (id) => root.querySelector('#' + id);
        const marketButtons = Array.from(root.querySelectorAll('[data-wc-hero-market]'));
        const rangeButtons = Array.from(root.querySelectorAll('[data-wc-hero-range]'));
        const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const models = {
            amazon: {
                name: 'Amazon',
                title: 'Amazon Operations',
                description: 'Listing, stock and fulfillment coordination for a sample Amazon storefront.',
                workflow: ['Order routed', 'Inventory synchronized', 'Fulfillment queued', 'Sponsored listing reviewed', 'Catalog changes confirmed'],
                phase: ['Order received · scanning catalog', 'Checking available inventory', 'Preparing fulfillment handoff', 'Operational status synchronized'],
                campaign: 'Sponsored product pacing review',
                status: 'Bid review queued',
                stock: 642,
                base: 318,
                sales: 24800,
                seed: 0,
                trend: [24, 30, 27, 39, 36, 44, 43, 58, 54, 69, 65, 82]
            },
            walmart: {
                name: 'Walmart',
                title: 'Walmart Operations',
                description: 'Catalog consistency, inventory updates and retailer order routing in one example flow.',
                workflow: ['Retail order routed', 'Catalog availability checked', 'Inventory reservation updated', 'Fulfillment readiness reviewed', 'Retail listing refreshed'],
                phase: ['Retail order received', 'Catalog inventory validated', 'Pickup and delivery flow queued', 'Retail channel status synchronized'],
                campaign: 'Retail media budget review',
                status: 'Catalog ads reviewed',
                stock: 518,
                base: 284,
                sales: 21100,
                seed: 1,
                trend: [23, 33, 28, 39, 42, 38, 51, 58, 56, 66, 69, 76]
            },
            shopify: {
                name: 'Shopify',
                title: 'Shopify Operations',
                description: 'Storefront product updates, customer orders and fulfillment handoffs connected conceptually.',
                workflow: ['Storefront checkout queued', 'Customer order validated', 'Available stock synchronized', 'Shipping rule evaluated', 'Product feed reviewed'],
                phase: ['Customer order queued', 'Checking connected products', 'Shipping workflow prepared', 'Storefront fulfillment updated'],
                campaign: 'Conversion funnel review',
                status: 'Store campaigns sampled',
                stock: 731,
                base: 392,
                sales: 30400,
                seed: 2,
                trend: [20, 26, 33, 32, 48, 46, 55, 53, 69, 65, 80, 86]
            },
            tiktok: {
                name: 'TikTok Shop',
                title: 'TikTok Shop Operations',
                description: 'Content-driven orders, item availability and social commerce logistics in one preview.',
                workflow: ['Social shop order routed', 'Creator-linked catalog checked', 'Product availability synced', 'Dispatch workflow queued', 'Campaign signals reviewed'],
                phase: ['Social commerce order received', 'Matching catalog items', 'Dispatch handoff prepared', 'Social shop status synchronized'],
                campaign: 'Creative conversion review',
                status: 'Campaign signals queued',
                stock: 476,
                base: 256,
                sales: 17600,
                seed: 3,
                trend: [17, 28, 24, 43, 36, 57, 47, 65, 59, 74, 64, 90]
            },
            ebay: {
                name: 'eBay',
                title: 'eBay Operations',
                description: 'Listing quality, multi-channel stock availability and buyer order processing preview.',
                workflow: ['Marketplace offer routed', 'Listing consistency checked', 'Inventory quantity reconciled', 'Dispatch request queued', 'Listing policy reviewed'],
                phase: ['Marketplace order received', 'Validating listing quantity', 'Dispatch coordination prepared', 'Marketplace status synchronized'],
                campaign: 'Listing visibility review',
                status: 'Promotions evaluated',
                stock: 593,
                base: 229,
                sales: 15800,
                seed: 4,
                trend: [18, 26, 24, 35, 33, 41, 52, 44, 59, 70, 63, 78]
            },
            etsy: {
                name: 'Etsy',
                title: 'Etsy Operations',
                description: 'Creative product catalog updates, availability and order management in an illustrative flow.',
                workflow: ['Craft order routed', 'Variant stock checked', 'Production readiness updated', 'Shipment workflow queued', 'Search listing reviewed'],
                phase: ['Creative product order received', 'Matching product variations', 'Production handoff prepared', 'Order status synchronized'],
                campaign: 'Product discovery review',
                status: 'Search terms sampled',
                stock: 385,
                base: 174,
                sales: 12700,
                seed: 5,
                trend: [16, 21, 28, 24, 36, 39, 48, 45, 57, 60, 71, 79]
            }
        };
        const state = {
            market: 'amazon',
            range: 7,
            phase: 0,
            eventIndex: 0,
            elapsed: 0
        };
        const phases = ['Order received', 'Stock synchronized', 'Fulfillment queued', 'Workflow processed'];
        const SVG_NS = 'http://www.w3.org/2000/svg';
        const chartLine = $('wcHeroChartLine');
        const chartArea = $('wcHeroChartArea');
        const pointsGroup = $('wcHeroChartPoints');
        const tooltip = $('wcHeroTooltip');
        const feed = $('wcHeroFeed');
        const canvasSvg = $('wcHeroChart');
        const money = (n) => '$' + (n >= 1000 ? (n / 1000).toFixed(1) + 'k' : String(n));
        // Public reference snapshots are illustrative, NOT verified Wolf Commerce sales.
        // TikTok, eBay and Etsy use 50% of the original local synthetic samples
        // because the reference dashboard did not publish those marketplace totals.
        const seedSalesCents = Object.freeze({
            amazon: 176321800,
            walmart: 28508450,
            shopify: 64715250,
            tiktok: 880000,
            ebay: 790000,
            etsy: 635000
        });
        const currencyFormatter = new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        });
        const currencyFromCents = cents => currencyFormatter.format(Math.trunc(cents / 100));
        let databaseSales = null;
        let salesPollTimer = null;
        let salesRequestBusy = false;
        let salesApiConnected = false;

        function renderSalesKpi() {
            const current = databaseSales && databaseSales[state.market];
            const amount = current && Number.isSafeInteger(current.revenue_cents) ?
                current.revenue_cents : seedSalesCents[state.market];
            $('wcHeroRevenue').textContent = currencyFromCents(amount);
            const provenance = current && current.source_kind === 'reference_half' ?
                '50% reference baseline' : '50% local example baseline';
            $('wcHeroKpiPeriod').textContent = salesApiConnected ?
                provenance + ' · simulated growth' :
                provenance + ' · offline sample';
            const label = $('wcHeroSalesSource');
            if (label) label.textContent = salesApiConnected ?
                'DB-synced · simulated sales' :
                'Interactive Preview — Simulated Data';
        }

        async function refreshDatabaseSales() {
            if (salesRequestBusy || document.hidden) return;
            salesRequestBusy = true;
            try {
                // Same-origin public READ endpoint; it updates only its counters by server time.
                const response = await fetch('wolf-hero-sales.php', {
                    method: 'GET',
                    cache: 'no-store',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                if (!response.ok) throw new Error('Sales API unavailable');
                const payload = await response.json();
                if (!payload || payload.ok !== true || !payload.marketplaces) throw new Error('Invalid sales API');
                const latest = {};
                for (const key of Object.keys(seedSalesCents)) {
                    const row = payload.marketplaces[key];
                    if (!row || !Number.isSafeInteger(row.revenue_cents) || row.revenue_cents < 0 ||
                        !['reference_half', 'local_sample_half'].includes(row.source_kind)) {
                        throw new Error('Invalid sample sales data');
                    }
                    latest[key] = {
                        revenue_cents: row.revenue_cents,
                        source_kind: row.source_kind
                    };
                }
                databaseSales = latest;
                salesApiConnected = true;
            } catch (_error) {
                // No fabricated live updates on failure. Retain last good response or seed examples.
                salesApiConnected = false;
            } finally {
                salesRequestBusy = false;
                renderSalesKpi();
            }
        }

        function reconcileSalesPolling() {
            const visible = nearViewport && !document.hidden;
            if (visible) {
                if (!salesPollTimer) {
                    refreshDatabaseSales();
                    salesPollTimer = window.setInterval(refreshDatabaseSales, 10000);
                }
            } else if (salesPollTimer) {
                window.clearInterval(salesPollTimer);
                salesPollTimer = null;
            }
        }

        let timer = null,
            nearViewport = false,
            rafPointer = 0;

        function createEvent(text, index, muted) {
            const li = document.createElement('li');
            li.className = 'wc-hero__event' + (muted ? ' wc-hero__event--muted' : '');
            const icon = document.createElement('i');
            icon.className = 'wc-hero__event-dot';
            icon.setAttribute('aria-hidden', 'true');
            const details = document.createElement('div');
            details.className = 'wc-hero__event-copy';
            const label = document.createElement('span');
            label.textContent = text;
            const note = document.createElement('small');
            note.textContent = 'Sample event · Step ' + String(index + 1).padStart(2, '0');
            details.append(label, note);
            li.append(icon, details);
            return li;
        }

        function updateFeed(reset) {
            if (!feed) return;
            const flow = models[state.market].workflow;
            if (reset) {
                feed.replaceChildren(...flow.slice(0, 4).map((name, i) => createEvent(name, i, i !== 0)));
            } else {
                feed.prepend(createEvent(flow[state.eventIndex % flow.length], state.eventIndex % flow.length, false));
                while (feed.children.length > 4) feed.lastElementChild.remove();
            }
        }

        function showTooltip(text) {
            if (!tooltip) return;
            tooltip.textContent = text;
            tooltip.classList.add('is-visible');
        }

        function hideTooltip() {
            if (tooltip) tooltip.classList.remove('is-visible');
        }

        function renderChart() {
            const m = models[state.market],
                period = state.range;
            const dataset = m.trend.map((v, i) => {
                const shift = period === 7 ? 0 : period === 30 ? 6 : 14;
                const nudge = i >= m.trend.length - 3 ? ((state.elapsed + i) % 4) * 1.8 : 0;
                return Math.round((v + shift + (m.seed + i) % 4 + nudge) * (period === 90 ? 1.10 : 1));
            });
            const top = Math.max(...dataset) + 12,
                bottom = Math.max(0, Math.min(...dataset) - 13);
            const xy = dataset.map((value, index) => [10 + (index * 460 / (dataset.length - 1)), 148 - (value - bottom) / (top - bottom) * 125]);
            const path = xy.map((point, index) => (index ? 'L' : 'M') + ' ' + point[0].toFixed(2) + ' ' + point[1].toFixed(2)).join(' ');
            chartLine.setAttribute('d', path);
            chartArea.setAttribute('d', path + ' L 470 158 L 10 158 Z');
            const orders = Math.round(m.base * (period / 7)) + state.elapsed * 2;
            $('wcHeroOrders').textContent = orders.toLocaleString('en-US');
            // The chart period remains synthetic. Cumulative example sales come from MySQL.
            renderSalesKpi();
            $('wcHeroChartCaption').textContent = m.name + ' / ' + period + '-day example trend';
            // Revenue is rendered separately from the period-specific illustrative chart.
            $('wcHeroAxisStart').textContent = period === 7 ? 'Day 1' : period === 30 ? 'Day 1' : 'Day 1';
            $('wcHeroAxisEnd').textContent = 'Day ' + period;
            canvasSvg.setAttribute('aria-label', 'Synthetic ' + m.name + ' order trend across ' + period + ' illustrated days');
            pointsGroup.replaceChildren();
            for (let i = 0; i < xy.length; i++) {
                const c = document.createElementNS(SVG_NS, 'circle');
                c.setAttribute('class', 'wc-hero__chart-point');
                c.setAttribute('cx', xy[i][0].toFixed(2));
                c.setAttribute('cy', xy[i][1].toFixed(2));
                c.setAttribute('r', '3.6');
                c.setAttribute('tabindex', '0');
                c.setAttribute('role', 'button');
                const sampleDay = Math.round(i * (period - 1) / (xy.length - 1)) + 1;
                const name = 'Illustrative day ' + sampleDay + ': ' + dataset[i] + ' sample activity units';
                c.setAttribute('aria-label', name);
                const t = document.createElementNS(SVG_NS, 'title');
                t.textContent = name;
                c.appendChild(t);
                c.addEventListener('pointerenter', () => showTooltip(name));
                c.addEventListener('pointerleave', hideTooltip);
                c.addEventListener('focus', () => showTooltip(name));
                c.addEventListener('blur', hideTooltip);
                c.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        showTooltip(name);
                    }
                });
                pointsGroup.appendChild(c);
            }
            hideTooltip();
            if (!reduced && typeof chartLine.getTotalLength === 'function') {
                const length = chartLine.getTotalLength();
                chartLine.style.transition = 'none';
                chartLine.style.strokeDasharray = String(length);
                chartLine.style.strokeDashoffset = String(length);
                requestAnimationFrame(() => {
                    if (!chartLine.isConnected) return;
                    chartLine.style.transition = 'stroke-dashoffset .85s cubic-bezier(.2,.7,.2,1)';
                    chartLine.style.strokeDashoffset = '0';
                });
            } else {
                chartLine.style.strokeDasharray = 'none';
                chartLine.style.strokeDashoffset = '0';
            }
        }

        function renderOperations() {
            const m = models[state.market],
                idx = state.phase;
            $('wcHeroStage').textContent = m.phase[idx];
            const progress = (idx + 1) * 25;
            $('wcHeroProgressBar').style.width = progress + '%';
            $('wcHeroProgressText').textContent = progress + '%';
            $('wcHeroStock').textContent = String(m.stock - (idx >= 1 ? 1 : 0));
            $('wcHeroInventoryNote').textContent = idx === 0 ? 'Sample stock • sync queued' : idx === 1 ? 'Sample stock • reconciling' : 'Sample stock • synchronized';
            $('wcHeroRoutingStage').textContent = String(idx + 1).padStart(2, '0') + ' / ' + phases[idx];
            $('wcHeroRoutingStatus').textContent = ['Awaiting stock check', 'Quantity verified', 'Fulfillment pending', 'Workflow completed'][idx];
            root.querySelectorAll('[data-wc-hero-step]').forEach(el => el.classList.toggle('is-active', Number(el.dataset.wcHeroStep) <= idx));
            $('wcHeroSync').textContent = idx === 0 ? 'In queue' : idx === 1 ? 'Checking' : 'Complete';
            $('wcHeroCampaign').textContent = m.campaign;
            $('wcHeroCampaignStatus').textContent = idx === 3 ? 'Review completed' : m.status;
            const footerStatus = $('wcHeroFooterStatus');
            if (footerStatus) footerStatus.textContent = 'Demo: ' + phases[idx];
            Array.from(root.querySelectorAll('#wcHeroSparkBars i')).forEach((bar, i) => {
                const height = 28 + ((i * 13 + m.seed * 9 + idx * 7) % 61);
                bar.style.height = height + '%';
            });
        }

        function selectMarket(key) {
            if (!(key in models)) return;
            state.market = key;
            state.phase = 0;
            state.eventIndex = 0;
            state.elapsed = 0;
            const m = models[key];
            marketButtons.forEach(button => button.setAttribute('aria-pressed', String(button.dataset.wcHeroMarket === key)));
            $('wcHeroMarketTitle').textContent = m.title;
            $('wcHeroMarketDescription').textContent = m.description;
            $('wcHeroCurrentChannel').textContent = 'Viewing ' + m.name + ' sample';
            $('wcHeroRouteChannel').textContent = m.name;
            renderOperations();
            renderChart();
            updateFeed(true);
        }

        function selectRange(value) {
            const number = Number(value);
            if (![7, 30, 90].includes(number)) return;
            state.range = number;
            rangeButtons.forEach(button => button.setAttribute('aria-pressed', String(Number(button.dataset.wcHeroRange) === number)));
            renderChart();
        }

        function advance() {
            state.elapsed++;
            state.phase = (state.phase + 1) % 4;
            state.eventIndex = (state.eventIndex + 1) % models[state.market].workflow.length;
            renderOperations();
            updateFeed(false);
            renderChart();
        }

        function shouldRun() {
            return nearViewport && !document.hidden && !reduced;
        }

        function reconcileTimer() {
            if (shouldRun()) {
                if (!timer) timer = window.setInterval(advance, 5600);
            } else if (timer) {
                window.clearInterval(timer);
                timer = null;
            }
            reconcileSalesPolling();
        }
        marketButtons.forEach(button => button.addEventListener('click', () => selectMarket(button.dataset.wcHeroMarket)));
        rangeButtons.forEach(button => button.addEventListener('click', () => selectRange(button.dataset.wcHeroRange)));
        document.addEventListener('visibilitychange', reconcileTimer);
        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver(entries => {
                nearViewport = entries.some(entry => entry.isIntersecting);
                reconcileTimer();
            }, {
                threshold: .05
            });
            io.observe(root);
        } else {
            nearViewport = true;
            reconcileTimer();
        }
        window.addEventListener('pagehide', () => {
            nearViewport = false;
            reconcileTimer();
        }, {
            passive: true
        });
        window.addEventListener('pageshow', () => {
            if (!('IntersectionObserver' in window)) nearViewport = true;
            reconcileTimer();
        }, {
            passive: true
        });
        // Full-width dashboard remains level and readable; no pointer-driven tilt.
        selectMarket('amazon');
        selectRange(7);
        refreshDatabaseSales();
        root.classList.add('wc-hero--ready');
    })();
</script>

<?php include 'footer.php'; ?>