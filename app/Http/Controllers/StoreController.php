<?php
namespace App\Http\Controllers;

use App\Models\Store;

class StoreController extends Controller {
    public function index() {
        return view('stores.index', ['stores' => Store::withCount('cards')->orderByDesc('rating')->paginate(12)]);
    }
}
