<?php

namespace App\Models;

use App\Traits\LogActivityTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FolkBill extends Model
{
    use HasFactory, LogActivityTrait, SoftDeletes;
    const PAYMENT_STATUS_WAITING_FOR_PAYMENT = "WAITING_FOR_PAYMENT";
    const PAYMENT_STATUS_SUCCESSED_PAYMENT = "SUCCESSED_PAYMENT";

    protected $fillable = [
        'area_setting_id',
        'bill_id',
        'folk_id',
        'payment_status',
        'payment_date',
        'total_bill',
        // 'sub_total_bill',
        'paid_bill',
        'old_bill'
    ];
    protected $dates = ['deleted_at'];
    public static function payment_status()
    {
        return [
            self::PAYMENT_STATUS_WAITING_FOR_PAYMENT => 'Menunggu Pembayaran',
            self::PAYMENT_STATUS_SUCCESSED_PAYMENT => 'Pembayaran Berhasil'
        ];
    }

    public function getTranslatedPaymentStatusAttribute()
    {
        return self::payment_status()[$this->attributes['payment_status']];
    }

    public function areaSetting()
    {
        return $this->belongsTo(AreaSetting::class);
    }

    public function bill()
    {
        return $this->belongsTo(Bill::class);
    }

    public function folks()
    {
        return $this->belongsTo(Folks::class, 'folk_id');
    }
}