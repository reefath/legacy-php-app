<?php
namespace App;

class Matcher
{
    // Silent semantic change: in PHP 7.4, 0 == "abc" is true. In PHP 8.0 it is false.
    // No crash, no warning: only a test notices.
    // The PHP 8 result is intended: a non-numeric string is not zero-like, so
    // the PHP 7 type-juggling hazard (e.g. "abc" matching 0) is not restored.
    public function isZeroLike($value)
    {
        return $value == 0;
    }
}
