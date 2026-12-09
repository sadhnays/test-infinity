<?php
$pageTitle = "Web Development Services | Infinity SoftHub";
$pageDescription = "Explore web development for custom content management, e-commerce, enterprise platforms and AI-enabled applications, including the build process and tools.";
$activePage = 'services';
$pageModified = '2026-10-18';

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

$webFaqs = [
    ['q' => 'When is a content management system a good fit?', 'a' => 'A CMS helps editors publish pages, articles and product information without changing the code. If users need to sign in, see account-specific information or complete a workflow, include those tasks in the scope so we can choose the right approach.'],
    ['q' => 'What affects the website development timeline?', 'a' => 'The number of page types, the state of your content and the systems the website must connect to all affect timing. We share a written scope and timeline before work starts so you can review what goes into the release.'],
    ['q' => 'Can we keep parts of our current website?', 'a' => 'Bring a list of the pages, content and integrations you want to keep. We can review those during discovery and use the findings to plan what to carry over, what to rebuild and how to prepare for launch.'],
    ['q' => 'Who owns and maintains the site after launch?', 'a' => 'You own the custom code and designs created for your project. We hand them over with documentation so your team can take over. If you need ongoing help, monthly maintenance covers updates, backups and small changes.'],
];
$pageSchema = json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Service',
            'name' => 'Web Development',
            'serviceType' => 'Custom web application and website development',
            'url' => 'https://infinitysofthub.com/services/web-development.php',
            'description' => $pageDescription,
            'areaServed' => 'Worldwide',
            'provider' => ['@id' => 'https://infinitysofthub.com/#organization'],
        ],
        faq_schema_array($webFaqs),
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

