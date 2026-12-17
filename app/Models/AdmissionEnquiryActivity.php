<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdmissionEnquiryActivity extends Model
{
    public $timestamps = false;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['note' => 'encrypted', 'created_at' => 'datetime'];
    }
}
