<?php
declare(strict_types=1);

/*
 * Builds the website into the _site folder.
 * GitHub runs this automatically after every change (see .github/workflows/deploy.yml).
 * To try it on your own computer:  php build/build.php   then open _site/index.html
 * via a local web server (see README.md).
 */

define('SRC_DIR', dirname(__DIR__));
define('TPL_DIR', __DIR__ . '/templates');
define('OUT_DIR', SRC_DIR . '/_site');

require __DIR__ . '/lib.php';
require __DIR__ . '/icons.php';

$warnings = 0;
function warn(string $msg): void
{
    global $warnings;
    $warnings++;
    // "::warning::" makes the message show up on the GitHub Actions page.
    fwrite(STDERR, (getenv('GITHUB_ACTIONS') ? '::warning::' : 'WARNING: ') . $msg . "\n");
}

/* ---------- Settings and site address ---------- */

$GLOBALS['SITE'] = require SRC_DIR . '/settings.php';
$baseUrl = getenv('SITE_URL') ?: (string) site('url') ?: 'http://localhost:8000';
$GLOBALS['BASE_URL']  = rtrim($baseUrl, '/');
$GLOBALS['BASE_PATH'] = rtrim((string) parse_url($GLOBALS['BASE_URL'], PHP_URL_PATH), '/');

/* ---------- Start from an empty output folder ---------- */

function remove_dir(string $dir): void
{
    if (!is_dir($dir)) {
        return;
    }
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $f) {
        $f->isDir() ? rmdir($f->getPathname()) : unlink($f->getPathname());
    }
    rmdir($dir);
}
function copy_dir(string $from, string $to): void
{
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($from, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::SELF_FIRST) as $f) {
        $target = $to . '/' . substr($f->getPathname(), strlen($from) + 1);
        $f->isDir() ? @mkdir($target, 0777, true) : copy($f->getPathname(), $target);
    }
}
remove_dir(OUT_DIR);
mkdir(OUT_DIR, 0777, true);
copy_dir(SRC_DIR . '/assets', OUT_DIR . '/assets');

/* ---------- Projects ---------- */

/**
 * Reads projects/<folder>/project.txt:
 *   Title: ...            (required)
 *   Category: ...
 *   Tags: a, b, c
 *   Year: 2025
 *   Featured: yes         (shown on the home page)
 *   Hidden: yes           (left off the website)
 *   Photo 1: description of photo 1 (for blind visitors and Google)
 *   Summary:
 *   one or two sentences
 *   Description:
 *   longer text; leave an empty line between paragraphs
 */
function read_project(string $dir): ?array
{
    $folder = basename($dir);
    $txtFile = $dir . '/project.txt';
    if (!is_file($txtFile)) {
        warn("projects/$folder has no project.txt, so it was skipped.");
        return null;
    }
    $text = str_replace(["\r\n", "\r"], "\n", (string) file_get_contents($txtFile));
    $text = preg_replace('/^\xEF\xBB\xBF/', '', $text) ?? $text; // Notepad's invisible BOM

    $fields = [];
    $alts = [];
    $section = null;
    $sections = ['summary' => '', 'description' => ''];
    foreach (explode("\n", $text) as $line) {
        if (preg_match('/^\s*(summary|description)\s*:\s*(.*)$/i', $line, $m)) {
            $section = strtolower($m[1]);
            $sections[$section] .= $m[2] !== '' ? $m[2] . "\n" : '';
            continue;
        }
        if ($section !== null) {
            $sections[$section] .= $line . "\n";
            continue;
        }
        if (preg_match('/^\s*photo\s*(\d+)\s*:\s*(.*)$/i', $line, $m)) {
            $alts[(int) $m[1]] = trim($m[2]);
        } elseif (preg_match('/^\s*([a-z]+)\s*:\s*(.*)$/i', $line, $m)) {
            $fields[strtolower($m[1])] = trim($m[2]);
        }
    }

    $title = $fields['title'] ?? '';
    if ($title === '') {
        warn("projects/$folder/project.txt has no 'Title:' line, so it was skipped.");
        return null;
    }
    $yes = fn (string $k) => in_array(strtolower($fields[$k] ?? ''), ['yes', 'y', 'true', '1'], true);
    if ($yes('hidden')) {
        return null;
    }

    $photos = array_values(array_filter(scandir($dir) ?: [], fn ($f) => preg_match('/\.(jpe?g|png|webp)$/i', $f)));
    natcasesort($photos);
    $photos = array_values($photos);
    if (!$photos) {
        warn("projects/$folder has no photos (.jpg, .png or .webp), so it was skipped.");
        return null;
    }

    $slug = slugify(preg_replace('/^\d+[-_ ]*/', '', $folder) ?: $folder);
    $year = preg_match('/^\d{4}$/', $fields['year'] ?? '') ? (int) $fields['year'] : null;
    $summary = trim($sections['summary']);
    if ($summary === '') {
        warn("projects/$folder/project.txt has no Summary.");
    }

    $images = [];
    foreach ($photos as $i => $file) {
        $images[] = ['src' => "$dir/$file", 'alt' => $alts[$i + 1] ?? $title];
    }

    return [
        'folder'      => $folder,
        'slug'        => $slug,
        'title'       => $title,
        'category'    => $fields['category'] ?? '',
        'tags'        => array_values(array_unique(array_filter(array_map('trim', explode(',', $fields['tags'] ?? ''))))),
        'year'        => $year,
        'featured'    => $yes('featured'),
        'summary'     => $summary,
        'description' => trim($sections['description']),
        'images'      => $images,
    ];
}

