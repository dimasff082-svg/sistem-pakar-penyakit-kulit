<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Enums\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure(Request): (Response) $next
     * @param string ...$roles
     * @return Response
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user === null) {
            return redirect()->guest(route('login'));
        }

        $userRoleValue = $user->role instanceof Role ? $user->role->value : (string) $user->role;

        $allowedRoleValues = array_map(
            static fn (string $r): string => strtoupper(trim($r)),
            $roles
        );

        if (!in_array($userRoleValue, $allowedRoleValues, true)) {
            // If user is ADMIN_PAKAR trying to access user-only diagnosis flow, redirect to admin dashboard
            if ($user->isAdminPakar()) {
                return redirect()->route('admin.dashboard')
                    ->with('warning', 'Halaman diagnosis diperuntukkan bagi akun pengguna (USER). Anda dialihkan ke Dashboard Admin.');
            }

            // Normal unauthorized response for non-admins trying to access admin
            abort(Response::HTTP_FORBIDDEN, 'Akses ditolak: Anda tidak memiliki wewenang untuk membuka halaman ini.');
        }

        return $next($request);
    }
}
