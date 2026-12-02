<?php
declare(strict_types=1);

/**
 * Sri Lanka operational map helpers.
 *
 * Projects real latitude/longitude coordinates onto the island outline
 * (viewBox 0 0 450 793) and de-overlaps pins with a small deterministic
 * force relaxation, so the Colombo corridor stays readable.
 */

require_once __DIR__ . '/functions.php';

/** Project a lat/lng onto the national map canvas. */
function sri_lanka_map_point(float $lat, float $lng): array
{
    $b = [
        'x0' => 0.257125, 'y0' => 0.260747, 'x1' => 449.417120, 'y1' => 792.260750,
        'lng0' => 79.706597, 'lng1' => 81.877419, 'lat0' => 5.949911, 'lat1' => 9.812519,
    ];
    $x = $b['x0'] + (($lng - $b['lng0']) / ($b['lng1'] - $b['lng0'])) * ($b['x1'] - $b['x0']);
    $y = $b['y0'] + (($b['lat1'] - $lat) / ($b['lat1'] - $b['lat0'])) * ($b['y1'] - $b['y0']);
    // Calibration nudge measured against the district boundaries.
    $x += 11.0;
    $y -= 2.0;
    return ['x' => round($x, 2), 'y' => round($y, 2)];
}

/** Zoomed projection for the Greater Colombo corridor (420 x 380 canvas). */
function sri_lanka_detail_point(float $lat, float $lng): array
{
    $w = ['lng0' => 79.800, 'lng1' => 80.280, 'lat0' => 6.700, 'lat1' => 7.100, 'width' => 420.0, 'height' => 380.0];
    $x = (($lng - $w['lng0']) / ($w['lng1'] - $w['lng0'])) * $w['width'];
    $y = (($w['lat1'] - $lat) / ($w['lat1'] - $w['lat0'])) * $w['height'];
    return ['x' => round($x, 2), 'y' => round($y, 2)];
}

/**
 * Lay out pins for the national map: repel neighbours, spring back to the
 * true coordinate. Returns each location with x/y (drawn) and tx/ty (true).
 */
