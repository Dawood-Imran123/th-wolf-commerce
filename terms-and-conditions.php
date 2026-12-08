<?php $wolfSeoPage = 'terms-and-conditions.php';
include __DIR__ . '/header.php'; ?>

<!-- =====================================================================
     PAGE SPECIFIC CSS (Only for Terms and Conditions Page)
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
    .content-max-width { max-width: 1000px; margin: 0 auto; }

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
    .tc-hero {
        position: relative; width: 100%; min-height: 55vh; min-height: 55svh;
        display: flex; align-items: center; padding: 140px 0 80px; overflow: hidden; isolation: isolate;
    }
    .tc-hero__bg { position: absolute; inset: 0; z-index: 0; pointer-events: none; background: radial-gradient(ellipse 60% 50% at 50% 40%, rgba(7,214,160,0.08), transparent 70%); }
    .tc-hero__bg::before { content: ''; position: absolute; inset: -50%; background: conic-gradient(from 0deg at 50% 50%, transparent 0deg, rgba(7,214,160,0.03) 60deg, transparent 120deg, rgba(7,214,160,0.03) 180deg, transparent 240deg, rgba(7,214,160,0.03) 300deg, transparent 360deg); animation: hero-spin 30s linear infinite; opacity: 0.5; }
    @keyframes hero-spin { to { transform: rotate(360deg); } }
    
    .tc-hero__inner { position: relative; z-index: 2; text-align: center; }
    .tc-hero__badge { display: inline-flex; align-items: center; gap: 10px; font-family: 'Inter', sans-serif; font-size: 11.5px; font-weight: 600; letter-spacing: 2.5px; text-transform: uppercase; color: var(--pink); margin-bottom: 24px; }
    .tc-hero__badge::before, .tc-hero__badge::after { content: ''; width: 22px; height: 1px; background: var(--pink); box-shadow: 0 0 8px rgba(7,214,160,0.6); }
    .tc-hero__title { font-family: 'Poppins', sans-serif; font-weight: 600; font-size: clamp(42px, 5vw, 68px); line-height: 1.08; letter-spacing: -0.02em; color: var(--ink); margin-bottom: 20px; }
    .tc-hero__title span { color: var(--pink); text-shadow: 0 0 40px rgba(7,214,160,0.15); }
    .tc-hero__desc { font-family: 'Inter', sans-serif; font-size: clamp(16px, 1.1vw, 18px); line-height: 1.7; color: var(--muted); max-width: 640px; margin: 0 auto; }

    /* =====================================================================
       SECTION 2: TERMS & CONDITIONS CONTENT
    ====================================================================== */
    .tc-content-section {
        background: var(--bg); position: relative; overflow: hidden; isolation: isolate; padding-bottom: 120px;
    }
    .tc-content-section__bg { position: absolute; inset: 0; z-index: 0; pointer-events: none; background: radial-gradient(ellipse 60% 50% at 50% 30%, rgba(7,214,160,0.04), transparent 70%); }
    
    .tc-content-wrapper {
        position: relative; z-index: 2; display: grid; grid-template-columns: 280px 1fr; gap: 60px; align-items: start;
    }

    /* ---- Table of Contents (Sidebar) ---- */
    .tc-toc {
        position: sticky; top: 120px; padding: 30px 24px; border-radius: 24px;
        background: linear-gradient(160deg, rgba(255,255,255,0.04), rgba(255,255,255,0.01));
        border: 1px solid rgba(255,255,255,0.04); backdrop-filter: blur(12px);
        box-shadow: 0 20px 50px rgba(0,0,0,0.4);
    }
    .tc-toc__title { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 18px; color: var(--ink); margin-bottom: 20px; display: block; border-bottom: 1px solid rgba(255,255,255,0.06); padding-bottom: 12px; }
    .tc-toc__list { list-style: none; display: flex; flex-direction: column; gap: 12px; }
    .tc-toc__list a { color: var(--muted); text-decoration: none; font-size: 14px; font-weight: 500; transition: all 0.3s ease; }
    .tc-toc__list a:hover { color: var(--pink); transform: translateX(4px); }

    /* ---- Content Blocks ---- */
    .tc-block {
        padding: 40px; border-radius: 24px; margin-bottom: 40px;
        background: linear-gradient(160deg, rgba(255,255,255,0.03), rgba(255,255,255,0.005));
        border: 1px solid rgba(255,255,255,0.04); backdrop-filter: blur(8px);
        transition: all 0.4s ease;
    }
    .tc-block:hover { border-color: rgba(7,214,160,0.08); box-shadow: 0 20px 50px rgba(0,0,0,0.3); }
    .tc-block__title { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 24px; color: var(--ink); margin-bottom: 16px; display: flex; align-items: center; gap: 12px; }
    .tc-block__title .icon { color: var(--pink); font-size: 20px; }
    .tc-block__text { font-family: 'Inter', sans-serif; font-size: 15px; line-height: 1.8; color: var(--muted); }
    .tc-block__text strong { color: var(--ink); }
    .tc-block__list { padding-left: 20px; margin: 16px 0; }
    .tc-block__list li { font-family: 'Inter', sans-serif; font-size: 15px; line-height: 1.8; color: var(--muted); margin-bottom: 8px; }
    .tc-block__list li strong { color: var(--ink); }

    /* Contact info box */
    .tc-contact-box {
        margin-top: 30px; padding: 24px 28px; border-radius: 20px;
        background: rgba(7, 214, 160, 0.04); border: 1px solid rgba(7, 214, 160, 0.1);
    }
    .tc-contact-box p { font-family: 'Inter', sans-serif; font-size: 15px; color: var(--ink); line-height: 1.7; margin-bottom: 4px; }
    .tc-contact-box p span { color: var(--pink); font-weight: 600; }

    /* =====================================================================
       RESPONSIVE DESIGN
    ====================================================================== */
    @media (min-width: 1300px) and (max-width: 1468px) {
        .container-custom { max-width: 1200px; }
        .tc-content-wrapper { grid-template-columns: 240px 1fr; gap: 40px; }
    }

    @media (max-width: 1024px) {
        .tc-content-wrapper { grid-template-columns: 1fr; gap: 40px; }
        .tc-toc { position: relative; top: 0; }
    }

    @media (max-width: 768px) {
        .tc-hero { min-height: 40vh; padding: 120px 0 60px; }
        .tc-block { padding: 24px 16px; }
        .tc-block__title { font-size: 20px; }
        .tc-contact-box { padding: 16px 20px; }
        .tc-hero__title { font-size: 32px; }
    }

    @media (max-width: 576px) {
        .section-padding { padding: 60px 0 80px; }
        .tc-content-section { padding-bottom: 80px; }
        .tc-block { padding: 20px 14px; border-radius: 16px; margin-bottom: 24px; }
        .tc-block__title { font-size: 18px; }
        .tc-block__text, .tc-block__list li { font-size: 14px; line-height: 1.7; }
        .tc-hero__title { font-size: 28px; }
        .tc-hero__desc { font-size: 14px; }
        .tc-contact-box p { font-size: 14px; }
    }
