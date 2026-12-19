<?php

use App\Filament\Resources\Dramas\DramaResource;
use App\Filament\Resources\Dramas\Pages\ManageDramas;
use App\Models\Drama;
use App\Models\User;
use Database\Seeders\DramaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['app.env' => 'local', 'auth.user_manager_id' => null]);
    filament()->getPanel('admin')->resources([DramaResource::class])->register();
    require base_path('vendor/filament/filament/routes/web.php');
    app('router')->getRoutes()->refreshNameLookups();
});

test('the watchlist requires sign in and viewers cannot access birthdays', function () {
    $this->get('/admin/dramas')->assertRedirect('/admin/login');
    $this->actingAs(User::factory()->create());

    $this->get('/admin/dramas')->assertOk()->assertSeeText('My AI-drama watchlist');
    $this->get('/admin/birthdays')->assertRedirect('/admin/game-reviews');
});

test('a viewer can track episodes, review a finished drama and remove it', function () {
    $this->actingAs($viewer = User::factory()->create());
    $list = Livewire::test(ManageDramas::class)
        ->callAction('create', data: ['title' => 'Moonlight', 'genre' => 'Fantasy', 'total_episodes' => 2, 'watch_url' => 'https://example.org/watch'])
        ->assertHasNoActionErrors();

    $drama = Drama::sole();
    expect($drama->user_id)->toBe($viewer->id);
    $list->callTableAction('advance', $drama);
    expect($drama->refresh()->status)->toBe('watching');
    $list->callTableAction('advance', $drama);
    expect($drama->refresh()->status)->toBe('completed');
    expect($drama->episodes_watched)->toBe(2);

    $list->callTableAction('edit', $drama, data: ['rating' => 5, 'review' => str_repeat('Story ', 16).'A wonderful finale'])
        ->assertHasNoTableActionErrors()
        ->set('activeTab', 'reviews')->assertSee('A wonderful finale');
    expect($drama->refresh()->rating)->toBe(5);
    $list->callTableAction('delete', $drama);
    $this->assertModelMissing($drama);
});

test('invalid progress, links and ratings are rejected', function () {
    $this->actingAs(User::factory()->create());
    Livewire::test(ManageDramas::class)
        ->callAction('create', data: ['title' => '', 'genre' => 'Fantasy', 'episodes_watched' => 3, 'total_episodes' => 2, 'watch_url' => 'javascript:void(0)', 'rating' => 6])
        ->assertHasActionErrors(['title', 'episodes_watched', 'watch_url', 'rating']);
    $this->assertDatabaseCount('dramas', 0);
});

test('private dramas are inaccessible to another viewer', function () {
    $other = Drama::factory()->create(['title' => 'Secret drama']);
    $this->actingAs(User::factory()->create());
    $list = Livewire::test(ManageDramas::class)->assertCanNotSeeTableRecords([$other])->assertDontSee('Secret drama');
    $list->mountTableAction('delete', $other)->assertTableActionNotMounted('delete');
    $this->assertModelExists($other);
});

test('for you ranks planned dramas using only the current viewers genre ratings', function () {
    $this->actingAs($viewer = User::factory()->create());
    $mine = Drama::factory()->state(['user_id' => $viewer->id]);
    $mine->create(['genre' => 'Fantasy', 'rating' => 4, 'status' => 'completed']);
    $mine->create(['genre' => 'Mystery', 'rating' => 3, 'status' => 'completed']);
    Drama::factory()->create(['genre' => 'Fantasy', 'rating' => 1]);
    $first = $mine->create(['genre' => 'Fantasy', 'title' => 'Sky']);
    $second = $mine->create(['genre' => 'Mystery', 'title' => 'Snow']);
    Livewire::test(ManageDramas::class)->set('activeTab', 'picks')
        ->assertCountTableRecords(2)->assertCanSeeTableRecords([$first, $second], inOrder: true)
        ->searchTable('Snow')->assertCanNotSeeTableRecords([$first])->assertCanSeeTableRecords([$second]);
});

test('sample dramas have local posters and reseeding preserves edits', function () {
    $this->actingAs(User::factory()->create());
    $this->seed(DramaSeeder::class);
    $drama = Drama::firstOrFail();
    $drama->update(['title' => 'My revised title']);
    $this->seed(DramaSeeder::class);

    $this->assertDatabaseCount('dramas', 10);
    expect(Drama::distinct()->count('poster'))->toBe(10);
    $list = Livewire::test(ManageDramas::class)->assertSee('My revised title');
    foreach (Drama::all() as $entry) {
        $this->assertFileExists(public_path('posters/'.$entry->poster));
        $list->assertSee(asset('posters/'.$entry->poster));
    }
    $list->set('activeTab', 'picks')->assertCountTableRecords(3)->assertDontSee('Planned dramas ranked');
});
