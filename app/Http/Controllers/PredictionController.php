<?php

namespace App\Http\Controllers;

use App\Http\Resources\PredictionResource;
use App\Models\Prediction;
use Illuminate\Http\Request;

class PredictionController extends Controller
{
    // TODO make it paginated so you don't fetch *all* the data. Or have a time limit. #54
    public function index()
    {
        return PredictionResource::collection(Prediction::with('bets', 'bets.users')->get());
    }
}
