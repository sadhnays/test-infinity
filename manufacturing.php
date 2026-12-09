<?php
$pageTitle = "Manufacturing IT Solutions | Infinity SoftHub";
$pageDescription = "Explore manufacturing software for smart factories, IoT integration, supply chain software, quality control and learning platforms for workforce training.";
$pageKeywords = "manufacturing IT, Industry 4.0, smart factory, IoT, supply chain, quality control";
$activePage = 'industries';
$seoServiceName = 'Manufacturing IT Solutions';

require_once 'includes/header.php';
?>

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="container">
            <div class="anim-fade-up" data-aos="fade-up">
                <div class="badge badge-primary badge-mb">
                    <i class="fas fa-industry" aria-hidden="true"></i> Manufacturing
                </div>
                <h1>Specialized <span class="gradient-text">Manufacturing IT Solutions</span></h1>
                <p class="hero-subtitle">We deliver innovative technology solutions for manufacturing companies to implement Industry 4.0, optimize production, and improve quality through smart factory technologies.</p>
                <div class="mt-2rem">
                    <a href="<?php echo base_url('contact.php'); ?>" class="btn btn-primary btn-lg">
                        Get Free Consultation <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a href="#services" class="btn btn-outline btn-lg">Our Manufacturing Services</a>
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
                        <i class="fas fa-cogs" aria-hidden="true"></i> Manufacturing Expertise
                    </div>
                    <h2 class="h2-mb">Transforming Manufacturing Through <span class="gradient-text">Technology Innovation</span></h2>
                    <p class="text-secondary mb-1rem">We understand the unique challenges of the manufacturing industry - from production efficiency to quality control. Our solutions help manufacturers implement Industry 4.0, reduce downtime, and improve overall equipment effectiveness through smart technologies.</p>
                    <p class="text-secondary mb-1-5rem">With deep expertise in manufacturing technology, we deliver scalable solutions that connect machines, optimize processes, and provide real-time insights for data-driven manufacturing decisions.</p>
                    <ul class="check-list">
                        <li><span class="li-icon">✓</span><span class="li-text"><strong>Smart Factory Solutions</strong> - IoT-enabled monitoring and automation systems</span></li>
                        <li><span class="li-icon">✓</span><span class="li-text"><strong>Manufacturing Execution Systems</strong> - Real-time production tracking and scheduling</span></li>
                        <li><span class="li-icon">✓</span><span class="li-text"><strong>Supply Chain Integration</strong> - End-to-end visibility and coordination</span></li>
                        <li><span class="li-icon">✓</span><span class="li-text"><strong>Quality Management Systems</strong> - Automated inspection and statistical process control</span></li>
                    </ul>
                    <a href="<?php echo base_url('contact.php'); ?>" class="btn btn-primary mt-2rem">
                        <i class="fas fa-handshake" aria-hidden="true"></i> Get Free Consultation
                    </a>
                </div>
                <div class="anim-fade-left" data-aos="fade-left">
                    <div style="position:relative;">
                        <img width="1200" height="800" src="<?php echo asset('images/Industries-We-Serve/Manufacturing.webp'); ?>" alt="Manufacturing workforce training LMS and factory software" class="img-rounded" loading="lazy" onerror="this.onerror=null; this.removeAttribute('srcset'); this.src='https://via.placeholder.com/600x400/8b5cf6/ffffff?text=Manufacturing+IT'" srcset="<?php echo asset('images/Industries-We-Serve/Manufacturing-480w.webp'); ?> 480w, <?php echo asset('images/Industries-We-Serve/Manufacturing-768w.webp'); ?> 768w, <?php echo asset('images/Industries-We-Serve/Manufacturing.webp'); ?> 1200w" sizes="auto, (max-width: 768px) calc(100vw - 40px), (max-width: 1200px) calc(50vw - 44px), 556px">
                        <div class="exp-number-badge">
                            <div class="exp-number">120+</div>
                            <div class="exp-label">Manufacturing Projects</div>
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
                <div class="section-tag">Our Manufacturing Services</div>
                <h2>Manufacturing <span class="gradient-text">IT Solutions</span></h2>
                <p class="lead">Comprehensive technology solutions tailored for the manufacturing industry.</p>
            </div>
            <div class="grid grid-3 stagger mt-3rem">
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-microchip" aria-hidden="true"></i>
                    </div>
                    <h4>IoT & Smart Sensors</h4>
                    <p>Connected machines, predictive maintenance systems, and real-time monitoring for equipment health and performance optimization.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-exchange-alt" aria-hidden="true"></i>
                    </div>
                    <h4>Supply Chain Management</h4>
                    <p>Integrated supply chain visibility, inventory optimization, vendor management, and demand planning systems.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-cogs" aria-hidden="true"></i>
                    </div>
                    <h4>Manufacting Execution Systems</h4>
                    <p>Production scheduling, work order management, shop floor control, and real-time production tracking systems.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt" aria-hidden="true"></i>
                    </div>
                    <h4>Mobile & Worker Applications</h4>
                    <p>Shop floor mobile apps, digital work instructions, augmented reality for maintenance, and worker safety solutions.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt" aria-hidden="true"></i>
                    </div>
                    <h4>Quality & Compliance</h4>
                    <p>Automated quality inspection, SPC systems, traceability solutions, and compliance with manufacturing standards (ISO, FDA, etc.).</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line" aria-hidden="true"></i>
                    </div>
                    <h4>Manufacturing Analytics</h4>
                    <p>Production analytics, OEE tracking, predictive maintenance, and continuous improvement dashboards for data-driven decisions.</p>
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
                <h2>Technologies We <span class="gradient-text">Use for Manufacturing</span></h2>
                <p class="lead">We leverage manufacturing-specific technologies and standards to build connected, efficient, and intelligent manufacturing solutions.</p>
            </div>
            <div class="grid grid-4 stagger mt-3rem">
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-industry" aria-hidden="true"></i>
                    </div>
                    <h4>Industrial Standards</h4>
                    <p>OPC UA, MQTT, Modbus, and other industrial communication protocols for machine connectivity.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt" aria-hidden="true"></i>
                    </div>
                    <h4>Security & Compliance</h4>
                    <p>Industrial cybersecurity, data protection, and compliance with manufacturing regulations and standards.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt" aria-hidden="true"></i>
                    </div>
                    <h4>Mobile & IIoT</h4>
                    <p>Industrial mobile applications, IIoT platforms, and edge computing solutions for factory floor connectivity.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-brain" aria-hidden="true"></i>
                    </div>
                    <h4>AI/ML in Manufacturing</h4>
                    <p>Artificial intelligence for predictive maintenance, quality prediction, process optimization, and digital twin simulations.</p>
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
                <h2>Manufacturing <span class="gradient-text">Solution Process</span></h2>
                <p class="lead">A structured approach to delivering manufacturing-specific solutions.</p>
            </div>
            <div class="grid grid-4 stagger mt-3rem">
                <div class="process-step" data-aos="zoom-in">
                    <div class="step-number">1</div>
                    <h4>Discovery & Assessment</h4>
                    <p>Understanding manufacturing processes, equipment layouts, and production goals while identifying improvement opportunities.</p>
                </div>
                <div class="process-step" data-aos="zoom-in">
                    <div class="step-number">2</div>
                    <h4>Design & Architecture</h4>
                    <p>Creating scalable architectures that integrate with existing manufacturing systems and support real-time operations.</p>
                </div>
                <div class="process-step" data-aos="zoom-in">
                    <div class="step-number">3</div>
                    <h4>Development & Testing</h4>
                    <p>Agile development with rigorous testing, including factory acceptance testing, cybersecurity assessments, and integration validation.</p>
                </div>
                <div class="process-step" data-aos="zoom-in">
                    <div class="step-number">4</div>
                    <h4>Deployment & Training</h4>
                    <p>Phased deployment with comprehensive training for operators, maintenance staff, and management, plus ongoing support.</p>
                </div>
            </div>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- CTA Section -->
    <section class="content-section">
        <div class="container">
            <div class="cta-section anim-fade-up cta-narrow" data-aos="fade-up">
                <h2 class="cta-title">Ready to Transform Your <span class="cta-highlight">Manufacturing Operations</span>?</h2>
                <p class="cta-text">Let's discuss how our manufacturing IT solutions can improve efficiency, reduce downtime, and enhance quality through smart factory technologies.</p>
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