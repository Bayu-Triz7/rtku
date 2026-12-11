<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReportCategory extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['name', 'area_setting_id'];
    protected $dates = ['deleted_at'];
    public $timestamps = false;
}