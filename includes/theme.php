<?php
declare(strict_types=1);

/**
 * Dynamic theme — CSS custom properties generated from the admin settings,
 * so the whole colour scheme (and fonts) can be changed from the dashboard
 * without touching any code.
 */

require_once __DIR__ . '/functions.php';

function theme_css_variables(): array
{
    $defaults = [
        'theme_primary' => '#0055ab',
        'theme_primary_dark' => '#002e87',
        'theme_primary_light' => '#0b74cf',
        'theme_accent' => '#3ac22a',
        'theme_accent_dark' => '#216f15',
        'theme_sky' => '#8cd8ff',
        'theme_bg' => '#ffffff',
        'theme_bg_alt' => '#f4f7fb',
        'theme_text' => '#0f1f38',
        'theme_text_muted' => '#5b6b82',
        'theme_border' => '#e2e8f1',
        'theme_heading_font' => "'Plus Jakarta Sans', system-ui, sans-serif",
        'theme_body_font' => "'Inter', system-ui, sans-serif",
        'theme_radius' => '14',
    ];
    $vars = [];
    foreach ($defaults as $key => $default) {
        $vars[$key] = setting($key, $default) ?: $default;
    }
    return $vars;
}

function theme_style_tag(): string
{
    $v = theme_css_variables();
    $css = ':root{'
        . '--brand:' . $v['theme_primary'] . ';'
        . '--brand-dark:' . $v['theme_primary_dark'] . ';'
        . '--brand-light:' . $v['theme_primary_light'] . ';'
        . '--accent:' . $v['theme_accent'] . ';'
        . '--accent-dark:' . $v['theme_accent_dark'] . ';'
        . '--sky:' . $v['theme_sky'] . ';'
        . '--bg:' . $v['theme_bg'] . ';'
        . '--bg-alt:' . $v['theme_bg_alt'] . ';'
        . '--text:' . $v['theme_text'] . ';'
        . '--text-muted:' . $v['theme_text_muted'] . ';'
        . '--border:' . $v['theme_border'] . ';'
        . '--font-heading:' . $v['theme_heading_font'] . ';'
        . '--font-body:' . $v['theme_body_font'] . ';'
        . '--radius:' . max(0, min(32, (int) $v['theme_radius'])) . 'px;'
        . '--grad-brand:linear-gradient(120deg,' . $v['theme_primary_dark'] . ' 0%,' . $v['theme_primary'] . ' 62%,' . $v['theme_primary_light'] . ' 100%);'
        . '--grad-accent:linear-gradient(135deg,' . $v['theme_accent'] . ' 0%,' . $v['theme_accent_dark'] . ' 100%);'
        . '}';
    return '<style id="theme-vars">' . $css . '</style>';
}

/** Preset colour schemes offered in the admin theme editor. */
function theme_presets(): array
{
    return [
        'softrings' => [
            'label' => 'Softrings Blue & Green',
            'values' => [
                'theme_primary' => '#0055ab', 'theme_primary_dark' => '#002e87', 'theme_primary_light' => '#0b74cf',
                'theme_accent' => '#3ac22a', 'theme_accent_dark' => '#216f15', 'theme_sky' => '#8cd8ff',
                'theme_bg' => '#ffffff', 'theme_bg_alt' => '#f4f7fb', 'theme_text' => '#0f1f38',
                'theme_text_muted' => '#5b6b82', 'theme_border' => '#e2e8f1',
            ],
        ],
        'ocean' => [
            'label' => 'Ocean Teal',
            'values' => [
                'theme_primary' => '#0e7490', 'theme_primary_dark' => '#164e63', 'theme_primary_light' => '#06b6d4',
                'theme_accent' => '#f59e0b', 'theme_accent_dark' => '#b45309', 'theme_sky' => '#a5f3fc',
                'theme_bg' => '#ffffff', 'theme_bg_alt' => '#f0fdfa', 'theme_text' => '#0c2b33',
                'theme_text_muted' => '#4d6a72', 'theme_border' => '#d7e8ec',
            ],
        ],
        'royal' => [
            'label' => 'Royal Purple',
            'values' => [
                'theme_primary' => '#6d28d9', 'theme_primary_dark' => '#4c1d95', 'theme_primary_light' => '#8b5cf6',
                'theme_accent' => '#ec4899', 'theme_accent_dark' => '#be185d', 'theme_sky' => '#ddd6fe',
                'theme_bg' => '#ffffff', 'theme_bg_alt' => '#faf5ff', 'theme_text' => '#2a1545',
                'theme_text_muted' => '#6b5b84', 'theme_border' => '#e9e2f5',
            ],
        ],
        'crimson' => [
            'label' => 'Crimson & Gold',
            'values' => [
                'theme_primary' => '#b91c1c', 'theme_primary_dark' => '#7f1d1d', 'theme_primary_light' => '#dc2626',
                'theme_accent' => '#d97706', 'theme_accent_dark' => '#92400e', 'theme_sky' => '#fecaca',
                'theme_bg' => '#ffffff', 'theme_bg_alt' => '#fef2f2', 'theme_text' => '#38100f',
                'theme_text_muted' => '#7a5552', 'theme_border' => '#f3dede',
            ],
        ],
        'forest' => [
            'label' => 'Forest Green',
            'values' => [
                'theme_primary' => '#15803d', 'theme_primary_dark' => '#14532d', 'theme_primary_light' => '#22c55e',
                'theme_accent' => '#0ea5e9', 'theme_accent_dark' => '#0369a1', 'theme_sky' => '#bbf7d0',
                'theme_bg' => '#ffffff', 'theme_bg_alt' => '#f0fdf4', 'theme_text' => '#0d2b18',
                'theme_text_muted' => '#4f6b58', 'theme_border' => '#d9eade',
            ],
        ],
        'slate' => [
            'label' => 'Slate & Amber',
            'values' => [
                'theme_primary' => '#334155', 'theme_primary_dark' => '#0f172a', 'theme_primary_light' => '#64748b',
                'theme_accent' => '#f59e0b', 'theme_accent_dark' => '#b45309', 'theme_sky' => '#e2e8f0',
                'theme_bg' => '#ffffff', 'theme_bg_alt' => '#f8fafc', 'theme_text' => '#0f172a',
                'theme_text_muted' => '#64748b', 'theme_border' => '#e2e8f0',
            ],
        ],
    ];
}
