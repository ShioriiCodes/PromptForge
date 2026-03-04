<?php

namespace App\Http\Controllers;

use App\Models\Credit;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BillingController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $credit = $user->credit ?? $user->credit()->create([
            'total_credits' => Credit::DEFAULT_INITIAL_CREDITS,
            'used_credits' => 0,
        ]);

        return view('billing.index', [
            'credit' => $credit,
            'creditsRemaining' => $credit->remaining(),
            'creditsUsed' => $credit->used_credits,
        ]);
    }
}
