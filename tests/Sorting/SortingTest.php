<?php

namespace Wuppo\ADP\Tests\Sorting;

use PHPUnit\Framework\TestCase;
use Wuppo\ADP\Sorting\MergeSort;
use Wuppo\ADP\Sorting\QuickSort;
use Wuppo\ADP\Sorting\InsertionSort;

/**
 * Test suite voor alle sorteeralgoritmes
 *
 * Test correctheid, type-onafhankelijkheid en edge cases
 */
class SortingTest extends TestCase
{
    /**
     * Data provider voor alle sort algoritmes
     */
    public function sortAlgorithmProvider(): array
    {
        return [
            'MergeSort' => [MergeSort::class],
            'QuickSort' => [QuickSort::class],
            'InsertionSort' => [InsertionSort::class],
        ];
    }

    /**
     * @dataProvider sortAlgorithmProvider
     */
    public function testEmptyArray(string $sortClass): void
    {
        $array = [];
        $sorted = $sortClass::sort($array);
        $this->assertEquals([], $sorted);
    }

    /**
     * @dataProvider sortAlgorithmProvider
     */
    public function testSingleElement(string $sortClass): void
    {
        $array = [42];
        $sorted = $sortClass::sort($array);
        $this->assertEquals([42], $sorted);
    }

    /**
     * @dataProvider sortAlgorithmProvider
     */
    public function testTwoElements(string $sortClass): void
    {
        $array = [2, 1];
        $sorted = $sortClass::sort($array);
        $this->assertEquals([1, 2], $sorted);
    }

    /**
     * @dataProvider sortAlgorithmProvider
     */
    public function testAlreadySorted(string $sortClass): void
    {
        $array = [1, 2, 3, 4, 5];
        $sorted = $sortClass::sort($array);
        $this->assertEquals([1, 2, 3, 4, 5], $sorted);
        $this->assertTrue($sortClass::isSorted($sorted));
    }

    /**
     * @dataProvider sortAlgorithmProvider
     */
    public function testReverseSorted(string $sortClass): void
    {
        $array = [5, 4, 3, 2, 1];
        $sorted = $sortClass::sort($array);
        $this->assertEquals([1, 2, 3, 4, 5], $sorted);
        $this->assertTrue($sortClass::isSorted($sorted));
    }

    /**
     * @dataProvider sortAlgorithmProvider
     */
    public function testRandomIntegers(string $sortClass): void
    {
        $array = [3, 7, 1, 9, 2, 8, 5, 4, 6];
        $sorted = $sortClass::sort($array);
        $this->assertEquals([1, 2, 3, 4, 5, 6, 7, 8, 9], $sorted);
        $this->assertTrue($sortClass::isSorted($sorted));
    }

    /**
     * @dataProvider sortAlgorithmProvider
     */
    public function testDuplicates(string $sortClass): void
    {
        $array = [3, 1, 4, 1, 5, 9, 2, 6, 5, 3];
        $sorted = $sortClass::sort($array);
        $expected = [1, 1, 2, 3, 3, 4, 5, 5, 6, 9];
        $this->assertEquals($expected, $sorted);
        $this->assertTrue($sortClass::isSorted($sorted));
    }

    /**
     * @dataProvider sortAlgorithmProvider
     */
    public function testAllSameElements(string $sortClass): void
    {
        $array = [5, 5, 5, 5, 5];
        $sorted = $sortClass::sort($array);
        $this->assertEquals([5, 5, 5, 5, 5], $sorted);
        $this->assertTrue($sortClass::isSorted($sorted));
    }

    /**
     * @dataProvider sortAlgorithmProvider
     */
    public function testNegativeNumbers(string $sortClass): void
    {
        $array = [3, -1, 4, -5, 2, 0, -3];
        $sorted = $sortClass::sort($array);
        $this->assertEquals([-5, -3, -1, 0, 2, 3, 4], $sorted);
        $this->assertTrue($sortClass::isSorted($sorted));
    }

