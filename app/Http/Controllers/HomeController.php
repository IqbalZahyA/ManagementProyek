<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Store;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'mostViewed' => Card::with('game')->orderByDesc('views')->take(8)->get(),
            'topStores' => Store::withCount('cards')->orderByDesc('rating')->take(4)->get(),
            'listed' => Card::with('game')->latest()->take(8)->get(),
        ]);
    }

    public function about()
    {
        $team = [
            ['name' => 'Iqbal Zahy Adam', 'title' => 'Project Manager', 'email' => '23081010168@student.upnjatim.ac.id', 'photo' => 'images/team/IqbalZahyAdam.png', 'desc' => 'Project Manager & System Analyst.'],
            ['name' => 'Mikail Zamakhsyari', 'title' => 'Project Member', 'email' => '23081010115@student.upnjatim.ac.id', 'photo' => 'images/team/MikailZamakhsyari.png', 'desc' => 'UI/UX Designer & Frontend Developer.'],
            ['name' => 'Mochamad David Ainur Rochman', 'title' => 'Project Member', 'email' => '23081010239@student.upnjatim.ac.id', 'photo' => 'images/team/MochamadDavidAinurRochman.png', 'desc' => 'Backend Developer & Database Engineer.'],
            ['name' => 'Lukman Hakim', 'title' => 'Project Member', 'email' => '23081010094@student.upnjatim.ac.id', 'photo' => 'images/team/LukmanHakim.png', 'desc' => 'Data Integration & QA Tester.'],
        ];

        return view('about', compact('team'));
    }
}
