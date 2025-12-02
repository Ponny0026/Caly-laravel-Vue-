<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * Gli URI che dovrebbero essere esclusi dalla verifica CSRF.
     *
     * @var array<int, string>
     */
    protected $except = [
        'legacy/*',
        'legacy/*/*',
        'legacy/*/*/*',
        '/legacy/configuration/get-list-shop-configurated',
    ];
}
