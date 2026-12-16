<?php

declare(strict_types=1);

use App\Models\Idea;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

test('it belongs to a user', function (): void {
    $idea = Idea::factory()->create();

    expect($idea->user)->toBeInstanceOf(User::class);
});

test('it can have steps', function (): void {
    $idea = Idea::factory()->create();

    expect($idea->steps)->toBeInstanceOf(Collection::class)
        ->and($idea->steps)->toBeEmpty();

    $idea->steps()->create([
        'description' => 'Do the thing!',
    ]);

    expect($idea->fresh()->steps)->toHaveCount(1);
});

test('it renders the description as markdown', function (): void {
    $idea = Idea::factory()->make([
        'description' => "# Title\n\nSome **bold** text and <mark>raw html</mark>.",
    ]);

    expect($idea->formattedDescription)
        ->toContain('<h1>Title</h1>')
        ->toContain('<strong>bold</strong>')
        ->toContain('<mark>raw html</mark>');
});
