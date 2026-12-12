<?php /** @var string $title  @var string $text  @var string|null $ctaHref  @var string|null $ctaLabel  @var string|null $icon */ ?>
<div class="empty-state reveal">
  <span class="empty-icon"><?= icon($icon ?? 'spark') ?></span>
  <p class="empty-title"><?= e($title) ?></p>
  <p class="muted"><?= e($text) ?></p>
  <?php if (!empty($ctaHref)): ?>
    <a class="btn btn-outline" href="<?= e($ctaHref) ?>"><?= e($ctaLabel ?? 'Continue') ?></a>
  <?php endif; ?>
</div>
