<?php
declare(strict_types=1);
/** controller for user endpoints */
class UsersController {
  /** returns users information from token */
  public function me(array $authUser): void {
    echo json_encode([
      "id"    => $authUser['sub'] ?? null,   /** users id */
      "email" => $authUser['email'] ?? null,   /** users email*/
      "iat"   => $authUser['iat'] ?? null,     /** token timestamp*/
      "exp"   => $authUser['exp'] ?? null,   /** token experiation timestamp */
    ]);
  }
}
