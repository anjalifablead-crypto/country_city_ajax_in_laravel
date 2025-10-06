<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cities extends Model
{
    use HasFactory;
      protected $table = 'cities';
    protected $primaryKey = 'id';

    protected $fillable = [
        'name', 'state_id', 'country_id', 'country_code', 
        'latitude', 'longitude', 'flag', 'wikiDataId'
    ];

    public function country()
    {
        return $this->belongsTo(Countries::class, 'country_id', 'id');
    }
}
