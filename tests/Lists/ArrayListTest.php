<?php

namespace Wuppo\ADP\Tests\Lists;

use PHPUnit\Framework\TestCase;
use Wuppo\ADP\Lists\ArrayList;

/**
 * Test suite voor ArrayList
 *
 * Test correctheid van alle operaties en type-onafhankelijkheid
 */
class ArrayListTest extends TestCase
{
    private ArrayList $list;

    protected function setUp(): void
    {
        $this->list = new ArrayList();
    }

    public function testNewListIsEmpty(): void
    {
        $this->assertTrue($this->list->isEmpty());
        $this->assertEquals(0, $this->list->size());
    }

    public function testAddIntegers(): void
    {
        $this->list->add(1);
        $this->list->add(2);
        $this->list->add(3);

        $this->assertEquals(3, $this->list->size());
        $this->assertEquals(1, $this->list->get(0));
        $this->assertEquals(2, $this->list->get(1));
        $this->assertEquals(3, $this->list->get(2));
    }

    public function testAddStrings(): void
    {
        $this->list->add("hello");
        $this->list->add("world");

        $this->assertEquals(2, $this->list->size());
        $this->assertEquals("hello", $this->list->get(0));
        $this->assertEquals("world", $this->list->get(1));
    }

    public function testAddObjects(): void
    {
        $obj1 = new \stdClass();
        $obj1->name = "Test";
        $obj2 = new \stdClass();
        $obj2->name = "Test2";

        $this->list->add($obj1);
        $this->list->add($obj2);

        $this->assertEquals(2, $this->list->size());
        $this->assertSame($obj1, $this->list->get(0));
        $this->assertSame($obj2, $this->list->get(1));
    }

    public function testAddMixedTypes(): void
    {
        $this->list->add(1);
        $this->list->add("string");
        $this->list->add(3.14);
        $this->list->add(true);

        $this->assertEquals(4, $this->list->size());
        $this->assertEquals(1, $this->list->get(0));
        $this->assertEquals("string", $this->list->get(1));
        $this->assertEquals(3.14, $this->list->get(2));
        $this->assertEquals(true, $this->list->get(3));
    }

    public function testAddAt(): void
    {
        $this->list->add(1);
        $this->list->add(3);
        $this->list->addAt(1, 2);

        $this->assertEquals(3, $this->list->size());
        $this->assertEquals(1, $this->list->get(0));
        $this->assertEquals(2, $this->list->get(1));
        $this->assertEquals(3, $this->list->get(2));
    }

    public function testAddAtBeginning(): void
    {
        $this->list->add(2);
        $this->list->add(3);
        $this->list->addAt(0, 1);

        $this->assertEquals(3, $this->list->size());
        $this->assertEquals(1, $this->list->get(0));
        $this->assertEquals(2, $this->list->get(1));
        $this->assertEquals(3, $this->list->get(2));
    }

    public function testAddAtEnd(): void
    {
        $this->list->add(1);
        $this->list->add(2);
        $this->list->addAt(2, 3);

        $this->assertEquals(3, $this->list->size());
        $this->assertEquals(3, $this->list->get(2));
    }

    public function testAddAtInvalidIndexThrowsException(): void
    {
        $this->expectException(\OutOfRangeException::class);
        $this->list->addAt(5, "invalid");
    }

    public function testSet(): void
    {
        $this->list->add(1);
        $this->list->add(2);
        $oldValue = $this->list->set(1, 99);

        $this->assertEquals(2, $oldValue);
        $this->assertEquals(99, $this->list->get(1));
    }

    public function testSetInvalidIndexThrowsException(): void
    {
        $this->expectException(\OutOfRangeException::class);
        $this->list->set(0, "invalid");
    }

    public function testRemove(): void
    {
        $this->list->add(1);
        $this->list->add(2);
        $this->list->add(3);

        $removed = $this->list->remove(1);

        $this->assertEquals(2, $removed);
        $this->assertEquals(2, $this->list->size());
        $this->assertEquals(1, $this->list->get(0));
        $this->assertEquals(3, $this->list->get(1));
    }

    public function testRemoveFirst(): void
    {
        $this->list->add(1);
        $this->list->add(2);
        $this->list->add(3);

        $removed = $this->list->remove(0);

        $this->assertEquals(1, $removed);
        $this->assertEquals(2, $this->list->size());
        $this->assertEquals(2, $this->list->get(0));
        $this->assertEquals(3, $this->list->get(1));
    }

    public function testRemoveLast(): void
    {
        $this->list->add(1);
        $this->list->add(2);
        $this->list->add(3);

        $removed = $this->list->remove(2);

        $this->assertEquals(3, $removed);
        $this->assertEquals(2, $this->list->size());
        $this->assertEquals(1, $this->list->get(0));
        $this->assertEquals(2, $this->list->get(1));
    }

    public function testRemoveInvalidIndexThrowsException(): void
    {
        $this->expectException(\OutOfRangeException::class);
        $this->list->remove(0);
    }

    public function testContains(): void
    {
        $this->list->add(1);
        $this->list->add(2);
        $this->list->add(3);

        $this->assertTrue($this->list->contains(2));
        $this->assertFalse($this->list->contains(99));
    }

    public function testIndexOf(): void
    {
        $this->list->add("a");
        $this->list->add("b");
        $this->list->add("c");

        $this->assertEquals(1, $this->list->indexOf("b"));
        $this->assertEquals(-1, $this->list->indexOf("z"));
    }

    public function testClear(): void
    {
        $this->list->add(1);
        $this->list->add(2);
        $this->list->add(3);

        $this->list->clear();

        $this->assertTrue($this->list->isEmpty());
        $this->assertEquals(0, $this->list->size());
    }

    public function testGrowth(): void
    {
        $list = new ArrayList(2);

        // Add more elements than initial capacity
        for ($i = 0; $i < 10; $i++) {
            $list->add($i);
        }

        $this->assertEquals(10, $list->size());

        // Verify all elements are correct
        for ($i = 0; $i < 10; $i++) {
            $this->assertEquals($i, $list->get($i));
        }
    }

    public function testLargeDataset(): void
    {
        // Test with reproducible random data
        mt_srand(42);
        $testSize = 1000;

        for ($i = 0; $i < $testSize; $i++) {
            $this->list->add(mt_rand(1, 10000));
        }

        $this->assertEquals($testSize, $this->list->size());
    }

    public function testGetInvalidIndexThrowsException(): void
    {
        $this->expectException(\OutOfRangeException::class);
        $this->list->get(0);
    }

    public function testGetNegativeIndexThrowsException(): void
    {
        $this->list->add(1);
        $this->expectException(\OutOfRangeException::class);
        $this->list->get(-1);
    }
}
