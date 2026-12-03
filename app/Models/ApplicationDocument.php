<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class ApplicationDocument extends Model
{
    public const TYPES = [
        'birth_certificate' => 'PSA Birth',
        'report_card' => 'Form 138 / Report Card',
        'good_moral' => 'Certificate of Good Moral Certificate',
        'id_picture' => '2x2 ID Picture',

    ];

    public $timestamps = false;

    protected $fillable = [
        'type',
        'original_name',
        'path',
        'mime_type',
        'size',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function label(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function getSizeInKBAttribute(): string
    {
        return round($this->size / 1024, 2) . ' KB';
    }
        public function sizeForHumans(): string
    {
        return $this->size >= 1048576
            ? round($this->size / 1048576, 2) . ' MB'
            : round($this->size / 1024, 2) . ' KB';
    }
}

