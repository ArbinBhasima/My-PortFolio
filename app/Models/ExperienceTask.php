<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExperienceTask extends Model
{
 protected $fillable = [
     "title",
     "description",
     "experience_id",
 ];   
 public function experience(): BelongsTo{
    return $this->belongsTo( Experience::class);
  }
}
