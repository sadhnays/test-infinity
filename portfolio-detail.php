<?php
// portfolio-detail.php
$activePage = 'portfolio';

require_once 'includes/functions.php';

// Get project ID from URL
$requestedProject = $_GET['id'] ?? '';
$projectId = is_string($requestedProject) ? $requestedProject : '';

// Project data (same as in portfolio.php for consistency)
$projects = [
    'university-lms' => [
        'seoDescription' => 'See how a university Moodle upgrade added a branded theme, custom plugins, mobile learning, gamified assessments, AI recommendations and live analytics.',
        'title' => 'University LMS Transformation',
        'badge' => 'Moodle / LMS',
        'badgeClass' => 'badge-primary',
        'image' => asset('images/portfolio/university-lms-studio.webp'),
        'imageAlt' => 'Concept image of a university learning portal with course progress and a schedule',
        'imageSize' => [1600, 901],
        'imageFrameRatio' => '1600 / 912',
        'responsiveWidths' => [480, 768],
        'description' => 'A comprehensive transformation of a university\'s learning management system serving over 10,000 students. We completely redesigned the Moodle platform with custom themes, 20+ plugins, and integrated AI-powered course recommendation engine. The platform now supports mobile learning, gamified assessments, and real-time analytics dashboards for both students and faculty.',
        'highlights' => ['10,000+ active students', '40% engagement boost', '20+ custom plugins', 'AI-powered course recommendations', 'Mobile-responsive design', 'Real-time analytics'],
        'tech' => ['Moodle', 'PHP', 'JavaScript', 'MySQL', 'AI/ML', 'REST API'],
        'duration' => '8 months',
        'type' => 'Education',
        'challenge' => 'The university was using an outdated Moodle installation with poor user experience, low engagement rates, and no mobile support. Faculty struggled with content management, and students found navigation confusing.',
        'solution' => 'We conducted a thorough audit of the existing system and developed a comprehensive migration plan. We designed custom themes matching the university branding, developed 20+ plugins for specific workflows, and integrated an AI engine for personalized course recommendations. The new platform features a responsive design, gamified assessments, and real-time analytics.',
        'results' => ['10,000+ students migrated seamlessly', '40% increase in course engagement', '95% student satisfaction rate', '50% reduction in support tickets', 'Mobile usage increased by 300%']
    ],
    'angular-app' => [
        'seoDescription' => 'Explore an Angular and TypeScript dashboard that unifies company data with real-time streaming, role-based access, AI insights and a microservices backend.',
        'title' => 'Enterprise Dashboard Platform',
        'badge' => 'Angular / Web',
        'badgeClass' => 'badge-success',
        'image' => asset('images/portfolio/enterprise-dashboard-studio.webp'),
        'imageAlt' => 'Concept image of an enterprise dashboard with permissions, an operations timeline and a records table',
        'imageSize' => [1200, 1200],
        'imageFrameRatio' => '1200 / 1200',
        'responsiveWidths' => [480, 768],
        'description' => 'Built an enterprise-grade dashboard platform using Angular 17+ with TypeScript. Features real-time data analytics, role-based access control, and AI-driven insights. The platform serves 5,000+ enterprise users across multiple departments with seamless data integration from various sources.',
        'highlights' => ['5,000+ enterprise users', '60% faster load time', 'Real-time analytics', 'Role-based access control', 'AI-driven insights', 'Microservices architecture'],
        'tech' => ['Angular', 'TypeScript', 'RxJS', 'NgRx', 'Node.js', 'Docker'],
        'duration' => '6 months',
        'type' => 'Web Application',
        'challenge' => 'The client needed a unified dashboard to replace multiple legacy systems used across departments. The existing tools were slow, lacked real-time data, and had inconsistent user interfaces.',
        'solution' => 'We designed and built a modern Angular 17+ dashboard with microservices backend architecture. Implemented real-time data streaming, role-based access control with granular permissions, and AI-powered analytics dashboards. Used RxJS and NgRx for state management.',
        'results' => ['Consolidated 5 legacy systems into 1', '60% improvement in page load times', 'Real-time data across all departments', '5,000+ active enterprise users', '40% increase in operational efficiency']
    ],
    'wordpress-cms' => [
        'seoDescription' => 'See how a corporate website and blog used headless WordPress, a custom React front end and WooCommerce, with publishing workflows and SEO tooling built in.',
        'title' => 'Corporate Website & Blog Portal',
        'badge' => 'WordPress / CMS',
        'badgeClass' => 'badge-primary',
        'image' => asset('images/portfolio/corporate-web-portal-studio.webp'),
        'imageAlt' => 'Concept image of a corporate website and a publishing editor on a tablet',
        'imageSize' => [800, 451],
        'imageFrameRatio' => '800 / 457',
        'responsiveWidths' => [480, 768],
        'description' => 'Developed a corporate website with headless WordPress CMS architecture. Features custom theme design, advanced SEO optimization, WooCommerce integration, and a blog portal with content management workflow. Achieved 85% traffic boost within 6 months of launch.',
        'highlights' => ['200+ pages created', '85% traffic boost', 'Headless CMS architecture', 'WooCommerce integration', 'Advanced SEO', 'Content workflow'],
        'tech' => ['WordPress', 'PHP', 'React', 'WooCommerce', 'Yoast SEO'],
        'duration' => '5 months',
        'type' => 'Website',
        'challenge' => 'The client had an outdated corporate website with poor SEO, no content workflow, and an incompatible e-commerce setup. They needed a modern, scalable solution that could handle 200+ pages and a blog portal.',
        'solution' => 'We built a headless WordPress architecture with a custom React front-end. Implemented advanced SEO strategies with Yoast, created streamlined content workflows, and integrated WooCommerce for their e-commerce needs. Custom theme designed to match brand guidelines.',
        'results' => ['85% organic traffic increase in 6 months', '200+ pages with consistent design', '50% faster content publishing', '3x increase in blog subscribers', 'Top 3 rankings for target keywords']
    ],
    'mobile-cms' => [
        'seoDescription' => 'Explore a React Native retail app with a headless CMS, real-time inventory, offline sync, Firebase push notifications and personalized product browsing.',
        'title' => 'Retail Mobile App & CMS',
        'badge' => 'Mobile CMS',
        'badgeClass' => 'badge-success',
        'image' => asset('images/portfolio/mobile-cms-studio.webp'),
        'imageAlt' => 'Concept mockup of a mobile storefront beside an inventory dashboard.',
        'imageSize' => [1200, 676],
        'imageFrameRatio' => '1200 / 1200',
        'responsiveWidths' => [480, 768],
        'description' => 'Cross-platform mobile application with headless CMS backend for a retail enterprise. Features include push notifications, offline sync, real-time inventory tracking, and personalized shopping experience. The app achieved 4.8★ rating with 50,000+ downloads.',
        'highlights' => ['50,000+ downloads', '4.8★ app rating', 'Offline sync capability', 'Push notifications', 'Real-time inventory', 'Personalized UX'],
        'tech' => ['React Native', 'Firebase', 'GraphQL', 'Headless CMS', 'AWS'],
        'duration' => '7 months',
        'type' => 'Mobile Application',
        'challenge' => 'The retail client needed a unified mobile experience across iOS and Android with real-time inventory, personalized recommendations, and reliable offline capabilities for areas with poor connectivity.',
        'solution' => 'We developed a React Native cross-platform app with headless CMS backend. Implemented offline-first architecture with data sync, Firebase push notifications, GraphQL API for fast data queries, and personalized shopping experience using recommendation algorithms.',
        'results' => ['50,000+ app downloads', '4.8★ average rating', '30% increase in mobile sales', '99.5% sync reliability', '40% reduction in load times']
    ],
    'fitness-app' => [
        'seoDescription' => 'See how a React Native fitness app combines personalized workouts, wearable health data, progress analytics and social sharing in one mobile experience.',
        'title' => 'Fitness Tracking Application',
        'badge' => 'Mobile App',
        'badgeClass' => 'badge-primary',
        'image' => asset('images/portfolio/fitness-app-studio.webp'),
        'imageAlt' => 'Concept mockup of workout progress on a phone and smartwatch.',
        'imageSize' => [1440, 811],
        'imageFrameRatio' => '1600 / 1068',
        'responsiveWidths' => [480, 768],
        'description' => 'A comprehensive fitness tracking app built with React Native. Features personalized workout plans, health monitoring, social sharing, and real-time analytics. Users can track their fitness goals, view progress charts, and connect with fitness communities.',
        'highlights' => ['100,000+ active users', '4.9★ app rating', 'Personalized workout plans', 'Social sharing features', 'Health tracking integration', 'Real-time analytics'],
        'tech' => ['React Native', 'Node.js', 'MongoDB', 'Firebase', 'Health API'],
        'duration' => '6 months',
        'type' => 'Mobile Application',
        'challenge' => 'The client wanted a comprehensive fitness platform that combined workout tracking, social features, and health monitoring in a single intuitive mobile experience.',
        'solution' => 'Built a React Native app with personalized AI workout recommendations, social feed integration, health data syncing from wearables, and real-time progress analytics. Implemented gamification elements to boost user engagement.',
        'results' => ['100,000+ active users', '4.9★ app store rating', '60% daily active users', '3x increase in premium subscriptions', 'Featured in App Store']
    ],
    'cloud-migration' => [
        'seoDescription' => 'Explore a phased migration from on-premises servers to AWS using Terraform, Docker and Kubernetes, with automated deployment, scaling and monitoring tools.',
        'title' => 'Cloud Migration Platform',
        'badge' => 'Cloud Solutions',
        'badgeClass' => 'badge-success',
        'image' => asset('images/portfolio/cloud-migration-studio.webp'),
        'imageAlt' => 'Concept cloud migration dashboard with source and destination environments.',
        'imageSize' => [1200, 676],
        'imageFrameRatio' => '1200 / 684',
        'responsiveWidths' => [480, 768],
        'description' => 'Successfully migrated 50+ enterprise servers to AWS cloud infrastructure with zero-downtime strategy. Implemented auto-scaling, containerized services with Docker and Kubernetes, and achieved 40% cost reduction while improving performance and reliability.',
        'highlights' => ['50+ servers migrated', '40% cost reduction', 'Zero downtime', 'Auto-scaling enabled', 'Containerized architecture', '99.99% uptime'],
        'tech' => ['AWS', 'Docker', 'Kubernetes', 'Terraform', 'CI/CD', 'Monitoring'],
        'duration' => '10 months',
        'type' => 'Cloud Infrastructure',
        'challenge' => 'The enterprise client was running on-premise infrastructure with scaling limitations, high maintenance costs, and reliability concerns. They needed migration to cloud with zero downtime and cost optimization.',
        'solution' => 'We designed a phased migration strategy using Terraform for infrastructure as code, Docker for containerization, and Kubernetes for orchestration. Implemented CI/CD pipelines, auto-scaling policies, and comprehensive monitoring with Grafana and Prometheus.',
        'results' => ['Zero downtime during migration', '40% infrastructure cost reduction', 'Auto-scaling handles 10x traffic spikes', '99.99% uptime achieved', 'Deployment time reduced by 80%']
    ],
    'medical-lms' => [
        'seoDescription' => 'See how a Moodle platform for medical training supports continuing education credits, certifications, role-based access and AI course recommendations.',
        'title' => 'Medical Training LMS',
        'badge' => 'Healthcare / LMS',
        'badgeClass' => 'badge-primary',
        'image' => asset('images/portfolio/medical-lms-studio.webp'),
        'imageAlt' => 'Concept mockup of a continuing medical education dashboard with course completion tracking',
        'imageSize' => [1440, 811],
        'imageFrameRatio' => '1600 / 1066',
        'responsiveWidths' => [480, 768],
        'description' => 'Specialized Moodle-based learning management system for medical professionals. Features CME tracking, AI-powered content recommendations, role-based access, and certification management. Currently serving 2,000+ doctors and medical staff.',
        'highlights' => ['2,000+ medical professionals', 'Role-based access', 'CME tracking system', 'AI content recommendations', 'Certification management', 'Multi-tenant architecture'],
        'tech' => ['Moodle', 'PHP', 'AI/ML', 'MySQL', 'REST API'],
        'duration' => '9 months',
        'type' => 'Healthcare',
        'challenge' => 'Medical training institution needed a specialized LMS that managed access, tracked Continuing Medical Education (CME) credits, and provided AI-powered learning paths for diverse medical specialties.',
        'solution' => 'We customized Moodle, built CME tracking and certification modules, and integrated AI-powered content recommendations. Implemented multi-tenant architecture supporting different medical departments with role-based access.',
        'results' => ['2,000+ doctors enrolled', 'Department-level access controls', '85% course completion rate', '40% faster certification processing', 'AI recommendations improved engagement by 60%']
    ],
    'e-learning' => [
        'seoDescription' => 'Explore a Moodle and React learning platform with interactive video, WebRTC live classes, multilingual content, progress dashboards and AI assessments.',
        'title' => 'E-Learning Platform',
        'badge' => 'E-Learning',
        'badgeClass' => 'badge-primary',
        'image' => asset('images/portfolio/e-learning-studio.webp'),
        'imageAlt' => 'Concept mockup of an online course lesson player with a module progress panel',
        'imageSize' => [1200, 676],
        'imageFrameRatio' => '1200 / 1200',
        'responsiveWidths' => [480, 768],
        'description' => 'Scalable e-learning platform serving 5,000+ students with real-time progress tracking, interactive course content, and AI-powered assessments. Built on Moodle with custom plugins and modern front-end interface.',
        'highlights' => ['5,000+ enrolled students', 'AI-powered assessments', 'Interactive course content', 'Real-time progress tracking', 'Mobile-responsive', 'Multi-language support'],
        'tech' => ['Moodle', 'React', 'PHP', 'MySQL', 'AI/ML', 'WebRTC'],
        'duration' => '7 months',
        'type' => 'Education',
        'challenge' => 'Educational startup needed a scalable online learning platform that could handle thousands of concurrent students with interactive content, live sessions, and intelligent assessments.',
        'solution' => 'We built a custom Moodle platform with React front-end, interactive video content, real-time progress dashboards, AI-powered assessment engine, and live class streaming via WebRTC. Multi-language support for international students.',
        'results' => ['5,000+ students enrolled', '90% course completion rate', 'AI assessments reduced grading time by 70%', '4.8★ student satisfaction', 'Live classes support 500 concurrent users']
    ],
    'corporate-training' => [
        'seoDescription' => 'See how an Angular and Moodle training portal supports staff onboarding, single sign-on, automated certificates, HR dashboards and AI training analytics.',
        'title' => 'Enterprise Training Portal',
        'badge' => 'Corporate / Training',
        'badgeClass' => 'badge-success',
        'image' => asset('images/portfolio/corporate-training-studio.webp'),
        'imageAlt' => 'Concept mockup of a corporate onboarding dashboard with training modules and completion states',
        'imageSize' => [800, 451],
        'imageFrameRatio' => '800 / 457',
        'responsiveWidths' => [480, 768],
        'description' => 'Angular-based corporate training portal integrated with Moodle LMS. Features employee progress tracking, certification management, automated reporting, and AI analytics for training effectiveness measurement.',
        'highlights' => ['5,000+ employees trained', '60% faster onboarding', 'Automated reporting', 'Certification management', 'AI analytics', 'SSO integration'],
        'tech' => ['Angular', 'TypeScript', 'Moodle', 'Node.js', 'AI Analytics'],
        'duration' => '8 months',
        'type' => 'Corporate Training',
        'challenge' => 'Fortune 500 company needed a centralized training platform to onboard 5,000+ employees across regions, track progress, and measure training effectiveness with automated reporting.',
        'solution' => 'We developed an Angular-based training portal integrated with Moodle backend. Implemented SSO, automated certification workflows, AI-based analytics for training effectiveness, and real-time progress dashboards for HR teams.',
        'results' => ['60% faster onboarding', '5,000+ employees trained', 'Automated 80% of reporting', 'Training costs reduced by 35%', '100% compliance tracking']
    ],
    'security-solutions' => [
        'seoDescription' => 'Explore a cybersecurity platform with AI threat detection, monitoring, real-time alerts, automated incident response playbooks and compliance dashboards.',
        'title' => 'Enterprise Security Solutions',
        'badge' => 'Security',
        'badgeClass' => 'badge-primary',
        'image' => asset('images/portfolio/security-solutions-studio.webp'),
        'imageAlt' => 'Concept network monitoring dashboard with a shield and alert markers.',
        'imageSize' => [1440, 811],
        'imageFrameRatio' => '1600 / 1068',
        'responsiveWidths' => [480, 768],
        'description' => 'Comprehensive cybersecurity platform providing threat detection, real-time monitoring, automated incident response, and compliance management. Achieved 99.9% uptime with zero security breaches since deployment.',
        'highlights' => ['99.9% uptime', 'Zero security breaches', 'Threat detection', 'Automated response', 'SOC2 compliance', '24/7 monitoring'],
        'tech' => ['CyberSec', 'AI/ML', 'SOC2', 'Cloud', 'Monitoring'],
        'duration' => '12 months',
        'type' => 'Security',
        'challenge' => 'Enterprise needed a comprehensive security platform to monitor threats across their infrastructure, ensure SOC2 compliance, and respond to incidents automatically without human intervention.',
        'solution' => 'We built a security monitoring platform with AI-powered threat detection, automated incident response playbooks, real-time alerting, and compliance dashboards. Integrated with existing infrastructure for comprehensive coverage.',
        'results' => ['Zero breaches since deployment', '99.9% platform uptime', 'Threat response time reduced by 90%', 'Full SOC2 compliance achieved', '24/7 automated monitoring']
    ],
    'data-analytics' => [
        'seoDescription' => 'See how a Python and PostgreSQL data pipeline powers predictive analytics, interactive D3.js charts, dashboard creation and automated reporting workflows.',
        'title' => 'Data Analytics Dashboard',
        'badge' => 'Data & AI',
        'badgeClass' => 'badge-success',
        'image' => asset('images/portfolio/data-analytics-studio.webp'),
        'imageFrameRatio' => '1600 / 912',
        'imageAlt' => 'Concept image of a laptop with time-series charts and data visualizations',
        'imageSize' => [1774, 887],
        'responsiveWidths' => [480, 768],
        'description' => 'Real-time business intelligence platform processing millions of data points daily. Features interactive data visualizations, predictive analytics, automated reporting, and custom dashboard creation for enterprise clients.',
        'highlights' => ['1M+ daily data points', 'Real-time processing', 'Predictive analytics', 'Interactive dashboards', 'Automated reports', 'Custom visualizations'],
        'tech' => ['Python', 'D3.js', 'Pandas', 'ML Models', 'PostgreSQL'],
        'duration' => '9 months',
        'type' => 'Data & Analytics',
        'challenge' => 'Enterprise client needed to consolidate data from multiple sources into a unified analytics platform with real-time processing, predictive insights, and customizable dashboards for different departments.',
        'solution' => 'We built a data pipeline using Python and PostgreSQL, created interactive D3.js visualizations, implemented ML models for predictive analytics, and built a dashboard builder allowing custom report creation across departments.',
        'results' => ['Processed 1M+ data points daily', 'Real-time dashboard updates <1s', 'Predictive accuracy improved by 35%', 'Report generation time reduced by 80%', 'Adopted across 12 departments']
    ],
    'ui-ux-design' => [
        'seoDescription' => 'Explore a reusable UI design system with React components, design tokens, Storybook documentation, accessible patterns and a Figma-to-code handoff process.',
        'title' => 'UI/UX Design System',
        'badge' => 'Design',
        'badgeClass' => 'badge-primary',
        'image' => asset('images/portfolio/ui-ux-design-studio.webp'),
        'imageAlt' => 'Concept mockup of a design system and wireframes on two screens',
        'imageSize' => [1440, 811],
        'imageFrameRatio' => '1600 / 912',
        'responsiveWidths' => [480, 768],
        'description' => 'Complete design system with 50+ reusable components, accessibility compliance (WCAG 2.1), developer documentation, and Figma-to-code handoff tools. Streamlined design consistency across all products.',
        'highlights' => ['50+ UI components', 'WCAG 2.1 compliant', 'Figma integration', 'Storybook documentation', 'Developer handoff', 'Design tokens'],
        'tech' => ['Figma', 'Storybook', 'CSS/Tailwind', 'React', 'Accessibility'],
        'duration' => '4 months',
        'type' => 'UI/UX Design',
        'challenge' => 'Multiple products had inconsistent design patterns, slow development cycles due to lack of reusable components, and accessibility gaps that needed to be addressed across the organization.',
        'solution' => 'We created a comprehensive design system with 50+ accessible components, design tokens for consistent theming, Storybook documentation for developers, and Figma-to-code handoff tools to bridge the design-development gap.',
        'results' => ['50+ reusable components', '30% faster development', 'WCAG 2.1 AA compliance', 'Consistent branding across all products', 'Designer-developer handoff time reduced by 60%']
    ],
    'client-k12' => [
        'seoDescription' => 'See how a Moodle platform supports K–12 learning with parent, teacher and student portals, grade tracking, attendance tools and interactive course modules.',
        'title' => 'K12 School Learning Platform',
        'badge' => 'Education',
        'badgeClass' => 'badge-primary',
        'image' => asset('images/portfolio/client-k12-studio.webp'),
        'imageAlt' => 'Concept mockup of a school learning dashboard with course, assignment and attendance panels',
        'imageSize' => [1440, 811],
        'imageFrameRatio' => '1600 / 912',
        'responsiveWidths' => [480, 768],
        'description' => 'Complete digital learning ecosystem for K-12 schools featuring parent portals, grade tracking, attendance management, and interactive learning modules. Deployed across multiple school districts.',
        'highlights' => ['School-wide deployment', 'Parent portal integration', 'Grade tracking system', 'Attendance management', 'Interactive modules', 'Mobile responsive'],
        'tech' => ['Moodle', 'PHP', 'MySQL', 'JavaScript', 'Responsive Design'],
        'duration' => '6 months',
        'type' => 'Education',
        'challenge' => 'School district needed a unified digital platform to replace paper-based processes, provide parents with real-time access to grades and attendance, and deliver interactive learning content to students.',
        'solution' => 'We deployed a customized Moodle platform with parent/student/teacher portals, automated grade tracking, attendance management, interactive learning modules, and mobile-responsive design for accessibility from any device.',
        'results' => ['Deployed across 20+ schools', '95% parent engagement rate', '80% reduction in administrative work', 'Student performance tracking improved', 'Paper usage reduced by 90%']
    ],
    'client-talent' => [
        'seoDescription' => 'Explore a multi-tenant talent platform with skills assessments, automated course allocation, workforce planning, performance dashboards and HR integration.',
        'title' => 'Multi-Talent Management System',
        'badge' => 'Multi-Talent',
        'badgeClass' => 'badge-success',
        'image' => asset('images/portfolio/talent-management-studio.webp'),
        'imageFrameRatio' => '1600 / 912',
        'imageAlt' => 'Concept image of a talent dashboard with skill profiles and a training timeline',
        'imageSize' => [1672, 941],
        'responsiveWidths' => [480, 768],
        'description' => 'Talent management platform with comprehensive skill assessment tools, automated course allocation, performance analytics, and workforce planning capabilities.',
        'highlights' => ['Skill assessment engine', 'Automated course allocation', 'Performance analytics', 'Workforce planning', 'Multi-tenant architecture', 'Real-time dashboard'],
        'tech' => ['Angular', 'Node.js', 'MongoDB', 'Express', 'REST API'],
        'duration' => '8 months',
        'type' => 'Enterprise Software',
        'challenge' => 'Client needed a unified talent management system to assess employee skills, allocate training courses, track performance, and plan workforce development across multiple business units.',
        'solution' => 'We built a multi-tenant talent management platform with AI-driven skill assessment, automated course recommendations, performance dashboards, and workforce planning tools integrated with HR systems.',
        'results' => ['5000+ employees managed', 'Training costs reduced by 25%', 'Skill gap identification improved by 70%', 'Employee retention increased 15%', 'Automated 90% of course allocation']
    ],
    'client-networking' => [
        'seoDescription' => 'Explore an IT training platform with browser-based networking labs, interactive assessments, certification tracking, progress reports and peer forums.',
        'title' => 'Networking Training Platform',
        'badge' => 'Networking',
        'badgeClass' => 'badge-primary',
        'image' => asset('images/portfolio/client-networking-studio.webp'),
        'imageAlt' => 'Concept mockup of a networking training lab with a topology diagram',
        'imageSize' => [1440, 811],
        'imageFrameRatio' => '1600 / 810',
        'responsiveWidths' => [480, 768],
        'description' => 'Professional networking and IT certification training platform with lab simulations, interactive assessments, progress tracking, and industry-recognized certification pathways.',
        'highlights' => ['Lab simulations', 'IT certification prep', 'Interactive assessments', 'Progress tracking', 'Industry certifications', 'Global reach'],
        'tech' => ['React', 'AWS', 'Docker', 'Node.js', 'MongoDB'],
        'duration' => '7 months',
        'type' => 'Training Platform',
        'challenge' => 'Training organization needed a platform that combined networking theory with hands-on lab simulations, certification tracking, and community features for IT professionals worldwide.',
        'solution' => 'We developed a platform with browser-based lab simulations, certification tracking aligned with industry standards (CCNA, AWS, Azure), interactive assessments, and community features for peer learning.',
        'results' => ['10,000+ certification candidates', 'Lab simulation accuracy 99%', '85% first-attempt pass rate', 'Global users across 30+ countries', '40% faster certification completion']
    ],
    'video-learning' => [
        'seoDescription' => 'See how WebRTC and React support live classes, a recording library, real-time Q&A, discussion forums and AI content recommendations for video learners.',
        'title' => 'Video Learning Platform',
        'badge' => 'Video Learning',
        'badgeClass' => 'badge-primary',
        'image' => asset('images/portfolio/video-learning-studio.webp'),
        'imageAlt' => 'Concept mockup of a recorded video class with replay controls and a lesson list',
        'imageSize' => [1440, 811],
        'imageFrameRatio' => '1600 / 810',
        'responsiveWidths' => [480, 768],
        'description' => 'Cross-platform video learning platform featuring live classes, recorded sessions, interactive Q&A, community forums, and AI-powered content recommendations for enhanced learning experience.',
        'highlights' => ['Live streaming classes', 'Recorded sessions library', 'Interactive Q&A', 'Community forums', 'AI recommendations', 'Multi-device support'],
        'tech' => ['React', 'Node.js', 'WebRTC', 'Socket.io', 'MongoDB'],
        'duration' => '9 months',
        'type' => 'EdTech Platform',
        'challenge' => 'Educational startup needed a video learning platform with live streaming, community engagement, and personalized content discovery to compete in the growing EdTech market.',
        'solution' => 'We built a full-stack video learning platform with WebRTC live streaming, video-on-demand library, real-time Q&A, community forums, and AI-powered content recommendations based on viewing history and preferences.',
        'results' => ['50,000+ registered users', '10,000 concurrent live viewers', '85% average watch time completion', 'Community engagement up 300%', 'AI recommendations drove 40% more course completions']
    ],
    'new-learning' => [
        'seoDescription' => 'See how an adaptive LMS uses learner activity to adjust course difficulty, schedule spaced review, tailor learning paths and predict learning outcomes.',
        'title' => 'Next-Gen Adaptive Learning Platform',
        'badge' => 'Innovation',
        'badgeClass' => 'badge-success',
        'image' => asset('images/portfolio/new-learning-studio.webp'),
        'imageAlt' => 'Concept mockup of an adaptive learning platform on a laptop and tablet',
        'imageSize' => [826, 465],
        'imageFrameRatio' => '826 / 465',
        'responsiveWidths' => [480, 768],
        'description' => 'AI-driven adaptive learning platform that personalizes course content based on learner behavior, performance, and preferences. Features intelligent assessments, spaced repetition, and predictive analytics.',
        'highlights' => ['AI adaptive learning', 'Personalized pathways', 'Intelligent assessments', 'Spaced repetition', 'Predictive analytics', 'Multi-language'],
        'tech' => ['AI/ML', 'Python', 'Vue.js', 'FastAPI', 'PostgreSQL'],
        'duration' => '10 months',
        'type' => 'Innovation',
        'challenge' => 'EdTech company needed a platform that could adapt to each learner\'s pace and style, predict learning outcomes, and optimize content delivery for maximum knowledge retention.',
        'solution' => 'We built an AI-first learning platform using machine learning models that analyze learner behavior, adapt content difficulty in real-time, implement spaced repetition algorithms, and provide predictive analytics to instructors.',
        'results' => ['60% improvement in learning outcomes', 'Adaptive paths reduced dropout by 45%', 'AI predictions 85% accurate', 'Multi-language support for 15 languages', 'Scaled to 50,000+ learners']
    ],
    'bi-intelligence' => [
        'seoDescription' => 'See how Power BI and Azure bring enterprise data together through automated pipelines, real-time visualizations, predictive analytics and custom KPIs.',
        'title' => 'Business Intelligence Tool',
        'badge' => 'BI Intelligence',
        'badgeClass' => 'badge-primary',
        'image' => asset('images/portfolio/business-intelligence-studio.webp'),
        'imageFrameRatio' => '1600 / 912',
        'imageAlt' => 'Concept image of an enterprise dashboard on a strategy room display',
        'imageSize' => [1774, 887],
        'responsiveWidths' => [480, 768],
        'description' => 'Comprehensive business intelligence dashboard with automated reporting, real-time data visualization, predictive insights, and custom metric tracking for enterprise decision-making.',
        'highlights' => ['Automated reporting', 'Real-time dashboards', 'Predictive insights', 'Custom KPIs', 'Data integration', 'Export capabilities'],
        'tech' => ['Power BI', 'Azure', 'SQL Server', 'Python', 'REST API'],
        'duration' => '6 months',
        'type' => 'Business Intelligence',
        'challenge' => 'Enterprise needed a unified BI platform to consolidate data from multiple business units, provide real-time insights to decision-makers, and automate reporting processes that were consuming hundreds of analyst hours.',
        'solution' => 'We developed a BI platform integrating Power BI dashboards with Azure data services, automated ETL pipelines, predictive analytics models, and custom KPI tracking. Data integrated from 15+ sources with role-based dashboard access.',
        'results' => ['Report generation time reduced by 80%', 'Real-time decision making enabled', '35% improvement in forecasting accuracy', 'ROI dashboard across all business units', 'Self-service analytics for 500+ users']
    ]
];

