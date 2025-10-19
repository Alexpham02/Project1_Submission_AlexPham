<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/db.php';
/** returns the database connection */
function database(): PDO { return getDb(); }
/** excutes query with data */
function query(string $sql, array $params = []): PDOStatement { return runQuery($sql, $params); }
