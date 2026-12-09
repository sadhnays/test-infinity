<?php
// header.php - Contains head section, header, and navigation
// Expected variables: $pageTitle, $pageDescription, $pageKeywords, $activePage
// Optional: $pageSchema (JSON-LD string), $canonicalPath, $ogImage, $robotsMeta,
//           $pageType (schema.org WebPage subtype), $pageModified (Y-m-d),
//           $seoServiceName (for a service page outside /services), $ogImageAlt
require_once 'config.php';
require_once 'functions.php';

// Fallback definitions in case an older functions.php is still cached on the server.
if (!function_exists('render_summary_box')) {
    function render_summary_box($html) {
        return '<section class="summary-section"><div class="container"><div class="summary-box">'
            . '<p><strong>In short:</strong> ' . $html . '</p></div></div></section>';
    }
}
if (!function_exists('render_references')) {
    function render_references($refs) {
        $html = '<aside class="references"><h3>References</h3><ul>';
        foreach ($refs as $r) {
            $html .= '<li><a href="' . htmlspecialchars($r['url'], ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener">'
                . htmlspecialchars($r['label'], ENT_QUOTES, 'UTF-8') . '</a></li>';
        }
        return $html . '</ul></aside>';
    }
}

$pageTitle = $pageTitle ?? SITE_NAME;
$pageDescription = $pageDescription ?? 'Founder-led custom LMS development, AI-powered learning tools, coding labs, integrations, and cloud deployment for organizations worldwide.';
$pageKeywords = $pageKeywords ?? 'custom LMS development, Moodle development, AI learning assistant, LMS integration, e-learning development';
$activePage = $activePage ?? '';
$pageSchema = $pageSchema ?? null;
$canonical = canonical_url($canonicalPath ?? null);
$siteHome = canonical_url('/');
$defaultOgPath = 'assets/images/og-image.png';
$ogImagePath = $defaultOgPath;
$ogImageSize = [1200, 630];
if (isset($ogImage)) {
    $customOgPath = parse_url($ogImage, PHP_URL_PATH);
    $customOgFile = is_string($customOgPath) ? dirname(__DIR__) . rawurldecode($customOgPath) : '';
    if (is_file($customOgFile) && ($customOgSize = getimagesize($customOgFile)) !== false) {
        $ogImagePath = $customOgPath;
        $ogImageSize = $customOgSize;
    } else {
        unset($ogImageAlt);
    }
}
$ogImage = canonical_url($ogImagePath);
$ogImageAlt = $ogImageAlt ?? 'Infinity SoftHub Technologies — custom LMS and AI-powered learning solutions';
$robotsMeta = $robotsMeta ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
$pageType = $pageType ?? 'WebPage';
$pageModified = $pageModified ?? null;
// Speakable sections for voice assistants: the answer-first summary and FAQ answers.
$pageSource = @file_get_contents($_SERVER['SCRIPT_FILENAME'] ?? '') ?: '';
$speakSelectors = [];
if (strpos($pageSource, 'render_summary_box(') !== false) { $speakSelectors[] = '.summary-box'; }
if (strpos($pageSource, 'render_faq(') !== false) { $speakSelectors[] = '.faq-item'; }
$speakable = $speakSelectors ? ['@type' => 'SpeakableSpecification', 'cssSelector' => $speakSelectors] : null;

// Site-wide entity graph: one Organization + WebSite + this WebPage.
$orgId = $siteHome . '#organization';
$siteGraph = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => ['Organization', 'ProfessionalService'],
            '@id' => $orgId,
            'name' => SITE_NAME,
            'alternateName' => 'Infinity SoftHub',
            'url' => $siteHome,
            'logo' => [
                '@type' => 'ImageObject',
                '@id' => $siteHome . '#logo',
                'url' => canonical_url('assets/images/logo.png'),
                'contentUrl' => canonical_url('assets/images/logo.png'),
                'width' => 500,
                'height' => 500,
                'caption' => SITE_NAME,
            ],
            'image' => canonical_url($defaultOgPath),
            'description' => 'Founder-led custom LMS development, AI-powered learning tools, coding labs, integrations, and cloud deployment for organizations worldwide.',
            'email' => 'info@infinitysofthub.com',
            'telephone' => '+91-129-2985010',
            'priceRange' => '$$',
            'foundingDate' => '2021-09',
            'founder' => ['@id' => $siteHome . '#founder'],
            'numberOfEmployees' => ['@type' => 'QuantitativeValue', 'minValue' => 1, 'maxValue' => 10],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Plot No. 6 & 7, Wazirpur Road, Jeevan Nagar, Sector 87, Neharpar',
                'addressLocality' => 'Faridabad',
                'addressRegion' => 'Haryana',
                'postalCode' => '121014',
                'addressCountry' => 'IN',
            ],
            'geo' => ['@type' => 'GeoCoordinates', 'latitude' => 28.4315947, 'longitude' => 77.343365],
            'hasMap' => 'https://www.google.com/maps?q=28.4315947,77.343365',
            'openingHoursSpecification' => [[
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'opens' => '09:00',
                'closes' => '18:00',
            ]],
            'areaServed' => 'Worldwide',
            'knowsAbout' => ['Learning management systems', 'Moodle development', 'LearnDash development', 'IOMAD multi-tenant LMS', 'SQL and Python coding labs', 'AI learning assistants', 'LMS integrations', 'Cloud hosting and migration'],
            'contactPoint' => [[
                '@type' => 'ContactPoint',
                'telephone' => '+91-129-2985010',
                'email' => 'info@infinitysofthub.com',
                'contactType' => 'sales',
                'availableLanguage' => ['English', 'Hindi'],
            ]],
            'sameAs' => [
                'https://www.facebook.com/infinitysofthub',
                'https://www.linkedin.com/company/infinitysofthub/',
                'https://www.youtube.com/@infinitysofthub',
                'https://www.goodfirms.co/company/infinity-softhub-technologies',
            ],
        ],
        [
            '@type' => 'Person',
            '@id' => $siteHome . '#founder',
            'name' => 'Sadhna Yadav',
            'jobTitle' => 'Founder',
            'worksFor' => ['@id' => $orgId],
            'url' => canonical_url('about.php'),
            'knowsAbout' => ['Moodle development', 'IOMAD', 'LearnDash', 'LMS integrations', 'AI in e-learning', 'PHP'],
            'sameAs' => ['https://www.upwork.com/freelancers/sadhnay'],
        ],
        [
            '@type' => 'WebSite',
            '@id' => $siteHome . '#website',
            'url' => $siteHome,
            'name' => 'Infinity SoftHub',
            'alternateName' => [SITE_NAME, 'infinitysofthub.com'],
            'publisher' => ['@id' => $orgId],
            'inLanguage' => 'en',
        ],
        array_filter([
            '@type' => $pageType,
            '@id' => $canonical . '#webpage',
            'url' => $canonical,
            'name' => $pageTitle,
            'description' => $pageDescription,
            'isPartOf' => ['@id' => $siteHome . '#website'],
            'about' => ['@id' => $orgId],
            'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $ogImage],
            'dateModified' => $pageModified,
            'speakable' => $speakable,
            'inLanguage' => 'en',
        ], function ($v) { return $v !== null; }),
    ],
];

