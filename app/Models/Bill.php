<?php

namespace App\Models;

use App\Traits\LogActivityTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bill extends Model
{
    use HasFactory, LogActivityTrait, SoftDeletes;
    protected $fillable = [
        'area_setting_id',
        'created_by',
        'name',
        'month_year',
        'total_bill',
        'status_close_bill'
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

    public function depositFunds()
    {
        return $this->hasMany(DepositFunds::class);
    }

    public function billDetail()
    {
        return $this->hasMany(BillDetail::class)->with('billType');
    }

    public function folkBill()
    {
        return $this->hasMany(FolkBill::class)->with('folks');
    }

    public function cash($id)
    {
        $cash = Cash::where('model_name', "Bill")->where('model_id', $id)->get();
        return $cash;
    }
}