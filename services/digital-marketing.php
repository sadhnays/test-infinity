<?php
$pageTitle = 'Digital Marketing Services | Infinity SoftHub Technologies';
$pageDescription = 'Explore SEO, paid search, social media marketing and AI-supported campaign services, with a process for planning, running and reviewing digital campaigns.';
$activePage = 'services';
$pageModified = '2026-10-18';

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

$marketingFaqs = [
    ['q' => 'Can we start with SEO without running ads?', 'a' => 'Yes. We can review how public pages are structured and which search terms match what you offer, then identify content and technical fixes before considering paid campaigns.'],
    ['q' => 'What should a public course page explain?', 'a' => 'Give visitors the course topic, intended learner, format and how to enrol. The page should supply enough information for someone deciding whether the course fits. Include prerequisites and start dates when you know them.'],
    ['q' => 'Can we track enquiries separately from enrolments?', 'a' => 'If both actions are available on the site, they can be measured separately. We agree which events count before reporting which campaigns contributed to them.'],
    ['q' => 'How do you measure progress without promising a ranking?', 'a' => 'We report what changed on your site and review search impressions, visits and enquiries over time. Search positions vary, so we assess them alongside whether relevant visitors are finding the right pages and taking the next step.'],
];
$pageSchema = json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Service',
            'name' => 'Digital Marketing',
            'serviceType' => 'SEO, PPC and digital marketing',
            'url' => 'https://infinitysofthub.com/services/digital-marketing.php',
            'description' => $pageDescription,
            'areaServed' => 'Worldwide',
            'provider' => ['@id' => 'https://infinitysofthub.com/#organization'],
        ],
        faq_schema_array($marketingFaqs),
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Hero Section -->
<section class="page-hero">
    <div class="container">
        <div class="anim-fade-up" data-aos="fade-up">
            <div class="badge badge-primary badge-mb">
                <i class="fas fa-bullhorn" aria-hidden="true"></i> Digital Marketing
            </div>
            <h1>Grow Your Business with <span class="gradient-text">Digital Marketing</span></h1>
            <p class="hero-subtitle">AI-powered digital marketing strategies that drive traffic, engagement, and conversions for your business.</p>
            <div class="hero-cta mt-2rem">
                <a href="<?php echo base_url('contact.php'); ?>" class="btn btn-primary btn-lg">Get Free Quote <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                <a href="#process" class="btn btn-outline btn-lg">Our Process</a>
            </div>
        </div>
    </div>
</section>

<!-- Service Description -->
<section class="content-section">
    <div class="container">
        <div class="content-grid-2 mt-3rem" style="align-items:center;">
            <div class="anim-fade-right" data-aos="fade-right">
                <div class="badge badge-primary badge-mb-sm">
                    <i class="fas fa-chart-line" aria-hidden="true"></i> Marketing Expertise
                </div>
                <h2 class="h2-mb">Data-Driven <span class="gradient-text">Marketing Solutions</span></h2>
                <p class="text-secondary mb-1rem">We combine traditional digital marketing with AI technology to deliver campaigns that reach the right audience at the right time.</p>
                <p class="text-secondary mb-1-5rem">From LMS platforms to web applications, we help you market your digital products effectively to your target audience.</p>
                <ul class="check-list">
                    <li><span class="li-icon">✓</span><span class="li-text"><strong>AI-Powered Campaign Optimization</strong> - Smarter ad spend, better results</span></li>
                    <li><span class="li-icon">✓</span><span class="li-text"><strong>SEO for Web &amp; LMS Platforms</strong> - Improve search visibility</span></li>
                    <li><span class="li-icon">✓</span><span class="li-text"><strong>Social Media & Content Marketing</strong> - Engage your audience</span></li>
                    <li><span class="li-icon">✓</span><span class="li-text"><strong>Performance Analytics & Reporting</strong> - Measure what matters</span></li>
                </ul>
            </div>
            <div class="anim-fade-left" data-aos="fade-left">
                <div style="position:relative;">
                    <img width="1600" height="1013" src="<?php echo asset('images/digital-marketing.webp'); ?>" alt="SEO and digital marketing for e-learning businesses" class="img-rounded" loading="lazy" onerror="this.onerror=null; this.removeAttribute('srcset'); this.src='https://via.placeholder.com/600x400/0066ff/ffffff?text=Digital+Marketing'" srcset="<?php echo asset('images/digital-marketing-480w.webp'); ?> 480w, <?php echo asset('images/digital-marketing-768w.webp'); ?> 768w, <?php echo asset('images/digital-marketing.webp'); ?> 1600w" sizes="auto, (max-width: 768px) calc(100vw - 40px), (max-width: 1200px) calc(50vw - 44px), 556px">
                    <div class="exp-number-badge">
                        <div class="exp-number">3x</div>
                        <div class="exp-label">Average ROI</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="section-divider"></div>

