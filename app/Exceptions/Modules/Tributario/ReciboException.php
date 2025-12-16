<?php
namespace App\Exceptions\Modules\Tributario;

use App\Exceptions\Traits\ShouldTrackWithHoneyBadger;

class ReciboException extends \Exception
{
    use ShouldTrackWithHoneyBadger;
}
