<?php

namespace Laramailer\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Laramailer\Models\MailTemplate;
use Laramailer\Models\MailTemplateVariable;

/**
 * @extends Factory<MailTemplateVariable>
 */
class MailTemplateVariableFactory extends Factory
{
    protected $model = MailTemplateVariable::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'mail_template_id' => MailTemplate::factory(),
            'name' => fake()->unique()->word(),
            'description' => fake()->sentence(),
        ];
    }
}
