<?php

namespace App\Http\Controllers;

use App\Repositories\GenerationRepository;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function __construct(
        protected GenerationRepository $generationRepository
    ) {}

    public function index(Request $request): View
    {
        $generations = $this->generationRepository->getForUser($request->user());

        return view('history.index', [
            'generations' => $generations,
        ]);
    }
}
