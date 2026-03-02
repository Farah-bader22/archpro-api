<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',    // الحقل السحري الذي كان ناقصاً!
        'service',
        'date',
        'time',
        'description', // أضيفيه أيضاً لضمان حفظ الوصف
        'status'
    ];
}
