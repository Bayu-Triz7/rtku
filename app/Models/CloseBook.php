<?php

namespace App\Models;

use App\Traits\LogActivityTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CloseBook extends Model
{
    use HasFactory, LogActivityTrait, SoftDeletes;

    protected $fillable = [
        'area_setting_id',
        'created_by',
        'month_year',
        'list_kas_id',
        'saldo_awal',
        'saldo_akhir'
    ];
    protected $dates = ['deleted_at'];

    public function areaSetting()
    {
        return $this->belongsTo(AreaSetting::class);
    }

    public function users()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
