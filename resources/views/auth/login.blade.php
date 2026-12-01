@extends('layouts.app')

@section('title', 'Iniciar sesión · ' . config('app.name', 'Sistema de Copago'))

@section('content')
    <div class="auth-page">
        <main class="auth-card">
            <img src="{{ asset('img/hospital.png') }}" class="auth-logo" alt="Logo del hospital">
            <p class="auth-eyebrow">Hospital Universitario</p>
            <h1 class="auth-title">Sistema de Copago</h1>
            <p class="auth-subtitle">Ingresá con tu usuario para continuar.</p>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror" required autofocus
                        autocomplete="username">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <input id="password" type="password" name="password"
                        class="form-control @error('password') is-invalid @enderror" required
                        autocomplete="current-password">
                </div>

                <div class="form-check mb-4">
                    <input id="remember" type="checkbox" name="remember" class="form-check-input"
                        @checked(old('remember'))>
                    <label for="remember" class="form-check-label">Recordarme en este equipo</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 auth-submit">
                    <i class="bi bi-box-arrow-in-right"></i> Ingresar
                </button>
            </form>

            @if (\App\Models\User::demoEnabled())
                <section class="auth-demo" aria-labelledby="auth-demo-title">
                    <p class="auth-demo-title" id="auth-demo-title">
                        <i class="bi bi-person-badge"></i> ¿Querés probar el sistema?
                    </p>
                    <p class="auth-demo-text">Usá la cuenta de demostración (no pide verificación en dos pasos):</p>
                    <dl class="auth-demo-credentials">
                        <dt>Email</dt>
                        <dd><code>{{ config('demo.email') }}</code></dd>
                        <dt>Contraseña</dt>
                        <dd><code>{{ config('demo.password') }}</code></dd>
                    </dl>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-outline-primary btn-sm" id="auth-demo-fill"
                            data-email="{{ config('demo.email') }}" data-password="{{ config('demo.password') }}">
                            <i class="bi bi-input-cursor-text"></i> Completar
                        </button>
                        <a href="{{ route('demo.excel-ejemplo') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-file-earmark-excel"></i> Excel de ejemplo
                        </a>
                    </div>
                    <p class="auth-demo-note">
                        La cuenta es compartida: no subas datos reales de pacientes.
                    </p>
                </section>

                <script>
                    document.getElementById('auth-demo-fill').addEventListener('click', function () {
                        document.getElementById('email').value = this.dataset.email;
                        document.getElementById('password').value = this.dataset.password;
                        document.querySelector('.auth-submit').focus();
                    });
                </script>
            @endif

            <p class="auth-help">
                ¿Olvidaste tu contraseña o perdiste el acceso? Pedile a un administrador del sistema que la restablezca.
            </p>
        </main>
    </div>
@endsection
