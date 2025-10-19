<?php
declare(strict_types=1);
/** handles book endpoints*/
header("Content-Type: application/json");
require_once __DIR__ . '/../src/middleware.php';
require_once __DIR__ . '/../src/controllers/BooksController.php';
/**helper to read Json in request body */
function injson(){ $r=file_get_contents('php://input'); $d=$r?json_decode($r,true):[]; return is_array($d)?$d:[]; }
/** gets the rewuest method and requires authentication*/
$method   = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$authUser = requireAuth();
/**  creates the book controller instance */
$ctrl = new BooksController();
/** route search books*/
if ($method==='GET' && isset($_GET['q']))    { $ctrl->search($authUser,(string)$_GET['q']); exit; }
/** route user borrowed books*/
if ($method==='GET' && isset($_GET['mine'])) { $ctrl->borrowed($authUser); exit; }
/** route list all books*/
if ($method==='GET' && !isset($_GET['id']))  { $ctrl->index($authUser); exit; }
/**  route make new books*/
if ($method==='POST')                        { $ctrl->create($authUser,injson()); exit; }

if (isset($_GET['id'])) {
  $id=(int)$_GET['id'];
  if ($method==='GET')    { $ctrl->show($authUser,$id); exit; }
  if ($method==='PUT')    { $ctrl->update($authUser,$id,injson()); exit; }
  if ($method==='DELETE') { $ctrl->destroy($authUser,$id); exit; }
}
http_response_code(404); echo json_encode(['error'=>'Not found']);
