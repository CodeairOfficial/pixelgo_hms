<?php

namespace Tests\Unit\Controllers;

use App\Http\Controllers\MarketingController;
use Tests\TestCase;

/**
 * E12 (2026-11-27): /features 404d because no pageData entry existed for
 * it. The route is /{key} (marketing.show) with 'features' in its
 * whereIn list; this test proves the page data behind that route exists
 * and covers every module. Full HTML rendering needs the live database
 * (the Template view namespace is registered by request middleware), so
 * rendering itself is verified on live, not here.
 */
class MarketingControllerTest extends TestCase
{
    private function pageData(string $key): array
    {
        $method = new \ReflectionMethod(MarketingController::class, 'pageData');
        $method->setAccessible(true);

        return $method->invoke(new MarketingController(), $key);
    }

    public function test_features_page_data_exists(): void
    {
        $page = $this->pageData('features');

        $this->assertEquals('Features', $page['title']);
        $this->assertNotEmpty($page['hero']);
        $this->assertNotEmpty($page['sub']);
        $this->assertCount(10, $page['features']);
        $this->assertNotEmpty($page['benefits']);
    }

    public function test_existing_marketing_pages_still_resolve(): void
    {
        $this->assertEquals('Hotel Management', $this->pageData('hotel-management')['title']);
        $this->assertEquals('Restaurant POS', $this->pageData('restaurant-pos')['title']);
    }
}
