<?php

namespace Database\Seeders;

use App\Models\Prediction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PredictionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userButje = User::where('username', 'Butje')->first();

        $titles = [
            'Will I fart today?',
            'Will I see a cool bird this month?',
            'Will Pressure need a new employee by next week?',
            'Will the world end in the next year?'
        ];
        $descriptions = [
            'Self explanatory',
            'Any bird is a cool bird btw.',
            'I mean, we all know the answer to this',
            'Fingers crossed',
        ];
        $deadlines = [
            new Carbon()->addDay(),
            new Carbon()->addMonth(),
            new Carbon()->addWeek(),
            new Carbon()->addYear(),
        ];
        $predictions = [];
        for($i = 0 ; $i < count($titles) ; $i++) {
            $prediction = new Prediction([
                'created_at' => Carbon::now()->toDateTimeString(),
                'user_id' => $userButje->id,
                'title' => $titles[$i],
                'description' => $descriptions[$i],
                'condition_a' => 'Yes',
                'condition_b' => 'No',
                'deadline' => $deadlines[$i],
            ]);
            $predictions[] = $prediction->getAttributes();
        }
        Prediction::insert($predictions);
    }
}
