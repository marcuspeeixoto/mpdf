<?php

use App\Exceptions\Traits\ShouldTrackWithHoneyBadger;

class DBException extends Exception {

    use ShouldTrackWithHoneyBadger;

  public function __construct($message = null, $code = null) {
    parent::__construct($message, $code);
  }
}
