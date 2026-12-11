<?php

namespace App\Models;

use App\Traits\LogActivityTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Information extends Model
{
    use HasFactory, SoftDeletes, LogActivityTrait;

    protected $fillable = [
        'area_setting_id',
        'created_by',
        'thumb',
        'title',
        'description'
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