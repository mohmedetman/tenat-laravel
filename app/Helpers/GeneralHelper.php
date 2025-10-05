<?php

namespace App\Helpers;

use App\Http\Middleware\MustBeVerified;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Cache;
use Modules\Auth\Enums\UserTypeEnum;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class GeneralHelper
{
    public static function adminMiddlewares(): array
    {
        return array_merge(self::getDefaultLoggedUserMiddlewares(), ['user_type_in:' . UserTypeEnum::ADMIN . '|' . UserTypeEnum::ADMIN_EMPLOYEE]);
    }
    public static function adminLandlordMiddlewares(): array
    {
        return array_merge(self::getDefaultLoggedUserMiddlewares(), ['user_type_in:' . UserTypeEnum::ADMIN . '|' . UserTypeEnum::ADMIN_EMPLOYEE, 'landlord_check']);
    }
    public static function adminSchoolMiddlewares(): array
    {
        return array_merge(self::getDefaultLoggedUserMiddlewares(), ['user_type_in:' . UserTypeEnum::ADMIN . '|' . UserTypeEnum::ADMIN_EMPLOYEE, 'tenant_check']);
    }
    public static function supervisorMiddlewares(): array
    {
        return array_merge(self::getDefaultLoggedUserMiddlewares(), ['user_type_in:' . UserTypeEnum::SUPERVISOR, 'tenant_check']);
    }
    public static function parentMiddlewares(): array
    {
        return self::getDefaultLoggedUserMiddlewares(['user_type_in:' . UserTypeEnum::PARENT]);
    }

    public static function getDefaultLoggedUserMiddlewares(array $additionalMiddlewares = [
        MustBeVerified::class,
        // EnabledMiddleware::class,
    ]): array
    {
        return [
            self::authMiddleware(),
            self::langMiddleware(),
            ...$additionalMiddlewares,
        ];
    }

    public static function authMiddleware(): string
    {
        return 'auth:sanctum';
    }
    public static function langMiddleware(): string
    {
        return "localization";
    }

    public static function userTypesIn(array $types)
    {
        return ['user_type_in:' . implode('|', $types)];
    }
    public static function userReachedIn(array $types)
    {
        return ['reached_user_type:' . implode('|', $types)];
    }

    public static function reachedUserMiddlewares(string $reachedTypeMiddleware)
    {
        return array_merge(self::getDefaultLoggedUserMiddlewares(), [$reachedTypeMiddleware]);
    }

    public static function getAllLang($model, $key)
    {
        if (request()->lang) {
            return $model->getTranslations($key);
        }
        return "";
    }

    public static function defaultImage()
    {
        return "";
    }

    public static function pdfRules(bool $inUpdate = false, array $replaceDefaultRules = [])
    {

        $rules = [
            'required' => $inUpdate ? 'nullable' : 'required',
            'type' => 'file',
            'mimes' => 'mimes:pdf',
            'max' => 'max:10000', // 10mg

        ];
        return implode('|', array_values($rules));
    }

    public static function convertSecondsToHours($seconds)
    {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $remainingSeconds = $seconds % 60;

        return $hours . ' ' . __('H') . ' ' . $minutes . ' ' . __('M');
    }
    public static function getLang()
    {
        return ['ar', 'en', 'fr'];
    }

    public static function subscriptionAdditionals($ids, $exception = true)
    {
        $sub = auth()->user()->subscriptions()->where('status', 1)
            ->whereDate('expire_at', '>=', Carbon::now()->format('Y-m-d H:i'))
            ->first()?->additionals?->pluck('id')?->toArray();
        $check = false;
        if ($sub) {
            $check = in_array($ids, $sub);
        }
        if ($exception) {
            if (!$check) {
                throw new Exception(__("You must purchase a subscription"));
            }
        } else {
            return $check;
        }
    }



    public static function checkShowAccountant()
    {
        self::checkLimit('count_show_profile');
    }
    public static function checkSendOffer()
    {
        self::checkLimit('count_send_send_offer');
    }

    public static function checkLimit($type)
    {
        $old_visit = Cache::get('company' . auth()->user()->id);
        if (!$old_visit) {
            self::createRemeberToCheck();
        }
        $old_visit = Cache::get('company' . auth()->user()->id);

        if (Carbon::parse($old_visit['date'])->format('Y-m-d') >= Carbon::now()->format('Y-m-d')) {
            if ($old_visit[$type] >= 3) {
                throw new Exception(__("The maximum number of daily visits has been reached"));
            }
            $old_visit[$type] += 1;
            Cache::forget('company' . auth()->user()->id);
            Cache::rememberForever('company' . auth()->user()->id, function () use ($old_visit) {
                return $old_visit;
            });
        }
    }
    public static function createRemeberToCheck()
    {
        Cache::rememberForever('company' . auth()->user()->id, function () {
            return [
                'date' => Carbon::now()->format('Y-m-d'),
                'count_show_profile' => 0,
                'count_send_send_offer' => 0,
            ];
        });
    }

    public static function getUserModel($model)
    {
        return auth('sanctum')->user()->${$model};
    }
    public static function getFees($percent, $price)
    {
        return ($percent / 100) * $price;
    }
    public static function fromCentToDoller($price)
    {
        return $price * 100;
    }

    public static function translateAuto()
    {
        // $handle = fopen("php://stdin", "r");
        // $input = trim(fgets($handle));
        $baseDir = __DIR__; // Root directory of the Laravel project
        $directory =  '../Modules';
        $pattern = '/__\(\s*[\'"](.+?)[\'"]\s*[\),]/';
        $translations = [];

        // Recursively scan PHP and Blade files
        $rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));
        foreach ($rii as $file) {
            if ($file->isDir()) continue;

            $filePath = $file->getPathname();
            if (preg_match('/\.(php|blade\.php)$/', $filePath)) {
                $content = file_get_contents($filePath);

                // Match all __() occurrences
                if (preg_match_all($pattern, $content, $matches)) {
                    foreach ($matches[1] as $match) {
                        $translations[$match] = $match; // Key-value pair for JSON
                    }
                }
            }
        }

        // Save translations to a JSON file
        file_put_contents(\storage_path('lang/en.json'), json_encode($translations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        echo "Translations extracted to resources/lang/en.json\n";
    }
    public static function convertCoinsToUsd($coins)
    {
        // return $coins / PaymentMethod::findOrFail(PaymentMethodEnum::DOLLAR_COINS)->value;
    }
}
