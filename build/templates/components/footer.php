<?php
$social = array_filter((array) site('social', []));
?>
<footer class="site-footer">
  <div class="container footer-grid">
    <div class="footer-brand">
      <a class="brand" href="<?= e(url('')) ?>">
        <?php partial('logo'); ?>
        <span class="brand-text">
          <span class="brand-name"><?= e(site('short_name')) ?></span>
          <span class="brand-trade"><?= e(site('trade')) ?></span>
        </span>
      </a>
      <p class="muted"><?= e(site('value')) ?></p>
      <?php if ($social): ?>
        <ul class="social" aria-label="Social media">
          <?php foreach ($social as $network => $href): ?>
            <li><a class="icon-btn" href="<?= e($href) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst($network)) ?> (opens in a new tab)"><?= icon($network) ?></a></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>

    <nav aria-label="Footer">
      <h2 class="footer-title">Explore</h2>
      <ul class="footer-links">
        <li><a href="<?= e(url('works/')) ?>">Our work</a></li>
        <li><a href="<?= e(url('book/')) ?>">Book us</a></li>
        <li><a href="<?= e(url('contact/')) ?>">Contact</a></li>
      </ul>
    </nav>

    <div>
      <h2 class="footer-title">Get in touch</h2>
      <ul class="footer-links">
        <?php foreach ((array) site('phones') as $phone): ?>
          <li><a href="<?= e(tel_link($phone)) ?>"><?= icon('phone') ?> <?= e(phone_display($phone)) ?></a></li>
        <?php endforeach; ?>
        <li><a href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a></li>
        <?php if (site('email')): ?>
          <li><a href="mailto:<?= e(site('email')) ?>"><?= icon('mail') ?> <?= e(site('email')) ?></a></li>
        <?php endif; ?>
        <li><span><?= icon('pin') ?> <?= e(site('address') ? site('address') . ', ' : '') ?><?= e(site('city')) ?>, <?= e(site('country')) ?></span></li>
        <?php if (site('hours')): ?>
          <li><span><?= icon('clock') ?> <?= e(site('hours')) ?></span></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>

  <div class="container footer-bottom">
    <p>&copy; <?= date('Y') ?> <?= e(site('name')) ?></p>
    <ul class="footer-legal">
      <li><a href="<?= e(url('privacy/')) ?>">Privacy</a></li>
      <li><a href="<?= e(url('terms/')) ?>">Terms</a></li>
    </ul>
  </div>
</footer>
