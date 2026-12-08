<!-- ==========================================================
     SECTION 5 -- WHY THE WOLF COMMERCE
     Premium two-column layout with 3D scroll animation.
     ========================================================== -->
<section class="wolf-why-section" id="whyWolfCommerce">
  <div class="wolf-why-container">

    <!-- Left Column -->
    <div class="wolf-why-intro">
      <div class="wolf-why-eyebrow" id="wolfWhyEyebrow">
        <span class="wolf-why-eyebrow-line"></span>
        WHY THE WOLF COMMERCE
      </div>
      <h2 class="wolf-why-heading" id="wolfWhyHeading">
        Built On Trust
      </h2>
      <p class="wolf-why-description" id="wolfWhyDescription">
        We combine intelligent automation, marketplace expertise, and scalable growth strategies to help brands build profitable businesses across Amazon, Walmart, Shopify, TikTok Shop, eBay, and Etsy.
      </p>
      <a href="#" class="wolf-why-cta" id="wolfWhy  Cta">
        <span>Start Your Automation Journey</span>
        <span class="wolf-why-cta-arrow" aria-hidden="true">↗</span>
      </a>
    </div>

    <!-- Right Column - 6 Feature Cards with 3D Animation -->
    <div class="wolf-why-cards" id="wolfWhyCards">

      <!-- Card 01 - Enters from LEFT with 3D rotation -->
      <article class="wolf-why-card" data-index="0" data-direction="left">
        <div class="wolf-why-card-inner">
          <div class="wolf-why-card-top">
            <span class="wolf-why-card-number">01</span>
            <span class="wolf-why-card-status" aria-hidden="true"></span>
          </div>
          <h3>Marketplace Experts</h3>
          <p>Specialists with deep experience across Amazon, Walmart, Shopify, Etsy, TikTok Shop, and eBay.</p>
          <div class="wolf-why-card-shine" aria-hidden="true"></div>
        </div>
      </article>

      <!-- Card 02 - Enters from RIGHT with 3D rotation -->
      <article class="wolf-why-card" data-index="1" data-direction="right">
        <div class="wolf-why-card-inner">
          <div class="wolf-why-card-top">
            <span class="wolf-why-card-number">02</span>
            <span class="wolf-why-card-status" aria-hidden="true"></span>
          </div>
          <h3>AI-Powered Automation</h3>
          <p>Intelligent workflows that automate repetitive operations and improve efficiency.</p>
          <div class="wolf-why-card-shine" aria-hidden="true"></div>
        </div>
      </article>

      <!-- Card 03 - Enters from LEFT with 3D rotation -->
      <article class="wolf-why-card" data-index="2" data-direction="left">
        <div class="wolf-why-card-inner">
          <div class="wolf-why-card-top">
            <span class="wolf-why-card-number">03</span>
            <span class="wolf-why-card-status" aria-hidden="true"></span>
          </div>
          <h3>Transparent Growth</h3>
          <p>Real-time reporting, measurable performance, and complete operational visibility.</p>
          <div class="wolf-why-card-shine" aria-hidden="true"></div>
        </div>
      </article>

      <!-- Card 04 - Enters from RIGHT with 3D rotation -->
      <article class="wolf-why-card" data-index="3" data-direction="right">
        <div class="wolf-why-card-inner">
          <div class="wolf-why-card-top">
            <span class="wolf-why-card-number">04</span>
            <span class="wolf-why-card-status" aria-hidden="true"></span>
          </div>
          <h3>Scalable Systems</h3>
          <p>Automation designed to grow with your business without increasing complexity.</p>
          <div class="wolf-why-card-shine" aria-hidden="true"></div>
        </div>
      </article>

      <!-- Card 05 - Enters from LEFT with 3D rotation -->
      <article class="wolf-why-card" data-index="4" data-direction="left">
        <div class="wolf-why-card-inner">
          <div class="wolf-why-card-top">
            <span class="wolf-why-card-number">05</span>
            <span class="wolf-why-card-status" aria-hidden="true"></span>
          </div>
          <h3>Dedicated Support</h3>
          <p>Continuous monitoring, optimization, and expert assistance whenever you need it.</p>
          <div class="wolf-why-card-shine" aria-hidden="true"></div>
        </div>
      </article>

      <!-- Card 06 - Enters from RIGHT with 3D rotation -->
      <article class="wolf-why-card" data-index="5" data-direction="right">
        <div class="wolf-why-card-inner">
          <div class="wolf-why-card-top">
            <span class="wolf-why-card-number">06</span>
            <span class="wolf-why-card-status" aria-hidden="true"></span>
          </div>
          <h3>Long-Term Partnership</h3>
          <p>We focus on sustainable business growth instead of short-term results.</p>
          <div class="wolf-why-card-shine" aria-hidden="true"></div>
        </div>
      </article>

    </div>
  </div>
