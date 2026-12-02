<?php
declare(strict_types=1);

/**
 * Database layer — a shared PDO connection with transparent retries.
 *
 * The retry logic keeps the site working through transient connection
 * drops (for example when PHP runs behind a network proxy). On a normal
 * MySQL host the retries simply never trigger.
 */

if (!function_exists('app_config')) {
    function app_config(): array
    {
        static $config = null;
        if ($config === null) {
            $config = require dirname(__DIR__) . '/config/config.php';
        }
        return $config;
    }
}

if (!function_exists('db')) {
    function db(): PDO
    {
        if (!empty($GLOBALS['__softrings_db_pdo']) && $GLOBALS['__softrings_db_pdo'] instanceof PDO) {
            return $GLOBALS['__softrings_db_pdo'];
        }

        $cfg = app_config()['db'];
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $cfg['host'],
            $cfg['port'],
            $cfg['name'],
            $cfg['charset']
        );

        $lastError = null;
        for ($attempt = 0; $attempt < 5; $attempt++) {
            try {
                $pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true,
                ]);
                // Verify the connection is actually usable before caching it.
                $pdo->query('SELECT 1');
                $GLOBALS['__softrings_db_pdo'] = $pdo;
                return $pdo;
            } catch (Throwable $e) {
                $lastError = $e;
            }
        }

        if (!headers_sent()) {
            http_response_code(500);
        }
        $debug = app_config()['app']['debug'] ?? false;
        die('Database connection failed. ' . ($debug && $lastError ? $lastError->getMessage() : 'Please check the database configuration.'));
    }
}

if (!function_exists('db_reset')) {
    /** Discard the cached connection so the next db() call reconnects. */
    function db_reset(): void
    {
        $GLOBALS['__softrings_db_pdo'] = null;
    }
}

/**
 * Run a parameterised query and return the executed statement.
 * Retries on transient connection errors.
 */

if (!function_exists('db_is_retryable')) {
    /**
     * True only for transport-level failures (dropped connection, garbled
     * result-set header) where reconnecting and re-running is safe.
     */
    function db_is_retryable(Throwable $e): bool
    {
        if (!$e instanceof PDOException) {
            // The false-return guard raises a plain RuntimeException.
            return $e instanceof RuntimeException;
        }
        $message = $e->getMessage();
        foreach ([
            'server has gone away',
            'Lost connection',
            'Error reading result set',
            'RSET_HEADER',
            'no connection to the server',
            'MySQL server has gone away',
            'Cannot execute queries while other unbuffered',
        ] as $needle) {
            if (stripos($message, $needle) !== false) {
                return true;
            }
        }
        // 2006/2013 = server gone away / lost connection during query.
        $code = (int) ($e->errorInfo[1] ?? 0);
        if (in_array($code, [2006, 2013, 2014], true)) {
            return true;
        }
        $sqlState = (string) ($e->getCode());
        return str_starts_with($sqlState, '08');
    }
}

if (!function_exists('db_query')) {
    function db_query(string $sql, array $params = []): PDOStatement
    {
        $attempts = 0;
        while (true) {
            // Transient transports (shared hosts, proxies, WASM runtimes) can
            // emit warnings while still delivering the statement; treat them as
            // retry signals rather than letting them print into the page.
            set_error_handler(static function (): bool { return true; });
            try {
                $stmt = db()->prepare($sql);
                $ok = $stmt->execute($params);
                if ($ok === false) {
                    // Some drivers report failure by returning false (with a
                    // warning) instead of throwing. Treat it as retryable.
                    throw new RuntimeException('Query execution failed');
                }
                restore_error_handler();
                return $stmt;
            } catch (Throwable $e) {
                restore_error_handler();
                // Never retry a statement the server rejected on its merits:
                // a second INSERT would duplicate the row, a bad value would
                // just fail again. Only connection/result-set corruption is
                // worth a fresh reconnect.
                if (!db_is_retryable($e)) {
                    throw $e;
                }
                $attempts++;
                if ($attempts >= 10) {
                    throw $e;
                }
                db_reset();
            }
        }
    }
}


if (!function_exists('db_insert_unique')) {
    /**
     * Insert a row that carries a unique reference code.
     *
     * Some MySQL transports acknowledge an INSERT late or garble the OK packet;
     * a naive retry then duplicates the row. This helper re-checks the unique
     * reference after a transport failure and only reports failure when the row
     * genuinely is not there, which makes the write idempotent.
     *
     * @return bool true when the row exists (inserted now or already present)
     */
    function db_insert_unique(string $table, string $column, string $reference, string $sql, array $params): bool
    {
        try {
            db_exec($sql, $params);
            return true;
        } catch (Throwable $e) {
            $duplicate = $e instanceof PDOException && (int) ($e->errorInfo[1] ?? 0) === 1062;
            if (!$duplicate && !db_is_retryable($e)) {
                throw $e;
            }
            db_reset();
            $exists = db_one(
                "SELECT id FROM {$table} WHERE {$column} = :ref LIMIT 1",
                [':ref' => $reference]
            );
            if ($exists) {
                return true;
            }
            if ($duplicate) {
                return false; // a real reference clash — the caller can retry
            }
            throw $e;
        }
    }
}

/**
 * Run a write query (INSERT/UPDATE/DELETE/DDL) and return affected rows.
 */
if (!function_exists('db_exec')) {
    function db_exec(string $sql, array $params = []): int
    {
        return db_query($sql, $params)->rowCount();
    }
}

/** Convenience: fetch all rows for a query. */
if (!function_exists('db_all')) {
    function db_all(string $sql, array $params = []): array
    {
        return db_query($sql, $params)->fetchAll();
    }
}

/** Convenience: fetch a single value. */
if (!function_exists('db_one')) {
    function db_one(string $sql, array $params = []): mixed
    {
        return db_query($sql, $params)->fetchColumn();
    }
}
