<?php

namespace Modules\Tenant\SpatieMedia\PathGenerators;

use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\Support\PathGenerator\DefaultPathGenerator;

class TenantAwarePathGenerator extends DefaultPathGenerator
{
    public function getBasePath(Media $media): string
    {
        $currentTenant = app(config('multitenancy.current_tenant_container_key'))->current();

        return $currentTenant->getKey().DIRECTORY_SEPARATOR.$media->getKey();
    }
}
