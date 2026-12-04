<?php

namespace App\Http\Middleware;

use App\Models\ClassAccess;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureClassIsApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $classAccessId = $request->session()->get('class_access_id');
        $classAccess = $classAccessId ? ClassAccess::find($classAccessId) : null;

        if (! $classAccess || $classAccess->status !== 'approved') {
            $request->session()->forget('class_access_id');

            return redirect()->route('classes.login');
        }

        return $next($request);
    }
}
