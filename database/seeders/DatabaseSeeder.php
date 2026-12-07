<?php

namespace Database\Seeders;

use App\Models\Card;
use App\Models\Category;
use App\Models\Game;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin', 'username' => 'admin', 'email' => 'admin@digidex.test',
            'password' => Hash::make('password'), 'role' => 'admin']);

        $digimon = Game::create(['name' => 'Digimon', 'slug' => 'digimon']);
        $pokemon = Game::create(['name' => 'Pokemon', 'slug' => 'pokemon']);

        $cats = collect(['Fire', 'Water', 'Wind', 'Dark'])->map(fn ($n) => Category::create(['name' => $n]));

        $jp = Store::create(['name' => 'Card Rush', 'country' => 'Japan', 'url' => 'https://example.com/cardrush',
            'logo' => 'images/stores/TK01.jpg', 'rating' => 4.8, 'description' => 'Toko kartu besar di Jepang.']);
        $id1 = Store::create(['name' => 'Kartu Kita', 'country' => 'Indonesia', 'url' => 'https://example.com/kartukita',
            'logo' => 'images/stores/TK02.jpg', 'rating' => 4.6, 'description' => 'Toko kartu TCG Indonesia.']);
        $id2 = Store::create(['name' => 'Dex Corner', 'country' => 'Indonesia', 'url' => 'https://example.com/dexcorner',
            'logo' => 'images/stores/TK03.jpg', 'rating' => 4.3, 'description' => 'Spesialis Digimon dan Pokemon.']);

        $rows = [
            [$digimon, 'D001', 'Agumon', 'C', 100], [$digimon, 'D002', 'Gabumon', 'R', 200],
            [$digimon, 'D003', 'WarGreymon', 'SR', 300], [$digimon, 'D004', 'Garurumon', 'R', 180],
            [$digimon, 'D005', 'Patamon', 'C', 90],  [$digimon, 'D006', 'Angemon', 'R', 210],
            [$pokemon, 'P001', 'Pikachu', 'C', 120], [$pokemon, 'P002', 'Charizard', 'SR', 900],
        ];
        foreach ($rows as [$game, $code, $name, $rarity, $yen]) {
            $card = Card::create([
                'game_id' => $game->id, 'code' => $code, 'name' => $name, 'rarity' => $rarity,
                'description' => "Kartu $name dari game {$game->name}.",
                'image' => "images/cards/$code.png",
                'price_yen' => $yen, 'price_idr' => $yen * 120, 'views' => rand(10, 500),
            ]);
            $card->categories()->attach($cats->random()->id);
            $card->stores()->attach([
                $jp->id => ['price' => $yen],
                $id1->id => ['price' => $yen * 125],
                $id2->id => ['price' => $yen * 130],
            ]);
        }
    }
}
