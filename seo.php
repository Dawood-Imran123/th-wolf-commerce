<?php
/**
 * The Wolf Commerce | Centralized SEO metadata renderer.
 * Include only from header.php. No database, session, redirect or UI changes.
 * Public page keys are explicitly declared by each page; the script filename
 * is a fallback for older pages. Unknown routes never canonicalize to home.
 */
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(404);
    return;
}

(static function ($explicitPage, $legacyTitle) {
    $base = 'https://thewolfcommerce.com';
    $brand = 'The Wolf Commerce';
    // title, description, navigation label, schema page type, service name
    $pages = [
        'index.php' => ['The Wolf Commerce | eCommerce Automation Services', 'The Wolf Commerce helps online sellers manage Amazon, Walmart, Shopify, eBay, Etsy and TikTok Shop operations with eCommerce automation services.', 'Home', 'WebPage', ''],
        'about.php' => ['About The Wolf Commerce | eCommerce Automation Team', 'Meet The Wolf Commerce, a team of eCommerce engineers and marketplace strategists building automated systems for multi-channel online selling.', 'About Us', 'AboutPage', ''],
        'amazon-automation.php' => ['Amazon Automation Services | The Wolf Commerce', 'Explore Amazon automation services from The Wolf Commerce, including product research, listing optimization, inventory management, fulfillment and PPC support.', 'Amazon Automation', 'WebPage', 'Amazon automation'],
        'walmart-automation.php' => ['Walmart Marketplace Automation | The Wolf Commerce', 'Explore Walmart Marketplace automation for product listings, catalog management, inventory synchronization, repricing and fulfillment with The Wolf Commerce.', 'Walmart Automation', 'WebPage', 'Walmart Marketplace automation'],
        'ebay-automation.php' => ['eBay Store Automation Services | The Wolf Commerce', 'Manage eBay store operations with The Wolf Commerce: listing optimization, inventory synchronization, order fulfillment and auction pricing automation.', 'eBay Automation', 'WebPage', 'eBay store automation'],
        'etsy-automation.php' => ['Etsy Shop Automation Services | The Wolf Commerce', 'Explore Etsy shop automation from The Wolf Commerce, including product research, listing optimization, inventory management, order fulfillment and advertising.', 'Etsy Automation', 'WebPage', 'Etsy shop automation'],
        'shopify-automation.php' => ['Shopify Store Automation Services | The Wolf Commerce', 'Explore Shopify automation for product listings, inventory synchronization, order routing and multi-channel store operations with The Wolf Commerce.', 'Shopify Automation', 'WebPage', 'Shopify store automation'],
        'tiktok-shop-automation.php' => ['TikTok Shop Automation Services | The Wolf Commerce', 'Explore TikTok Shop automation from The Wolf Commerce, including product discovery, catalog management, order fulfillment and social commerce operations.', 'TikTok Shop Automation', 'WebPage', 'TikTok Shop automation'],
        'packages.php' => ['eCommerce & YouTube Automation Packages | The Wolf Commerce', 'Compare The Wolf Commerce eCommerce store automation and YouTube channel management packages. Explore plans and request a free consultation.', 'Packages', 'CollectionPage', ''],
        'contact.php' => ['Contact The Wolf Commerce | Automation Consultation', 'Contact The Wolf Commerce to discuss your eCommerce goals, marketplace operations and automation needs. Request a consultation with the team.', 'Contact Us', 'ContactPage', ''],
        'privacy-policy.php' => ['Privacy Policy | The Wolf Commerce', 'Read how The Wolf Commerce collects, uses and protects personal information, and learn about cookies, third-party services and your privacy choices.', 'Privacy Policy', 'WebPage', ''],
        'terms-and-conditions.php' => ['Terms and Conditions | The Wolf Commerce', 'Read the terms and conditions governing The Wolf Commerce website and services, including project delivery, revisions, refunds and service responsibilities.', 'Terms and Conditions', 'WebPage', ''],
    ];
    $escape = static function ($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    };
    $key = is_string($explicitPage) && $explicitPage !== ''
        ? $explicitPage
        : basename((string) ($_SERVER['SCRIPT_FILENAME'] ?? ''));
    if (!isset($pages[$key])) {
        // Other existing pages are not forced into an incorrect canonical or schema.
        echo '<title>' . $escape($legacyTitle !== '' ? $legacyTitle : $brand) . "</title>\n";
        return;
    }
    [$title, $description, $label, $pageType, $serviceName] = $pages[$key];
    $home = $key === 'index.php';
    $url = $base . ($home ? '/' : '/' . $key);
    $image = $base . '/wolf-Logo.png'; // Existing image referenced in header/footer.
    $orgId = $base . '/#organization';
    $siteId = $base . '/#website';
    $pageId = $url . '#webpage';

    echo '<title>' . $escape($title) . "</title>\n";
    echo '<meta name="description" content="' . $escape($description) . '">' . "\n";
    echo '<meta name="robots" content="index, follow, max-image-preview:large">' . "\n";
    echo '<link rel="canonical" href="' . $escape($url) . '">' . "\n";
    $og = [
        'og:type' => 'website', 'og:site_name' => $brand,
        'og:title' => $title, 'og:description' => $description,
        'og:url' => $url, 'og:image' => $image, 'og:image:alt' => $brand . ' logo',
    ];
    foreach ($og as $property => $value) {
        echo '<meta property="' . $escape($property) . '" content="' . $escape($value) . '">' . "\n";
    }
    $twitter = [
        'twitter:card' => 'summary', 'twitter:title' => $title,
        'twitter:description' => $description, 'twitter:image' => $image,
        'twitter:image:alt' => $brand . ' logo',
    ];
    foreach ($twitter as $name => $value) {
        echo '<meta name="' . $escape($name) . '" content="' . $escape($value) . '">' . "\n";
    }
    // Organization information from the supplied footer; no invented reviews or claims.
    $organization = [
        '@type' => 'Organization', '@id' => $orgId, 'name' => $brand,
        'url' => $base . '/', 'logo' => $image, 'email' => 'info@thewolfcommerce.com',
        'sameAs' => [
            'https://www.facebook.com/profile.php?id=61591653705961',
            'https://www.instagram.com/thewolfcommerce/',
        ],
    ];
    $website = [
        '@type' => 'WebSite', '@id' => $siteId, 'url' => $base . '/',
        'name' => $brand, 'publisher' => ['@id' => $orgId], 'inLanguage' => 'en',
    ];
    $page = [
        '@type' => $pageType, '@id' => $pageId, 'url' => $url,
        'name' => $title, 'description' => $description,
        'isPartOf' => ['@id' => $siteId], 'publisher' => ['@id' => $orgId],
        'inLanguage' => 'en',
    ];
    $graph = [$organization, $website];
    if ($home) {
        $page['about'] = ['@id' => $orgId];
    } else {
        // Reflects the real site navigation: Home > current page.
        $breadcrumbId = $url . '#breadcrumb';
        $page['breadcrumb'] = ['@id' => $breadcrumbId];
        $graph[] = [
            '@type' => 'BreadcrumbList', '@id' => $breadcrumbId,
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $base . '/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $label, 'item' => $url],
            ],
        ];
    }
    if ($serviceName !== '') {
        $serviceId = $url . '#service';
        $page['mainEntity'] = ['@id' => $serviceId];
        $graph[] = [
            '@type' => 'Service', '@id' => $serviceId, 'name' => $label,
            'serviceType' => $serviceName, 'description' => $description,
            'url' => $url, 'provider' => ['@id' => $orgId],
        ];
    }
    $graph[] = $page;
    $json = json_encode(['@context' => 'https://schema.org', '@graph' => $graph],
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    if ($json !== false) {
        echo '<script type="application/ld+json">' . $json . "</script>\n";
    }
})($wolfSeoPage ?? null, (string) ($pageTitle ?? $page_title ?? ''));
