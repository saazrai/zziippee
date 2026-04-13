<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller as BaseController;
use Inertia\Inertia;
use Inertia\Response;

abstract class InertiaController extends BaseController
{
      /**
         * Share common data with all Inertia views.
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
                    'name' => auth()->name(),
                    'email' => auth()->email(),
               ] : null,
          ];
      }

      /**
         * Redirect back with success message.
         */
    protected function successRedirect(string $message = 'Operation successful', string $redirect = 'back'): \Illuminate\Http\RedirectResponse
      {
          return redirect($redirect)->with('success', $message);
      }

      /**
         * Redirect back with error message.
         */
    protected function errorRedirect(string $message = 'Operation failed', string $redirect = 'back'): \Illuminate\Http\RedirectResponse
      {
          return redirect($redirect)->with('error', $message);
      }

      /**
         * Render Inertia page with common data.
         */
    protected function inertia(string $page, array $data = []): Response
      {
          return Inertia::render($page, array_merge($data, $this->shareCommonData()));
      }
}
