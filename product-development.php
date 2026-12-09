<?php
$pageTitle = "Custom Software & Product Development | Infinity SoftHub";
$pageDescription = "Explore software product development for startups and enterprises, with MVPs, web and mobile apps, SaaS platforms, cloud architecture and app integrations.";
$activePage = "product-development";
$seoServiceName = 'Custom Software and Product Development';
require_once 'includes/header.php';
?>

<style>
    .product-development {
        --product-copy: #46566f;
        --product-panel: #edf3fb;
        background: var(--white);
        color: var(--text-dark);
    }

    .product-hero {
        padding: clamp(8rem, 11vw, 10rem) 0 clamp(3rem, 6vw, 5.25rem);
        background: var(--ink-deep);
        color: var(--white);
    }

    .product-hero-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.06fr) minmax(0, 1fr);
        align-items: center;
        gap: clamp(2rem, 5vw, 5rem);
    }

    .product-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.7rem;
        margin-bottom: 1.25rem;
        color: #c4d5f6;
        font-size: 0.875rem;
    }

    .product-breadcrumb a,
    .product-service-copy a,
    .product-cta a:not(.btn) {
        text-decoration: underline;
        text-underline-offset: 0.2em;
    }

    .product-breadcrumb [aria-current] {
        color: var(--white);
    }

    .product-hero h1 {
        margin: 0;
        font-size: clamp(2.7rem, 5.55vw, 5.25rem);
        line-height: 0.99;
        letter-spacing: -0.055em;
    }

    .product-hero h1 span {
        display: block;
    }

    .product-hero p {
        max-width: 45ch;
        margin: 1.35rem 0 0;
        color: #dce7fc;
        font-size: clamp(1rem, 1.4vw, 1.2rem);
        line-height: 1.6;
    }

    .product-hero-actions,
    .product-cta-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.875rem;
        margin-top: 1.75rem;
    }

    .product-hero-actions .btn,
    .product-cta-actions .btn {
        min-height: 48px;
        padding: 0.625rem 1rem;
        line-height: 1.35;
    }

    .product-hero-actions .btn-outline {
        border-color: #a5bbe8;
        color: var(--white);
    }

    .product-hero-actions .btn-outline:hover {
        background: #203b6c;
        border-color: var(--white);
    }

    .product-hero-image {
        width: 100%;
        aspect-ratio: 5 / 4;
        height: auto;
        object-fit: cover;
        object-position: center 40%;
        border: 1px solid #385585;
        border-radius: var(--radius-lg);
    }

    .product-summary,
    .product-service {
        scroll-margin-top: 7rem;
    }

    .product-summary {
        padding: clamp(3rem, 6vw, 5.25rem) 0 clamp(1.5rem, 3vw, 2.5rem);
    }

    .product-summary h2,
    .product-service h2,
    .product-cta h2 {
        margin: 0;
        font-size: clamp(1.9rem, 3.7vw, 3.1rem);
        line-height: 1.07;
        letter-spacing: -0.04em;
    }

    .product-summary h2 {
        margin-bottom: 1.4rem;
    }

    .product-service-links {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        background: var(--chalk);
    }

    .product-service-links a {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 0.4rem;
        padding: 1.35rem 2.9rem 1.35rem 1.35rem;
        color: var(--ink);
    }

    .product-service-links a + a {
        border-left: 1px solid var(--border);
    }

    .product-service-links a:hover {
        background: var(--product-panel);
    }

    .product-service-links strong {
        font-family: var(--font-headings);
        font-size: 1.25rem;
        line-height: 1.15;
        letter-spacing: -0.025em;
    }

    .product-service-links small {
        color: var(--product-copy);
        font-size: 0.925rem;
        line-height: 1.45;
    }

    .product-service-links i {
        position: absolute;
        top: 1.45rem;
        right: 1.2rem;
        color: var(--mark-hover);
        font-size: 0.875rem;
    }

    .product-service-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.1fr) minmax(0, 0.9fr);
        grid-template-areas: "copy image";
        align-items: center;
        gap: clamp(2rem, 6vw, 5.75rem);
        padding-block: clamp(2.5rem, 6vw, 5rem);
    }

    .product-service + .product-service .product-service-grid {
        border-top: 1px solid var(--border);
    }

    .product-service-reverse .product-service-grid {
        grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.1fr);
        grid-template-areas: "image copy";
    }

    .product-service-copy {
        grid-area: copy;
    }

    .product-service-copy p,
    .product-service-copy dd {
        color: var(--product-copy);
    }

    .product-service-copy p {
        max-width: 58ch;
        margin: 1rem 0 0;
    }

    .product-stack {
        display: grid;
        gap: 0.65rem;
        margin-top: 1.3rem;
        font-size: 0.94rem;
    }

    .product-stack > div {
        display: grid;
        grid-template-columns: 8rem minmax(0, 1fr);
        gap: 0.4rem 1rem;
    }

    .product-stack dt {
        color: var(--ink);
        font-weight: 700;
    }

    .product-stack dd {
        margin: 0;
    }

    .product-capabilities {
        display: grid;
        gap: 0.55rem;
        margin-top: 1.25rem;
        padding-left: 1.15rem;
        color: var(--product-copy);
    }

    .product-capabilities li::marker {
        color: var(--mark);
    }

    .product-art {
        grid-area: image;
        display: grid;
        place-items: center;
        min-width: 0;
        aspect-ratio: 6 / 5;
        margin: 0;
        padding: clamp(1rem, 3vw, 2rem);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        background: var(--product-panel);
    }

    .product-art img {
        width: 100%;
        height: auto;
        max-width: 24rem;
        max-height: 21rem;
        object-fit: contain;
    }

    .product-art-dark {
        padding: 0;
        overflow: hidden;
        background: #0a0e27;
        border-color: #253352;
    }

    .product-art-dark img {
        max-width: none;
        max-height: none;
        aspect-ratio: 6 / 5;
        object-fit: cover;
    }

    .product-cta {
        padding: clamp(3rem, 6vw, 5rem) 0;
        background: var(--ink);
        color: var(--white);
    }

    .product-cta-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: center;
        gap: 1.5rem 3rem;
    }

    .product-cta p {
        max-width: 54ch;
        margin: 0.85rem 0 0;
        color: #dae7fa;
    }

    .product-cta-actions {
        margin: 0;
    }

    @media (max-width: 850px) {
        .product-hero-grid,
        .product-service-grid,
        .product-service-reverse .product-service-grid,
        .product-cta-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .product-service-grid,
        .product-service-reverse .product-service-grid {
            grid-template-areas: "copy" "image";
        }

        .product-hero h1 span {
            display: inline;
        }

        .product-hero-image {
            aspect-ratio: 16 / 10;
        }

        .product-art {
            width: 100%;
            max-width: 32rem;
        }
    }

    @media (max-width: 600px) {
        .product-service-links {
            grid-template-columns: minmax(0, 1fr);
        }

        .product-service-links a + a {
            border-left: 0;
            border-top: 1px solid var(--border);
        }

        .product-stack > div {
            grid-template-columns: minmax(0, 1fr);
            gap: 0.1rem;
        }

        .product-art {
            aspect-ratio: auto;
        }
    }
