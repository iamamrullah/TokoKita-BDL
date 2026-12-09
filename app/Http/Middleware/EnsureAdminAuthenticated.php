<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        $adminId = $request->session()->get('admin_id');

        // Memeriksa apakah admin sudah login
        $adminValid = $adminId !== null
            && DB::table('admin_users')
                ->where('id_admin', $adminId)
                ->exists();

        if (!$adminValid) {
            $request->session()->forget([
                'admin_id',
                'admin_name',
                'admin_email',
            ]);

            return redirect()
                ->route('admin.login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        return $next($request);
    }
}
