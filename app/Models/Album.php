<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use \App\Models\Concerns\LogsAdminChanges;

    protected static string $activityLabel = 'Album photo';

    use HasFactory;
    protected $fillable = ['title', 'slug'];

    public function photos()
    {
        return $this->hasMany(Photo::class);
    }
}