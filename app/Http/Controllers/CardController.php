<?php
namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;

class CardController extends Controller {
    public function index(Request $request) {
        $cards = Card::with('game')
            ->when($request->q, fn ($q, $s) => $q->where('name', 'like', "%$s%"))
            ->latest()->paginate(12)->withQueryString();

        return view('cards.index', ['cards' => $cards, 'q' => $request->q]);
    }

    public function show(Request $request, Card $card) {
        $card->increment('views');
        $card->load('game', 'categories');

        $stores = $card->stores()
            ->when($request->s, fn ($q, $s) => $q->where('stores.name', 'like', "%$s%"))
            ->get();

        return view('cards.show', ['card' => $card, 'stores' => $stores, 's' => $request->s]);
    }
}
