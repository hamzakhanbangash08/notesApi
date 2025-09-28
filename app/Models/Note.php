<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Note extends Model
{
    //
    use HasFactory, SoftDeletes;

    protected $fillable = ['user_id', 'title', 'content'];


    // relation with user table
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // relation with tag table
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    // attachment relatioon
    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }
}
