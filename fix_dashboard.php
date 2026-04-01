<?php

$content = file_get_contents('app/Http/Controllers/DashboardController.php');

// Replace the incorrect column name
$content = str_replace(
    "        \$statuses = Guidance::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();",
    "        \$statuses = Guidance::selectRaw('status_request, COUNT(*) as count')
            ->groupBy('status_request')
            ->pluck('count', 'status_request')
            ->toArray();",
    $content
);

file_put_contents('app/Http/Controllers/DashboardController.php', $content);

echo "DashboardController fixed successfully!\n";
