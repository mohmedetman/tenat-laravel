<?php

namespace Modules\PrivacyPolicy\Services;

use Modules\PrivacyPolicy\Models\PrivacyPolicy;

class PrivacyPolicyService
{
    public function show()
    {
        return PrivacyPolicy::firstOrFail();
    }
    public function update(array $data)
    {
        $privacy_policy = PrivacyPolicy::firstOrFail();
        $privacy_policy->update($data);
    }
}
