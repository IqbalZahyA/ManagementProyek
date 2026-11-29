<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;

class StoreController extends Controller {
    public function index(Request $request) {
        $countries = ['Japan', 'Indonesia'];
        $active = in_array($request->country, $countries) ? $request->country : 'Japan';
        $stores = Store::withCount('cards')->where('country', $active)->orderBy('name')->get();
        return view('admin.stores.index', compact('countries', 'active', 'stores'));
    }

    public function create() { return view('admin.stores.form', ['store' => new Store]); }

    public function store(Request $request) {
        $store = Store::create($this->data($request));
        return redirect()->route('admin.stores.index', ['country' => $store->country])->with('ok', 'Toko ditambahkan.');
    }

    public function edit(Store $store) { return view('admin.stores.form', compact('store')); }

    public function update(Request $request, Store $store) {
        $store->update($this->data($request));
        return redirect()->route('admin.stores.index', ['country' => $store->country])->with('ok', 'Toko diperbarui.');
    }

    public function destroy(Store $store) {
        $country = $store->country;
        $store->delete();
        return redirect()->route('admin.stores.index', ['country' => $country])->with('ok', 'Toko dihapus.');
    }

    private function data(Request $request): array {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'required|in:Japan,Indonesia',
            'url' => 'required|url',
            'rating' => 'required|numeric|min:0|max:5',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('stores', 'public');
        } else {
            unset($data['logo']);
        }
        return $data;
    }
}
