<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prijava extends Model
{
    protected $table = 'prijava';
    protected $fillable = ['user_id', 'cas_id'];

    public function korisnik()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function cas()
    {
        return $this->belongsTo(Cas::class);
    }
}