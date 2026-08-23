<?php

namespace App\Models;

use App\Models\Student;
use Illuminate\Database\Eloquent\Model;

class Guardian extends Model
{
    protected $table = 'guardians';

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'relationship',
        'address',
    ];

    public function students()
    {
        return $this->hasMany(Student::class, 'guardian_id');
    }
}
