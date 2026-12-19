<?php

namespace Database\Seeders;

use App\Models\GameReview;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class GameReviewSeeder extends Seeder
{
    public function run(): void
    {
        $player = User::sole();
        $disk = Storage::disk('local');

        /** Thumbnails from FreeToGame (Valorant and CrossFire) and Steam (by app ID). */
        $games = [
            ['valorant', 'Valorant', 'Shooter', 5, 'I love setting up a site take with friends. One well-timed flash can turn a round around even when we are short on credits.'],
            ['crossfire', 'CrossFire', 'Shooter', 4, 'Ghost Mode still gets my heart racing. I keep taking off my headphones after a round to see if the footsteps were real.'],
            ['730', 'Counter-Strike 2', 'Shooter', 4, 'Landing my first one-tap on Dust II felt great. I still need to learn where to throw my smokes.'],
            ['570', 'Dota 2', 'Strategy', 3, 'Saving a teammate at the last second is why I play support. The long matches make it hard to squeeze in a quick game.'],
            ['413150', 'Stardew Valley', 'Simulation', 5, 'I planned to spend spring fishing and ended up running a strawberry farm. The rainy days are my favorite because I can skip watering.'],
            ['620', 'Portal 2', 'Puzzle', 5, 'My friend and I spent ten minutes trying to launch a cube across a room before realizing we could just pass it through a portal.'],
            ['367520', 'Hollow Knight', 'Adventure', 4, 'The music in the City of Tears made me stop exploring just to listen. A few of the walks back to bosses wore me down.'],
            ['1551360', 'Forza Horizon 5', 'Racing', 4, 'I spend more time driving through the hills of Mexico than racing. The dirt trails are especially fun with a rally car.'],
            ['105600', 'Terraria', 'Adventure', 5, 'I went underground looking for iron and came back with a magic mirror and enough gems to build a grappling hook.'],
        ];

        foreach ($games as [$key, $title, $genre, $rating, $review]) {
            $image = "game-reviews/{$player->id}/{$key}.jpg";

            if (GameReview::where('user_id', $player->id)->where('title', $title)->exists()) {
                continue;
            }

            if (! $disk->put($image, file_get_contents(__DIR__."/images/{$key}.jpg"))) {
                throw new RuntimeException("Could not store the image for {$title}.");
            }

            GameReview::firstOrCreate(
                ['user_id' => $player->id, 'image' => $image],
                ['title' => $title, 'platform' => 'PC', 'genre' => $genre, 'rating' => $rating, 'review' => $review],
            );
        }
    }
}
