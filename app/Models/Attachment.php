<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attachment extends Model
{
    //
    use SoftDeletes;
    protected $fillable = ['note_id', 'file_path', 'file_type'];

    public function note()
    {
        return $this->belongsTo(Note::class);
    }
}
