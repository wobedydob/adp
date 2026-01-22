<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use Wuppo\ADP\HashTable\HashTable;
use Wuppo\ADP\BenchmarkHelper;

echo "=== Hash Table Benchmark ===\n\n";
echo "Separate Chaining implementatie met DJB2 hash functie\n\n";

$sizes = [100, 1000, 10000];

foreach ($sizes as $size) {
    echo "--- Dataset size: $size ---\n\n";

    // Benchmark 1: Put operaties
    echo "1. Put operations (insert $size entries):\n";
    benchmarkPut($size);
    echo "\n";

    // Benchmark 2: Get operaties
    echo "2. Get operations (lookup $size entries):\n";
    benchmarkGet($size);
    echo "\n";

    // Benchmark 3: Remove operaties
    echo "3. Remove operations (delete $size entries):\n";
    benchmarkRemove($size);
    echo "\n";

    // Benchmark 4: Contains operaties
    echo "4. Contains operations (check $size entries):\n";
    benchmarkContains($size);
    echo "\n";

    // Benchmark 5: Collision handling
    echo "5. Collision handling (small table, many entries):\n";
    benchmarkCollisions($size);
    echo "\n";

    echo str_repeat("-", 70) . "\n\n";
}

echo "=== Performance Analyse ===\n\n";

echo "HASH TABLE IMPLEMENTATIE:\n\n";

echo "Collision Handling: Separate Chaining\n";
echo "  - Elke bucket bevat een linked list van entries\n";
echo "  - Bij collision wordt entry toegevoegd aan list\n";
echo "  - Geen clustering zoals bij open addressing\n\n";

echo "Hash Functie: DJB2 (strings) + Multiplicative (integers)\n";
echo "  - DJB2: hash = ((hash << 5) + hash) + char\n";
echo "  - Simpel en effectief voor strings\n";
echo "  - Goede distributie over buckets\n\n";

echo "Time Complexity:\n";
echo "  Average Case (goede hash distributie):\n";
echo "    - put():     O(1) - hash + insert aan chain\n";
echo "    - get():     O(1) - hash + search in chain\n";
echo"    - remove():  O(1) - hash + remove from chain\n";
echo "    - contains(): O(1) - hash + search in chain\n\n";

echo "  Worst Case (alle entries in één bucket):\n";
echo "    - put():     O(n) - moet hele chain doorlopen\n";
echo "    - get():     O(n) - moet hele chain zoeken\n";
echo "    - remove():  O(n) - moet hele chain zoeken\n";
echo "    - contains(): O(n) - moet hele chain zoeken\n\n";

echo "Space Complexity: O(n + m)\n";
echo "  - n = aantal entries\n";
echo "  - m = aantal buckets\n";
echo "  - Extra overhead voor HashNode objects\n\n";

echo "Load Factor & Resizing:\n";
echo "  - Load factor = n/m (entries/buckets)\n";
echo "  - Resize threshold: 0.75\n";
echo "  - Bij resize: verdubbel buckets, re-hash alle entries\n";
echo "  - Resize cost: O(n) maar gebeurt zeldzaam\n";
echo "  - Amortized cost: O(1) door doubling strategy\n\n";

echo "Best Case scenarios:\n";
echo "  - Geen collisions: perfecte hash distributie\n";
echo "  - Chain length = 1: elke bucket heeft max 1 entry\n";
echo "  - O(1) voor alle operaties\n\n";

echo "Worst Case scenarios:\n";
echo "  - Alle entries in één bucket (slechte hash functie)\n";
echo "  - Chain length = n: effectief een linked list\n";
echo "  - O(n) voor alle operaties\n\n";

echo "Performance Hotspots & Optimalisaties:\n\n";

echo "1. Hash Functie (critical!):\n";
echo "   - Huidige: DJB2 voor strings (simpel, snel)\n";
echo "   - Optimalisaties:\n";
echo "     * MurmurHash: betere distributie, iets trager\n";
echo "     * FNV-1a: goede balans tussen snelheid en kwaliteit\n";
echo "     * CityHash/xxHash: zeer snel, uitstekende distributie\n";
echo "   - NIET cryptographic hashes (SHA, MD5): te traag\n\n";

