<?php

namespace App\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class ApiExceptionHandler
{
    public static function render(Throwable $e, Request $request)
    {
        return match (true) {

            $e instanceof ValidationException =>
                response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors' => $e->errors(),
                ], Response::HTTP_UNPROCESSABLE_ENTITY),

            $e instanceof AuthenticationException =>
                response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated.',
                ], Response::HTTP_UNAUTHORIZED),

            $e instanceof AuthorizationException =>
                response()->json([
                    'success' => false,
                    'message' => 'Forbidden.',
                ], Response::HTTP_FORBIDDEN),

            $e instanceof ModelNotFoundException =>
                response()->json([
                    'success' => false,
                    'message' => 'Resource not found.',
                ], Response::HTTP_NOT_FOUND),

            $e instanceof NotFoundHttpException && $e->getPrevious() instanceof ModelNotFoundException =>
                response()->json([
                    'success' => false,
                    'message' => 'Resource not found.',
                ], 404),

            default =>
                response()->json([
                    'success' => false,
                    'message' => config('app.debug')
                        ? $e->getMessage()
                        : 'Internal Server Error.',
                ], Response::HTTP_INTERNAL_SERVER_ERROR),
        };
    }
}