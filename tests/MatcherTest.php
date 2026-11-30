<?php
use App\Matcher;
use PHPUnit\Framework\TestCase;

class MatcherTest extends TestCase
{
    public function testZeroLikeValues()
    {
        $m = new Matcher();
        $this->assertTrue($m->isZeroLike(0));
        // PHP 8.0 string-to-number comparison: 0 == 'abc' is false (it was true on 7.4).
        $this->assertFalse($m->isZeroLike('abc'));
    }
}
