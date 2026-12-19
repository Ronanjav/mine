<?php

use App\Filament\Resources\GameReviews\Pages\ManageGameReviews;
use App\Models\GameReview;
use App\Models\User;
use Database\Seeders\GameReviewSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['app.env' => 'local', 'auth.user_manager_id' => null]);
});

test('the game journal requires login and is the home page', function () {
    $this->get('/admin/game-reviews')->assertRedirect('/admin/login');
    $this->actingAs(User::factory()->create());
    $this->get('/')->assertRedirect('/admin/game-reviews');
    $this->get('/admin/game-reviews')->assertOk()->assertSeeText('My game reviews');
    $this->get('/admin/dramas')->assertNotFound();
});

test('a player can rate, revise and delete a game without writing a review', function () {
    $disk = Storage::fake('local');
    $this->actingAs($player = User::factory()->create());
    $list = Livewire::test(ManageGameReviews::class)
        ->mountAction('create')->assertFormFieldDoesNotExist('review')
        ->fillForm([
            'title' => 'Moon Harbor',
            'platform' => 'PC',
            'genre' => 'Adventure',
            'rating' => 4,
            'image' => UploadedFile::fake()->image('cover.png'),
        ])->callMountedAction()->assertHasNoActionErrors();

    $review = GameReview::sole();
    expect($review->review)->toBe('');
    $review->update(['review' => 'Loved the puzzles.']);
    expect($review->user_id)->toBe($player->id)
        ->and($original = $review->image)->toStartWith("game-reviews/{$player->id}/");
    $disk->assertExists($original);
    $list->assertSee('Moon Harbor')->assertSee('★★★★')->assertSee(basename($original))
        ->assertTableActionDoesNotExist('view')
        ->mountTableAction('edit', $review)
        ->assertFormFieldDoesNotExist('review')
        ->set('mountedActions.0.data.image', [])
        ->fillForm(['rating' => 5, 'image' => UploadedFile::fake()->image('new.jpg')])
        ->callMountedTableAction()->assertHasNoTableActionErrors();
    expect($review->refresh()->rating)->toBe(5)->and($review->image)->not->toBe($original);
    expect($review->review)->toBe('Loved the puzzles.');
    $disk->assertMissing($original);
    $disk->assertExists($review->image);
    $list->callTableAction('delete', $review);
    $this->assertModelMissing($review);
    $disk->assertMissing($review->image);
});

test('invalid reviews and non-image uploads are rejected', function () {
    $this->actingAs(User::factory()->create());
    Livewire::test(ManageGameReviews::class)
        ->callAction('create', data: ['rating' => 6, 'genre' => 'Unknown', 'image' => UploadedFile::fake()->create('notes.txt', 1, 'text/plain')])
        ->assertHasActionErrors(['title', 'platform', 'genre', 'rating', 'image']);
    $this->assertDatabaseCount('game_reviews', 0);
});

test('only the owner can access a review', function () {
    $other = GameReview::factory()->create();
    $this->actingAs(User::factory()->create());
    $list = Livewire::test(ManageGameReviews::class)->assertCanNotSeeTableRecords([$other]);
    foreach (['edit', 'delete'] as $action) {
        $list->mountTableAction($action, $other)->assertTableActionNotMounted($action);
    }
    $this->assertModelExists($other);
});

test('players can search by platform and filter by rating', function () {
    $this->actingAs($player = User::factory()->create());
    $mine = GameReview::factory()->state(['user_id' => $player->id]);
    $first = $mine->create(['platform' => 'Steam Deck', 'rating' => 5]);
    $second = $mine->create(['platform' => 'PC', 'rating' => 3]);
    Livewire::test(ManageGameReviews::class)->searchTable('Steam Deck')
        ->assertCanSeeTableRecords([$first])->assertCanNotSeeTableRecords([$second])
        ->searchTable('')->filterTable('rating', 3)
        ->assertCanSeeTableRecords([$second])->assertCanNotSeeTableRecords([$first]);
});

test('sample reviews use real titles and local images and preserve edits on reseeding', function () {
    $disk = Storage::fake('local');
    $this->actingAs($player = User::factory()->create());
    $this->seed(GameReviewSeeder::class);
    GameReview::where('title', 'Valorant')->sole()->update(['review' => 'My edited review']);
    $this->seed(GameReviewSeeder::class);

    $this->assertDatabaseCount('users', 1);
    $this->assertDatabaseCount('game_reviews', 9);
    $list = Livewire::test(ManageGameReviews::class)->assertSee('Valorant')->assertSee('CrossFire')
        ->assertTableColumnDoesNotExist('review')->assertDontSee('My edited review');
    foreach (GameReview::all() as $game) {
        expect($game->user_id)->toBe($player->id);
        $disk->assertExists($game->image);
        expect($disk->mimeType($game->image))->toBe('image/jpeg');
        $list->assertSee(basename($game->image));
    }
    $list->searchTable('My edited review')->assertSee('Valorant')->assertDontSee('CrossFire');
});
