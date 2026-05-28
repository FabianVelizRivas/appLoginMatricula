@extends('layouts.app')

@section('content')
<div class="container d-flex align-items-center justify-content-center" style="min-height: 80vh;">
    <div class="row justify-content-center w-100">
        <div class="col-md-6 col-lg-5 col-xl-4">
            
            <!-- Contenedor Principal con Diseño Chévere -->
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white">
                <div class="card-body p-5">
                    
                    <!-- Encabezado y Bienvenida -->
                    <div class="text-center mb-5">
                        <h2 class="fw-bold text-dark mb-2">¡Bienvenido!</h2>
                        <p class="text-secondary small">Ingresa tus credenciales para continuar</p>
                    </div>
                    
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Campo: Correo Electrónico (Estilizado) -->
                        <div class="mb-3">
                            <label for="email" class="form-label small fw-bold text-secondary">Correo Electrónico</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted rounded-start-3" id="email-icon">
                                    <i class="bi bi-envelope"></i> <!-- Requiere Bootstrap Icons -->
                                </span>
                                <input id="email" type="email" class="form-control form-control-lg rounded-end-3 border-start-0 @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="nombre@correo.com" aria-describedby="email-icon">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Campo: Contraseña (Estilizado con enlace de olvido) -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="password" class="form-label small fw-bold text-secondary mb-0">Contraseña</label>
                                @if (Route::has('password.request'))
                                    <a class="btn btn-link p-0 small text-decoration-none text-primary fw-medium" href="{{ route('password.request') }}">
                                        ¿La olvidaste?
                                    </a>
                                @endif
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted rounded-start-3" id="password-icon">
                                    <i class="bi bi-lock"></i> <!-- Requiere Bootstrap Icons -->
                                </span>
                                <input id="password" type="password" class="form-control form-control-lg rounded-end-3 border-start-0 @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="••••••••" aria-describedby="password-icon">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Recordarme y Botón Principal -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small text-secondary" for="remember">
                                    Recordar sesión
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3 fw-bold mb-3 shadow">
                            Iniciar Sesión <i class="bi bi-box-arrow-in-right ms-1"></i>
                        </button>

                        <!-- Divisor Elegante -->
                        <div class="d-flex align-items-center my-4">
                            <hr class="flex-grow-1 text-muted my-0 opacity-25">
                            <span class="mx-3 text-muted small fw-normal">O continúa con</span>
                            <hr class="flex-grow-1 text-muted my-0 opacity-25">
                        </div>

                        <!-- Botón de Google Estilizado -->
                        <a href="{{ url('auth/google') }}" class="btn btn-outline-dark btn-lg w-100 rounded-3 text-start d-flex align-items-center justify-content-center bg-white border shadow-sm mb-4" style="font-size: 0.95rem; font-weight: 500; transition: all 0.2s;">
                            <img src="https://fonts.gstatic.com/s/i/productlogos/googleg/v6/web-24dp/logo_googleg_color_24dp.png" alt="Google Logo" class="me-3" style="width: 22px; height: 22px;">
                            Ingresar con Google
                        </a>

                        <!-- Enlace a Registro -->
                        <p class="text-center small text-secondary mb-0">
                            ¿Aún no tienes cuenta? <a href="{{ route('register') }}" class="fw-bold text-decoration-none text-primary">Créala aquí</a>
                        </p>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection