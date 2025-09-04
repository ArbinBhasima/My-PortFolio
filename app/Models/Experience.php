<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Experience extends Model
{
  protected $fillable = [
      "role",
      "company_name",
      "start_date",
      "end_date",
      "company_url",
      "job_type",
  ];   

  // Define relationships here, for example:
  // public function user()
  // {
  //     return $this->belongsTo(User::class);
  // }
  public function tasks(): HasMany{
    return $this->hasMany(related: ExperienceTask::class);
  }
  
}