// Page-level schema: keep custom schema unless it only repeats the Organization.
$extraSchema = null;
if ($pageSchema) {
    $decoded = json_decode($pageSchema, true);
    $type = is_array($decoded) ? ($decoded['@type'] ?? '') : '';
    if ($type !== 'Organization') {
        $extraSchema = $pageSchema;
    }
}
if ($extraSchema === null && (isset($seoServiceName) || strpos($canonical, $siteHome . 'services/') === 0)) {
    // Use the page-specific graph when provided; otherwise describe the service here.
    $extraSchema = json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $seoServiceName ?? trim(explode('|', $pageTitle, 2)[0]),
        'description' => $pageDescription,
        'url' => $canonical,
        'provider' => ['@id' => $orgId],
        'areaServed' => 'Worldwide',
        'mainEntityOfPage' => ['@id' => $canonical . '#webpage'],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
$indexable = stripos($robotsMeta, 'noindex') === false;
$breadcrumbSchema = $indexable ? breadcrumb_schema($pageTitle, $canonical) : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($pageTitle); ?></title>
    <meta name="description" content="<?php echo e($pageDescription); ?>">
    <meta name="keywords" content="<?php echo e($pageKeywords); ?>">
    <meta name="robots" content="<?php echo e($robotsMeta); ?>">
    <link rel="canonical" href="<?php echo e($canonical); ?>">
<?php if ($indexable): ?>
    <link rel="alternate" hreflang="en" href="<?php echo e($canonical); ?>">
    <link rel="alternate" hreflang="x-default" href="<?php echo e($canonical); ?>">
<?php endif; ?>
    <meta name="theme-color" content="#062B6F">

    <!-- Open Graph / Social -->
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?php echo e(SITE_NAME); ?>">
    <meta property="og:title" content="<?php echo e($pageTitle); ?>">
    <meta property="og:description" content="<?php echo e($pageDescription); ?>">
    <meta property="og:url" content="<?php echo e($canonical); ?>">
    <meta property="og:image" content="<?php echo e($ogImage); ?>">
    <meta property="og:image:width" content="<?php echo (int) $ogImageSize[0]; ?>">
    <meta property="og:image:height" content="<?php echo (int) $ogImageSize[1]; ?>">
    <meta property="og:image:alt" content="<?php echo e($ogImageAlt); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo e($pageTitle); ?>">
    <meta name="twitter:description" content="<?php echo e($pageDescription); ?>">
    <meta name="twitter:image" content="<?php echo e($ogImage); ?>">
    <meta name="twitter:image:alt" content="<?php echo e($ogImageAlt); ?>">

    <!-- Favicons (Google Search needs a square icon, multiple of 48px, on a stable URL) -->
    <link rel="icon" href="<?php echo base_url('favicon.ico'); ?>" sizes="48x48">
    <link rel="icon" type="image/png" sizes="96x96" href="<?php echo asset('images/favicon-96x96.png'); ?>">
    <link rel="icon" type="image/png" sizes="192x192" href="<?php echo asset('images/favicon-192x192.png'); ?>">
    <link rel="icon" type="image/svg+xml" href="<?php echo asset('images/infinity-svg.svg'); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo asset('images/apple-touch-icon.png'); ?>">
    <meta name="format-detection" content="telephone=no">

    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-P7V2VKMT');</script>
    <!-- End Google Tag Manager -->

    <!-- Preconnect to external domains -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">

    <!-- Google Fonts (non-blocking) -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500..800&family=Instrument+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">

    <!-- Defer non-critical stylesheets to eliminate render-blocking -->
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preload" href="<?php echo versioned_asset('css/chatbot.css'); ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500..800&family=Instrument+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
        <link rel="stylesheet" href="<?php echo versioned_asset('css/chatbot.css'); ?>">
    </noscript>

    <!-- Main styles (synchronous to prevent Flash of Unstyled Content) -->
    <link rel="stylesheet" href="<?php echo versioned_asset('css/new-style.css'); ?>">

    <!-- Structured data -->
    <script type="application/ld+json">
<?php echo json_encode($siteGraph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>

    </script>
<?php if ($extraSchema): ?>
    <script type="application/ld+json">
    <?php echo $extraSchema; ?>

    </script>
<?php endif; ?>
<?php if ($breadcrumbSchema): ?>
    <script type="application/ld+json">
<?php echo $breadcrumbSchema; ?>

    </script>
<?php endif; ?>
</head>
<body<?php echo $activePage === 'home' ? '' : ' class="inner-page"'; ?>>
<!--email_off-->
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-P7V2VKMT"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <!-- Diagonal Sticky Navbar -->
    <nav class="navbar" id="navbar">
        <div class="container nav-container">
            <a href="<?php echo base_url(''); ?>" class="logo">
                <img src="<?php echo asset('images/ish-logo.svg'); ?>" alt="Infinity SoftHub Technologies" width="199" height="50" style="height:50px; width:auto;">
            </a>

            <div class="nav-menu" id="navMenu">
                <a href="<?php echo base_url(''); ?>" class="nav-link <?php echo $activePage === 'home' ? 'active' : ''; ?>">Home</a>
                <a href="<?php echo base_url('about.php'); ?>" class="nav-link <?php echo $activePage === 'about' ? 'active' : ''; ?>">About</a>

                <div class="nav-dropdown">
                    <a href="<?php echo base_url('what-we-do.php'); ?>" class="nav-link <?php echo $activePage === 'what-we-do' || $activePage === 'services' ? 'active' : ''; ?>">Services <i class="fas fa-angle-down"></i></a>
                    <div class="dropdown-menu">
                        <a href="<?php echo base_url('services/moodle-all-development.php'); ?>" class="dropdown-link">LMS Development</a>
                        <a href="<?php echo base_url('services/iomad-multi-tenant-lms.php'); ?>" class="dropdown-link">IOMAD Multi-Tenant LMS</a>
                        <a href="<?php echo base_url('services/web-development.php'); ?>" class="dropdown-link">Web Development</a>
                        <a href="<?php echo base_url('services/mobile-app-development.php'); ?>" class="dropdown-link">Mobile App Development</a>
                        <a href="<?php echo base_url('services/ai-ml-integration.php'); ?>" class="dropdown-link">AI & ML Integration</a>
                        <a href="<?php echo base_url('services/cloud-solutions.php'); ?>" class="dropdown-link">Cloud Solutions</a>
                        <a href="<?php echo base_url('services/ui-ux-design.php'); ?>" class="dropdown-link">UI/UX Design</a>
                        <a href="<?php echo base_url('services/digital-marketing.php'); ?>" class="dropdown-link">Digital Marketing</a>
                    </div>
                </div>

                <a href="<?php echo base_url('industry-expertise.php'); ?>" class="nav-link <?php echo $activePage === 'industries' ? 'active' : ''; ?>">Industries</a>
                <a href="<?php echo base_url('portfolio.php'); ?>" class="nav-link <?php echo $activePage === 'portfolio' ? 'active' : ''; ?>">Portfolio</a>
                <a href="<?php echo base_url('our-locations.php'); ?>" class="nav-link <?php echo $activePage === 'locations' ? 'active' : ''; ?>">Global Delivery</a>
                <a href="<?php echo base_url('case-studies.php'); ?>" class="nav-link <?php echo $activePage === 'case-studies' ? 'active' : ''; ?>">Case Studies</a>
                <a href="<?php echo base_url('blog/'); ?>" class="nav-link <?php echo $activePage === 'blog' ? 'active' : ''; ?>">Blog</a>
                <a href="<?php echo base_url('contact.php'); ?>" class="nav-cta">Get in Touch</a>

                <div class="mobile-close-btn" id="navCloseBtn">
                    <i class="fas fa-times"></i>
                </div>
            </div>

            <div class="nav-toggle" id="navToggle">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </nav>

    <!-- Mobile Overlay -->
    <div class="mobile-overlay" id="mobileOverlay"></div>
