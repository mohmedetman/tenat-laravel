<?php
namespace Modules\Calls\Helpers;

use App\Helpers\BaseExceptionHelper;
use Illuminate\Foundation\Configuration\Exceptions;
use Modules\Calls\Exceptions\CallException;

class CallExceptionHelper extends BaseExceptionHelper
{
    public static function handle(Exceptions $exceptions)
    {
        $exceptions->renderable(fn(CallException $e) => self::generalErrorResponse($e));
    }
}
