<?php

namespace Wuppo\ADP\Sorting;

/**
 * Insertion Sort implementatie
 *
 * Type-onafhankelijk sorteeralgoritme dat elementen één voor één op de juiste positie plaatst.
 * Vergelijkbaar met hoe je speelkaarten sorteert in je hand.
 *
 * Time Complexity:
 * - Best case:    O(n) - array is al gesorteerd (alleen vergelijkingen, geen swaps)
 * - Average case: O(n²)
 * - Worst case:   O(n²) - array is omgekeerd gesorteerd (maximale swaps)
 *
 * Space Complexity: O(1) - in-place sorting
 *
 * Eigenschappen:
 * - Stable sort (behoudt originele volgorde van gelijke elementen)
 * - In-place (gebruikt bijna geen extra geheugen)
 * - Efficient voor kleine datasets (< 50 elementen)
 * - Excellent voor bijna gesorteerde data (O(n) best case!)
 * - Adaptive: performance verbetert met mate van sortering
 *
 * Performance karakteristieken:
 * - Zeer efficiënt voor kleine arrays
 * - Best case O(n) voor al gesorteerde data (uniek!)
 * - Simpele implementatie met goede cache locality
 * - Gebruikt vaak als basis voor hybrid sorts (bijv. Timsort)
 * - Inefficiënt voor grote random datasets
 */
class InsertionSort
{
    /**
     * Sort een array met insertion sort algoritme
     *
     * @param array $array De te sorteren array
     * @param callable|null $comparator Optional comparator functie (a, b) -> int
     *                                  Return < 0 als a < b, 0 als a == b, > 0 als a > b
     *                                  Default: natural ordering voor numbers/strings
     * @return array De gesorteerde array
     */
    public static function sort(array $array, ?callable $comparator = null): array
    {
        // Gebruik default comparator als geen custom comparator gegeven
        if ($comparator === null) {
            $comparator = function ($a, $b) {
                if ($a < $b) return -1;
                if ($a > $b) return 1;
                return 0;
            };
        }

        $size = count($array);
        if ($size <= 1) {
            return $array;
        }

        // Re-index array to ensure numeric keys from 0
        $array = array_values($array);

        self::insertionSort($array, $comparator);
        return $array;
    }

    /**
     * Insertion sort implementatie
     *
     * Performance hotspots en mogelijke optimalisaties:
     * - Binary search voor insert positie (vermindert comparisons, maar niet swaps)
     * - Sentinel optimization (vermijdt boundary checks)
     * - Shell sort variant (verbetert worst case naar O(n^1.5))
     *
     * Huidige implementatie is de klassieke versie: simpel en efficiënt voor kleine arrays
     *
     * @param array &$array De array (by reference voor in-place sorting)
     * @param callable $comparator Comparator functie
     * @return void
     */
    private static function insertionSort(array &$array, callable $comparator): void
    {
        $size = count($array);

        // Start vanaf tweede element (index 1)
        for ($i = 1; $i < $size; $i++) {
            $key = $array[$i];
            $j = $i - 1;

            // Shift elementen naar rechts totdat we de juiste positie vinden
            // Dit is waar de O(n²) vandaan komt in worst case
            while ($j >= 0 && $comparator($array[$j], $key) > 0) {
                $array[$j + 1] = $array[$j];
                $j--;
            }

            // Plaats het element op de juiste positie
            $array[$j + 1] = $key;
        }
    }

    /**
     * Check of een array gesorteerd is
     *
     * @param array $array De te checken array
     * @param callable|null $comparator Optional comparator
     * @return bool True als gesorteerd
     */
    public static function isSorted(array $array, ?callable $comparator = null): bool
    {
        if ($comparator === null) {
            $comparator = function ($a, $b) {
                if ($a < $b) return -1;
                if ($a > $b) return 1;
                return 0;
            };
        }

        for ($i = 0; $i < count($array) - 1; $i++) {
            if ($comparator($array[$i], $array[$i + 1]) > 0) {
                return false;
            }
        }

        return true;
    }
}
