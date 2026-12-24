<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    public static function pages(): array
    {
        return array_map(fn ($p) => [$p], [
            '/', '/about', '/products', '/quality', '/market-presence',
            '/business-opportunities', '/careers', '/contact', '/privacy-policy', '/disclaimer', '/terms',
            '/products/cardiovascular-healthcare', '/products/pain-management',
        ]);
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('pages')]
    public function test_page_renders_with_seo_essentials(string $path): void
    {
        $this->withoutVite();
        $html = $this->get($path)->assertOk()->getContent();

        $this->assertMatchesRegularExpression('#<title>[^<]{10,}</title>#', $html);
        $this->assertStringContainsString('<meta name="description"', $html);
        $this->assertStringContainsString('<link rel="canonical"', $html);
        $this->assertStringContainsString('property="og:image"', $html);
        $this->assertSame(1, substr_count($html, '<h1'), 'Each page needs exactly one h1');

        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $this->assertNotNull(json_decode($m[1] ?? '', true), 'JSON-LD must be valid JSON');
    }

    public function test_unknown_segment_is_404(): void
    {
        $this->withoutVite();
        $this->get('/products/not-a-segment')->assertNotFound();
    }

    public function test_sitemap_lists_every_page(): void
    {
        $xml = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')->getContent();
        $this->assertNotFalse(simplexml_load_string($xml));
        $this->assertSame(11 + count(config('site.segments')), substr_count($xml, '<loc>'));
    }

    public function test_robots_blocks_crawlers_outside_production(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /');
    }

    public function test_production_allows_indexing(): void
    {
        $this->withoutVite();
        $this->app['env'] = 'production';

        $this->get('/robots.txt')->assertOk()->assertSee('Allow: /')->assertDontSee("Disallow: /\n", false);
        $this->get('/')->assertOk()->assertSee('content="index, follow', false)->assertDontSee('noindex', false);
        $this->get('/products/not-a-segment')->assertNotFound()->assertSee('noindex', false);
    }

    public function test_enquiry_is_stored_and_emailed(): void
    {
        Mail::fake();

        $this->post('/contact', [
            'name' => 'Asha Menon', 'company' => 'Menon Pharma', 'email' => 'asha@example.com',
            'phone' => '+91 98765 43210', 'location' => 'Kochi', 'type' => 'distributor',
            'message' => 'We would like to distribute your cardiac range in Kerala.',
        ])->assertRedirect()->assertSessionHas('enquiry_sent', 'Asha Menon');

        $this->assertDatabaseHas('enquiries', ['email' => 'asha@example.com', 'type' => 'distributor']);
        Mail::assertSent(\App\Mail\EnquiryReceived::class);
    }

    public function test_enquiry_validation_and_honeypot(): void
    {
        $this->post('/contact', ['name' => '', 'email' => 'nope', 'type' => 'bogus', 'message' => 'hi'])
            ->assertSessionHasErrors(['name', 'email', 'phone', 'type', 'message']);

        $this->post('/contact', [
            'name' => 'Bot', 'email' => 'bot@example.com', 'phone' => '9999999999', 'type' => 'general',
            'message' => 'Buy cheap things now please', 'website' => 'http://spam.example',
        ])->assertSessionHasErrors('website');

        $this->assertSame(0, Enquiry::count());
    }

    public function test_enquire_link_prefills_brand(): void
    {
        $this->withoutVite();
        $this->get('/contact?type=product&brand=sanostat')->assertOk()
            ->assertSee('I would like product information on SANOSTAT', false)
            ->assertSee('<option value="product" selected>', false);
        $this->get('/contact?type[]=x&brand[]=y')->assertOk();
        $this->get('/contact?brand=not-a-brand')->assertOk()->assertDontSee('I would like product information');
    }

    public function test_products_page_lists_every_brand_as_a_card(): void
    {
        $this->withoutVite();
        $html = $this->get('/products')->getContent();
        $this->assertSame(count(\App\Support\Catalog::brands()), substr_count($html, 'class="product-card"'));
    }
}
