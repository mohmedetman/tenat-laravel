<?php

namespace Modules\ModelParent\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Modules\School\Models\School;
use Spatie\Multitenancy\Models\Concerns\UsesLandlordConnection;

class ParentSchool extends Model
{
    use UsesLandlordConnection;

    protected $table = 'parent_school';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'school_id',
    ];

    public function parent()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function school()
    {
        return $this->belongsTo(School::class, 'school_id');
    }
}
