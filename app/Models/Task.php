<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $attributes = ['status' => 'Pending'];

    protected $fillable = ['title', 'status', 'due_date', 'notes'];
}
