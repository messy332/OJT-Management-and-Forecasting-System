<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Register route middleware aliases
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'hte-admin' => \App\Http\Middleware\HteAdminMiddleware::class,
            'hte-or-admin' => \App\Http\Middleware\HteOrAdminMiddleware::class,
            'supervisor' => \App\Http\Middleware\SupervisorMiddleware::class,
            'coordinator' => \App\Http\Middleware\CoordinatorMiddleware::class,
            'supervisor-or-admin' => \App\Http\Middleware\SupervisorOrAdminMiddleware::class,
            'coordinator-or-admin' => \App\Http\Middleware\CoordinatorOrAdminMiddleware::class,
            'student' => \App\Http\Middleware\StudentMiddleware::class,
            'student-manager' => \App\Http\Middleware\StudentManagerMiddleware::class,
            'prevent-back-history' => \App\Http\Middleware\PreventBackHistory::class,
            'check-password-change' => \App\Http\Middleware\CheckPasswordChange::class,
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (ValidationException $exception, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please check the information you entered.',
                    'errors' => $exception->errors(),
                ], 422);
            }

            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->withErrors($exception->errors(), $exception->errorBag)
                ->with('warning', 'Please check the highlighted fields.');
        });

        $exceptions->render(function (AuthenticationException $exception, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your session has expired. Please sign in again.',
                ], 401);
            }

            return redirect()->guest(route('login'))
                ->with('warning', 'Your session has expired. Please sign in again.');
        });

        $exceptions->render(function (AuthorizationException $exception, Request $request) {
            report($exception);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not authorized to perform this action.',
                ], 403);
            }

            return redirect()->back()
                ->with('error', 'You are not authorized to perform this action.');
        });

        $exceptions->render(function (TokenMismatchException $exception, Request $request) {
            report($exception);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'This page has expired. Refresh and try again.',
                ], 419);
            }

            return redirect()->back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->with('warning', 'This page has expired. Refresh and try again.');
        });

        $exceptions->render(function (QueryException|PDOException $exception, Request $request) {
            report($exception);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'We encountered a problem processing your request. Please try again later.',
                ], 500);
            }

            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->with('error', 'We encountered a problem processing your request. Please try again later.');
        });

        $exceptions->render(function (NotFoundHttpException $exception, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'The requested resource was not found.',
                ], 404);
            }

            return response()->view('errors.student-not-found', [], 404);
        });

        $exceptions->render(function (HttpExceptionInterface $exception, Request $request) {
            report($exception);
            $status = $exception->getStatusCode();

            if ($status === 403) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'You are not authorized to perform this action.',
                    ], 403);
                }

                return response()->view('errors.403', [], 403);
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $status === 404
                        ? 'The requested resource was not found.'
                        : 'Your request could not be completed.',
                ], $status);
            }

            return back()
                ->with('error', 'Your request could not be completed.');
        });

        $exceptions->render(function (Throwable $exception, Request $request) {
            report($exception);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong. Please try again later.',
                ], 500);
            }

            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->with('error', 'Something went wrong. Please try again later.');
        });
    })->create();
