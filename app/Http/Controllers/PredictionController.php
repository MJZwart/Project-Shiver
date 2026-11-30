<?php

namespace App\Http\Controllers;

use App\Models\Prediction;
use Illuminate\Http\Request;

class PredictionController extends Controller
{
    // TODO make it paginated so you don't fetch *all* the data. Or have a time limit.
    public function index()
    {
        return Prediction::with('bets')->get();
    }
}
