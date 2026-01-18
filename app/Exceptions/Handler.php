<?php
namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Throwable;
use App\Helpers\ApiResponse;

class Handler extends ExceptionHandler
{
    protected function invalidJson($request, ValidationException $exception)
{
    return response()->json([
        'status' => false,
        'message' => $exception->getMessage(),
        'errors' => $exception->errors(),
    ], $exception->status);
}

    public function register(): void
    {
        //
    }
    public function render($request, Throwable $e)
{
    if ($request->expectsJson()) {
        return ApiResponse::error(
            $e->getMessage(),
            method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500
        );
    }

    return parent::render($request, $e);
}
}
