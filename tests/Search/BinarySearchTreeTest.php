<?php

namespace Wuppo\ADP\Tests\Search;

use PHPUnit\Framework\TestCase;
use Wuppo\ADP\Search\BinarySearchTree;

/**
 * Test suite voor Binary Search Tree
 *
 * Test correctheid van alle BST operaties en type-onafhankelijkheid
 */
class BinarySearchTreeTest extends TestCase
{
    private BinarySearchTree $bst;

    protected function setUp(): void
    {
        $this->bst = new BinarySearchTree();
    }

    public function testNewTreeIsEmpty(): void
    {
        $this->assertTrue($this->bst->isEmpty());
        $this->assertEquals(0, $this->bst->size());
    }

    public function testInsertSingleElement(): void
    {
        $this->bst->insert(5);

        $this->assertFalse($this->bst->isEmpty());
        $this->assertEquals(1, $this->bst->size());
        $this->assertTrue($this->bst->search(5));
    }

    public function testInsertMultipleElements(): void
    {
        $this->bst->insert(5);
        $this->bst->insert(3);
        $this->bst->insert(7);
        $this->bst->insert(1);
        $this->bst->insert(9);

        $this->assertEquals(5, $this->bst->size());
        $this->assertTrue($this->bst->search(5));
        $this->assertTrue($this->bst->search(3));
        $this->assertTrue($this->bst->search(7));
        $this->assertTrue($this->bst->search(1));
        $this->assertTrue($this->bst->search(9));
    }

    public function testSearchNonExistent(): void
    {
        $this->bst->insert(5);
        $this->bst->insert(3);
        $this->bst->insert(7);

        $this->assertFalse($this->bst->search(10));
        $this->assertFalse($this->bst->search(0));
    }

    public function testContainsAlias(): void
    {
        $this->bst->insert(5);

        $this->assertTrue($this->bst->contains(5));
        $this->assertFalse($this->bst->contains(10));
    }

    public function testInorderTraversal(): void
    {
        $this->bst->insert(5);
        $this->bst->insert(3);
        $this->bst->insert(7);
        $this->bst->insert(1);
        $this->bst->insert(9);

        $result = $this->bst->inorderTraversal();

        // Inorder should give sorted order!
        $this->assertEquals([1, 3, 5, 7, 9], $result);
    }

    public function testPreorderTraversal(): void
    {
        $this->bst->insert(5);
        $this->bst->insert(3);
        $this->bst->insert(7);

        $result = $this->bst->preorderTraversal();

        // Preorder: Root first, then left, then right
        $this->assertEquals([5, 3, 7], $result);
    }

    public function testPostorderTraversal(): void
    {
        $this->bst->insert(5);
        $this->bst->insert(3);
        $this->bst->insert(7);

        $result = $this->bst->postorderTraversal();

        // Postorder: Children first, then root
        $this->assertEquals([3, 7, 5], $result);
    }

    public function testFindMin(): void
    {
        $this->assertNull($this->bst->findMin()); // Empty tree

        $this->bst->insert(5);
        $this->bst->insert(3);
        $this->bst->insert(7);
        $this->bst->insert(1);
        $this->bst->insert(9);

        $this->assertEquals(1, $this->bst->findMin());
    }

    public function testFindMax(): void
    {
        $this->assertNull($this->bst->findMax()); // Empty tree

        $this->bst->insert(5);
        $this->bst->insert(3);
        $this->bst->insert(7);
        $this->bst->insert(1);
        $this->bst->insert(9);

        $this->assertEquals(9, $this->bst->findMax());
    }

    public function testDeleteLeafNode(): void
    {
        $this->bst->insert(5);
        $this->bst->insert(3);
        $this->bst->insert(7);

        $this->assertTrue($this->bst->delete(3));

        $this->assertEquals(2, $this->bst->size());
        $this->assertFalse($this->bst->search(3));
        $this->assertTrue($this->bst->search(5));
        $this->assertTrue($this->bst->search(7));
    }

    public function testDeleteNodeWithOneChild(): void
    {
        $this->bst->insert(5);
        $this->bst->insert(3);
        $this->bst->insert(7);
        $this->bst->insert(6);

        $this->assertTrue($this->bst->delete(7));

        $this->assertEquals(3, $this->bst->size());
        $this->assertFalse($this->bst->search(7));
        $this->assertTrue($this->bst->search(6));
        $this->assertEquals([3, 5, 6], $this->bst->inorderTraversal());
    }

    public function testDeleteNodeWithTwoChildren(): void
    {
        $this->bst->insert(5);
        $this->bst->insert(3);
        $this->bst->insert(7);
        $this->bst->insert(2);
        $this->bst->insert(4);
        $this->bst->insert(6);
        $this->bst->insert(8);

        // Delete node with two children
        $this->assertTrue($this->bst->delete(3));

        $this->assertEquals(6, $this->bst->size());
        $this->assertFalse($this->bst->search(3));

        // Tree should still be valid BST
        $result = $this->bst->inorderTraversal();
        $this->assertEquals([2, 4, 5, 6, 7, 8], $result);
    }

    public function testDeleteRoot(): void
    {
        $this->bst->insert(5);
        $this->bst->insert(3);
        $this->bst->insert(7);

        $this->assertTrue($this->bst->delete(5));

        $this->assertEquals(2, $this->bst->size());
        $this->assertFalse($this->bst->search(5));
        $this->assertTrue($this->bst->search(3));
        $this->assertTrue($this->bst->search(7));
    }

    public function testDeleteNonExistent(): void
    {
        $this->bst->insert(5);

        $this->assertFalse($this->bst->delete(10));
        $this->assertEquals(1, $this->bst->size());
    }

