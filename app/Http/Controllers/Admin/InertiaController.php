<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller as BaseController;
use Inertia\Inertia;
use Inertia\Response;

abstract class InertiaController extends BaseController
{
    use AuthorizesRequests;

    /**
     * Share common data with all Inertia views.
     *
     * @return array<string, mixed>
     */
    protected function shareCommonData(): array
    {
        return [
            'flash' => [
                'success' => session('success'),
                'error' => session('error'),
                'warning' => session('warning'),
                'info' => session('info'),
            ],
            'user' => auth()->check() ? [
                'id' => auth()->id(),
                'name' => auth()->user()?->name,
                'email' => auth()->user()?->email,
            ] : null,
        ];
    }

    /**
     * Redirect back with success message.
     */
    protected function successRedirect(string $message = 'Operation successful', string $redirect = 'back'): RedirectResponse
    {
        return redirect($redirect)->with('success', $message);
    }

    /**
     * Redirect back with error message.
     */
    protected function errorRedirect(string $message = 'Operation failed', string $redirect = 'back'): RedirectResponse
    {
        return redirect($redirect)->with('error', $message);
    }

    /**
     * Render Inertia page with common data.
     *
     * @param  array<string, mixed>  $data
     */
    protected function inertia(string $page, array $data = []): Response
    {
        return Inertia::render($page, array_merge($data, $this->shareCommonData()));
    }
}
