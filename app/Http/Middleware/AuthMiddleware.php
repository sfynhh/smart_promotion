<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $roles = null, $departments = null): Response
    {
        if (!Auth::check()) {
            return redirect('Login');
        }

        $user = Auth::user();

        // Parse roles dan departments ke array
        $rolesArray = $roles ? explode('|', $roles) : [];
        $departmentsArray = $departments ? explode('|', $departments) : [];

        // Cek role
        $roleMatch = empty($rolesArray) || in_array($user->role, $rolesArray);
        // Cek department
        $departmentMatch = empty($departmentsArray) || in_array($user->department, $departmentsArray);

        if (!$roleMatch || !$departmentMatch) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini');
        }


        return $next($request);
    }
}
