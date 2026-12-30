<?php
/**
 * PrimeTech Solutions - Public Single-Scroll Website
 */
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/helpers.php';

$pdo = getPDO();

// Compute the web base path from the script location so all URLs work
// regardless of the XAMPP folder name used.
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$basePath  = rtrim($scriptDir, '/');  // e.g. /primetech

/* â”€â”€ Fetch all dynamic data â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
// Site content
$contentRows = $pdo->query('SELECT section, title, subtitle, body FROM site_content')->fetchAll();
$content     = [];
foreach ($contentRows as $row) $content[$row['section']] = $row;

// Services
$services = $pdo->query('SELECT * FROM services ORDER BY sort_order, id')->fetchAll();

// Staff
$staff = $pdo->query('SELECT * FROM staff ORDER BY sort_order, id')->fetchAll();

// Projects
$projects = $pdo->query('SELECT * FROM projects ORDER BY sort_order, id')->fetchAll();

// Contact info
$contact = $pdo->query('SELECT * FROM contact_info LIMIT 1')->fetch();

// Hero slides
$heroSlides = $pdo->query('SELECT * FROM hero_slides WHERE is_active=1 ORDER BY sort_order, id')->fetchAll();
if (empty($heroSlides)) {
    // Fallback: build one slide from site_content hero row
    $heroSlides = [[
        'id'         => 0,
        'heading'    => $content['hero']['title']    ?? 'Empowering Your Business Through Technology',
        'subheading' => $content['hero']['subtitle'] ?? 'PrimeTech Solutions — Rwanda',
        'body'       => $content['hero']['body']     ?? '',
        'btn_label'  => 'Our Services',
        'btn_url'    => '#services',
        'btn2_label' => 'Get in Touch',
        'btn2_url'   => '#contact',
        'image'      => null,
    ]];
}

/* â”€â”€ Defaults â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
$hero     = $content['hero']      ?? ['title' => 'PrimeTech Solutions', 'subtitle' => '', 'body' => ''];
$aboutWho = $content['about_who'] ?? ['title' => 'Who We Are',  'subtitle' => '', 'body' => ''];
$aboutWhat= $content['about_what']?? ['title' => 'What We Do',  'subtitle' => '', 'body' => ''];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="PrimeTech Solutions - Innovative software, websites, and digital transformation services in Rwanda.">
<title>PrimeTech Solutions - Technology That Works</title>

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Styles -->
<link rel="stylesheet" href="<?= $basePath ?>/assets/css/custom.css">

<style>
  /* Page-level tweaks */
  .hero__scroll i { font-size: 1.1rem; }
  .project-card { display: flex; flex-direction: column; }
  /* Ensure card header band bleed correction */
  .card--service { overflow: hidden; }
</style>
</head>
<body>

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     NAVIGATION
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<nav class="nav" role="navigation" aria-label="Main navigation">
  <div class="container nav__inner">

    <a href="#home" class="nav__logo" aria-label="PrimeTech Solutions home">
      <img src="<?= $basePath ?>/assets/images/image_1.png" alt="PrimeTech Solutions" class="nav__logo-img"
           onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
      <div class="nav__logo-fallback" style="display:none;align-items:center;gap:var(--space-3);">
        <div class="nav__logo-mark">PTS</div>
        <div class="nav__logo-name">
          <strong>PrimeTech</strong>
          <span>Solutions</span>
        </div>
      </div>
    </a>

    <button class="nav__toggle" aria-label="Toggle navigation" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>

    <div class="nav__links">
      <a href="#home"     class="nav__link">Home</a>
      <a href="#about"    class="nav__link">About</a>
      <a href="#services" class="nav__link">Services</a>
      <a href="#projects" class="nav__link">Projects</a>
      <a href="#contact"  class="nav__cta">Contact Us</a>
    </div>

  </div>
</nav>


<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     SECTION 1 â€” HERO
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<!-- ======================================================
     SECTION 1 — HERO SLIDER
