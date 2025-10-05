<?php
namespace Modules\Subscription\Helpers;

use App\Helpers\BaseExceptionHelper;
use Illuminate\Foundation\Configuration\Exceptions;
use Modules\Subscription\Exceptions\SubscriptionException;

class SubscriptionExceptionHelper extends BaseExceptionHelper
{
    public static function handle(Exceptions $exceptions)
    {
        $exceptions->renderable(fn(SubscriptionException $e) => self::generalErrorResponse($e));
    }

}
