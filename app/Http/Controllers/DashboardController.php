<?php

namespace App\Http\Controllers;

use App\Models\Credit;
use App\Repositories\GenerationRepository;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected GenerationRepository $generationRepository
    ) {}

    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $credit = $user->credit ?? $user->credit()->create([
            'total_credits' => Credit::DEFAULT_INITIAL_CREDITS,
            'used_credits' => 0,
        ]);

        $totalGenerations = $this->generationRepository->getTotalCountForUser($user);
        $mostUsedTool = $this->generationRepository->getMostUsedToolForUser($user);
        $recentGenerations = $this->generationRepository->getRecentForUser($user, 5);
        $toolCounts = $this->generationRepository->getCountByToolForUser($user);

        return view('dashboard.index', [
            'totalGenerations' => $totalGenerations,
            'mostUsedTool' => $mostUsedTool,
            'recentGenerations' => $recentGenerations,
            'toolCounts' => $toolCounts,
            'creditsRemaining' => $credit->remaining(),
            'creditsUsed' => $credit->used_credits,
        ]);
    }
}
