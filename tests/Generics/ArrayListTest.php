<?php

namespace Wuppo\ADP\Tests\Generics;

use PHPUnit\Framework\TestCase;
use Wuppo\ADP\Generics\ArrayList;
use Wuppo\ADP\Generics\Cat;
use Wuppo\ADP\Generics\DataType;
use Wuppo\ADP\Generics\Dog;
use Wuppo\ADP\Generics\InvalidTypeException;

/**
 * Tests voor ArrayList - Type-safe generics implementatie
 */
class ArrayListTest extends TestCase
{
    // ========================================================================
    // Integer ArrayList Tests
    // ========================================================================

    public function testIntegerArrayList(): void
    {
        $list = new ArrayList(DataType::INT);
        $list->add(5);
        $list->add(10);
        $list->add(15);

        $this->assertSame([5, 10, 15], $list->toArray());
    }

    public function testIntegerArrayListRejectsString(): void
    {
        $list = new ArrayList(DataType::INT);

        $this->expectException(InvalidTypeException::class);
        $this->expectExceptionMessage('Type mismatch');

        $list->add("hello");
    }

    public function testIntegerArrayListRejectsFloat(): void
    {
        $list = new ArrayList(DataType::INT);

        $this->expectException(InvalidTypeException::class);

        $list->add(3.14);
    }

    // ========================================================================
    // String ArrayList Tests
    // ========================================================================

    public function testStringArrayList(): void
    {
        $list = new ArrayList(DataType::STRING);
        $list->add("apple");
        $list->add("banana");
        $list->add("cherry");

        $this->assertSame(["apple", "banana", "cherry"], $list->toArray());
    }

    public function testStringArrayListRejectsInteger(): void
    {
        $list = new ArrayList(DataType::STRING);

        $this->expectException(InvalidTypeException::class);
        $this->expectExceptionMessage('Type mismatch');

        $list->add(42);
    }

    public function testStringArrayListRejectsArray(): void
    {
        $list = new ArrayList(DataType::STRING);

        $this->expectException(InvalidTypeException::class);

        $list->add([1, 2, 3]);
    }

    // ========================================================================
    // Float ArrayList Tests
    // ========================================================================

    public function testFloatArrayList(): void
    {
        $list = new ArrayList(DataType::FLOAT);
        $list->add(3.14);
        $list->add(2.71);
        $list->add(1.41);

        $this->assertSame([3.14, 2.71, 1.41], $list->toArray());
    }

    public function testFloatArrayListRejectsInteger(): void
    {
        $list = new ArrayList(DataType::FLOAT);

        $this->expectException(InvalidTypeException::class);

        $list->add(42);
    }

    // ========================================================================
    // Boolean ArrayList Tests
    // ========================================================================

    public function testBooleanArrayList(): void
    {
        $list = new ArrayList(DataType::BOOLEAN);
        $list->add(true);
        $list->add(false);
        $list->add(true);

        $this->assertSame([true, false, true], $list->toArray());
    }

    public function testBooleanArrayListRejectsInteger(): void
    {
        $list = new ArrayList(DataType::BOOLEAN);

        $this->expectException(InvalidTypeException::class);

        $list->add(1); // Not boolean!
    }

    // ========================================================================
    // Array ArrayList Tests
    // ========================================================================

    public function testArrayArrayList(): void
    {
        $list = new ArrayList(DataType::ARRAY);
        $list->add([1, 2, 3]);
        $list->add(["a", "b", "c"]);
        $list->add(["x" => 10]);

        $result = $list->toArray();

        $this->assertCount(3, $result);
        $this->assertSame([1, 2, 3], $result[0]);
        $this->assertSame(["a", "b", "c"], $result[1]);
        $this->assertSame(["x" => 10], $result[2]);
    }

    public function testArrayArrayListRejectsString(): void
    {
        $list = new ArrayList(DataType::ARRAY);

        $this->expectException(InvalidTypeException::class);

        $list->add("not an array");
    }

    // ========================================================================
    // Object ArrayList Tests - Cat
    // ========================================================================

