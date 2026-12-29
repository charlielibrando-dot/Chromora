<?php
/**
 * Chromora Color Utility Functions
 * Accurate color space conversions and harmony calculations
 */

/**
 * Validate HEX color
 */
function isValidHex(string $hex): bool {
    return (bool) preg_match('/^#?([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/', $hex);
}

/**
 * Normalize HEX to #RRGGBB uppercase
 */
function normalizeHex(string $hex): string {
    $hex = ltrim(trim($hex), '#');
    if (strlen($hex) === 3) {
        $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }
    return '#' . strtoupper($hex);
}

/**
 * HEX to RGB array [r, g, b]
 */
function hexToRgb(string $hex): array {
    $hex = ltrim(normalizeHex($hex), '#');
    return [
        hexdec(substr($hex, 0, 2)),
        hexdec(substr($hex, 2, 2)),
        hexdec(substr($hex, 4, 2))
    ];
}

/**
 * RGB to HEX
 */
function rgbToHex(int $r, int $g, int $b): string {
    return sprintf('#%02X%02X%02X', max(0, min(255, $r)), max(0, min(255, $g)), max(0, min(255, $b)));
}

/**
 * RGB to HSL [h, s, l] (h 0-360, s/l 0-100)
 */
function rgbToHsl(int $r, int $g, int $b): array {
    $r /= 255; $g /= 255; $b /= 255;
    $max = max($r, $g, $b);
    $min = min($r, $g, $b);
    $l = ($max + $min) / 2;
    $d = $max - $min;

    if ($d == 0) {
        $h = $s = 0;
    } else {
        $s = $l > 0.5 ? $d / (2 - $max - $min) : $d / ($max + $min);
        switch ($max) {
            case $r: $h = (($g - $b) / $d + ($g < $b ? 6 : 0)) / 6; break;
            case $g: $h = (($b - $r) / $d + 2) / 6; break;
            default: $h = (($r - $g) / $d + 4) / 6; break;
        }
    }
    return [round($h * 360), round($s * 100), round($l * 100)];
}

/**
 * HSL to RGB
 */
function hslToRgb(float $h, float $s, float $l): array {
    $h = fmod($h, 360) / 360;
    $s /= 100;
    $l /= 100;

    if ($s == 0) {
        $r = $g = $b = $l;
    } else {
        $q = $l < 0.5 ? $l * (1 + $s) : $l + $s - $l * $s;
        $p = 2 * $l - $q;
        $r = hueToRgb($p, $q, $h + 1/3);
        $g = hueToRgb($p, $q, $h);
        $b = hueToRgb($p, $q, $h - 1/3);
    }
    return [round($r * 255), round($g * 255), round($b * 255)];
}

function hueToRgb(float $p, float $q, float $t): float {
    if ($t < 0) $t += 1;
    if ($t > 1) $t -= 1;
    if ($t < 1/6) return $p + ($q - $p) * 6 * $t;
    if ($t < 1/2) return $q;
    if ($t < 2/3) return $p + ($q - $p) * (2/3 - $t) * 6;
    return $p;
}

/**
 * RGB to CMYK
 */
function rgbToCmyk(int $r, int $g, int $b): array {
    if ($r == 0 && $g == 0 && $b == 0) return [0, 0, 0, 100];
    $c = 1 - ($r / 255);
    $m = 1 - ($g / 255);
    $y = 1 - ($b / 255);
    $k = min($c, $m, $y);
    if ($k == 1) return [0, 0, 0, 100];
    $c = round((($c - $k) / (1 - $k)) * 100);
    $m = round((($m - $k) / (1 - $k)) * 100);
    $y = round((($y - $k) / (1 - $k)) * 100);
    $k = round($k * 100);
    return [$c, $m, $y, $k];
}

/**
 * Format RGB string
 */
function formatRgb(array $rgb): string {
    return $rgb[0] . ', ' . $rgb[1] . ', ' . $rgb[2];
}

/**
 * Format HSL string
 */
function formatHsl(array $hsl): string {
    return $hsl[0] . ', ' . $hsl[1] . '%, ' . $hsl[2] . '%';
}

/**
 * Format CMYK string
 */
function formatCmyk(array $cmyk): string {
    return $cmyk[0] . '%, ' . $cmyk[1] . '%, ' . $cmyk[2] . '%, ' . $cmyk[3] . '%';
}

/**
 * Get full color data from HEX
 */
function getColorData(string $hex): array {
    $hex = normalizeHex($hex);
    $rgb = hexToRgb($hex);
    $hsl = rgbToHsl($rgb[0], $rgb[1], $rgb[2]);
    $cmyk = rgbToCmyk($rgb[0], $rgb[1], $rgb[2]);
    return [
        'hex' => $hex,
        'rgb' => formatRgb($rgb),
        'rgb_arr' => $rgb,
        'hsl' => formatHsl($hsl),
        'hsl_arr' => $hsl,
        'cmyk' => formatCmyk($cmyk),
        'cmyk_arr' => $cmyk
    ];
}

/**
 * Relative luminance for WCAG
 */
function relativeLuminance(array $rgb): float {
    $channels = array_map(function ($c) {
        $c = $c / 255;
        return $c <= 0.03928 ? $c / 12.92 : pow(($c + 0.055) / 1.055, 2.4);
    }, $rgb);
    return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
}

/**
 * WCAG contrast ratio
 */
function contrastRatio(string $hex1, string $hex2): float {
    $l1 = relativeLuminance(hexToRgb($hex1));
    $l2 = relativeLuminance(hexToRgb($hex2));
    $lighter = max($l1, $l2);
    $darker = min($l1, $l2);
    return round(($lighter + 0.05) / ($darker + 0.05), 2);
}

/**
 * Generate lighter shade
 */
function lighterShade(string $hex, int $percent = 10): string {
    $hsl = rgbToHsl(...hexToRgb($hex));
    $hsl[2] = min(100, $hsl[2] + $percent);
    return rgbToHex(...hslToRgb($hsl[0], $hsl[1], $hsl[2]));
}

/**
 * Generate darker shade
 */
function darkerShade(string $hex, int $percent = 10): string {
    $hsl = rgbToHsl(...hexToRgb($hex));
    $hsl[2] = max(0, $hsl[2] - $percent);
    return rgbToHex(...hslToRgb($hsl[0], $hsl[1], $hsl[2]));
}

/**
 * Color harmony generators (based on HSL)
 */
function complementary(string $hex): array {
    $hsl = rgbToHsl(...hexToRgb($hex));
    $comp = [($hsl[0] + 180) % 360, $hsl[1], $hsl[2]];
    return [normalizeHex($hex), rgbToHex(...hslToRgb($comp[0], $comp[1], $comp[2]))];
}

function analogous(string $hex, int $count = 5): array {
    $hsl = rgbToHsl(...hexToRgb($hex));
    $colors = [];
    $step = 30;
    $start = -floor(($count - 1) / 2) * $step;
    for ($i = 0; $i < $count; $i++) {
        $h = fmod($hsl[0] + $start + $i * $step + 360, 360);
        $colors[] = rgbToHex(...hslToRgb($h, $hsl[1], $hsl[2]));
    }
    return $colors;
}

function triadic(string $hex): array {
    $hsl = rgbToHsl(...hexToRgb($hex));
    return [
        normalizeHex($hex),
        rgbToHex(...hslToRgb(($hsl[0] + 120) % 360, $hsl[1], $hsl[2])),
        rgbToHex(...hslToRgb(($hsl[0] + 240) % 360, $hsl[1], $hsl[2]))
    ];
}

function splitComplementary(string $hex): array {
    $hsl = rgbToHsl(...hexToRgb($hex));
    return [
        normalizeHex($hex),
        rgbToHex(...hslToRgb(($hsl[0] + 150) % 360, $hsl[1], $hsl[2])),
        rgbToHex(...hslToRgb(($hsl[0] + 210) % 360, $hsl[1], $hsl[2]))
    ];
}

function monochromatic(string $hex, int $count = 5): array {
    $hsl = rgbToHsl(...hexToRgb($hex));
    $colors = [];
    $step = 18;
    $startL = max(10, $hsl[2] - floor(($count - 1) / 2) * $step);
    for ($i = 0; $i < $count; $i++) {
        $l = min(95, $startL + $i * $step);
        $s = max(10, $hsl[1] - abs($i - floor($count / 2)) * 5);
        $colors[] = rgbToHex(...hslToRgb($hsl[0], $s, $l));
    }
    return $colors;
}

function tetradic(string $hex): array {
    $hsl = rgbToHsl(...hexToRgb($hex));
    return [
        normalizeHex($hex),
        rgbToHex(...hslToRgb(($hsl[0] + 90) % 360, $hsl[1], $hsl[2])),
        rgbToHex(...hslToRgb(($hsl[0] + 180) % 360, $hsl[1], $hsl[2])),
        rgbToHex(...hslToRgb(($hsl[0] + 270) % 360, $hsl[1], $hsl[2]))
    ];
}

/**
 * Generate 5-color harmonious palette
 */
function generateHarmonyPalette(string $baseHex, string $mode = 'analogous'): array {
    $baseHex = normalizeHex($baseHex);
    switch ($mode) {
        case 'complementary':
            $pair = complementary($baseHex);
            $hsl = rgbToHsl(...hexToRgb($baseHex));
            return [
                darkerShade($baseHex, 20),
                $baseHex,
                lighterShade($baseHex, 15),
                $pair[1],
                lighterShade($pair[1], 20)
            ];
        case 'triadic':
            $t = triadic($baseHex);
            return [
                darkerShade($t[0], 15),
                $t[0],
                $t[1],
                $t[2],
                lighterShade($t[2], 20)
            ];
        case 'split-complementary':
            $s = splitComplementary($baseHex);
            return [
                darkerShade($s[0], 15),
                $s[0],
                lighterShade($s[0], 20),
                $s[1],
                $s[2]
            ];
        case 'monochromatic':
            return monochromatic($baseHex, 5);
        case 'tetradic':
            $t = tetradic($baseHex);
            return array_merge($t, [lighterShade($t[0], 25)]);
        case 'analogous':
        default:
            return analogous($baseHex, 5);
    }
}

/**
 * Random base color
 */
function randomHex(): string {
    return rgbToHex(rand(0, 255), rand(0, 255), rand(0, 255));
}

/**
 * Escape for HTML output
 */
function e(?string $str): string {
    return htmlspecialchars($str ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');
}
