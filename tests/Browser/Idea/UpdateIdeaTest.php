<?php

declare(strict_types=1);

use App\Models\Idea;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('edits an existing idea', function (): void {
    $this->actingAs($user = User::factory()->create());

    $idea = Idea::factory()->for($user)->create(['links' => ['https://example.com']]);

    $image = UploadedFile::fake()->image('idea.png');

    visit(route('idea.show', $idea))
        ->click('@edit-idea-button')
        ->fill('title', 'Some example title')
        ->click('@button-status-completed')
        ->fill('description', 'An example description')
        ->attach('image', $image->getRealPath())
        ->fill('@new-link', 'https://giorgishanidze.dev')
        ->click('@add-new-link')
        ->fill('@new-step', 'Some example step')
        ->click('@add-new-step')
        ->click('Update')
        ->assertSee('Idea updated successfully')
        ->assertRoute('idea.show', [$idea]);

    expect($idea = $user->ideas()->first())->toMatchArray([
        'title' => 'Some example title',
        'status' => 'completed',
        'description' => 'An example description',
        'links' => ['https://example.com', 'https://giorgishanidze.dev'],
    ])
        ->and($idea->steps)->toHaveCount(1)
        ->and($idea->image_path)->not->toBeNull();

    Storage::disk('public')->assertExists($idea->image_path);
    Storage::disk('public')->delete($idea->image_path);
});
