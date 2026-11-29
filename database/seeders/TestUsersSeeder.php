<?php

namespace Database\Seeders;

use App\Models\Player;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestUsersSeeder extends Seeder
{
    public function run(): void
    {
        $pwd = 'Lab9-Temporary!';

        $admin  = User::firstOrCreate(['email' => 'admin.lab9@example.test'],
            ['name' => 'Олена Адміністратор', 'password' => $pwd]);
        $coach  = User::firstOrCreate(['email' => 'coach.lab9@example.test'],
            ['name' => 'Андрій Тренер', 'password' => $pwd]);
        $player = User::firstOrCreate(['email' => 'player.lab9@example.test'],
            ['name' => 'Богдан Гравець', 'password' => $pwd]);
        $other  = User::firstOrCreate(['email' => 'other.lab9@example.test'],
            ['name' => 'Інший гравець', 'password' => $pwd]);

        $admin->syncRoles(['admin']);
        $coach->syncRoles(['coach']);
        $player->syncRoles(['player']);
        $other->syncRoles(['player']);

        $players = Player::query()->orderBy('id')->limit(3)->get();
        foreach ([$player, $other, $coach] as $i => $owner) {
            if (isset($players[$i])) {
                $players[$i]->user_id = $owner->id;
                $players[$i]->save();
            }
        }
    }
}
