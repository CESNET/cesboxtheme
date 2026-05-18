<?php
/**
 * SPDX-FileCopyrightText: 2026 CESNET
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

/**
 * CesBox / CESNET Login Template Override
 *
 * Story 3.6: Custom landing page for unauthenticated visitors.
 * Preserves login functionality (local + OIDC/SSO).
 */

declare(strict_types=1);

use OCP\Util;

/** @var \OCP\IL10N $l */
/** @var array $_ */

Util::addStyle('cesboxtheme', 'landing');
Util::addScript('cesboxtheme', 'landing');

// Determine logo path — use theming app logo, fallback to core
try {
    $logoUrl = \OC::$server->get(\OCP\IURLGenerator::class)->imagePath('theming', 'logo');
} catch (\Throwable $e) {
    $logoUrl = \OC::$server->get(\OCP\IURLGenerator::class)->imagePath('core', 'logo/logo.svg');
}

$hasAltLogin = !empty($_['alt_login']);
$loginHref = $hasAltLogin ? ($_['alt_login'][0]['href'] ?? '#') : '#local-login';
$loginLabel = $hasAltLogin ? ($_['alt_login'][0]['label'] ?? $l->t('Access My Files')) : $l->t('Access My Files');
?>

<?php if (!empty($_['messages'])): ?>
<div style="position: fixed; top: 80px; right: 1rem; z-index: 60; max-width: 400px;">
    <?php foreach ($_['messages'] as $message): ?>
        <div class="warning" style="margin-bottom: 0.5rem; padding: 0.75rem; background: #fee2e2; border: 2px solid #ef4444; color: #991b1b; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 0.875rem;">
            <?php print_unescaped($message); ?>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<header class="cesbox-header" id="header">
    <div class="header-inner">
        <a href="#" class="logo">
            <div class="pixel-logo">
                <span></span><span></span><span></span>
                <span></span><span class="empty"></span><span></span>
                <span></span><span></span><span></span>
            </div>
            <span class="logo-text">CesBox</span>
        </a>
        <nav>
            <a href="#ecosystem"><?php p($l->t('Ecosystem')); ?></a>
            <a href="#features"><?php p($l->t('Features')); ?></a>
            <a href="#migration"><?php p($l->t('Migration')); ?></a>
            <a href="#support"><?php p($l->t('Support')); ?></a>
        </nav>
        <?php if ($hasAltLogin): ?>
            <a href="<?php print_unescaped($loginHref); ?>" class="pixel-btn header-cta">
                <?php p($loginLabel); ?>
            </a>
        <?php endif; ?>
    </div>
</header>

<section class="cesbox-hero" id="hero">
    <canvas id="heroCanvas" class="hero-canvas"></canvas>
    <div class="hero-gradient"></div>
    <div class="landing-container hero-content">
        <div class="text-center">
            <span class="pixel-tag"><?php p($l->t('CesNET Infrastructure')); ?></span>
        </div>
        <h1>
            <?php p($l->t('Research Storage')); ?><br>
            <span><?php p($l->t('for Czech Academia')); ?></span>
        </h1>
        <p class="hero-subtitle">
            <?php p($l->t('23,853 researchers. 424 terabytes. One square at a time.')); ?>
        </p>
        <div class="hero-actions">
            <a href="<?php print_unescaped($loginHref); ?>" class="pixel-btn">
                <?php p($loginLabel); ?>
                <span style="display: inline-flex; width: 20px; height: 20px; align-items: center; justify-content: center;">&#8594;</span>
            </a>
            <a href="#features" class="pixel-btn-outline">
                <?php p($l->t('Explore Collaboration')); ?>
            </a>
        </div>
        <div class="hero-trust">
            <span><span class="trust-dot"></span><?php p($l->t('AES-256 encryption')); ?></span>
            <span><span class="trust-dot"></span><?php p($l->t('CESNET infrastructure')); ?></span>
            <span><span class="trust-dot"></span><?php p($l->t('GDPR compliant')); ?></span>
            <span><span class="trust-dot"></span><?php p($l->t('Czech data sovereignty')); ?></span>
        </div>
    </div>
    <div class="pixel-divider"></div>
</section>