/** Shrinks big photos to 1600px and removes hidden phone data (location, camera). */
function publish_photo(string $src, string $destNoExt): string
{
    $ext = strtolower(pathinfo($src, PATHINFO_EXTENSION));
    $ext = $ext === 'jpeg' ? 'jpg' : $ext;
    if (!function_exists('imagecreatefromstring')) {
        copy($src, "$destNoExt.$ext");
        return ".$ext";
    }
    $img = @imagecreatefromstring((string) file_get_contents($src));
    if (!$img) {
        warn('Could not read photo ' . basename(dirname($src)) . '/' . basename($src) . ', so it was copied as it is.');
        copy($src, "$destNoExt.$ext");
        return ".$ext";
    }
    if ($ext === 'jpg' && function_exists('exif_read_data')) {
        $orientation = (int) (@exif_read_data($src)['Orientation'] ?? 1);
        $angle = [3 => 180, 6 => -90, 8 => 90][$orientation] ?? 0;
        if ($angle) {
            $img = imagerotate($img, $angle, 0) ?: $img;
        }
    }
    $w = imagesx($img);
    $h = imagesy($img);
    $max = 1600;
    if (max($w, $h) > $max) {
        $r = $max / max($w, $h);
        $img = imagescale($img, (int) round($w * $r), (int) round($h * $r), IMG_BICUBIC) ?: $img;
    }
    if ($ext === 'jpg') {
        imagejpeg($img, "$destNoExt.jpg", 82);
    } elseif ($ext === 'png') {
        imagesavealpha($img, true);
        imagepng($img, "$destNoExt.png", 8);
    } else {
        imagewebp($img, "$destNoExt.webp", 82);
    }
    return ".$ext";
}

$works = [];
$seen = [];
$dirs = array_filter(glob(SRC_DIR . '/projects/*') ?: [], 'is_dir');
natcasesort($dirs);
foreach ($dirs as $dir) {
    $w = read_project($dir);
    if (!$w) {
        continue;
    }
    if (isset($seen[$w['slug']])) {
        warn("projects/{$w['folder']} has the same name as projects/{$seen[$w['slug']]}; rename one of the folders.");
        continue;
    }
    $seen[$w['slug']] = $w['folder'];

    mkdir(OUT_DIR . '/photos/' . $w['slug'], 0777, true);
    foreach ($w['images'] as $i => &$img) {
        $rel = 'photos/' . $w['slug'] . '/' . ($i + 1);
        $img['path'] = $rel . publish_photo($img['src'], OUT_DIR . '/' . $rel);
    }
    unset($img);
    $w['cover']     = $w['images'][0]['path'];
    $w['cover_alt'] = $w['images'][0]['alt'];
    $w['tag_list']  = array_map(fn ($t) => ['name' => $t, 'slug' => slugify($t)], $w['tags']);
    $works[] = $w;
}
if (!$works) {
    warn('No projects found in the projects folder.');
}

$featured = array_values(array_filter($works, fn ($w) => $w['featured']));
$GLOBALS['SHARE_IMAGE'] = ($featured[0] ?? $works[0] ?? null)['cover'] ?? '';

