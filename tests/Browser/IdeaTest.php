<?php

declare(strict_types=1);

use App\Models\Idea;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('creates a new idea', function (): void {
    $this->actingAs($user = User::factory()->create());

    $image = UploadedFile::fake()->image('idea.png');

    visit('/ideas')
        ->click('@create-idea-button')
        ->fill('title', 'Some example title')
        ->click('@button-status-completed')
        ->fill('description', 'An example description')
        ->attach('image', $image->getRealPath())
        ->fill('@new-step', 'Some example step')
        ->click('@add-new-step')
        ->fill('@new-step', 'Another example step')
        ->click('@add-new-step')
        ->fill('@new-link', 'https://giorgishanidze.dev')
        ->click('@add-new-link')
        ->fill('@new-link', 'https://claude.ai')
        ->click('@add-new-link')
        ->click('Create')
        ->assertPathIs('/ideas');

    $idea = $user->ideas()->first();

    expect($idea)->toMatchArray([
        'title' => 'Some example title',
        'status' => 'completed',
        'description' => 'An example description',
        'links' => ['https://giorgishanidze.dev', 'https://claude.ai'],
    ])
        ->and($idea->steps)->toHaveCount(2)
        ->and($idea->image_path)->not->toBeNull();

    Storage::disk('public')->assertExists($idea->image_path);
    Storage::disk('public')->delete($idea->image_path);
});

it('edits an existing idea', function (): void {
    $this->actingAs($user = User::factory()->create());

    $idea = Idea::factory()->for($user)->create();

    $image = UploadedFile::fake()->image('idea.png');

    visit(route('idea.show', $idea))
        ->click('@edit-idea-button')
        ->fill('title', 'Some example title')
        ->click('@button-status-completed')
        ->fill('description', 'An example description')
        ->attach('image', $image->getRealPath())
        ->fill('@new-step', 'Some example step')
        ->click('@add-new-step')
        ->fill('@new-step', 'Another example step')
        ->click('@add-new-step')
        ->fill('@new-link', 'https://giorgishanidze.dev')
        ->click('@add-new-link')
        ->fill('@new-link', 'https://claude.ai')
        ->click('@add-new-link')
        ->click('Create')
        ->assertPathIs('/ideas');

    expect($idea = $user->ideas()->first())->toMatchArray([
        'title' => 'Some example title',
        'status' => 'completed',
        'description' => 'An example description',
        'links' => ['https://giorgishanidze.dev', 'https://claude.ai'],
    ])
        ->and($idea->steps)->toHaveCount(2)
        ->and($idea->image_path)->not->toBeNull();

    Storage::disk('public')->assertExists($idea->image_path);
    Storage::disk('public')->delete($idea->image_path);
});
