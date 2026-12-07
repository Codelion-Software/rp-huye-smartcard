<?php
declare(strict_types=1);

/* All route guards in one place. Deny by default. */

final class Guards
{
    public static function auth(): void
    {
        if (!Auth::check()) {
            Response::unauthorized();
        }
    }

    public static function admin(): void
    {
        self::auth();
        if (!Auth::isAdmin()) {
            Response::forbidden('Administrator access required.');
        }
    }

    public static function role(string ...$roles): void
    {
        self::auth();
        if (!in_array(Auth::role(), $roles, true)) {
            Response::forbidden('Your role cannot perform this action.');
        }
    }

    public static function permission(string $code): void
    {
        self::auth();
        if (!Auth::can($code)) {
            Response::forbidden("Missing permission: {$code}.");
        }
    }

    public static function student(): void
    {
        self::auth();
        if (!Auth::isStudent()) {
            Response::forbidden('Student access required.');
        }
    }

    /** CSRF on all state-changing requests. */
    public static function csrf(Request $req): void
    {
        $m = $req->method();
        if (in_array($m, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            Csrf::check($req->header('X-CSRF-Token') ?? ($req->body()['_token'] ?? null));
        }
    }

    /** Admin + dept scope filter (returns student.department_id condition value). */
    public static function deptScope(): ?int
    {
        return Auth::deptScope();
    }
}
