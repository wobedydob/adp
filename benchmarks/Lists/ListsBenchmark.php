<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use Wuppo\ADP\Lists\ArrayList;
use Wuppo\ADP\Lists\LinkedList;
use Wuppo\ADP\BenchmarkHelper;

echo "=== ArrayList vs LinkedList Benchmark ===\n\n";

$sizes = [100, 1000, 10000];

foreach ($sizes as $size) {
    echo "--- Dataset size: $size ---\n\n";

    // Benchmark 1: Add operations (at end)
    echo "1. Add operations (at end):\n";
    benchmarkAdd($size);
    echo "\n";

    // Benchmark 2: Get operations (random access)
    echo "2. Get operations (random access):\n";
    benchmarkGet($size);
    echo "\n";

    // Benchmark 3: AddAt operations (at middle)
    echo "3. AddAt operations (insert at middle):\n";
    benchmarkAddAt($size);
    echo "\n";

    // Benchmark 4: Remove operations (at middle)
    echo "4. Remove operations (remove from middle):\n";
    benchmarkRemove($size);
    echo "\n";

    echo str_repeat("-", 60) . "\n\n";
}

echo "=== Performance Analysis ===\n\n";
echo "ArrayList strengths:\n";
echo "  - O(1) random access (get/set)\n";
echo "  - O(1) amortized add at end\n";
echo "  - Better cache locality\n";
echo "  - Less memory overhead per element\n\n";

echo "LinkedList strengths:\n";
echo "  - O(1) insert/delete at beginning (after traversal to node)\n";
echo "  - No resizing needed\n";
echo "  - No element shifting\n\n";

echo "ArrayList weaknesses:\n";
echo "  - O(n) insert/delete in middle (element shifting)\n";
echo "  - Occasional O(n) when resizing\n\n";

echo "LinkedList weaknesses:\n";
echo "  - O(n) random access (must traverse)\n";
echo "  - More memory per element (node overhead)\n";
echo "  - Poor cache locality\n\n";

/**
 * Benchmark add operations
 */
function benchmarkAdd(int $size): void
{
    // ArrayList
    $results = BenchmarkHelper::measure(function() use ($size) {
        $list = new ArrayList();
        for ($i = 0; $i < $size; $i++) {
            $list->add($i);
        }
    }, 10);
    echo "  ArrayList:  " . BenchmarkHelper::formatResults("", $results);

    // LinkedList
    $results = BenchmarkHelper::measure(function() use ($size) {
        $list = new LinkedList();
        for ($i = 0; $i < $size; $i++) {
            $list->add($i);
        }
    }, 10);
    echo "  LinkedList: " . BenchmarkHelper::formatResults("", $results);
}

/**
 * Benchmark get operations (random access)
 */
function benchmarkGet(int $size): void
{
    // Prepare lists
    $arrayList = new ArrayList();
    $linkedList = new LinkedList();
    for ($i = 0; $i < $size; $i++) {
        $arrayList->add($i);
        $linkedList->add($i);
    }

    // Generate random indices (reproducible)
    mt_srand(42);
    $indices = [];
    for ($i = 0; $i < min(1000, $size); $i++) {
        $indices[] = mt_rand(0, $size - 1);
    }

    // ArrayList
    $results = BenchmarkHelper::measure(function() use ($arrayList, $indices) {
        foreach ($indices as $index) {
            $arrayList->get($index);
        }
    }, 10);
    echo "  ArrayList:  " . BenchmarkHelper::formatResults("", $results);

    // LinkedList
    $results = BenchmarkHelper::measure(function() use ($linkedList, $indices) {
        foreach ($indices as $index) {
            $linkedList->get($index);
        }
    }, 10);
    echo "  LinkedList: " . BenchmarkHelper::formatResults("", $results);
}

/**
 * Benchmark addAt operations (insert in middle)
 */
function benchmarkAddAt(int $size): void
{
    // Use smaller size for this test as it's O(n²)
    $testSize = min($size, 500);

    // ArrayList
    $results = BenchmarkHelper::measure(function() use ($testSize) {
        $list = new ArrayList();
        for ($i = 0; $i < $testSize; $i++) {
            // Insert at middle
            $insertIndex = (int)($list->size() / 2);
            $list->addAt($insertIndex, $i);
        }
    }, 5);
    echo "  ArrayList:  " . BenchmarkHelper::formatResults("", $results);

    // LinkedList
    $results = BenchmarkHelper::measure(function() use ($testSize) {
        $list = new LinkedList();
        for ($i = 0; $i < $testSize; $i++) {
            // Insert at middle
            $insertIndex = (int)($list->size() / 2);
            $list->addAt($insertIndex, $i);
        }
    }, 5);
    echo "  LinkedList: " . BenchmarkHelper::formatResults("", $results);

    if ($testSize < $size) {
        echo "  (Note: Using reduced size of $testSize for this O(n²) operation)\n";
    }
}

/**
 * Benchmark remove operations
 */
function benchmarkRemove(int $size): void
{
    // Use smaller size for this test
    $testSize = min($size, 500);

    // ArrayList
    $results = BenchmarkHelper::measure(function() use ($testSize) {
        $list = new ArrayList();
        for ($i = 0; $i < $testSize; $i++) {
            $list->add($i);
        }
        // Remove from middle
        while ($list->size() > 0) {
            $removeIndex = (int)($list->size() / 2);
            $list->remove($removeIndex);
        }
    }, 5);
    echo "  ArrayList:  " . BenchmarkHelper::formatResults("", $results);

    // LinkedList
    $results = BenchmarkHelper::measure(function() use ($testSize) {
        $list = new LinkedList();
        for ($i = 0; $i < $testSize; $i++) {
            $list->add($i);
        }
        // Remove from middle
        while ($list->size() > 0) {
            $removeIndex = (int)($list->size() / 2);
            $list->remove($removeIndex);
        }
    }, 5);
    echo "  LinkedList: " . BenchmarkHelper::formatResults("", $results);

    if ($testSize < $size) {
        echo "  (Note: Using reduced size of $testSize for this O(n²) operation)\n";
    }
}
