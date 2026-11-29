<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Card, Game};
use Illuminate\Http\Request;

class CardController extends Controller {
    public function index(Request $request) {
        $games = Game::all();
        $active = $games->firstWhere('slug', $request->game) ?? $games->first();
        $cards = Card::where('game_id', $active?->id)->orderBy('code')->get();
        return view('admin.cards.index', compact('games', 'active', 'cards'));
    }

    public function create() {
        return view('admin.cards.form', ['card' => new Card, 'games' => Game::all()]);
    }

    public function store(Request $request) {
        $card = Card::create($this->data($request));
        return redirect()->route('admin.cards.index', ['game' => $card->game->slug])->with('ok', 'Kartu ditambahkan.');
    }

    public function edit(Card $card) {
        return view('admin.cards.form', ['card' => $card, 'games' => Game::all()]);
    }

    public function update(Request $request, Card $card) {
        $card->update($this->data($request, $card));
        return redirect()->route('admin.cards.index', ['game' => $card->game->slug])->with('ok', 'Kartu diperbarui.');
    }

    public function destroy(Card $card) {
        $slug = $card->game->slug;
        $card->delete();
        return redirect()->route('admin.cards.index', ['game' => $slug])->with('ok', 'Kartu dihapus.');
    }

    private function data(Request $request, ?Card $card = null): array {
        $data = $request->validate([
            'game_id' => 'required|exists:games,id',
            'code' => 'required|string|max:20|unique:cards,code,'.$card?->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'rarity' => 'nullable|string|max:10',
            'price_yen' => 'required|integer|min:0',
            'price_idr' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('cards', 'public');
        } else {
            unset($data['image']);
        }
        return $data;
    }
}
