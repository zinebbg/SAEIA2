<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conferenciers extends Model
{
    use HasFactory;
    protected $table = 'conferencier';
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'affiliation',
        'poste',
        'abstract',
        'numero_tel',
        'photo',
    ];
    public $timestamps = false;
}
