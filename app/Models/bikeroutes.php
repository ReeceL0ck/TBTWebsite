<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class bikeroutes extends Model
{
        protected $fillable = [
            "RouteName",
            "Distance",
            "RouteLink"

    ];
}
