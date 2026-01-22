<?php

require_once __DIR__ . '/../vendor/autoload.php';

echo "=== ADP Benchmarks ===\n\n";
echo "Running all benchmarks...\n\n";

$benchmarkDirs = [
    'Lists',
    'PriorityQueue',
    'Sorting',
    'HashTable',
    'Search',
    'Graph'
];

foreach ($benchmarkDirs as $dir) {
    $path = __DIR__ . '/' . $dir;

    if (!is_dir($path)) {
        continue;
    }

    $files = glob($path . '/*Benchmark.php');

    if (empty($files)) {
        echo "No benchmarks found in $dir\n";
        continue;
    }

    echo "--- $dir Benchmarks ---\n";

    foreach ($files as $file) {
        echo "Running " . basename($file) . "...\n";
        include $file;
        echo "\n";
    }
}

echo "=== All benchmarks completed ===\n";
