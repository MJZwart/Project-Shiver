<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreatePredictionRequest;
use App\Http\Resources\PredictionResource;
use App\Models\Prediction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PredictionController extends Controller
{
    // TODO make it paginated so you don't fetch *all* the data. Or have a time limit. #54
    public function index()
    {
        return PredictionResource::collection(Prediction::with('bets', 'bets.users')->get());
    }

    public function getPrediction(Prediction $prediction) 
    {
        return new PredictionResource($prediction);
    }

    public function createPrediction(CreatePredictionRequest $request)
    {
        $validated = $request->validated();

        $user = Auth::user();
        
        $newPrediction = new Prediction();
        $newPrediction->user_id = $user->id;
        $newPrediction->title = $validated['title'];
        $newPrediction->description = $validated['description'];
        $newPrediction->condition_a = $validated['conditionA'];
        $newPrediction->condition_b = $validated['conditionB'];
        $newPrediction->deadline = $validated['deadline'];
        $newPrediction->save();

        return $newPrediction->fresh()->id;
    }
}
