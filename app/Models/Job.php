<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $table = 'jobs';

    protected $fillable = [
        'title',
        'location',
        'salary',
        'description',
        'employer_id',
    ];

    public $timestamps = false;
}
