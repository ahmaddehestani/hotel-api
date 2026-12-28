<?php

namespace App\Exceptions;

use App\Support\ApiMessages;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        $this->shouldRenderJsonWhen(static fn (Request $request, Throwable $e): bool =>
            $request->is('api/*') || $request->expectsJson()
        );

        $this->renderable(function (Throwable $exception, Request $request): ?JsonResponse {
            if (! $request->is('api/*')) {
                return null;
            }

            $statusCode = match (true) {
                $exception instanceof ValidationException => $exception->status,
                $exception instanceof HttpResponseException => $exception->getResponse()->getStatusCode(),
                $exception instanceof AuthenticationException => 401,
                $exception instanceof AuthorizationException => $exception->hasStatus() ? $exception->status() : 403,
                $exception instanceof HttpExceptionInterface => $exception->getStatusCode(),
                default => 500,
            };

            $payload = ['message' => ApiMessages::error($statusCode)];

            if ($exception instanceof ValidationException) {
                $payload['errors'] = ApiMessages::validation($exception->errors());
            }

            $headers = $exception instanceof HttpExceptionInterface ? $exception->getHeaders() : [];
            if ($exception instanceof HttpResponseException) {
                $response = $exception->getResponse();
                foreach (['Allow', 'Retry-After', 'WWW-Authenticate', 'X-RateLimit-Limit', 'X-RateLimit-Remaining'] as $name) {
                    if ($response->headers->has($name)) {
                        $headers[$name] = $response->headers->get($name);
                    }
                }
            }

            return response()->json($payload, $statusCode, $headers);
        });
    }

}
