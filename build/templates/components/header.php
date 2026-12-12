<?php
/** @var string $active */
$nav = [
    'home'    => ['Home', ''],
    'works'   => ['Our work', 'works/'],
    'contact' => ['Contact', 'contact/'],
];
?>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="<?= e(url('')) ?>">
      <?php partial('logo'); ?>
      <span class="brand-text">
        <span class="brand-name"><?= e(site('short_name')) ?></span>
        <span class="brand-trade"><?= e(site('trade')) ?></span>
      </span>
    </a>

    <div class="header-actions">
      <button class="icon-btn theme-toggle js-only" type="button" aria-label="Switch to dark mode" aria-pressed="false">
        <?= icon('moon', 'icon icon-moon') ?><?= icon('sun', 'icon icon-sun') ?>
      </button>
      <button class="icon-btn nav-toggle js-only" type="button" aria-expanded="false" aria-controls="site-nav">
        <span class="sr-only">Menu</span>
        <?= icon('menu', 'icon icon-open') ?><?= icon('close', 'icon icon-close') ?>
      </button>
    </div>

    <nav id="site-nav" class="site-nav" aria-label="Main">
      <ul>
        <?php foreach ($nav as $key => [$label, $href]): ?>
          <li><a href="<?= e(url($href)) ?>"<?= $active === $key ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
        <?php endforeach; ?>
      </ul>
      <a class="btn btn-primary btn-sm" href="<?= e(url('book/')) ?>"<?= $active === 'book' ? ' aria-current="page"' : '' ?>>Book us</a>
    </nav>
  </div>
</header>
