<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use Wuppo\ADP\Sorting\MergeSort;
use Wuppo\ADP\Sorting\QuickSort;
use Wuppo\ADP\Sorting\InsertionSort;
use Wuppo\ADP\BenchmarkHelper;

echo "=== Sorteeralgoritmes Benchmark ===\n\n";
echo "Vergelijking van Merge Sort, Quick Sort en Insertion Sort\n\n";

$sizes = [100, 1000, 5000];
$algorithms = [
    'MergeSort' => MergeSort::class,
    'QuickSort' => QuickSort::class,
    'InsertionSort' => InsertionSort::class,
];

foreach ($sizes as $size) {
    echo "--- Dataset size: $size ---\n\n";

    // Scenario 1: Random data
    echo "1. Random data:\n";
    benchmarkScenario($algorithms, $size, 'random');
    echo "\n";

    // Scenario 2: Already sorted (best case voor insertion sort)
    echo "2. Already sorted (best case for Insertion Sort):\n";
    benchmarkScenario($algorithms, $size, 'sorted');
    echo "\n";

    // Scenario 3: Reverse sorted (worst case voor insertion sort, quick sort)
    echo "3. Reverse sorted (worst case for Insertion Sort & Quick Sort):\n";
    benchmarkScenario($algorithms, $size, 'reverse');
    echo "\n";

    // Scenario 4: Nearly sorted (goed voor insertion sort)
    echo "4. Nearly sorted (optimal for Insertion Sort):\n";
    benchmarkScenario($algorithms, $size, 'nearly_sorted');
    echo "\n";

    echo str_repeat("-", 70) . "\n\n";
}

echo "=== Performance Analyse ===\n\n";

echo "MERGE SORT:\n";
echo "  Time Complexity:\n";
echo "    - Best case:    O(n log n)\n";
echo "    - Average case: O(n log n)\n";
echo "    - Worst case:   O(n log n)\n";
echo "  Space Complexity: O(n) - extra array voor merging\n";
echo "  Eigenschappen:\n";
echo "    + Stabiel (behoudt volgorde gelijke elementen)\n";
echo "    + Voorspelbare performance (altijd O(n log n))\n";
echo "    + Goed voor linked lists\n";
echo "    - Gebruikt extra geheugen\n";
echo "  Performance hotspots:\n";
echo "    - Merge functie (kan geoptimaliseerd worden)\n";
echo "    - Array allocatie (kan verminderd worden)\n\n";

echo "QUICK SORT:\n";
echo "  Time Complexity:\n";
echo "    - Best case:    O(n log n)\n";
echo "    - Average case: O(n log n)\n";
echo "    - Worst case:   O(n²) - bij slechte pivot keuze\n";
echo "  Space Complexity: O(log n) - recursie stack\n";
echo "  Eigenschappen:\n";
echo "    + In-place (weinig geheugen)\n";
echo "    + Vaak snelste in practice (goede cache locality)\n";
echo "    - Niet stabiel\n";
echo "    - Worst case O(n²) bij al gesorteerde data\n";
echo "  Performance hotspots:\n";
echo "    - Pivot selectie (kan verbeterd met median-of-three)\n";
echo "    - Partition functie\n";
echo "  Optimalisaties mogelijk:\n";
echo "    - Median-of-three pivot\n";
echo "    - Random pivot (vermijdt worst case)\n";
echo "    - Insertion sort voor kleine subarrays\n\n";

echo "INSERTION SORT:\n";
echo "  Time Complexity:\n";
echo "    - Best case:    O(n) - al gesorteerd!\n";
echo "    - Average case: O(n²)\n";
echo "    - Worst case:   O(n²) - omgekeerd gesorteerd\n";
echo "  Space Complexity: O(1) - in-place\n";
echo "  Eigenschappen:\n";
echo "    + Stabiel\n";
echo "    + In-place\n";
echo "    + O(n) best case (uniek!)\n";
echo "    + Zeer efficiënt voor kleine datasets (< 50)\n";
echo "    + Adaptive (sneller bij meer gesorteerde data)\n";
echo "    - O(n²) voor grote random datasets\n";
echo "  Performance hotspots:\n";
echo "    - Inner loop (shifting elements)\n";
echo "  Optimalisaties mogelijk:\n";
echo "    - Binary insertion sort (minder vergelijkingen)\n";
echo "    - Shell sort variant\n\n";

echo "CONCLUSIE:\n";
echo "  - Gebruik Quick Sort voor grote random datasets (snelste in practice)\n";
echo "  - Gebruik Merge Sort voor worst-case garantie O(n log n)\n";
echo "  - Gebruik Insertion Sort voor:\n";
echo "    * Kleine datasets (< 50 elementen)\n";
echo "    * Bijna gesorteerde data (O(n) performance!)\n";
echo "    * Als basis voor hybrid algoritmes\n\n";

/**
 * Benchmark een scenario voor alle algoritmes
 */
function benchmarkScenario(array $algorithms, int $size, string $scenario): void
{
    $data = generateData($size, $scenario);

    foreach ($algorithms as $name => $class) {
        // Voor insertion sort: gebruik kleinere dataset bij grote sizes
        if ($name === 'InsertionSort' && $size > 1000 && ($scenario === 'random' || $scenario === 'reverse')) {
            echo "  $name: (skipped - O(n²) too slow for large random/reverse data)\n";
            continue;
        }

        $iterations = ($size <= 1000) ? 10 : 5;

        $results = BenchmarkHelper::measure(function() use ($class, $data) {
            $class::sort($data);
        }, $iterations);

        echo "  $name: " . BenchmarkHelper::formatResults("", $results);
    }
}

/**
 * Genereer test data voor verschillende scenario's
 */
function generateData(int $size, string $scenario): array
{
    switch ($scenario) {
        case 'random':
            return BenchmarkHelper::generateRandomData($size, 42);

        case 'sorted':
            return range(1, $size);

        case 'reverse':
            return BenchmarkHelper::generateReverseSortedData($size);

        case 'nearly_sorted':
            return BenchmarkHelper::generateNearlySortedData($size, 42);

        default:
            return [];
    }
}
