<?php
/** @var array $featured  @var array $slides */
$serviceIcons = ['furniture' => 'sofa', 'gates' => 'gate', 'structures' => 'truss', 'construction' => 'building', 'repairs' => 'spark', 'quote' => 'ruler'];
?>
<section class="hero">
  <div class="container hero-grid">
    <div class="hero-copy">
      <p class="eyebrow"><?= e(site('trade')) ?> · <?= e(site('city')) ?>, <?= e(site('country')) ?></p>
      <h1 class="hero-title"><?= e(site('short_name')) ?><span class="hero-sub">Fabrication <span class="amp">&amp;</span> Construction</span></h1>
      <p class="lead"><?= e(site('value')) ?></p>
      <div class="btn-row">
        <a class="btn btn-primary btn-lg" href="<?= e(url('works/')) ?>">View our work <?= icon('arrow-right') ?></a>
        <a class="btn btn-outline btn-lg" href="<?= e(url('book/')) ?>"><?= icon('calendar') ?> Book us</a>
      </div>
    </div>
    <?php if ($slides): ?>
      <div class="hero-media">
        <?php partial('carousel', ['slides' => $slides, 'label' => 'Photos of our work', 'autoplay' => 5000, 'eager' => true]); ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section" id="about" aria-labelledby="about-title">
  <div class="container about-grid">
    <div class="reveal">
      <p class="eyebrow">About us</p>
      <h2 id="about-title" class="section-title">Built by hand, made to measure</h2>
      <?php foreach ((array) site('bio') as $p): ?>
        <p><?= e($p) ?></p>
      <?php endforeach; ?>
      <a class="text-link" href="<?= e(url('contact/')) ?>">Talk to us about your project <?= icon('arrow-right') ?></a>
    </div>
    <ul class="service-list" aria-label="Services">
      <?php foreach (services() as $key => $s): ?>
        <li class="service reveal">
          <span class="service-icon"><?= icon($serviceIcons[$key] ?? 'spark') ?></span>
          <span>
            <a class="service-name" href="<?= e(url('book/?service=' . rawurlencode((string) $key))) ?>"><?= e($s['label']) ?></a>
            <span class="muted"><?= e($s['text']) ?></span>
          </span>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="section section-alt" aria-labelledby="featured-title">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow">Portfolio</p>
        <h2 id="featured-title" class="section-title">Featured work</h2>
      </div>
      <a class="text-link" href="<?= e(url('works/')) ?>">See all work <?= icon('arrow-right') ?></a>
    </div>
    <?php if ($featured): ?>
      <div class="card-grid">
        <?php foreach ($featured as $work): partial('work-card', ['work' => $work]); endforeach; ?>
      </div>
    <?php else: ?>
      <?php partial('empty-state', ['title' => 'Projects coming soon', 'text' => 'Photos of recent jobs will appear here.']); ?>
    <?php endif; ?>
  </div>
</section>

<?php partial('contact-strip'); ?>
