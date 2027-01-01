<?php

namespace App\Http\Controllers;

use App\Models\Hole;
use Illuminate\Http\Request;

class StroceCounterController {
  public function index() {
    return Hole::all();
  }

  public function show(int $id) {    
    return Hole::find($id);
  }

  public function update(Request $request, int $id) {
    $validated = Request::validate([
        'score' => 'required|integer|min|0|max:7'
    ]);
    
    $hole = Hole::find($id);
    $hole->score = $validated["score"];
    $hole->save();
  }

  public function sum() { 
    return Hole::all()->sum("score");
  }

}
