# Wajib diedit manual: config/auth.php

Buka `config/auth.php` di project Laravel kamu, ubah bagian `guards` dan `providers`
jadi seperti ini (tambahkan guard `api` dengan driver `jwt`):

```php
'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],

    'api' => [
        'driver' => 'jwt',
        'provider' => 'users',
    ],
],
```

Bagian `providers` biarkan default (model `App\Models\User`).
