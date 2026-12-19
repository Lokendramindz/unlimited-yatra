<?php

namespace Tests\Unit;

use App\Support\RichText;
use PHPUnit\Framework\TestCase;

class RichTextTest extends TestCase
{
    public function test_it_decodes_stored_entities_before_rendering_html(): void
    {
        $html = RichText::sanitize('&lt;p&gt;Vaishno Devi &lt;strong&gt;yatra&lt;/strong&gt;&lt;/p&gt;');

        $this->assertSame('<p>Vaishno Devi <strong>yatra</strong></p>', $html);
    }

    public function test_plain_text_removes_rich_text_tags(): void
    {
        $this->assertSame('Vaishno Devi yatra', RichText::plainText('&lt;p&gt;Vaishno Devi &lt;strong&gt;yatra&lt;/strong&gt;&lt;/p&gt;'));
    }

    public function test_it_removes_disallowed_tags(): void
    {
        $html = RichText::sanitize('<p onclick="evil()">Safe<script>alert(1)</script> text</p>');

        $this->assertSame('<p>Safe text</p>', $html);
    }

    public function test_it_extracts_list_items(): void
    {
        $this->assertSame(
            ['Temple visit', 'Hotel stay'],
            RichText::listItems('&lt;ul&gt;&lt;li&gt;Temple visit&lt;/li&gt;&lt;li&gt;Hotel stay&lt;/li&gt;&lt;/ul&gt;')
        );
    }

    public function test_it_preserves_formatting_in_list_items(): void
    {
        $items = RichText::formattedListItems('&lt;ul&gt;&lt;li&gt;&lt;strong&gt;Temple&lt;/strong&gt; visit&lt;/li&gt;&lt;li&gt;&lt;a href="/tours"&gt;Tour&lt;/a&gt;&lt;/li&gt;&lt;/ul&gt;');

        $this->assertSame('<strong>Temple</strong> visit', $items[0]);
        $this->assertSame('<a href="/tours">Tour</a>', $items[1]);
    }
}
