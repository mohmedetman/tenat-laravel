<?php

namespace Modules\ModelParent\Models;

use App\Models\LandlordUser;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Modules\Student\Models\Student;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class ShadowParent extends Model
{
    use UsesTenantConnection;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['landlord_user_id'];

    public function landlordUser()
    {
        return $this->setConnection('landlord')
            ->belongsTo(LandlordUser::class, 'landlord_user_id');
    }

    public function landlordProfile()
    {
        return $this->setConnection('landlord')
            ->hasOne(ModelParent::class, 'user_id', 'landlord_user_id');
    }

    public function children()
    {
        return $this->hasMany(Student::class, 'model_parent_id');
    }
}
