<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    |*/

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Redirige al usuario a la página de autenticación de Google.
     */
    public function redirectToGoogle()
    {
        return Socialite::driver("google")->redirect();
    }

    /**
     * Obtiene la información del usuario desde Google y procesa el inicio de sesión.
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver("google")->user();
            
            // Busca si ya existe un usuario con ese correo electrónico
            $user = User::where('email', $googleUser->getEmail())->first();
            
            if ($user) {
                // Si el usuario existe, le iniciamos sesión automáticamente
                Auth::login($user);
            } else {
                // Si no existe, lo creamos con una contraseña segura y aleatoria
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'password' => bcrypt(Str::random(16)), 
                ]);
                
                Auth::login($user);
            }
            
            // Redirigir al home después de un login exitoso
            return redirect($this->redirectTo);

        } catch (\Exception $e) {
            // Si hay un error (por ejemplo, canceló el login), regresa al login con un mensaje
            return redirect('/login')->with('error', 'No se pudo iniciar sesión con Google.');
        }
    }

    /**
     * Método existente modificado para actualizar el User-Agent en la sesión.
     */
    public function authenticated(Request $request, $user)
    {
        $device = $request->header("User-Agent");

        // En lugar de usar Eloquent, hacemos un update directo con DB
        DB::table('sessions')
            ->where('user_id', $user->id)
            ->update(['user_agent' => $device]);
    }
}
