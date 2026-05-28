<?php
header('Content-Type: application/json');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
error_reporting(E_ALL); 
ini_set('display_errors', 0);

function calculateRoadMetrics($lat1, $lon1, $lat2, $lon2) {
    $earthRadius = 6371;
    $dLat = deg2rad($lat2 - $lat1); 
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat/2)**2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2)**2;
    $flatDistance = $earthRadius * (2 * atan2(sqrt($a), sqrt(1-$a)));
    
    return [
        'distance' => round($flatDistance, 2), 
        'time' => round($flatDistance * 2) 
    ];
}

$sunquickHQ = [
    'name' => 'Sunquick Lanka Pvt Ltd (HQ)',
    'lat'  => 6.8450, 
    'lng'  => 80.0543
];

$rawTickets = [
    ['name' => 'Colombo Field Office (Job #101)', 'latitude' => 6.9271, 'longitude' => 79.8612],
    ['name' => 'Kaduwela Branch Depot (Job #102)', 'latitude' => 6.9344, 'longitude' => 79.9841],
    ['name' => 'Malabe Service Center (Job #103)', 'latitude' => 6.9060, 'longitude' => 79.9696],
    ['name' => 'Moratuwa Client Site (Job #104)', 'latitude' => 6.7730, 'longitude' => 79.8816],
    ['name' => 'Homagama Distribution Node (Job #105)', 'latitude' => 6.8412, 'longitude' => 80.0035]
];

$optimizedPath = [];
$currentPosition = $sunquickHQ;
$totalDistanceAccumulated = 0;
$totalTimeAccumulated = 0;

while (count($rawTickets) > 0) {
    $nearestTargetIndex = -1;
    $shortestLegDistance = PHP_INT_MAX;
    $targetLegMetrics = ['distance' => 0, 'time' => 0];

    foreach ($rawTickets as $index => $candidateNode) {
        $metrics = calculateRoadMetrics(
            $currentPosition['lat'], $currentPosition['lng'],
            $candidateNode['latitude'], $candidateNode['longitude']
        );

        if ($metrics['distance'] < $shortestLegDistance) {
            $shortestLegDistance = $metrics['distance'];
            $nearestTargetIndex = $index;
            $targetLegMetrics = $metrics;
        }
    }

    if ($nearestTargetIndex === -1) break;

    $selectedNode = $rawTickets[$nearestTargetIndex];
    $selectedNode['leg_distance'] = round($targetLegMetrics['distance'], 2);
    $selectedNode['leg_time'] = $targetLegMetrics['time'];

    $totalDistanceAccumulated += $targetLegMetrics['distance'];
    $totalTimeAccumulated     += $targetLegMetrics['time'];

    $optimizedPath[] = $selectedNode;

    $currentPosition = [
        'lat' => $selectedNode['latitude'],
        'lng' => $selectedNode['longitude']
    ];

    array_splice($rawTickets, $nearestTargetIndex, 1);
}

echo json_encode([
    'status'         => 'success',
    'start_point'    => $sunquickHQ,
    'total_distance' => round($totalDistanceAccumulated, 2) . " KM",
    'total_duration' => $totalTimeAccumulated . " Mins",
    'route'          => $optimizedPath
]);
exit;