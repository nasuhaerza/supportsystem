<?php

namespace App\Concerns;

trait HasToastNotifications
{
    protected function toast(string $message, string $variant = 'success'): void
    {
        // flux() helper is only available when Flux is loaded (HTTP context).
        // In test/CLI context we fall back to session flash.
        if (function_exists('flux')) {
            flux()->toast($message, variant: $variant === 'danger' ? 'danger' : null);
        } else {
            session()->flash('toast', ['message' => $message, 'variant' => $variant]);
        }
    }
}
