<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['couple_id', 'template_id', 'primary_color', 'secondary_color', 'accent_color', 'font_family'])]
class CoupleTheme extends Model
{
    public function couple(): BelongsTo
    {
        return $this->belongsTo(Couple::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }
}
