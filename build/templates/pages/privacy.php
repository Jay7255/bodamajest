<section class="page-hero page-hero-compact">
  <div class="container">
    <h1 class="page-title">Privacy policy</h1>
    <p class="muted">Last updated: <?= e(date('j F Y')) ?></p>
  </div>
</section>

<section class="section section-tight">
  <div class="container prose prose-narrow">
    <p>This policy explains how <?= e(site('name')) ?> ("we") handles your information when you use this website. We aim to follow Zambia's Data Protection Act, 2021.</p>

    <h2>This website doesn't store your details</h2>
    <p>The booking and contact forms don't send anything to this website. When you press the button, they open WhatsApp on your phone or computer with your message written out, and nothing is sent until you press send in WhatsApp yourself.</p>

    <h2>What we receive on WhatsApp</h2>
    <p>If you send the message, we receive what you wrote (for a booking: your name, the service, how you'd like to meet, your area, the date and time that suit you and any details), plus your WhatsApp name and number. We use it only to reply to you and to arrange and carry out the work you ask for. We don't sell or share it, and we don't send marketing messages.</p>

    <h2>Storage on your device</h2>
    <p>Your light/dark theme choice is saved in your browser. We don't use cookies, advertising or tracking.</p>

    <h2>Other services</h2>
    <ul>
      <li>The website is hosted on GitHub Pages. Like any web host, GitHub may keep technical logs such as your IP address for security.</li>
      <li>Fonts are loaded from Google Fonts.</li>
      <li>The map on the contact page is loaded from Google Maps only if you press "Show map".</li>
      <li>Messages you send through WhatsApp are covered by WhatsApp's own privacy policy.</li>
    </ul>

    <h2>Your rights</h2>
    <p>You can ask us what information we hold about you from your messages, and ask us to correct or delete it. Contact us on WhatsApp or by phone at <?= e(phone_display((string) site('phones.0'))) ?><?= site('email') ? ', or by email at ' . e(site('email')) : '' ?>.</p>
  </div>
</section>
