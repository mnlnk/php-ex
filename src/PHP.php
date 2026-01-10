<?php

namespace Manuylenko\Utils;

final class PHP
{
    /**
     * Константы типов.
     *
     * @link https://www.php.net/manual/ru/function.gettype.php
     */
    const TYPE_BOOL             = 'boolean';
    const TYPE_INT              = 'integer';
    const TYPE_DOUBLE           = 'double';
    const TYPE_FLOAT            = 'double'; // <- так исторически сложилось :)
    const TYPE_STRING           = 'string';
    const TYPE_ARRAY            = 'array';
    const TYPE_OBJECT           = 'object';
    const TYPE_RESOURCE         = 'resource';
    const TYPE_RESOURCE_CLOSED  = 'resource (closed)'; // >= 7.2.0
    const TYPE_NULL             = 'NULL';
    const TYPE_UNKNOWN          = 'unknown type';
}

