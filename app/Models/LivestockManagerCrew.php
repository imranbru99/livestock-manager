<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LivestockManagerCrew extends Model
{
    protected $table = 'b0503_crew';

    protected $fillable = ['crew_name', 'role_title', 'active_crew', 'review_on', 'crew_note', 'language_name'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date'];
}
