<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Step;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class StepController extends Controller
{
    public function update(Step $step): RedirectResponse
    {
        abort_unless($step->idea->user_id === Auth::id(), 403);

        $step->update(['completed' => ! $step->completed]);

        return back();
    }
}
