<?php

namespace Database\Seeders;

use App\Models\LgOrg\Corporation;
use App\Models\LgOrg\Department;
use App\Models\LgOrg\Division;
use App\Models\User;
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
        $divisions = [
            'kitchen' => [
                ['title' => 'refrigerator'],
                ['title' => 'water_purifier'],
                ['title' => 'range']
            ],
            'air' => [
                ['title' => 'air_conditioner'],
                ['title' => 'air_purifier'],
                ['title' => 'dehumidifier']
            ],
        ];

        foreach($divisions as $divisionName => $departments) {
            $division = new Division();
            $division->title = $divisionName;
            $division->save();

            $division->departments()->createMany($departments);
        }


        $lgeKr = Corporation::query()->create(['title' => 'KR']);
        $lgeMn = Corporation::query()->create(['title' => 'MN']);
        $lgeTn = Corporation::query()->create(['title' => 'TN']);
        $lgePn = Corporation::query()->create(['title' => 'PN']);

        $airConditioner = Department::where('title', 'air_conditioner')->first();
        $lgeKr->departments()->save($airConditioner);
        $lgeMn->departments()->save($airConditioner);
        $lgePn->departments()->save($airConditioner);

        $refrigerator = Department::where('title', 'refrigerator')->first();
        $lgeKr->departments()->save($refrigerator);
        $lgeTn->departments()->save($refrigerator);

//        User::factory(10)->create();


    }
}
