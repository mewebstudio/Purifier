<?php

namespace Mews\Tests\Purifier\Casts;

use Mews\Purifier\Casts\CleanHtml;
use Mews\Purifier\Casts\CleanHtmlInput;
use Mews\Purifier\Casts\CleanHtmlOutput;
use Mews\Tests\Purifier\AbstractTestCase;

class CleanHtmlTest extends AbstractTestCase
{
    public function testNullStaysNull()
    {
        $this->assertNull((new CleanHtml())->get(null, 'bio', null, []));
        $this->assertNull((new CleanHtml())->set(null, 'bio', null, []));
        $this->assertNull((new CleanHtmlInput())->set(null, 'bio', null, []));
        $this->assertNull((new CleanHtmlOutput())->get(null, 'bio', null, []));
    }

    public function testHtmlIsCleaned()
    {
        $this->assertSame('<p><b>bio</b></p>', (new CleanHtml())->get(null, 'bio', '<b>bio<script>alert(1)</script>', []));
        $this->assertSame('<p><b>bio</b></p>', (new CleanHtmlInput())->set(null, 'bio', '<b>bio<script>alert(1)</script>', []));
        $this->assertSame('<p><b>bio</b></p>', (new CleanHtmlOutput())->get(null, 'bio', '<b>bio<script>alert(1)</script>', []));
    }
}
