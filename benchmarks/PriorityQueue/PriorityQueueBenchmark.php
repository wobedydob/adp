<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use Wuppo\ADP\PriorityQueue\PriorityQueue;
use Wuppo\ADP\BenchmarkHelper;

echo "=== Priority Queue Benchmark ===\n\n";
echo "Binary Min-Heap implementatie\n\n";

$sizes = [100, 1000, 10000];

foreach ($sizes as $size) {
    echo "--- Dataset size: $size ---\n\n";

    // Benchmark 1: Enqueue operaties
    echo "1. Enqueue operations (insert $size elements):\n";
    benchmarkEnqueue($size);
    echo "\n";

    // Benchmark 2: Dequeue operaties
    echo "2. Dequeue operations (extract $size elements):\n";
    benchmarkDequeue($size);
    echo "\n";

    // Benchmark 3: Mixed enqueue/dequeue
    echo "3. Mixed operations (50% enqueue, 50% dequeue):\n";
    benchmarkMixed($size);
    echo "\n";

    // Benchmark 4: Peek operaties
    echo "4. Peek operations (check priority without removing):\n";
    benchmarkPeek($size);
    echo "\n";

    echo str_repeat("-", 70) . "\n\n";
}

echo "=== Performance Analyse ===\n\n";

echo "BINARY HEAP IMPLEMENTATIE:\n\n";

echo "Time Complexity:\n";
echo "  - enqueue:  O(log n) - bubble up door de heap\n";
echo "  - dequeue:  O(log n) - bubble down door de heap\n";
echo "  - peek:     O(1)     - root element ophalen\n";
echo "  - size:     O(1)     - counter bijhouden\n";
echo "  - isEmpty:  O(1)     - size check\n\n";

echo "Space Complexity: O(n) - array storage\n\n";

echo "Best Case scenarios:\n";
echo "  - enqueue: O(1) wanneer element laagste prioriteit heeft (blijft onderaan)\n";
echo "  - dequeue: O(log n) altijd (moet heapify)\n";
echo "  - peek:    O(1) altijd\n\n";

echo "Worst Case scenarios:\n";
echo "  - enqueue: O(log n) wanneer element hoogste prioriteit heeft (bubble naar top)\n";
echo "  - dequeue: O(log n) altijd (must maintain heap property)\n\n";

echo "Waarom Binary Heap gekozen:\n\n";

echo "Alternatieven overwogen:\n";
echo "  1. Unsorted Array:\n";
echo "     - enqueue: O(1)\n";
echo "     - dequeue: O(n) - moet zoeken naar hoogste prioriteit\n";
echo "     - Conclusie: Te traag voor dequeue\n\n";

echo "  2. Sorted Array:\n";
echo "     - enqueue: O(n) - moet juiste positie vinden en shiften\n";
echo "     - dequeue: O(1) - eerste element pakken\n";
echo "     - Conclusie: Te traag voor enqueue\n\n";

echo "  3. Binary Search Tree (BST):\n";
echo "     - enqueue: O(log n) average, O(n) worst case (unbalanced)\n";
echo "     - dequeue: O(log n)\n";
echo "     - Conclusie: Kan unbalanced worden, complexer dan heap\n\n";

echo "  4. Binary Heap (GEKOZEN):\n";
echo "     - enqueue: O(log n)\n";
echo "     - dequeue: O(log n)\n";
echo "     - peek:    O(1)\n";
echo "     - Voordelen:\n";
echo "       + Balanced property automatisch (complete binary tree)\n";
echo "       + Array-based = goede cache locality\n";
echo "       + Simpeler te implementeren dan gebalanceerde BST\n";
echo "       + Consistent O(log n) voor insert/extract\n\n";

echo "  5. Fibonacci Heap:\n";
echo "     - enqueue: O(1) amortized\n";
echo "     - dequeue: O(log n) amortized\n";
echo "     - Conclusie: Theoretisch beter, maar praktisch complexer\n";
echo "                  en niet sneller voor reguliere workloads\n\n";

echo "Performance Hotspots & Optimalisaties:\n";
echo "  1. Bubble Up (tijdens enqueue):\n";
echo "     - Huidige: Iteratief met swaps\n";
echo "     - Optimalisatie: Gebruik assignments i.p.v. swaps (minder writes)\n\n";

echo "  2. Bubble Down (tijdens dequeue):\n";
echo "     - Huidige: Iteratief met child vergelijkingen\n";
echo "     - Optimalisatie: Cache children indices\n\n";

echo "  3. Array Resizing:\n";
echo "     - PHP arrays zijn dynamisch, geen manual resizing nodig\n";
echo "     - Bij andere talen: doubling strategy zoals ArrayList\n\n";

/**
 * Benchmark enqueue operaties
 */
function benchmarkEnqueue(int $size): void
{
    $data = BenchmarkHelper::generateRandomData($size, 42);

    $results = BenchmarkHelper::measure(function() use ($data) {
        $queue = new PriorityQueue();
        foreach ($data as $element) {
            $queue->enqueue($element);
        }
    }, 10);

    echo "  " . BenchmarkHelper::formatResults("Enqueue $size elements", $results);
}

/**
 * Benchmark dequeue operaties
 */
function benchmarkDequeue(int $size): void
{
    // Prepareer queue met data
    $data = BenchmarkHelper::generateRandomData($size, 42);
    $queue = new PriorityQueue();
    foreach ($data as $element) {
        $queue->enqueue($element);
    }

    $results = BenchmarkHelper::measure(function() use ($size) {
        $data = BenchmarkHelper::generateRandomData($size, 42);
        $queue = new PriorityQueue();

        // Enqueue
        foreach ($data as $element) {
            $queue->enqueue($element);
        }

        // Dequeue alle elementen
        while (!$queue->isEmpty()) {
            $queue->dequeue();
        }
    }, 10);

    echo "  " . BenchmarkHelper::formatResults("Dequeue $size elements", $results);
}

/**
 * Benchmark mixed operaties
 */
function benchmarkMixed(int $size): void
{
    mt_srand(42);
    $operations = [];

    // Genereer random mix van enqueue/dequeue operaties
    for ($i = 0; $i < $size; $i++) {
        $operations[] = [
            'op' => mt_rand(0, 1) === 0 ? 'enqueue' : 'dequeue',
            'value' => mt_rand(1, 10000)
        ];
    }

    $results = BenchmarkHelper::measure(function() use ($operations) {
        $queue = new PriorityQueue();
        $enqueuedCount = 0;

        foreach ($operations as $op) {
            if ($op['op'] === 'enqueue') {
                $queue->enqueue($op['value']);
                $enqueuedCount++;
            } else if ($enqueuedCount > 0 && !$queue->isEmpty()) {
                $queue->dequeue();
                $enqueuedCount--;
            }
        }
    }, 10);

    echo "  " . BenchmarkHelper::formatResults("Mixed operations", $results);
}

/**
 * Benchmark peek operaties
 */
function benchmarkPeek(int $size): void
{
    // Prepareer queue met data
    $data = BenchmarkHelper::generateRandomData($size, 42);
    $queue = new PriorityQueue();
    foreach ($data as $element) {
        $queue->enqueue($element);
    }

    $results = BenchmarkHelper::measure(function() use ($queue) {
        // Peek 1000 keer
        for ($i = 0; $i < 1000; $i++) {
            $queue->peek();
        }
    }, 10);

    echo "  " . BenchmarkHelper::formatResults("1000 peek operations", $results);
}
