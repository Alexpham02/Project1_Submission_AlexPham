<?php
declare(strict_types=1);
/** sets the Json response header */
header("Content-Type: application/json");
/** error */
http_response_code(501);
echo json_encode(["error"=>"Not implemented in minimal scope"]);
