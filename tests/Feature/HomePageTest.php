<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_homepage_renders_header_main_footer_and_assets(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('class="site-header"', false);
        $response->assertSee('class="site-main"', false);
        $response->assertSee('class="site-footer"', false);
        $response->assertSee('Swalayan Sakinah');
        $response->assertSee('Belanja Kebutuhan Keluarga');
        $response->assertSee('Temukan Kebutuhan Anda');
        $response->assertSee('Hemat Lebih, Senyum Lebih.');
        $response->assertSee('Mampir ke Sakinah, Yuk!');
        $response->assertDontSee('Harga contoh demonstrasi');
        $response->assertDontSee('Lihat Detail</span>', false);
        $response->assertSee('id="cartOrderWaBtn"', false);
        $response->assertSee('id="productInquiryModal"', false);
        $response->assertSee('id="promoInquiryModal"', false);

        $this->assertAllReferencedImagesExist($response->getContent());
        $this->assertFileExists(public_path('css/sakinah.css'));
        $this->assertFileExists(public_path('js/sakinah.js'));
    }

    public function test_products_page_and_infinite_scroll_feed_render_correctly(): void
    {
        $response = $this->get('/produk');

        $response->assertStatus(200);
        $response->assertSee('KATALOG BELANJA');
        $response->assertSee('Filter Produk');
        $response->assertSee('data-custom-select', false);
        $response->assertSee('id="openMobileFilterBtn"', false);
        $response->assertSee('id="catalogLoadMoreSentinel"', false);
        $response->assertDontSee('Harga contoh demonstrasi');
        $response->assertDontSee('Lihat Detail</span>', false);

        $this->assertAllReferencedImagesExist($response->getContent());

        $feedPage1 = $this->getJson('/produk/data?page=1&per_page=16');
        $feedPage1->assertStatus(200)
            ->assertJson([
                'page' => 1,
                'loaded' => 16,
                'total' => 24,
                'has_more' => true,
                'next_page' => 2,
            ]);

        $feedPage2 = $this->getJson('/produk/data?page=2&per_page=16');
        $feedPage2->assertStatus(200)
            ->assertJson([
                'page' => 2,
                'loaded' => 24,
                'total' => 24,
                'has_more' => false,
                'next_page' => null,
            ]);
    }

    public function test_product_detail_page_renders_specs_promos_and_related_products(): void
    {
        $detail = $this->get('/produk/beras-premium');
        $detail->assertStatus(200);
        $detail->assertSee('Beras Premium');
        $detail->assertSee('SKN-0001');
        $detail->assertSee('Tanya Ketersediaan');
        $detail->assertSee('Daftar Belanja');
        $detail->assertSee('Mungkin Anda Juga Butuh');
        $this->assertAllReferencedImagesExist($detail->getContent());

        $missing = $this->get('/produk/tidak-ada');
        $missing->assertStatus(404);
    }

    public function test_promo_listing_and_detail_pages_render_correctly(): void
    {
        $listing = $this->get('/promo');
        $listing->assertStatus(200);
        $listing->assertSee('BELANJA CERDAS, KELUARGA BAHAGIA');
        $listing->assertSee('Promo &amp; Penawaran Spesial', false);
        $listing->assertSee('data-custom-select', false);
        $this->assertAllReferencedImagesExist($listing->getContent());

        $detail = $this->get('/promo/jumat-minggu-belanja-lebih-seru');
        $detail->assertStatus(200);
        $detail->assertSee('Jumat–Minggu, Belanja Lebih Seru');
        $detail->assertSee('Produk dalam Promo');
        $this->assertAllReferencedImagesExist($detail->getContent());
    }

    private function assertAllReferencedImagesExist(string $html): void
    {
        preg_match_all('#images/([a-zA-Z0-9._-]+)#', $html, $matches);
        $this->assertNotEmpty($matches[1]);

        foreach (array_unique($matches[1]) as $imageFile) {
            $this->assertFileExists(public_path('images/' . $imageFile));
        }
    }
}
