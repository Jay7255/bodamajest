<?php /** @var string $shareUrl  @var string $shareTitle */
$u = rawurlencode($shareUrl);
$t = rawurlencode($shareTitle);
?>
<div class="share">
  <p class="share-label">Share this work</p>
  <ul class="share-list">
    <li><a class="share-btn" href="https://wa.me/?text=<?= rawurlencode($shareTitle . ' - ' . $shareUrl) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?><span>WhatsApp</span></a></li>
    <li><a class="share-btn" href="https://www.facebook.com/sharer/sharer.php?u=<?= $u ?>" target="_blank" rel="noopener"><?= icon('facebook') ?><span>Facebook</span></a></li>
    <li><a class="share-btn" href="https://www.linkedin.com/sharing/share-offsite/?url=<?= $u ?>" target="_blank" rel="noopener"><?= icon('linkedin') ?><span>LinkedIn</span></a></li>
    <li><a class="share-btn" href="https://twitter.com/intent/tweet?url=<?= $u ?>&amp;text=<?= $t ?>" target="_blank" rel="noopener"><?= icon('x') ?><span>X</span></a></li>
    <li class="js-only"><button class="share-btn" type="button" data-copy="<?= e($shareUrl) ?>"><?= icon('link') ?><span>Copy link</span></button></li>
    <li class="js-only" hidden data-native-share-wrap><button class="share-btn" type="button" data-native-share data-title="<?= e($shareTitle) ?>" data-url="<?= e($shareUrl) ?>"><?= icon('share') ?><span>More…</span></button></li>
  </ul>
</div>
