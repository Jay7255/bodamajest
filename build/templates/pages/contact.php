<?php
$social = array_filter((array) site('social', []));
$mapSrc = 'https://www.google.com/maps?q=' . rawurlencode((string) site('map_query')) . '&output=embed';
?>
<section class="page-hero">
  <div class="container">
    <p class="eyebrow">Contact</p>
    <h1 class="page-title">Get in touch</h1>
    <p class="lead">Call, WhatsApp or send a message. We're based in <?= e(site('city')) ?>, <?= e(site('country')) ?>.</p>
  </div>
</section>

<section class="section section-tight">
  <div class="container contact-layout">
    <div class="contact-details">
      <ul class="contact-list">
        <?php foreach ((array) site('phones') as $i => $phone): ?>
          <li>
            <span class="service-icon"><?= icon('phone') ?></span>
            <span><span class="muted small"><?= $i === 0 ? 'Call' : 'Or call' ?></span><a href="<?= e(tel_link($phone)) ?>"><?= e(phone_display($phone)) ?></a></span>
          </li>
        <?php endforeach; ?>
        <li>
          <span class="service-icon service-icon-wa"><?= icon('whatsapp') ?></span>
          <span><span class="muted small">WhatsApp</span><a href="<?= e(whatsapp_link('Hello ' . site('short_name') . ', ')) ?>" target="_blank" rel="noopener"><?= e(phone_display('+' . site('whatsapp'))) ?></a></span>
        </li>
        <?php if (site('email')): ?>
          <li>
            <span class="service-icon"><?= icon('mail') ?></span>
            <span><span class="muted small">Email</span><a href="mailto:<?= e(site('email')) ?>"><?= e(site('email')) ?></a></span>
          </li>
        <?php endif; ?>
        <li>
          <span class="service-icon"><?= icon('pin') ?></span>
          <span><span class="muted small">Location</span><?= e(site('address') ? site('address') . ', ' : '') ?><?= e(site('city')) ?>, <?= e(site('country')) ?></span>
        </li>
        <?php if (site('hours')): ?>
          <li>
            <span class="service-icon"><?= icon('clock') ?></span>
            <span><span class="muted small">Working hours</span><?= e(site('hours')) ?></span>
          </li>
        <?php endif; ?>
      </ul>

      <?php if ($social): ?>
        <ul class="social" aria-label="Social media">
          <?php foreach ($social as $network => $href): ?>
            <li><a class="icon-btn" href="<?= e($href) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst($network)) ?> (opens in a new tab)"><?= icon($network) ?></a></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <div class="map-box" data-map="<?= e($mapSrc) ?>">
        <p class="muted small">The map is loaded from Google only when you ask for it.</p>
        <button class="btn btn-outline js-only" type="button" data-map-load><?= icon('pin') ?> Show map</button>
        <noscript><a class="btn btn-outline" href="https://www.google.com/maps?q=<?= e(rawurlencode((string) site('map_query'))) ?>" target="_blank" rel="noopener">Open in Google Maps</a></noscript>
      </div>
    </div>

    <div class="card form-card" id="contact">
      <h2 class="form-title">Send a message</h2>
      <div class="booking-success" tabindex="-1" hidden data-wa-done>
        <span class="success-icon"><?= icon('check') ?></span>
        <p><strong>Press send in WhatsApp</strong> and we'll get back to you.</p>
        <a class="btn btn-wa" data-wa-link href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Open WhatsApp</a>
        <p><button class="text-link link-btn" type="button" data-wa-again>Write another message</button></p>
      </div>
      <noscript>
        <p class="muted">Message us directly on <a href="<?= e(whatsapp_link('Hello ' . site('short_name') . ', ')) ?>">WhatsApp</a>.</p>
      </noscript>
      <form data-wa-form="contact" data-whatsapp="<?= e(preg_replace('/\D/', '', (string) site('whatsapp'))) ?>" data-business="<?= e(site('short_name')) ?>" novalidate>
        <div class="field">
          <label for="m-name">Your name</label>
          <input id="m-name" name="name" type="text" required minlength="2" maxlength="100" autocomplete="name" data-label="Name">
        </div>
        <div class="field">
          <label for="m-subject">Subject <span class="optional">(optional)</span></label>
          <input id="m-subject" name="subject" type="text" maxlength="150" data-label="Subject">
        </div>
        <div class="field">
          <label for="m-message">Message</label>
          <textarea id="m-message" name="message" rows="6" required minlength="5" maxlength="3000" data-label="Message"></textarea>
        </div>
        <p class="form-status is-error" role="alert" hidden data-wa-error></p>
        <button class="btn btn-wa" type="submit"><?= icon('whatsapp') ?> Send on WhatsApp</button>
        <p class="muted small">Your message opens in WhatsApp, ready to send. This website doesn't store it.</p>
      </form>
    </div>
  </div>
</section>
