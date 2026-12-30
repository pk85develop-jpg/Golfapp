<?php

namespace Golf;

use Score;

class ScoreCounterController {
  private Score $score = new Score();

  public function show(int $holeNumber) {    
    return $this->score($holeNumber);
  }

  public function mark(int $holeNumber, int $score) {
    $this->score($holeNumber, $score);
  }

  public function sum() { 
    return $this->score->sum();
  }

}
