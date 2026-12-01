<?php

namespace Tests\Unit;

use App\Support\SearchTerms;
use PHPUnit\Framework\TestCase;

class SearchTermsTest extends TestCase
{
    public function test_it_normalizes_the_way_people_type(): void
    {
        $this->assertSame('اسنان', SearchTerms::normalize('أسنان'));
        $this->assertSame('بقاله', SearchTerms::normalize('بقالة'));
        $this->assertSame('صيدليه', SearchTerms::normalize('صيدلية'));
        $this->assertSame('دكتور سنان', SearchTerms::normalize('  دكتور   سنان؟ '));
        $this->assertSame('24 ساعه', SearchTerms::normalize('٢٤ ساعة'));
    }

    public function test_it_expands_egyptian_words_to_the_words_the_data_uses(): void
    {
        $this->assertContains('سباكه', SearchTerms::terms('سباك'));
        $this->assertContains('تسريب', SearchTerms::terms('سباك'));
        $this->assertContains('حشو', SearchTerms::terms('دكتور سنان'));
        $this->assertContains('سوبر ماركت', SearchTerms::terms('بقالة'));
    }

    public function test_it_drops_words_that_carry_no_meaning(): void
    {
        $terms = SearchTerms::terms('عايز سباك في القريه');

        $this->assertNotContains('عايز', $terms);
        $this->assertNotContains('في', $terms);
        $this->assertContains('سباك', $terms);
    }

    public function test_it_strips_the_article(): void
    {
        $this->assertContains('صيدليه', SearchTerms::terms('الصيدلية'));
        $this->assertContains('كهربا', SearchTerms::terms('الكهربا'));
    }

    public function test_topics_say_what_it_understood(): void
    {
        $this->assertContains('أسنان', SearchTerms::topics('دكتور سنان'));
        $this->assertContains('سباكة', SearchTerms::topics('سباك'));
        $this->assertSame([], SearchTerms::topics('البركة'));
    }

    public function test_sql_normalization_expression_is_built_from_our_own_column_names(): void
    {
        $expr = SearchTerms::sql('places.name');

        $this->assertStringContainsString("REPLACE(places.name, 'أ', 'ا')", $expr);
        $this->assertStringContainsString("REPLACE(", $expr);

        $this->expectException(\InvalidArgumentException::class);
        SearchTerms::sql("name'); DROP TABLE places; --");
    }
}
