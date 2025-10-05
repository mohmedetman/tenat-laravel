<?php

namespace Modules\SmsMessage\Models;

use Illuminate\Database\Eloquent\Model;

class SmsMessage extends Model
{
    protected $fillable = [
        'subject',
        'content',
        'type',
        'phone',
        'email',
    ];
    public $timestamps = false;
}
