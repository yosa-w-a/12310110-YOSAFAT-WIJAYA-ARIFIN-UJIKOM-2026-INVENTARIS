<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lending extends Model
{
    protected $fillable = ['name', 'ket', 'loan_date', 'return_date', 'edited_by'];

    protected function casts(): array
    {
        return [
            'loan_date' => 'datetime',
            'return_date' => 'datetime',
        ];
    }


    // Relasi Many-to-Many ke tabel Items (melewati tabel pivot lending_items)
    public function items()
    {
        return $this->belongsToMany(Item::class, 'lending_items')->withPivot('total_borrowed');
    }

    // Relasi ke tabel Users untuk mengetahui siapa yang mengedit/mencatat
    public function editor()
    {
        return $this->belongsTo(User::class, 'edited_by');
    }
}