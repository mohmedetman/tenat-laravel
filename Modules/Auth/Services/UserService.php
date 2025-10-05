<?php

namespace Modules\Auth\Services;

use App\Exceptions\ValidationErrorsException;
use App\Models\User;

class UserService
{
    /**
     * @throws ValidationErrorsException
     */
    public static function columnExists(
        string $value,
        $id = null,
        string $columnName = 'phone',
        string $errorKey = 'phone',
        int|null $type = null
    ): void {
        $exists = User::query()
            ->where($columnName, $value)
            ->when(! is_null($id), fn ($q) => $q->where('id', '<>', $id))
            ->when(! is_null($type), fn ($q) => $q->where('type', $type))
            ->exists();

        if ($exists) {
            throw new ValidationErrorsException([
                $errorKey => translate_error_message($errorKey, 'exists'),
            ]);
        }
    }
}
