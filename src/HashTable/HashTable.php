<?php

namespace Wuppo\ADP\HashTable;

/**
 * Hash Table implementatie met separate chaining
 *
 * Een hash table voor efficiënte key-value storage met O(1) average case lookup.
 * Type-onafhankelijk - werkt met elk type key en value.
 *
 * Time Complexity (average case):
 * - put()     : O(1) - hash lookup + insert
 * - get()     : O(1) - hash lookup + search in chain
 * - remove()  : O(1) - hash lookup + remove from chain
 * - contains(): O(1) - hash lookup + search in chain
 *
 * Time Complexity (worst case - alle keys in één bucket):
 * - put()     : O(n)
 * - get()     : O(n)
 * - remove()  : O(n)
 * - contains(): O(n)
 *
 * Space Complexity: O(n + m) waar n = aantal entries, m = aantal buckets
 *
 * Collision Handling: Separate Chaining
 * - Elke bucket bevat een linked list van entries
 * - Bij collision wordt nieuwe entry toegevoegd aan de list
 * - Simpel en robuust
 * - Geen clustering problems zoals open addressing
 *
 * Hash Functie Keuze:
 * - Voor strings: DJB2 hash (simple en effectief)
 * - Voor integers: multiplicative hashing
 * - Voor objects: spl_object_hash()
 * - Modulo voor bucket index
 *
 * Load Factor & Resizing:
 * - Load factor = n/m (aantal entries / aantal buckets)
 * - Bij load factor > 0.75: resize (verdubbel buckets)
 * - Voorkomt te lange chains en behoudt O(1) average case
 */
class HashTable
{
    /** @var array Array van buckets (linked lists) */
    private array $buckets;

    /** @var int Aantal buckets */
    private int $capacity;

    /** @var int Aantal entries */
    private int $size;

    /** @var float Load factor threshold voor resizing */
    private const LOAD_FACTOR_THRESHOLD = 0.75;

    /** @var int Initiële capaciteit */
    private const INITIAL_CAPACITY = 16;

    /**
     * Constructor
     *
     * @param int $initialCapacity Initiële aantal buckets
     */
    public function __construct(int $initialCapacity = self::INITIAL_CAPACITY)
    {
        $this->capacity = max($initialCapacity, 1);
        $this->buckets = array_fill(0, $this->capacity, null);
        $this->size = 0;
    }

    /**
     * Voeg een key-value pair toe
     *
     * Time Complexity: O(1) average, O(n) worst case
     * - Hash berekening: O(1)
     * - Search in chain: O(k) waar k = chain length (avg k = load factor)
     * - Insert: O(1)
     *
     * Als key al bestaat, wordt value overschreven
     *
     * @param mixed $key De key
     * @param mixed $value De value
     * @return void
     */
    public function put($key, $value): void
    {
        $index = $this->hash($key);
        $bucket = $this->buckets[$index];

        // Zoek of key al bestaat in de chain
        $current = $bucket;
        while ($current !== null) {
            if ($this->keysEqual($current->key, $key)) {
                // Key bestaat al, update value
                $current->value = $value;
                return;
            }
            $current = $current->next;
        }

        // Key bestaat niet, voeg nieuwe node toe aan begin van chain
        $newNode = new HashNode($key, $value, $bucket);
        $this->buckets[$index] = $newNode;
        $this->size++;

        // Check of we moeten resizen
        if ($this->getLoadFactor() > self::LOAD_FACTOR_THRESHOLD) {
            $this->resize();
        }
    }

    /**
     * Haal value op voor een key
     *
     * Time Complexity: O(1) average, O(n) worst case
     *
     * @param mixed $key De key
     * @return mixed De value, of null als key niet bestaat
     */
    public function get($key)
    {
        $index = $this->hash($key);
        $current = $this->buckets[$index];

        // Zoek key in de chain
        while ($current !== null) {
            if ($this->keysEqual($current->key, $key)) {
                return $current->value;
            }
            $current = $current->next;
        }

        return null;
    }

    /**
     * Verwijder een key-value pair
     *
     * Time Complexity: O(1) average, O(n) worst case
     *
     * @param mixed $key De key
     * @return bool True als key verwijderd is, false als key niet bestond
     */
    public function remove($key): bool
    {
        $index = $this->hash($key);
        $current = $this->buckets[$index];
        $previous = null;

        // Zoek key in de chain
        while ($current !== null) {
            if ($this->keysEqual($current->key, $key)) {
                // Verwijder node uit chain
                if ($previous === null) {
                    // Eerste node in chain
                    $this->buckets[$index] = $current->next;
                } else {
                    $previous->next = $current->next;
                }
                $this->size--;
                return true;
            }
            $previous = $current;
            $current = $current->next;
        }

        return false;
    }

    /**
     * Check of een key bestaat
     *
     * Time Complexity: O(1) average, O(n) worst case
     *
     * @param mixed $key De key
     * @return bool True als key bestaat
     */
    public function contains($key): bool
    {
        $index = $this->hash($key);
        $current = $this->buckets[$index];

        // Zoek key in de chain
        while ($current !== null) {
            if ($this->keysEqual($current->key, $key)) {
                return true;
            }
            $current = $current->next;
        }

        return false;
    }

