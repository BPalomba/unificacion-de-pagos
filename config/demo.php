<?php

return [

    /*
    |--------------------------------------------------------------------
    | Cuenta de demostración
    |--------------------------------------------------------------------
    | Cuenta compartida para que cualquiera pueda probar el sistema: sus
    | credenciales se muestran en la pantalla de login, no usa MFA (y no
    | se le puede activar) y muestra un aviso de que es compartida.
    |
    | Está habilitada solo si las dos variables tienen valor. Después de
    | configurarlas hay que crear el usuario con `php artisan user:demo`.
    | En la instancia real del hospital se dejan vacías.
    */
    'email' => mb_strtolower(trim((string) env('DEMO_USER_EMAIL', ''))),

    'password' => (string) env('DEMO_USER_PASSWORD', ''),

    'name' => 'Usuario demo',

];
