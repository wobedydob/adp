<?php

namespace Wuppo\ADP\Search;

/**
 * Binary Search Tree (BST) implementatie
 *
 * Een binary search tree waarbij elke node maximaal 2 children heeft:
 * - Left child heeft waarde < parent
 * - Right child heeft waarde > parent
 *
 * Type-onafhankelijk - werkt met elk type data via comparator.
 *
 * Time Complexity (balanced tree):
 * - insert:   O(log n) average, O(n) worst case (degenerate tree)
 * - search:   O(log n) average, O(n) worst case
 * - delete:   O(log n) average, O(n) worst case
 * - min/max:  O(log n) average, O(n) worst case
 * - traverse: O(n) - bezoekt elke node
 *
 * Space Complexity: O(n) voor nodes + O(h) voor recursie stack (h = height)
 *
 * BST Property:
 * - Voor elke node: left subtree values < node value < right subtree values
 * - Inorder traversal geeft gesorteerde volgorde
 *
 * Voordelen:
 * - O(log n) operaties in balanced tree
 * - Natuurlijke sortering via inorder traversal
 * - Geen extra geheugen voor sorting
 * - Dynamic: insert/delete zonder reshuffling
 *
 * Nadelen:
 * - Kan unbalanced worden → O(n) worst case
 * - Geen guaranteed O(log n) zoals balanced trees (AVL, Red-Black)
 * - Slechter dan hash table voor pure lookup (O(1) vs O(log n))
 *
 * Wanneer te gebruiken:
 * - Je hebt ordered data nodig
 * - Range queries (findMin, findMax, range search)
 * - In-order traversal voor sorted output
 * - Dynamic dataset (veel insert/delete)
 */
class BinarySearchTree
{
    /** @var BSTNode|null Root node van de tree */
    private ?BSTNode $root;

    /** @var int Aantal nodes in de tree */
    private int $size;

    /** @var callable Comparator voor vergelijking */
    private $comparator;

    /**
     * Constructor
     *
     * @param callable|null $comparator Comparator functie (a, b) -> int
     *                                  Return < 0 als a < b
     *                                  Return 0 als a == b
     *                                  Return > 0 als a > b
     *                                  Default: natural ordering
     */
    public function __construct(?callable $comparator = null)
    {
        $this->root = null;
        $this->size = 0;

        if ($comparator === null) {
            $comparator = function ($a, $b) {
                if ($a < $b) return -1;
                if ($a > $b) return 1;
                return 0;
            };
        }

        $this->comparator = $comparator;
    }

    /**
     * Voeg waarde toe aan de tree
     *
     * Time Complexity: O(log n) average, O(n) worst case
     * - Moet pad van root naar leaf volgen
     * - Balanced tree: O(log n) - height = log n
     * - Degenerate tree: O(n) - height = n
     *
     * Best case: O(1) - tree is leeg
     * Worst case: O(n) - tree is volledig unbalanced (linked list)
     *
     * @param mixed $data De toe te voegen waarde
     * @return void
     */
    public function insert($data): void
    {
        $this->root = $this->insertRecursive($this->root, $data);
        $this->size++;
    }

    /**
     * Zoek waarde in de tree
     *
     * Time Complexity: O(log n) average, O(n) worst case
     *
     * @param mixed $data De te zoeken waarde
     * @return bool True als waarde gevonden
     */
    public function search($data): bool
    {
        return $this->searchRecursive($this->root, $data);
    }

    /**
     * Alias voor search
     *
     * @param mixed $data De te zoeken waarde
     * @return bool True als waarde gevonden
     */
    public function contains($data): bool
    {
        return $this->search($data);
    }

