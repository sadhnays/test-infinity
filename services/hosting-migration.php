<?php
$pageTitle = "Moodle Hosting, Setup & Migration | Infinity SoftHub";
$pageDescription = "Get help deploying, hosting and migrating Moodle LMS environments, with monitoring, upgrades, backups, recovery and platform performance tuning services.";
$activePage = 'services';
$pageModified = '2026-10-18';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

$hostingFaqs = [
    ['q' => 'Can we separate the hosting move from a Moodle upgrade?', 'a' => 'Yes, when the current Moodle version can run on the destination. Review the server and plugin requirements first, then rehearse the chosen order in a test environment.'],
    ['q' => 'How can we tell whether a backup is usable?', 'a' => 'Restore the backup to a test environment and sign in with a few relevant roles. Check that courses open, grades are present, and uploaded files can be retrieved.'],
    ['q' => 'Can learners keep working during a migration?', 'a' => 'Plan a maintenance window for the final switch. If learners can make changes during the move, agree how to carry across recent submissions and grades.'],
];
$pageSchema = json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Service',
            'name' => 'Moodle Setup, Hosting & Migration',
            'serviceType' => 'Moodle hosting, upgrades and migration',
            'url' => 'https://infinitysofthub.com/services/hosting-migration.php',
            'description' => $pageDescription,
            'areaServed' => 'Worldwide',
            'provider' => ['@id' => 'https://infinitysofthub.com/#organization'],
        ],
        faq_schema_array($hostingFaqs),
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container">
        <div class="anim-fade-up">
            <div class="badge badge-primary" style="margin-bottom:1.5rem; display:inline-flex;">
                <i class="fa fa-cloud-upload-alt"></i> Hosting & Migration
            </div>
            <h1>Moodle Setup, Hosting & <span class="gradient-text">Migration</span></h1>
            <p>Production-ready Moodle deployment, managed hosting, monitoring, upgrades, backups, recovery, and migration support.</p>
        </div>
    </div>
</section>

<?php echo render_summary_box('Moodle hosting and migration means moving your LMS to a reliable server, upgrading it to a supported version and keeping it backed up. Moodle 4.1 LTS stopped receiving security fixes in December 2025, and Moodle 4.5 LTS is supported until October 2027. We upgrade older sites step by step on staging and keep the old server until you confirm everything works.'); ?>


<!-- Overview -->
<section class="content-section">
    <div class="container">
        <div class="content-grid-2 anim-fade-right">
            <div>
                <h2 style="margin-bottom:1.5rem;">Moodle LMS Setup & <span class="gradient-text">Managed Hosting</span></h2>
                <p style="margin-bottom:1.5rem;">We configure and launch secure Moodle environments on cloud or client-managed infrastructure, then support performance, updates, monitoring, and recovery as your platform grows.</p>
                <ul class="check-list">
                    <li><strong>Setup & Configuration</strong> - Moodle installation, roles, email, cron, SSL, and launch checks</li>
                    <li><strong>Cloud Deployment</strong> - AWS, Azure, Google Cloud, or a suitable VPS environment</li>
                    <li><strong>Managed Moodle Hosting</strong> - Fully managed, worry-free hosting</li>
                    <li><strong>Auto-Scaling</strong> - Resources scale with your traffic</li>
                    <li><strong>Daily Backups</strong> - Automated backups with 30-day retention</li>
                    <li><strong>24/7 Monitoring</strong> - Proactive monitoring and alerts</li>
                    <li><strong>CDN Integration</strong> - Global content delivery network</li>
                    <li><strong>Planned Migration</strong> - Cutover in a quiet time window</li>
                </ul>
                <div style="margin-top:2rem;">
                    <a href="<?php echo base_url('contact.php'); ?>" class="btn btn-primary">
                        <i class="fa fa-calendar-check"></i> Get Free Consultation
                    </a>
                </div>
            </div>
            <div class="anim-fade-left">
                <img width="800" height="457" src="<?php echo asset('images/about/hosting-migration.webp'); ?>" alt="Moodle hosting, upgrade and LMS migration services" style="width:100%; border-radius:var(--radius-xl);" loading="lazy" onerror="this.onerror=null; this.removeAttribute('srcset'); this.src='https://via.placeholder.com/600x500/0066ff/ffffff?text=Hosting+Migration'" srcset="<?php echo asset('images/about/hosting-migration-480w.webp'); ?> 480w, <?php echo asset('images/about/hosting-migration-768w.webp'); ?> 768w, <?php echo asset('images/about/hosting-migration.webp'); ?> 800w" sizes="auto, (max-width: 768px) calc(100vw - 40px), (max-width: 1200px) calc(50vw - 44px), 556px">
            </div>
        </div>
    </div>
