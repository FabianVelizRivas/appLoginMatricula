@extends('layouts.app')

@section('content')
<div class="container d-flex align-items-center justify-content-center" style="min-height: 85vh;">
    <div class="row justify-content-center w-100">
        <div class="col-md-7 col-lg-6 col-xl-5">
            
            <!-- Contenedor Principal con Diseño Chévere -->
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white">
                <div class="card-body p-5">
                    
                    <!-- Encabezado y Bienvenida -->
                    <div class="text-center mb-5">
                        <h2 class="fw-bold text-dark mb-2">Crear Cuenta</h2>
                        <p class="text-secondary small">Únete a nosotros y comienza tu experiencia</p>
                    </div>
                    
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <!-- Campo: Nombre Completo (Estilizado) -->
                        <div class="mb-3">
                            <label for="name" class="form-label small fw-bold text-secondary">Nombre Completo</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted rounded-start-3">
                                    <i class="bi bi-person"></i>
                                </span>
                                <input id="name" type="text" class="form-control form-control-lg rounded-end-3 border-start-0 @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Tu nombre y apellido">
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Campo: Correo Electrónico (Estilizado) -->
                        <div class="mb-3">
                            <label for="email" class="form-label small fw-bold text-secondary">Correo Electrónico</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted rounded-start-3">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input id="email" type="email" class="form-control form-control-lg rounded-end-3 border-start-0 @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nombre@correo.com">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Sección de Contraseña (Mejorada) -->
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="password" class="form-label small fw-bold text-secondary mb-1">Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted rounded-start-3">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input id="password" type="password" class="form-control form-control-lg rounded-end-3 border-start-0 @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="••••••••">
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="password-confirm" class="form-label small fw-bold text-secondary mb-1">Confirmar</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted rounded-start-3">
                                        <i class="bi bi-lock-fill"></i>
                                    </span>
                                    <input id="password-confirm" type="password" class="form-control form-control-lg rounded-end-3 border-start-0" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••">
                                </div>
                            </div>
                        </div>

                        <!-- Botón Principal y Términos -->
                        <div class="mb-4 text-center">
                            <p class="text-secondary small mb-0">Al registrarte, aceptas nuestros <a href="#" class="text-decoration-none">Términos de Servicio</a>.</p>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3 fw-bold mb-3 shadow">
                            Registrarse <i class="bi bi-person-plus ms-1"></i>
                        </button>

                        <!-- Divisor Elegante -->
                        <div class="d-flex align-items-center my-4">
                            <hr class="flex-grow-1 text-muted my-0 opacity-25">
                            <span class="mx-3 text-muted small fw-normal">O regístrate con</span>
                            <hr class="flex-grow-1 text-muted my-0 opacity-25">
                        </div>

                        <!-- Botón de Google Estilizado -->
                        <a href="{{ url('auth/google') }}" class="btn btn-outline-dark btn-lg w-100 rounded-3 text-start d-flex align-items-center justify-content-center bg-white border shadow-sm mb-4" style="font-size: 0.95rem; font-weight: 500; transition: all 0.2s;">
                            <img src="https://fonts.gstatic.com/s/i/productlogos/googleg/v6/web-24dp/logo_googleg_color_24dp.png" alt="Google Logo" class="me-3" style="width: 22px; height: 22px;">
                            Registrarse con Google
                        </a>

                        <!-- Enlace a Login -->
                        <p class="text-center small text-secondary mb-0">
                            ¿Ya tienes cuenta? <a href="{{ route('login') }}" class="fw-bold text-decoration-none text-primary">Inicia sesión</a>
                        </p>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection