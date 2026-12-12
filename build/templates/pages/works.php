<?php /** @var array $works  @var array $tags  (slug => name) */ ?>
<section class="page-hero">
  <div class="container">
    <p class="eyebrow">Portfolio</p>
    <h1 class="page-title">Our work</h1>
    <p class="lead">Furniture, gates and steelwork we've built. Tap a project for photos and details.</p>
  </div>
</section>

<section class="section section-tight">
  <div class="container">
    <form class="filters js-only" role="search" aria-label="Search and filter work" data-works-filter>
      <div class="field field-search">
        <label for="f-q">Search</label>
        <div class="input-icon">
          <?= icon('search') ?>
          <input id="f-q" type="search" name="q" placeholder="e.g. gate, sofa, braai" maxlength="100" autocomplete="off">
        </div>
      </div>
      <div class="field">
        <label for="f-tag">Tag</label>
        <select id="f-tag" name="tag">
          <option value="">All tags</option>
          <?php foreach ($tags as $slug => $name): ?>
            <option value="<?= e($slug) ?>"><?= e($name) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="filters-actions">
        <button class="btn btn-ghost" type="reset">Clear</button>
      </div>
    </form>

    <p class="result-count muted" role="status" data-works-count><?= count($works) ?> <?= count($works) === 1 ? 'project' : 'projects' ?></p>

    <?php if ($works): ?>
      <div class="card-grid">
        <?php foreach ($works as $work): partial('work-card', ['work' => $work, 'headingLevel' => 'h2', 'filterable' => true]); endforeach; ?>
      </div>
      <div data-works-empty hidden>
        <?php partial('empty-state', ['icon' => 'search', 'title' => 'No projects match', 'text' => 'Try a different search word or clear the filters.']); ?>
      </div>
    <?php else: ?>
      <?php partial('empty-state', ['title' => 'Projects coming soon', 'text' => 'Photos of recent jobs will appear here.', 'ctaHref' => url('book/'), 'ctaLabel' => 'Book us']); ?>
    <?php endif; ?>
  </div>
</section>
