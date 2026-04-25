<?php
require_once __DIR__ . '/config.php';

/**
 * Read all cars from the JSON store.
 *
 * Each car is an associative array with keys:
 *   id, slug, brand, model, variant, year, month, km, fuel, gearbox,
 *   power_hk, body, color, doors, price, tag, category, description,
 *   images[], thumbs[], created, updated.
 */
function ob_load_cars(): array {
    if (!is_file(OB_CARS_DB)) {
        return [];
    }
    $raw = file_get_contents(OB_CARS_DB);
    $data = json_decode($raw, true);
    if (!is_array($data)) return [];
    return $data;
}

function ob_save_cars(array $cars): void {
    if (!is_dir(OB_DATA)) {
        @mkdir(OB_DATA, 0775, true);
    }
    file_put_contents(
        OB_CARS_DB,
        json_encode(array_values($cars), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
}

function ob_find_car_by_slug(string $slug): ?array {
    foreach (ob_load_cars() as $car) {
        if (($car['slug'] ?? '') === $slug) {
            return $car;
        }
    }
    return null;
}

function ob_find_car_by_id(string $id): ?array {
    foreach (ob_load_cars() as $car) {
        if (($car['id'] ?? '') === $id) {
            return $car;
        }
    }
    return null;
}

function ob_slugify(string $text): string {
    $text = mb_strtolower($text, 'UTF-8');
    $text = strtr($text, [
        'æ' => 'ae', 'ø' => 'oe', 'å' => 'aa',
        'Æ' => 'ae', 'Ø' => 'oe', 'Å' => 'aa',
        'ä' => 'ae', 'ö' => 'oe', 'ü' => 'ue',
    ]);
    $text = preg_replace('~[^\pL0-9]+~u', '-', $text);
    $text = trim($text, '-');
    $text = preg_replace('~[^a-z0-9-]+~', '', $text);
    return $text ?: 'bil';
}

function ob_unique_slug(string $base, ?string $excludeId = null): string {
    $cars = ob_load_cars();
    $slug = $base;
    $i = 2;
    while (true) {
        $clash = false;
        foreach ($cars as $car) {
            if (($car['slug'] ?? '') === $slug && ($car['id'] ?? '') !== $excludeId) {
                $clash = true;
                break;
            }
        }
        if (!$clash) return $slug;
        $slug = $base . '-' . $i;
        $i++;
    }
}

function ob_new_id(): string {
    return bin2hex(random_bytes(8));
}

function ob_format_kr(?int $n): string {
    if ($n === null || $n === '') return '–';
    return number_format($n, 0, ',', '.') . ' kr.';
}

function ob_format_km(?int $n): string {
    if ($n === null || $n === '') return '–';
    return number_format($n, 0, ',', '.') . ' km';
}

/**
 * Categorise a car heuristically into the same buckets the front-end
 * filter exposes (familie, forste, miljo, luksus, dagligdag).
 */
function ob_auto_category(array $car): array {
    $cats = ['dagligdag'];
    $price = (int)($car['price'] ?? 0);
    $year  = (int)($car['year']  ?? 0);
    $fuel  = strtolower((string)($car['fuel'] ?? ''));
    $body  = strtolower((string)($car['body'] ?? ''));
    $brand = strtolower((string)($car['brand'] ?? ''));

    if (in_array($fuel, ['hybrid', 'el', 'elektrisk', 'plug-in hybrid'], true)) {
        $cats[] = 'miljo';
    }
    if ($price <= 80000 || in_array($brand, ['suzuki', 'kia', 'hyundai', 'seat', 'chevrolet'], true)) {
        $cats[] = 'forste';
    }
    if (in_array($body, ['stationcar', 'mpv', 'suv'], true)) {
        $cats[] = 'familie';
    }
    if ($price >= 200000 || in_array($brand, ['mercedes', 'bmw', 'audi', 'volvo', 'porsche', 'jaguar'], true)) {
        $cats[] = 'luksus';
    }
    return array_values(array_unique($cats));
}

/**
 * Build a sanitised car record from raw input (admin form).
 * Returns [car, errors].
 */
function ob_make_car_from_input(array $input, ?array $existing = null): array {
    $errors = [];
    $get = function ($key, $default = '') use ($input) {
        return isset($input[$key]) ? trim((string)$input[$key]) : $default;
    };

    $brand   = $get('brand');
    $model   = $get('model');
    $variant = $get('variant');
    $year    = (int)$get('year');
    $month   = (int)$get('month');
    $km      = (int)preg_replace('/\D+/', '', $get('km'));
    $price   = (int)preg_replace('/\D+/', '', $get('price'));
    $fuel    = $get('fuel');
    $gearbox = $get('gearbox');
    $power   = (int)preg_replace('/\D+/', '', $get('power_hk'));
    $body    = $get('body');
    $color   = $get('color');
    $doors   = (int)$get('doors');
    $tag     = $get('tag');
    $desc    = $get('description');
    $cats    = $get('category');
    if (!$brand)  $errors[] = 'Mærke mangler.';
    if (!$model)  $errors[] = 'Model mangler.';
    if ($year < 1950 || $year > (int)date('Y') + 1) $errors[] = 'Årgang er ugyldig.';
    if ($price <= 0) $errors[] = 'Pris er ugyldig.';
    if (!$fuel)   $errors[] = 'Brændstof mangler.';
    if (!$gearbox) $errors[] = 'Gearkasse mangler.';

    $title = trim("$brand $model");
    $base_slug = ob_slugify($title . ' ' . $variant);
    $slug = $existing['slug'] ?? ob_unique_slug($base_slug, $existing['id'] ?? null);

    $category_arr = $cats
        ? array_values(array_unique(array_filter(array_map('trim', explode(',', $cats)))))
        : [];

    $car = [
        'id'          => $existing['id'] ?? ob_new_id(),
        'slug'        => $slug,
        'brand'       => $brand,
        'model'       => $model,
        'variant'     => $variant,
        'title'       => $title,
        'year'        => $year ?: null,
        'month'       => $month ?: null,
        'km'          => $km ?: null,
        'price'       => $price ?: null,
        'fuel'        => $fuel,
        'gearbox'     => $gearbox,
        'power_hk'    => $power ?: null,
        'body'        => $body,
        'color'       => $color,
        'doors'       => $doors ?: null,
        'tag'         => $tag,
        'description' => $desc,
        'images'      => $existing['images'] ?? [],
        'thumbs'      => $existing['thumbs'] ?? [],
        'created'     => $existing['created'] ?? date('c'),
        'updated'     => date('c'),
    ];

    $car['category'] = $category_arr ?: ob_auto_category($car);

    return [$car, $errors];
}

/**
 * Resize + compress an uploaded image into both a full-size and
 * thumb version inside the car's upload folder.
 *
 * Returns [full_relative, thumb_relative] paths (relative to site root)
 * or null on failure.
 */
function ob_save_uploaded_image(string $tmpPath, string $origName, string $carId): ?array {
    if (!is_file($tmpPath)) return null;

    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
    if (!in_array($ext, OB_ALLOWED_IMAGE_EXT, true)) return null;

    $type = @exif_imagetype($tmpPath);
    if (!$type) return null;

    $dir = OB_UPLOADS . '/' . $carId;
    if (!is_dir($dir)) @mkdir($dir, 0775, true);
    $thumbDir = $dir . '/thumbs';
    if (!is_dir($thumbDir)) @mkdir($thumbDir, 0775, true);

    $name = bin2hex(random_bytes(4)) . '-' . time();
    $fullName = $name . '.jpg';
    $fullPath = $dir . '/' . $fullName;
    $thumbPath = $thumbDir . '/' . $fullName;

    $src = match ($type) {
        IMAGETYPE_JPEG => @imagecreatefromjpeg($tmpPath),
        IMAGETYPE_PNG  => @imagecreatefrompng($tmpPath),
        IMAGETYPE_WEBP => @imagecreatefromwebp($tmpPath),
        default        => null,
    };
    if (!$src) return null;

    $w = imagesx($src);
    $h = imagesy($src);

    $resize = function ($src, int $w, int $h, int $maxDim) {
        if (max($w, $h) <= $maxDim) {
            $dst = imagecreatetruecolor($w, $h);
            imagecopy($dst, $src, 0, 0, 0, 0, $w, $h);
            return [$dst, $w, $h];
        }
        $r = $maxDim / max($w, $h);
        $nw = (int)round($w * $r);
        $nh = (int)round($h * $r);
        $dst = imagecreatetruecolor($nw, $nh);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
        return [$dst, $nw, $nh];
    };

    [$big, ,]   = $resize($src, $w, $h, 1600);
    [$thumb, ,] = $resize($src, $w, $h, 600);
    imagejpeg($big,   $fullPath,  82);
    imagejpeg($thumb, $thumbPath, 78);
    imagedestroy($src);
    imagedestroy($big);
    imagedestroy($thumb);

    return [
        OB_UPLOADS_URL . '/' . $carId . '/' . $fullName,
        OB_UPLOADS_URL . '/' . $carId . '/thumbs/' . $fullName,
    ];
}

function ob_delete_image_from_car(array &$car, string $relPath): void {
    foreach (['images', 'thumbs'] as $key) {
        if (!isset($car[$key]) || !is_array($car[$key])) continue;
        foreach ($car[$key] as $i => $p) {
            if ($p === $relPath) {
                $abs = OB_ROOT . '/' . ltrim($p, '/');
                @unlink($abs);
                array_splice($car[$key], $i, 1);
            }
        }
    }
    // Also remove the matching thumb when a full image is dropped.
    $thumbRel = preg_replace('~/([^/]+)$~', '/thumbs/$1', $relPath);
    foreach (['images', 'thumbs'] as $key) {
        foreach ($car[$key] ?? [] as $i => $p) {
            if ($p === $thumbRel) {
                $abs = OB_ROOT . '/' . ltrim($p, '/');
                @unlink($abs);
                array_splice($car[$key], $i, 1);
            }
        }
    }
}

/**
 * Apply the public listing filter (used by biler.php).
 *
 * $f keys: q, brand, fuel, gearbox, year_min, year_max,
 *          price_min, price_max, km_max, sort
 */
function ob_filter_cars(array $cars, array $f): array {
    $q = mb_strtolower(trim((string)($f['q'] ?? '')));
    $brand = trim((string)($f['brand'] ?? ''));
    $fuel = trim((string)($f['fuel'] ?? ''));
    $gear = trim((string)($f['gearbox'] ?? ''));
    $cat = trim((string)($f['category'] ?? ''));
    $yMin = (int)($f['year_min'] ?? 0);
    $yMax = (int)($f['year_max'] ?? 0);
    $pMin = (int)($f['price_min'] ?? 0);
    $pMax = (int)($f['price_max'] ?? 0);
    $kMax = (int)($f['km_max'] ?? 0);

    $out = array_filter($cars, function ($c) use ($q, $brand, $fuel, $gear, $cat, $yMin, $yMax, $pMin, $pMax, $kMax) {
        if ($q !== '') {
            $hay = mb_strtolower(($c['brand'] ?? '') . ' ' . ($c['model'] ?? '') . ' ' . ($c['variant'] ?? ''));
            if (mb_strpos($hay, $q) === false) return false;
        }
        if ($brand !== '' && strcasecmp($c['brand'] ?? '', $brand) !== 0) return false;
        if ($fuel  !== '' && strcasecmp($c['fuel']  ?? '', $fuel)  !== 0) return false;
        if ($gear  !== '' && strcasecmp($c['gearbox'] ?? '', $gear) !== 0) return false;
        if ($cat   !== '' && !in_array($cat, $c['category'] ?? [], true)) return false;
        if ($yMin && (int)($c['year'] ?? 0) < $yMin) return false;
        if ($yMax && (int)($c['year'] ?? 0) > $yMax) return false;
        if ($pMin && (int)($c['price'] ?? 0) < $pMin) return false;
        if ($pMax && (int)($c['price'] ?? 0) > $pMax) return false;
        if ($kMax && (int)($c['km']    ?? 0) > $kMax) return false;
        return true;
    });

    $sort = (string)($f['sort'] ?? 'newest');
    usort($out, function ($a, $b) use ($sort) {
        return match ($sort) {
            'oldest'      => ((int)($a['year']  ?? 0)) <=> ((int)($b['year']  ?? 0)),
            'price_asc'   => ((int)($a['price'] ?? 0)) <=> ((int)($b['price'] ?? 0)),
            'price_desc'  => ((int)($b['price'] ?? 0)) <=> ((int)($a['price'] ?? 0)),
            'km_asc'      => ((int)($a['km']    ?? 0)) <=> ((int)($b['km']    ?? 0)),
            'km_desc'     => ((int)($b['km']    ?? 0)) <=> ((int)($a['km']    ?? 0)),
            default       => ((int)($b['year']  ?? 0)) <=> ((int)($a['year']  ?? 0)), // newest
        };
    });

    return array_values($out);
}

/**
 * Distinct lookup helpers used to populate the front-end filter UI.
 */
function ob_distinct(array $cars, string $field): array {
    $out = [];
    foreach ($cars as $c) {
        $v = trim((string)($c[$field] ?? ''));
        if ($v !== '') $out[$v] = true;
    }
    $list = array_keys($out);
    sort($list, SORT_NATURAL | SORT_FLAG_CASE);
    return $list;
}