====================================================== -->
<section id="home" class="hero-slider" aria-label="Hero">

  <!-- Background image track -->
  <div class="hslider__bg-track" aria-hidden="true">
    <?php foreach ($heroSlides as $i => $sl): ?>
      <div class="hslider__bg <?= $i === 0 ? 'active' : '' ?>"
        <?php if (!empty($sl['image']) && file_exists(__DIR__ . '/uploads/hero/' . $sl['image'])): ?>
          style="background-image:url('<?= $basePath ?>/uploads/hero/<?= e($sl['image']) ?>')"
        <?php else: ?>
          data-bg-index="<?= $i ?>"
        <?php endif; ?>>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Dark gradient overlay -->
  <div class="hslider__overlay" aria-hidden="true"></div>

  <!-- Content slides track -->
  <div class="hslider__track">
    <?php foreach ($heroSlides as $i => $sl): ?>
    <div class="hslider__slide <?= $i === 0 ? 'active' : '' ?>"
         role="group" aria-label="Slide <?= $i + 1 ?> of <?= count($heroSlides) ?>">
      <div class="container hslider__inner">
<!-- Slide text -->
        <div class="hslider__content">
          <div class="hslider__eyebrow">
            <i class="fas fa-bolt"></i> Innovative Tech Solutions
          </div>
          <h1 class="hslider__heading">
            <?php
              $words = explode(' ', e($sl['heading']));
              $wn = count($words);
              if ($wn > 2) {
                echo implode(' ', array_slice($words, 0, $wn - 2))
                   . ' <span class="hslider__accent">'
                   . implode(' ', array_slice($words, -2))
                   . '</span>';
              } else {
                echo e($sl['heading']);
              }
            ?>
          </h1>
          <?php if (!empty($sl['subheading'])): ?>
            <p class="hslider__sub hslider__sub--strong"><?= e($sl['subheading']) ?></p>
          <?php endif; ?>
          <?php if (!empty($sl['body'])): ?>
            <p class="hslider__sub"><?= e($sl['body']) ?></p>
          <?php endif; ?>
          <div class="hslider__actions">
            <a href="<?= e($sl['btn_url'] ?: '#services') ?>" class="btn btn--accent">
              <i class="fas fa-rocket"></i> <?= e($sl['btn_label'] ?: 'Our Services') ?>
            </a>
            <?php if (!empty($sl['btn2_label'])): ?>
            <a href="<?= e($sl['btn2_url'] ?: '#contact') ?>" class="btn btn--outline hslider__btn-ghost">
              <i class="fas fa-paper-plane"></i> <?= e($sl['btn2_label']) ?>
            </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Prev / Next arrows -->
  <?php if (count($heroSlides) > 1): ?>
  <button class="hslider__arrow hslider__arrow--prev" aria-label="Previous slide">
    <i class="fas fa-chevron-left"></i>
  </button>
  <button class="hslider__arrow hslider__arrow--next" aria-label="Next slide">
    <i class="fas fa-chevron-right"></i>
  </button>
  <!-- Dot indicators -->
  <div class="hslider__dots" role="tablist" aria-label="Slide indicators">
    <?php foreach ($heroSlides as $i => $sl): ?>
      <button class="hslider__dot <?= $i === 0 ? 'active' : '' ?>"
              role="tab"
              aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
              aria-label="Go to slide <?= $i + 1 ?>"></button>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <!-- Scroll cue -->
  <div class="hero__scroll" aria-hidden="true">
    <span>Scroll</span>
    <i class="fas fa-chevron-down"></i>
  </div>

</section>