<?php if (!$hasAltLogin): ?>
<section id="local-login" style="padding: 4rem 0; background: white;">
    <div class="landing-container" style="max-width: 480px;">
        <div class="text-center" style="margin-bottom: 2rem;">
            <span class="pixel-tag" style="margin-bottom: 1rem;"><?php p($l->t('Authentication')); ?></span>
            <h2 style="font-size: 1.875rem; font-weight: 900; color: var(--cb-text-main); margin-bottom: 0.5rem; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; text-transform: uppercase;">
                <?php p($l->t('Sign In')); ?>
            </h2>
            <p style="color: var(--cb-grey); font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 0.875rem;">
                <?php p($l->t('Enter your credentials to access CesBox.')); ?>
            </p>
        </div>
        <div class="cesbox-login-forms" style="background: #f8fafc; border: 2px solid #e5e7eb; border-radius: 0; box-shadow: 6px 6px 0px rgba(0,104,162,0.05); padding: 2rem;">
            <form method="post" name="login">
                <input type="text" name="user" value="<?php p($_['loginName'] ?? ''); ?>" placeholder="<?php p($l->t('Username or email')); ?>" autocomplete="username" required autofocus>
                <input type="password" name="password" placeholder="<?php p($l->t('Password')); ?>" autocomplete="current-password" required>
                <button type="submit" class="pixel-btn" style="width: 100%; justify-content: center;">
                    <?php p($l->t('Log in')); ?>
                </button>
                <?php if (!empty($_['canResetPassword'])): ?>
                    <div style="text-align: center;">
                        <a href="<?php p($_['resetPasswordLink'] ?? ''); ?>" class="reset-password">
                            <?php p($l->t('Forgot password?')); ?>
                        </a>
                    </div>
                <?php endif; ?>
                <input type="hidden" name="requesttoken" value="<?php p($_['requesttoken']); ?>">
                <input type="hidden" name="timezone" value="">
                <input type="hidden" name="timezone_offset" value="">
                <?php if (!empty($_['redirect_url'])): ?>
                    <input type="hidden" name="redirect_url" value="<?php p($_['redirect_url']); ?>">
                <?php endif; ?>
            </form>
        </div>
    </div>
</section>
<?php endif; ?>

<section id="ecosystem" class="ecosystem-section">
    <div class="landing-container" style="position: relative; z-index: 1;">
        <div class="counters-grid">
            <div class="counter-box">
                <div class="indicator"></div>
                <div class="counter-value" data-target="23853">0</div>
                <div class="counter-label"><?php p($l->t('Active Researchers')); ?></div>
            </div>
            <div class="counter-box">
                <div class="indicator"></div>
                <div class="counter-value"><span data-target="424">0</span>TB</div>
                <div class="counter-label"><?php p($l->t('Data Stored')); ?></div>
            </div>
            <div class="counter-box">
                <div class="indicator"></div>
                <div class="counter-value" data-target="60286">0</div>
                <div class="counter-label"><?php p($l->t('Active Shares')); ?></div>
            </div>
            <div class="counter-box">
                <div class="indicator"></div>
                <div class="counter-value" data-target="626">0</div>
                <div class="counter-label"><?php p($l->t('Research Cohorts')); ?></div>
            </div>
        </div>

        <div class="network-container">
            <div class="corner tl"></div>
            <div class="corner tr"></div>
            <div class="corner bl"></div>
            <div class="corner br"></div>
            <svg viewBox="0 0 1000 500" class="network-svg" id="networkGraph" preserveAspectRatio="xMidYMid meet">
                <defs>
                    <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                        <path d="M 40 0 L 0 0 0 40" fill="none" stroke="#00A1DE" stroke-width="0.5" opacity="0.15"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#grid)" />
                <g id="pixelBackbone" stroke="#00A1DE" stroke-width="2" fill="none"></g>
                <g id="pixelNodes"></g>
                <g id="pixelLabels" font-family="ui-monospace, monospace" font-size="10" fill="white" opacity="0.6"></g>
            </svg>
        </div>

        <div style="text-align: center; max-width: 42rem; margin: 0 auto;">
            <p class="ecosystem-quote">
                <?php p($l->t('Every square is a server rack. Every line is a fiber link.')); ?>
                <br style="display: none;">
                <?php p($l->t('Every pixel is a researcher pushing boundaries.')); ?>
            </p>
        </div>
    </div>
</section>

