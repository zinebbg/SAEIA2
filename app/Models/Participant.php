<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    protected $table = 'participant'; // Optional if the table name follows Laravel conventions

    protected $fillable = [
        'nom',
        'prenom',
        'organisation',
        'titre_emploi',
        'email',
        'numero_tel',
        'type_pass',
        'photo_de_virement',
    ];
    public $timestamps = false;
}
