<section class="page-hero page-hero-compact">
  <div class="container">
    <h1 class="page-title">Terms of use</h1>
    <p class="muted">Last updated: <?= e(date('j F Y')) ?></p>
  </div>
</section>

<section class="section section-tight">
  <div class="container prose prose-narrow">
    <h2>Using this website</h2>
    <p>This website shows the work of <?= e(site('name')) ?> and lets you send us booking requests and messages through WhatsApp.</p>

    <h2>Bookings and quotations</h2>
    <p>Sending a booking request does not create a contract. A booking is only confirmed when we reply to agree it with you. Prices, materials and delivery dates are agreed directly with you for each job.</p>

    <h2>Photos and content</h2>
    <p>Photos and text on this site belong to <?= e(site('name')) ?> unless stated otherwise. Please ask before reusing them.</p>

    <h2>Liability</h2>
    <p>We try to keep the information on this site accurate, but it's provided "as is". Details of any job are those agreed with you directly.</p>

    <h2>Questions</h2>
    <p>Contact us on <?= e(phone_display((string) site('phones.0'))) ?> or through the <a href="<?= e(url('contact/')) ?>">contact page</a>.</p>
  </div>
</section>
