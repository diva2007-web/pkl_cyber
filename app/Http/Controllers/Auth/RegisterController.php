<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // tampilkan form register
    public function showRegistrationForm()
    {
        return view('auth.register'); // bikin file resources/views/auth/register.blade.php
    }

    // proses register
    public function register(Request $request)
    {
        // validasi input
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // buat user baru
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            // default role user
            'role'     => 'user',
        ]);

        // langsung login user
        Auth::login($user);

        // redirect sesuai role
        if ($user->role === 'admin') {
            return redirect()->intended('admin/dashboard');
        } else {
            return redirect()->intended('/');
        }
    }
}
