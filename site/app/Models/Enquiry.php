<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = [
        'full_name',
        'phone',
        'email',
        'course_class',
        'preferred_start',
        'message',
        'consent',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'preferred_start' => 'date',
            'consent' => 'boolean',
        ];
    }
}
