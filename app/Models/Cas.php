<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cas extends Model
{
    protected $table = 'cas';
    protected $fillable = ['naziv', 'instruktor', 'datum_vrijeme', 'max_mjesta', 'cijena'];

    public function prijave()
    {
        return $this->hasMany(Prijava::class);
    }
}