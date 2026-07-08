<?php

namespace Laramailer\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Laramailer\Database\Factories\MailTemplateFactory;

/**
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'description'])]
class MailTemplate extends Model
{
    /** @use HasFactory<MailTemplateFactory> */
    use HasFactory;

    /**
     * @return HasMany<MailTemplateVariable, $this>
     */
    public function variables(): HasMany
    {
        return $this->hasMany(MailTemplateVariable::class);
    }

    /**
     * @return Factory<MailTemplate>
     */
    protected static function newFactory(): Factory
    {
        return MailTemplateFactory::new();
    }
}
