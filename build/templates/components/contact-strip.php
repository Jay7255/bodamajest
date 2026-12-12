<section class="contact-strip" aria-labelledby="strip-title">
  <div class="container contact-strip-inner">
    <div>
      <h2 id="strip-title" class="strip-title">Have a job in mind?</h2>
      <p>Send a photo or sketch and we'll come back with ideas and a price.</p>
    </div>
    <div class="btn-row">
      <a class="btn btn-wa" href="<?= e(whatsapp_link('Hello ' . site('short_name') . ', I would like a quotation for ')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp us</a>
      <a class="btn btn-light" href="<?= e(tel_link((string) site('phones.0'))) ?>"><?= icon('phone') ?> <?= e(phone_display((string) site('phones.0'))) ?></a>
      <a class="btn btn-ghost-light" href="<?= e(url('book/')) ?>"><?= icon('calendar') ?> Book a visit</a>
    </div>
  </div>
</section>
