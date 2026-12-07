<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * @var array<string, string>
     */
    private const DEFAULT_LOGOS = [
        'Card Rush' => 'images/stores/TK01.jpg',
        'Kartu Kita' => 'images/stores/TK02.jpg',
        'Dex Corner' => 'images/stores/TK03.jpg',
    ];

    public function up(): void
    {
        foreach (self::DEFAULT_LOGOS as $name => $logo) {
            DB::table('stores')
                ->where('name', $name)
                ->where(function ($query): void {
                    $query->whereNull('logo')->orWhere('logo', '');
                })
                ->update(['logo' => $logo]);
        }
    }

    public function down(): void
    {
        foreach (self::DEFAULT_LOGOS as $name => $logo) {
            DB::table('stores')
                ->where('name', $name)
                ->where('logo', $logo)
                ->update(['logo' => null]);
        }
    }
};
