<?php

namespace Tests\Feature;

use Tests\TestCase;

class AboutPageTest extends TestCase
{
    public function test_about_page_displays_all_team_member_photos(): void
    {
        $members = [
            'Iqbal Zahy Adam' => 'images/team/IqbalZahyAdam.png',
            'Mikail Zamakhsyari' => 'images/team/MikailZamakhsyari.png',
            'Mochamad David Ainur Rochman' => 'images/team/MochamadDavidAinurRochman.png',
            'Lukman Hakim' => 'images/team/LukmanHakim.png',
        ];

        $response = $this->get(route('about'))->assertOk();

        foreach ($members as $name => $path) {
            $this->assertFileExists(public_path($path));
            $response
                ->assertSee($path)
                ->assertSee('alt="'.$name.'"', false);
        }
    }
}
