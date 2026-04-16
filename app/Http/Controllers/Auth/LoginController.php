<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login'); // bikin file resources/views/auth/login.blade.php
    }

    public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        // Cek role user
        if (Auth::user()->role === 'admin') {
            return redirect()->intended('admin/dashboard'); // untuk admin
        } else {
            return redirect()->intended('/'); // untuk user biasa
        }
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ]);
}

}