</section>

<!-- Services -->
<section class="content-section bg-alt">
    <div class="container">
        <div class="section-header anim-fade-up">
            <div class="section-tag">What We Offer</div>
            <h2>Hosting & Migration <span class="gradient-text">Services</span></h2>
            <p class="lead">Complete hosting and migration solutions tailored to your needs.</p>
        </div>
        <div class="grid grid-3 stagger" style="margin-top:3rem;">
            <div class="feature-card" data-aos="zoom-in">
                <div class="feature-icon"><i class="fa fa-rocket"></i></div>
                <h4>Moodle Setup & Deployment</h4>
                <p>Server configuration, database setup, scheduled tasks, email delivery, SSL, staging, launch checks, and post-launch support.</p>
            </div>
            <div class="feature-card" data-aos="zoom-in">
                <div class="feature-icon"><i class="fa fa-server"></i></div>
                <h4>Managed Hosting</h4>
                <p>Fully managed Moodle hosting with automatic updates, security patches, and performance optimization.</p>
            </div>
            <div class="feature-card" data-aos="zoom-in">
                <div class="feature-icon"><i class="fa fa-exchange-alt"></i></div>
                <h4>Planned Migration</h4>
                <p>Migration from your existing LMS or Moodle version, rehearsed on staging and switched over in a low-traffic window.</p>
            </div>
            <div class="feature-card" data-aos="zoom-in">
                <div class="feature-icon"><i class="fa fa-tachometer-alt"></i></div>
                <h4>Performance Optimization</h4>
                <p>Review caching, content delivery and database settings when pages or reports are slow.</p>
            </div>
            <div class="feature-card" data-aos="zoom-in">
                <div class="feature-icon"><i class="fa fa-shield-alt"></i></div>
                <h4>Security Management</h4>
                <p>SSL certificates, firewall configuration, and proactive security monitoring.</p>
            </div>
            <div class="feature-card" data-aos="zoom-in">
                <div class="feature-icon"><i class="fa fa-database"></i></div>
                <h4>Backup & Recovery</h4>
                <p>Automated daily backups with point-in-time recovery options.</p>
            </div>
            <div class="feature-card" data-aos="zoom-in">
                <div class="feature-icon"><i class="fa fa-headset"></i></div>
                <h4>Ongoing Moodle Support</h4>
                <p>Platform health checks, upgrade planning, patch management, performance reviews, and issue resolution.</p>
            </div>
        </div>
    </div>
</section>

<!-- Hosting Plans -->
<section class="content-section">
    <div class="container">
        <div class="section-header anim-fade-up">
            <div class="section-tag">Hosting Plans</div>
            <h2>Scalable <span class="gradient-text">Hosting Solutions</span></h2>
            <p class="lead">Choose the hosting plan that fits your organization's needs.</p>
        </div>
        <div class="grid grid-3 stagger" style="margin-top:3rem;">
            <div class="card" style="text-align:center; padding:2.5rem;" data-aos="zoom-in">
                <h4 style="color:var(--accent-cyan);">Starter</h4>
                <div style="font-size:2.5rem; font-weight:var(--font-weight-extrabold); margin:1rem 0;">$49<span style="font-size:1rem; color:var(--text-muted);">/mo</span></div>
                <ul class="check-list" style="text-align:left;">
                    <li>Up to 500 users</li>
                    <li>10GB storage</li>
                    <li>Free SSL certificate</li>
                    <li>Daily backups</li>
                    <li>Email support</li>
                </ul>
                <a href="<?php echo base_url('contact.php'); ?>" class="btn btn-outline" style="margin-top:1.5rem; width:100%;">Get Started</a>
            </div>
            <div class="card" style="text-align:center; padding:2.5rem; border:2px solid var(--accent-cyan); position:relative;" data-aos="zoom-in">
                <div style="position:absolute; top:-15px; left:50%; transform:translateX(-50%); background:var(--gradient-primary); color:white; padding:0.25rem 1rem; border-radius:var(--radius-full); font-size:var(--font-size-xs);">POPULAR</div>
                <h4 style="color:var(--accent-blue);">Professional</h4>
                <div style="font-size:2.5rem; font-weight:var(--font-weight-extrabold); margin:1rem 0;">$99<span style="font-size:1rem; color:var(--text-muted);">/mo</span></div>
                <ul class="check-list" style="text-align:left;">
                    <li>Up to 5,000 users</li>
                    <li>50GB storage</li>
                    <li>Free SSL + CDN</li>
                    <li>Daily backups + Staging</li>
                    <li>Priority support</li>
                </ul>
                <a href="<?php echo base_url('contact.php'); ?>" class="btn btn-primary" style="margin-top:1.5rem; width:100%;">Get Started</a>
            </div>
            <div class="card" style="text-align:center; padding:2.5rem;" data-aos="zoom-in">
                <h4 style="color:var(--accent-green);">Enterprise</h4>
                <div style="font-size:2.5rem; font-weight:var(--font-weight-extrabold); margin:1rem 0;">Custom</div>
                <ul class="check-list" style="text-align:left;">
                    <li>Unlimited users</li>
                    <li>Custom storage</li>
                    <li>Multi-region CDN</li>
                    <li>Real-time backups</li>
                    <li>24/7 dedicated support</li>
                </ul>
                <a href="<?php echo base_url('contact.php'); ?>" class="btn btn-secondary" style="margin-top:1.5rem; width:100%;">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<!-- Process Section -->
