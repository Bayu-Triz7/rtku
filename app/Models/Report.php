<?php

namespace App\Models;

use App\Traits\LogActivityTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Report extends Model
{
    use HasFactory, LogActivityTrait, SoftDeletes;
    protected $fillable = [
        'area_setting_id',
        'folk_id',
        'report_category_id',
        'name',
        'report',
        'image'
    ];
    protected $dates = ['deleted_at'];

    public function warga()
    {
        return $this->belongsTo(Folks::class, 'folk_id');
    }

    public function reportCategory()
    {
        return $this->belongsTo(ReportCategory::class, 'report_category_id');
    }
}