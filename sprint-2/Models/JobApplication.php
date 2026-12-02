<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $fillable = [
        'job_id',
        'kol_id',
        'status',
        'collaboration_type',
        'deliverable_link',
        'message',
    ];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function kol()
    {
        return $this->belongsTo(User::class, 'kol_id');
    }
}
