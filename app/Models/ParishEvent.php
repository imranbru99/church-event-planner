<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParishEvent extends Model
{
    protected $table = 'parish_events';

    protected $fillable = ['event_name', 'meets_on', 'room_name', 'minister', 'expected', 'kind', 'bulletin_note'];

    protected $casts = ['meets_on' => 'date'];
}
