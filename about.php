<?php
// about.php
$pageTitle = "About Infinity SoftHub | Moodle LMS & Software Engineering";
$pageDescription = "Meet the Faridabad team behind Infinity SoftHub Technologies. Explore our custom Moodle platforms, coding labs, learning assistants and software projects.";
$pageKeywords = "about Infinity SoftHub, Moodle specialist, LMS development, custom Moodle plugins, SQL coding playgrounds, Python coding labs, full-stack software development";
$activePage = 'about';
$pageType = 'AboutPage';
$pageModified = '2026-10-17';

require_once 'includes/header.php';
?>

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="hero-grid"></div>
        <div class="hero-scan-line"></div>
        <div class="hero-particles"></div>
        <div class="container">
            <div class="anim-fade-up" data-aos="fade-up">
                <div class="badge badge-primary badge-mb">
                    <i class="fas fa-info-circle" aria-hidden="true"></i> About Infinity SoftHub Technologies
                </div>
                <h1>Connecting Innovation with <span class="gradient-text">Custom LMS & Tech</span></h1>
                <p>We build interactive Moodle™ LMS platforms, customized learning tools, AI features, and full-stack software applications.</p>
            </div>
        </div>
    </section>

    <!-- About Story Section -->
    <section class="content-section">
        <div class="container">
            <div class="content-grid-2 anim-fade-right" data-aos="fade-right">
                <div class="anim-fade-right" data-aos="fade-right">
                    <div class="badge badge-primary badge-mb-sm">
                        <i class="fas fa-clock-rotate-left" aria-hidden="true"></i> Our Story
                    </div>
                    <h2 class="h2-mb">A Legacy of <span class="gradient-text">E-Learning & Tech</span></h2>
                    <p>Established with a vision to deliver premium LMS customization and software engineering, Infinity SoftHub Technologies has evolved into a trusted global IT partner. Led by our founder, a Moodle™ Specialist and Full-Stack Developer with 7+ years of experience, we specialize in building custom, high-performance e-learning ecosystems.</p>
                    <p>Over the years, we have scaled our capabilities to build interactive LMS tools such as browser-based SQL/Python coding labs, RAG-based AI study assistants, custom Moodle™ plugins, and student reporting dashboards. We deliver this work remotely for clients in several countries.</p>
                    <p>Today, we empower universities, corporate training organizations, schools, and businesses by designing reliable learning platforms and software products, built and tested on staging, documented, and handed over with full code ownership.</p>
                    <div class="mt-2rem">
                        <a href="<?php echo base_url('contact.php'); ?>" class="btn btn-primary">
                            <i class="fas fa-handshake" aria-hidden="true"></i> Collaborate With Us
                        </a>
                    </div>
                </div>
                <div class="anim-fade-left" data-aos="fade-left">
                    <div class="img-wrapper">
                        <img width="800" height="800" src="<?php echo asset('images/about/about_team_collaboration.webp'); ?>" alt="Software team collaborating around an interactive table" class="img-rounded" loading="lazy" srcset="<?php echo asset('images/about/about_team_collaboration-480w.webp'); ?> 480w, <?php echo asset('images/about/about_team_collaboration-768w.webp'); ?> 768w, <?php echo asset('images/about/about_team_collaboration.webp'); ?> 800w" sizes="auto, (max-width: 768px) calc(100vw - 40px), (max-width: 1200px) calc(50vw - 44px), 556px">
                        <div class="experience-badge glassmorphic">
                            <div class="exp-number">15+</div>
                            <div class="exp-label">Years IT Expertise</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="content-section bg-alt">
        <div class="container">
            <div class="grid grid-4 stagger">
                <div class="stats-card" data-aos="zoom-in">
                    <i class="fas fa-cubes stats-card-icon"></i>
                    <div class="stats-number">2019</div>
                    <div class="stats-label">Working with Moodle since</div>
                </div>
                <div class="stats-card" data-aos="zoom-in">
                    <i class="fas fa-users-gear stats-card-icon"></i>
                    <div class="stats-number">24h</div>
                    <div class="stats-label">Reply to every enquiry</div>
                </div>
                <div class="stats-card" data-aos="zoom-in">
                    <i class="fas fa-circle-check stats-card-icon" style="color: var(--accent-green);"></i>
                    <div class="stats-number stats-green">You</div>
                    <div class="stats-label">Own all custom code</div>
                </div>
                <div class="stats-card" data-aos="zoom-in">
                    <i class="fas fa-globe stats-card-icon" style="color: var(--accent-cyan);"></i>
                    <div class="stats-number stats-cyan">15+</div>
                    <div class="stats-label">Countries Served Globally</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Expertise Section -->
    <section class="content-section">
        <div class="container">
            <div class="section-header anim-fade-up" data-aos="fade-up">
                <div class="section-tag">Our Competencies</div>
                <h2>Custom Software & LMS <span class="gradient-text">Specialists</span></h2>
                <p class="lead">We deliver scalable architectures, custom modules, and high-performance server logic tailored to your exact requirements.</p>
            </div>
            <div class="content-grid-2 mt-3rem">
                <div class="anim-fade-right" data-aos="fade-right">
                    <div class="img-wrapper">
                        <img width="1024" height="1024" src="<?php echo asset('images/about/about_developers_team.webp'); ?>" alt="Software developers working at their monitors" class="img-rounded" loading="lazy" srcset="<?php echo asset('images/about/about_developers_team-480w.webp'); ?> 480w, <?php echo asset('images/about/about_developers_team-768w.webp'); ?> 768w, <?php echo asset('images/about/about_developers_team.webp'); ?> 1024w" sizes="auto, (max-width: 768px) calc(100vw - 40px), (max-width: 1200px) calc(50vw - 44px), 556px">
                    </div>
                </div>
                <div class="anim-fade-left" data-aos="fade-left">
                    <h3 class="h3-mb">Why Partners <span class="gradient-text">Trust Us</span></h3>
                    <ul class="premium-check-list">
                        <li><i class="fas fa-circle-check"></i><span><strong>Moodle Experience Since 2019</strong> - Founder-led, hands-on LMS development.</span></li>
                        <li><i class="fas fa-circle-check"></i><span><strong>Custom Application Development</strong> - Tailored web, desktop, and mobile products.</span></li>
                        <li><i class="fas fa-circle-check"></i><span><strong>Custom LMS & Extension Design</strong> - Rich plugin creation and specialized platforms.</span></li>
                        <li><i class="fas fa-circle-check"></i><span><strong>Cloud Infrastructure & DevOps</strong> - Highly available, auto-scaling setups on AWS and Azure.</span></li>
                        <li><i class="fas fa-circle-check"></i><span><strong>Enterprise Integrations</strong> - Connecting database operations directly to SAP and Salesforce APIs.</span></li>
                        <li><i class="fas fa-circle-check"></i><span><strong>Intelligent Automation</strong> - Introducing analytics formulas and workflow schedulers.</span></li>
                        <li><i class="fas fa-circle-check"></i><span><strong>Database Management</strong> - Handling seamless upgrades, security audits, and backups.</span></li>
                        <li><i class="fas fa-circle-check"></i><span><strong>Scalable Engineering</strong> - Architectures built to support over 100,000 active concurrent users.</span></li>
                    </ul>
                    <div class="mt-2rem">
                        <a href="<?php echo base_url('what-we-do.php'); ?>" class="btn btn-outline">
                            <i class="fas fa-rocket" aria-hidden="true"></i> View Our Services
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- AI + Smart Automation -->
    <section class="content-section bg-alt">
        <div class="container">
            <div class="section-header anim-fade-up" data-aos="fade-up">
                <div class="section-tag">Innovation</div>
                <h2>Intelligent AI & Cloud <span class="gradient-text">Solutions</span></h2>
                <p class="lead">We shape modern digital workflows by combining scalable application code with intelligent AI processing elements.</p>
            </div>
            <div class="grid grid-3 stagger mt-3rem">
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-robot" aria-hidden="true"></i>
                    </div>
                    <h4>Intelligent Workflows</h4>
                    <p>Dynamic recommendation engines and algorithms that optimize daily operating paths for team members.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line" aria-hidden="true"></i>
                    </div>
                    <h4>Predictive Analytics</h4>
                    <p>Identify critical patterns early using machine learning models built to compute database trends.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-language" aria-hidden="true"></i>
                    </div>
                    <h4>Natural Language Processing</h4>
                    <p>Automated text categorization, chat interfaces, content taggers, and intelligent forum scanners.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-brain" aria-hidden="true"></i>
                    </div>
                    <h4>Smart Platforms</h4>
                    <p>Automated assessment generators, digital grading tools, and real-time database validation rules.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-microphone" aria-hidden="true"></i>
                    </div>
                    <h4>Voice & Media Tools</h4>
                    <p>Speech parsing, audio-to-text converters, and audio transcription services integrated directly.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt" aria-hidden="true"></i>
                    </div>
                    <h4>Smart Cyber Safeguards</h4>
                    <p>Machine learning analytics monitors that identify network activity threats and database abnormalities.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Projects -->
    <section class="content-section">
        <div class="container">
            <div class="section-header anim-fade-up" data-aos="fade-up">
                <div class="section-tag">Case Studies</div>
                <h2>Featured Enterprise <span class="gradient-text">Deliveries</span></h2>
                <p class="lead">A closer look at some of our custom software solutions and system migrations.</p>
            </div>
            <div class="grid grid-2 mt-3rem">
                <!-- Project 1 -->
                <div class="card" data-aos="fade-up">
                    <div class="card-img-wrapper">
                        <img width="1024" height="1024" src="<?php echo asset('images/about/about_university_lms.webp'); ?>" alt="University learning dashboard displayed on a laptop" class="card-img" loading="lazy" srcset="<?php echo asset('images/about/about_university_lms-480w.webp'); ?> 480w, <?php echo asset('images/about/about_university_lms-768w.webp'); ?> 768w, <?php echo asset('images/about/about_university_lms.webp'); ?> 1024w" sizes="auto, (max-width: 768px) calc(100vw - 40px), (max-width: 1200px) calc(50vw - 44px), 556px">
                        <div class="card-overlay"></div>
                    </div>
                    <div class="card-body">
                        <div class="badge badge-primary mb-1rem">Education</div>
                        <h4>Scalable E-Learning Platform Transformation</h4>
                        <p>A complete platform overhaul for an academic institution. Implemented secure plugin modules, custom theme styling, and cloud database indexing.</p>
                        <div class="mt-1-5rem">
                            <span class="check-item"><i class="fas fa-circle-check" aria-hidden="true"></i> Custom Plugins</span>
                            <span class="check-item ml-1rem"><i class="fas fa-circle-check" aria-hidden="true"></i> Custom Theme</span>
                        </div>
                    </div>
                </div>
                <!-- Project 2 -->
                <div class="card" data-aos="fade-up">
                    <div class="card-img-wrapper">
                        <img width="1024" height="1024" src="<?php echo asset('images/about/about_enterprise_training.webp'); ?>" alt="Employee training dashboard displayed on a tablet" class="card-img" loading="lazy" srcset="<?php echo asset('images/about/about_enterprise_training-480w.webp'); ?> 480w, <?php echo asset('images/about/about_enterprise_training-768w.webp'); ?> 768w, <?php echo asset('images/about/about_enterprise_training.webp'); ?> 1024w" sizes="auto, (max-width: 768px) calc(100vw - 40px), (max-width: 1200px) calc(50vw - 44px), 556px">
                        <div class="card-overlay"></div>
                    </div>
                    <div class="card-body">
                        <div class="badge badge-success mb-1rem">Corporate</div>
                        <h4>Enterprise Performance Portal</h4>
                        <p>Developed a secure database portal for a large organization. Integrated with CRM platforms and custom ERP tools.</p>
                        <div class="mt-1-5rem">
                            <span class="check-item"><i class="fas fa-circle-check" aria-hidden="true"></i> CRM Integration</span>
                            <span class="check-item ml-1rem"><i class="fas fa-circle-check" aria-hidden="true"></i> ERP Integration</span>
                        </div>
                    </div>
                </div>
                <!-- Project 3 -->
                <div class="card" data-aos="fade-up">
                    <div class="card-img-wrapper">
                        <img width="1024" height="1024" src="<?php echo asset('images/about/about_medical_training.webp'); ?>" alt="Medical professional using a tablet for training" class="card-img" loading="lazy" srcset="<?php echo asset('images/about/about_medical_training-480w.webp'); ?> 480w, <?php echo asset('images/about/about_medical_training-768w.webp'); ?> 768w, <?php echo asset('images/about/about_medical_training.webp'); ?> 1024w" sizes="auto, (max-width: 768px) calc(100vw - 40px), (max-width: 1200px) calc(50vw - 44px), 556px">
                        <div class="card-overlay"></div>
                    </div>
                    <div class="card-body">
                        <div class="badge badge-primary mb-1rem">Healthcare</div>
                        <h4>Medical Knowledge Base LMS</h4>
                        <p>Built a customized web platform for clinical certification, professional CME metrics tracker, and compliance verification modules.</p>
                        <div class="mt-1-5rem">
                            <span class="check-item"><i class="fas fa-circle-check" aria-hidden="true"></i> CME Tracking</span>
                            <span class="check-item ml-1rem"><i class="fas fa-circle-check" aria-hidden="true"></i> Compliance Modules</span>
                        </div>
                    </div>
                </div>
                <!-- Project 4 -->
                <div class="card" data-aos="fade-up">
                    <div class="card-img-wrapper">
                        <img width="1024" height="1024" src="<?php echo asset('images/about/about_product_training.webp'); ?>" alt="Product training dashboard displayed on a monitor" class="card-img" loading="lazy" srcset="<?php echo asset('images/about/about_product_training-480w.webp'); ?> 480w, <?php echo asset('images/about/about_product_training-768w.webp'); ?> 768w, <?php echo asset('images/about/about_product_training.webp'); ?> 1024w" sizes="auto, (max-width: 768px) calc(100vw - 40px), (max-width: 1200px) calc(50vw - 44px), 556px">
                        <div class="card-overlay"></div>
                    </div>
                    <div class="card-body">
                        <div class="badge badge-success mb-1rem">E-commerce</div>
                        <h4>Interactive Service & Onboarding System</h4>
                        <p>Engineered a custom service and onboarding workspace featuring interactive content widgets, quizzes, and automated certificate issuance.</p>
                        <div class="mt-1-5rem">
                            <span class="check-item"><i class="fas fa-circle-check" aria-hidden="true"></i> Interactive Quizzes</span>
                            <span class="check-item ml-1rem"><i class="fas fa-circle-check" aria-hidden="true"></i> Auto Certificates</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer CTA -->
    <section class="content-section bg-alt">
        <div class="container">
            <div class="cta-section anim-fade-up cta-narrow premium-cta about-consultation" data-aos="fade-up">
                <h2 class="cta-title">Ready to Design Your <span class="cta-highlight">Enterprise Platform?</span></h2>
                <p class="cta-text">Let's discuss how our consulting expertise, custom software development, and AI tools can transform your business.</p>
                <a href="<?php echo base_url('contact.php'); ?>" class="btn cta-btn">
                    <i class="fas fa-rocket" aria-hidden="true"></i> Get Free Tech Consultation
                </a>
            </div>
        </div>
    </section>

<?php
require_once 'includes/footer.php';
?>