require_once __DIR__ . '/../includes/header.php';
?>

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="container">
            <div class="anim-fade-up" data-aos="fade-up">
                <div class="badge badge-primary badge-mb">
                    <i class="fas fa-code" aria-hidden="true"></i> Web Development
                </div>
                <h1>Custom <span class="gradient-text">Web Development</span></h1>
                <p class="hero-subtitle">Build powerful, scalable, and engaging web solutions tailored to your business needs.</p>
                <div class="mt-2rem">
                    <a href="<?php echo base_url('contact.php'); ?>" class="btn btn-primary btn-lg">
                        Get Free Consultation <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a href="#process" class="btn btn-outline btn-lg">Our Process</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Service Description with Image -->
    <section class="content-section">
        <div class="container">
            <div class="content-grid-2 mt-3rem" style="align-items:center;">
                <div class="anim-fade-right" data-aos="fade-right">
                    <div class="badge badge-primary badge-mb-sm">
                        <i class="fas fa-laptop-code" aria-hidden="true"></i> Web Expertise
                    </div>
                    <h2 class="h2-mb">Building Digital Experiences That <span class="gradient-text">Drive Results</span></h2>
                    <p class="text-secondary mb-1rem">We deliver end-to-end web development solutions tailored to your business needs. From custom CMS platforms to enterprise-grade applications, we build solutions that scale.</p>
                    <p class="text-secondary mb-1-5rem">Our team integrates AI capabilities into web applications, enabling smart automation, personalized user experiences, and data-driven insights.</p>
                    <ul class="check-list">
                        <li><span class="li-icon">✓</span><span class="li-text"><strong>Custom LMS & CMS Development</strong> - Tailored content management</span></li>
                        <li><span class="li-icon">✓</span><span class="li-text"><strong>AI-Powered Web Applications</strong> - Smart automation & insights</span></li>
                        <li><span class="li-icon">✓</span><span class="li-text"><strong>Responsive & Mobile-First Design</strong> - Optimized for all devices</span></li>
                        <li><span class="li-icon">✓</span><span class="li-text"><strong>Web Security</strong> - Authentication and access controls</span></li>
                    </ul>
                    <a href="<?php echo base_url('contact.php'); ?>" class="btn btn-primary mt-2rem">
                        <i class="fas fa-handshake" aria-hidden="true"></i> Get Free Consultation
                    </a>
                </div>
                <div class="anim-fade-left" data-aos="fade-left">
                    <div style="position:relative;">
                        <img width="1376" height="768" src="<?php echo asset('images/about/web-ai.webp'); ?>" alt="Custom web application and website development" class="img-rounded" loading="lazy" onerror="this.onerror=null; this.removeAttribute('srcset'); this.src='https://via.placeholder.com/600x400/0066ff/ffffff?text=Web+Development'" srcset="<?php echo asset('images/about/web-ai-480w.webp'); ?> 480w, <?php echo asset('images/about/web-ai-768w.webp'); ?> 768w, <?php echo asset('images/about/web-ai.webp'); ?> 1376w" sizes="auto, (max-width: 768px) calc(100vw - 40px), (max-width: 1200px) calc(50vw - 44px), 556px">
                        <div class="exp-number-badge">
                            <div class="exp-number">150+</div>
                            <div class="exp-label">Projects Delivered</div>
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
                <h2>Web Development <span class="gradient-text">Services</span></h2>
                <p class="lead">Comprehensive web development solutions to establish and grow your digital presence.</p>
            </div>
            <div class="grid grid-3 stagger mt-3rem">
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-cms" aria-hidden="true"></i>
                    </div>
                    <h4>CMS Development</h4>
                    <p>Custom content management systems including WordPress, Drupal, and Joomla with tailored themes and plugins.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-shopping-cart" aria-hidden="true"></i>
                    </div>
                    <h4>eCommerce Solutions</h4>
                    <p>Scalable online stores with WooCommerce, Shopify, and custom eCommerce platforms for seamless shopping experiences.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-robot" aria-hidden="true"></i>
                    </div>
                    <h4>AI-Powered Web Apps</h4>
                    <p>Intelligent web applications with AI integration for personalized user experiences and smart automation.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt" aria-hidden="true"></i>
                    </div>
                    <h4>Responsive Design</h4>
                    <p>Mobile-first, responsive designs that deliver optimal user experiences across all devices and screen sizes.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt" aria-hidden="true"></i>
                    </div>
                    <h4>Web Security</h4>
                    <p>Configure HTTPS, authentication, access controls and firewalls according to the application's requirements.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-tachometer-alt" aria-hidden="true"></i>
                    </div>
                    <h4>Performance Optimization</h4>
                    <p>Improve page load times through caching, image optimization and smaller code bundles.</p>
                </div>
            </div>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- Technology Stack -->
    <section class="content-section">
        <div class="container">
            <div class="section-header anim-fade-up" data-aos="fade-up">
                <div class="section-tag">Tech Stack</div>
                <h2>Technologies We <span class="gradient-text">Use</span></h2>
                <p class="lead">We leverage modern technologies to build robust, scalable web solutions.</p>
            </div>
            <div class="grid grid-4 stagger mt-3rem">
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fab fa-php" aria-hidden="true"></i>
                    </div>
                    <h4>PHP & Frameworks</h4>
                    <p>Laravel, CodeIgniter, Symfony for robust backend development.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fab fa-react" aria-hidden="true"></i>
                    </div>
                    <h4>React & Vue.js</h4>
                    <p>Modern frontend frameworks for interactive user interfaces.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fab fa-wordpress" aria-hidden="true"></i>
                    </div>
                    <h4>WordPress</h4>
                    <p>Custom themes, plugins, and WooCommerce development.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fab fa-node-js" aria-hidden="true"></i>
                    </div>
                    <h4>Node.js & Express</h4>
                    <p>Scalable server-side applications and RESTful APIs.</p>
                </div>
            </div>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- Process Section -->
    <section id="process" class="content-section bg-alt">
        <div class="container">
            <div class="section-header anim-fade-up" data-aos="fade-up">
                <div class="section-tag">How we work</div>
                <h2>Web Development <span class="gradient-text">Process</span></h2>
                <p class="lead">Define how the site should work for visitors and editors before choosing what to build.</p>
            </div>
            <div class="grid grid-4 stagger mt-3rem">
                <div class="process-step" data-aos="zoom-in">
                    <div class="step-number">1</div>
                    <h4>Agree on the scope</h4>
                    <p>Start with the jobs the website needs to handle. Identify the visitors, editors and other users, the pages or tasks each group needs, and the systems the site must connect to.</p>
                </div>
                <div class="process-step" data-aos="zoom-in">
                    <div class="step-number">2</div>
                    <h4>Design the key screens</h4>
                    <p>Turn the scope into page layouts and prototypes. Review what visitors see on desktop and mobile, how editors publish changes, and what users need to complete a form or sign in. Agree on the key screens before the team builds out the site.</p>
                </div>
                <div class="process-step" data-aos="zoom-in">
                    <div class="step-number">3</div>
                    <h4>Build and review</h4>
                    <p>We build in the agreed stack and show working features in regular demos. Review the page templates, editing permissions and integrations. For an online store, walk through how a customer finds a product and completes an order.</p>
                </div>
                <div class="process-step" data-aos="zoom-in">
                    <div class="step-number">4</div>
                    <h4>Test, launch and hand over</h4>
                    <p>Test the main tasks before launch, including forms, links, mobile layouts and agreed integrations. We deploy the website and hand over the custom code, designs and documentation created for your project. Agree who will publish updates, handle backups and oversee maintenance after launch.</p>
                </div>
            </div>
            <div class="mt-3rem">
                <h3 class="mb-1rem">Who this is for</h3>
                <p class="text-secondary">Web development suits teams that need a site staff can update, an online store or an application for a specific business workflow. If your website also delivers courses, explore <a href="<?php echo e(base_url('services/moodle-all-development.php')); ?>" style="text-decoration:underline;">Moodle LMS development</a>. For training across multiple organizations, see how <a href="<?php echo e(base_url('services/iomad-multi-tenant-lms.php')); ?>" style="text-decoration:underline;">IOMAD multi-tenant LMS</a> handles separate learner groups, course allocation and reporting within one platform.</p>
            </div>
        </div>
    </section>

<!-- FAQ -->
<section class="content-section">
    <div class="container" style="max-width:900px;">
        <h2 style="text-align:center;">Frequently asked questions</h2>
        <?php echo render_faq($webFaqs); ?>
    </div>
</section>

    <!-- CTA Section -->
    <section class="content-section">
        <div class="container">
            <div class="cta-section anim-fade-up cta-narrow" data-aos="fade-up">
                <h2 class="cta-title">Ready to Build Your <span class="cta-highlight">Web Solution</span>?</h2>
                <p class="cta-text">Let's discuss how our web development services can help your business grow and succeed online.</p>
                <div style="display:flex; gap:1rem; justify-content:center; flex-wrap:wrap;">
                    <a href="<?php echo base_url('contact.php'); ?>" class="btn cta-btn">
                        <i class="fas fa-rocket" aria-hidden="true"></i> Get Free Consultation
                    </a>
                    <a href="<?php echo base_url('what-we-do.php'); ?>" class="btn btn-outline btn-lg">Explore More Services</a>
                </div>
            </div>
        </div>
    </section>

<?php
require_once '../includes/footer.php';
?>
