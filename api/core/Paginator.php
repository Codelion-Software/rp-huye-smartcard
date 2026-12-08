<?php
declare(strict_types=1);

/** Builds LIMIT/OFFSET + meta from page/perPage request params. */
final class Paginator
{
    public static function params(Request $req): array
    {
        $page = max(1, (int)($req->query('page', '1') ?? 1));
        $perPage = (int)($req->query('perPage', '20') ?? 20);
        $perPage = min(100, max(1, $perPage));
<<<<<<< HEAD
        $offset = ($page - 1) * $perPage;
        // Returns indexed so callers can use [$page, $perPage, $offset] = Paginator::params($req)
        return [$page, $perPage, $offset];
=======
        return ['page' => $page, 'perPage' => $perPage, 'offset' => ($page - 1) * $perPage];
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
    }

    public static function meta(int $page, int $perPage, int $total): array
    {
        return [
            'page' => $page,
            'perPage' => $perPage,
            'total' => $total,
            'totalPages' => (int)ceil(max(1, $total) / $perPage),
        ];
    }

    /** Whitelist sort helper: returns `col` or fallback, and ASC/DESC. */
    public static function sort(Request $req, array $allowed, string $fallback): array
    {
        $s = $req->query('sort', $fallback);
        $col = $s && in_array($s, $allowed, true) ? $s : $fallback;
        $order = strtoupper($req->query('order', 'desc') ?? 'desc') === 'asc' ? 'ASC' : 'DESC';
        return [$col, $order];
    }
}
