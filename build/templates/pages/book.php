<?php
$today   = date('Y-m-d');
$maxDays = (int) site('booking_max_days', 180);
$closed  = array_map('intval', (array) site('closed_weekdays', []));
$dayNames = ['Sundays', 'Mondays', 'Tuesdays', 'Wednesdays', 'Thursdays', 'Fridays', 'Saturdays'];
?>
<section class="page-hero">
  <div class="container">
    <p class="eyebrow">Booking</p>
    <h1 class="page-title">Book us</h1>
    <p class="lead">Request a site visit, a quotation or a job. Fill in the form and it opens WhatsApp with your request ready to send.</p>
  </div>
</section>

<section class="section section-tight">
  <div class="container book-layout">
    <div class="card form-card" id="booking">
      <div class="booking-success" tabindex="-1" hidden data-wa-done>
        <span class="success-icon"><?= icon('check') ?></span>
        <h2 class="form-title">Almost done: press send in WhatsApp</h2>
        <p>WhatsApp has opened with your booking request. <strong>Press send</strong> there and we'll reply to confirm the date.</p>
        <p class="muted">WhatsApp didn't open? Use this button:</p>
        <a class="btn btn-wa" data-wa-link href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Open WhatsApp</a>
        <p><button class="text-link link-btn" type="button" data-wa-again>Change the details</button></p>
      </div>

      <noscript>
        <p class="form-status is-error">This form needs JavaScript. You can still book us directly on
          <a href="<?= e(whatsapp_link('Hello ' . site('short_name') . ', I would like to book you for ')) ?>">WhatsApp</a> or by calling
          <a href="<?= e(tel_link((string) site('phones.0'))) ?>"><?= e(phone_display((string) site('phones.0'))) ?></a>.</p>
      </noscript>

      <form data-wa-form="booking" data-whatsapp="<?= e(preg_replace('/\D/', '', (string) site('whatsapp'))) ?>"
            data-closed="<?= e(implode(',', $closed)) ?>" data-business="<?= e(site('short_name')) ?>" novalidate>
        <h2 class="form-title">Your details</h2>
        <div class="field">
          <label for="b-name">Your name</label>
          <input id="b-name" name="name" type="text" required minlength="2" maxlength="100" autocomplete="name" data-label="Name">
        </div>

        <h2 class="form-title">What do you need?</h2>
        <div class="field">
          <label for="b-service">Service</label>
          <select id="b-service" name="service" required data-label="Service">
            <option value="">Choose a service…</option>
            <?php foreach (services() as $key => $s): ?>
              <option value="<?= e($key) ?>"><?= e($s['label']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <fieldset class="field">
          <legend>How should we meet?</legend>
          <div class="choice-row">
            <label class="choice"><input type="radio" name="meeting_type" value="In person (site or workshop visit)" required checked data-label="Meeting"> <span>In person<small>Site or workshop visit</small></span></label>
            <label class="choice"><input type="radio" name="meeting_type" value="Phone or video call" data-label="Meeting"> <span>Phone or video call<small>WhatsApp, Zoom, Meet…</small></span></label>
          </div>
        </fieldset>

        <div class="field">
          <label for="b-location">Location / area <span class="optional">(optional)</span></label>
          <input id="b-location" name="location" type="text" maxlength="200" autocomplete="street-address" placeholder="e.g. Chalala, Lusaka" data-label="Location">
        </div>

        <h2 class="form-title">When suits you?</h2>
        <div class="field">
          <label for="b-date">Preferred date</label>
          <input id="b-date" name="preferred_date" type="date" required min="<?= e($today) ?>" data-max-days="<?= $maxDays ?>" data-label="Preferred date" aria-describedby="b-date-hint">
          <p class="muted small" id="b-date-hint">
            We'll confirm the exact date with you.<?php if ($closed): ?> We don't work on <?= e(implode(' or ', array_map(fn ($d) => $dayNames[$d] ?? '', $closed))) ?>.<?php endif; ?>
          </p>
        </div>

        <fieldset class="field">
          <legend>Time of day</legend>
          <div class="choice-row choice-row-3">
            <?php $first = true; foreach ((array) site('time_slots') as $label): ?>
              <label class="choice"><input type="radio" name="time_slot" value="<?= e($label) ?>"<?= $first ? ' required' : '' ?> data-label="Time"> <span><?= e($label) ?></span></label>
            <?php $first = false; endforeach; ?>
          </div>
        </fieldset>

        <div class="field">
          <label for="b-message">Tell us about the job <span class="optional">(optional)</span></label>
          <textarea id="b-message" name="message" rows="5" maxlength="2000" placeholder="Sizes, quantities, materials… You can send photos in WhatsApp too." data-label="Details"></textarea>
        </div>

        <p class="form-status is-error" role="alert" hidden data-wa-error></p>
        <button class="btn btn-wa btn-lg" type="submit"><?= icon('whatsapp') ?> Send booking on WhatsApp</button>
        <p class="muted small">Your request goes straight to our WhatsApp; this website doesn't store it. See our <a href="<?= e(url('privacy/')) ?>">privacy policy</a>.</p>
      </form>
    </div>

    <aside class="book-side">
      <div class="card side-card">
        <h2 class="side-title">What happens next</h2>
        <ol class="steps">
          <li><strong>You send the request</strong><span class="muted">WhatsApp opens with your details filled in. Just press send.</span></li>
          <li><strong>We reply to confirm</strong><span class="muted">Within 24-48 hours, to agree the date and details.</span></li>
          <li><strong>We meet and quote</strong><span class="muted">On site, at the workshop, or on a call.</span></li>
        </ol>
      </div>
      <div class="card side-card side-cta">
        <h2 class="side-title">Prefer to call?</h2>
        <p class="muted">Photos of the space or a design help us quote faster.</p>
        <?php foreach ((array) site('phones') as $phone): ?>
          <a class="btn btn-outline btn-block" href="<?= e(tel_link($phone)) ?>"><?= icon('phone') ?> <?= e(phone_display($phone)) ?></a>
        <?php endforeach; ?>
      </div>
    </aside>
  </div>
</section>
