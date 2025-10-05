<?php

namespace Modules\Student\Helpers;

use App\Helpers\BaseExceptionHelper;
use Illuminate\Foundation\Configuration\Exceptions;
use Modules\Student\Exceptions\StudentException;

class StudentExceptionHelper extends BaseExceptionHelper
{
    public static function handle(Exceptions $exceptions)
    {
        $exceptions->renderable(fn(StudentException $e) => self::generalErrorResponse($e));
    }
}
