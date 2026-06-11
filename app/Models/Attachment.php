<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Attachment extends Model
{
    use HasFactory;
    protected $fillable = ['file_name','attachable_id','attachable_type','file_path'];








    public function attachable(): MorphTo
    {
        return $this->morphTo();
    }
}