    /**
     * Haal aantal entries op
     *
     * Time Complexity: O(1)
     *
     * @return int Aantal entries
     */
    public function size(): int
    {
        return $this->size;
    }

    /**
     * Check of hash table leeg is
     *
     * Time Complexity: O(1)
     *
     * @return bool True als leeg
     */
    public function isEmpty(): bool
    {
        return $this->size === 0;
    }

    /**
     * Maak hash table leeg
     *
     * Time Complexity: O(1)
     *
     * @return void
     */
    public function clear(): void
    {
        $this->buckets = array_fill(0, self::INITIAL_CAPACITY, null);
        $this->capacity = self::INITIAL_CAPACITY;
        $this->size = 0;
    }

    /**
     * Haal alle keys op
     *
     * Time Complexity: O(n + m) waar m = aantal buckets
     *
     * @return array Array van alle keys
     */
    public function keys(): array
    {
        $keys = [];

        foreach ($this->buckets as $bucket) {
            $current = $bucket;
            while ($current !== null) {
                $keys[] = $current->key;
                $current = $current->next;
            }
        }

        return $keys;
    }

    /**
     * Haal alle values op
     *
     * Time Complexity: O(n + m)
     *
     * @return array Array van alle values
     */
    public function values(): array
    {
        $values = [];

        foreach ($this->buckets as $bucket) {
            $current = $bucket;
            while ($current !== null) {
                $values[] = $current->value;
                $current = $current->next;
            }
        }

        return $values;
    }

    /**
     * Hash functie - converteert key naar bucket index
     *
     * Dit is de critical performance hotspot.
     *
     * Eigenschappen van een goede hash functie:
     * - Uniform distribution (voorkom clusters)
     * - Deterministisch (zelfde key → zelfde hash)
     * - Snel te berekenen
     * - Minimale collisions
     *
     * Huidige implementatie:
     * - Strings: DJB2 hash (simple maar effectief)
     * - Integers: Multiplicative hashing
     * - Objects: spl_object_hash()
     * - Modulo voor bucket index
     *
     * Mogelijke verbeteringen:
     * - MurmurHash voor betere distributie
     * - FNV-1a hash
     * - Cryptographic hashes (te traag voor hash table)
     *
     * @param mixed $key De key
     * @return int Bucket index (0 tot capacity-1)
     */
    private function hash($key): int
    {
        $hash = 0;

        if (is_string($key)) {
            // DJB2 hash voor strings
            $hash = 5381;
            $len = strlen($key);
            for ($i = 0; $i < $len; $i++) {
                $hash = (($hash << 5) + $hash) + ord($key[$i]);
            }
            $hash = abs($hash);
        } elseif (is_int($key) || is_float($key)) {
            // Multiplicative hashing voor numbers
            $hash = abs((int)($key * 2654435761));
        } elseif (is_object($key)) {
            // Use object hash
            $hash = abs((int)hexdec(spl_object_hash($key)));
        } else {
            // Fallback: serialize
            $hash = abs(crc32(serialize($key)));
        }

        return $hash % $this->capacity;
    }

    /**
     * Check of twee keys gelijk zijn
     *
     * @param mixed $key1 Eerste key
     * @param mixed $key2 Tweede key
     * @return bool True als keys gelijk zijn
     */
    private function keysEqual($key1, $key2): bool
    {
        return $key1 === $key2;
    }

    /**
     * Bereken huidige load factor
     *
     * Load factor = aantal entries / aantal buckets
     * Hoge load factor → meer collisions → slechtere performance
     *
     * @return float Load factor
     */
    private function getLoadFactor(): float
    {
        return $this->size / $this->capacity;
    }

    /**
     * Resize de hash table (verdubbel capaciteit)
     *
     * Time Complexity: O(n)
     * - Moet alle entries re-hashen naar nieuwe buckets
     *
     * Wordt uitgevoerd als load factor te hoog wordt
     * Voorkomt lange chains en behoudt O(1) average case
     *
     * Performance hotspot: Deze operatie is O(n) maar gebeurt zeldzaam
     * Amortized cost is O(1) door doubling strategy
     *
     * @return void
     */
    private function resize(): void
    {
        $oldBuckets = $this->buckets;
        $this->capacity *= 2;
        $this->buckets = array_fill(0, $this->capacity, null);
        $this->size = 0;

        // Re-hash alle entries
        foreach ($oldBuckets as $bucket) {
            $current = $bucket;
            while ($current !== null) {
                $this->put($current->key, $current->value);
                $current = $current->next;
            }
        }
    }

    /**
     * Get current capacity (voor testing/debugging)
     *
     * @return int Current capacity
     */
    public function getCapacity(): int
    {
        return $this->capacity;
    }

    /**
     * Get current load factor (voor testing/debugging)
     *
     * @return float Current load factor
     */
    public function getLoadFactorValue(): float
    {
        return $this->getLoadFactor();
    }
}