</style>

<main class="product-development">
    <section class="product-hero" aria-labelledby="product-title">
        <div class="container product-hero-grid">
            <div>
                <nav class="product-breadcrumb" aria-label="Breadcrumb">
                    <a href="<?php echo e(base_url('what-we-do.php')); ?>">Services</a>
                    <span aria-hidden="true">/</span>
                    <span aria-current="page">Product development</span>
                </nav>
                <h1 id="product-title"><span>Product</span> <span>development</span></h1>
                <p>Infinity SoftHub Technologies builds web and mobile products for startups and enterprises, from a first MVP to custom SaaS and integrations.</p>
                <div class="product-hero-actions">
                    <a class="btn btn-primary" href="<?php echo e(base_url('contact.php')); ?>">Discuss custom software</a>
                    <a class="btn btn-outline" href="#product-services">Explore services</a>
                </div>
            </div>
            <img class="product-hero-image"
                 src="<?php echo e(asset('images/product-development-team.webp')); ?>"
                 srcset="<?php echo e(asset('images/product-development-team-480w.webp')); ?> 480w, <?php echo e(asset('images/product-development-team-768w.webp')); ?> 768w, <?php echo e(asset('images/product-development-team.webp')); ?> 1254w"
                 sizes="(max-width: 850px) calc(100vw - 40px), (max-width: 1200px) 44vw, 525px"
                 width="1254" height="1254"
                 alt="Two people reviewing web and mobile wireframes at a laptop"
                 fetchpriority="high">
        </div>
    </section>

    <section class="product-summary" id="product-services" aria-labelledby="product-services-title">
        <div class="container">
            <h2 id="product-services-title">What we build</h2>
            <nav class="product-service-links" aria-label="Product development services">
                <a href="#section1">
                    <strong>Custom software</strong>
                    <small>Web platforms, SaaS and cloud integrations</small>
                    <i class="fas fa-arrow-down" aria-hidden="true"></i>
                </a>
                <a href="#section2">
                    <strong>Mobile apps</strong>
                    <small>iOS, Android and cross-platform apps</small>
                    <i class="fas fa-arrow-down" aria-hidden="true"></i>
                </a>
                <a href="#section3">
                    <strong>Startup products</strong>
                    <small>MVPs, marketplaces and service platforms</small>
                    <i class="fas fa-arrow-down" aria-hidden="true"></i>
                </a>
            </nav>
        </div>
    </section>

    <section class="product-service" id="section1" aria-labelledby="product-software-title">
        <div class="container product-service-grid">
            <div class="product-service-copy">
                <h2 id="product-software-title">Custom software development</h2>
                <p>Build web applications, SaaS products and cloud systems around your business. We use <a href="<?php echo e(base_url('services/moodle-all-development.php')); ?>">Moodle LMS</a> and <a href="<?php echo e(base_url('services/iomad-multi-tenant-lms.php')); ?>">IOMAD</a> where they fit and integrate with your existing systems.</p>
                <dl class="product-stack">
                    <div><dt>Frontend</dt><dd>React, Vue and TypeScript</dd></div>
                    <div><dt>Backend &amp; CMS</dt><dd>PHP, Python, Java/JEE, .NET, Node.js, Express and WordPress</dd></div>
                    <div><dt>Data</dt><dd>MongoDB, MySQL, MariaDB and Hadoop</dd></div>
                    <div><dt>Cloud</dt><dd>AWS, Microsoft Azure and Google Cloud</dd></div>
                </dl>
            </div>
            <figure class="product-art product-art-dark">
                <img src="<?php echo e(asset('images/product-development-software.webp')); ?>"
                     srcset="<?php echo e(asset('images/product-development-software-480w.webp')); ?> 480w, <?php echo e(asset('images/product-development-software-768w.webp')); ?> 768w, <?php echo e(asset('images/product-development-software.webp')); ?> 1254w"
                     sizes="auto, (max-width: 552px) calc(100vw - 40px), (max-width: 850px) 512px, (max-width: 1200px) 42vw, 481px"
                     width="1254" height="1254" loading="lazy"
                     alt="A desktop monitor and phone displaying a coordinated business application">
            </figure>
        </div>
    </section>

    <section class="product-service product-service-reverse" id="section2" aria-labelledby="product-mobile-title">
        <div class="container product-service-grid">
            <div class="product-service-copy">
                <h2 id="product-mobile-title">Mobile app development</h2>
                <p>Build apps for employees or customers, with interfaces shaped around the work they need to do. <a href="<?php echo e(base_url('contact.php')); ?>">Talk to us about your mobile app</a> and its integrations.</p>
                <ul class="product-capabilities">
                    <li><a href="<?php echo e(base_url('services/mobile-app-development.php')); ?>">iOS, Android and cross-platform development</a> with React Native</li>
                    <li>User interface and experience design</li>
                    <li>Enterprise middleware and app integrations</li>
                </ul>
            </div>
            <figure class="product-art">
                <img src="<?php echo e(asset('images/mobility.webp')); ?>"
                     srcset="<?php echo e(asset('images/mobility-480w.webp')); ?> 480w, <?php echo e(asset('images/mobility-768w.webp')); ?> 768w, <?php echo e(asset('images/mobility.webp')); ?> 1200w"
                     sizes="auto, (max-width: 420px) calc(100vw - 72px), 384px"
                     width="1200" height="1200" loading="lazy"
                     alt="Mobile phone connected to messaging, security and cloud services">
            </figure>
        </div>
    </section>

    <section class="product-service" id="section3" aria-labelledby="product-startup-title">
        <div class="container product-service-grid">
            <div class="product-service-copy">
                <h2 id="product-startup-title">Startup product development</h2>
                <p>Turn your idea into a first release. We build the workflows your early users need, from placing an order or booking a service to managing documents online.</p>
                <ul class="product-capabilities">
                    <li>Food delivery, online stores and marketplace platforms</li>
                    <li>Agribusiness, commodity trading and vehicle-service bookings</li>
                    <li>Electronic document management, helpdesks and e-ticketing</li>
                </ul>
            </div>
            <figure class="product-art">
                <img src="<?php echo e(asset('images/startup.webp')); ?>"
                     srcset="<?php echo e(asset('images/startup-480w.webp')); ?> 480w, <?php echo e(asset('images/startup-768w.webp')); ?> 768w, <?php echo e(asset('images/startup.webp')); ?> 1200w"
                     sizes="auto, (max-width: 420px) calc(100vw - 72px), 384px"
                     width="1200" height="1177" loading="lazy"
                     alt="Illustration of a startup idea connected to software, data and commerce">
            </figure>
        </div>
    </section>

    <section class="product-cta" aria-labelledby="product-cta-title">
        <div class="container product-cta-grid">
            <div>
                <h2 id="product-cta-title">What are you building?</h2>
                <p>Tell us what your product needs to do, who will use it and which systems it needs to connect to.</p>
            </div>
            <div class="product-cta-actions">
                <a class="btn btn-primary" href="<?php echo e(base_url('contact.php')); ?>">Plan your MVP today</a>
                <a href="<?php echo e(base_url('portfolio.php')); ?>">See our work</a>
            </div>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>
