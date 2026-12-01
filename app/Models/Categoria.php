<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    // La migración crea la tabla en singular ("categoria")
    protected $table = 'categoria';
    protected $fillable = [
        'nombre',];
    public function peticiones(){
        return $this->hasMany('App\Models\Peticione');
    }

}
