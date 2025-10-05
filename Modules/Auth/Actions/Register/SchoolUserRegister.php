<?php
namespace Modules\Auth\Actions\Register;

use Modules\Auth\Enums\UserTypeEnum;
use Modules\Auth\Strategies\Verifiable;


class SchoolUserRegister
{
    public function handle(array $data)
    {
        $data['type'] = UserTypeEnum::SCHOOL;
        (new BaseRegisterAction)->handle($data, app(Verifiable::class), byAdmin: true);
    }
}
