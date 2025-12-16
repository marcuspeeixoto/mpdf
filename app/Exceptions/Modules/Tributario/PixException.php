<?php

namespace App\Exceptions\Modules\Tributario;

use Exception;
use App\Exceptions\Traits\ShouldTrackWithHoneyBadger;
class PixException extends Exception
{
    use ShouldTrackWithHoneyBadger;
}
