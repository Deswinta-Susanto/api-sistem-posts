<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TokenStores extends Model
{
    protected $table = 'token_stores';
    protected $primaryKey = 'token_id';
    public $timestamps = true;

    protected $fillable = [
        'token',
        'expired_at',
    ];
}