</section>

<style>
/* ==========================================================
   SECTION 5 -- WHY THE WOLF COMMERCE - 3D ANIMATED
   Premium two-column layout with 3D scroll animation.
   All classes prefixed with "wolf-why-" for uniqueness.
   ========================================================== */
.wolf-why-section {
  position: relative;
  display: block;
  width: 100%;
  height: auto;
  min-height: 0;
  clear: both;
  isolation: isolate;
  overflow-x: clip;
  overflow-y: visible;
  background: var(--bg-deep);
  border-top: 1px solid var(--line);
  border-bottom: 1px solid var(--line);
  padding: 140px 5% 100px;
  background:
    radial-gradient(circle at 18% 35%, rgba(7, 214, 160, 0.08), transparent 34%),
    radial-gradient(circle at 82% 70%, rgba(13, 64, 55, 0.10), transparent 38%),
    var(--bg-deep);
}

.wolf-why-container {
  width: min(100%, 1380px);
  margin: 0 auto;
  display: grid;
  grid-template-columns: minmax(340px, 0.82fr) minmax(520px, 1.18fr);
  gap: clamp(60px, 7vw, 120px);
  align-items: start;
}

/* ===== LEFT COLUMN ===== */
.wolf-why-intro {
  position: sticky;
  top: 100px;
  align-self: start;
  padding-top: 10px;
}

.wolf-why-eyebrow {
  display: flex;
  align-items: center;
  gap: 10px;
  font-family: 'Poppins', sans-serif;
  font-size: 12.5px;
  font-weight: 600;
  letter-spacing: 3px;
  text-transform: uppercase;
  color: var(--pink);
  margin-bottom: 22px;
  opacity: 0;
  transform: translateY(12px);
}
.wolf-why-eyebrow-line {
  width: 34px;
  height: 1px;
  background: var(--pink);
}

.wolf-why-heading {
  font-family: 'Poppins', sans-serif;
  font-size: clamp(44px, 5.5vw, 82px);
  font-weight: 600;
  line-height: 0.96;
  letter-spacing: -0.04em;
  color: var(--ink);
  margin-bottom: 22px;
  opacity: 0;
  transform: translateY(16px);
}

.wolf-why-description {
  font-family: 'Poppins', sans-serif;
  color: var(--muted);
  font-size: clamp(14px, 1.05vw, 16px);
  line-height: 1.7;
  max-width: 460px;
  margin-bottom: 34px;
  opacity: 0;
  transform: translateY(12px);
}

/* CTA Button */
.wolf-why-cta {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  font-family: 'Poppins', sans-serif;
  font-size: 14px;
  font-weight: 600;
  color: var(--ink);
  text-decoration: none;
  padding: 14px 32px;
  border-radius: 100px;
  border: 1px solid var(--line);
  background: rgba(255, 255, 255, 0.02);
  transition: border-color 0.3s ease, color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
  opacity: 0;
  transform: translateY(20px);
  width: fit-content;
  position: relative;
  overflow: hidden;
}
.wolf-why-cta::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, rgba(7, 214, 160, 0.08), transparent 50%);
  pointer-events: none;
  opacity: 0;
  transition: opacity 0.4s ease;
}
.wolf-why-cta .wolf-why-cta-arrow {
  font-size: 18px;
  color: var(--pink);
  transition: transform 0.3s ease;
}
.wolf-why-cta:hover {
  border-color: var(--pink);
  color: var(--pink);
  transform: translateY(-3px);
  box-shadow: 0 0 40px rgba(7, 214, 160, 0.08);
}
.wolf-why-cta:hover::before {
  opacity: 1;
}
.wolf-why-cta:hover .wolf-why-cta-arrow {
  transform: translateX(4px);
}
.wolf-why-cta:focus-visible {
  outline: 2px solid var(--pink);
  outline-offset: 4px;
}

