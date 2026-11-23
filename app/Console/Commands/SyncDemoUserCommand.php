<?php

namespace App\Console\Commands;

use App\Console\Commands\Concerns\FindsUsers;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class SyncDemoUserCommand extends Command
{
    use FindsUsers;

    protected $signature = 'user:demo';

    protected $description = 'Crea o actualiza la cuenta de demostración a partir de DEMO_USER_EMAIL y DEMO_USER_PASSWORD';

    public function handle(): int
    {
        if (! User::demoEnabled()) {
            $this->error('La cuenta demo no está configurada: definí DEMO_USER_EMAIL y DEMO_USER_PASSWORD.');

            return self::FAILURE;
        }

        $validator = Validator::make(['email' => config('demo.email')], [
            'email' => ['required', 'email', 'max:255'],
        ]);

        if ($validator->fails()) {
            $this->error('DEMO_USER_EMAIL no es un email válido.');

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => config('demo.email')]);
        $creado = ! $user->exists;

        // Siempre sin MFA, con la contraseña publicada y sin sesiones
        // "recordadas" de una clave anterior.
        $user->forceFill([
            'name' => config('demo.name'),
            'password' => config('demo.password'),
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
            'remember_token' => null,
        ])->save();

        if (! $creado) {
            $this->logoutEverywhere($user);
        }

        $this->info(($creado ? 'Cuenta demo creada: ' : 'Cuenta demo actualizada: ').$user->email);
        $this->line('Sus credenciales se muestran en la pantalla de login. Para darla de baja: user:delete y borrar las variables DEMO_USER_*.');

        return self::SUCCESS;
    }
}
