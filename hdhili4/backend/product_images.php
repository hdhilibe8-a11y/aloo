<?php
/**
 * Generates local "creative" product images (SVG data URIs) when no image_url is provided.
 * This keeps the demo self-contained (no external image hosting required).
 */

function product_image_data_uri(array $product): string
{
    $name = (string)($product['name'] ?? 'Product');
    $id = (int)($product['id'] ?? 0);

    $key = mb_strtolower($name);
    $type = 'packaging';
    if (str_contains($key, 'boîte') || str_contains($key, 'boite') || str_contains($key, 'carton')) $type = 'box';
    if (str_contains($key, 'ruban') || str_contains($key, 'adhésif') || str_contains($key, 'adhesif')) $type = 'tape';
    if (str_contains($key, 'film') || str_contains($key, 'étirable') || str_contains($key, 'etirable')) $type = 'film';

    // Stable colors per product (deterministic).
    $palette = [
        ['#22c55e', '#60a5fa'],
        ['#a78bfa', '#60a5fa'],
        ['#f59e0b', '#22c55e'],
        ['#fb7185', '#60a5fa'],
        ['#38bdf8', '#a78bfa'],
    ];
    $pair = $palette[abs($id) % count($palette)];
    [$c1, $c2] = $pair;

    $badge = strtoupper(mb_substr(preg_replace('/\s+/', ' ', trim($name)), 0, 18));
    $badge = htmlspecialchars($badge, ENT_QUOTES, 'UTF-8');

    $icon = product_svg_icon($type);
    $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="700" viewBox="0 0 1200 700">
  <defs>
    <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="{$c1}" stop-opacity="0.95"/>
      <stop offset="1" stop-color="{$c2}" stop-opacity="0.85"/>
    </linearGradient>
    <radialGradient id="glow" cx="30%" cy="20%" r="70%">
      <stop offset="0" stop-color="#ffffff" stop-opacity="0.35"/>
      <stop offset="1" stop-color="#ffffff" stop-opacity="0"/>
    </radialGradient>
    <filter id="softShadow" x="-20%" y="-20%" width="140%" height="140%">
      <feDropShadow dx="0" dy="14" stdDeviation="18" flood-color="#000" flood-opacity="0.35"/>
    </filter>
  </defs>

  <rect x="0" y="0" width="1200" height="700" rx="48" fill="url(#g)"/>
  <rect x="0" y="0" width="1200" height="700" rx="48" fill="url(#glow)"/>

  <!-- Decorative grid -->
  <g opacity="0.14">
    <path d="M0 110 H1200" stroke="#0b1220" stroke-width="2"/>
    <path d="M0 220 H1200" stroke="#0b1220" stroke-width="2"/>
    <path d="M0 330 H1200" stroke="#0b1220" stroke-width="2"/>
    <path d="M0 440 H1200" stroke="#0b1220" stroke-width="2"/>
    <path d="M0 550 H1200" stroke="#0b1220" stroke-width="2"/>
    <path d="M200 0 V700" stroke="#0b1220" stroke-width="2"/>
    <path d="M400 0 V700" stroke="#0b1220" stroke-width="2"/>
    <path d="M600 0 V700" stroke="#0b1220" stroke-width="2"/>
    <path d="M800 0 V700" stroke="#0b1220" stroke-width="2"/>
    <path d="M1000 0 V700" stroke="#0b1220" stroke-width="2"/>
  </g>

  <!-- Icon card -->
  <g transform="translate(90 120)" filter="url(#softShadow)">
    <rect x="0" y="0" width="380" height="380" rx="34" fill="rgba(11,18,32,0.55)" stroke="rgba(229,231,235,0.22)" stroke-width="2"/>
    <g transform="translate(70 70)">
      {$icon}
    </g>
  </g>

  <!-- Badge -->
  <g transform="translate(520 185)">
    <text x="0" y="0" fill="rgba(11,18,32,0.90)" font-family="ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial" font-size="54" font-weight="850" letter-spacing="1">MATÉRIEL D’EMBALLAGE</text>
    <text x="0" y="72" fill="rgba(11,18,32,0.88)" font-family="ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial" font-size="38" font-weight="750">{$badge}</text>
    <text x="0" y="128" fill="rgba(11,18,32,0.75)" font-family="ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial" font-size="22" font-weight="650">Local demo image • no external hosting</text>
  </g>
</svg>
SVG;

    return 'data:image/svg+xml;charset=utf-8,' . rawurlencode($svg);
}

function product_svg_icon(string $type): string
{
    // Stroke-based icons that look good at any size.
    $common = 'fill="none" stroke="rgba(229,231,235,0.92)" stroke-width="18" stroke-linecap="round" stroke-linejoin="round"';

    if ($type === 'tape') {
        return <<<SVG
<circle cx="120" cy="120" r="110" {$common}/>
<circle cx="120" cy="120" r="52" {$common} opacity="0.9"/>
<path d="M220 120c0 84-68 152-152 152S-84 204-84 120" {$common} opacity="0.65"/>
<path d="M240 240h110" {$common} opacity="0.85"/>
<path d="M240 280h90" {$common} opacity="0.65"/>
SVG;
    }

    if ($type === 'film') {
        return <<<SVG
<rect x="20" y="20" width="220" height="260" rx="38" {$common}/>
<path d="M60 60h140" {$common} opacity="0.7"/>
<path d="M60 110h140" {$common} opacity="0.6"/>
<path d="M60 160h140" {$common} opacity="0.55"/>
<path d="M60 210h140" {$common} opacity="0.5"/>
<path d="M260 86c44 10 74 50 74 94s-30 84-74 94" {$common} opacity="0.75"/>
SVG;
    }

    // box (default)
    return <<<SVG
<path d="M30 110l110-60 110 60v150l-110 60-110-60z" {$common}/>
<path d="M140 50v270" {$common} opacity="0.6"/>
<path d="M30 110l110 60 110-60" {$common} opacity="0.7"/>
<path d="M70 210h140" {$common} opacity="0.6"/>
SVG;
}

