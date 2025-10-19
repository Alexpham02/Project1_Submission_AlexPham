<?php
declare(strict_types=1);
/**
 * connects to MySQL database with PDO
 */
function getDb(): PDO {  

  static $db = null;/** keeps the same connection open */

  if ($db) return $db; /** if there already a connection returns the same connection */
  /** connections details */
  $host = getenv("DB_HOST") ?: "127.0.0.1";
  $port = getenv("DB_PORT") ?: "3306";
  $name = getenv("DB_NAME") ?: "project1";
  $user = getenv("DB_USER") ?: "root";
  $pass = getenv("DB_PASS") ?: "";
  /** makes connections */
  $dsn = "mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4";
  $db = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, /** errors */
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, /** returns rows as  arrays */
  ]);
  return $db; /** returns connection */
}
function runQuery(string $query, array $bindings=[]): PDOStatement {
  $queryResult = getDb()->prepare($query); /** preares query good for cybersecurity prevents SQL injections  */
  $queryResult->execute($bindings); /** runs query with the given data */
  return $queryResult; /** returns result */
}
