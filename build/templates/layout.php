<?php /** @var array $meta  @var string $content */ ?>
<!doctype html>
<html lang="en" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($meta['full_title']) ?></title>
<meta name="description" content="<?= e($meta['description']) ?>">
<link rel="canonical" href="<?= e($meta['canonical']) ?>">
<?php if ($meta['noindex']): ?>
<meta name="robots" content="noindex, follow">
<?php endif; ?>
<meta property="og:site_name" content="<?= e(site('name')) ?>">
<meta property="og:type" content="<?= e($meta['type']) ?>">
<meta property="og:title" content="<?= e($meta['title'] ?: site('name')) ?>">
<meta property="og:description" content="<?= e($meta['description']) ?>">
<meta property="og:url" content="<?= e($meta['canonical']) ?>">
<meta property="og:locale" content="en_ZM">
<?php if ($meta['image']): ?>
<meta property="og:image" content="<?= e($meta['image']) ?>">
<meta property="og:image:alt" content="<?= e($meta['image_alt']) ?>">
<meta name="twitter:card" content="summary_large_image">
<?php else: ?>
<meta name="twitter:card" content="summary">
<?php endif; ?>
<meta name="theme-color" content="#f5f3ef" media="(prefers-color-scheme: light)">
<meta name="theme-color" content="#121417" media="(prefers-color-scheme: dark)">
<link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
<script>(function(d){d.className=d.className.replace('no-js','js');try{var t=localStorage.getItem('bm-theme');if(t==='dark'||t==='light')d.setAttribute('data-theme',t);}catch(e){}})(document.documentElement);</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700&family=Barlow:ital,wght@0,400;0,500;0,600;1,400&display=swap">
<link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
<?php foreach ($meta['jsonld'] as $ld): ?>
<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<?php endforeach; ?>
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<?php partial('header', ['active' => $meta['active']]); ?>
<main id="main" tabindex="-1">
<?= $content ?>
</main>
<?php partial('footer'); ?>
<a class="wa-float" href="<?= e(whatsapp_link('Hello ' . site('short_name') . ', I found you on your website.')) ?>" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp (opens WhatsApp)">
  <?= icon('whatsapp') ?>
</a>
<script src="<?= e(asset('js/site.js')) ?>" defer></script>
<?php foreach ($meta['scripts'] as $script): ?>
<script src="<?= e(asset('js/' . $script)) ?>" defer></script>
<?php endforeach; ?>
</body>
</html>
