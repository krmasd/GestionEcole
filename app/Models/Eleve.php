<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Eleve extends Model
{
    protected $fillable =[
        'nom',
        'prenom',
        'dateNaiss',
        'email',
        'image',
        'classe_id',
    ];
public function classe():BelongsTo
{
    return $this->belongsTo(Classe::class);
}
}