function layout_map_pins(array $locations, float $minDistance = 34.0, int $iterations = 900): array
{
    $pins = [];
    foreach ($locations as $location) {
        $point = sri_lanka_map_point((float) $location['lat'], (float) $location['lng']);
        $pins[] = $location + ['tx' => $point['x'], 'ty' => $point['y'], 'x' => $point['x'], 'y' => $point['y']];
    }
    $count = count($pins);
    $spring = 0.0045;
    for ($iteration = 0; $iteration < $iterations; $iteration++) {
        for ($i = 0; $i < $count; $i++) {
            for ($j = $i + 1; $j < $count; $j++) {
                $dx = $pins[$j]['x'] - $pins[$i]['x'];
                $dy = $pins[$j]['y'] - $pins[$i]['y'];
                $distance = sqrt($dx * $dx + $dy * $dy);
                if ($distance >= $minDistance) {
                    continue;
                }
                if ($distance < 0.01) {
                    $angle = (($i * 7 + $j * 13) % 24) * (M_PI / 12);
                    $dx = cos($angle);
                    $dy = sin($angle);
                    $distance = 1.0;
                }
                $push = ($minDistance - $distance) / 2;
                $ux = $dx / $distance;
                $uy = $dy / $distance;
                $pins[$i]['x'] -= $ux * $push;
                $pins[$i]['y'] -= $uy * $push;
                $pins[$j]['x'] += $ux * $push;
                $pins[$j]['y'] += $uy * $push;
            }
        }
        foreach ($pins as &$pin) {
            $pin['x'] += ($pin['tx'] - $pin['x']) * $spring;
            $pin['y'] += ($pin['ty'] - $pin['y']) * $spring;
            $pin['x'] = max(8.0, min(442.0, $pin['x']));
            $pin['y'] = max(8.0, min(785.0, $pin['y']));
        }
        unset($pin);
    }
    foreach ($pins as $index => &$pin) {
        $pin['x'] = round($pin['x'], 2);
        $pin['y'] = round($pin['y'], 2);
        $pin['number'] = $index + 1;
        $pin['spread'] = abs($pin['x'] - $pin['tx']) > 0.6 || abs($pin['y'] - $pin['ty']) > 0.6;
    }
    unset($pin);

    // Label placement: keep city names from colliding near the crowded
    // south-western cluster. Each label is roughly 7px per character.
    $placed = [];
    foreach ($pins as &$pin) {
        $text = (string) ($pin['label'] ?? '');
        $w = max(38.0, mb_strlen($text) * 7.0 + 10);
        $side = 'right';
        $anchor = $pin['x'] + 10;
        $ly = $pin['y'] + 4;
        // Prefer the right side, then above / below, then the left side.
        $candidates = [
            ['right', $pin['x'] + 12, $ly, $w, 15.0],
            ['right+up', $pin['x'] + 12, $ly - 14, $w, 15.0],
            ['right+down', $pin['x'] + 12, $ly + 14, $w, 15.0],
            ['left', $pin['x'] - 12 - $w, $ly, $w, 15.0],
            ['left+up', $pin['x'] - 12 - $w, $ly - 14, $w, 15.0],
        ];
        foreach ($candidates as [$name, $lx, $ty, $cw, $ch]) {
            $box = ['x1' => $lx, 'y1' => $ty - $ch + 3, 'x2' => $lx + $cw, 'y2' => $ty + 3];
            // keep inside the map canvas
            if ($box['x1'] < 4 || $box['x2'] > 446 || $box['y1'] < 4 || $box['y2'] > 789) {
                continue;
            }
            $clash = false;
            foreach ($placed as $other) {
                if ($box['x1'] < $other['x2'] && $box['x2'] > $other['x1'] && $box['y1'] < $other['y2'] && $box['y2'] > $other['y1']) {
                    $clash = true;
                    break;
                }
            }
            if (!$clash) {
                $labelFits = true;
                $side = $name;
                $anchor = $name === 'left' || $name === 'left+up' ? $pin['x'] - 10 : $pin['x'] + 10;
                $ly = $ty;
                $placed[] = $box;
                break;
            }
        }
        if ($side === 'right' && empty($placed)) {
            $placed[] = ['x1' => $anchor, 'y1' => $ly - 10, 'x2' => $anchor + $w, 'y2' => $ly + 3];
        }
        $pin['label_x'] = round($anchor, 2);
        $pin['label_y'] = round($ly, 2);
        $pin['label_anchor'] = ($side === 'left' || $side === 'left+up') ? 'end' : 'start';
        // Near the dense Colombo corridor some labels will always collide;
        // those pins fall back to a numbered marker (name stays in the
        // tooltip + the branch card list) rather than drawing mangled text.
        $pin['show_label'] = $labelFits;
    }
    unset($pin);
    return $pins;
}

/** Live open/closed status for a branch, in Sri Lanka Standard Time. */
function branch_live_status(array $branch): array
{
    $dow = (int) date('N'); // 1 Mon .. 7 Sun
    $nowMinutes = ((int) date('G')) * 60 + (int) date('i');

    $window = null;
    if ($dow >= 1 && $dow <= 5) {
        $window = [$branch['hours_mf_open'] ?? null, $branch['hours_mf_close'] ?? null];
    } elseif ($dow === 6) {
        $window = [$branch['hours_sat_open'] ?? null, $branch['hours_sat_close'] ?? null];
    } else {
        $window = [$branch['hours_sun_open'] ?? null, $branch['hours_sun_close'] ?? null];
    }

    if (empty($window[0]) || empty($window[1])) {
        return ['is_open' => false, 'label' => 'Closed today', 'short' => 'Closed'];
    }

    [$openH, $openM] = array_map('intval', explode(':', (string) $window[0]));
    [$closeH, $closeM] = array_map('intval', explode(':', (string) $window[1]));
    $openMinutes = $openH * 60 + $openM;
    $closeMinutes = $closeH * 60 + $closeM;

    if ($nowMinutes >= $openMinutes && $nowMinutes < $closeMinutes) {
        return [
            'is_open' => true,
            'label' => 'Open now · closes ' . date('g:i A', mktime($closeH, $closeM)),
            'short' => 'Open · till ' . date('g:i A', mktime($closeH, $closeM)),
        ];
    }
    if ($nowMinutes < $openMinutes) {
        return [
            'is_open' => false,
            'label' => 'Opens today at ' . date('g:i A', mktime($openH, $openM)),
            'short' => 'Opens ' . date('g:i A', mktime($openH, $openM)),
        ];
    }
    return ['is_open' => false, 'label' => 'Closed for today', 'short' => 'Closed'];
}

