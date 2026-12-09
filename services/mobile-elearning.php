<?php
$pageTitle = "Mobile e-Learning & Responsive LMS | Infinity SoftHub";
$pageDescription = "Design courses for phones and tablets with responsive LMS interfaces, offline access, microlearning, push notifications and progress sync across devices.";
$activePage = 'services';
$pageModified = '2026-10-17';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

$mobileFaqs = [
    ['q' => 'Should learners use a browser or a mobile app?', 'a' => 'Start with the browser version if learners mainly need access while online. Consider the app for supported downloads or notifications. Pilot the same lesson in both so you can compare the experience.'],
    ['q' => 'Can we start with one course?', 'a' => 'Yes. Pick a course with readings, videos, and assessments. Use it to identify recurring problems and build a checklist for course authors.'],
    ['q' => 'What happens when an internet connection drops?', 'a' => 'Treat this as a test case for each activity. Check whether the learner can reopen their work and whether submitted progress appears after reconnection. Make connection requirements clear in the course instructions.'],
    ['q' => 'How should we use learning reminders?', 'a' => 'Tie reminders to a useful event, such as an assignment deadline or a newly available lesson. Keep the deadline visible in the course so learners can find it even when notifications are off.'],
];
$pageSchema = json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Service',
            'name' => 'Mobile e-Learning Development',
            'serviceType' => 'Mobile LMS apps and responsive e-learning',
            'url' => 'https://infinitysofthub.com/services/mobile-elearning.php',
            'description' => $pageDescription,
            'areaServed' => 'Worldwide',
            'provider' => ['@id' => 'https://infinitysofthub.com/#organization'],
        ],
        faq_schema_array($mobileFaqs),
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

require_once __DIR__ . '/../includes/header.php';
?>

<style>
/* Service Page Specific Styles */
.page-hero {
    background: linear-gradient(135deg, rgba(10, 22, 40, 0.95) 0%, rgba(26, 45, 74, 0.9) 100%),
                url('https://images.unsplash.com/photo-1516321497487-e288fb19713f?w=1920&h=600&fit=crop') center/cover;
}

.check-list li {
    position: relative;
    padding-left: 2rem;
    margin-bottom: 0.75rem;
}

.check-list li::before {
    content: '\f00c';
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
    position: absolute;
    left: 0;
    color: #00ccff;
}

.overview-image {
    position: relative;
    overflow: hidden;
}

.overview-image::before {
    content: '';
    position: absolute;
    top: -20px;
    left: -20px;
    right: 20px;
    bottom: 20px;
    border: 3px solid #00ccff;
    border-radius: 20px;
    z-index: -1;
}

.overview-image img {
    transition: transform 0.4s ease;
}

.overview-image:hover img {
    transform: scale(1.03);
}

/* Feature Cards Improved */
.feature-card {
    background: white;
    border-radius: 16px;
    padding: 2rem;
    transition: all 0.3s ease;
    border: 1px solid transparent;
}

.feature-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    border-color: #00ccff;
}

.feature-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #00ccff 0%, #00ffcc 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1.25rem;
    font-size: 1.5rem;
    color: white;
}

/* Process Steps */
.process-step {
    position: relative;
    text-align: center;
    padding: 1.5rem;
}

.step-number {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #00ccff 0%, #00ffcc 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    font-size: 1.5rem;
    font-weight: 700;
    color: white;
    box-shadow: 0 10px 30px rgba(0, 204, 255, 0.3);
}

/* Stats Cards */
.stats-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 16px;
    padding: 2rem;
    text-align: center;
    backdrop-filter: blur(10px);
}

.stats-card:hover {
    border-color: #00ccff;
    transform: translateY(-5px);
}