<section id="features" class="features-section">
    <div class="landing-container">
        <div class="section-header">
            <span class="pixel-tag"><?php p($l->t('Capabilities')); ?></span>
            <h2><?php p($l->t('Built for How You Work')); ?></h2>
            <p><?php p($l->t('Tools designed for the relentless pace of academic research.')); ?></p>
        </div>

        <div class="features-grid">
            <div class="pixel-card">
                <div class="square-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                </div>
                <h3><?php p($l->t('Workspaces That Outlast Membership')); ?></h3>
                <p><?php p($l->t('Research labs persist beyond any individual. When a colleague graduates, the data stays with the team.')); ?></p>
                <a href="#"><?php p($l->t('Request Folder')); ?> <span>&#8594;</span></a>
            </div>

            <div class="pixel-card">
                <div class="square-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line></svg>
                </div>
                <h3><?php p($l->t('Automatic Institution Access')); ?></h3>
                <p><?php p($l->t('Add a researcher to your Perun virtual organization — they instantly see shared folders. Remove them — revoked.')); ?></p>
                <a href="#"><?php p($l->t('Learn About Perun')); ?> <span>&#8594;</span></a>
            </div>

            <div class="pixel-card">
                <div class="square-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect><rect x="9" y="9" width="6" height="6"></rect><line x1="9" y1="1" x2="9" y2="4"></line><line x1="15" y1="1" x2="15" y2="4"></line><line x1="9" y1="20" x2="9" y2="23"></line><line x1="15" y1="20" x2="15" y2="23"></line><line x1="20" y1="9" x2="23" y2="9"></line><line x1="20" y1="14" x2="23" y2="14"></line><line x1="1" y1="9" x2="4" y2="9"></line><line x1="1" y1="14" x2="4" y2="14"></line></svg>
                </div>
                <h3><?php p($l->t('Built on CESNET Hardware')); ?></h3>
                <p><?php p($l->t('Kubernetes-powered. CephFS at scale. Your data never leaves Czech national infrastructure.')); ?></p>
                <a href="#"><?php p($l->t('Explore Infra')); ?> <span>&#8594;</span></a>
            </div>
        </div>
    </div>
</section>

<section id="migration" class="migration-section">
    <div class="landing-container">
        <div class="section-header">
            <span class="pixel-tag"><?php p($l->t('Migration')); ?></span>
            <h2><?php p($l->t('Designed Around Relationships')); ?></h2>
            <p><?php p($l->t('We do not move files — we move communities. Cohort-based migration keeps groups together.')); ?></p>
        </div>

        <div class="migration-steps">
            <div class="step-item">
                <div class="step-square"><span>01</span></div>
                <h4><?php p($l->t('Pilot')); ?></h4>
                <p><?php p($l->t('Low-risk groups test first.')); ?></p>
                <div class="step-pixels">
                    <span style="width: 8px; height: 8px; background: rgba(0,104,162,0.3); animation-delay: 0s;"></span>
                    <span style="width: 8px; height: 8px; background: rgba(0,104,162,0.5); animation-delay: 0.5s;"></span>
                </div>
            </div>
            <div class="step-item">
                <div class="step-square"><span>02</span></div>
                <h4><?php p($l->t('Small')); ?></h4>
                <p><?php p($l->t('More cohorts join.')); ?></p>
                <div class="step-pixels">
                    <span style="width: 8px; height: 8px; background: rgba(0,104,162,0.4); animation-delay: 0s;"></span>
                    <span style="width: 8px; height: 8px; background: rgba(0,104,162,0.6); animation-delay: 0.3s;"></span>
                    <span style="width: 8px; height: 8px; background: rgba(0,104,162,0.4); animation-delay: 0.6s;"></span>
                </div>
            </div>
            <div class="step-item">
                <div class="step-square"><span>03</span></div>
                <h4><?php p($l->t('Medium')); ?></h4>
                <p><?php p($l->t('Clusters by team form.')); ?></p>
                <div class="step-pixels">
                    <span style="width: 10px; height: 10px; background: rgba(0,104,162,0.6); animation-delay: 0s;"></span>
                    <span style="width: 8px; height: 8px; background: rgba(0,104,162,0.5); animation-delay: 0.4s;"></span>
                    <span style="width: 10px; height: 10px; background: rgba(0,104,162,0.6); animation-delay: 0.8s;"></span>
                </div>
            </div>
            <div class="step-item">
                <div class="step-square active"><span>04</span></div>
                <h4><?php p($l->t('The Giant')); ?></h4>
                <p><?php p($l->t('1,686 users migrated.')); ?></p>
                <div class="step-pixels">
                    <span style="width: 12px; height: 12px; background: var(--cb-fresh); animation-delay: 0s;"></span>
                    <span style="width: 12px; height: 12px; background: var(--cb-fresh); animation-delay: 0.5s;"></span>
                    <span style="width: 12px; height: 12px; background: var(--cb-fresh); animation-delay: 1s;"></span>
                    <span style="width: 12px; height: 12px; background: var(--cb-fresh); animation-delay: 1.5s;"></span>
                </div>
            </div>
            <div class="step-item">
                <div class="step-square complete">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                </div>
                <h4><?php p($l->t('Connected')); ?></h4>
                <p><?php p($l->t('Full modern network.')); ?></p>
                <div class="step-pixels" style="opacity: 0.8;">
                    <span style="width: 6px; height: 6px; background: var(--cb-blue); animation-delay: 0s;"></span>
                    <span style="width: 6px; height: 6px; background: var(--cb-blue); animation-delay: 0.2s;"></span>
                    <span style="width: 6px; height: 6px; background: var(--cb-blue); animation-delay: 0.4s;"></span>
                    <span style="width: 6px; height: 6px; background: var(--cb-blue); animation-delay: 0.6s;"></span>
                    <span style="width: 6px; height: 6px; background: var(--cb-blue); animation-delay: 0.8s;"></span>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 3rem;">
            <a href="#" style="display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-weight: 700; color: var(--cb-blue); text-decoration: none; border-bottom: 2px solid rgba(0,104,162,0.3); padding-bottom: 0.25rem; text-transform: uppercase; transition: all 0.2s;">
                <?php p($l->t('ownCloud Migration Status')); ?>
                <span>&#8599;</span>
            </a>
        </div>
    </div>
