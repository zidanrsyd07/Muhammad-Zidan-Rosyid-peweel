<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $fillable = ['nama', 'nim', 'kelas_id'];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    // ➕ Tambahin ini biar bisa dipanggil di controller
    public function getUser()
    {
        return $this->with('kelas')->get();
    }
}
