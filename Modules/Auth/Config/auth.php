<?php
use Modules\Auth\Strategies\EmailVerificationStrategy;
use Modules\Auth\Strategies\OTPVerificationStrategy;

$type = request()->input('type') ?? 1;
return [
    'verify' => [
        'enabled' => env('VERIFY_ENABLED', true),
        'strategy' => $type == 1 ? 'email' : 'otp',
        'strategies' => [
            'email' => [
                'class' => EmailVerificationStrategy::class,
            ],
            'otp' => [
                'class' => OTPVerificationStrategy::class,
            ],
        ],
    ],
];
