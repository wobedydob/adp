<?php

namespace Wuppo\ADP\Tests\PriorityQueue;

use PHPUnit\Framework\TestCase;
use Wuppo\ADP\PriorityQueue\PriorityQueue;

/**
 * Test suite voor Priority Queue
 *
 * Test correctheid van heap operaties en type-onafhankelijkheid
 */
class PriorityQueueTest extends TestCase
{
    private PriorityQueue $queue;

    protected function setUp(): void
    {
        $this->queue = new PriorityQueue();
    }

    public function testNewQueueIsEmpty(): void
    {
        $this->assertTrue($this->queue->isEmpty());
        $this->assertEquals(0, $this->queue->size());
    }

    public function testEnqueueSingleElement(): void
    {
        $this->queue->enqueue(5);

        $this->assertFalse($this->queue->isEmpty());
        $this->assertEquals(1, $this->queue->size());
        $this->assertEquals(5, $this->queue->peek());
    }

    public function testEnqueueMultipleElements(): void
    {
        $this->queue->enqueue(5);
        $this->queue->enqueue(3);
        $this->queue->enqueue(7);
        $this->queue->enqueue(1);

        $this->assertEquals(4, $this->queue->size());
        $this->assertEquals(1, $this->queue->peek()); // Min-heap: kleinste eerst
    }

    public function testDequeueReturnsHighestPriority(): void
    {
        $this->queue->enqueue(5);
        $this->queue->enqueue(3);
        $this->queue->enqueue(7);
        $this->queue->enqueue(1);

        $this->assertEquals(1, $this->queue->dequeue());
        $this->assertEquals(3, $this->queue->dequeue());
        $this->assertEquals(5, $this->queue->dequeue());
        $this->assertEquals(7, $this->queue->dequeue());
        $this->assertTrue($this->queue->isEmpty());
    }

    public function testPriorityOrdering(): void
    {
        $elements = [15, 10, 20, 8, 12, 25, 6];

        foreach ($elements as $element) {
            $this->queue->enqueue($element);
        }

        $sorted = [];
        while (!$this->queue->isEmpty()) {
            $sorted[] = $this->queue->dequeue();
        }

        $this->assertEquals([6, 8, 10, 12, 15, 20, 25], $sorted);
    }

    public function testPeekDoesNotRemove(): void
    {
        $this->queue->enqueue(5);
        $this->queue->enqueue(3);

        $this->assertEquals(3, $this->queue->peek());
        $this->assertEquals(3, $this->queue->peek());
        $this->assertEquals(2, $this->queue->size());
    }

    public function testDequeueFromEmptyThrowsException(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->queue->dequeue();
    }

    public function testPeekEmptyThrowsException(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->queue->peek();
    }

    public function testClear(): void
    {
        $this->queue->enqueue(1);
        $this->queue->enqueue(2);
        $this->queue->enqueue(3);

        $this->queue->clear();

        $this->assertTrue($this->queue->isEmpty());
        $this->assertEquals(0, $this->queue->size());
    }

    public function testMaxHeapWithCustomComparator(): void
    {
        // Max-heap: grootste element heeft hoogste prioriteit
        $comparator = function ($a, $b) {
            if ($a > $b) return -1;
            if ($a < $b) return 1;
            return 0;
        };

        $queue = new PriorityQueue($comparator);
        $queue->enqueue(5);
        $queue->enqueue(3);
        $queue->enqueue(7);
        $queue->enqueue(1);

        $this->assertEquals(7, $queue->dequeue());
        $this->assertEquals(5, $queue->dequeue());
        $this->assertEquals(3, $queue->dequeue());
        $this->assertEquals(1, $queue->dequeue());
    }

    public function testStringsWithDefaultComparator(): void
    {
        $this->queue->enqueue("delta");
        $this->queue->enqueue("alpha");
        $this->queue->enqueue("charlie");
        $this->queue->enqueue("bravo");

        $this->assertEquals("alpha", $this->queue->dequeue());
        $this->assertEquals("bravo", $this->queue->dequeue());
        $this->assertEquals("charlie", $this->queue->dequeue());
        $this->assertEquals("delta", $this->queue->dequeue());
    }

