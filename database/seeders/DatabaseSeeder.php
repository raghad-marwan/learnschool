<?php

namespace Database\Seeders;

use App\Models\Grade;
use App\Models\Stage;
use App\Models\User;
use App\Models\Section;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        /*   User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);*/

        /*  Stage::create([
            'name' => 'المرحلة الإبتدائية',
            'tag' => 'p' ,
        ]);

       Stage::create([
            'name' => 'المرحلة الإعدادية',
             'tag' => 'm' ,
        ]);


       Stage::create([
            'name' => 'المرحلة الثانوية',
             'tag' => 'h' ,
        ]);

*/







       /*  $stagep = Stage::getIdByTage('p');
        Grade::create([
            'name' => "الصف الأول",
            'tag' => '1',
            'stage_id' =>  $stagep,
        ]);
        Grade::create([
            'name' => "الصف الثاني",
            'tag' => '2',
            'stage_id' =>  $stagep,
        ]);
        Grade::create([
            'name' => "الصف الثالث",
            'tag' => '3',
            'stage_id' =>  $stagep,
        ]);
        Grade::create([
            'name' => "الصف الرابع",
            'tag' => '4',
            'stage_id' =>  $stagep,
        ]);
        Grade::create([
            'name' => "الصف الخامس",
            'tag' => '5',
            'stage_id' =>  $stagep,
        ]);
        Grade::create([
            'name' => "الصف السادس",
            'tag' => '6',
            'stage_id' =>  $stagep,
        ]);

*/

        $stagem = Stage::getIdByTage('m');
        Grade::create([
            'name' => "الصف السابع",
            'stage_id' => $stagem,
            'tag' => '7',
        ]);
        Grade::create([
            'name' => "الصف الثامن",
            'stage_id' => $stagem,
            'tag' => '8',
        ]);
        Grade::create([
            'name' => "الصف التاسع",
            'stage_id' => $stagem,
            'tag' => '9',
        ]);

        $stageh = Stage::getIdByTag('h');

        Grade::create([
            'name' => "الصف العاشر",
            'stage_id' => $stageh,
            'tag' => '10',
        ]);
        Grade::create([
            'name' => "الصف الحادي عشر",
            'stage_id' => $stageh,
            'tag' => '11',
        ]);
        Grade::create([
            'name' => "الصف الثاني عشر",
            'stage_id' => $stageh,
            'tag' => '12',
        ]);

        Section::create([
            'name' => '1',
        ]);
        Section::create([
            'name' => '2',
        ]);
        Section::create([
            'name' => '3',
        ]);
        Section::create([
            'name' => '4',
        ]);
        Section::create([
            'name' => '5',
        ]);
        Section::create([
            'name' => '6',
        ]);
        Section::create([
            'name' => '7',
        ]);
    }
}