$tags = [];
foreach ($works as $w) {
    foreach ($w['tag_list'] as $t) {
        $tags[$t['slug']] = $t['name'];
    }
}
asort($tags, SORT_NATURAL | SORT_FLAG_CASE);

// Home page slideshow: featured projects first, then the rest (up to 8 photos).
$slides = [];
foreach (array_merge($featured, array_filter($works, fn ($w) => !$w['featured'])) as $w) {
    $slides[] = ['path' => $w['cover'], 'alt' => $w['cover_alt'], 'caption' => $w['title'], 'href' => work_url($w)];
    if (count($slides) >= 8) {
        break;
    }
}

/* ---------- Pages ---------- */

render_page('', 'home', ['featured' => array_slice($featured ?: $works, 0, 6), 'slides' => $slides], [
    'active' => 'home',
    'jsonld' => [business_jsonld()],
]);

render_page('works/', 'works', ['works' => $works, 'tags' => $tags], [
    'title'       => 'Our work',
    'description' => 'Steel furniture, gates, structures and construction work by ' . site('name') . ', ' . site('city') . '.',
    'active'      => 'works',
    'scripts'     => ['works-filter.js'],
]);

foreach ($works as $w) {
    $pageUrl = abs_url('works/' . $w['slug'] . '/');
    render_page('works/' . $w['slug'] . '/', 'work', ['work' => $w, 'pageUrl' => $pageUrl], [
        'title'       => $w['title'],
        'description' => excerpt($w['summary'], 160),
        'image'       => abs_url($w['cover']),
        'image_alt'   => $w['cover_alt'],
        'type'        => 'article',
        'active'      => 'works',
        'jsonld'      => [
            array_filter([
                '@context'    => 'https://schema.org',
                '@type'       => 'CreativeWork',
                'name'        => $w['title'],
                'description' => $w['summary'],
                'image'       => array_map(fn ($i) => abs_url($i['path']), $w['images']),
                'dateCreated' => $w['year'] ? (string) $w['year'] : null,
                'keywords'    => $w['tags'] ? implode(', ', $w['tags']) : null,
                'creator'     => ['@id' => abs_url('#business')],
                'url'         => $pageUrl,
            ]),
            [
                '@context'        => 'https://schema.org',
                '@type'           => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => abs_url()],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Our work', 'item' => abs_url('works/')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $w['title'], 'item' => $pageUrl],
                ],
            ],
        ],
    ]);
}

render_page('book/', 'book', [], [
    'title'       => 'Book us',
    'description' => 'Book a site visit, a quotation or a job with ' . site('name') . ' in ' . site('city') . '. Your request goes straight to us on WhatsApp.',
    'active'      => 'book',
    'scripts'     => ['whatsapp-forms.js'],
]);
render_page('contact/', 'contact', [], [
    'title'       => 'Contact',
    'description' => 'Call, WhatsApp or message ' . site('name') . ', ' . site('city') . ', ' . site('country') . '.',
    'active'      => 'contact',
    'scripts'     => ['whatsapp-forms.js'],
]);
render_page('privacy/', 'privacy', [], ['title' => 'Privacy policy']);
render_page('terms/', 'terms', [], ['title' => 'Terms of use']);
render_page('404.html', '404', [], ['title' => 'Page not found', 'noindex' => true, 'canonical' => abs_url()]);

/* ---------- Search engines ---------- */

$today = date('Y-m-d');
$urls = [['', '1.0'], ['works/', '0.9'], ['book/', '0.8'], ['contact/', '0.7'], ['privacy/', '0.2'], ['terms/', '0.2']];
foreach ($works as $w) {
    $urls[] = ['works/' . $w['slug'] . '/', '0.8'];
}
$xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
foreach ($urls as [$path, $prio]) {
    $xml .= '  <url><loc>' . e(abs_url($path)) . "</loc><lastmod>$today</lastmod><priority>$prio</priority></url>\n";
}
write_file(OUT_DIR . '/sitemap.xml', $xml . "</urlset>\n");
write_file(OUT_DIR . '/robots.txt', "User-agent: *\nAllow: /\n\nSitemap: " . abs_url('sitemap.xml') . "\n");
write_file(OUT_DIR . '/.nojekyll', '');

echo 'Built ' . count($works) . ' projects into _site for ' . $GLOBALS['BASE_URL'] . ($warnings ? " ($warnings warnings)" : '') . "\n";
