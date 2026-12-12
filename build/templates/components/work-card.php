<?php
/** @var array $work  @var string|null $headingLevel  @var bool|null $filterable */
$h    = $headingLevel ?? 'h3';
$href = work_url($work);
$search = strtolower($work['title'] . ' ' . $work['category'] . ' ' . implode(' ', $work['tags']) . ' ' . $work['summary']);
?>
<article class="card work-card reveal"<?php if (!empty($filterable)): ?> data-work data-tags="<?= e(implode(' ', array_column($work['tag_list'], 'slug'))) ?>" data-search="<?= e($search) ?>"<?php endif; ?>>
  <a class="work-card-media" href="<?= e($href) ?>" tabindex="-1" aria-hidden="true">
    <img src="<?= e(upload_url($work['cover'])) ?>" alt="" width="800" height="600" loading="lazy" decoding="async">
    <?php if ($work['category']): ?><span class="badge"><?= e($work['category']) ?></span><?php endif; ?>
  </a>
  <div class="work-card-body">
    <<?= $h ?> class="work-card-title"><a href="<?= e($href) ?>"><?= e($work['title']) ?></a></<?= $h ?>>
    <?php if ($work['year']): ?><p class="work-card-meta muted"><?= e($work['year']) ?></p><?php endif; ?>
    <p class="work-card-summary"><?= e(excerpt($work['summary'], 150)) ?></p>
    <?php if ($work['tag_list']): ?>
      <ul class="tags" aria-label="Tags">
        <?php foreach ($work['tag_list'] as $tag): ?>
          <li><a class="tag" href="<?= e(url('works/?tag=' . rawurlencode($tag['slug']))) ?>"><?= e($tag['name']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</article>