/* ===== RIGHT COLUMN - 3D CARDS ===== */
.wolf-why-cards {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
  perspective: 1200px;
}

.wolf-why-card {
  position: relative;
  transform-style: preserve-3d;
  perspective: 800px;
  cursor: default;
  opacity: 0;
}

.wolf-why-card-inner {
  background:
    linear-gradient(145deg, rgba(13, 64, 55, 0.26), rgba(0, 0, 0, 0.92));
  border: 1px solid var(--line);
  border-radius: 22px;
  padding: 28px 24px 26px;
  transition: border-color 0.4s ease, box-shadow 0.4s ease, transform 0.35s ease;
  transform-style: preserve-3d;
  will-change: transform, opacity, filter;
  position: relative;
  backdrop-filter: blur(4px);
  -webkit-backdrop-filter: blur(4px);
  display: flex;
  flex-direction: column;
  min-height: 200px;
  overflow: hidden;
}

/* Different heights for premium staggered appearance */
.wolf-why-card:nth-child(1) .wolf-why-card-inner { min-height: 220px; }
.wolf-why-card:nth-child(2) .wolf-why-card-inner { min-height: 190px; }
.wolf-why-card:nth-child(3) .wolf-why-card-inner { min-height: 210px; }
.wolf-why-card:nth-child(4) .wolf-why-card-inner { min-height: 195px; }
.wolf-why-card:nth-child(5) .wolf-why-card-inner { min-height: 215px; }
.wolf-why-card:nth-child(6) .wolf-why-card-inner { min-height: 185px; }

.wolf-why-card-inner::before {
  content: '';
  position: absolute;
  inset: -2px;
  border-radius: 24px;
  padding: 2px;
  background: linear-gradient(145deg, rgba(7, 214, 160, 0.08), transparent 50%);
  -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
  -webkit-mask-composite: xor;
  mask-composite: exclude;
  pointer-events: none;
  opacity: 0;
  transition: opacity 0.4s ease;
}

.wolf-why-card.is-visible .wolf-why-card-inner::before {
  opacity: 1;
}

/* Shine effect */
.wolf-why-card-shine {
  position: absolute;
  top: -50%;
  left: -50%;
  width: 200%;
  height: 200%;
  background: radial-gradient(circle at 30% 40%, rgba(7, 214, 160, 0.04), transparent 60%);
  pointer-events: none;
  opacity: 0;
  transition: opacity 0.6s ease;
  transform: rotate(15deg) scale(1.2);
}

.wolf-why-card.is-visible .wolf-why-card-shine {
  opacity: 1;
  animation: wolfWhyShineFloat 6s ease-in-out infinite alternate;
}

@keyframes wolfWhyShineFloat {
  0% { transform: rotate(15deg) scale(1.2) translate(0, 0); }
  100% { transform: rotate(15deg) scale(1.2) translate(-10%, -10%); }
}

.wolf-why-card-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 14px;
  position: relative;
  z-index: 2;
}

.wolf-why-card-number {
  font-family: 'Poppins', sans-serif;
  font-weight: 600;
  font-size: 28px;
  line-height: 1;
  color: var(--pink);
  text-shadow: 0 0 20px rgba(7, 214, 160, 0.10);
  transition: text-shadow 0.4s ease;
}

.wolf-why-card-status {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: var(--pink);
  box-shadow: 0 0 10px 2px rgba(7, 214, 160, 0.25);
  flex-shrink: 0;
  transition: box-shadow 0.4s ease;
  animation: wolfWhyStatusGlow 2.4s ease-in-out infinite;
}

@keyframes wolfWhyStatusGlow {
  0%, 100% { box-shadow: 0 0 10px 2px rgba(7, 214, 160, 0.25); }
  50% { box-shadow: 0 0 24px 6px rgba(7, 214, 160, 0.5); }
}

