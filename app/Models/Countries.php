<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Countries extends Model
{
    use HasFactory;
    protected $table = 'countries';
    protected $primaryKey = 'id';

    // You can make all fields mass-assignable or list what you’ll use
    protected $fillable = [
        'name',
        'iso3',
        'iso2',
        'phonecode',
        'capital',
        'currency',
        'currency_name',
        'currency_symbol',
        'region',
        'subregion',
        'latitude',
        'longitude',
        'flag',
        'wikiDataId'
    ];

    public function cities()
    {
        return $this->hasMany(Cities::class, 'country_id', 'id');
    }
}
