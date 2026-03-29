<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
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
        $this->reportable(function (Throwable $e): void {
            //
        });
    }

    public function render($request, Throwable $e)
    {
        // EXAMPLE #1: A specific check for QueryException
        if ($e instanceof \Illuminate\Database\QueryException) {
            // For instance, MySQL duplicate key error code = 1062
            if ($e->errorInfo[1] === 1062) {
                // Pass a custom message (or any data) to the view
                return response()->view('errors.custom-duplicate', [
                    'errorMessage' => 'A record with this information already exists!',
                ], 409);
            }

            // Some other database error
            return response()->view('generic.oops', [
                'errorMessage' => 'An unexpected database error occurred.',
            ], 500);
        }

        // EXAMPLE #2: Another custom check, e.g., for your own custom exceptions
        if ($e instanceof NotFoundHttpException) {
            // Pass a message or any data you need
            return response()->view('generic.oops', [
                'errorMessage' => $e->getMessage(),
                'someValue'   => 'You can pass anything else here',
            ], 400);
        }

        // EXAMPLE #3: A fallback for all "other" exceptions
        // This will catch everything not specifically handled above
        return response()->view('generic.oops', [
            'errorMessage' => 'An unexpected error occurred.',
            'exception'    => $e,  // if you want to pass the entire exception
        ], 500);

        // OR, if you still want Laravel's default error pages/logging for unhandled exceptions:
        // return parent::render($request, $e);

    }
}
