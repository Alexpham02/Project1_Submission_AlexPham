<?php
declare(strict_types=1);
require_once __DIR__ . '/../db.php';
/** controller for books */
class BooksController {
  /** list all books*/
  public function index(array $authUser): void {
    $entries = runQuery("SELECT * FROM books ORDER BY id DESC")->fetchAll();
    echo json_encode($entries);
  }
  /** get book by ID */
  public function show(array $authUser, int $id): void {
    $entry = runQuery("SELECT * FROM books WHERE id = ?", [$id])->fetch();
    if (!$entry) { http_response_code(404); echo json_encode(["error"=>"not found"]); return; }
    echo json_encode($entry);
  }
  /** create a new book */
  public function create(array $authUser, array $body): void {
    /** gets info for book */
    $title = trim((string)($body['title'] ?? ''));
    $author = trim((string)($body['author'] ?? ''));
    $category = trim((string)($body['category'] ?? ''));
    $price = (float)($body['price'] ?? 0);
    if (!$title || !$author || !$category) { http_response_code(422); echo json_encode(["error"=>"title, author, category required"]); return; }
    runQuery("INSERT INTO books (title,author,category,price) VALUES (?,?,?,?)", [$title,$author,$category,$price]);
    $id = (int)getDb()->lastInsertId();
    $this->show($authUser, $id);
  }
  /** update info for book*/
  public function update(array $authUser, int $id, array $body): void {
    $updates = []; $values = [];
    foreach (['title','author','category','price'] as $k) {
      if (array_key_exists($k, $body)) { $updates[] = "$k = ?"; $values[] = $body[$k]; }
    }
    if (!$updates) { http_response_code(422); echo json_encode(["error"=>"no fields to update"]); return; }
    $values[] = $id;
    runQuery("UPDATE books SET " . implode(',', $updates) . " WHERE id = ?", $values);
    $this->show($authUser, $id);
  }
  /** deletes the book */
  public function destroy(array $authUser, int $id): void {
    runQuery("DELETE FROM books WHERE id = ?", [$id]);
    echo json_encode(["deleted"=>true,"id"=>$id]);
  } 
  /** searches for books by the authors name or its title*/
  public function search(array $authUser, string $q): void {
    $keyword = '%' . $q . '%';
    $entries = runQuery("SELECT * FROM books WHERE title LIKE ? OR author LIKE ? ORDER BY id DESC", [$keyword,$keyword])->fetchAll();
    echo json_encode($entries);
  }
  /** gets the books the user borrowed */
  public function borrowed(array $authUser): void {
    $uid = (int)($authUser['sub'] ?? 0);
    $entries = runQuery("SELECT b.* FROM borrows br JOIN books b ON br.book_id=b.id WHERE br.user_id = ? ORDER BY br.borrowed_at DESC", [$uid])->fetchAll();
    echo json_encode($entries);
  }
}
