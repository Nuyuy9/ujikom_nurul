<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'tugas',
        'deadline',
        'status',
        'file',
        'user_file',
        'user_id'
    ];
    // Field yang boleh diisi (mass assignment)
    // Ini penting biar data bisa disimpan dari form

    public function user()
    {
        return $this->belongsTo(User::class);
        // Relasi: 1 order dimiliki oleh 1 user (karyawan)
    }
}