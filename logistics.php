<?php
$pageTitle = "Logistics IT Solutions | Infinity SoftHub";
$pageDescription = "Logistics software and training solutions: supply chain dashboards, transport and warehouse apps, tracking systems and driver/staff training LMS platforms.";
$pageKeywords = "logistics IT, supply chain, transportation, warehouse management, tracking systems, logistics software";
$activePage = 'industries';
$seoServiceName = 'Logistics IT Solutions';

require_once 'includes/header.php';
?>

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="container">
            <div class="anim-fade-up" data-aos="fade-up">
                <div class="badge badge-primary badge-mb">
                    <i class="fas fa-shipping-fast" aria-hidden="true"></i> Logistics
                </div>
                <h1>Specialized <span class="gradient-text">Logistics IT Solutions</span></h1>
                <p class="hero-subtitle">We deliver innovative technology solutions for logistics companies, supply chain operators, and transportation businesses to optimize operations and improve visibility.</p>
                <div class="mt-2rem">
                    <a href="<?php echo base_url('contact.php'); ?>" class="btn btn-primary btn-lg">
                        Get Free Consultation <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a href="#services" class="btn btn-outline btn-lg">Our Logistics Services</a>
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
                        <i class="fas fa-truck-loading" aria-hidden="true"></i> Logistics Expertise
                    </div>
                    <h2 class="h2-mb">Transforming Logistics Through <span class="gradient-text">Technology Innovation</span></h2>
                    <p class="text-secondary mb-1rem">We understand the unique challenges of the logistics industry - from real-time tracking to inventory optimization. Our solutions help logistics companies improve efficiency, reduce costs, and enhance customer satisfaction through better visibility and automation.</p>
                    <p class="text-secondary mb-1-5rem">With deep expertise in logistics technology, we deliver scalable solutions that optimize supply chains, improve last-mile delivery, and provide real-time visibility across the entire logistics network.</p>
                    <ul class="check-list">
                        <li><span class="li-icon">✓</span><span class="li-text"><strong>Supply Chain Management</strong> - End-to-end supply chain visibility and optimization</span></li>
                        <li><span class="li-icon">✓</span><span class="li-text"><strong>Transportation Management</strong> - Fleet management and route optimization systems</span></li>
                        <li><span class="li-icon">✓</span><span class="li-text"><strong>Warehouse Automation</strong> - Smart warehouse and inventory management solutions</span></li>
                        <li><span class="li-icon">✓</span><span class="li-text"><strong>Real-Time Tracking</strong> - GPS tracking and shipment visibility solutions</span></li>
                    </ul>
                    <a href="<?php echo base_url('contact.php'); ?>" class="btn btn-primary mt-2rem">
                        <i class="fas fa-handshake" aria-hidden="true"></i> Get Free Consultation
                    </a>
                </div>
                <div class="anim-fade-left" data-aos="fade-left">
                    <div style="position:relative;">
                        <img width="1200" height="960" src="<?php echo asset('images/Industries-We-Serve/Logistics.webp'); ?>" alt="Logistics software and driver training LMS" class="img-rounded" loading="lazy" onerror="this.onerror=null; this.removeAttribute('srcset'); this.src='https://via.placeholder.com/600x400/0066ff/ffffff?text=Logistics+IT'" srcset="<?php echo asset('images/Industries-We-Serve/Logistics-480w.webp'); ?> 480w, <?php echo asset('images/Industries-We-Serve/Logistics-768w.webp'); ?> 768w, <?php echo asset('images/Industries-We-Serve/Logistics.webp'); ?> 1200w" sizes="auto, (max-width: 768px) calc(100vw - 40px), (max-width: 1200px) calc(50vw - 44px), 556px">
                        <div class="exp-number-badge">
                            <div class="exp-number">75+</div>
                            <div class="exp-label">Logistics Projects</div>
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
                <div class="section-tag">Our Logistics Services</div>
                <h2>Logistics <span class="gradient-text">IT Solutions</span></h2>
                <p class="lead">Comprehensive technology solutions tailored for the logistics industry.</p>
            </div>
            <div class="grid grid-3 stagger mt-3rem">
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-shipping-fast" aria-hidden="true"></i>
                    </div>
                    <h4>Supply Chain Management</h4>
                    <p>End-to-end supply chain visibility, demand forecasting, inventory optimization, and supplier collaboration platforms.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-truck" aria-hidden="true"></i>
                    </div>
                    <h4>Transportation Management</h4>
                    <p>Fleet management, route optimization, load planning, and carrier management systems for efficient transportation operations.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-warehouse" aria-hidden="true"></i>
                    </div>
                    <h4>Warehouse & Inventory Management</h4>
                    <p>Warehouse management systems, inventory tracking, automated storage/retrieval, and yard management solutions.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt" aria-hidden="true"></i>
                    </div>
                    <h4>Last-Mile Delivery</h4>
                    <p>Delivery management software, proof of delivery, customer notifications, and route optimization for final delivery operations.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt" aria-hidden="true"></i>
                    </div>
                    <h4>Data Security & Compliance</h4>
                    <p>Data protection solutions ensuring secure handling of shipment data, compliance with transportation regulations, and cybersecurity for logistics operations.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line" aria-hidden="true"></i>
                    </div>
                    <h4>Logistics Analytics</h4>
                    <p>Supply chain analytics, transportation analytics, and predictive analytics for data-driven decision making in logistics operations.</p>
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
                <h2>Technologies We <span class="gradient-text">Use for Logistics</span></h2>
                <p class="lead">We leverage logistics-specific technologies and standards to build efficient, visible, and automated logistics solutions.</p>
            </div>
            <div class="grid grid-4 stagger mt-3rem">
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-truck-loading" aria-hidden="true"></i>
                    </div>
                    <h4>Logistics Standards</h4>
                    <p>EDI, XML, API integrations, and GS1 standards for seamless data exchange across logistics networks.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt" aria-hidden="true"></i>
                    </div>
                    <h4>Security & Compliance</h4>
                    <p>Cybersecurity solutions, data encryption, and compliance with transportation and logistics regulations.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-satellite" aria-hidden="true"></i>
                    </div>
                    <h4>IoT & Tracking</h4>
                    <p>GPS tracking, RFID systems, IoT sensors, and telematics for real-time asset tracking and monitoring.</p>
                </div>
                <div class="feature-card" data-aos="zoom-in">
                    <div class="feature-icon">
                        <i class="fas fa-brain" aria-hidden="true"></i>
                    </div>
                    <h4>AI/ML in Logistics</h4>
                    <p>Artificial intelligence for demand forecasting, route optimization, predictive maintenance, and automated dispatch systems.</p>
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
                <h2>Logistics <span class="gradient-text">Solution Process</span></h2>
                <p class="lead">A structured approach to delivering logistics-specific solutions.</p>
            </div>
            <div class="grid grid-4 stagger mt-3rem">
                <div class="process-step" data-aos="zoom-in">
                    <div class="step-number">1</div>
                    <h4>Discovery & Analysis</h4>
                    <p>Understanding logistics workflows, transportation networks, and stakeholder needs while identifying optimization opportunities.</p>
                </div>
                <div class="process-step" data-aos="zoom-in">
                    <div class="step-number">2</div>
                    <h4>Design & Architecture</h4>
                    <p>Creating scalable architectures that integrate with existing logistics systems and support real-time operations.</p>
                </div>
                <div class="process-step" data-aos="zoom-in">
                    <div class="step-number">3</div>
                    <h4>Development & Testing</h4>
                    <p>Agile development with rigorous testing, including performance testing, security assessments, and integration validation.</p>
                </div>
                <div class="process-step" data-aos="zoom-in">
                    <div class="step-number">4</div>
                    <h4>Deployment & Training</h4>
                    <p>Phased deployment with comprehensive training for logistics staff, plus ongoing support and maintenance.</p>
                </div>
            </div>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- CTA Section -->
    <section class="content-section">
        <div class="container">
            <div class="cta-section anim-fade-up cta-narrow" data-aos="fade-up">
                <h2 class="cta-title">Ready to Transform Your <span class="cta-highlight">Logistics Operations</span>?</h2>
                <p class="cta-text">Let's discuss how our logistics IT solutions can improve efficiency, reduce costs, and enhance visibility across your supply chain.</p>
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