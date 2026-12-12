<?php
/**
 * Photo slideshow. Swipe on phones, arrows/dots/thumbnails on desktop,
 * optional auto-play (pauses on hover/touch/focus, has a pause button and
 * is off for people who prefer reduced motion). Without JavaScript it is
 * still a swipeable strip of photos.
 *
 * @var array  $slides  each: path, alt, caption?, href?
 * @var string $label   accessible name, e.g. "Photos of our work"
 * @var int    $autoplay  milliseconds between slides, 0 = off
 * @var bool   $thumbs  show thumbnails instead of dots
 * @var bool   $eager   load the first photo immediately (top of page)
 */
$autoplay = (int) ($autoplay ?? 0);
$thumbs   = (bool) ($thumbs ?? false);
$eager    = (bool) ($eager ?? false);
$count    = count($slides);
$id       = 'c' . substr(md5($label . $count), 0, 6);
?>
<div class="carousel<?= $count > 1 ? '' : ' is-single' ?>" data-carousel<?= $autoplay && $count > 1 ? ' data-autoplay="' . $autoplay . '"' : '' ?> role="region" aria-roledescription="carousel" aria-label="<?= e($label) ?>">
  <div class="carousel-track" id="<?= $id ?>-track" tabindex="0" aria-label="<?= e($label) ?>, use the arrow keys to move between photos">
    <?php foreach ($slides as $i => $s): ?>
      <figure class="carousel-slide" role="group" aria-roledescription="slide" aria-label="<?= $i + 1 ?> of <?= $count ?>">
        <?php if (!empty($s['href'])): ?><a href="<?= e($s['href']) ?>" tabindex="-1"><?php endif; ?>
        <img src="<?= e(upload_url($s['path'])) ?>" alt="<?= e($s['alt']) ?>" width="1200" height="900"
             <?= $i === 0 && $eager ? 'fetchpriority="high"' : 'loading="lazy"' ?> decoding="async" draggable="false">
        <?php if (!empty($s['href'])): ?></a><?php endif; ?>
        <?php if (!empty($s['caption'])): ?>
          <figcaption>
            <?php if (!empty($s['href'])): ?><a href="<?= e($s['href']) ?>"><?= e($s['caption']) ?></a><?php else: ?><?= e($s['caption']) ?><?php endif; ?>
          </figcaption>
        <?php endif; ?>
      </figure>
    <?php endforeach; ?>
  </div>

  <?php if ($count > 1): ?>
    <div class="carousel-controls js-only">
      <button class="carousel-btn" type="button" data-carousel-prev aria-controls="<?= $id ?>-track" aria-label="Previous photo"><?= icon('chevron-left') ?></button>
      <?php if ($thumbs): ?>
        <ul class="carousel-thumbs">
          <?php foreach ($slides as $i => $s): ?>
            <li><button type="button" data-carousel-go="<?= $i ?>" aria-label="Show photo <?= $i + 1 ?>"<?= $i === 0 ? ' aria-current="true"' : '' ?>>
              <img src="<?= e(upload_url($s['path'])) ?>" alt="" width="160" height="120" loading="lazy" decoding="async">
            </button></li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <ul class="carousel-dots">
          <?php foreach ($slides as $i => $s): ?>
            <li><button type="button" data-carousel-go="<?= $i ?>" aria-label="Show photo <?= $i + 1 ?>"<?= $i === 0 ? ' aria-current="true"' : '' ?>></button></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <button class="carousel-btn" type="button" data-carousel-next aria-controls="<?= $id ?>-track" aria-label="Next photo"><?= icon('chevron-right') ?></button>
      <?php if ($autoplay): ?>
        <button class="carousel-btn carousel-pause" type="button" data-carousel-pause aria-pressed="false" aria-label="Pause slideshow">
          <svg class="icon icon-pause" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M7 5h4v14H7zM13 5h4v14h-4z"/></svg>
          <svg class="icon icon-play" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M8 5v14l11-7z"/></svg>
        </button>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>
