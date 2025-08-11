<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['uuid','status','items','rejection','idempotency_key'];
    protected $casts = ['items' => 'array', 'rejection' => 'array'];

    public function getRouteKeyName(): string { return 'uuid'; }
}