</section>

<section class="project-section">
    <div class="landing-container project-inner">
        <div class="project-text">
            <span style="display: inline-block; padding: 0.25rem 0.75rem; border: 2px solid rgba(255,255,255,0.3); font-size: 0.75rem; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1.5rem;">
                <?php p($l->t('New Feature')); ?>
            </span>
            <h2><?php p($l->t('Project Folders')); ?></h2>
            <p><?php p($l->t('Team workspaces decoupled from individual accounts. Perfect for research consortia, lab archives, and cross-institutional projects.')); ?></p>
            <ul class="feature-list">
                <li>
                    <span class="check-box">&#10003;</span>
                    <span><strong><?php p($l->t('Persistent ownership')); ?></strong> <?php p($l->t('— data survives team changes')); ?></span>
                </li>
                <li>
                    <span class="check-box">&#10003;</span>
                    <span><strong><?php p($l->t('Perun ABAC integration')); ?></strong> <?php p($l->t('— governed by identity')); ?></span>
                </li>
                <li>
                    <span class="check-box">&#10003;</span>
                    <span><strong><?php p($l->t('365-day retention')); ?></strong> <?php p($l->t('— after last member departs')); ?></span>
                </li>
            </ul>
            <a href="#" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 1rem 2rem; background: white; color: var(--cb-blue); font-weight: 700; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; text-transform: uppercase; letter-spacing: 0.05em; border: 2px solid white; text-decoration: none; transition: all 0.1s ease; box-shadow: 4px 4px 0px rgba(0,0,0,0.2);" onmouseover="this.style.transform='translate(2px,2px)'; this.style.boxShadow='2px 2px 0px rgba(0,0,0,0.2)';" onmouseout="this.style.transform='translate(0,0)'; this.style.boxShadow='4px 4px 0px rgba(0,0,0,0.2)';">
                <?php p($l->t('Request Folder')); ?>
                <span>&#8594;</span>
            </a>
        </div>
        <div class="project-visual">
            <div class="visual-frame">
                <div class="visual-inner">
                    <div class="text-center">
                        <div class="visual-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path><line x1="12" y1="11" x2="12" y2="17"></line><line x1="9" y1="14" x2="15" y2="14"></line></svg>
                        </div>
                        <span style="font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-weight: 700; font-size: 1.125rem; letter-spacing: 0.1em; text-transform: uppercase;"><?php p($l->t('Project')); ?></span>
                    </div>
                    <div class="avatar purple">JD</div>
                    <div class="avatar orange">PR</div>
                    <div class="avatar green">MK</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="support" class="support-section">
    <div class="landing-container" style="position: relative; z-index: 1;">
        <div class="section-header">
            <span class="pixel-tag" style="background: #111827;"><?php p($l->t('Help')); ?></span>
            <h2 style="color: white;"><?php p($l->t('Help When You Need It')); ?></h2>
            <p style="color: rgba(255,255,255,0.5);"><?php p($l->t('Three pathways to resolution.')); ?></p>
        </div>

        <div class="support-grid">
            <div class="glass-card">
                <div class="glass-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                </div>
                <h3><?php p($l->t('Self-Service')); ?></h3>
                <p><?php p($l->t('Search FAQ, browse guides, or watch video tutorials.')); ?></p>
                <a href="#">
                    <?php p($l->t('Help Center')); ?>
                    <span>&#8594;</span>
                </a>
            </div>

            <div class="glass-card">
                <div class="glass-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                </div>
                <h3><?php p($l->t('Live Help')); ?></h3>
                <p><?php p($l->t('Live chat (9-17 CET), email, or community Discord.')); ?></p>
                <a href="#">
                    <?php p($l->t('Open Chat')); ?>
                    <span>&#8594;</span>
                </a>
            </div>

            <div class="glass-card">
                <div class="glass-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                </div>
                <h3><?php p($l->t('Service Status')); ?></h3>
                <p><?php p($l->t('Real-time status and maintenance schedules.')); ?></p>
                <a href="#">
                    <?php p($l->t('Status Page')); ?>
                    <span>&#8594;</span>
                </a>
            </div>
        </div>
    </div>