</style>

<!-- =====================================================================
     SECTION 1: PREMIUM HERO
====================================================================== -->
<section class="tc-hero">
    <div class="tc-hero__bg"></div>
    <div class="container-custom tc-hero__inner">
        <span class="tc-hero__badge">Legal</span>
        <h1 class="tc-hero__title">Terms & <span>Conditions</span></h1>
        <p class="tc-hero__desc">
            Please read these Terms and Conditions carefully before using The Wolf Commerce website and services.
        </p>
    </div>
</section>

<!-- =====================================================================
     SECTION 2: TERMS & CONDITIONS CONTENT
====================================================================== -->
<section class="tc-content-section" id="termsContent">
    <div class="tc-content-section__bg"></div>
    <div class="container-custom content-max-width">
        
        <!-- Block 1: Introduction -->
        <div class="tc-block" id="introduction">
            <h2 class="tc-block__title"> Terms and Conditions</h2>
            <p class="tc-block__text">
                Welcome to <strong>The Wolf Commerce</strong>. These Terms and Conditions outline the rules, responsibilities, and guidelines for using our website and services. By accessing our website, requesting a consultation, purchasing a service, or working with our team, you agree to follow and be bound by these Terms and Conditions. If you do not agree with any part of these terms, please do not use our website or services.
            </p>
        </div>

        <!-- Block 2: Intellectual Property Rights -->
        <div class="tc-block" id="ip-rights">
            <h2 class="tc-block__title"> Intellectual Property Rights</h2>
            <p class="tc-block__text">
                All content, text, graphics, icons, logos, designs, layouts, images, service descriptions, and other materials displayed on this website are owned by <strong>The Wolf Commerce</strong> unless otherwise stated. These materials are protected by applicable intellectual property laws.
            </p>
            <p class="tc-block__text">
                You may not copy, reproduce, modify, distribute, publish, display, sell, or use any content from our website without prior written permission from <strong>The Wolf Commerce</strong>.
            </p>
        </div>

        <!-- Block 3: User Content -->
        <div class="tc-block" id="user-content">
            <h2 class="tc-block__title"> User Content</h2>
            <p class="tc-block__text">
                When you submit information to <strong>The Wolf Commerce</strong>, including but not limited to reviews, comments, testimonials, suggestions, project details, store information, business requirements, or service-related materials, you confirm that the information is accurate and that you have the right to share it with us.
            </p>
            <p class="tc-block__text">
                By submitting content to us, you grant <strong>The Wolf Commerce</strong> a non-exclusive, royalty-free, worldwide license to use, review, process, modify, and display that content only as needed for service delivery, communication, marketing with permission, internal review, or project completion.
            </p>
        </div>

        <!-- Block 4: Privacy -->
        <div class="tc-block" id="privacy">
            <h2 class="tc-block__title"> Privacy</h2>
            <p class="tc-block__text">
                Your use of our website and services is also governed by our Privacy Policy. Please review our <a href="privacy-policy.php" style="color: var(--pink); text-decoration: none;">Privacy Policy</a> to understand how <strong>The Wolf Commerce</strong> collects, uses, stores, and protects your personal information.
            </p>
        </div>

        <!-- Block 5: Use of Website -->
        <div class="tc-block" id="use-of-website">
            <h2 class="tc-block__title"> Use of Website</h2>
            <p class="tc-block__text">
                You agree to use our website only for lawful purposes. You may not use our website to engage in illegal activity, send spam, interfere with website performance, attempt unauthorized access, misuse our forms, collect information from other users, or violate these Terms and Conditions.
            </p>
            <p class="tc-block__text">
                You also agree not to use our website or services in a way that could damage the reputation, security, performance, or business operations of <strong>The Wolf Commerce</strong>.
            </p>
        </div>

        <!-- Block 6: Links to Other Websites -->
        <div class="tc-block" id="external-links">
            <h2 class="tc-block__title"> Links to Other Websites</h2>
            <p class="tc-block__text">
                Our website may include links to third-party websites, tools, platforms, applications, payment processors, marketplace resources, or service providers that are not owned or controlled by <strong>The Wolf Commerce</strong>.
            </p>
            <p class="tc-block__text">
                We are not responsible for the content, privacy policies, terms, accuracy, security, or practices of any third-party websites or services. Visiting or using third-party links is done at your own discretion.
            </p>
        </div>

        <!-- Block 7: Limitation of Liability -->
        <div class="tc-block" id="liability">
            <h2 class="tc-block__title"> Limitation of Liability</h2>
            <p class="tc-block__text">
                <strong>The Wolf Commerce</strong>, including its owners, team members, employees, contractors, affiliates, and agents, will not be liable for any direct, indirect, incidental, special, consequential, or punitive damages resulting from your use of our website, services, third-party tools, marketplace platforms, or project deliverables.
            </p>
            <p class="tc-block__text">
                We work to provide professional support and reliable service, but we do not guarantee specific sales, revenue, ranking, approval, marketplace performance, or business results. Results may vary depending on your products, pricing, competition, marketplace rules, budget, customer demand, account condition, and business decisions.
            </p>
        </div>

        <!-- Block 8: Termination -->
        <div class="tc-block" id="termination">
            <h2 class="tc-block__title"> Termination</h2>
            <p class="tc-block__text">
                We reserve the right to suspend or terminate your access to our website or services at any time if you violate these Terms and Conditions, provide false information, misuse our services, fail to make payments, delay required feedback, or engage in activity that may harm our business, clients, team, or systems.
            </p>
        </div>

        <!-- Block 9: Governing Law -->
        <div class="tc-block" id="governing-law">
            <h2 class="tc-block__title"> Governing Law</h2>
            <p class="tc-block__text">
                These Terms and Conditions are governed by and interpreted in accordance with the laws of the State of Louisiana, United States. By using our website and services, you agree to submit to the jurisdiction of the appropriate courts located within that jurisdiction.
            </p>
        </div>

        <!-- Block 10: Delivery Policy -->
        <div class="tc-block" id="delivery-policy">
            <h2 class="tc-block__title"> Delivery Policy</h2>
            <p class="tc-block__text">
                Project timelines and delivery dates depend on the selected service, project scope, client response time, required materials, marketplace access, third-party approvals, revisions, and technical requirements.
            </p>
            <p class="tc-block__text">
                <strong>The Wolf Commerce</strong> will make reasonable efforts to deliver work within the agreed timeframe. However, delays may occur if required information, approvals, account access, content, assets, payment, or feedback are not provided on time by the client.
            </p>
        </div>

        <!-- Block 11: Policy on Revisions -->
        <div class="tc-block" id="revisions">
            <h2 class="tc-block__title"> Policy on Revisions</h2>
            <p class="tc-block__text">
                Revision availability depends on the package or service selected by the client. <strong>The Wolf Commerce</strong> may provide revisions as part of the agreed project scope, provided the requested changes remain aligned with the original brief, concept, service agreement, and approved direction.
            </p>
            <p class="tc-block__text">
                Revision requests that change the original scope, require new functionality, require major redesign, add new pages, add new services, require third-party work, or request a completely different direction may be treated as additional work and may require an additional fee.
            </p>
            <p class="tc-block__text">
                Please note that revision or modification requests may not be accepted after the project has been marked complete. The standard turnaround time for revisions is approximately 48 hours, depending on the complexity of the request.
            </p>
        </div>

        <!-- Block 12: Project Completion -->
        <div class="tc-block" id="project-completion">
            <h2 class="tc-block__title"> Project Completion</h2>
            <p class="tc-block__text">
                <strong>The Wolf Commerce</strong> will notify the client when a project has been completed, delivered, published, deployed, or moved to the final review stage. Once the completion notice is sent, the client will have 48 hours to review the work and inform us of any final issues or small corrections within the agreed scope.
            </p>
            <p class="tc-block__text">
                If no response is received within the review period, the project may be considered approved and complete. After completion, any additional changes, updates, revisions, fixes, maintenance, or new requests may be handled as a separate service.
            </p>
        </div>

        <!-- Block 13: Money-Back Guarantee / Refund Policy -->
        <div class="tc-block" id="refund-policy">
            <h2 class="tc-block__title"> Money-Back Guarantee / Refund Policy</h2>
            <p class="tc-block__text">
                Payments made to <strong>The Wolf Commerce</strong> are generally non-refundable once work has started, project planning has begun, initial concepts have been delivered, services have been activated, third-party costs have been incurred, or the client has requested revisions.
            </p>
            <p class="tc-block__text">
                No refund will be applicable once the project has been completed, delivered, approved, deployed live, or moved into active management.
            </p>
            
            <p class="tc-block__text"><strong>Refund Requests Must Be Reviewed As Follows:</strong></p>
            <ul class="tc-block__list">
                <li>A refund request may be considered only if it is submitted before major work has started or before initial concepts, setup, strategy, or service delivery has been provided.</li>
                <li>If a refund request is made before the delivery of initial concepts or service work, the client may be eligible for a refund less a 10% service and processing fee.</li>
                <li>If a refund request is made within 48 hours of signing up, the client may be eligible for a partial refund, depending on work completed, resources used, and third-party charges incurred.</li>
                <li>If a refund request is made after initial work, setup, concepts, strategy, or service delivery has started, the refund amount may be reduced or declined based on project progress.</li>
                <li>No refund request will be entertained after 120 hours of initial delivery, setup, or service start.</li>
                <li>No refund request will be entertained if the client has not responded or taken action on the project for 30 days after placing the order.</li>
                <li>No refund will be issued after final files, website access, project deliverables, marketplace setup, store setup, or completed services have been delivered.</li>
                <li>For website packages, no refund will be entertained once development has been completed or once the website has been deployed live.</li>
                <li>For eCommerce marketplace services, no refund will be entertained once account setup, listing work, store setup, product upload, strategy work, or management work has started.</li>
                <li>For video, design, or creative packages, no refund request will be entertained after storyboard, concept, mockup, or design work has started.</li>
                <li>All refund requests must be communicated to the support department. <strong>The Wolf Commerce</strong> reserves the right to approve or reject refund requests on a case-by-case basis.</li>
                <li>A refund request must include a valid reason and must be reviewed against the original brief, project scope, client feedback, and work already completed.</li>
                <li>If a client places the same project with multiple agencies with the intention of claiming a refund, <strong>The Wolf Commerce</strong> may treat the request as not being made in good faith and may decline the refund.</li>
                <li>All projects require client feedback before finalization. The client is expected to remain involved, responsive, and cooperative throughout the project.</li>
                <li>SEO, social media marketing, content writing, hosting, SSL, TLS, domain registration, paid tools, third-party apps, plugin licenses, marketplace fees, maintenance, and legal paperwork services are non-refundable.</li>
                <li>Patent, trademark, government filing, marketplace registration, or third-party processing fees are generally non-refundable once paid or submitted.</li>
                <li>Once mockups, website work, store setup, or project previews are approved, no refund will be issued for that approved portion of the project.</li>
            </ul>
        </div>

        <!-- Block 14: How to Request a Refund -->
        <div class="tc-block" id="request-refund">
            <h2 class="tc-block__title"> How to Request a Refund</h2>
            <p class="tc-block__text">
                To request a refund review, please contact us and clearly explain your concern, project details, and reason for the request.
            </p>
            <div class="tc-contact-box">
                <p><span>Email:</span> info@thewolfcommerce.com</p>
                <p><span>Phone:</span> +1 225-463-0361</p>
            </div>
            <p class="tc-block__text" style="margin-top: 16px;">
                We will first try to resolve your concern through our revision, support, or project correction process. If a refund review is approved, our team will notify you by email.
            </p>
            <p class="tc-block__text">
                After a refund is processed, any design rights, concepts, drafts, content, strategies, mockups, or work product related to the refunded portion may remain with <strong>The Wolf Commerce</strong>. The client may not use, publish, display, reproduce, or claim ownership of refunded work unless written permission is provided.
            </p>
        </div>

        <!-- Block 15: Quality Assurance Policy -->
        <div class="tc-block" id="quality-assurance">
            <h2 class="tc-block__title"> Quality Assurance Policy</h2>
            <p class="tc-block__text">
                <strong>The Wolf Commerce</strong> works to deliver services according to the client's approved brief, project scope, and service requirements. Our team reviews project details, marketplace needs, website requirements, content direction, and technical requirements before and during execution.
            </p>
            <p class="tc-block__text">
                Quality assurance does not mean guaranteed sales, revenue, account approval, ranking, marketplace performance, or business outcome. It means we aim to complete the agreed work professionally, carefully, and in line with the approved scope.
            </p>
        </div>

        <!-- Block 16: Client Satisfaction Policy -->
        <div class="tc-block" id="client-satisfaction">
            <h2 class="tc-block__title"> Client Satisfaction Policy</h2>
            <p class="tc-block__text">
                We aim to provide a professional and smooth client experience. Where revisions are included in the selected package, we will work with the client to make reasonable improvements based on the original project brief and agreed scope.
            </p>
            <p class="tc-block__text">
                Satisfaction-based revisions are subject to package limits, project scope, technical feasibility, client cooperation, and timely feedback.
            </p>
        </div>

        <!-- Block 17: Effective Communication Policy -->
        <div class="tc-block" id="communication">
            <h2 class="tc-block__title"> Effective Communication Policy</h2>
            <p class="tc-block__text">
                <strong>The Wolf Commerce</strong> values clear communication throughout every project. To keep work moving smoothly, clients are expected to provide required information, approvals, content, access, feedback, and decisions within a reasonable timeframe.
            </p>
        </div>

        <!-- Block 18: Client Engagement and Feedback -->
        <div class="tc-block" id="client-engagement">
            <h2 class="tc-block__title"> Client Engagement and Feedback</h2>
            <p class="tc-block__text">
                We encourage open communication during the project. Clients should provide feedback, comments, corrections, and approvals in a timely manner so the project can remain aligned with their goals and requirements.
            </p>
        </div>

        <!-- Block 19: Escalation Protocol -->
        <div class="tc-block" id="escalation">
            <h2 class="tc-block__title"> Escalation Protocol</h2>
            <p class="tc-block__text">
                If we do not receive a response from the client within a two-week period, our team may begin an escalation process to confirm the project status and request the required input.
            </p>
            <ul class="tc-block__list">
                <li><strong>Initial Intimation Email:</strong> A formal email may be sent to the client explaining the project status and requesting feedback, access, approval, or missing information. After this email, the client may be given additional time to respond.</li>
                <li><strong>Subsequent Communication:</strong> If there is no response after the initial intimation email, a follow-up communication may be sent to remind the client that their response is required for the project to continue.</li>
                <li><strong>Final Notification:</strong> If the project remains inactive after repeated attempts to contact the client, a final notification may be sent. This communication will serve as the final opportunity for the client to respond before the project is marked inactive or closed.</li>
            </ul>
        </div>

        <!-- Block 20: Project Closure and Reinstatement -->
        <div class="tc-block" id="project-closure">
            <h2 class="tc-block__title"> Project Closure and Reinstatement</h2>
            <p class="tc-block__text">
                Failure to respond within 48 hours of the final notification may result in formal project closure. If the client wants to reopen the project later, a Project Reopening Fee may apply. This fee covers the additional time and resources required to restart the project.
            </p>
        </div>

        <!-- Block 21: Domain and Hosting -->
        <div class="tc-block" id="domain-hosting">
            <h2 class="tc-block__title"> Domain and Hosting</h2>
            <p class="tc-block__text">
                Domain and hosting services may be included as part of a package only when clearly stated in the service agreement or package details. If domain, hosting, SSL, email setup, server support, migration, or related services are not included, additional charges may apply.
            </p>
            <p class="tc-block__text">
                <strong>The Wolf Commerce</strong> is not responsible for issues caused by third-party hosting providers, domain registrars, DNS changes, email providers, server downtime, expired services, or client-side account access issues unless maintenance or support has been specifically purchased.
            </p>
        </div>

        <!-- Block 22: Access to Information -->
        <div class="tc-block" id="access-info">
            <h2 class="tc-block__title"> Access to Information</h2>
            <p class="tc-block__text">
                To provide services, <strong>The Wolf Commerce</strong> may request access to certain accounts, platforms, dashboards, marketplace accounts, hosting accounts, domains, Shopify stores, Amazon Seller Central, Walmart Marketplace, eBay, Etsy, TikTok Shop, analytics tools, or other related systems.
            </p>
            <p class="tc-block__text">
                By providing access, you confirm that you are authorized to share that access and that the information provided is accurate, current, and complete. If we believe the provided information is incorrect, incomplete, outdated, or unauthorized, we may refuse, pause, or terminate service.
            </p>
            <p class="tc-block__text">
                The client is responsible for maintaining ownership of their accounts, passwords, payment methods, platform subscriptions, app charges, hosting renewals, marketplace fees, and third-party tools unless otherwise agreed in writing.
            </p>
        </div>

        <!-- Block 23: Original Work Policy -->
        <div class="tc-block" id="original-work">
            <h2 class="tc-block__title"> Original Work Policy</h2>
            <p class="tc-block__text">
                <strong>The Wolf Commerce</strong> aims to create original work based on the client's project brief, brand requirements, and approved direction. Website designs, content, layouts, graphics, and marketplace assets may be customized according to the selected package and agreed scope.
            </p>
            <p class="tc-block__text">
                Any third-party assets, stock images, plugins, icons, fonts, platform tools, marketplace content, or external resources used in a project may be subject to their own license terms.
            </p>
        </div>

        <!-- Block 24: Prohibitions -->
        <div class="tc-block" id="prohibitions">
            <h2 class="tc-block__title"> Prohibitions</h2>
            <p class="tc-block__text">
                <strong>The Wolf Commerce</strong> may assist with third-party plugins, apps, APIs, marketplace tools, payment processors, shipping tools, analytics tools, or integrations where required. However, third-party integrations are subject to the rules, limitations, pricing, and technical conditions of those third-party providers.
            </p>
            <p class="tc-block__text">
                We are not responsible for third-party changes, plugin updates, API failures, app pricing changes, marketplace policy changes, account restrictions, payment processor issues, shipping provider issues, or external platform downtime after project completion.
            </p>
            <p class="tc-block__text">
                Any work outside the original project scope, including new integrations, advanced features, custom development, additional pages, marketplace expansion, or maintenance, may require a separate fee agreement.
            </p>
            <p class="tc-block__text">
                <strong>The Wolf Commerce</strong> will not be responsible for plugin, app, API, marketplace, or third-party changes after completion unless an active maintenance or support service has been purchased.
            </p>
        </div>

        <!-- Block 25: Important Notice -->
        <div class="tc-block" id="important-notice">
            <h2 class="tc-block__title"> Important Notice</h2>
            <p class="tc-block__text">
                These Terms and Conditions may be updated at any time without prior notice. Any changes will become effective immediately once posted on this page. It is the responsibility of the user to review these Terms and Conditions periodically. By continuing to use <strong>The Wolf Commerce</strong>'s website or services after changes are made, the user agrees to be bound by the updated Terms and Conditions. If the user does not agree with the updated terms, they should discontinue use of <strong>The Wolf Commerce</strong>'s services. Please note that a refund will not be applicable if the reason for discontinuing services is a change to these Terms and Conditions.
            </p>
        </div>

        <!-- Block 26: Contact Us -->
        <div class="tc-block" id="contact-us">
            <h2 class="tc-block__title"> Contact Us</h2>
            <p class="tc-block__text">
                If you have any questions or concerns about these Terms and Conditions, please contact us:
            </p>
            <div class="tc-contact-box">
                <p><span>Email:</span> info@thewolfcommerce.com</p>
                <p><span>Phone:</span> +1 225-463-0361</p>
            </div>
        </div>

    </div>
</section>

<?php include 'footer.php'; ?>