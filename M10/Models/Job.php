<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $fillable = ['brand_id', 'talent_category_id', 'title', 'description', 'image', 'compensation', 'deadline', 'platform', 'status'];

    protected $casts = ['deadline' => 'date'];

    public function brand()
    {
        return $this->belongsTo(User::class, 'brand_id');
    }

    public function category()
    {
        return $this->belongsTo(TalentCategory::class, 'talent_category_id');
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }

    public function getDaysLeftAttribute()
    {
        return now()->diffInDays($this->deadline, false);
    }
}