.wolf-why-card h3 {
  font-family: 'Poppins', sans-serif;
  font-weight: 700;
  font-size: clamp(18px, 1.5vw, 24px);
  color: var(--ink);
  margin-bottom: 8px;
  transition: color 0.3s ease;
  line-height: 1.2;
  position: relative;
  z-index: 2;
}

.wolf-why-card p {
  font-family: 'Poppins', sans-serif;
  font-size: 13px;
  line-height: 1.6;
  color: var(--muted);
  flex: 1;
  position: relative;
  z-index: 2;
}

/* Hover states (desktop only) */
@media (hover: hover) and (pointer: fine) {
  .wolf-why-card:hover .wolf-why-card-inner {
    border-color: rgba(7, 214, 160, 0.4);
    box-shadow: 0 0 60px rgba(7, 214, 160, 0.08);
  }
  .wolf-why-card:hover .wolf-why-card-number {
    text-shadow: 0 0 40px rgba(7, 214, 160, 0.3);
  }
  .wolf-why-card:hover .wolf-why-card-status {
    box-shadow: 0 0 30px 8px rgba(7, 214, 160, 0.6);
  }
  .wolf-why-card:hover h3 {
    color: var(--pink);
  }
  .wolf-why-card:hover .wolf-why-card-shine {
    opacity: 0.7;
  }
}

/* ===== RESPONSIVE ===== */

/* Tablet */
@media (max-width: 1024px) {
  .wolf-why-section {
    padding: 100px 5% 80px;
  }
  .wolf-why-container {
    grid-template-columns: 1fr;
    gap: 60px;
  }
  .wolf-why-intro {
    position: relative;
    top: auto;
    text-align: center;
    padding-top: 0;
  }
  .wolf-why-heading {
    font-size: clamp(38px, 5vw, 56px);
  }
  .wolf-why-description {
    max-width: 100%;
    margin-left: auto;
    margin-right: auto;
  }
  .wolf-why-cta {
    margin: 0 auto;
  }
  .wolf-why-cards {
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    perspective: none;
  }
  .wolf-why-card {
    opacity: 1;
    perspective: none;
  }
  .wolf-why-card-inner {
    min-height: 170px !important;
    padding: 24px 20px 22px;
    transform: none !important;
  }
  .wolf-why-card h3 {
    font-size: clamp(17px, 2vw, 22px);
  }
  .wolf-why-card-number {
    font-size: 24px;
  }
  .wolf-why-card-shine {
    display: none;
  }
}

/* Mobile */
@media (max-width: 760px) {
  .wolf-why-section {
    padding: 80px 4% 60px;
  }
  .wolf-why-container {
    gap: 40px;
  }
  .wolf-why-heading {
    font-size: clamp(34px, 10vw, 46px);
  }
  .wolf-why-description {
    font-size: 14px;
  }
  .wolf-why-cta {
    font-size: 13px;
    padding: 12px 26px;
    width: 100%;
    justify-content: center;
  }
  .wolf-why-cards {
    grid-template-columns: 1fr;
    gap: 14px;
  }
  .wolf-why-card-inner {
    min-height: auto !important;
    padding: 20px 18px 18px;
    transform: none !important;
  }
  .wolf-why-card h3 {
    font-size: clamp(18px, 5vw, 24px);
  }
  .wolf-why-card p {
    font-size: 12.5px;
  }
  .wolf-why-card-number {
    font-size: 22px;
  }
  .wolf-why-card-top {
    margin-bottom: 10px;
  }
  .wolf-why-card-status {
    width: 6px;
    height: 6px;
  }
  .wolf-why-card-shine {
    display: none;
  }
}

/* Small phones */
@media (max-width: 480px) {
  .wolf-why-section {
    padding: 60px 4% 50px;
  }
  .wolf-why-heading {
    font-size: clamp(28px, 10vw, 36px);
  }
  .wolf-why-card-inner {
    padding: 18px 16px 16px;
  }
  .wolf-why-card h3 {
    font-size: clamp(17px, 5vw, 22px);
  }
  .wolf-why-card-number {
    font-size: 20px;
  }
  .wolf-why-card p {
    font-size: 12px;
  }
  .wolf-why-cta {
    font-size: 12px;
    padding: 10px 20px;
  }
}

