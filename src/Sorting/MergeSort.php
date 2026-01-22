<?php

namespace Wuppo\ADP\Sorting;

/**
 * Merge Sort implementatie
 *
 * Type-onafhankelijk sorteeralgoritme dat gebruik maakt van divide-and-conquer strategie.
 *
 * Time Complexity:
 * - Best case:    O(n log n)
 * - Average case: O(n log n)
 * - Worst case:   O(n log n)
 *
 * Space Complexity: O(n) - need extra array for merging
 *
 * Eigenschappen:
 * - Stable sort (behoudt originele volgorde van gelijke elementen)
 * - Niet in-place (gebruikt extra geheugen)
 * - Voorspelbare performance (altijd O(n log n))
 * - Goed voor linked lists
 *
 * Performance karakteristieken:
 * - Altijd O(n log n), ongeacht input (beste eigenschap)
 * - Extra geheugen nodig O(n) (nadeel vs in-place sorts)
 * - Goede cache locality tijdens merge fase
 * - Geen worst-case scenario zoals Quick Sort
 */
class MergeSort
{
    /**
     * Sort een array met merge sort algoritme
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

        return self::mergeSort($array, 0, $size - 1, $comparator);
    }

    /**
     * Recursieve merge sort implementatie
     *
     * @param array $array De array
     * @param int $left Linker index
     * @param int $right Rechter index
     * @param callable $comparator Comparator functie
     * @return array De gesorteerde array
     */
    private static function mergeSort(array $array, int $left, int $right, callable $comparator): array
    {
        if ($left >= $right) {
            return [$array[$left]];
        }

        // Divide: split array in twee helften
        $middle = (int)(($left + $right) / 2);

        $leftArray = self::mergeSort($array, $left, $middle, $comparator);
        $rightArray = self::mergeSort($array, $middle + 1, $right, $comparator);

        // Conquer: merge de twee gesorteerde helften
        return self::merge($leftArray, $rightArray, $comparator);
    }

    /**
     * Merge twee gesorteerde arrays
     *
     * Dit is de critical hotspot voor performance optimalisatie.
     * Mogelijke optimalisaties:
     * - Early termination: als alle elementen van een array kleiner zijn
     * - Gebruik van array slicing kan vervangen worden door index-based copying
     * - Cache-friendly memory access patterns
     *
     * @param array $left Linker gesorteerde array
     * @param array $right Rechter gesorteerde array
     * @param callable $comparator Comparator functie
     * @return array Gemerged gesorteerde array
     */
    private static function merge(array $left, array $right, callable $comparator): array
    {
        $result = [];
        $leftIndex = 0;
        $rightIndex = 0;
        $leftSize = count($left);
        $rightSize = count($right);

        // Merge de arrays terwijl beide nog elementen hebben
        while ($leftIndex < $leftSize && $rightIndex < $rightSize) {
            if ($comparator($left[$leftIndex], $right[$rightIndex]) <= 0) {
                $result[] = $left[$leftIndex];
                $leftIndex++;
            } else {
                $result[] = $right[$rightIndex];
                $rightIndex++;
            }
        }

        // Voeg overgebleven elementen toe
        while ($leftIndex < $leftSize) {
            $result[] = $left[$leftIndex];
            $leftIndex++;
        }

        while ($rightIndex < $rightSize) {
            $result[] = $right[$rightIndex];
            $rightIndex++;
        }

        return $result;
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
