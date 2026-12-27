<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'wali' => \App\Http\Middleware\WaliKelasMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (TokenMismatchException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Sesi berakhir, silakan muat ulang halaman.'], 419);
            }
            return redirect()->back()->withInput($request->except('password'))->with('error', 'Halaman sempat kedaluwarsa, silakan coba masuk kembali.');
        });
        $exceptions->render(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() === 419) {
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => 'Sesi berakhir, silakan muat ulang halaman.'], 419);
                }
                return redirect()->route('login')->with('error', 'Halaman sempat kedaluwarsa, silakan coba masuk kembali.');
            }
        });
    })->create();
