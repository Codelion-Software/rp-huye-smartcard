<?php
declare(strict_types=1);

/* PDO singleton. Every consumer uses Db::pdo(). */

final class Db
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $host = Env::get('DB_HOST', '127.0.0.1');
            $port = Env::get('DB_PORT', '3306');
            $name = Env::get('DB_NAME', 'rp_huye_smartcard');
            $user = Env::get('DB_USER', 'root');
            $pass = Env::get('DB_PASS', '');
            self::$pdo = new PDO(
                "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",
                $user,
                $pass,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
<<<<<<< HEAD
            /* match the schema collation everywhere (fixes 1267 illegal mix) */
            self::$pdo->exec("SET time_zone = '+02:00'");
            self::$pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
=======
            self::$pdo->exec("SET time_zone = '+02:00'");
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
        }
        return self::$pdo;
    }

    /** Prepared query helper: Db::q('SELECT ... WHERE x=?', [..])->fetchAll() */
    public static function q(string $sql, array $params = []): PDOStatement
    {
        $st = self::pdo()->prepare($sql);
        $st->execute($params);
        return $st;
    }

    public static function one(string $sql, array $params = []): ?array
    {
        $r = self::q($sql, $params)->fetch();
        return $r === false ? null : $r;
    }

    public static function all(string $sql, array $params = []): array
    {
        return self::q($sql, $params)->fetchAll();
    }

    public static function val(string $sql, array $params = []): mixed
    {
        $r = self::q($sql, $params)->fetchColumn();
        return $r === false ? null : $r;
    }

    public static function begin(): void { self::pdo()->beginTransaction(); }
    public static function commit(): void { self::pdo()->commit(); }
    public static function rollback(): void
    {
        if (self::pdo()->inTransaction()) self::pdo()->rollBack();
    }

<<<<<<< HEAD
    /** Run a callable inside a transaction. Nesting-safe via SAVEPOINTs. */
    public static function tx(callable $fn): mixed
    {
        $pdo = self::pdo();
        if ($pdo->inTransaction()) {
            /* nested call: savepoint instead of a second BEGIN */
            $sp = 'sp_' . bin2hex(random_bytes(4));
            $pdo->exec("SAVEPOINT {$sp}");
            try {
                $out = $fn();
                $pdo->exec("RELEASE SAVEPOINT {$sp}");
                return $out;
            } catch (Throwable $e) {
                try { $pdo->exec("ROLLBACK TO SAVEPOINT {$sp}"); $pdo->exec("RELEASE SAVEPOINT {$sp}"); } catch (Throwable) {}
                throw $e;
            }
        }
        $pdo->beginTransaction();
        try {
            $out = $fn();
            $pdo->commit();
            return $out;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
=======
    /** Run a callable inside a transaction. */
    public static function tx(callable $fn): mixed
    {
        self::begin();
        try {
            $out = $fn();
            self::commit();
            return $out;
        } catch (Throwable $e) {
            self::rollback();
>>>>>>> aa4faf9cb982a5b9ecfcd7f0818800b6cbe7ac95
            throw $e;
        }
    }
}
