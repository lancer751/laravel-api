<?php

use App\Http\Middleware\LogApiActivity;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->appendToGroup('api', [LogApiActivity::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (ValidationException $exception, Request $request) {
            if (! $request->is('api/*') && ! $request->expectsJson()) {
                return null;
            }

            $errors = $exception->errors();
            $failedRules = $exception->validator->failed();
            $isRequiredRule = static fn (array $rules): bool => collect(array_keys($rules))
                ->contains(fn (string $rule): bool => strtolower($rule) === 'required');
            $requiredFields = array_keys(array_filter(
                $failedRules,
                $isRequiredRule,
            ));
            $formattedErrors = collect($errors)->mapWithKeys(function (array $messages, string $field) use ($failedRules, $isRequiredRule): array {
                if (! $isRequiredRule($failedRules[$field] ?? [])) {
                    return [$field => $messages];
                }

                $fieldLabel = Str::lower(Str::headline($field));

                return [$field => ["El campo {$fieldLabel} es requerido"]];
            })->all();
            $requiredFieldNames = array_map(
                fn (string $field): string => "'{$field}'",
                $requiredFields,
            );
            $requiredFieldsMessage = match (count($requiredFieldNames)) {
                1 => "El campo {$requiredFieldNames[0]} es obligatorio",
                default => 'Los campos '.implode(', ', $requiredFieldNames).' son obligatorios',
            };

            return response()->json([
                'success' => false,
                'message' => count($requiredFields) > 0
                    ? $requiredFieldsMessage
                    : 'La solicitud contiene errores de validación',
                'errors' => $formattedErrors,
            ], 422);
        });
    })->create();
