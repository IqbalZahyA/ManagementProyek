<?php
namespace App\Http\Controllers;

use App\Models\{Card, Store};

class HomeController extends Controller {
    public function index() {
        return view('home', [
            'mostViewed' => Card::with('game')->orderByDesc('views')->take(8)->get(),
            'topStores'  => Store::withCount('cards')->orderByDesc('rating')->take(4)->get(),
            'listed'     => Card::with('game')->latest()->take(8)->get(),
        ]);
    }
    public function about() {
        $team = [
            ['name' => 'Iqbal Zahy Adam', 'title' => 'Project Member', 'email' => '23081010168@student.upnjatim.ac.id', 'desc' => 'Isi deskripsi singkat anggota tim di sini.'],
            ['name' => 'Mikail Zamakhsyari', 'title' => 'Project Member', 'email' => '23081010115@student.upnjatim.ac.id', 'desc' => 'Isi deskripsi singkat anggota tim di sini.'],
            ['name' => 'Mochamad David Ainur Rochman', 'title' => 'Project Member', 'email' => '23081010239@student.upnjatim.ac.id', 'desc' => 'Isi deskripsi singkat anggota tim di sini.'],
            ['name' => 'Lukman Hakim', 'title' => 'Project Member', 'email' => '23081010094@student.upnjatim.ac.id', 'desc' => 'Isi deskripsi singkat anggota tim di sini.'],
        ];
        return view('about', compact('team'));
    }
}
