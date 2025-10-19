<?php
declare(strict_types=1);
/**
 *  JWT helpers
 */

 function base64url_encode(string $data): string { return rtrim(strtr(base64_encode($data), '+/', '-_'), '='); } /** changes data to URL-safe base64 */
function base64url_decode(string $data): string { $r=strlen($data)%4; if($r){$data.=str_repeat('=',4-$r);} return base64_decode(strtr($data,'-_','+/')); } /** changes the base64 back to original */
function jwt_sign(array $payload, string $secret, string $alg="HS256"): string { /** makes and signs token */
  $h=base64url_encode(json_encode(["typ"=>"JWT","alg"=>$alg]));
  $p=base64url_encode(json_encode($payload));
  $s=base64url_encode(hash_hmac("sha256","$h.$p",$secret,true));
  return "$h.$p.$s";
}
/** checks the signiture  */
function jwt_verify(string $token, string $secret): array {
  $parts=explode('.',$token); if(count($parts)!==3) throw new Exception("Invalid token");
  [$h,$p,$s]=$parts;
  $expected=base64url_encode(hash_hmac("sha256","$h.$p",$secret,true));
  if(!hash_equals($expected,$s)) throw new Exception("Bad signature");
  $payload=json_decode(base64url_decode($p),true); if(!$payload) throw new Exception("Bad payload");
  /** checks when token expires */
  if(isset($payload['exp']) && time()>=$payload['exp']) throw new Exception("Expired");
  return $payload;
}
function secretKey(): string { return getenv("JWT_SECRET") ?: "dev-secret-change-me"; } 
function generateTokens(array $account): array {   /** makes the access and  refresh tokens */
  $currentTime=time();
   /** access tokens expires after 1 hour */
  $access=["sub"=>$account["id"],"email"=>$account["email"],"iat"=>$currentTime,"exp"=>$currentTime+3600];
  /** refresh token expires after 14 days */
  $refresh=["sub"=>$account["id"],"type"=>"refresh","iat"=>$currentTime,"exp"=>$currentTime+3600*24*14];
  return ["access_token"=>jwt_sign($access,secretKey()), "refresh_token"=>jwt_sign($refresh,secretKey())];
}