<section class="content-section bg-alt" aria-labelledby="hosting-process-title">
    <div class="container">
        <div class="section-header">
            <h2 id="hosting-process-title">How we work</h2>
            <p class="lead">Rehearse the migration before choosing a window to move the live site.</p>
        </div>
        <div class="grid grid-4 mt-3rem">
            <div class="process-step">
                <div class="step-number">1</div>
                <h3>Inventory the current site</h3>
                <p>Record the Moodle and plugin versions, database and file storage sizes, scheduled jobs, and systems used for sign-in or email. Flag custom plugins or themes for review as part of the <a href="<?php echo e(base_url('services/moodle-all-development.php')); ?>" style="text-decoration:underline;">Moodle development work</a>.</p>
            </div>
            <div class="process-step">
                <div class="step-number">2</div>
                <h3>Rehearse the move</h3>
                <p>Restore a copy in a test environment and check that supported plugins, course files, grades, and enrolments work there. Note how long the restore takes and which steps will need repeating on launch day.</p>
            </div>
            <div class="process-step">
                <div class="step-number">3</div>
                <h3>Plan the production switch</h3>
                <p>Pick a lower-traffic window, communicate when learners should pause work, and decide how to account for database changes since the rehearsal. Agree who will approve the switch and the checks that would trigger a rollback.</p>
            </div>
            <div class="process-step">
                <div class="step-number">4</div>
                <h3>Check the live site</h3>
                <p>Verify sign-in, course and file access, scheduled tasks, and email on the new site. Record who monitors the site, who can restore backups, and when to retire the previous server.</p>
            </div>
        </div>
        <div class="mt-3rem">
            <h3 class="mb-1rem">Who this is for</h3>
            <p class="text-secondary">This is for Moodle owners changing hosts, upgrading an older installation, or moving from a server they can no longer maintain. Teams using <a href="<?php echo e(base_url('services/iomad-multi-tenant-lms.php')); ?>" style="text-decoration:underline;">IOMAD for multiple organizations</a> should include each organization's accounts, course assignments, and reporting access in the test plan.</p>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="content-section">
    <div class="container" style="max-width:900px;">
        <h2 style="text-align:center;">Frequently asked questions</h2>
        <?php echo render_faq($hostingFaqs); ?>
            <?php echo render_references([['label' => 'Moodle Versions and support dates (Moodle Docs)', 'url' => 'https://docs.moodle.org/dev/Moodle_Versions'], ['label' => 'Moodle security recommendations (Moodle Docs)', 'url' => 'https://docs.moodle.org/en/Security_recommendations']]); ?>
    </div>
</section>

<!-- CTA -->
<section class="content-section bg-alt">
    <div class="container">
        <div class="cta-section anim-fade-up" style="margin:0 auto; max-width:900px;">
            <h2 style="color:white; margin-bottom:1rem;">Ready for Reliable <span style="color:#00ffcc;">Moodle Hosting?</span></h2>
            <p style="color:rgba(255,255,255,0.8); margin-bottom:2rem;">Let's discuss your hosting needs and find the perfect solution.</p>
            <a href="<?php echo base_url('contact.php'); ?>" class="btn" style="background:white; color:var(--accent-blue); font-weight:var(--font-weight-bold);">
                <i class="fa fa-rocket"></i> Get Free Consultation
            </a>
        </div>
    </div>
</section>

<?php
require_once '../includes/footer.php';
?>
