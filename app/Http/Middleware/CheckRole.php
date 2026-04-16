<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|array  $roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $roles)
    {
        if (! Auth::check()) {
            // User belum login
            return redirect('/login');
        }

        $user  = Auth::user();
        $roles = is_array($roles) ? $roles : explode('|', $roles);

        if (! in_array($user->role, $roles)) {
            // Jika role tidak sesuai
            abort(403, 'hanya admin yang bisa akses.');
        }

        return $next($request);
    }
}
