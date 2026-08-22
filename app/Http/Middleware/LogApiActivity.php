<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class LogApiActivity
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $startedAt = microtime(true);

        try {
            $response = $next($request);
        } catch (Throwable $exception) {
            activity('requests')
                ->withProperties($this->requestProperties(
                    $request,
                    $startedAt,
                    $exception instanceof ValidationException ? 422 : 500,
                ))
                ->log('API request failed');

            throw $exception;
        }

        activity('requests')
            ->withProperties($this->requestProperties($request, $startedAt, $response->getStatusCode()))
            ->log('API request completed');

        return $response;
    }

    /**
     * @return array<string, mixed>
     */
    private function requestProperties(Request $request, float $startedAt, int $status): array
    {
        return [
            'method' => $request->method(),
            'path' => $request->path(),
            'status' => $status,
            'duration_ms' => round((microtime(true) - $startedAt) * 1000, 2),
            'ip' => $request->ip(),
            'user_id' => $request->user()?->getAuthIdentifier(),
            'input' => $request->except(['password', 'password_confirmation', '_token']),
        ];
    }
}
