<?php
/** @var array $work  @var string $pageUrl */
$serviceKey = array_key_exists('furniture', services()) && stripos((string) $work['category'], 'furniture') !== false ? 'furniture' : '';
?>
<section class="page-hero page-hero-compact">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Breadcrumb">
      <ol>
        <li><a href="<?= e(url('')) ?>">Home</a></li>
        <li><a href="<?= e(url('works/')) ?>">Our work</a></li>
        <li aria-current="page"><?= e($work['title']) ?></li>
      </ol>
    </nav>
    <h1 class="page-title"><?= e($work['title']) ?></h1>
    <?php if ($work['category'] || $work['year']): ?>
      <ul class="meta-list">
        <?php if ($work['category']): ?><li><span class="badge badge-static"><?= e($work['category']) ?></span></li><?php endif; ?>
        <?php if ($work['year']): ?><li><?= icon('calendar') ?> <?= e($work['year']) ?></li><?php endif; ?>
      </ul>
    <?php endif; ?>
  </div>
</section>

<section class="section section-tight">
  <div class="container work-layout">
    <div class="work-main">
      <div class="gallery">
        <?php partial('carousel', [
            'slides' => $work['images'],
            'label'  => 'Photos of ' . $work['title'],
            'thumbs' => true,
            'eager'  => true,
        ]); ?>
      </div>

      <div class="prose">
        <?php if ($work['summary']): ?><p class="lead"><?= e($work['summary']) ?></p><?php endif; ?>
        <?= paragraphs($work['description']) ?>
      </div>

      <?php if ($work['tag_list']): ?>
        <ul class="tags" aria-label="Tags">
          <?php foreach ($work['tag_list'] as $tag): ?>
            <li><a class="tag" href="<?= e(url('works/?tag=' . rawurlencode($tag['slug']))) ?>"><?= e($tag['name']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <?php partial('share-buttons', ['shareUrl' => $pageUrl, 'shareTitle' => $work['title'] . ' - ' . site('short_name')]); ?>
    </div>

    <aside class="work-side">
      <div class="card side-card side-cta">
        <h2 class="side-title">Want something similar?</h2>
        <p class="muted">We build to your size, style and budget.</p>
        <a class="btn btn-primary btn-block" href="<?= e(url('book/?' . http_build_query(array_filter(['service' => $serviceKey, 'work' => $work['title']])))) ?>"><?= icon('calendar') ?> Book us</a>
        <a class="btn btn-wa btn-block" href="<?= e(whatsapp_link('Hello ' . site('short_name') . ', I saw "' . $work['title'] . '" on your website (' . $pageUrl . '). I would like something similar.')) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Ask on WhatsApp</a>
      </div>
    </aside>
  </div>
</section>

<?php partial('contact-strip'); ?>
