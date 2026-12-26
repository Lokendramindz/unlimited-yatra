<?php

namespace App\Models;

use App\Concerns\HasImage;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasImage;

    protected $guarded = [];
    protected $casts = ['is_active' => 'boolean', 'faqs' => 'array'];

    public function getFaqListAttribute(): array
    {
        return array_values(array_filter($this->faqs ?? [], fn ($faq) =>
            is_array($faq) && ! empty($faq['question']) && ! empty($faq['answer'])
        ));
    }
}