    public function testObjectsWithCustomComparator(): void
    {
        $task1 = new \stdClass();
        $task1->priority = 3;
        $task1->name = "Low priority";

        $task2 = new \stdClass();
        $task2->priority = 1;
        $task2->name = "High priority";

        $task3 = new \stdClass();
        $task3->priority = 2;
        $task3->name = "Medium priority";

        $comparator = function ($a, $b) {
            if ($a->priority < $b->priority) return -1;
            if ($a->priority > $b->priority) return 1;
            return 0;
        };

        $queue = new PriorityQueue($comparator);
        $queue->enqueue($task1);
        $queue->enqueue($task2);
        $queue->enqueue($task3);

        $this->assertEquals("High priority", $queue->dequeue()->name);
        $this->assertEquals("Medium priority", $queue->dequeue()->name);
        $this->assertEquals("Low priority", $queue->dequeue()->name);
    }

    public function testDuplicatePriorities(): void
    {
        $this->queue->enqueue(5);
        $this->queue->enqueue(3);
        $this->queue->enqueue(5);
        $this->queue->enqueue(3);
        $this->queue->enqueue(1);

        $this->assertEquals(1, $this->queue->dequeue());

        $next = $this->queue->dequeue();
        $this->assertEquals(3, $next);

        $next = $this->queue->dequeue();
        $this->assertEquals(3, $next);

        $next = $this->queue->dequeue();
        $this->assertEquals(5, $next);

        $next = $this->queue->dequeue();
        $this->assertEquals(5, $next);
    }

    public function testLargeDataset(): void
    {
        // Voeg 1000 random elementen toe
        mt_srand(42);
        $elements = [];
        for ($i = 0; $i < 1000; $i++) {
            $element = mt_rand(1, 10000);
            $elements[] = $element;
            $this->queue->enqueue($element);
        }

        $this->assertEquals(1000, $this->queue->size());

        // Dequeue alle elementen en check dat ze gesorteerd zijn
        $previous = $this->queue->dequeue();
        while (!$this->queue->isEmpty()) {
            $current = $this->queue->dequeue();
            $this->assertGreaterThanOrEqual($previous, $current);
            $previous = $current;
        }
    }

    public function testInterleavedEnqueueDequeue(): void
    {
        $this->queue->enqueue(5);
        $this->queue->enqueue(3);

        $this->assertEquals(3, $this->queue->dequeue());

        $this->queue->enqueue(1);
        $this->queue->enqueue(7);

        $this->assertEquals(1, $this->queue->dequeue());
        $this->assertEquals(5, $this->queue->dequeue());

        $this->queue->enqueue(2);

        $this->assertEquals(2, $this->queue->dequeue());
        $this->assertEquals(7, $this->queue->dequeue());
        $this->assertTrue($this->queue->isEmpty());
    }

    public function testNegativeNumbers(): void
    {
        $this->queue->enqueue(3);
        $this->queue->enqueue(-1);
        $this->queue->enqueue(0);
        $this->queue->enqueue(-5);
        $this->queue->enqueue(2);

        $this->assertEquals(-5, $this->queue->dequeue());
        $this->assertEquals(-1, $this->queue->dequeue());
        $this->assertEquals(0, $this->queue->dequeue());
        $this->assertEquals(2, $this->queue->dequeue());
        $this->assertEquals(3, $this->queue->dequeue());
    }

    public function testFloatingPoint(): void
    {
        $this->queue->enqueue(3.14);
        $this->queue->enqueue(1.41);
        $this->queue->enqueue(2.71);
        $this->queue->enqueue(0.5);

        $this->assertEquals(0.5, $this->queue->dequeue());
        $this->assertEquals(1.41, $this->queue->dequeue());
        $this->assertEquals(2.71, $this->queue->dequeue());
        $this->assertEquals(3.14, $this->queue->dequeue());
    }

    public function testHeapPropertyMaintained(): void
    {
        // Test dat heap property behouden blijft na vele operaties
        mt_srand(42);

        for ($i = 0; $i < 100; $i++) {
            $this->queue->enqueue(mt_rand(1, 100));
        }

        // Dequeue 50 elementen
        for ($i = 0; $i < 50; $i++) {
            $this->queue->dequeue();
        }

        // Voeg nog 50 toe
        for ($i = 0; $i < 50; $i++) {
            $this->queue->enqueue(mt_rand(1, 100));
        }

        // Check dat alle elementen nog steeds in prioriteit volgorde komen
        $previous = PHP_INT_MIN;
        while (!$this->queue->isEmpty()) {
            $current = $this->queue->dequeue();
            $this->assertGreaterThanOrEqual($previous, $current);
            $previous = $current;
        }
    }
}