/* Reduced motion */
@media (prefers-reduced-motion: reduce) {
  .wolf-why-card {
    opacity: 1 !important;
    transform: none !important;
  }
  .wolf-why-card-inner {
    transform: none !important;
  }
  .wolf-why-card.is-visible .wolf-why-card-inner::before {
    opacity: 1;
  }
  .wolf-why-card-shine {
    display: none !important;
  }
  .wolf-why-eyebrow,
  .wolf-why-heading,
  .wolf-why-description,
  .wolf-why-cta {
    opacity: 1 !important;
    transform: none !important;
  }
  .wolf-why-card-status {
    animation: none !important;
  }
  .wolf-why-cta:hover {
    transform: none !important;
  }
  .wolf-why-card:hover .wolf-why-card-inner {
    transform: none !important;
  }
}
</style>

<script>
(function() {
  "use strict";

  var wolfWhyInitialized = false;
  var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function initWolfWhySection() {
    if (wolfWhyInitialized) return;
    var section = document.getElementById('whyWolfCommerce');
    if (!section) return;
    wolfWhyInitialized = true;

    var eyebrow = document.getElementById('wolfWhyEyebrow');
    var heading = document.getElementById('wolfWhyHeading');
    var description = document.getElementById('wolfWhyDescription');
    var cta = document.getElementById('wolfWhyCta');
    var cards = document.querySelectorAll('.wolf-why-card');

    // Show everything immediately for reduced motion
    if (prefersReducedMotion) {
      gsap.set([eyebrow, heading, description, cta], { opacity: 1, y: 0 });
      gsap.set(cards, { opacity: 1 });
      cards.forEach(function(c) { c.classList.add('is-visible'); });
      return;
    }

    // Initial states
    gsap.set([eyebrow, heading, description, cta], { opacity: 0 });
    gsap.set(eyebrow, { y: 12 });
    gsap.set(heading, { y: 16 });
    gsap.set(description, { y: 12 });
    gsap.set(cta, { y: 20 });

    // 3D Card initial states with direction-based offsets
    cards.forEach(function(card, i) {
      var direction = card.getAttribute('data-direction') || 'left';
      var xOffset = direction === 'left' ? -120 : 120;
      var rotY = direction === 'left' ? -15 : 15;
      var zOffset = -80;

      gsap.set(card, {
        opacity: 0,
        x: xOffset,
        z: zOffset,
        rotationY: rotY,
        scale: 0.85,
        filter: 'blur(8px)',
        transformPerspective: 1200,
        transformOrigin: '50% 50%'
      });
    });

    // One-shot reveal when section enters viewport
    ScrollTrigger.create({
      trigger: '#whyWolfCommerce',
      start: 'top 78%',
      once: true,
      onEnter: function() {
        // Intro elements
        gsap.to(eyebrow, { opacity: 1, y: 0, duration: 0.6, ease: 'power3.out' });
        gsap.to(heading, { opacity: 1, y: 0, duration: 0.7, ease: 'power3.out', delay: 0.08 });
        gsap.to(description, { opacity: 1, y: 0, duration: 0.6, ease: 'power3.out', delay: 0.16 });
        gsap.to(cta, { opacity: 1, y: 0, duration: 0.6, ease: 'power3.out', delay: 0.24 });

        // 3D Cards stagger with depth and direction animation
        gsap.to(cards, {
          opacity: 1,
          x: 0,
          y: 0,
          z: 0,
          rotationY: 0,
          scale: 1,
          filter: 'blur(0px)',
          duration: 1.2,
          ease: 'power3.out',
          stagger: 0.10,
          transformPerspective: 1200,
          transformOrigin: '50% 50%',
          onComplete: function() {
            cards.forEach(function(c) { c.classList.add('is-visible'); });
            
            // Subtle floating 3D animation
            cards.forEach(function(card, i) {
              var floatDelay = i * 0.12;
              var floatDuration = 2.6 + Math.random() * 0.4;
              var floatY = -4 - Math.random() * 3;
              var floatRotX = 0.5 + Math.random() * 0.5;
              var floatRotY = 0.5 + Math.random() * 0.5;

              gsap.to(card, {
                y: floatY,
                rotationX: floatRotX,
                rotationY: floatRotY,
                duration: floatDuration,
                ease: 'sine.inOut',
                yoyo: true,
                repeat: -1,
                delay: floatDelay,
                transformPerspective: 1200,
                transformOrigin: '50% 50%',
                overwrite: 'auto'
              });
            });
          }
        });
      }
    });

    // Desktop 3D hover tilt (only desktop, after reveal)
    if (window.matchMedia('(hover: hover) and (pointer: fine)').matches && !prefersReducedMotion) {
      var isDesktop = window.innerWidth > 1024;
      if (isDesktop) {
        cards.forEach(function(card) {
          initWolfWhyCard3DTilt(card);
        });
      }
    }

    // Responsive cleanup for mobile/tablet
    gsap.matchMedia().add({
      isMobile: '(max-width: 1024px)'
    }, function(context) {
      if (context.conditions.isMobile) {
        // Remove 3D transforms on mobile
        cards.forEach(function(card) {
          gsap.set(card, {
            x: 0,
            y: 0,
            z: 0,
            rotationX: 0,
            rotationY: 0,
            rotationZ: 0,
            scale: 1,
            filter: 'blur(0px)',
            transformPerspective: 'none',
            transformOrigin: '50% 50%'
          });
          // Remove tilt handlers
          if (card._wolfWhyTiltHandler) {
            card.removeEventListener('pointermove', card._wolfWhyTiltHandler);
            card.removeEventListener('pointerleave', card._wolfWhyTiltHandler);
            card._wolfWhyTiltHandler = null;
          }
        });
        return function() {};
      }
    });

    // Cleanup on page unload
    window.addEventListener('beforeunload', function() {
      // ScrollTrigger will clean up automatically
    });
  }

  function initWolfWhyCard3DTilt(card) {
    if (!card) return;
    if (card._wolfWhyTiltHandler) return;

    var rect, centerX, centerY;
    var rafId = null;
    var isHovering = false;

    function updateRect() {
      rect = card.getBoundingClientRect();
      centerX = rect.left + rect.width / 2;
      centerY = rect.top + rect.height / 2;
    }

    function handleMove(e) {
      if (!rect) updateRect();
      if (!isHovering) {
        isHovering = true;
        // Small lift on hover
        gsap.to(card, {
          z: 20,
          duration: 0.2,
          ease: 'power2.out',
          overwrite: 'auto'
        });
      }

      var clientX = e.clientX, clientY = e.clientY;
      var relX = (clientX - centerX) / (rect.width / 2);
      var relY = (clientY - centerY) / (rect.height / 2);
      
      // Max rotation 5 degrees, subtle
      var rotY = Math.min(Math.max(relX * 5, -5), 5);
      var rotX = Math.min(Math.max(-relY * 4, -4), 4);

      if (rafId) cancelAnimationFrame(rafId);
      rafId = requestAnimationFrame(function() {
        gsap.to(card, {
          rotationX: rotX,
          rotationY: rotY,
          duration: 0.15,
          ease: 'power1.out',
          overwrite: 'auto'
        });
        rafId = null;
      });
    }

    function handleLeave() {
      isHovering = false;
      if (rafId) cancelAnimationFrame(rafId);
      rafId = null;
      gsap.to(card, {
        rotationX: 0,
        rotationY: 0,
        z: 0,
        duration: 0.4,
        ease: 'power2.out',
        overwrite: 'auto'
      });
    }

    card._wolfWhyTiltHandler = handleMove;

    card.addEventListener('pointermove', handleMove);
    card.addEventListener('pointerleave', handleLeave);

    var resizeHandler = function() { updateRect(); };
    window.addEventListener('resize', resizeHandler);
    card._wolfWhyTiltResizeHandler = resizeHandler;

    requestAnimationFrame(updateRect);
  }

  // Wait for GSAP and ScrollTrigger to be ready
  function init() {
    if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') {
      setTimeout(init, 100);
      return;
    }
    initWolfWhySection();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

})();
</script>