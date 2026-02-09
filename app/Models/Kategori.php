<?php

namespace App\Models;

use App\Models\Aspirasi;
use Illuminate\Database\Eloquent\Model;

class kategori extends Model
{
    protected $table = 'kategori';
    protected $guarded = ['id'];

    public function Aspirasi(): HansMany
    {
        return $this->hansMany(Aspirasi::class);
    }
}