<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     SECTION 2 â€” ABOUT
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section id="about" class="section">
  <div class="container">

    <div class="section-header">
      <span class="eyebrow">About Us</span>
      <h2>Built on Expertise, Driven by Innovation</h2>
      <div class="section-divider"></div>
    </div>

    <!-- Who We Are / What We Do blocks -->
    <div class="about__blocks">

      <div class="about__block">
        <div class="about__block-icon"><i class="fas fa-building"></i></div>
        <h3><?= e($aboutWho['title']) ?></h3>
        <?php if ($aboutWho['subtitle']): ?>
          <p style="font-weight:600;color:var(--clr-cyan);margin-bottom:0.5rem;"><?= e($aboutWho['subtitle']) ?></p>
        <?php endif; ?>
        <p><?= nl2br(e($aboutWho['body'])) ?></p>
      </div>

      <div class="about__block">
        <div class="about__block-icon"><i class="fas fa-lightbulb"></i></div>
        <h3><?= e($aboutWhat['title']) ?></h3>
        <?php if ($aboutWhat['subtitle']): ?>
          <p style="font-weight:600;color:var(--clr-cyan);margin-bottom:0.5rem;"><?= e($aboutWhat['subtitle']) ?></p>
        <?php endif; ?>
        <p><?= nl2br(e($aboutWhat['body'])) ?></p>
      </div>

    </div>

    <!-- Staff -->
    <?php if ($staff): ?>
    <div class="section-header" style="margin-bottom:var(--space-10);">
      <span class="eyebrow">Our Team</span>
      <h2>Meet the People Behind PrimeTech</h2>
      <div class="section-divider"></div>
    </div>
    <div class="staff-grid">
      <?php foreach ($staff as $member): ?>
        <div class="card staff-card">
          <div class="staff-card__photo-wrap">
            <?php if ($member['image'] && file_exists(__DIR__ . '/uploads/staff/' . $member['image'])): ?>
              <img
                src="<?= $basePath ?>/uploads/staff/<?= e($member['image']) ?>"
                alt="<?= e($member['full_name']) ?>"
                class="staff-card__img">
            <?php else: ?>
              <div class="staff-card__img-placeholder" aria-hidden="true">
                <?= mb_strtoupper(mb_substr($member['full_name'], 0, 1)) ?>
              </div>
            <?php endif; ?>
          </div>
          <div class="staff-card__body">
            <div class="staff-card__name"><?= e($member['full_name']) ?></div>
            <div class="staff-card__role"><?= e($member['role']) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

  </div>
</section>


<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     SECTION 3 â€” SERVICES
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section id="services" class="section section--alt">
  <div class="container">

    <div class="section-header">
      <span class="eyebrow">What We Offer</span>
      <h2>End-to-End Digital Solutions</h2>
      <p>From concept to deployment, we build technology that solves real problems and drives measurable results.</p>
      <div class="section-divider"></div>
    </div>

    <?php if ($services): ?>
    <div class="services-grid">
      <?php foreach ($services as $svc): ?>
        <div class="card">
          <div class="card__header-band">
            <div class="card__icon">
              <i class="fas <?= e($svc['icon'] ?: 'fa-code') ?>"></i>
            </div>
            <div class="card__title"><?= e($svc['title']) ?></div>
          </div>
          <div class="card__body"><?= e($svc['description']) ?></div>
          <a href="#contact" class="card__link">
            Get this service <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
      <div class="empty-state"><i class="fas fa-cogs"></i><p>Services coming soon.</p></div>
    <?php endif; ?>

  </div>
</section>


<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     SECTION 4 â€” PROJECTS
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section id="projects" class="section">
  <div class="container">

    <div class="section-header">
      <span class="eyebrow">Our Work</span>
      <h2>Projects We're Proud Of</h2>
      <p>A selection of websites, applications, and digital products we've built for clients across Rwanda and beyond.</p>
      <div class="section-divider"></div>
    </div>

    <?php if ($projects): ?>
    <div class="projects-grid">
      <?php foreach ($projects as $proj): ?>
        <div class="card project-card">
          <div class="project-card__img-wrap">
            <?php if ($proj['image'] && file_exists(__DIR__ . '/uploads/projects/' . $proj['image'])): ?>
              <img
                src="<?= $basePath ?>/uploads/projects/<?= e($proj['image']) ?>"
                alt="<?= e($proj['title']) ?>"
                class="project-card__img">
            <?php else: ?>
              <div class="project-card__img-placeholder" aria-hidden="true">
                <i class="fas fa-image"></i>
              </div>
            <?php endif; ?>
          </div>
          <div class="project-card__content">
            <?php if ($proj['category']): ?>
              <span class="project-card__badge"><?= e($proj['category']) ?></span>
            <?php endif; ?>
            <div class="card__title"><?= e($proj['title']) ?></div>
            <?php if ($proj['description']): ?>
              <div class="card__body"><?= e(truncate($proj['description'], 140)) ?></div>
            <?php endif; ?>
            <?php if ($proj['url']): ?>
              <a href="<?= e($proj['url']) ?>" target="_blank" rel="noopener noreferrer" class="card__link mt-auto">
                View Project <i class="fas fa-external-link-alt"></i>
              </a>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
      <div class="empty-state"><i class="fas fa-folder-open"></i><p>Projects coming soon.</p></div>
    <?php endif; ?>

  </div>
</section>


