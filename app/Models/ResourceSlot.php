<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResourceSlot extends Model
{
    protected $table = 'resource_slots';

    protected $fillable = ['person', 'project', 'week_of', 'percent'];

    protected $casts = ['week_of' => 'date'];
}