    /**
     * Verwijder waarde uit de tree
     *
     * Time Complexity: O(log n) average, O(n) worst case
     * - Zoeken: O(log n)
     * - Verwijderen: O(1) voor leaf/single child
     * - Finding successor: O(log n) voor node met 2 children
     *
     * Drie cases:
     * 1. Leaf node: simpel verwijderen
     * 2. Node met 1 child: vervang door child
     * 3. Node met 2 children: vervang door inorder successor
     *
     * @param mixed $data De te verwijderen waarde
     * @return bool True als waarde verwijderd, false als niet gevonden
     */
    public function delete($data): bool
    {
        $initialSize = $this->size;
        $this->root = $this->deleteRecursive($this->root, $data);
        return $this->size < $initialSize;
    }

    /**
     * Vind minimum waarde in de tree
     *
     * Time Complexity: O(log n) average, O(n) worst case
     * - Ga steeds naar links tot je leaf bereikt
     *
     * @return mixed|null Minimum waarde of null als tree leeg
     */
    public function findMin()
    {
        if ($this->root === null) {
            return null;
        }

        return $this->findMinNode($this->root)->data;
    }

    /**
     * Vind maximum waarde in de tree
     *
     * Time Complexity: O(log n) average, O(n) worst case
     * - Ga steeds naar rechts tot je leaf bereikt
     *
     * @return mixed|null Maximum waarde of null als tree leeg
     */
    public function findMax()
    {
        if ($this->root === null) {
            return null;
        }

        return $this->findMaxNode($this->root)->data;
    }

    /**
     * Inorder traversal (Left - Root - Right)
     * Geeft gesorteerde volgorde!
     *
     * Time Complexity: O(n) - bezoekt elke node precies één keer
     *
     * @return array Gesorteerde array van alle waarden
     */
    public function inorderTraversal(): array
    {
        $result = [];
        $this->inorderRecursive($this->root, $result);
        return $result;
    }

    /**
     * Preorder traversal (Root - Left - Right)
     *
     * Time Complexity: O(n)
     *
     * @return array Array van waarden in preorder
     */
    public function preorderTraversal(): array
    {
        $result = [];
        $this->preorderRecursive($this->root, $result);
        return $result;
    }

    /**
     * Postorder traversal (Left - Right - Root)
     *
     * Time Complexity: O(n)
     *
     * @return array Array van waarden in postorder
     */
    public function postorderTraversal(): array
    {
        $result = [];
        $this->postorderRecursive($this->root, $result);
        return $result;
    }

    /**
     * Haal aantal nodes op
     *
     * Time Complexity: O(1)
     *
     * @return int Aantal nodes
     */
    public function size(): int
    {
        return $this->size;
    }

    /**
     * Check of tree leeg is
     *
     * Time Complexity: O(1)
     *
     * @return bool True als leeg
     */
    public function isEmpty(): bool
    {
        return $this->root === null;
    }

    /**
     * Maak tree leeg
     *
     * Time Complexity: O(1)
     *
     * @return void
     */
    public function clear(): void
    {
        $this->root = null;
        $this->size = 0;
    }

    /**
     * Bereken height van de tree
     *
     * Time Complexity: O(n)
     *
     * @return int Height (aantal edges van root naar diepste leaf)
     */
    public function height(): int
    {
        return $this->heightRecursive($this->root);
    }

    /**
     * Recursieve insert helper
     *
     * @param BSTNode|null $node Huidige node
     * @param mixed $data Data om toe te voegen
     * @return BSTNode Nieuwe/updated node
     */
    private function insertRecursive(?BSTNode $node, $data): BSTNode
    {
        // Base case: gevonden waar nieuwe node moet komen
        if ($node === null) {
            return new BSTNode($data);
        }

        $cmp = ($this->comparator)($data, $node->data);

        if ($cmp < 0) {
            // Data is kleiner, ga naar links
            $node->left = $this->insertRecursive($node->left, $data);
        } elseif ($cmp > 0) {
            // Data is groter, ga naar rechts
            $node->right = $this->insertRecursive($node->right, $data);
        }
        // else: duplicate, negeer (of zou je kunnen vervangen)

        return $node;
    }

