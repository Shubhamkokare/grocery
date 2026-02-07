<?php
use App\Models\Setting;

if (!function_exists('pointInPolygon')) {

    function pointInPolygon(array $point, $polygon)
    {
        // If polygon stored as JSON
        if (is_string($polygon)) {
            $polygon = json_decode($polygon, true);
        }

        if (!is_array($polygon)) {
            return false;
        }

        $x = $point['lng'];
        $y = $point['lat'];

        $inside = false;
        $count = count($polygon);

        for ($i = 0, $j = $count - 1; $i < $count; $j = $i++) {
            $xi = $polygon[$i]['lng'];
            $yi = $polygon[$i]['lat'];
            $xj = $polygon[$j]['lng'];
            $yj = $polygon[$j]['lat'];

            $intersect = (($yi > $y) !== ($yj > $y))
                && ($x < ($xj - $xi) * ($y - $yi) / ($yj - $yi) + $xi);

            if ($intersect) {
                $inside = !$inside;
            }
        }

        return $inside;
    }
}

if (! function_exists('setting')) {
    function setting($key, $default = null) {
        return cache()->remember(
            "setting_{$key}",
            3600,
            fn () => Setting::where('key', $key)->value('value') ?? $default
        );
    }
}
