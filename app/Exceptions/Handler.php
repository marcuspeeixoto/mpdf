<?php

namespace App\Exceptions;

use Illuminate\Validation\ValidationException;
use App\Domain\Patrimonial\Licitacao\Exceptions\LicitarDigitalException;
use Exception;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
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
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            if (app()->bound('honeybadger')) {
                app(\Honeybadger\Contracts\Reporter::class)->notify($e, app('request'));
            }
        });
    }

    public function render($request, Throwable $exception)
    {
        if ($exception instanceof LicitarDigitalException) {
            return response()->json([
                'status'  => $exception->getStatus(),
                'message' => $exception->getMessage(),
                'errors'  => $exception->getErrors()
            ], 422);
        }

        if ($exception instanceof ValidationException) {
            return response()->json([
                'message' => $exception->getMessage(),
                'errors'  => $exception->errors(),
            ], 422);
        }

        if ($exception instanceof Exception) {
            return response()->json([
                'message' => $exception->getMessage(),
                'errors'  => true
            ], 422);
        }

        return parent::render($request, $exception);
    }
}
