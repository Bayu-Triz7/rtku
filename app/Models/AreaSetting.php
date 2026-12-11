<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AreaSetting extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'district_id',
        'village_id',
        'rt',
        'rw',
        'address',
        'status',
        'active_date',
        'total_cash',
        'total_ledger'
    ];
    protected $dates = ['deleted_at'];
    public $timestamps = false;
}