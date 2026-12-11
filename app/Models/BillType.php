<?php

namespace App\Models;

use App\Models\Traits\searchTrait;
use App\Traits\LogActivityTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BillType extends Model
{
    use HasFactory, LogActivityTrait, SoftDeletes, searchTrait;

    protected $fillable = [
        'area_setting_id',
        'name',
        'price',
        'total_value',
        'total_bill'
    ];

    protected $dates = ['deleted_at'];
    public $timestamps = false;

    public function areaSetting()
    {
        return $this->belongsTo(AreaSetting::class);
    }

    public function notFollowBillType()
    {
        return $this->hasMany(NotFollowBillType::class)->with('folks');
    }
}