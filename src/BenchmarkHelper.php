<?php

namespace Wuppo\ADP;

/**
 * Helper class voor het uitvoeren van benchmarks
 */
class BenchmarkHelper
{
    /**
     * Meet de execution time van een callback functie
     *
     * @param callable $callback De functie om te meten
     * @param int $iterations Aantal keer om te herhalen
     * @return array ['min' => float, 'max' => float, 'avg' => float, 'times' => array]
     */
    public static function measure(callable $callback, int $iterations = 10): array
    {
        $times = [];

        for ($i = 0; $i < $iterations; $i++) {
            $start = microtime(true);
            $callback();
            $end = microtime(true);
            $times[] = ($end - $start) * 1000; // Convert naar milliseconden
        }

        return [
            'min' => min($times),
            'max' => max($times),
            'avg' => array_sum($times) / count($times),
            'times' => $times
        ];
    }

    /**
     * Format benchmark resultaten voor display
     */
    public static function formatResults(string $name, array $results): string
    {
        return sprintf(
            "%s:\n  Min: %.4f ms\n  Max: %.4f ms\n  Avg: %.4f ms\n",
            $name,
            $results['min'],
            $results['max'],
            $results['avg']
        );
    }

    /**
     * Genereer random data voor tests
     *
     * @param int $size Aantal elementen
     * @param int $seed Random seed voor reproduceerbaarheid
     * @return array
     */
    public static function generateRandomData(int $size, int $seed = 42): array
    {
        mt_srand($seed);
        $data = [];
        for ($i = 0; $i < $size; $i++) {
            $data[] = mt_rand(1, 10000);
        }
        return $data;
    }

    /**
     * Genereer bijna gesorteerde data
     */
    public static function generateNearlySortedData(int $size, int $seed = 42): array
    {
        $data = range(1, $size);
        mt_srand($seed);

        // Swap 5% van de elementen
        $swaps = (int)($size * 0.05);
        for ($i = 0; $i < $swaps; $i++) {
            $idx1 = mt_rand(0, $size - 1);
            $idx2 = mt_rand(0, $size - 1);
            $temp = $data[$idx1];
            $data[$idx1] = $data[$idx2];
            $data[$idx2] = $temp;
        }

        return $data;
    }

    /**
     * Genereer omgekeerd gesorteerde data
     */
    public static function generateReverseSortedData(int $size): array
    {
        return range($size, 1);
    }
}
