<?php

namespace App\Models;

use App\Traits\LogActivityTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BillDetail extends Model
{
    use HasFactory, LogActivityTrait, SoftDeletes;

    protected $fillable = [
        'area_setting_id',
        'bill_id',
        'bill_type_id',
        // 'default_price',
        'price',
    ];
    protected $dates = ['deleted_at'];

    public function areaSetting()
    {
        return $this->belongsTo(AreaSetting::class);
    }

    public function bill()
    {
        return $this->belongsTo(Bill::class);
    }

    public function billType()
    {
        return $this->belongsTo(BillType::class);
    }
}