/** All map locations: branches + satellite group stores. */
function map_locations(): array
{
    $branches = db_query(
        "SELECT id, slug, name, type, category, province, district, city, address, lat, lng,
                hours_mf_open, hours_mf_close, hours_sat_open, hours_sat_close, hours_sun_open, hours_sun_close
         FROM branches WHERE is_active = 1 ORDER BY sort_order, id"
    )->fetchAll();

    $locations = [];
    foreach ($branches as $b) {
        $status = branch_live_status($b);
        $locations[] = [
            'id' => $b['slug'],
            'label' => $b['city'],
            'name' => $b['name'],
            'city' => $b['city'],
            'type' => $b['type'],
            'category' => $b['category'],
            'province' => $b['province'],
            'district' => $b['district'],
            'address' => $b['address'],
            'lat' => (float) $b['lat'],
            'lng' => (float) $b['lng'],
            'is_open' => $status['is_open'],
            'status_label' => $status['label'],
            'status_short' => $status['short'] ?? $status['label'],
        ];
    }
    return $locations;
}

/**
 * Greater Colombo corridor detail map: the seven western locations that would
 * otherwise pile up on the national outline. Projects into a 420 x 380 canvas.
 */
function detail_map_pins(array $locations): array
{
    $pins = [];
    foreach ($locations as $index => $location) {
        $lat = (float) $location['lat'];
        $lng = (float) $location['lng'];
        if ($lat < 6.70 || $lat > 7.10 || $lng < 79.80 || $lng > 80.28) {
            continue;
        }
        $point = sri_lanka_detail_point($lat, $lng);
        $pins[] = $location + [
            'dx' => $point['x'],
            'dy' => $point['y'],
            'number' => $index + 1,
        ];
    }
    // De-overlap on the zoomed canvas.
    $count = count($pins);
    $min = 34.0;
    for ($iteration = 0; $iteration < 260; $iteration++) {
        for ($i = 0; $i < $count; $i++) {
            for ($j = $i + 1; $j < $count; $j++) {
                $dx = $pins[$j]['dx'] - $pins[$i]['dx'];
                $dy = $pins[$j]['dy'] - $pins[$i]['dy'];
                $distance = sqrt($dx * $dx + $dy * $dy);
                if ($distance >= $min) {
                    continue;
                }
                if ($distance < 0.01) {
                    $dx = cos($i * 1.7);
                    $dy = sin($j * 1.7);
                    $distance = 1.0;
                }
                $push = ($min - $distance) / 2;
                $ux = $dx / $distance;
                $uy = $dy / $distance;
                $pins[$i]['dx'] -= $ux * $push;
                $pins[$j]['dx'] += $ux * $push;
                $pins[$i]['dy'] -= $uy * $push;
                $pins[$j]['dy'] += $uy * $push;
            }
        }
        foreach ($pins as &$pin) {
            $pin['dx'] = max(30.0, min(390.0, $pin['dx']));
            $pin['dy'] = max(30.0, min(350.0, $pin['dy']));
        }
        unset($pin);
    }
    foreach ($pins as &$pin) {
        $pin['dx'] = round($pin['dx'], 1);
        $pin['dy'] = round($pin['dy'], 1);
        $pin['label_anchor'] = $pin['dx'] > 240 ? 'end' : 'start';
        $pin['label_dx'] = $pin['label_anchor'] === 'end' ? $pin['dx'] - 12 : $pin['dx'] + 12;
    }
    unset($pin);
    return $pins;
}
