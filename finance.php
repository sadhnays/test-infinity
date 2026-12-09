<?php
$pageTitle = "Financial Services IT Solutions | Infinity SoftHub";
$pageDescription = "Financial services software: banking and fintech apps, payment integrations, compliance training LMS and secure, scalable platforms for regulated teams.";
$pageKeywords = "financial IT, banking software, fintech, payment processing, regulatory compliance, financial analytics";
$activePage = 'industries';
$seoServiceName = 'Financial Services IT Solutions';

require_once 'includes/header.php';
?>

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="container">
            <div class="anim-fade-up" data-aos="fade-up">
                <div class="badge badge-primary badge-mb">
                    <i class="fas fa-university" aria-hidden="true"></i> Finance
                </div>
                <h1>Specialized <span class="gradient-text">Financial Services IT Solutions</span></h1>
                <p class="hero-subtitle">We deliver secure, compliant, and innovative technology solutions for banks, financial institutions, and fintech companies.</p>
                <div class="mt-2rem">
                    <a href="<?php echo base_url('contact.php'); ?>" class="btn btn-primary btn-lg">
                        Get Free Consultation <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a href="#services" class="btn btn-outline btn-lg">Our Financial Services</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Industry Overview -->
    <section class="content-section">
        <div class="container">
            <div class="content-grid-2 mt-3rem" style="align-items:center;">
                <div class="anim-fade-right" data-aos="fade-right">
                    <div class="badge badge-primary badge-mb-sm">
                        <i class="fas fa-university" aria-hidden="true"></i> Financial Expertise
                    </div>
                    <h2 class="h2-mb">Transforming Financial Services Through <span class="gradient-text">Technology Innovation</span></h2>
                    <p class="text-secondary mb-1rem">We understand the unique challenges of the financial industry - from regulatory compliance to digital transformation. Our solutions help financial institutions improve efficiency, enhance security, and deliver better customer experiences.</p>
                    <p class="text-secondary mb-1-5rem">With deep expertise in financial technology, we deliver secure, scalable solutions that meet stringent regulatory requirements while enabling innovation and growth.</p>
                    <ul class="check-list">
                        <li><span class="li-icon">✓</span><span class="li-text"><strong>Banking & Core Systems</strong> - Modernizing legacy banking infrastructure</span></li>
                        <li><span class="li-icon">✓</span><span class="li-text"><strong>Fintech Applications</strong> - Innovative payment and lending solutions</span></li>
                        <li><span class="li-icon">✓</span><span class="li-text"><strong>Payment Processing</strong> - Secure, PCI-compliant payment gateways</span></li>
                        <li><span class="li-icon">✓</span><span class="li-text"><strong>Regulatory Compliance</strong> - Meeting Basel, KYC, AML, and GDPR requirements</span></li>
                    </ul>
                    <a href="<?php echo base_url('contact.php'); ?>" class="btn btn-primary mt-2rem">
                        <i class="fas fa-handshake" aria-hidden="true"></i> Get Free Consultation
                    </a>
                </div>
                <div class="anim-fade-left" data-aos="fade-left">
                    <div style="position:relative;">
                        <img width="1200" height="800" src="<?php echo asset('images/Industries-We-Serve/Finance.webp'); ?>" alt="Compliance training LMS and software for banks and financial services" class="img-rounded" loading="lazy" onerror="this.onerror=null; this.removeAttribute('srcset'); this.src='https://via.placeholder.com/600x400/0066ff/ffffff?text=Financial+IT'" srcset="<?php echo asset('images/Industries-We-Serve/Finance-480w.webp'); ?> 480w, <?php echo asset('images/Industries-We-Serve/Finance-768w.webp'); ?> 768w, <?php echo asset('images/Industries-We-Serve/Finance.webp'); ?> 1200w" sizes="auto, (max-width: 768px) calc(100vw - 40px), (max-width: 1200px) calc(50vw - 44px), 556px">
                        <div class="exp-number-badge">
                            <div class="exp-number">150+</div>
                            <div class="exp-label">Financial Projects</div>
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
                <div class="section-tag">Our Financial Services</div>
                <h2>Financial <span class="gradient-text">IT Solutions</span></h2>
                <p class="lead">Comprehensive technology solutions tailored for the financial services industry.</p>
            </div>
            <div class="grid grid-3 stagger mt-3rem">
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-building" aria-hidden="true"></i>
                    </div>
                    <h4>Banking & Core Systems</h4>
                    <p>Modernizing legacy banking infrastructure with digital core banking platforms, loan management systems, and treasury management solutions.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt" aria-hidden="true"></i>
                    </div>
                    <h4>Digital Banking & Fintech</h4>
                    <p>Mobile banking apps, digital wallets, peer-to-peer payment platforms, and innovative fintech solutions for the next generation of financial services.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-credit-card" aria-hidden="true"></i>
                    </div>
                    <h4>Payment Processing & Gateway</h4>
                    <p>Secure, PCI-DSS compliant payment processing systems, payment gateways, and fraud detection solutions for seamless transactions.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt" aria-hidden="true"></i>
                    </div>
                    <h4>Regulatory & Risk Management</h4>
                    <p>Regulatory technology (RegTech) solutions for KYC/AML compliance, risk management, reporting, and regulatory change management.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-chart-bar" aria-hidden="true"></i>
                    </div>
                    <h4>Financial Analytics & Reporting</h4>
                    <p>Business intelligence, regulatory reporting, and analytics solutions for data-driven decision making and performance optimization.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-user-tie" aria-hidden="true"></i>
                    </div>
                    <h4>Wealth & Investment Management</h4>
                    <p>Portfolio management systems, trading platforms, and customer relationship management (CRM) solutions for wealth management firms.</p>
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
                <h2>Technologies We <span class="gradient-text">Use for Financial Services</span></h2>
                <p class="lead">We leverage financial-specific technologies and standards to build secure, compliant, and scalable solutions.</p>
            </div>
            <div class="grid grid-4 stagger mt-3rem">
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-university" aria-hidden="true"></i>
                    </div>
                    <h4>Financial Standards</h4>
                    <p>ISO 20022, SEPA, SWIFT, FIX Protocol, and other financial messaging standards for interoperability.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt" aria-hidden="true"></i>
                    </div>
                    <h4>Security & Compliance</h4>
                    <p>PCI-DSS, SOC 2, ISO 27001, and encryption solutions to ensure data protection and regulatory compliance.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt" aria-hidden="true"></i>
                    </div>
                    <h4>Mobile & Digital Payments</h4>
                    <p>Mobile wallet technologies, NFC payments, QR code payments, and real-time payment systems.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-brain" aria-hidden="true"></i>
                    </div>
                    <h4>AI/ML in Finance</h4>
                    <p>Artificial intelligence for fraud detection, credit scoring, algorithmic trading, and personalized financial advice.</p>
                </div>
            </div>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- Process Section -->
    <section id="process" class="content-section bg-alt">
        <div class="container">
            <div class="section-header anim-fade-up" data-aos="fade-up">
                <div class="section-tag">Our Process</div>
                <h2>Financial <span class="gradient-text">Solution Process</span></h2>
                <p class="lead">A structured approach to delivering financial-specific solutions.</p>
            </div>
            <div class="grid grid-4 stagger mt-3rem">
                <div class="process-step" data-aos="zoom-in">
                    <div class="step-number">1</div>
                    <h4>Discovery & Compliance</h4>
                    <p>Understanding financial workflows, regulatory requirements, and stakeholder needs while ensuring compliance from the start.</p>
                </div>
                <div class="process-step" data-aos="zoom-in">
                    <div class="step-number">2</div>
                    <h4>Design & Architecture</h4>
                    <p>Creating secure, scalable architectures that integrate with existing financial systems and support future growth.</p>
                </div>
                <div class="process-step" data-aos="zoom-in">
                    <div class="step-number">3</div>
                    <h4>Development & Testing</h4>
                    <p>Agile development with rigorous testing, including security assessments, performance testing, and regulatory validation.</p>
                </div>
                <div class="process-step" data-aos="zoom-in">
                    <div class="step-number">4</div>
                    <h4>Deployment & Training</h4>
                    <p>Phased deployment with comprehensive training for financial staff, plus ongoing support and maintenance.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="content-section">
        <div class="container">
            <div class="cta-section anim-fade-up cta-narrow" data-aos="fade-up">
                <h2 class="cta-title">Ready to Transform Your <span class="cta-highlight">Financial Institution</span>?</h2>
                <p class="cta-text">Let's discuss how our financial services IT solutions can improve efficiency, enhance security, and drive innovation.</p>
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
require_once 'includes/footer.php';
?>