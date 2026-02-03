<?php

namespace Wuppo\ADP\Generics;

/**
 * DataType enum - Definieert toegestane types voor generics
 *
 * Deze enum wordt gebruikt om type-safe datastructuren te maken.
 * PHP 8.1+ backed enum met string values die overeenkomen met PHP's interne type namen.
 *
 * Gebruik:
 * ```php
 * $intList = new ArrayList(DataType::INT);
 * $stringList = new ArrayList(DataType::STRING);
 * $catList = new ArrayList(DataType::OBJECT, Cat::class);
 * ```
 *
 * @see https://www.php.net/manual/en/language.enumerations.php
 */
enum DataType: string
{
    /** Integer type (hele getallen) */
    case INT = 'integer';

    /** Float type (decimale getallen) */
    case FLOAT = 'float';

    /** String type (tekst) */
    case STRING = 'string';

    /** Boolean type (true/false) */
    case BOOLEAN = 'boolean';

    /** Array type */
    case ARRAY = 'array';

    /** Object type (vereist class parameter) */
    case OBJECT = 'object';
}
