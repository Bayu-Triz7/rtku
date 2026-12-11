<?php

namespace App\Models;

use App\Traits\LogActivityTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cash extends Model
{
    use HasFactory, LogActivityTrait, SoftDeletes;

    const TYPE_CASH_KAS = "KAS";
    const TYPE_CASH_KAS_KECIL = "KAS_KECIL";

    const TYPE_IN = "IN";
    const TYPE_OUT = "OUT";

    protected $fillable = [
        'area_setting_id',
        'bill_type_id',
        'created_by',
        'model_name',
        'model_id',
        'type',
        'value',
        'description',
        'type_cash',
        'status_close_book'
    ];
    protected $dates = ['deleted_at'];

    public static function typeCash()
    {
        return [
            self::TYPE_CASH_KAS => 'Kas',
            self::TYPE_CASH_KAS_KECIL => 'Kas Kecil (*Tagihan)'
        ];
    }

    public function getTranslatedTypeCashAttribute()
    {
        return self::typeCash()[$this->attributes['type_cash']];
    }

    public static function type()
    {
        return [
            self::TYPE_IN => 'Uang Masuk/ Kas Masuk',
            self::TYPE_OUT => 'Uang Keluar/ Kas Keluar'
        ];
    }

    public function getTranslatedtypeAttribute()
    {
        return self::type()[$this->attributes['type']];
    }

    public function areaSetting()
    {
        return $this->belongsTo(AreaSetting::class);
    }

    public function billType()
    {
        return $this->belongsTo(BillType::class);
    }

    public function users()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function pettyCashList()
    {
        return $this->hasMany(PettyCashList::class)->with('billType');
    }
}