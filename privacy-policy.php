<?php $wolfSeoPage = 'privacy-policy.php';
include __DIR__ . '/header.php'; ?>

<!-- =====================================================================
     PAGE SPECIFIC CSS (Only for Privacy Policy Page)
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
    .section-padding { padding: 100px 0 120px; }
    .container-custom { max-width: 1280px; margin: 0 auto; padding: 0 20px; }
    .content-max-width { max-width: 900px; margin: 0 auto; }

    /* ----- PREMIUM BUTTONS ----- */
    .btn-primary-wolf {
        display: inline-block; padding: 14px 36px; border-radius: 100px;
        background: var(--pink); color: #000; font-weight: 600; font-size: 14px;
        text-decoration: none; transition: all 0.3s cubic-bezier(0.2, 0.9, 0.3, 1.2);
        box-shadow: 0 0 20px rgba(7,214,160,0.2); border: none; cursor: pointer;
    }
    .btn-primary-wolf:hover { transform: scale(1.05); box-shadow: 0 0 50px rgba(7,214,160,0.4); background: #06c08e; }

    /* =====================================================================
       SECTION 1: PREMIUM HERO
    ====================================================================== */
    .pp-hero {
        position: relative; width: 100%; min-height: 60vh; min-height: 60svh;
        display: flex; align-items: center; padding: 140px 0 80px; overflow: hidden; isolation: isolate;
    }
    .pp-hero__bg { position: absolute; inset: 0; z-index: 0; pointer-events: none; background: radial-gradient(ellipse 60% 50% at 50% 40%, rgba(7,214,160,0.08), transparent 70%); }
    .pp-hero__bg::before { content: ''; position: absolute; inset: -50%; background: conic-gradient(from 0deg at 50% 50%, transparent 0deg, rgba(7,214,160,0.03) 60deg, transparent 120deg, rgba(7,214,160,0.03) 180deg, transparent 240deg, rgba(7,214,160,0.03) 300deg, transparent 360deg); animation: hero-spin 30s linear infinite; opacity: 0.5; }
    @keyframes hero-spin { to { transform: rotate(360deg); } }
    
    .pp-hero__inner { position: relative; z-index: 2; text-align: center; }
    .pp-hero__badge { display: inline-flex; align-items: center; gap: 10px; font-family: 'Inter', sans-serif; font-size: 11.5px; font-weight: 600; letter-spacing: 2.5px; text-transform: uppercase; color: var(--pink); margin-bottom: 24px; }
    .pp-hero__badge::before, .pp-hero__badge::after { content: ''; width: 22px; height: 1px; background: var(--pink); box-shadow: 0 0 8px rgba(7,214,160,0.6); }
    .pp-hero__title { font-family: 'Poppins', sans-serif; font-weight: 600; font-size: clamp(42px, 5vw, 68px); line-height: 1.08; letter-spacing: -0.02em; color: var(--ink); margin-bottom: 20px; }
    .pp-hero__title span { color: var(--pink); text-shadow: 0 0 40px rgba(7,214,160,0.15); }
    .pp-hero__desc { font-family: 'Inter', sans-serif; font-size: clamp(16px, 1.1vw, 18px); line-height: 1.7; color: var(--muted); max-width: 640px; margin: 0 auto; }

    /* =====================================================================
       SECTION 2: PRIVACY POLICY CONTENT
    ====================================================================== */
    .pp-content-section {
        background: var(--bg); position: relative; overflow: hidden; isolation: isolate; padding-bottom: 120px;
    }
    .pp-content-section__bg { position: absolute; inset: 0; z-index: 0; pointer-events: none; background: radial-gradient(ellipse 60% 50% at 50% 30%, rgba(7,214,160,0.04), transparent 70%); }
    
    .pp-content-wrapper {
        position: relative; z-index: 2; display: grid; grid-template-columns: 280px 1fr; gap: 60px; align-items: start;
    }

    /* ---- Table of Contents (Sidebar) ---- */
    .pp-toc {
        position: sticky; top: 120px; padding: 30px 24px; border-radius: 24px;
        background: linear-gradient(160deg, rgba(255,255,255,0.04), rgba(255,255,255,0.01));
        border: 1px solid rgba(255,255,255,0.04); backdrop-filter: blur(12px);
        box-shadow: 0 20px 50px rgba(0,0,0,0.4);
    }
    .pp-toc__title { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 18px; color: var(--ink); margin-bottom: 20px; display: block; border-bottom: 1px solid rgba(255,255,255,0.06); padding-bottom: 12px; }
    .pp-toc__list { list-style: none; display: flex; flex-direction: column; gap: 12px; }
    .pp-toc__list a { color: var(--muted); text-decoration: none; font-size: 14px; font-weight: 500; transition: all 0.3s ease; }
    .pp-toc__list a:hover { color: var(--pink); transform: translateX(4px); }

    /* ---- Content Blocks ---- */
    .pp-block {
        padding: 40px; border-radius: 24px; margin-bottom: 40px;
        background: linear-gradient(160deg, rgba(255,255,255,0.03), rgba(255,255,255,0.005));
        border: 1px solid rgba(255,255,255,0.04); backdrop-filter: blur(8px);
        transition: all 0.4s ease;
    }
    .pp-block:hover { border-color: rgba(7,214,160,0.08); box-shadow: 0 20px 50px rgba(0,0,0,0.3); }
    .pp-block__title { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 24px; color: var(--ink); margin-bottom: 16px; display: flex; align-items: center; gap: 12px; }
    .pp-block__title .icon { color: var(--pink); font-size: 20px; }
    .pp-block__text { font-family: 'Inter', sans-serif; font-size: 15px; line-height: 1.8; color: var(--muted); }
    .pp-block__text strong { color: var(--ink); }
    .pp-block__list { padding-left: 20px; margin: 16px 0; }
    .pp-block__list li { font-family: 'Inter', sans-serif; font-size: 15px; line-height: 1.8; color: var(--muted); margin-bottom: 8px; }
    .pp-block__list li strong { color: var(--ink); }

    /* Contact info box */
    .pp-contact-box {
        margin-top: 30px; padding: 24px 28px; border-radius: 20px;
        background: rgba(7, 214, 160, 0.04); border: 1px solid rgba(7, 214, 160, 0.1);
    }
    .pp-contact-box p { font-family: 'Inter', sans-serif; font-size: 15px; color: var(--ink); line-height: 1.7; margin-bottom: 4px; }
    .pp-contact-box p span { color: var(--pink); font-weight: 600; }

    /* =====================================================================
       RESPONSIVE DESIGN
    ====================================================================== */
    @media (min-width: 1300px) and (max-width: 1468px) {
        .container-custom { max-width: 1200px; }
        .pp-content-wrapper { grid-template-columns: 240px 1fr; gap: 40px; }
    }

    @media (max-width: 1024px) {
        .pp-content-wrapper { grid-template-columns: 1fr; gap: 40px; }
        .pp-toc { position: relative; top: 0; display: none; /* Hide TOC on tablet/mobile for cleaner layout, or keep it as a collapsible if preferred */ }
        /* We will hide TOC on mobile to keep the page clean. */
    }

    @media (max-width: 768px) {
        .pp-hero { min-height: 40vh; padding: 120px 0 60px; }
        .pp-block { padding: 24px 16px; }
        .pp-block__title { font-size: 20px; }
        .pp-contact-box { padding: 16px 20px; }
        .pp-hero__title { font-size: 32px; }
    }

    @media (max-width: 576px) {
        .section-padding { padding: 60px 0 80px; }
        .pp-content-section { padding-bottom: 80px; }
        .pp-block { padding: 20px 14px; border-radius: 16px; margin-bottom: 24px; }
        .pp-block__title { font-size: 18px; }
        .pp-block__text, .pp-block__list li { font-size: 14px; line-height: 1.7; }
        .pp-hero__title { font-size: 28px; }
        .pp-hero__desc { font-size: 14px; }
        .pp-contact-box p { font-size: 14px; }
    }
</style>

<!-- =====================================================================
     SECTION 1: PREMIUM HERO
====================================================================== -->
<section class="pp-hero">
    <div class="pp-hero__bg"></div>
    <div class="container-custom pp-hero__inner">
        <span class="pp-hero__badge">Legal</span>
        <h1 class="pp-hero__title">Privacy <span>Policy</span></h1>
        <p class="pp-hero__desc">
            Your privacy matters to us. Learn how The Wolf Commerce collects, uses, stores, and protects your personal information.
        </p>
    </div>
</section>

<!-- =====================================================================
     SECTION 2: PRIVACY POLICY CONTENT
====================================================================== -->
<section class="pp-content-section" id="privacyContent">
    <div class="pp-content-section__bg"></div>
    <div class="container-custom content-max-width">
        
        <!-- Block 1: About The Policy -->
        <div class="pp-block" id="about">
            <h2 class="pp-block__title"> About The Policy</h2>
            <p class="pp-block__text">
                At <strong>The Wolf Commerce</strong>, protecting customer information is one of our top priorities. We collect limited information only when it is needed to provide our services, respond to inquiries, process requests, improve our website, and support our clients more effectively.
            </p>
            <p class="pp-block__text">
                This Privacy Policy explains what information we collect, how we use it, how we protect it, and what choices you have regarding your personal information. By using our website or services, you agree to the practices described in this Privacy Policy.
            </p>
            <p class="pp-block__text">
                We do not rent, sell, or trade our customers' personal information to third parties for marketing purposes.
            </p>
        </div>

        <!-- Block 2: Collected Personal Information -->
        <div class="pp-block" id="collected-info">
            <h2 class="pp-block__title"> Collected Personal Information</h2>
            <p class="pp-block__text">
                The Wolf Commerce may collect personal information that you voluntarily provide when you contact us, request a consultation, fill out a form, place an order, subscribe to updates, or communicate with our team.
            </p>
            <p class="pp-block__text">The information we may collect can include:</p>
            <ul class="pp-block__list">
                <li><strong>Your full name</strong></li>
                <li><strong>Email address</strong></li>
                <li><strong>Phone number</strong></li>
                <li><strong>Business name</strong></li>
                <li><strong>Website or store URL</strong></li>
                <li><strong>Billing or mailing address</strong> where required</li>
                <li><strong>Project details, service requirements, and related business information</strong></li>
            </ul>
            <p class="pp-block__text">
                We may also collect information related to your requested services, such as marketplace platforms you use, store goals, project preferences, and communication history with our team.
            </p>
        </div>

        <!-- Block 3: Utilization of Collected Data -->
        <div class="pp-block" id="data-utilization">
            <h2 class="pp-block__title"> Utilization of Collected Data</h2>
            <p class="pp-block__text">
                The information we collect is used to provide, manage, and improve our services. This may include responding to inquiries, preparing service recommendations, processing orders, managing projects, providing customer support, and communicating important updates.
            </p>
            <p class="pp-block__text">We may use collected information for the following purposes:</p>
            <ul class="pp-block__list">
                <li>To respond to your questions, requests, and consultation inquiries</li>
                <li>To provide eCommerce automation and marketplace support services</li>
                <li>To process payments, invoices, and service-related communication</li>
                <li>To manage client accounts, projects, and service delivery</li>
                <li>To improve website performance, user experience, and service quality</li>
                <li>To send important service updates, business notices, or promotional messages where permitted</li>
            </ul>
            <p class="pp-block__text">We only use your information for legitimate business purposes connected to our services and client support.</p>
        </div>

        <!-- Block 4: Newsletter Subscription -->
        <div class="pp-block" id="newsletter">
            <h2 class="pp-block__title"> Newsletter Subscription</h2>
            <p class="pp-block__text">
                If you subscribe to our newsletter or promotional updates, we may send you emails about our services, offers, website updates, marketplace tips, or business-related information.
            </p>
            <p class="pp-block__text">
                If you no longer want to receive newsletters or promotional communications, you may opt out at any time by following the unsubscribe instructions included in the email, or by contacting us directly.
            </p>
        </div>

        <!-- Block 5: Widgets and Social Media Features -->
        <div class="pp-block" id="social-media">
            <h2 class="pp-block__title"> Widgets and Social Media Features</h2>
            <p class="pp-block__text">
                Our website may include social media features, sharing buttons, embedded content, or interactive tools from platforms such as Facebook, Instagram, LinkedIn, TikTok, or other third-party services.
            </p>
            <p class="pp-block__text">
                These features may collect information such as your IP address, browser details, pages visited on our website, and may set cookies to function properly. Your interaction with these features is governed by the privacy policies of the respective third-party platforms.
            </p>
        </div>

        <!-- Block 6: Third-Party Services -->
        <div class="pp-block" id="third-party">
            <h2 class="pp-block__title"> Third-Party Services</h2>
            <p class="pp-block__text">
                We may work with trusted third-party service providers to help operate our website, process payments, manage communication, provide hosting, analyze website performance, deliver customer support, or complete service-related tasks.
            </p>
            <p class="pp-block__text">
                These third-party providers are only allowed to use your information as needed to provide services on our behalf. They are not permitted to use your personal information for unrelated marketing or independent business purposes.
            </p>
            <p class="pp-block__text">
                We may share information only when necessary for service delivery, legal compliance, payment processing, fraud prevention, technical support, or protection of our rights and business operations.
            </p>
        </div>

        <!-- Block 7: Personal Information Security -->
        <div class="pp-block" id="security">
            <h2 class="pp-block__title"> Personal Information Security</h2>
            <p class="pp-block__text">
                The Wolf Commerce takes reasonable steps to protect personal information from unauthorized access, misuse, loss, disclosure, alteration, or destruction. Where applicable, our website may use Secure Sockets Layer (SSL) technology to help encrypt information transmitted through the website.
            </p>
            <p class="pp-block__text">
                We follow commercially reasonable security practices to protect information during transmission and after it is received. However, no method of transmission over the Internet or electronic storage is completely secure. While we work to protect your information, we cannot guarantee absolute security.
            </p>
        </div>

        <!-- Block 8: Registered Account Access -->
        <div class="pp-block" id="account-access">
            <h2 class="pp-block__title"> Registered Account Access</h2>
            <p class="pp-block__text">
                If our website provides account access, client portals, dashboards, or login-based features, registered users may be able to view certain information connected to their account, project, or service history.
            </p>
            <p class="pp-block__text">
                Users are responsible for keeping their login details confidential. If you believe your account access has been compromised, please contact us as soon as possible so we can assist you.
            </p>
        </div>

        <!-- Block 9: Account Changing, Deleting, and Unsubscribing -->
        <div class="pp-block" id="account-management">
            <h2 class="pp-block__title"> Account Changing, Deleting, and Unsubscribing</h2>
            <p class="pp-block__text">
                You may request to update, correct, unsubscribe from, or delete certain personal information by contacting us directly. We will review your request and respond within a reasonable timeframe, subject to legal, billing, security, and business record requirements.
            </p>
            <p class="pp-block__text">
                We may retain certain information for as long as needed to provide services, complete transactions, maintain records, comply with legal obligations, resolve disputes, prevent fraud, and enforce our agreements.
            </p>
        </div>

        <!-- Block 10: Cookies and Their Applications -->
        <div class="pp-block" id="cookies">
            <h2 class="pp-block__title"> Cookies and Their Applications</h2>
            <p class="pp-block__text">
                Our website may use cookies, browser storage, tracking pixels, analytics tools, and similar technologies to improve website functionality, remember user preferences, understand visitor behavior, and improve the overall browsing experience.
            </p>
            <p class="pp-block__text">
                Cookies are small files stored on your device through your browser. They help our website recognize your browser, remember certain settings, improve performance, and understand how visitors interact with different pages.
            </p>
            <p class="pp-block__text">We may use cookies and similar technologies for:</p>
            <ul class="pp-block__list">
                <li>Website functionality and performance</li>
                <li>Analytics and traffic measurement</li>
                <li>Security and fraud prevention</li>
                <li>Remembering preferences where applicable</li>
                <li>Improving our website content and user experience</li>
            </ul>
            <p class="pp-block__text">
                You can adjust your browser settings to refuse cookies, delete cookies, or notify you when cookies are being used. Please note that disabling cookies may affect some website features or functionality.
            </p>
            <p class="pp-block__text">
                We may also collect general technical information such as IP address, browser type, device type, pages visited, referral source, access times, and general location data. This information helps us diagnose technical issues, improve website performance, and understand visitor activity in aggregate form.
            </p>
        </div>

        <!-- Block 11: Web Beacons / Web Bugs / Clear Gifs -->
        <div class="pp-block" id="web-beacons">
            <h2 class="pp-block__title"> Web Beacons / Web Bugs / Clear Gifs</h2>
            <p class="pp-block__text">
                We may use web beacons, clear gifs, pixels, or similar technologies to understand how visitors interact with our website, emails, and online content. These technologies help us measure engagement, improve content, monitor campaign performance, and manage website functionality.
            </p>
            <p class="pp-block__text">
                Information collected through these tools is generally used in aggregate or technical form and is not intended to personally identify users unless combined with information you voluntarily provide.
            </p>
        </div>

        <!-- Block 12: Customer Feedback -->
        <div class="pp-block" id="feedback">
            <h2 class="pp-block__title"> Customer Feedback</h2>
            <p class="pp-block__text">
                We may publish client testimonials, reviews, or feedback on our website or marketing materials only when permission has been provided. If your testimonial appears on our website and you would like it removed or updated, please contact us immediately.
            </p>
        </div>

        <!-- Block 13: Other Websites' Links -->
        <div class="pp-block" id="external-links">
            <h2 class="pp-block__title"> Other Websites' Links</h2>
            <p class="pp-block__text">
                Our website may include links to third-party websites, tools, platforms, or resources. These websites are not controlled by The Wolf Commerce, and their privacy practices may differ from ours.
            </p>
            <p class="pp-block__text">
                If you provide personal information to any third-party website, your information will be governed by that website's own privacy policy. We recommend reviewing the privacy policy of every website you visit.
            </p>
        </div>

        <!-- Block 14: Notification of Privacy Policy Changes -->
        <div class="pp-block" id="policy-changes">
            <h2 class="pp-block__title"> Notification of Privacy Policy Changes</h2>
            <p class="pp-block__text">
                The Wolf Commerce may update this Privacy Policy from time to time to reflect changes in our services, website practices, legal requirements, or business operations.
            </p>
            <p class="pp-block__text">
                When updates are made, we may post the revised Privacy Policy on this page and update relevant notices where appropriate. Your continued use of our website or services after changes are posted means you accept the updated Privacy Policy.
            </p>
        </div>

        <!-- Block 15: Disclaimer of Liability -->
        <div class="pp-block" id="disclaimer">
            <h2 class="pp-block__title"> Disclaimer of Liability</h2>
            <p class="pp-block__text">
                We may disclose personal information when required or permitted by law, court order, legal process, regulatory request, or when we believe disclosure is necessary to protect our rights, enforce our policies, prevent fraud, protect users, or maintain the security of our website and services.
            </p>
        </div>

        <!-- Block 16: Questions -->
        <div class="pp-block" id="questions">
            <h2 class="pp-block__title"> Questions</h2>
            <p class="pp-block__text">
                If you have questions about this Privacy Policy or how The Wolf Commerce collects, uses, or protects your information, please contact us:
            </p>
            <div class="pp-contact-box">
                <p><span>Email:</span> info@thewolfcommerce.com</p>
                <p><span>Phone:</span> +1 225-463-0361</p>
            </div>
        </div>

    </div>
</section>

<?php include 'footer.php'; ?>