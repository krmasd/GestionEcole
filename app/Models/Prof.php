<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Prof extends Model
{
    protected $fillable=['nom','prenom','matiere'];

    public function classes ():BelongsToMany
    {
        return $this->belongsToMany(Classe::class)->withPivot('nbHeures');
    }
}
