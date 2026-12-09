<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\VerifyCodeRequest;
use App\Mail\TwoFactorCodeMail;
use App\Models\LoginCode;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

/**
 * Controla el inicio de sesión y el envío del código de verificación en dos pasos.
 */

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    // Paso 1: correo y contraseña
    public function store(LoginRequest $request): RedirectResponse
    {
        $user = User::where('email', $request->validated('email'))->first();

        if (! $user) {
            Log::warning('Login fallido: usuario no encontrado', ['email' => $request->validated('email')]);
            return back()->withErrors(['email' => 'Credenciales incorrectas.'])->onlyInput('email');
        }

        if (! Hash::check($request->validated('password'), $user->password)) {
            Log::warning('Login fallido: contraseña incorrecta', ['user_id' => $user->id]);
            return back()->withErrors(['email' => 'Credenciales incorrectas.'])->onlyInput('email');
        }

        // Todavía no hay sesión de usuario: solo guardamos quién intenta entrar
        $request->session()->put('2fa:user_id', $user->id);
        $this->sendCode($user);

        return redirect()->route('two-factor.show');
    }

    public function showCode(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('2fa:user_id')) {
            return redirect()->route('login');
        }

        return view('auth.two-factor');
    }

    // Paso 2: código de verificación
    public function verify(VerifyCodeRequest $request): RedirectResponse
    {
        $userId = $request->session()->get('2fa:user_id');

        if (! $userId) {
            return redirect()->route('login');
        }

        $loginCode = LoginCode::where('user_id', $userId)->latest()->first();

        if (! $loginCode) {
            Log::warning('Login fallido: token inválido (no existe código)', ['user_id' => $userId]);
            return back()->withErrors(['code' => 'Código inválido.']);
        }

        if ($loginCode->isExpired()) {
            Log::warning('Login fallido: token expirado', ['user_id' => $userId]);
            $loginCode->delete();
            return back()->withErrors(['code' => 'El código expiró. Solicita uno nuevo.']);
        }

        if (! Hash::check($request->validated('code'), $loginCode->code)) {
            Log::warning('Login fallido: token inválido (código incorrecto)', ['user_id' => $userId]);
            return back()->withErrors(['code' => 'Código inválido.']);
        }

        $loginCode->delete();
        $request->session()->forget('2fa:user_id');
        $request->session()->regenerate();

        Auth::login(User::findOrFail($userId));
        Log::info('Login correcto (2FA completo)', ['user_id' => $userId]);

        return redirect('/');
    }

    public function resend(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('2fa:user_id');

        if (! $userId) {
            return redirect()->route('login');
        }

        $this->sendCode(User::findOrFail($userId));

        return back()->with('status', 'Enviamos un nuevo código a tu correo.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function sendCode(User $user): void
    {
        // Solo un código activo a la vez
        LoginCode::where('user_id', $user->id)->delete();

        $code = (string) random_int(100000, 999999);

        LoginCode::create([
            'user_id' => $user->id,
            'code' => Hash::make($code),
            'expires_at' => now()->addMinutes(5),
        ]);

        Mail::to($user->email)->send(new TwoFactorCodeMail($code, $user->name));
    }
}
