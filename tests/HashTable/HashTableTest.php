<?php

namespace Wuppo\ADP\Tests\HashTable;

use PHPUnit\Framework\TestCase;
use Wuppo\ADP\HashTable\HashTable;

/**
 * Test suite voor Hash Table
 *
 * Test correctheid, collision handling en type-onafhankelijkheid
 */
class HashTableTest extends TestCase
{
    private HashTable $table;

    protected function setUp(): void
    {
        $this->table = new HashTable();
    }

    public function testNewTableIsEmpty(): void
    {
        $this->assertTrue($this->table->isEmpty());
        $this->assertEquals(0, $this->table->size());
    }

    public function testPutAndGet(): void
    {
        $this->table->put("key1", "value1");

        $this->assertEquals("value1", $this->table->get("key1"));
        $this->assertEquals(1, $this->table->size());
        $this->assertFalse($this->table->isEmpty());
    }

    public function testPutMultiple(): void
    {
        $this->table->put("key1", "value1");
        $this->table->put("key2", "value2");
        $this->table->put("key3", "value3");

        $this->assertEquals("value1", $this->table->get("key1"));
        $this->assertEquals("value2", $this->table->get("key2"));
        $this->assertEquals("value3", $this->table->get("key3"));
        $this->assertEquals(3, $this->table->size());
    }

    public function testPutOverwritesExistingKey(): void
    {
        $this->table->put("key1", "value1");
        $this->table->put("key1", "value2");

        $this->assertEquals("value2", $this->table->get("key1"));
        $this->assertEquals(1, $this->table->size()); // Size should not increase
    }

    public function testGetNonExistentKey(): void
    {
        $this->assertNull($this->table->get("nonexistent"));
    }

    public function testRemove(): void
    {
        $this->table->put("key1", "value1");
        $this->table->put("key2", "value2");

        $this->assertTrue($this->table->remove("key1"));
        $this->assertNull($this->table->get("key1"));
        $this->assertEquals("value2", $this->table->get("key2"));
        $this->assertEquals(1, $this->table->size());
    }

    public function testRemoveNonExistent(): void
    {
        $this->assertFalse($this->table->remove("nonexistent"));
    }

    public function testContains(): void
    {
        $this->table->put("key1", "value1");

        $this->assertTrue($this->table->contains("key1"));
        $this->assertFalse($this->table->contains("key2"));
    }

    public function testClear(): void
    {
        $this->table->put("key1", "value1");
        $this->table->put("key2", "value2");
        $this->table->put("key3", "value3");

        $this->table->clear();

        $this->assertTrue($this->table->isEmpty());
        $this->assertEquals(0, $this->table->size());
        $this->assertNull($this->table->get("key1"));
    }

    public function testKeys(): void
    {
        $this->table->put("key1", "value1");
        $this->table->put("key2", "value2");
        $this->table->put("key3", "value3");

        $keys = $this->table->keys();

        $this->assertCount(3, $keys);
        $this->assertContains("key1", $keys);
        $this->assertContains("key2", $keys);
        $this->assertContains("key3", $keys);
    }

    public function testValues(): void
    {
        $this->table->put("key1", "value1");
        $this->table->put("key2", "value2");
        $this->table->put("key3", "value3");

        $values = $this->table->values();

        $this->assertCount(3, $values);
        $this->assertContains("value1", $values);
        $this->assertContains("value2", $values);
        $this->assertContains("value3", $values);
    }

    public function testIntegerKeys(): void
    {
        $this->table->put(1, "one");
        $this->table->put(2, "two");
        $this->table->put(100, "hundred");

        $this->assertEquals("one", $this->table->get(1));
        $this->assertEquals("two", $this->table->get(2));
        $this->assertEquals("hundred", $this->table->get(100));
    }

    public function testIntegerValues(): void
    {
        $this->table->put("key1", 1);
        $this->table->put("key2", 2);
        $this->table->put("key3", 100);

        $this->assertEquals(1, $this->table->get("key1"));
        $this->assertEquals(2, $this->table->get("key2"));
        $this->assertEquals(100, $this->table->get("key3"));
    }

    public function testObjectValues(): void
    {
        $obj1 = new \stdClass();
        $obj1->name = "Object 1";

        $obj2 = new \stdClass();
        $obj2->name = "Object 2";

        $this->table->put("key1", $obj1);
        $this->table->put("key2", $obj2);

        $this->assertSame($obj1, $this->table->get("key1"));
        $this->assertSame($obj2, $this->table->get("key2"));
    }