    /**
     * @dataProvider sortAlgorithmProvider
     */
    public function testFloatingPoint(string $sortClass): void
    {
        $array = [3.14, 1.41, 2.71, 0.5, 9.99];
        $sorted = $sortClass::sort($array);
        $this->assertEquals([0.5, 1.41, 2.71, 3.14, 9.99], $sorted);
        $this->assertTrue($sortClass::isSorted($sorted));
    }

    /**
     * @dataProvider sortAlgorithmProvider
     */
    public function testStrings(string $sortClass): void
    {
        $array = ['delta', 'alpha', 'charlie', 'bravo'];
        $sorted = $sortClass::sort($array);
        $this->assertEquals(['alpha', 'bravo', 'charlie', 'delta'], $sorted);
        $this->assertTrue($sortClass::isSorted($sorted));
    }

    /**
     * @dataProvider sortAlgorithmProvider
     */
    public function testCustomComparator(string $sortClass): void
    {
        $array = [1, 2, 3, 4, 5];

        // Reverse comparator (descending order)
        $comparator = function ($a, $b) {
            if ($a > $b) return -1;
            if ($a < $b) return 1;
            return 0;
        };

        $sorted = $sortClass::sort($array, $comparator);
        $this->assertEquals([5, 4, 3, 2, 1], $sorted);
        $this->assertTrue($sortClass::isSorted($sorted, $comparator));
    }

    /**
     * @dataProvider sortAlgorithmProvider
     */
    public function testObjectsWithComparator(string $sortClass): void
    {
        $obj1 = new \stdClass();
        $obj1->value = 3;
        $obj2 = new \stdClass();
        $obj2->value = 1;
        $obj3 = new \stdClass();
        $obj3->value = 2;

        $array = [$obj1, $obj2, $obj3];

        $comparator = function ($a, $b) {
            if ($a->value < $b->value) return -1;
            if ($a->value > $b->value) return 1;
            return 0;
        };

        $sorted = $sortClass::sort($array, $comparator);

        $this->assertEquals(1, $sorted[0]->value);
        $this->assertEquals(2, $sorted[1]->value);
        $this->assertEquals(3, $sorted[2]->value);
        $this->assertTrue($sortClass::isSorted($sorted, $comparator));
    }

    /**
     * @dataProvider sortAlgorithmProvider
     */
    public function testLargeRandomDataset(string $sortClass): void
    {
        // Reproduceerbare random data
        mt_srand(42);
        $size = 1000;
        $array = [];

        for ($i = 0; $i < $size; $i++) {
            $array[] = mt_rand(1, 10000);
        }

        $sorted = $sortClass::sort($array);

        $this->assertEquals($size, count($sorted));
        $this->assertTrue($sortClass::isSorted($sorted));
    }

    /**
     * @dataProvider sortAlgorithmProvider
     */
    public function testNearlySortedData(string $sortClass): void
    {
        // Bijna gesorteerde data (insertion sort zou hier snel mee zijn)
        $array = range(1, 100);

        // Swap 5 random pairs
        mt_srand(42);
        for ($i = 0; $i < 5; $i++) {
            $idx1 = mt_rand(0, 99);
            $idx2 = mt_rand(0, 99);
            $temp = $array[$idx1];
            $array[$idx1] = $array[$idx2];
            $array[$idx2] = $temp;
        }

        $sorted = $sortClass::sort($array);

        $this->assertEquals(range(1, 100), $sorted);
        $this->assertTrue($sortClass::isSorted($sorted));
    }

    public function testIsSortedReturnsFalseForUnsorted(): void
    {
        $array = [3, 1, 2];
        $this->assertFalse(MergeSort::isSorted($array));
        $this->assertFalse(QuickSort::isSorted($array));
        $this->assertFalse(InsertionSort::isSorted($array));
    }

    public function testIsSortedReturnsTrueForSorted(): void
    {
        $array = [1, 2, 3];
        $this->assertTrue(MergeSort::isSorted($array));
        $this->assertTrue(QuickSort::isSorted($array));
        $this->assertTrue(InsertionSort::isSorted($array));
    }
}