<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     SECTION 5 â€” CONTACT
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<section id="contact" class="section section--alt">
  <div class="container">

    <div class="section-header">
      <span class="eyebrow">Get in Touch</span>
      <h2>Let's Build Something Great</h2>
      <p>Have a project in mind? Send us a message and we'll get back to you within 24 hours.</p>
      <div class="section-divider"></div>
    </div>

    <div class="contact__grid">

      <!-- â”€â”€ Left: Contact Details â”€â”€ -->
      <div class="contact__info">
        <div>
          <h3 class="contact__info-title">Contact Information</h3>
          <p class="contact__info-sub">Reach us through any of the channels below, or fill out the form to send a direct message.</p>
        </div>

        <?php if ($contact): ?>

          <?php if ($contact['phone']): ?>
          <a href="tel:<?= e(preg_replace('/\s+/', '', $contact['phone'])) ?>" class="contact__item">
            <div class="contact__item-icon contact__item-icon--blue">
              <i class="fas fa-phone-alt"></i>
            </div>
            <div>
              <div class="contact__item-label">Phone</div>
              <div class="contact__item-value"><?= e($contact['phone']) ?></div>
            </div>
          </a>
          <?php endif; ?>

          <?php if ($contact['email']): ?>
          <a href="https://mail.google.com/mail/?view=cm&fs=1&to=<?= urlencode($contact['email']) ?>"
             target="_blank" rel="noopener noreferrer" class="contact__item">
            <div class="contact__item-icon contact__item-icon--blue">
              <i class="fas fa-envelope"></i>
            </div>
            <div>
              <div class="contact__item-label">Email</div>
              <div class="contact__item-value"><?= e($contact['email']) ?></div>
            </div>
          </a>
          <?php endif; ?>

          <?php if ($contact['address']): ?>
          <div class="contact__item" role="button" tabindex="0" data-map-trigger="1" style="cursor:pointer;"
               aria-label="View location on map">
            <div class="contact__item-icon contact__item-icon--blue">
              <i class="fas fa-map-marker-alt"></i>
            </div>
            <div style="flex:1;">
              <div class="contact__item-label">Address</div>
              <div class="contact__item-value"><?= e($contact['address']) ?></div>
            </div>
            <i class="fas fa-map" style="color:rgba(34,211,238,0.45);font-size:var(--fs-sm);"></i>
          </div>
          <?php endif; ?>

          <?php if ($contact['whatsapp']): ?>
          <a href="https://wa.me/<?= e(preg_replace('/[^0-9]/', '', $contact['whatsapp'])) ?>"
             target="_blank" rel="noopener noreferrer" class="contact__item">
            <div class="contact__item-icon contact__item-icon--green">
              <i class="fab fa-whatsapp"></i>
            </div>
            <div>
              <div class="contact__item-label">WhatsApp</div>
              <div class="contact__item-value"><?= e($contact['whatsapp']) ?></div>
            </div>
          </a>
          <?php endif; ?>

          <?php if ($contact['x_username']): ?>
          <a href="https://x.com/<?= e(ltrim($contact['x_username'], '@')) ?>"
             target="_blank" rel="noopener noreferrer" class="contact__item">
            <div class="contact__item-icon contact__item-icon--dark">
              <i class="fab fa-x-twitter"></i>
            </div>
            <div>
              <div class="contact__item-label">X (Twitter)</div>
              <div class="contact__item-value"><?= e($contact['x_username']) ?></div>
            </div>
          </a>
          <?php endif; ?>

        <?php else: ?>
          <p class="text-muted">Contact information not configured yet.</p>
        <?php endif; ?>

      </div><!-- /.contact__info -->


      <!-- â”€â”€ Right: Message Form â”€â”€ -->
      <div class="contact__form-card">
        <h3><i class="fas fa-paper-plane" style="color:var(--clr-cyan);margin-right:0.5rem;"></i>Send Us a Message</h3>

        <div id="contact-feedback" class="alert" style="display:none;"></div>

        <form id="contact-form" action="<?= $basePath ?>/api/send_message.php" method="POST"
              novalidate style="display:flex;flex-direction:column;gap:var(--space-5);">
          <?= csrfField() ?>

          <div class="form-grid">
            <div class="form-group">
              <label class="form-label" for="cf-name">Full Names <span style="color:#e53e3e;">*</span></label>
              <input type="text" id="cf-name" name="full_name" class="form-control"
                     placeholder="Your full name" required>
            </div>
            <div class="form-group">
              <label class="form-label" for="cf-email">Email <span style="color:#e53e3e;">*</span></label>
              <input type="email" id="cf-email" name="email" class="form-control"
                     placeholder="your@email.com" required>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="cf-phone">Phone Number</label>
            <input type="tel" id="cf-phone" name="phone" class="form-control"
                   placeholder="+250 7XX XXX XXX">
          </div>

          <!-- Location cascade -->
          <div class="form-group">
            <label class="form-label">Location</label>
            <div class="form-grid">
              <!-- Province -->
              <div>
                <button type="button" id="province-btn" class="location-select-btn" data-location-btn data-placeholder="Select Province">
                  <span class="sel-value placeholder">Select Province</span>
                  <i class="fas fa-chevron-down" style="font-size:0.75rem;color:rgba(34,211,238,0.50);"></i>
                </button>
                <input type="hidden" id="province-input" name="province">
              </div>
              <!-- District -->
              <div>
                <button type="button" id="district-btn" class="location-select-btn" data-location-btn data-placeholder="Select District">
                  <span class="sel-value placeholder">Select District</span>
                  <i class="fas fa-chevron-down" style="font-size:0.75rem;color:rgba(34,211,238,0.50);"></i>
                </button>
                <input type="hidden" id="district-input" name="district">
              </div>
            </div>
            <!-- Sector (full width) -->
            <div style="margin-top:var(--space-4);">
              <button type="button" id="sector-btn" class="location-select-btn" data-location-btn data-placeholder="Select Sector">
                <span class="sel-value placeholder">Select Sector</span>
                <i class="fas fa-chevron-down" style="font-size:0.75rem;color:rgba(34,211,238,0.50);"></i>
              </button>
              <input type="hidden" id="sector-input" name="sector">
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="cf-message">Message <span style="color:#e53e3e;">*</span></label>
            <textarea id="cf-message" name="message" class="form-control"
                      placeholder="Tell us about your project or inquiryâ€¦" rows="5" required></textarea>
          </div>

          <button type="submit" class="btn btn--primary" style="justify-content:center;">
            <i class="fas fa-paper-plane"></i> Send Message
          </button>
        </form>
      </div>

    </div><!-- /.contact__grid -->
  </div>