.stats-number {
    font-size: 3rem;
    font-weight: 700;
    background: linear-gradient(135deg, #00ccff 0%, #00ffcc 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.stats-suffix {
    font-size: 1.5rem;
    font-weight: 600;
    color: #00ccff;
}

.stats-label {
    color: rgba(255,255,255,0.7);
    font-size: 0.95rem;
    margin-top: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* CTA Section */
.cta-section {
    background: linear-gradient(135deg, #00ccff 0%, #00ffcc 100%);
    border-radius: 24px;
    padding: 3rem;
    text-align: center;
}

.cta-section h2 {
    font-size: 2rem;
}

.cta-section .btn {
    background: white !important;
    color: #00ccff !important;
    padding: 1rem 2rem;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.cta-section .btn:hover {
    transform: scale(1.05);
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

/* Responsive */
@media (max-width: 768px) {
    .stats-number {
        font-size: 2.5rem;
    }
    .cta-section {
        padding: 2rem 1.5rem;
    }
    .cta-section h2 {
        font-size: 1.5rem;
    }
}
</style>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container">
        <div class="anim-fade-up">
            <div class="badge badge-primary hero-label" style="margin-bottom:1.5rem; display:inline-flex; padding:0.5rem 1rem; border-radius:50px;">
                <i class="fa fa-tablet-alt" style="margin-right:0.5rem;"></i> Mobile Learning
            </div>
            <h1>Mobile <span class="gradient-text">e-Learning</span></h1>
            <p>Deliver seamless learning experiences on any device. Our mobile-first e-Learning solutions ensure your learners can access content anywhere, anytime.</p>
        </div>
    </div>
</section>

<?php echo render_summary_box('Mobile e-learning lets people take courses on phones and tablets, online or offline. Moodle has an official app for iOS and Android. Infinity SoftHub Technologies configures and brands the app experience, makes existing courses work well on small screens, or builds custom apps connected to your Moodle or LearnDash site.'); ?>


<!-- Service Overview -->
<section class="content-section">
    <div class="container">
        <div class="content-grid-2 anim-fade-right">
            <div>
                <h2 style="margin-bottom:1.5rem;">Learn Anywhere, <span class="gradient-text">Anytime</span></h2>
                <p style="margin-bottom:1.5rem; color:var(--text-secondary);">Mobile learning lets people resume a course from a phone or tablet when they are away from a desk.</p>
                <ul class="check-list" style="list-style:none; padding:0; margin:1.5rem 0;">
                    <li><strong>Responsive Design</strong> - Layouts for phones, tablets and desktops</li>
                    <li><strong>Offline Access</strong> - Download content for offline learning</li>
                    <li><strong>Push Notifications</strong> - Keep learners engaged and on track</li>
                    <li><strong>Progress Sync</strong> - Seamless sync across all devices</li>
                    <li><strong>Native Apps</strong> - iOS and Android native options</li>
                    <li><strong>Mobile Microlearning</strong> - Short, focused modules for learning in the flow of work</li>
                </ul>
                <div style="margin-top:2rem;">
                    <a href="<?php echo base_url('contact.php'); ?>" class="btn btn-primary" style="padding:1rem 2rem; border-radius:50px;">
                        <i class="fa fa-calendar-check"></i> Get Free Consultation
                    </a>
                </div>
            </div>
            <div class="anim-fade-left overview-image">
                <img src="https://images.unsplash.com/photo-1516321497487-e288fb19713f?w=600&h=500&fit=crop" alt="Mobile e-learning app with offline Moodle course access" style="width:100%; border-radius:16px; box-shadow:0 20px 60px rgba(0,0,0,0.2);" loading="lazy" width="600" height="500">
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section class="content-section bg-alt">
    <div class="container">
        <div class="section-header anim-fade-up">
            <div class="section-tag" style="display:inline-block; background:rgba(0,204,255,0.2); padding:0.5rem 1rem; border-radius:50px; color:#00ccff; font-size:0.9rem; text-transform:uppercase; letter-spacing:2px; margin-bottom:1rem;">What We Offer</div>
            <h2>Mobile Learning <span class="gradient-text">Features</span></h2>
            <p class="lead">Comprehensive mobile e-Learning solutions for modern learners.</p>
        </div>
        <div class="grid grid-2" style="margin-top:3rem;">
            <div class="feature-card anim-fade-right">
                <div class="feature-icon">
                    <i class="fa fa-mobile-alt"></i>
                </div>
                <h4>Responsive LMS Design</h4>
                <p style="color:var(--text-secondary);">Responsive layouts adapt to phones, tablets and desktop computers.</p>
            </div>
            <div class="feature-card anim-fade-left">
                <div class="feature-icon">
                    <i class="fa fa-download"></i>
                </div>
                <h4>Offline Content Access</h4>
                <p style="color:var(--text-secondary);">Allow learners to download courses and continue learning without an internet connection.</p>
            </div>
            <div class="feature-card anim-fade-right">
                <div class="feature-icon">
                    <i class="fa fa-bell"></i>
                </div>
                <h4>Push Notifications</h4>
                <p style="color:var(--text-secondary);">Engage learners with timely reminders, course updates, and achievement notifications.</p>
            </div>
            <div class="feature-card anim-fade-left">
                <div class="feature-icon">
                    <i class="fa fa-sync-alt"></i>
                </div>
                <h4>Cross-Device Sync</h4>
                <p style="color:var(--text-secondary);">Start an activity on one device and continue on another once the LMS receives the progress update.</p>
            </div>
            <div class="feature-card anim-fade-right">
                <div class="feature-icon">
                    <i class="fab fa-apple"></i>
                </div>
                <h4>iOS & Android Apps</h4>
                <p style="color:var(--text-secondary);">Native mobile apps for iOS and Android with full LMS functionality.</p>
            </div>
            <div class="feature-card anim-fade-left">
                <div class="feature-icon">
                    <i class="fa fa-video"></i>
                </div>
                <h4>Mobile Video Streaming</h4>
                <p style="color:var(--text-secondary);">Optimized video delivery with adaptive streaming for the best viewing experience.</p>
            </div>
            <div class="feature-card anim-fade-right">
                <div class="feature-icon">
                    <i class="fa fa-layer-group"></i>
                </div>
                <h4>Mobile Microlearning</h4>
                <p style="color:var(--text-secondary);">Deliver short self-paced modules, knowledge checks, and just-in-time training for busy learners.</p>
            </div>
            <div class="feature-card anim-fade-left">
                <div class="feature-icon">
                    <i class="fa fa-route"></i>
                </div>
                <h4>Scenario-Based Learning</h4>
                <p style="color:var(--text-secondary);">Create branching mobile learning journeys, simulations, badges, and game-based activities that improve engagement.</p>
            </div>
        </div>
    </div>
</section>

<!-- Process -->
<section class="content-section">
    <div class="container">
        <div class="section-header anim-fade-up">
            <div class="section-tag" style="display:inline-block; background:rgba(0,204,255,0.2); padding:0.5rem 1rem; border-radius:50px; color:#00ccff; font-size:0.9rem; text-transform:uppercase; letter-spacing:2px; margin-bottom:1rem;">How we work</div>
            <h2>Development <span class="gradient-text">Lifecycle</span></h2>
            <p class="lead">Start with a sample of your courses and test how people learn on their own devices.</p>
        </div>
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:2rem; margin-top:3rem;">
            <div class="process-step" data-aos="fade-up">
                <div class="step-number">1</div>
                <h4>Choose the first courses</h4>
                <p style="color:var(--text-secondary);">Start with courses people take away from a desk. Determine which activities need a phone and where a mobile browser is sufficient. Scope any <a href="<?php echo e(base_url('services/moodle-all-development.php')); ?>" style="text-decoration:underline;">Moodle platform changes</a> before redesigning the courses.</p>
            </div>
            <div class="process-step" data-aos="fade-up" data-aos-delay="100">
                <div class="step-number">2</div>
                <h4>Adapt the learning materials</h4>
                <p style="color:var(--text-secondary);">Review wide tables, long pages, and interactions that depend on a mouse. Break lessons into single tasks and check that captions, instructions, and quiz feedback are legible on a phone without zooming.</p>
            </div>
            <div class="process-step" data-aos="fade-up" data-aos-delay="200">
                <div class="step-number">3</div>
                <h4>Define offline use</h4>
                <p style="color:var(--text-secondary);">List which activities should be available without a connection. Check download size and access requirements for each item. Tell learners which steps, such as submitting certain activities or opening external resources, require a connection.</p>
            </div>
            <div class="process-step" data-aos="fade-up" data-aos-delay="300">
                <div class="step-number">4</div>
                <h4>Verify progress and reporting</h4>
                <p style="color:var(--text-secondary);">Take a sample lesson offline, reconnect, and verify which activity completions and quiz attempts reach the LMS. Repeat the test after switching devices so instructors can see what will appear in their reports.</p>
            </div>
            <div class="process-step" data-aos="fade-up" data-aos-delay="400">
                <div class="step-number">5</div>
                <h4>Run a learner pilot</h4>
                <p style="color:var(--text-secondary);">Ask a small group to finish a course on their own phones. Look for confusing navigation and oversized downloads. Fix the sample course before updating the catalogue.</p>
            </div>
        </div>
        <div class="mt-3rem">
            <h3 class="mb-1rem">Who this is for</h3>
            <p class="text-secondary">Mobile e-learning suits schools where students use different devices, training teams whose staff work away from desks, and course providers whose learners have limited connectivity. Teams planning a new course site can review <a href="<?php echo e(base_url('services/lms-solutions.php')); ?>" style="text-decoration:underline;">LMS options for course delivery and reporting</a> alongside mobile access.</p>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="content-section bg-alt">
    <div class="container">
        <div class="grid grid-4 stagger">
            <div class="stats-card" data-aos="zoom-in">
                <div class="stats-number">iOS + Android</div>
                <div class="stats-label">Apps connected to your LMS</div>
            </div>
            <div class="stats-card" data-aos="zoom-in">
                <div class="stats-number">24h</div>
                <div class="stats-label">Reply to every enquiry</div>
            </div>
            <div class="stats-card" data-aos="zoom-in">
                <div class="stats-number">24/7</div>
                <div class="stats-label">Offline Access</div>
            </div>
            <div class="stats-card" data-aos="zoom-in">
                <div class="stats-number">5+</div>
                <div class="stats-label">Years Focus</div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="content-section">
    <div class="container" style="max-width:900px;">
        <h2 style="text-align:center;">Frequently asked questions</h2>
        <?php echo render_faq($mobileFaqs); ?>
    </div>
</section>

<!-- CTA -->
<section class="content-section">
    <div class="container">
        <div class="cta-section anim-fade-up">
            <h2>Ready for <span style="color:#0a1628;">Mobile Learning?</span></h2>
            <p style="color:rgba(0,0,0,0.7); margin:1rem 0 2rem; max-width:500px; margin-left:auto; margin-right:auto;">Let's build a mobile-first learning experience that engages your learners on any device.</p>
            <a href="<?php echo base_url('contact.php'); ?>" class="btn">
                <i class="fa fa-rocket"></i> Get Free Consultation
            </a>
        </div>
    </div>
</section>

<?php
require_once '../includes/footer.php';
?>
