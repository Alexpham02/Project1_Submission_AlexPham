<?php
declare(strict_types=1);
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth.php';
/**  controller for authentication */
class AuthController {
  /** handles the users login*/
  public function login(array $data): void {
    /** email and password from request */
    $email = (string)($data['email'] ?? '');
    $password = (string)($data['password'] ?? '');
    /** checks the required feilds */
    if (!$email || !$password) { http_response_code(422); echo json_encode(["error"=>"email and password required"]); return; }
    /** looks for user by email*/
    $row = runQuery("SELECT id, email, pass_hash FROM users WHERE email = ?", [$email])->fetch();
    if (!$row) { http_response_code(401); echo json_encode(["error"=>"bad credentials"]); return; }
    /** checks password */
    $ok = password_verify($password, $row['pass_hash']);
    if (!$ok) { http_response_code(401); echo json_encode(["error"=>"bad credentials"]); return; }
    /** makes and returns access and refresh tokens */
    echo json_encode(generateTokens(["id"=>$row["id"], "email"=>$row["email"]]));
  }

  public function refresh(): void {
    $hdr = $_SERVER['HTTP_AUTHORIZATION'] ?? "";
    if (!$hdr || stripos($hdr, "Bearer ") !== 0) { http_response_code(401); echo json_encode(["error"=>"Missing refresh token"]); return; }
    $token = trim(substr($hdr, 7));
    try {
      $claims = jwt_verify($token, secretKey());
      if (($claims['type'] ?? '') !== 'refresh') { http_response_code(401); echo json_encode(["error"=>"not a refresh token"]); return; }
      /** gets users from data base */
      $uid = (int)$claims['sub'];
      $row = runQuery("SELECT id,email FROM users WHERE id=?", [$uid])->fetch();
      if (!$row) { http_response_code(401); echo json_encode(["error"=>"user no longer exists"]); return; }
      /** makes and returns new token*/
      echo json_encode(generateTokens(["id"=>$row["id"], "email"=>$row["email"]]));
    } catch (Throwable $e) {
      http_response_code(401); echo json_encode(["error"=>"invalid refresh","detail"=>$e->getMessage()]);
    }
  }
}