<!-- Key Features -->
<section class="content-section bg-alt">
    <div class="container">
        <div class="section-header anim-fade-up" data-aos="fade-up">
            <div class="section-tag">Key Features</div>
            <h2>Marketing Services <span class="gradient-text">We Offer</span></h2>
            <p class="lead">Comprehensive digital marketing services to boost your online presence.</p>
        </div>
        <div class="grid grid-3 stagger mt-3rem">
            <!-- Feature 1 -->
            <div class="feature-card" data-aos="zoom-in">
                <div class="feature-icon">
                    <i class="fas fa-search" aria-hidden="true"></i>
                </div>
                <h4>Search Engine Optimization</h4>
                <p>Technical SEO, keyword research and content planning for public pages on websites and learning platforms.</p>
            </div>
            <!-- Feature 2 -->
            <div class="feature-card" data-aos="zoom-in">
                <div class="feature-icon">
                    <i class="fas fa-robot" aria-hidden="true"></i>
                </div>
                <h4>AI Marketing Tools</h4>
                <p>Leverage AI for predictive customer behavior analysis, automated ad placement, and personalized content recommendations.</p>
            </div>
            <!-- Feature 3 -->
            <div class="feature-card" data-aos="zoom-in">
                <div class="feature-icon">
                    <i class="fas fa-ad" aria-hidden="true"></i>
                </div>
                <h4>PPC & Paid Ads</h4>
                <p>Review spending and conversions for Google Ads, social media ads and retargeting campaigns.</p>
            </div>
            <!-- Feature 4 -->
            <div class="feature-card" data-aos="zoom-in">
                <div class="feature-icon">
                    <i class="fas fa-share-alt" aria-hidden="true"></i>
                </div>
                <h4>Social Media Marketing</h4>
                <p>Strategic social media campaigns across LinkedIn, Facebook, Twitter, and Instagram to build brand awareness.</p>
            </div>
            <!-- Feature 5 -->
            <div class="feature-card" data-aos="zoom-in">
                <div class="feature-icon">
                    <i class="fas fa-envelope" aria-hidden="true"></i>
                </div>
                <h4>Email Marketing</h4>
                <p>AI-powered email campaigns with personalized content, automated workflows, and detailed performance analytics.</p>
            </div>
            <!-- Feature 6 -->
            <div class="feature-card" data-aos="zoom-in">
                <div class="feature-icon">
                    <i class="fas fa-chart-bar" aria-hidden="true"></i>
                </div>
                <h4>Analytics & Reporting</h4>
                <p>Comprehensive analytics dashboards with AI insights to track campaign performance and optimize strategies.</p>
            </div>
        </div>
    </div>
</section>

<div class="section-divider"></div>

<!-- Process Section -->
<section id="process" class="content-section">
    <div class="container">
        <div class="section-header anim-fade-up" data-aos="fade-up">
            <div class="section-tag">How we work</div>
            <h2>Marketing Process <span class="gradient-text">We Follow</span></h2>
            <p class="lead">Set a goal for each campaign and use the results to decide what to change.</p>
        </div>
        <div class="grid grid-4 stagger mt-3rem">
            <div class="process-step" data-aos="zoom-in">
                <div class="step-number">1</div>
                <h4>Choose a goal and audience</h4>
                <p>We start with the action you want someone to take, such as sending an enquiry or enrolling in a course. We review the audience, search terms and existing pages connected to that goal. That gives each channel a clear role in the campaign.</p>
            </div>
            <div class="process-step" data-aos="zoom-in">
                <div class="step-number">2</div>
                <h4>Review the landing pages</h4>
                <p>We check whether a visitor can understand the offer and take the next step. For businesses using <a href="<?php echo e(base_url('services/learndash-development.php')); ?>" style="text-decoration:underline;">LearnDash to sell or deliver courses</a>, this can mean reviewing public course pages separately from signed-in lessons. We also look for missing details that visitors need before they can decide.</p>
            </div>
            <div class="process-step" data-aos="zoom-in">
                <div class="step-number">3</div>
                <h4>Launch with conversion tracking</h4>
                <p>We agree which actions to track before running paid search, social or email campaigns. Checking the path from the first click to an enquiry helps the team interpret campaign reports after launch. Where tracking allows, we keep results for different actions and channels separate.</p>
            </div>
            <div class="process-step" data-aos="zoom-in">
                <div class="step-number">4</div>
                <h4>Review what people did</h4>
                <p>We compare visits and spend with completed actions. If a campaign brings relevant visitors but few sign-ups, we review the search terms, landing page and enrolment path before suggesting where to adjust. The changes can then be assessed against the same goal.</p>
            </div>
        </div>
        <div class="mt-3rem">
            <h3 class="mb-1rem">Who this is for</h3>
            <p class="text-secondary">Digital marketing can help businesses that want clearer product enquiries and education or training providers promoting public courses. Teams planning <a href="<?php echo e(base_url('services/lms-solutions.php')); ?>" style="text-decoration:underline;">an LMS for corporate training or online learning</a> can use the same approach to separate public information about their offer from course material intended for enrolled learners. A software business might focus on demo requests, while a training team could measure course enquiries and enrolments separately for each course.</p>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="content-section">
    <div class="container" style="max-width:900px;">
        <h2 style="text-align:center;">Frequently asked questions</h2>
        <?php echo render_faq($marketingFaqs); ?>
    </div>
</section>

<!-- CTA Section -->
<section class="content-section bg-alt">
    <div class="container">
        <div class="cta-section anim-fade-up cta-narrow" data-aos="fade-up">
            <h2 class="cta-title">Ready to Grow Your <span class="cta-highlight">Online Presence</span>?</h2>
            <p class="cta-text">Get in touch with our marketing team today for a free digital marketing audit and strategy session.</p>
            <div style="display:flex; gap:1rem; justify-content:center; flex-wrap:wrap;">
                <a href="<?php echo base_url('contact.php'); ?>" class="btn cta-btn">
                    <i class="fas fa-rocket" aria-hidden="true"></i> Get Free Consultation
                </a>
                <a href="<?php echo base_url('what-we-do.php'); ?>" class="btn btn-outline btn-lg">Explore More Services</a>
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
