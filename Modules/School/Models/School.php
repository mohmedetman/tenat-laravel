<?php

namespace Modules\School\Models;

use App\Traits\Externalable;
use App\Traits\PaginationTrait;
use App\Traits\Searchable;
use App\Traits\Statusable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Modules\Map\Traits\MapTrait;
use Modules\School\Enums\SchoolEnum;
use Modules\School\Models\Builders\SchoolBuilder;
use Modules\School\Traits\SchoolRelations;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Multitenancy\Models\Concerns\UsesLandlordConnection;

class School extends Model implements HasMedia
{
    use UsesLandlordConnection,
        PaginationTrait,
        Statusable,
        Externalable,
        Searchable,
        SchoolRelations,
        MapTrait,
        InteractsWithMedia;

    protected $fillable = [
        'tenant_id',
        'offcial_name',
        'name', // school name will be domain name used in logging in
        'email', // logging in email
        'password', // logging in password
        'type', // school type (private, international, government, languages)
        'education_level', // (Kindergarten, Primary, Secondary, Preparatory) multi selection
        'curriculum',
        'license_number',
        'admin_name', // contact person
        'admin_email', // contact email
        'admin_phone', // contact phone
        'number_of_students',
        'number_of_teachers',
        'address',
        'government', // Foriegn Key
        'city', // Foriegn Key
        'status', // status of the school (active, inactive, pending)
        'is_external', // Boolean Value
        'location_title',
        'location',
    ];

    protected $spatialFields = ['location'];

    protected function educationLevel(): Attribute
    {
        return Attribute::make(
            get: fn($value) => json_decode($value),
            set: fn($value) => json_encode($value)
        );
    }
    public function newEloquentBuilder($query): SchoolBuilder
    {
        return new SchoolBuilder($query);
    }
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(SchoolEnum::IMAGE)->singleFile();
    }
}
