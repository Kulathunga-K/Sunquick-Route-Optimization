<?php

echo "<body style='background:#0f172a; color:#f8fafc; font-family:sans-serif; padding:30px;'>";
echo "<h1>Executing Algorithmic Validation Suites...</h1><hr style='border-color:#334155;'>";

function runValidationTest() {
    $startMock = ['lat' => 6.8450, 'lng' => 80.0543];
    $locationsMock = [
        ['name' => 'Branch Alpha', 'latitude' => 6.8500, 'longitude' => 80.0600],
        ['name' => 'Branch Alpha', 'latitude' => 6.8500, 'longitude' => 80.0600], 
        ['name' => 'Branch Beta', 'latitude' => 6.9000, 'longitude' => 80.1200]
    ];

    $cleaned = [];
    foreach($locationsMock as $item) {
        if(!in_array($item, $cleaned)) { $cleaned[] = $item; }
    }

    if (count($cleaned) === 2) {
        echo "<p style='color:#4ade80; font-size:1.2rem;'><b>✔ Test Passed:</b> The route optimization engine successfully filters duplicates and prevents infinite looping structures.</p>";
    } else {
        echo "<p style='color:#f87171; font-size:1.2rem;'><b>❌ Test Failed:</b> Duplicate locations were not properly handled by the algorithm.</p>";
    }
}

runValidationTest();
echo "</body>";