<?php

namespace Modules\Student\Models;

use App\Traits\Externalable;
use App\Traits\PaginationTrait;
use App\Traits\Searchable;
use App\Traits\Statusable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Student\Enums\StudentEnum;
use Modules\Student\Models\Builders\StudentBuilder;
use Modules\Student\Traits\StudentRelations;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class Student extends Model implements HasMedia
{
    use HasFactory,
    StudentRelations,
    Searchable,
    Externalable,
    Statusable,
    InteractsWithMedia,
    PaginationTrait,
    UsesTenantConnection;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'user_id',
        'status',
        'gender',
        'birth_date',
        'age_stage',
        'address',
        'building_number',
        'floor',
        'is_external',
        'school_id',
        'government',
    ];
    protected $connection = 'tenant';

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(StudentEnum::AVATAR)->singleFile();
        $this->addMediaCollection(StudentEnum::RECORD)->singleFile();
    }

    public function newEloquentBuilder($query)
    {
        return new StudentBuilder($query);
    }
}
