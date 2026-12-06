<?php

namespace App\Exceptions;

use App\Services\DatabaseErrorLogService;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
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
        $this->reportable(function (QueryException $e) {
            DatabaseErrorLogService::logQueryException($e);
        });

        $this->reportable(function (Throwable $e) {
            // Default Monolog reporting tetap berjalan untuk seluruh exception aplikasi
        });
    }
}
