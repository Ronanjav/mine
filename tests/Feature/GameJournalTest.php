<?php

use App\Filament\Pages\Dashboard;
use App\Filament\Resources\GameReviews\Pages\ManageGameReviews;
use App\Filament\Resources\GameReviews\Pages\ManageWishlist;
use App\Models\GameReview;
use App\Models\User;
use Database\Seeders\GameReviewSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['app.env' => 'local']);
});

test('dashboard shows only the signed-in manager’s ratings and games', function () {
    $this->actingAs($manager = User::factory()->create());
    config(['auth.user_manager_id' => $manager->id]);
    $this->get('/admin/dashboard')->assertOk()->assertSee('No ratings yet');

    GameReview::factory()->create(['user_id' => User::factory()->create()->id, 'genre' => 'Action', 'rating' => 1, 'title' => 'Private game']);
    foreach (['Hades' => 5, 'Celeste' => 4] as $title => $rating) {
        GameReview::factory()->create(['genre' => 'Action', 'user_id' => $manager->id, 'title' => $title, 'rating' => $rating]);
    }

    $dashboard = Livewire::test(Dashboard::class)->assertSee('Hades')->assertSee('Celeste')
        ->assertDontSee('Private game')->assertDontSee('Upcoming birthdays');
    expect(preg_replace('/\s+/', ' ', strip_tags($dashboard->html())))
        ->toContain('Games reviewed 2', 'Average rating 4.5 / 5', 'Five-star games 1');
});

test('today shows only my reviews updated during the Manila day', function () {
    $this->get('/admin/todays-birthdays')->assertRedirect('/admin/todays-reviews');
    $this->get('/admin/todays-reviews')->assertRedirect('/admin/login');
    $this->actingAs($manager = User::factory()->create());
    config(['auth.user_manager_id' => $manager->id]);
    $this->travelTo(now('Asia/Manila')->setDate(2026, 12, 20)->setTime(12, 0));
    $this->get('/admin/todays-reviews')->assertOk()->assertSee('No reviews today');
    GameReview::factory()->create(['user_id' => User::factory()->create()->id, 'genre' => 'Action', 'rating' => 1, 'title' => 'Other player']);
    $start = now('Asia/Manila')->startOfDay()->utc();
    foreach (['Yesterday' => -1, 'Midnight' => 0, 'Last second' => 86399, 'Tomorrow' => 86400] as $title => $seconds) {
        GameReview::factory()->create([
            'genre' => 'Action', 'rating' => 4, 'user_id' => $manager->id, 'title' => $title, 'updated_at' => $start->copy()->addSeconds($seconds),
        ]);
    }

    $this->get('/admin/todays-reviews')->assertOk()->assertSee('Midnight')->assertSee('Last second')
        ->assertDontSee('Yesterday')->assertDontSee('Tomorrow')->assertDontSee('Other player');
});

test('game lists are personal and rating a wishlist game moves it to reviews', function () {
    $this->actingAs($viewer = User::factory()->create());
    config(['auth.user_manager_id' => $viewer->id]);
    $this->seed(GameReviewSeeder::class);
    $this->get('/')->assertRedirect('/admin/dashboard');
    $this->get('/admin/birthdays')->assertRedirect('/admin/game-reviews');
    $this->get('/admin/dashboard')->assertOk()->assertSee('Game Journal')->assertDontSee('Birthdays')->assertDontSee('Students')->assertDontSee('Tasks')->assertDontSee('Grades');
    $this->get('/admin/game-reviews')->assertOk()->assertSee('Valorant');
    Livewire::test(ManageGameReviews::class)->callAction('create', data: ['title' => 'Hades', 'genre' => 'Action', 'platform' => 'PC', 'rating' => 0])->assertHasNoActionErrors();
    $this->get('/admin/wishlist')->assertOk()->assertSee('Hades')->assertDontSee('Valorant');
    $this->get('/admin/favorites')->assertOk()->assertDontSee('Hades');
    $game = $viewer->games()->where('title', 'Hades')->sole();
    Livewire::test(ManageWishlist::class)->callTableAction('edit', $game, data: ['rating' => 5, 'review' => 'Loved the ending.', 'favorite' => true])->assertHasNoTableActionErrors();
    $this->get('/admin/wishlist')->assertDontSee('Hades');
    $this->get('/admin/favorites')->assertSee('Hades');
    $this->get('/admin/todays-reviews')->assertSee('Loved the ending.');
    $this->actingAs(User::factory()->create());
    $this->get('/')->assertRedirect('/admin/game-reviews');
    $this->get('/admin/game-reviews')->assertOk()->assertDontSee('Hades');
});