</section>

<footer class="cesbox-footer">
    <div class="footer-binary" id="footerBinary"></div>
    <div class="landing-container" style="position: relative; z-index: 1;">
        <div class="footer-certifications">
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>
                ISO 27001
            </span>
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                GDPR Compliant
            </span>
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
                GEANT Member
            </span>
        </div>

        <div class="footer-grid">
            <div>
                <div class="footer-brand">
                    <div class="brand-logo">C</div>
                    <span class="brand-name">CesBox</span>
                </div>
                <p style="color: rgba(255,255,255,0.7); line-height: 1.6; font-size: 0.875rem;">
                    <?php p($l->t('Replacing the standard Nextcloud login screen with a living ecosystem of academic collaboration — serving Czech research since 1996.')); ?>
                </p>
            </div>

            <div>
                <h4><?php p($l->t('Security & Reliability')); ?></h4>
                <ul>
                    <li style="display: flex; align-items: flex-start; gap: 0.5rem; margin-bottom: 0.75rem; color: rgba(255,255,255,0.7); font-size: 0.875rem;">
                        <span style="color: var(--cb-fresh); margin-top: 2px;">&#128274;</span>
                        <?php p($l->t('AES-256 encryption at rest')); ?>
                    </li>
                    <li style="display: flex; align-items: flex-start; gap: 0.5rem; margin-bottom: 0.75rem; color: rgba(255,255,255,0.7); font-size: 0.875rem;">
                        <span style="color: var(--cb-fresh); margin-top: 2px;">&#128225;</span>
                        <?php p($l->t('TLS 1.3 in transit')); ?>
                    </li>
                    <li style="display: flex; align-items: flex-start; gap: 0.5rem; margin-bottom: 0.75rem; color: rgba(255,255,255,0.7); font-size: 0.875rem;">
                        <span style="color: var(--cb-fresh); margin-top: 2px;">&#128190;</span>
                        <?php p($l->t('CephFS redundancy & automated backups')); ?>
                    </li>
                </ul>
            </div>

            <div>
                <h4><?php p($l->t('CESNET Institution')); ?></h4>
                <ul>
                    <li style="display: flex; align-items: flex-start; gap: 0.5rem; margin-bottom: 0.75rem; color: rgba(255,255,255,0.7); font-size: 0.875rem;">
                        <span style="color: var(--cb-fresh); margin-top: 2px;">&#128197;</span>
                        <?php p($l->t('Serving Academia since 1996')); ?>
                    </li>
                    <li style="display: flex; align-items: flex-start; gap: 0.5rem; margin-bottom: 0.75rem; color: rgba(255,255,255,0.7); font-size: 0.875rem;">
                        <span style="color: var(--cb-fresh); margin-top: 2px;">&#128101;</span>
                        <?php p($l->t('23,853 Researchers served')); ?>
                    </li>
                    <li style="display: flex; align-items: flex-start; gap: 0.5rem; margin-bottom: 0.75rem; color: rgba(255,255,255,0.7); font-size: 0.875rem;">
                        <span style="color: var(--cb-fresh); margin-top: 2px;">&#128205;</span>
                        <?php p($l->t('Czech national infrastructure')); ?>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-legal">
            <div class="copyright">
                <div class="logo-small">C</div>
                <span>CESNET. <?php p($l->t('All rights reserved.')); ?></span>
            </div>
            <div class="links">
                <a href="#"><?php p($l->t('Privacy')); ?></a>
                <a href="#"><?php p($l->t('Terms')); ?></a>
                <a href="#"><?php p($l->t('Contact')); ?></a>
            </div>
        </div>
    </div>
</footer>
