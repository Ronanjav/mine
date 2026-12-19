<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = [
        'subject',
        'grade',
        'remarks',
        'student_id',
    ];

    protected function casts(): array
    {
        return [
            'grade' => 'decimal:2',
        ];
    }

    public function student()
    {
        return $this->belongsTo(student::class);
    }
}
