<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Classe extends Model
{
    public function eleves():HasMany
    {
        return $this->HasMany(Eleve::class);
    }

    public function profs():BelongsToMany
    {
        return $this->belongsToMany(Prof::class)->withPivot('nbHeures');
    }
}