echo "2. Collision Resolution:\n";
echo "   - Huidige: Separate chaining (linked lists)\n";
echo "   - Alternatieven:\n";
echo "     * Open addressing (linear/quadratic probing)\n";
echo "       + Beter cache locality\n";
echo "       - Clustering problems\n";
echo "     * Robin Hood hashing\n";
echo "       + Betere worst-case\n";
echo "       - Complexer te implementeren\n\n";

echo "3. Load Factor Threshold:\n";
echo "   - Huidige: 0.75 (resize bij 75% vol)\n";
echo "   - Lagere threshold (0.5): minder collisions, meer geheugen\n";
echo "   - Hogere threshold (0.9): meer geheugen efficient, meer collisions\n\n";

echo "4. Bucket Storage:\n";
echo "   - Huidige: Array van linked lists\n";
echo "   - Optimalisatie: Dynamic arrays voor korte chains\n";
echo "     + Betere cache locality\n";
echo "     - Meer complex\n\n";

echo "Waarom Separate Chaining gekozen:\n";
echo "  + Simpel te implementeren en debuggen\n";
echo "  + Robuust bij slechte hash distributie\n";
echo "  + Geen clustering zoals open addressing\n";
echo "  + Goed bij onbekende dataset grootte\n";
echo "  - Overhead van node objects\n";
echo "  - Slechtere cache locality vs open addressing\n\n";

/**
 * Benchmark put operaties
 */
function benchmarkPut(int $size): void
{
    $data = [];
    for ($i = 0; $i < $size; $i++) {
        $data[] = ["key" => "key$i", "value" => "value$i"];
    }

    $results = BenchmarkHelper::measure(function() use ($data) {
        $table = new HashTable();
        foreach ($data as $entry) {
            $table->put($entry["key"], $entry["value"]);
        }
    }, 10);

    echo "  " . BenchmarkHelper::formatResults("Put $size entries", $results);
}

/**
 * Benchmark get operaties
 */
function benchmarkGet(int $size): void
{
    // Prepareer table met data
    $table = new HashTable();
    for ($i = 0; $i < $size; $i++) {
        $table->put("key$i", "value$i");
    }

    $results = BenchmarkHelper::measure(function() use ($table, $size) {
        for ($i = 0; $i < $size; $i++) {
            $table->get("key$i");
        }
    }, 10);

    echo "  " . BenchmarkHelper::formatResults("Get $size entries", $results);
}

/**
 * Benchmark remove operaties
 */
function benchmarkRemove(int $size): void
{
    $results = BenchmarkHelper::measure(function() use ($size) {
        $table = new HashTable();

        // Insert
        for ($i = 0; $i < $size; $i++) {
            $table->put("key$i", "value$i");
        }

        // Remove all
        for ($i = 0; $i < $size; $i++) {
            $table->remove("key$i");
        }
    }, 10);

    echo "  " . BenchmarkHelper::formatResults("Remove $size entries", $results);
}

/**
 * Benchmark contains operaties
 */
function benchmarkContains(int $size): void
{
    // Prepareer table met data
    $table = new HashTable();
    for ($i = 0; $i < $size; $i++) {
        $table->put("key$i", "value$i");
    }

    $results = BenchmarkHelper::measure(function() use ($table, $size) {
        for ($i = 0; $i < $size; $i++) {
            $table->contains("key$i");
        }
    }, 10);

    echo "  " . BenchmarkHelper::formatResults("Contains $size entries", $results);
}

/**
 * Benchmark collision handling
 */
function benchmarkCollisions(int $size): void
{
    // Gebruik kleine initial capacity om collisions te forceren
    $smallCapacity = max(1, (int)($size / 10));

    $results = BenchmarkHelper::measure(function() use ($size, $smallCapacity) {
        $table = new HashTable($smallCapacity);

        for ($i = 0; $i < $size; $i++) {
            $table->put("key$i", "value$i");
        }

        // Verify all entries
        for ($i = 0; $i < $size; $i++) {
            $table->get("key$i");
        }
    }, 5);

    echo "  " . BenchmarkHelper::formatResults("With forced collisions", $results);
}
