<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class DashboardPreventNotFoundMiddleware
{
    /**
     * Redirect missing GET requests under /dashboard to statistics or login.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $response = $next($request);
        } catch (ModelNotFoundException $exception) {
            if ($this->shouldRedirect($request)) {
                return $this->redirectToTarget($request);
            }

            throw $exception;
        } catch (HttpExceptionInterface $exception) {
            if ($exception->getStatusCode() === Response::HTTP_NOT_FOUND && $this->shouldRedirect($request)) {
                return $this->redirectToTarget($request);
            }

            throw $exception;
        }

        if ($response->getStatusCode() === Response::HTTP_NOT_FOUND && $this->shouldRedirect($request)) {
            return $this->redirectToTarget($request);
        }

        return $response;
    }

    protected function shouldRedirect(Request $request): bool
    {
        return $request->isMethod('GET')
            && $request->is('dashboard', 'dashboard/*')
            && ! $request->routeIs('guest-book-statistics-index');
    }

    protected function redirectToTarget(Request $request): Response
    {
        if ($request->user() === null) {
            return redirect()->route('login');
        }

        return redirect()->route('guest-book-statistics-index');
    }
}