</section>


<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     FOOTER
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<footer class="footer">
  <div class="container">
    <div class="footer__grid">

      <div>
        <div class="footer__logo-wrap">
          <img src="<?= $basePath ?>/assets/images/image_1.png" alt="PrimeTech Solutions"
               class="footer-logo-img"
               onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
          <div class="footer__logo-mark" style="display:none;">PTS</div>
        </div>
        <p class="footer__about">
          PrimeTech Solutions delivers innovative software, websites, and digital products
          that empower businesses across Rwanda and beyond.
        </p>
      </div>

      <div>
        <div class="footer__col-title">Quick Links</div>
        <ul class="footer__links">
          <li><a href="#home">Home</a></li>
          <li><a href="#about">About Us</a></li>
          <li><a href="#services">Services</a></li>
          <li><a href="#projects">Projects</a></li>
          <li><a href="#contact">Contact Us</a></li>
        </ul>
      </div>

      <div>
        <div class="footer__col-title">Contact</div>
        <ul class="footer__links">
          <?php if ($contact): ?>
            <?php if ($contact['phone']): ?>
              <li><a href="tel:<?= e(preg_replace('/\s+/','',$contact['phone'])) ?>"><?= e($contact['phone']) ?></a></li>
            <?php endif; ?>
            <?php if ($contact['email']): ?>
              <li><a href="mailto:<?= e($contact['email']) ?>"><?= e($contact['email']) ?></a></li>
            <?php endif; ?>
            <?php if ($contact['address']): ?>
              <li><span style="color:rgba(255,255,255,0.45);"><?= e($contact['address']) ?></span></li>
            <?php endif; ?>
          <?php endif; ?>
        </ul>
      </div>

    </div>

    <div class="footer__bottom">
      <span>&copy; <?= date('Y') ?> PrimeTech Solutions. All rights reserved.</span>
      <div class="footer__socials">
        <?php if ($contact && $contact['whatsapp']): ?>
          <a href="https://wa.me/<?= e(preg_replace('/[^0-9]/', '', $contact['whatsapp'])) ?>"
             target="_blank" rel="noopener" class="footer__social-link" aria-label="WhatsApp">
            <i class="fab fa-whatsapp"></i>
          </a>
        <?php endif; ?>
        <?php if ($contact && $contact['x_username']): ?>
          <a href="https://x.com/<?= e(ltrim($contact['x_username'], '@')) ?>"
             target="_blank" rel="noopener" class="footer__social-link" aria-label="X/Twitter">
            <i class="fab fa-x-twitter"></i>
          </a>
        <?php endif; ?>
        <a href="https://mail.google.com/mail/?view=cm&fs=1&to=<?= urlencode($contact['email'] ?? 'info@primetechsolutions.rw') ?>"
           target="_blank" rel="noopener" class="footer__social-link" aria-label="Email">
          <i class="fas fa-envelope"></i>
        </a>
      </div>
    </div>

  </div>
