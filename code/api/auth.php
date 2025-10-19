<?php
declare(strict_types=1);
/** authentication endpoints */
header("Content-Type: application/json");
require_once __DIR__ . '/../src/controllers/AuthController.php';
/** helper to read Json from request body */
function injson(){ $r=file_get_contents('php://input'); $d=$r?json_decode($r,true):[]; return is_array($d)?$d:[]; }
/** gets method and action */
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $_GET['action'] ?? '';
/** makes the auth controler instance */
$ctrl = new AuthController();
if ($method==='POST' && $action==='')        { $ctrl->login(injson());   exit; }
if ($method==='POST' && $action==='refresh') { $ctrl->refresh();         exit; }
/** error message */
http_response_code(404); echo json_encode(['error'=>'Not found']);
