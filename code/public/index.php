<?php
declare(strict_types=1);
/** headers for API*/
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Authorization, Content-Type");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') { http_response_code(204); exit; }
/** loads the dependencies */
require_once __DIR__ . '/../src/middleware.php';
require_once __DIR__ . '/../src/controllers/AuthController.php';
require_once __DIR__ . '/../src/controllers/UsersController.php';
require_once __DIR__ . '/../src/controllers/BooksController.php';
/** request path and method */
$path   = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
/** reads Json from the request body*/
function read_json(){ $raw=file_get_contents('php://input'); $d=$raw?json_decode($raw,true):[]; return is_array($d)?$d:[]; }

if ($path === '/auth/login'   && $method === 'POST') { (new AuthController())->login(read_json()); exit; }
if ($path === '/auth/refresh' && $method === 'POST') { (new AuthController())->refresh();         exit; }
if ($path === '/me') { $u=requireAuth(); (new UsersController())->me($u); exit; } /** user info */

if ($path === '/books' && $method === 'GET')  { $u=requireAuth(); (new BooksController())->index($u); exit; }
if ($path === '/books' && $method === 'POST') { $u=requireAuth(); (new BooksController())->create($u, read_json()); exit; }

if (preg_match('#^/books/(\d+)$#', $path, $m)) {
  $id=(int)$m[1]; $u=requireAuth();
  if ($method === 'GET')    { (new BooksController())->show($u,$id); exit; }
  if ($method === 'PUT')    { (new BooksController())->update($u,$id, read_json()); exit; }
  if ($method === 'DELETE') { (new BooksController())->destroy($u,$id); exit; }
}

if ($path === '/books/search'   && $method === 'GET') { $u=requireAuth(); $q=$_GET['q'] ?? ''; (new BooksController())->search($u,(string)$q); exit; }
if ($path === '/books/borrowed' && $method === 'GET') { $u=requireAuth(); (new BooksController())->borrowed($u); exit; }

http_response_code(404);
echo json_encode(["error"=>"Not found","path"=>$path,"method"=>$method]);
