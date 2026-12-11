<?php

namespace App\Http\Controllers;

use App\Enums\Move;
use App\Http\Requests\PlayRoundRequest;
use App\Services\RockPaperScissorsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GameController extends Controller
{
    public function __construct(private readonly RockPaperScissorsService $gameService) {}

    public function index(Request $request): View
    {
        return view('game', [
            'state' => $this->gameService->getState($request->session()),
            'moves' => Move::cases(),
        ]);
    }

    public function play(PlayRoundRequest $request): RedirectResponse|JsonResponse
    {
        $playerMove = Move::from($request->validated('move'));
        $state = $this->gameService->play($request->session(), $playerMove);

        if ($request->expectsJson()) {
            return response()->json($state);
        }

        return redirect()->route('game.index');
    }

    public function reset(Request $request): RedirectResponse|JsonResponse
    {
        $state = $this->gameService->reset($request->session());

        if ($request->expectsJson()) {
            return response()->json($state);
        }

        return redirect()->route('game.index');
    }
}
