<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        "username",
        "name",
        "title",
        "linkedin_url",
        "github_url",
        "insta_url",
        "gif",
        "email",
        "phone",
        "pronounce",
        "location",
        "languages",
        "pet",
    ];
}
