<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(Request $request, Closure $next, $permission): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        
        // Super admin has all permissions
        if ($user->role === 'super_admin') {
            return $next($request);
        }

        // Check permission based on role (can be enhanced later)
        $rolePermissions = $this->getRolePermissions($user->role);
        
        if (!in_array($permission, $rolePermissions)) {
            abort(403, 'You do not have permission to access this resource.');
        }

        return $next($request);
    }

    private function getRolePermissions($role): array
    {
        // Define permissions for each role (will be moved to database later)
        $permissions = [
            'admin' => ['view_users', 'edit_users'],
            'loomperson' => ['view_production', 'manage_loom'],
            'warpperson' => ['view_warp', 'manage_warp'],
            'accountant' => ['view_reports', 'manage_finance'],
        ];

        return $permissions[$role] ?? [];
    }
}