    /**
     * Recursieve search helper
     *
     * @param BSTNode|null $node Huidige node
     * @param mixed $data Data om te zoeken
     * @return bool True als gevonden
     */
    private function searchRecursive(?BSTNode $node, $data): bool
    {
        if ($node === null) {
            return false;
        }

        $cmp = ($this->comparator)($data, $node->data);

        if ($cmp < 0) {
            return $this->searchRecursive($node->left, $data);
        } elseif ($cmp > 0) {
            return $this->searchRecursive($node->right, $data);
        } else {
            return true; // Gevonden!
        }
    }

    /**
     * Recursieve delete helper
     *
     * @param BSTNode|null $node Huidige node
     * @param mixed $data Data om te verwijderen
     * @return BSTNode|null Nieuwe subtree root
     */
    private function deleteRecursive(?BSTNode $node, $data): ?BSTNode
    {
        if ($node === null) {
            return null;
        }

        $cmp = ($this->comparator)($data, $node->data);

        if ($cmp < 0) {
            $node->left = $this->deleteRecursive($node->left, $data);
        } elseif ($cmp > 0) {
            $node->right = $this->deleteRecursive($node->right, $data);
        } else {
            // Node gevonden! Verwijder deze node
            $this->size--;

            // Case 1: Leaf node (geen children)
            if ($node->left === null && $node->right === null) {
                return null;
            }

            // Case 2: Alleen right child
            if ($node->left === null) {
                return $node->right;
            }

            // Case 3: Alleen left child
            if ($node->right === null) {
                return $node->left;
            }

            // Case 4: Twee children
            // Vervang node data met inorder successor (kleinste in right subtree)
            $successor = $this->findMinNode($node->right);
            $node->data = $successor->data;

            // Verwijder de successor (heeft geen left child)
            $this->size++; // Compenseer want we tellen dit niet als delete
            $node->right = $this->deleteRecursive($node->right, $successor->data);
        }

        return $node;
    }

    /**
     * Vind node met minimum waarde in subtree
     *
     * @param BSTNode $node Root van subtree
     * @return BSTNode Node met minimum waarde
     */
    private function findMinNode(BSTNode $node): BSTNode
    {
        while ($node->left !== null) {
            $node = $node->left;
        }
        return $node;
    }

    /**
     * Vind node met maximum waarde in subtree
     *
     * @param BSTNode $node Root van subtree
     * @return BSTNode Node met maximum waarde
     */
    private function findMaxNode(BSTNode $node): BSTNode
    {
        while ($node->right !== null) {
            $node = $node->right;
        }
        return $node;
    }

    /**
     * Inorder traversal helper
     *
     * @param BSTNode|null $node Huidige node
     * @param array &$result Result array
     * @return void
     */
    private function inorderRecursive(?BSTNode $node, array &$result): void
    {
        if ($node === null) {
            return;
        }

        $this->inorderRecursive($node->left, $result);
        $result[] = $node->data;
        $this->inorderRecursive($node->right, $result);
    }

    /**
     * Preorder traversal helper
     *
     * @param BSTNode|null $node Huidige node
     * @param array &$result Result array
     * @return void
     */
    private function preorderRecursive(?BSTNode $node, array &$result): void
    {
        if ($node === null) {
            return;
        }

        $result[] = $node->data;
        $this->preorderRecursive($node->left, $result);
        $this->preorderRecursive($node->right, $result);
    }

    /**
     * Postorder traversal helper
     *
     * @param BSTNode|null $node Huidige node
     * @param array &$result Result array
     * @return void
     */
    private function postorderRecursive(?BSTNode $node, array &$result): void
    {
        if ($node === null) {
            return;
        }

        $this->postorderRecursive($node->left, $result);
        $this->postorderRecursive($node->right, $result);
        $result[] = $node->data;
    }

    /**
     * Height helper
     *
     * @param BSTNode|null $node Huidige node
     * @return int Height van subtree
     */
    private function heightRecursive(?BSTNode $node): int
    {
        if ($node === null) {
            return -1; // Empty tree has height -1
        }

        $leftHeight = $this->heightRecursive($node->left);
        $rightHeight = $this->heightRecursive($node->right);

        return 1 + max($leftHeight, $rightHeight);
    }
}
