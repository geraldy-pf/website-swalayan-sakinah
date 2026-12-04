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

        $html = $response->getContent();
        preg_match_all('/images\/([a-zA-Z0-9._-]+)/', $html, $matches);

        $this->assertNotEmpty($matches[1]);
        foreach (array_unique($matches[1]) as $imageFile) {
            $this->assertFileExists(public_path('images/' . $imageFile));
        }

        $this->assertFileExists(public_path('css/sakinah.css'));
        $this->assertFileExists(public_path('js/sakinah.js'));
    }
}
