<?php
declare(strict_types=1);  /**strict type checking */
require_once __DIR__ . '/auth.php';
/**  checks if the user has a valid Bearer token */
function requireAuth(): array {
  header("Content-Type: application/json"); /** sets to Json format */
  $header = $_SERVER['HTTP_AUTHORIZATION'] ?? "";
  if (!$header || stripos($header, "Bearer ") !== 0) {
    http_response_code(401); echo json_encode(["error"=>"Missing Bearer token"]); exit;
  }
  $jwt = trim(substr($header, 7));
  /** checks jwt using the secret key */
  try { return jwt_verify($jwt, secretKey()); }
  catch (Throwable $e) { http_response_code(401); echo json_encode(["error"=>"Invalid token","detail"=>$e->getMessage()]); exit; }
}
