<?php

namespace App\Http\Controllers;

use App\Models\Hole;
use Illuminate\Http\Request;

class HoleController {
  public function index() {
    return Hole::all();
  }

  public function show(int $id) {    
    return Hole::find($id);
  }

  public function update(Request $request, int $id) {
    $hole = Hole::find($id);
    $hole->score = $score;
    $hole->save();
  }

  public function sum() { 
    return Hole::all()->sum("score");
  }

}
