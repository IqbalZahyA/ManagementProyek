<?php

namespace Tests\Feature;

use App\Models\Card;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreLogoTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_logo_url_resolves_bundled_public_and_uploaded_storage_paths(): void
    {
        $bundledStore = new Store(['logo' => 'images/stores/TK01.jpg']);
        $uploadedStore = new Store(['logo' => 'stores/uploaded.png']);
        $emptyStore = new Store(['logo' => null]);

        $this->assertSame(asset('images/stores/TK01.jpg'), $bundledStore->logo_url);
        $this->assertSame(asset('storage/stores/uploaded.png'), $uploadedStore->logo_url);
        $this->assertNull($emptyStore->logo_url);
    }

    public function test_default_store_logos_migration_populates_empty_logos_without_overwriting_custom_logos(): void
    {
        $cardRush = Store::create([
            'name' => 'Card Rush',
            'country' => 'Japan',
            'url' => 'https://example.com/cardrush',
            'logo' => null,
            'rating' => 4.8,
        ]);

        $kartuKita = Store::create([
            'name' => 'Kartu Kita',
            'country' => 'Indonesia',
            'url' => 'https://example.com/kartukita',
            'logo' => '',
            'rating' => 4.6,
        ]);

        $dexCorner = Store::create([
            'name' => 'Dex Corner',
            'country' => 'Indonesia',
            'url' => 'https://example.com/dexcorner',
            'logo' => 'stores/custom.jpg',
            'rating' => 4.3,
        ]);

        $migration = require database_path('migrations/2026_12_06_164440_populate_default_store_logos.php');
        $migration->up();

        $this->assertSame('images/stores/TK01.jpg', $cardRush->fresh()->logo);
        $this->assertSame('images/stores/TK02.jpg', $kartuKita->fresh()->logo);
        $this->assertSame('stores/custom.jpg', $dexCorner->fresh()->logo);
    }

    public function test_public_pages_and_admin_edit_form_render_store_logos(): void
    {
        $this->seed();

        $card = Card::where('code', 'D001')->firstOrFail();
        $cardRush = Store::where('name', 'Card Rush')->firstOrFail();
        $admin = User::factory()->create([
            'username' => 'admin_test',
            'role' => 'admin',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('images/stores/TK01.jpg')
            ->assertSee('images/stores/TK02.jpg')
            ->assertSee('images/stores/TK03.jpg');

        $this->get(route('stores.index'))
            ->assertOk()
            ->assertSee('images/stores/TK01.jpg')
            ->assertSee('images/stores/TK02.jpg')
            ->assertSee('images/stores/TK03.jpg');

        $this->get(route('cards.show', $card))
            ->assertOk()
            ->assertSee('images/stores/TK01.jpg')
            ->assertSee('images/stores/TK02.jpg')
            ->assertSee('images/stores/TK03.jpg')
            ->assertSee('alt="Card Rush"', false)
            ->assertSee('alt="Kartu Kita"', false)
            ->assertSee('alt="Dex Corner"', false);

        $this->actingAs($admin)
            ->get(route('admin.stores.edit', $cardRush))
            ->assertOk()
            ->assertSee('images/stores/TK01.jpg')
            ->assertSee('alt="Card Rush"', false);
    }
}
