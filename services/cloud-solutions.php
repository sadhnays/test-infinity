<?php
$pageTitle = 'Cloud Solutions | Infinity SoftHub Technologies';
$pageDescription = 'Explore cloud consulting, migrations, AWS and Azure infrastructure, and AI integrations for teams planning to deploy or modernize their business systems.';
$activePage = 'services';
$pageModified = '2026-10-18';

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

$cloudFaqs = [
    ['q' => 'Can the application and database move separately?', 'a' => 'That depends on their dependencies and how often data changes. We check which components can move in stages and which need to switch together. For example, an application may need to read and write to its database throughout the move.'],
    ['q' => 'What should we share for the initial assessment?', 'a' => 'Start with a list of the applications and environments, who uses them, where the data is stored and any periods when downtime would disrupt your team. Availability windows and integration details also help guide the first review.'],
    ['q' => 'What should we check in a test migration?', 'a' => 'Check the workflows people rely on, including sign-in, reporting, file access and key integrations. Agree which checks must pass before switching the live system.'],
    ['q' => 'Does adding capacity mean moving everything?', 'a' => 'A full migration may be unnecessary. We can review the current environment to see whether targeted changes such as caching, resizing or tuning the database address the problem.'],
];
$pageSchema = json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Service',
            'name' => 'Cloud Solutions',
            'serviceType' => 'Cloud migration and AWS/Azure infrastructure',
            'url' => 'https://infinitysofthub.com/services/cloud-solutions.php',
            'description' => $pageDescription,
            'areaServed' => 'Worldwide',
            'provider' => ['@id' => 'https://infinitysofthub.com/#organization'],
        ],
        faq_schema_array($cloudFaqs),
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Hero Section -->
<section class="page-hero">
    <div class="container">
        <div class="anim-fade-up" data-aos="fade-up">
            <div class="badge badge-primary badge-mb">
                <i class="fas fa-cloud" aria-hidden="true"></i> Cloud Solutions
            </div>
            <h1>Scalable <span class="gradient-text">Cloud Solutions</span></h1>
            <p class="hero-subtitle">Transform your business with AI-powered cloud infrastructure, seamless migration, and managed cloud services.</p>
            <div class="mt-2rem">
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
                    <i class="fas fa-server" aria-hidden="true"></i> Cloud Expertise
                </div>
                <h2 class="h2-mb">Future-Proof Your <span class="gradient-text">Infrastructure</span></h2>
                <p class="text-secondary mb-1rem">We help businesses migrate to the cloud with minimal downtime, implementing AI-driven solutions for smarter operations and data management.</p>
                <p class="text-secondary mb-1-5rem">Our cloud experts design scalable architectures that grow with your business, reducing costs while improving performance and reliability.</p>
                <ul class="check-list">
                    <li><span class="li-icon">✓</span><span class="li-text"><strong>AI-Enhanced Cloud Infrastructure</strong> - Smarter operations</span></li>
                    <li><span class="li-icon">✓</span><span class="li-text"><strong>Planned Cloud Migration</strong> - Backups and checks</span></li>
                    <li><span class="li-icon">✓</span><span class="li-text"><strong>AWS, Azure & Google Cloud</strong> - Multi-cloud expertise</span></li>
                    <li><span class="li-icon">✓</span><span class="li-text"><strong>24/7 Monitoring & Support</strong> - Always on</span></li>
                </ul>
            </div>
            <div class="anim-fade-left" data-aos="fade-left">
                <div style="position:relative;">
                    <img width="1200" height="684" src="<?php echo asset('images/about/Cloud-ai.webp'); ?>" alt="Cloud hosting on AWS and Azure for LMS platforms" class="img-rounded" loading="lazy" srcset="<?php echo asset('images/about/Cloud-ai-480w.webp'); ?> 480w, <?php echo asset('images/about/Cloud-ai-768w.webp'); ?> 768w, <?php echo asset('images/about/Cloud-ai.webp'); ?> 1200w" sizes="auto, (max-width: 768px) calc(100vw - 40px), (max-width: 1200px) calc(50vw - 44px), 556px">
                    <div class="exp-number-badge">
                        <!-- TODO: fact chahiye -->
                        <div class="exp-number">Cloud</div>
                        <div class="exp-label">Uptime Monitoring</div>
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
            <h2>Cloud Services <span class="gradient-text">We Offer</span></h2>
            <p class="lead">Comprehensive cloud solutions designed to optimize your business operations.</p>
        </div>
        <div class="grid grid-3 stagger mt-3rem">
            <!-- Feature 1 -->
            <div class="feature-card" data-aos="zoom-in">
                <div class="feature-icon">
                    <i class="fas fa-route" aria-hidden="true"></i>
                </div>
                <h4>Cloud Migration</h4>
                <p>Move legacy systems and modern applications from on-premises infrastructure to the cloud with staged tests, backups and a planned cutover.</p>
            </div>
            <!-- Feature 2 -->
            <div class="feature-card" data-aos="zoom-in">
                <div class="feature-icon">
                    <i class="fas fa-robot" aria-hidden="true"></i>
                </div>
                <h4>AI-Cloud Integration</h4>
                <p>Integrate AI/ML models into your cloud infrastructure for predictive analytics, automated workflows, and intelligent decision-making.</p>
            </div>
            <!-- Feature 3 -->
            <div class="feature-card" data-aos="zoom-in">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt" aria-hidden="true"></i>
                </div>
                <h4>Cloud Security</h4>
                <p>Enterprise-grade security with encryption, IAM, compliance management, and 24/7 threat monitoring for your cloud environment.</p>
            </div>
            <!-- Feature 4 -->
            <div class="feature-card" data-aos="zoom-in">
                <div class="feature-icon">
                    <i class="fab fa-aws" aria-hidden="true"></i>
                </div>
                <h4>AWS Services</h4>
                <p>Expert implementation of AWS services including EC2, S3, Lambda, RDS, and more for scalable cloud solutions.</p>
            </div>
            <!-- Feature 5 -->
            <div class="feature-card" data-aos="zoom-in">
                <div class="feature-icon">
                    <i class="fab fa-microsoft" aria-hidden="true"></i>
                </div>
                <h4>Azure Cloud</h4>
                <p>Implement and manage Microsoft Azure services alongside the Microsoft tools your team already uses.</p>
            </div>
            <!-- Feature 6 -->
            <div class="feature-card" data-aos="zoom-in">
                <div class="feature-icon">
                    <i class="fas fa-chart-line" aria-hidden="true"></i>
                </div>
                <h4>DevOps & CI/CD</h4>
                <p>Automated deployment pipelines, infrastructure as code, and continuous monitoring for faster, reliable releases.</p>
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
            <h2>Cloud Migration <span class="gradient-text">Process</span></h2>
            <p class="lead">Plan the move around the systems and workflows your team needs every day.</p>
        </div>
        <div class="grid grid-4 stagger mt-3rem">
            <div class="process-step" data-aos="zoom-in">
                <div class="step-number">1</div>
                <h4>Map the current setup</h4>
                <p>We list your applications, data stores and dependencies, then ask when each system is busiest. A course portal with scheduled exams needs a different cutover window from an internal reporting tool. This also gives both teams a list of workflows to verify after the move.</p>
            </div>
            <div class="process-step" data-aos="zoom-in">
                <div class="step-number">2</div>
                <h4>Plan the target environment</h4>
                <p>We choose cloud services around your requirements for capacity, access, backups and maintenance. For a learning platform, <a href="<?php echo e(base_url('services/hosting-migration.php')); ?>" style="text-decoration:underline;">Moodle hosting and migration</a> can cover upgrades and application setup alongside the move. The plan records where data will sit and which tasks the support team will need to handle.</p>
            </div>
            <div class="process-step" data-aos="zoom-in">
                <div class="step-number">3</div>
                <h4>Test before switching traffic</h4>
                <p>We move a copy to the target environment, check that the data and key workflows behave as expected, and agree on the order of the live move, including a fallback plan. Test results inform the cutover checklist and show which issues still need attention.</p>
            </div>
            <div class="process-step" data-aos="zoom-in">
                <div class="step-number">4</div>
                <h4>Review the live environment</h4>
                <p>After the switch, monitoring helps separate a capacity issue from an application issue. We review actual usage, cost and performance before proposing changes to resource sizes, caching or deployment steps. That gives you a basis for deciding which adjustments are worth making as usage changes.</p>
            </div>
        </div>
        <div class="mt-3rem">
            <h3 class="mb-1rem">Who this is for</h3>
            <p class="text-secondary">Cloud migration is relevant for organizations replacing older servers, preparing for busier periods or moving a web application into managed infrastructure. Training providers running <a href="<?php echo e(base_url('services/iomad-multi-tenant-lms.php')); ?>" style="text-decoration:underline;">an IOMAD multi-tenant LMS</a> may also need to confirm that company access, course delivery and reports still work after the move. The same planning is useful when an existing setup makes deployments, backups or recovery difficult to manage.</p>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="content-section">
    <div class="container" style="max-width:900px;">
        <h2 style="text-align:center;">Frequently asked questions</h2>
        <?php echo render_faq($cloudFaqs); ?>
    </div>
</section>

<!-- CTA Section -->
<section class="content-section bg-alt">
    <div class="container">
        <div class="cta-section anim-fade-up cta-narrow" data-aos="fade-up">
            <h2 class="cta-title">Ready to Move to the <span class="cta-highlight">Cloud</span>?</h2>
            <p class="cta-text">Get in touch with our cloud experts today for a free infrastructure assessment and migration plan.</p>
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