    public function testObjectKeys(): void
    {
        $obj1 = new \stdClass();
        $obj2 = new \stdClass();

        $this->table->put($obj1, "value1");
        $this->table->put($obj2, "value2");

        $this->assertEquals("value1", $this->table->get($obj1));
        $this->assertEquals("value2", $this->table->get($obj2));
    }

    public function testMixedTypes(): void
    {
        $this->table->put("string", "value");
        $this->table->put(42, "integer");
        $this->table->put(3.14, "float");

        $this->assertEquals("value", $this->table->get("string"));
        $this->assertEquals("integer", $this->table->get(42));
        $this->assertEquals("float", $this->table->get(3.14));
    }

    public function testCollisionHandling(): void
    {
        // Create small table to force collisions
        $table = new HashTable(2);

        // Add more items than buckets to force collisions
        $table->put("key1", "value1");
        $table->put("key2", "value2");
        $table->put("key3", "value3");
        $table->put("key4", "value4");

        // All values should still be retrievable
        $this->assertEquals("value1", $table->get("key1"));
        $this->assertEquals("value2", $table->get("key2"));
        $this->assertEquals("value3", $table->get("key3"));
        $this->assertEquals("value4", $table->get("key4"));
        $this->assertEquals(4, $table->size());
    }

    public function testResizing(): void
    {
        $table = new HashTable(4);
        $initialCapacity = $table->getCapacity();

        // Add enough items to trigger resize (load factor > 0.75)
        for ($i = 0; $i < 10; $i++) {
            $table->put("key$i", "value$i");
        }

        $newCapacity = $table->getCapacity();

        // Capacity should have increased
        $this->assertGreaterThan($initialCapacity, $newCapacity);

        // All values should still be retrievable after resize
        for ($i = 0; $i < 10; $i++) {
            $this->assertEquals("value$i", $table->get("key$i"));
        }
    }

    public function testLoadFactor(): void
    {
        $table = new HashTable(10);

        // Add items and check load factor
        $table->put("key1", "value1");
        $this->assertEquals(0.1, $table->getLoadFactorValue(), 0.01);

        $table->put("key2", "value2");
        $this->assertEquals(0.2, $table->getLoadFactorValue(), 0.01);

        for ($i = 3; $i <= 7; $i++) {
            $table->put("key$i", "value$i");
        }

        $this->assertEquals(0.7, $table->getLoadFactorValue(), 0.01);
    }

    public function testLargeDataset(): void
    {
        // Test with 1000 entries
        for ($i = 0; $i < 1000; $i++) {
            $this->table->put("key$i", "value$i");
        }

        $this->assertEquals(1000, $this->table->size());

        // Verify all entries are retrievable
        for ($i = 0; $i < 1000; $i++) {
            $this->assertEquals("value$i", $this->table->get("key$i"));
        }

        // Remove half
        for ($i = 0; $i < 500; $i++) {
            $this->assertTrue($this->table->remove("key$i"));
        }

        $this->assertEquals(500, $this->table->size());

        // Verify removed entries are gone
        for ($i = 0; $i < 500; $i++) {
            $this->assertNull($this->table->get("key$i"));
        }

        // Verify remaining entries are still there
        for ($i = 500; $i < 1000; $i++) {
            $this->assertEquals("value$i", $this->table->get("key$i"));
        }
    }

    public function testNullValues(): void
    {
        $this->table->put("key1", null);

        // Contains should work with null values
        $this->assertTrue($this->table->contains("key1"));
        $this->assertNull($this->table->get("key1"));
    }

    public function testEmptyStringKey(): void
    {
        $this->table->put("", "empty");

        $this->assertEquals("empty", $this->table->get(""));
        $this->assertTrue($this->table->contains(""));
    }

    public function testRemoveFromChain(): void
    {
        // Create small table to force collision
        $table = new HashTable(1);

        $table->put("key1", "value1");
        $table->put("key2", "value2");
        $table->put("key3", "value3");

        // Remove middle element from chain
        $table->remove("key2");

        $this->assertEquals("value1", $table->get("key1"));
        $this->assertNull($table->get("key2"));
        $this->assertEquals("value3", $table->get("key3"));
        $this->assertEquals(2, $table->size());
    }

    public function testUpdateValueInChain(): void
    {
        // Create small table to force collision
        $table = new HashTable(1);

        $table->put("key1", "value1");
        $table->put("key2", "value2");
        $table->put("key3", "value3");

        // Update value in chain
        $table->put("key2", "updated");

        $this->assertEquals("value1", $table->get("key1"));
        $this->assertEquals("updated", $table->get("key2"));
        $this->assertEquals("value3", $table->get("key3"));
        $this->assertEquals(3, $table->size()); // Size should not change
    }
}
