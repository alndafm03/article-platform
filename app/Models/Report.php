<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @use HasFactory<\Database\Factories\ReportFactory>
 */
class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'article_id',
        'reason',
        'status',
    ];

    const REASONS = [
        'inappropriate_content' => 'محتوى مخالف',
        'abuse' => 'إساءة',
        'misinformation' => 'معلومات مضللة',
        'illegal_content' => 'محتوى غير قانوني',
        'other' => 'أخرى',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function reasonLabel(): string
    {
        return self::REASONS[$this->reason] ?? $this->reason;
    }
}
