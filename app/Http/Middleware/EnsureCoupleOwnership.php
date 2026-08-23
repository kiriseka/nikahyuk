<?php

namespace App\Http\Middleware;

use App\Models\Couple;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCoupleOwnership
{
    /**
     * Handle an incoming request, ensuring the authenticated couple user owns the slug in the URL.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $couple = $request->route('couple');

        // Resolve string slug to model if not already bound
        if (is_string($couple)) {
            $couple = Couple::where('slug', $couple)->firstOrFail();
        }

        if (! $couple instanceof Couple || $couple->user_id !== $request->user()->id) {
            abort(403, 'You do not own this invitation.');
        }

        // Share the resolved couple for downstream use
        $request->merge(['resolvedCouple' => $couple]);

        return $next($request);
    }
}
