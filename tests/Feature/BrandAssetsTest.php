<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandAssetsTest extends TestCase
{
    use RefreshDatabase;

    public function test_brand_asset_files_exist_in_brand_directory(): void
    {
        foreach ([
            'images/brand/Auth01.jpg',
            'images/brand/DASB01.png',
            'images/brand/DGLogo02.jpg',
        ] as $path) {
            $this->assertFileExists(public_path($path));
        }
    }

    public function test_auth_pages_render_full_auth_image_without_tagline_and_use_dglogo02(): void
    {
        foreach ([route('login'), route('register')] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('images/brand/Auth01.jpg')
                ->assertSee('images/brand/DGLogo02.jpg')
                ->assertDontSee('Your Digimon Card Information Hub')
                ->assertDontSee('images/cards/DGLogo.jpg')
                ->assertDontSee('images/cards/DASB01.png');
        }
    }

    public function test_home_page_renders_brand_banner_and_dglogo02(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('images/brand/DASB01.png')
            ->assertSee('images/brand/DGLogo02.jpg')
            ->assertDontSee('images/cards/DGLogo.jpg')
            ->assertDontSee('images/cards/DASB01.png');
    }
}