// This project already has a published case study on the blog.
if ($projectId === 'learning-games') {
    header('Location: ' . canonical_url('blog/2026/11/18/interactive-learning-games-platform-iomad-react-phaser/'), true, 301);
    exit;
}

if (!isset($projects[$projectId])) {
    require __DIR__ . '/404.php';
    exit;
}
$project = $projects[$projectId];

// Per-project SEO: unique title, description and canonical (keeps ?id=)
$pageTitle = $project['title'] . ' | Portfolio | Infinity SoftHub';
if (strlen($pageTitle) > 60) {
    $pageTitle = $project['title'] . ' | Portfolio';
}
$pageDescription = $project['seoDescription'];
$canonicalPath = 'portfolio-detail.php?id=' . rawurlencode($projectId);
$projectImageUrl = str_replace([' ', ','], ['%20', '%2C'], $project['image']);
$ogImage = $projectImageUrl;
$ogImageAlt = $project['imageAlt'] ?? $project['title'];

require_once 'includes/header.php';
?>

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="container">
            <div class="anim-fade-up" data-aos="fade-up">
                <div class="badge badge-primary badge-mb">
                    <i class="fas fa-folder-open" aria-hidden="true"></i> Project Details
                </div>
                <h1><?php echo e($project['title']); ?></h1>
                <p class="hero-subtitle"><?php echo e($project['description']); ?></p>
            </div>
        </div>
    </section>

    <!-- Project Detail Section -->
    <section class="content-section">
        <div class="container">
            <div class="project-detail-hero">
                <?php
                $projectImageSrcset = [];
                foreach ($project['responsiveWidths'] as $width) {
                    $projectImageSrcset[] = substr($projectImageUrl, 0, -5) . '-' . $width . 'w.webp ' . $width . 'w';
                }
                $projectImageSrcset[] = $projectImageUrl . ' ' . $project['imageSize'][0] . 'w';
                $projectImageDisplayWidth = min(1160, $project['imageSize'][0]);
                ?>
                <img src="<?php echo e($projectImageUrl); ?>"
                     <?php if ($project['responsiveWidths']): ?>
                         srcset="<?php echo e(implode(', ', $projectImageSrcset)); ?>"
                         sizes="(max-width: <?php echo $projectImageDisplayWidth + 40; ?>px) calc(100vw - 40px), <?php echo $projectImageDisplayWidth; ?>px"
                     <?php endif; ?> alt="<?php echo e($project['imageAlt'] ?? $project['title']); ?>" class="project-detail-hero-img"
                     <?php if (isset($project['imageFrameRatio'])): ?>
                         style="aspect-ratio: <?php echo e($project['imageFrameRatio']); ?>; object-fit: cover;"
                     <?php endif; ?>
                     onerror="this.onerror=null; this.removeAttribute('srcset'); this.src='https://via.placeholder.com/1200x450/062B6F/ffffff?text=<?php echo urlencode($project['title']); ?>'" width="<?php echo $project['imageSize'][0]; ?>" height="<?php echo $project['imageSize'][1]; ?>" decoding="async">
                <div class="project-detail-hero-overlay">
                    <div class="badge <?php echo $project['badgeClass']; ?> badge-lg"><?php echo $project['badge']; ?></div>
                    <h2><?php echo e($project['title']); ?></h2>
                    <div class="project-meta-inline">
                        <span><i class="fas fa-clock"></i> <?php echo $project['duration']; ?></span>
                        <span><i class="fas fa-tag"></i> <?php echo $project['type']; ?></span>
                        <span><i class="fas fa-building"></i> Industry: <?php echo $project['type']; ?></span>
                    </div>
                    <div class="project-hero-tech">
                        <?php foreach($project['tech'] as $t): ?>
                        <span class="tech-tag"><?php echo e($t); ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- The Challenge -->
            <div class="project-section">
                <div class="section-header anim-fade-up" data-aos="fade-up">
                    <div class="section-tag">The Challenge</div>
                    <h2>Problem Statement</h2>
                </div>
                <div class="project-challenge-content anim-fade-up" data-aos="fade-up" data-aos-delay="100">
                    <div class="challenge-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <p><?php echo e($project['challenge']); ?></p>
                </div>
            </div>

            <!-- Our Solution -->
            <div class="project-section bg-alt">
                <div class="section-header anim-fade-up" data-aos="fade-up">
                    <div class="section-tag">Our Approach</div>
                    <h2>The Solution</h2>
                </div>
                <div class="project-solution-content anim-fade-up" data-aos="fade-up" data-aos-delay="100">
                    <div class="solution-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <p><?php echo e($project['solution']); ?></p>
                </div>
            </div>

            <!-- Key Highlights -->
            <div class="project-section">
                <div class="section-header anim-fade-up" data-aos="fade-up">
                    <div class="section-tag">Key Highlights</div>
                    <h2>Project Highlights</h2>
                </div>
                <div class="grid grid-3 stagger">
                    <?php foreach($project['highlights'] as $index => $highlight): ?>
                    <div class="highlight-card" data-aos="zoom-in" data-aos-delay="<?php echo $index * 100; ?>">
                        <div class="highlight-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h4><?php echo e($highlight); ?></h4>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Technology Stack -->
            <div class="project-section bg-alt">
                <div class="section-header anim-fade-up" data-aos="fade-up">
                    <div class="section-tag">Tech Stack</div>
                    <h2>Technology Stack</h2>
                </div>
                <div class="project-tech-stack anim-fade-up" data-aos="fade-up" data-aos-delay="100">
                    <?php foreach($project['tech'] as $tech): ?>
                    <div class="tech-stack-item">
                        <span class="tech-stack-name"><?php echo e($tech); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Results -->
            <div class="project-section">
                <div class="section-header anim-fade-up" data-aos="fade-up">
                    <div class="section-tag">Results</div>
                    <h2>Project Results</h2>
                </div>
                <div class="results-grid">
                    <?php foreach($project['results'] as $index => $result): ?>
                    <div class="result-card" data-aos="zoom-in" data-aos-delay="<?php echo $index * 100; ?>">
                        <div class="result-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <p><?php echo e($result); ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- CTA -->
            <div class="project-section bg-alt">
                <div class="cta-section anim-fade-up cta-narrow" data-aos="fade-up">
                    <h2 class="cta-title">Want a Similar <span class="cta-highlight">Solution?</span></h2>
                    <p class="cta-text">Let's discuss how we can build a custom solution for your business needs.</p>
                    <a href="<?php echo base_url('contact.php'); ?>" class="btn cta-btn">
                        <i class="fas fa-rocket" aria-hidden="true"></i> Get Free Consultation
                    </a>
                </div>
            </div>
        </div>
    </section>

<?php
require_once 'includes/footer.php';
?>