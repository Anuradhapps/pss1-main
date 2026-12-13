<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class district extends Model
{
    use HasFactory;
    protected $table = 'districts';
    protected $fillable = [
        'code',
        'name',
        'province_id',
    ];

    public function province() {
        return $this->belongsTo(Province::class);
    }
    public function As_center()
    {
        return $this->hasMany(As_center::class);
    }
}
