<?php

namespace Wuppo\ADP\Tests\Generics;

use PHPUnit\Framework\TestCase;
use Wuppo\ADP\Generics\Cat;
use Wuppo\ADP\Generics\DataType;
use Wuppo\ADP\Generics\Dog;
use Wuppo\ADP\Generics\InvalidTypeException;
use Wuppo\ADP\Generics\WithGeneric;

/**
 * Tests voor WithGeneric base class
 *
 * Gebruikt een test implementation om de protected check() method te testen
 */
class WithGenericTest extends TestCase
{
    /**
     * Test helper class die WithGeneric extend
     */
    private function createTestGeneric(DataType $type, ?string $class = null): object
    {
        return new class($type, $class) extends WithGeneric {
            public function testCheck(mixed $item): bool
            {
                return $this->check($item);
            }
        };
    }

    // ========================================================================
    // Type Checking Tests
    // ========================================================================

    public function testCheckIntegerType(): void
    {
        $generic = $this->createTestGeneric(DataType::INT);

        $this->assertTrue($generic->testCheck(5));
        $this->assertTrue($generic->testCheck(0));
        $this->assertTrue($generic->testCheck(-10));
    }

    public function testCheckStringType(): void
    {
        $generic = $this->createTestGeneric(DataType::STRING);

        $this->assertTrue($generic->testCheck("hello"));
        $this->assertTrue($generic->testCheck(""));
        $this->assertTrue($generic->testCheck("123"));
    }

    public function testCheckFloatType(): void
    {
        $generic = $this->createTestGeneric(DataType::FLOAT);

        $this->assertTrue($generic->testCheck(3.14));
        $this->assertTrue($generic->testCheck(0.0));
        $this->assertTrue($generic->testCheck(-2.71));
    }

    public function testCheckBooleanType(): void
    {
        $generic = $this->createTestGeneric(DataType::BOOLEAN);

        $this->assertTrue($generic->testCheck(true));
        $this->assertTrue($generic->testCheck(false));
    }

    public function testCheckArrayType(): void
    {
        $generic = $this->createTestGeneric(DataType::ARRAY);

        $this->assertTrue($generic->testCheck([1, 2, 3]));
        $this->assertTrue($generic->testCheck([]));
        $this->assertTrue($generic->testCheck(["key" => "value"]));
    }

    public function testCheckObjectType(): void
    {
        $generic = $this->createTestGeneric(DataType::OBJECT, Cat::class);

        $this->assertTrue($generic->testCheck(new Cat("Whiskers")));
    }

    // ========================================================================
    // Type Mismatch Tests
    // ========================================================================

    public function testIntegerRejectsString(): void
    {
        $generic = $this->createTestGeneric(DataType::INT);

        $this->expectException(InvalidTypeException::class);
        $this->expectExceptionMessage('Type mismatch');

        $generic->testCheck("not an int");
    }

    public function testStringRejectsInteger(): void
    {
        $generic = $this->createTestGeneric(DataType::STRING);

        $this->expectException(InvalidTypeException::class);

        $generic->testCheck(42);
    }

    public function testFloatRejectsInteger(): void
    {
        $generic = $this->createTestGeneric(DataType::FLOAT);

        $this->expectException(InvalidTypeException::class);

        $generic->testCheck(42); // Integer, not float
    }

    public function testBooleanRejectsInteger(): void
    {
        $generic = $this->createTestGeneric(DataType::BOOLEAN);

        $this->expectException(InvalidTypeException::class);

        $generic->testCheck(1); // 1 is not true!
    }

    public function testArrayRejectsString(): void
    {
        $generic = $this->createTestGeneric(DataType::ARRAY);

        $this->expectException(InvalidTypeException::class);

        $generic->testCheck("not an array");
    }

    // ========================================================================
    // Class Mismatch Tests
    // ========================================================================

    public function testObjectRejectsWrongClass(): void
    {
        $generic = $this->createTestGeneric(DataType::OBJECT, Cat::class);

        $this->expectException(InvalidTypeException::class);
        $this->expectExceptionMessage('Class mismatch');

        $generic->testCheck(new Dog("Buddy"));
    }

    public function testObjectRejectsStdClass(): void
    {
        $generic = $this->createTestGeneric(DataType::OBJECT, Cat::class);

        $this->expectException(InvalidTypeException::class);
        $this->expectExceptionMessage('Class mismatch');

        $generic->testCheck(new \stdClass());
    }

    public function testObjectRejectsNonObject(): void
    {
        $generic = $this->createTestGeneric(DataType::OBJECT, Cat::class);

        $this->expectException(InvalidTypeException::class);
        $this->expectExceptionMessage('Type mismatch');

        $generic->testCheck("not an object");
    }

    // ========================================================================
    // Getter Tests
    // ========================================================================

    public function testGetType(): void
    {
        $intGeneric = $this->createTestGeneric(DataType::INT);
        $this->assertSame(DataType::INT, $intGeneric->getType());

        $stringGeneric = $this->createTestGeneric(DataType::STRING);
        $this->assertSame(DataType::STRING, $stringGeneric->getType());
    }

    public function testGetClassForObjectType(): void
    {
        $generic = $this->createTestGeneric(DataType::OBJECT, Cat::class);
        $this->assertSame(Cat::class, $generic->getClass());
    }

    public function testGetClassForPrimitiveType(): void
    {
        $generic = $this->createTestGeneric(DataType::INT);
        $this->assertNull($generic->getClass());
    }

    // ========================================================================
    // Constructor Validation Tests
    // ========================================================================

    public function testObjectTypeRequiresClass(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Class must not be empty');

        $this->createTestGeneric(DataType::OBJECT, null);
    }

    public function testPrimitiveTypeCannotHaveClass(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('is not a class');

        $this->createTestGeneric(DataType::INT, Cat::class);
    }

    public function testStringTypeCannotHaveClass(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('is not a class');

        $this->createTestGeneric(DataType::STRING, Dog::class);
    }

    // ========================================================================
    // Edge Case Tests
    // ========================================================================

    public function testZeroIsValidInteger(): void
    {
        $generic = $this->createTestGeneric(DataType::INT);
        $this->assertTrue($generic->testCheck(0));
    }

    public function testEmptyStringIsValidString(): void
    {
        $generic = $this->createTestGeneric(DataType::STRING);
        $this->assertTrue($generic->testCheck(""));
    }

    public function testEmptyArrayIsValidArray(): void
    {
        $generic = $this->createTestGeneric(DataType::ARRAY);
        $this->assertTrue($generic->testCheck([]));
    }

    public function testNegativeIntegerIsValid(): void
    {
        $generic = $this->createTestGeneric(DataType::INT);
        $this->assertTrue($generic->testCheck(-100));
    }

    public function testNegativeFloatIsValid(): void
    {
        $generic = $this->createTestGeneric(DataType::FLOAT);
        $this->assertTrue($generic->testCheck(-3.14));
    }
}
