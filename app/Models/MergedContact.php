<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MergedContact extends Model
{
    use HasFactory;

    protected $fillable = [
        'master_id',
        'merged_id',
        'merged_data',
    ];

    protected $casts = [
        'merged_data' => 'array',
    ];

    public function master()
    {
        return $this->belongsTo(Contact::class, 'master_id');
    }

    public function merged()
    {
        return $this->belongsTo(Contact::class, 'merged_id');
    }
}
