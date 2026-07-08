# Laramailer

Package de Laravel para crear, administrar y utilizar plantillas de email con variables personalizables.

## Instalación

### Dentro de este monorepo (desarrollo)

Ya está instalado vía path repository. No se requiere ninguna acción adicional.

### En otro proyecto

1. Agrega el repositorio VCS apuntando a este repo en el `composer.json` del proyecto consumidor:

    ```json
    {
        "repositories": [
            {
                "type": "vcs",
                "url": "https://github.com/emilianorm67/Laramailer"
            }
        ]
    }
    ```

2. Requiere el paquete:

    ```bash
    composer require emilianorm67/laramailer
    ```

Si el paquete se publica en [Packagist](https://packagist.org), el paso 1 no es necesario.

## Uso

El paquete registra automáticamente sus migraciones. Ejecuta:

```bash
php artisan migrate
```

Esto crea las tablas `mail_templates` y `mail_template_variables`.

### Modelos

```php
use Laramailer\Models\MailTemplate;
use Laramailer\Models\MailTemplateVariable;

$template = MailTemplate::create([
    'name' => 'welcome-email',
    'description' => 'Se envía cuando un usuario se registra.',
]);

$template->variables()->create([
    'name' => 'user_name',
    'description' => 'Nombre del usuario registrado.',
]);
```

## Testing

```bash
php artisan test --filter=MailTemplateTest
```

## Licencia

MIT.
