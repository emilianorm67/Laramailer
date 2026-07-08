<?php

namespace Laramailer\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Laramailer\Database\Factories\MailTemplateVariableFactory;

/**
 * @property int $id
 * @property int $mail_template_id
 * @property string $name
 * @property string|null $description
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['mail_template_id', 'name', 'description'])]
class MailTemplateVariable extends Model
{
    /** @use HasFactory<MailTemplateVariableFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<MailTemplate, $this>
     */
    public function mailTemplate(): BelongsTo
    {
        return $this->belongsTo(MailTemplate::class);
    }

    /**
     * @return Factory<MailTemplateVariable>
     */
    protected static function newFactory(): Factory
    {
        return MailTemplateVariableFactory::new();
    }
}
