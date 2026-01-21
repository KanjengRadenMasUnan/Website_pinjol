<?php

// app/Http/Middleware/AdminAuthenticated.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthenticated
{
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        // Cek apakah Admin sudah login menggunakan guard 'admin'
        if (Auth::guard('admin')->check()) {
            return $next($request);
        }

        // Jika belum, arahkan ke halaman login admin
        return redirect()->route('admin.login');
    }
}