</footer>


<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
     MODALS
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->

<!-- Province Modal -->
<div id="province-modal" class="modal-overlay" role="dialog" aria-modal="true" aria-label="Select Province">
  <div class="modal">
    <div class="modal__header">
      <span class="modal__title"><i class="fas fa-map-marker-alt" style="color:var(--clr-cyan);margin-right:0.5rem;"></i>Select Province</span>
      <button class="modal__close" aria-label="Close"><i class="fas fa-times"></i></button>
    </div>
    <div class="modal__body">
      <div class="modal-list" role="listbox"></div>
    </div>
  </div>
</div>

<!-- District Modal -->
<div id="district-modal" class="modal-overlay" role="dialog" aria-modal="true" aria-label="Select District">
  <div class="modal">
    <div class="modal__header">
      <span class="modal__title"><i class="fas fa-map" style="color:var(--clr-cyan);margin-right:0.5rem;"></i>Select District</span>
      <button class="modal__close" aria-label="Close"><i class="fas fa-times"></i></button>
    </div>
    <div class="modal__body">
      <div class="modal-list" role="listbox"></div>
    </div>
  </div>
</div>

<!-- Sector Modal -->
<div id="sector-modal" class="modal-overlay" role="dialog" aria-modal="true" aria-label="Select Sector">
  <div class="modal">
    <div class="modal__header">
      <span class="modal__title"><i class="fas fa-location-dot" style="color:var(--clr-cyan);margin-right:0.5rem;"></i>Select Sector</span>
      <button class="modal__close" aria-label="Close"><i class="fas fa-times"></i></button>
    </div>
    <div class="modal__body">
      <div class="modal-list" role="listbox"></div>
    </div>
  </div>
</div>

<!-- Map Modal -->
<?php if ($contact && $contact['map_embed']): ?>
<div id="map-modal" class="modal-overlay map-modal" role="dialog" aria-modal="true" aria-label="View on Map">
  <div class="modal" style="width:min(820px,100%);">
    <div class="modal__header">
      <span class="modal__title"><i class="fas fa-map-location-dot" style="color:var(--clr-cyan);margin-right:0.5rem;"></i>Our Location</span>
      <button class="modal__close" aria-label="Close"><i class="fas fa-times"></i></button>
    </div>
    <div class="modal__body" style="padding-top:0;">
      <div class="map-iframe-wrap">
        <?php
          $embed = $contact['map_embed'];
          // If it's a URL (not iframe), wrap it
          if (strpos($embed, '<iframe') === false) {
            echo '<iframe src="' . e($embed) . '&output=embed" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" style="width:100%;height:420px;border:none;border-radius:8px;"></iframe>';
          } else {
            // Trust stored iframe (admin-entered), output as-is
            echo $embed;
          }
        ?>
      </div>
      <?php if ($contact['address']): ?>
        <p style="margin-top:1rem;font-size:var(--fs-sm);color:rgba(186,212,230,0.65);">
          <i class="fas fa-map-marker-alt" style="color:var(--clr-cyan);margin-right:0.4rem;"></i>
          <?= e($contact['address']) ?>
        </p>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php endif; ?>


<!-- Scripts -->
<script>window.APP_BASE = '<?= $basePath ?>';</script>
<script src="<?= $basePath ?>/assets/js/main.js"></script>
</body>
</html>