    public function testCatArrayList(): void
    {
        $list = new ArrayList(DataType::OBJECT, Cat::class);

        $cat1 = new Cat("Whiskers");
        $cat2 = new Cat("Mittens");
        $cat3 = new Cat("Shadow");

        $list->add($cat1);
        $list->add($cat2);
        $list->add($cat3);

        $result = $list->toArray();

        $this->assertCount(3, $result);
        $this->assertSame($cat1, $result[0]);
        $this->assertSame($cat2, $result[1]);
        $this->assertSame($cat3, $result[2]);
    }

    public function testCatArrayListRejectsDog(): void
    {
        $list = new ArrayList(DataType::OBJECT, Cat::class);

        $this->expectException(InvalidTypeException::class);
        $this->expectExceptionMessage('Class mismatch');
        $this->expectExceptionMessage('Dog');

        $list->add(new Dog("Buddy"));
    }

    public function testCatArrayListRejectsStdClass(): void
    {
        $list = new ArrayList(DataType::OBJECT, Cat::class);

        $this->expectException(InvalidTypeException::class);
        $this->expectExceptionMessage('Class mismatch');

        $list->add(new \stdClass());
    }

    public function testCatArrayListRejectsInteger(): void
    {
        $list = new ArrayList(DataType::OBJECT, Cat::class);

        $this->expectException(InvalidTypeException::class);
        $this->expectExceptionMessage('Type mismatch');

        $list->add(42);
    }

    // ========================================================================
    // Object ArrayList Tests - Dog
    // ========================================================================

    public function testDogArrayList(): void
    {
        $list = new ArrayList(DataType::OBJECT, Dog::class);

        $dog1 = new Dog("Buddy");
        $dog2 = new Dog("Max");

        $list->add($dog1);
        $list->add($dog2);

        $result = $list->toArray();

        $this->assertCount(2, $result);
        $this->assertSame("Buddy", $result[0]->getName());
        $this->assertSame("Max", $result[1]->getName());
    }

    public function testDogArrayListRejectsCat(): void
    {
        $list = new ArrayList(DataType::OBJECT, Dog::class);

        $this->expectException(InvalidTypeException::class);
        $this->expectExceptionMessage('Class mismatch');
        $this->expectExceptionMessage('Cat');

        $list->add(new Cat("Whiskers"));
    }

    // ========================================================================
    // Type Information Tests
    // ========================================================================

    public function testGetType(): void
    {
        $intList = new ArrayList(DataType::INT);
        $this->assertSame(DataType::INT, $intList->getType());

        $stringList = new ArrayList(DataType::STRING);
        $this->assertSame(DataType::STRING, $stringList->getType());
    }

    public function testGetClassForObjectType(): void
    {
        $catList = new ArrayList(DataType::OBJECT, Cat::class);
        $this->assertSame(Cat::class, $catList->getClass());
    }

    public function testGetClassForNonObjectType(): void
    {
        $intList = new ArrayList(DataType::INT);
        $this->assertNull($intList->getClass());
    }

    // ========================================================================
    // Constructor Validation Tests
    // ========================================================================

    public function testObjectTypeRequiresClass(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Class must not be empty');

        new ArrayList(DataType::OBJECT);
    }

    public function testNonObjectTypeCannotHaveClass(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('is not a class');

        new ArrayList(DataType::INT, Cat::class);
    }

    // ========================================================================
    // Empty List Tests
    // ========================================================================

    public function testEmptyListReturnsEmptyArray(): void
    {
        $list = new ArrayList(DataType::INT);
        $this->assertSame([], $list->toArray());
    }

    public function testSingleElementList(): void
    {
        $list = new ArrayList(DataType::STRING);
        $list->add("single");

        $this->assertSame(["single"], $list->toArray());
    }

    // ========================================================================
    // Large List Tests
    // ========================================================================

    public function testLargeIntegerList(): void
    {
        $list = new ArrayList(DataType::INT);

        // Add 1000 integers
        for ($i = 0; $i < 1000; $i++) {
            $list->add($i);
        }

        $result = $list->toArray();

        $this->assertCount(1000, $result);
        $this->assertSame(0, $result[0]);
        $this->assertSame(999, $result[999]);
    }
}
