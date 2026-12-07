<?php
declare(strict_types=1);

final class Csrf
{
    public static function token(): string
    {
        $t = Session::get('_csrf');
        if (!is_string($t) || $t === '') {
            $t = bin2hex(random_bytes(32));
            Session::set('_csrf', $t);
        }
        return $t;
    }

    public static function check(?string $provided): void
    {
        $t = Session::get('_csrf');
        if (!is_string($t) || $t === '' || !is_string($provided) || $provided === '' || !hash_equals($t, $provided)) {
            throw new HttpError('Invalid or missing CSRF token.', 403);
        }
    }
}
