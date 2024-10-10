<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sponsor extends Model
{
    use HasFactory;

    protected $table = 'sponsor'; // Optional if the table name follows Laravel conventions

    // Define the fillable attributes
    protected $fillable = [
        'nom',
        'prenom',
        'entreprise',
        'titre_emploi',
        'email',
        'numero_tel',
        'type_sponsoring',
        'photo_de_virement',
    ];

    public $timestamps = false;

}
