<?php

namespace App\Http\Controllers;

use App\Http\Resources\BetItemResource;
use App\Models\BetItem;
use Illuminate\Http\Request;

class BetItemController extends Controller
{
    // TODO: proper CRUD
    public function index()
    {
        return BetItemResource::collection(BetItem::all());
    }
}
