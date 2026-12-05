<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationDocument extends Model
{

    public const TYPES = [
        'birth_certificate' => 'PSA Birth Certificate',
        'report_card'       => 'Form 138 / Report Card',
        'good_moral'        => 'Certificate of Good Moral Character',
        'id_photo'          => '2x2 ID Picture',
    ];

    protected $fillable = ['type', 'original_name', 'path', 'mime_type', 'size'];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function label(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function sizeForHumans(): string
    {
        return number_format($this->size / 1024, 1) . ' KB';
    }
}