    public function testClear(): void
    {
        $this->bst->insert(5);
        $this->bst->insert(3);
        $this->bst->insert(7);

        $this->bst->clear();

        $this->assertTrue($this->bst->isEmpty());
        $this->assertEquals(0, $this->bst->size());
        $this->assertFalse($this->bst->search(5));
    }

    public function testHeight(): void
    {
        $this->assertEquals(-1, $this->bst->height()); // Empty tree

        $this->bst->insert(5);
        $this->assertEquals(0, $this->bst->height()); // Single node

        $this->bst->insert(3);
        $this->assertEquals(1, $this->bst->height());

        $this->bst->insert(7);
        $this->assertEquals(1, $this->bst->height()); // Balanced

        $this->bst->insert(1);
        $this->assertEquals(2, $this->bst->height());
    }

    public function testStringValues(): void
    {
        $this->bst->insert("delta");
        $this->bst->insert("bravo");
        $this->bst->insert("echo");
        $this->bst->insert("alpha");
        $this->bst->insert("charlie");

        $this->assertTrue($this->bst->search("alpha"));
        $this->assertTrue($this->bst->search("charlie"));

        // Inorder should give alphabetically sorted
        $result = $this->bst->inorderTraversal();
        $this->assertEquals(["alpha", "bravo", "charlie", "delta", "echo"], $result);
    }

    public function testCustomComparator(): void
    {
        // Reverse order comparator
        $comparator = function ($a, $b) {
            if ($a > $b) return -1;
            if ($a < $b) return 1;
            return 0;
        };

        $bst = new BinarySearchTree($comparator);
        $bst->insert(5);
        $bst->insert(3);
        $bst->insert(7);
        $bst->insert(1);
        $bst->insert(9);

        // Inorder with reverse comparator gives reverse sorted
        $result = $bst->inorderTraversal();
        $this->assertEquals([9, 7, 5, 3, 1], $result);
    }

    public function testObjectsWithComparator(): void
    {
        $obj1 = new \stdClass();
        $obj1->value = 5;
        $obj2 = new \stdClass();
        $obj2->value = 3;
        $obj3 = new \stdClass();
        $obj3->value = 7;

        $comparator = function ($a, $b) {
            if ($a->value < $b->value) return -1;
            if ($a->value > $b->value) return 1;
            return 0;
        };

        $bst = new BinarySearchTree($comparator);
        $bst->insert($obj1);
        $bst->insert($obj2);
        $bst->insert($obj3);

        $this->assertTrue($bst->search($obj1));
        $this->assertTrue($bst->search($obj2));
        $this->assertTrue($bst->search($obj3));

        $result = $bst->inorderTraversal();
        $this->assertEquals(3, $result[0]->value);
        $this->assertEquals(5, $result[1]->value);
        $this->assertEquals(7, $result[2]->value);
    }

    public function testLargeDataset(): void
    {
        // Insert 1000 elements in random order
        mt_srand(42);
        $values = [];
        for ($i = 0; $i < 1000; $i++) {
            $val = mt_rand(1, 10000);
            $values[] = $val;
            $this->bst->insert($val);
        }

        // Verify all are searchable
        foreach ($values as $val) {
            $this->assertTrue($this->bst->search($val));
        }

        // Inorder should be sorted
        $result = $this->bst->inorderTraversal();
        $sortedResult = $result;
        sort($sortedResult);
        $this->assertEquals($sortedResult, $result);
    }

    public function testBalancedTree(): void
    {
        // Insert in balanced order: 4, 2, 6, 1, 3, 5, 7
        $this->bst->insert(4);
        $this->bst->insert(2);
        $this->bst->insert(6);
        $this->bst->insert(1);
        $this->bst->insert(3);
        $this->bst->insert(5);
        $this->bst->insert(7);

        // Height should be 2 (balanced)
        $this->assertEquals(2, $this->bst->height());

        // All elements should be searchable
        for ($i = 1; $i <= 7; $i++) {
            $this->assertTrue($this->bst->search($i));
        }
    }

    public function testDegenerateTree(): void
    {
        // Insert in ascending order to create degenerate tree (linked list)
        for ($i = 1; $i <= 10; $i++) {
            $this->bst->insert($i);
        }

        // Height should be 9 (n-1 for degenerate tree)
        $this->assertEquals(9, $this->bst->height());

        // But inorder should still be sorted
        $result = $this->bst->inorderTraversal();
        $this->assertEquals(range(1, 10), $result);
    }

    public function testDeleteAll(): void
    {
        $this->bst->insert(5);
        $this->bst->insert(3);
        $this->bst->insert(7);
        $this->bst->insert(1);
        $this->bst->insert(9);

        // Delete all in reverse order
        $this->assertTrue($this->bst->delete(9));
        $this->assertTrue($this->bst->delete(7));
        $this->assertTrue($this->bst->delete(5));
        $this->assertTrue($this->bst->delete(3));
        $this->assertTrue($this->bst->delete(1));

        $this->assertTrue($this->bst->isEmpty());
        $this->assertEquals(0, $this->bst->size());
    }

    public function testNegativeNumbers(): void
    {
        $this->bst->insert(0);
        $this->bst->insert(-5);
        $this->bst->insert(5);
        $this->bst->insert(-3);
        $this->bst->insert(3);

        $result = $this->bst->inorderTraversal();
        $this->assertEquals([-5, -3, 0, 3, 5], $result);
    }

    public function testFloatingPoint(): void
    {
        $this->bst->insert(3.14);
        $this->bst->insert(1.41);
        $this->bst->insert(2.71);

        $result = $this->bst->inorderTraversal();
        $this->assertEquals([1.41, 2.71, 3.14], $result);
    }
}
