<?php
/**
 * Chromora Shared Functions
 */

require_once __DIR__ . '/color-functions.php';

/**
 * Data is read from the JSON files in /data (walang database)
 */
function loadData(string $name): array {
    static $cache = [];
    if (!isset($cache[$name])) {
        $json = @file_get_contents(__DIR__ . '/../data/' . $name . '.json');
        $cache[$name] = json_decode($json ?: '[]', true) ?: [];
    }
    return $cache[$name];
}

function filterPalettes(array $filters = []): array {
    $search = $filters['search'] ?? '';
    $hex = !empty($filters['hex']) ? normalizeHex($filters['hex']) : '';

    return array_values(array_filter(loadData('palettes'), function ($p) use ($filters, $search, $hex) {
        if (!empty($filters['category']) && $p['category'] !== $filters['category']) return false;
        if (!empty($filters['mood']) && $p['mood'] !== $filters['mood']) return false;
        if (!empty($filters['featured']) && !$p['is_featured']) return false;
        if (!empty($filters['popular']) && !$p['is_popular']) return false;
        if ($search !== '' && stripos($p['name'] . "\n" . $p['description'] . "\n" . $p['slug'], $search) === false) return false;
        if ($hex !== '' && !in_array($hex, array_map('strtoupper', array_column($p['colors'], 'hex')), true)) return false;
        return true;
    }));
}

function getPalettes(array $filters = [], int $limit = 50, int $offset = 0): array {
    $items = filterPalettes($filters);
    $sort = $filters['sort'] ?? 'newest';

    usort($items, function ($a, $b) use ($sort) {
        if ($sort === 'alpha') return strcasecmp($a['name'], $b['name']);
        if ($sort === 'popular') return [$b['is_popular'], $a['id']] <=> [$a['is_popular'], $b['id']];
        return $b['id'] <=> $a['id'];
    });

    return array_slice($items, $offset, $limit);
}

function countPalettes(array $filters = []): int {
    return count(filterPalettes($filters));
}

function getPaletteBySlug(string $slug): ?array {
    foreach (loadData('palettes') as $p) {
        if ($p['slug'] === $slug) return $p;
    }
    return null;
}

function getRelatedPalettes(string $category, int $excludeId, int $limit = 4): array {
    $items = array_filter(getPalettes(['category' => $category], $limit + 1), fn($p) => $p['id'] !== $excludeId);
    return array_slice(array_values($items), 0, $limit);
}

function getCategories(): array {
    return ['Minimalist','Pastel','Retro','Neon','Nature','Dark','Warm','Cool','Luxury','Earth Tones','Futuristic','Vintage','Monochromatic','Gradient','Aesthetic'];
}

function getMoods(): array {
    return ['Energetic','Mysterious','Calm','Playful','Bold','Serene','Warm','Romantic','Passionate','Fresh','Elegant','Grounded','Nostalgic','Edgy','Peaceful','Opulent','Gentle','Cozy','Professional','Fun','Dramatic','Refreshing','Feminine','Focused','Creative','Inviting','Dreamy','Modern'];
}

function getColors(array $filters = [], int $limit = 100, int $offset = 0): array {
    $search = $filters['search'] ?? '';
    $hex = !empty($filters['hex']) ? normalizeHex($filters['hex']) : '';
    $categories = array_column(getColorCategories(), 'name', 'id');
    $systems = array_column(getColorSystems(), 'name', 'id');

    $items = array_filter(loadData('colors'), function ($c) use ($filters, $search, $hex) {
        if ($search !== '' && stripos($c['name'] . "\n" . $c['hex'], $search) === false) return false;
        if (!empty($filters['category_id']) && $c['category_id'] !== (int)$filters['category_id']) return false;
        if (!empty($filters['system_id']) && $c['system_id'] !== (int)$filters['system_id']) return false;
        if ($hex !== '' && strtoupper($c['hex']) !== $hex) return false;
        return true;
    });

    return array_map(function ($c) use ($categories, $systems) {
        $c['category_name'] = $categories[$c['category_id']] ?? null;
        $c['system_name'] = $systems[$c['system_id']] ?? null;
        return $c;
    }, array_slice(array_values($items), $offset, $limit));
}

function getColorSystems(): array {
    return loadData('systems');
}

function getColorCategories(): array {
    return loadData('categories');
}

function currentPage(): string {
    $script = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
    return pathinfo($script, PATHINFO_FILENAME);
}
