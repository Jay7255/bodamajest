<?php
declare(strict_types=1);

/* Helpers used by the templates. The site is built once into plain HTML
   files (see build.php), so nothing here runs on the web server. */

function site(string $key, mixed $default = null): mixed
{
    $v = $GLOBALS['SITE'];
    foreach (explode('.', $key) as $part) {
        if (!is_array($v) || !array_key_exists($part, $v)) {
            return $default;
        }
        $v = $v[$part];
    }
    return $v;
}

function services(): array
{
    return (array) site('services', []);
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function paragraphs(?string $text): string
{
    $text = trim(str_replace(["\r\n", "\r"], "\n", (string) $text));
    if ($text === '') {
        return '';
    }
    $out = '';
    foreach (preg_split("/\n\s*\n/", $text) ?: [] as $p) {
        $out .= '<p>' . nl2br(e(trim($p)), false) . '</p>';
    }
    return $out;
}

function excerpt(string $text, int $len = 160): string
{
    $text = trim(preg_replace('/\s+/u', ' ', $text) ?? '');
    if (mb_strlen($text) <= $len) {
        return $text;
    }
    return rtrim(mb_substr($text, 0, $len - 1)) . '…';
}

function slugify(string $text): string
{
    $text = preg_replace('/[^a-z0-9]+/', '-', strtolower(trim($text))) ?? '';
    return trim($text, '-') ?: 'item';
}

function phone_display(string $phone): string
{
    $digits = preg_replace('/[^\d+]/', '', $phone) ?? $phone;
    return preg_replace('/^\+260(\d{3})(\d{3})(\d{3})$/', '+260 $1 $2 $3', $digits) ?? $phone;
}

function tel_link(string $phone): string
{
    return 'tel:' . (preg_replace('/[^\d+]/', '', $phone) ?? '');
}

function whatsapp_link(string $text = ''): string
{
    $url = 'https://wa.me/' . preg_replace('/\D/', '', (string) site('whatsapp'));
    return $text === '' ? $url : $url . '?text=' . rawurlencode($text);
}

/* ---------- URLs ---------- */

/** Path on the server, e.g. url('works/') -> '/bodamajest/works/' on GitHub Pages. */
function url(string $path = ''): string
{
    return $GLOBALS['BASE_PATH'] . '/' . ltrim($path, '/');
}

/** Full address, e.g. for sharing and search engines. */
function abs_url(string $path = ''): string
{
    return $GLOBALS['BASE_URL'] . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $file = SRC_DIR . '/assets/' . ltrim($path, '/');
    $v = is_file($file) ? '?v=' . substr(md5_file($file) ?: '', 0, 8) : '';
    return url('assets/' . ltrim($path, '/')) . $v;
}

/** Photos are written to /photos/<project>/ by the build. */
function upload_url(?string $path): string
{
    return $path ? url($path) : '';
}

function work_url(array $work): string
{
    return url('works/' . $work['slug'] . '/');
}

/* ---------- Templates ---------- */

function partial(string $__name, array $__data = []): void
{
    extract($__data, EXTR_SKIP);
    require TPL_DIR . '/components/' . $__name . '.php';
}

/** Render a page template inside the layout and save it as <path>/index.html. */
function render_page(string $__path, string $__view, array $__data = [], array $__meta = []): void
{
    extract($__data, EXTR_SKIP);
    ob_start();
    require TPL_DIR . '/pages/' . $__view . '.php';
    $content = (string) ob_get_clean();

    $siteName = (string) site('name');
    $meta = $__meta + [
        'title'       => '',
        'description' => (string) site('value'),
        'canonical'   => abs_url($__path),
        'image'       => $GLOBALS['SHARE_IMAGE'] ? abs_url($GLOBALS['SHARE_IMAGE']) : '',
        'image_alt'   => $siteName,
        'type'        => 'website',
        'noindex'     => false,
        'jsonld'      => [],
        'scripts'     => [],
        'active'      => '',
    ];
    $meta['full_title'] = $meta['title'] === '' ? $siteName . ' | Lusaka, Zambia' : $meta['title'] . ' | ' . site('short_name');

    ob_start();
    require TPL_DIR . '/layout.php';
    $html = (string) ob_get_clean();

    $file = $__path === '404.html' ? OUT_DIR . '/404.html' : OUT_DIR . '/' . trim($__path, '/') . ($__path === '' ? '' : '/') . 'index.html';
    write_file($file, $html);
}

function write_file(string $file, string $contents): void
{
    if (!is_dir(dirname($file))) {
        mkdir(dirname($file), 0777, true);
    }
    file_put_contents($file, $contents);
}

/* ---------- Structured data for Google ---------- */

function business_jsonld(): array
{
    $sameAs = array_values(array_filter((array) site('social', [])));
    $ld = [
        '@context'    => 'https://schema.org',
        '@type'       => 'HomeAndConstructionBusiness',
        '@id'         => abs_url('#business'),
        'name'        => site('name'),
        'description' => site('value'),
        'url'         => abs_url(),
        'telephone'   => site('phones.0'),
        'image'       => $GLOBALS['SHARE_IMAGE'] ? abs_url($GLOBALS['SHARE_IMAGE']) : null,
        'address'     => array_filter([
            '@type'           => 'PostalAddress',
            'streetAddress'   => site('address') ?: null,
            'addressLocality' => site('city'),
            'addressCountry'  => site('country_code'),
        ]),
        'areaServed'  => site('city') . ', ' . site('country'),
        'email'       => site('email') ?: null,
        'sameAs'      => $sameAs ?: null,
        'makesOffer'  => array_map(fn ($s) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $s['label']]], array_values(services())),
    ];
    return array_filter($ld, fn ($v) => $v !== null);
}
