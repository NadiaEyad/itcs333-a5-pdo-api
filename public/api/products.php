<?php
declare(strict_types=1);

/**
 * ITCS333 A5 starter — implement the products CRUD API per README contract.
 * Use db() from src/db.php and PREPARED STATEMENTS for all queries.
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../../src/db.php';

$pdo = db();
$method = $_SERVER['REQUEST_METHOD'];

//GET
if($method == 'GET'){
    if(isset($_GET['id'])){
        $id = $_GET['id'];

        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);

        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if($product){
            echo json_encode($product);
        }
        else{
            http_response_code(404);
            echo json_encode(['error' => 'not_found']);
        }
    }
    else{
        $stmt = $pdo->prepare("SELECT * FROM products ORDER BY id");
        $stmt->execute();

        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($products);
    }

    exit;
}


//POST
if($method == 'POST'){
    $data = json_decode(file_get_contents('php://input'), true);

    if(!is_array($data)){
        $data = [];
    }

    $name = $data['name'] ?? '';
    if(is_string($name)){
        $name = trim($name);
    }
    else{
        $name = '';
    }

    $price = $data['price'] ?? null;
    $stock = $data['stock'] ?? 0;

    $fields = [];

    if($name == '' || strlen($name) > 100){
        $fields['name'] = 'Name must be 1-100 characters';
    }

    if(!is_numeric($price) || $price < 0){
        $fields['price'] = 'Price must be greater then or equal 0';
    }

    if(filter_var($stock, FILTER_VALIDATE_INT) === false || $stock < 0){
        $fields['stock'] = 'Stock must be an integer greater than or equal to 0';
    }

    if(!empty($fields)){
        http_response_code(422);
        echo json_encode(['error' => 'validation', 'fields' => $fields]);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO products (name, price, stock) VALUES (?, ?, ?)");
    $stmt->execute([$name, $price, $stock]);

    $id = $pdo->lastInsertId();

    http_response_code(201);
    echo json_encode([
        'id' => $id,
        'name' => $name,
        'price' => $price,
        'stock' => $stock
    ]);
    exit;
}


//PUT
if($method == 'PUT'){
    if(!isset($_GET['id'])){
        http_response_code(404);
        echo json_encode(['error' => 'not_found']);
        exit;
    }

    $id = $_GET['id'];

    $data = json_decode(file_get_contents('php://input'), true);

    if(!is_array($data)){
        $data = [];
    }

    $name = $data['name'] ?? '';
    if(is_string($name)){
        $name = trim($name);
    }
    else{
        $name = '';
    }

    $price = $data['price'] ?? null;
    $stock = $data['stock'] ?? 0;

    $fields = [];

    if($name == '' || strlen($name) > 100){
        $fields['name'] = 'Name must be 1-100 characters';
    }

    if(!is_numeric($price) || $price < 0){
        $fields['price'] = 'Price must be greater then or equal 0';
    }

    if(filter_var($stock, FILTER_VALIDATE_INT) === false || $stock < 0){
        $fields['stock'] = 'Stock must be an integer greater than or equal to 0';
    }

    if(!empty($fields)){
        http_response_code(422);
        echo json_encode(['error' => 'validation', 'fields' => $fields]);
        exit;
    }

    $stmt = $pdo->prepare("SELECT id FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$product){
        http_response_code(404);
        echo json_encode(['error' => 'not_found']);
        exit;
    }

    $stmt = $pdo->prepare("UPDATE products SET name = ?, price = ?, stock = ? WHERE id = ?");
    $stmt->execute([$name, $price, $stock, $id]);

    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    http_response_code(200);
    echo json_encode($product);
    exit;
}


//DELETE
if($method == 'DELETE'){
    if(!isset($_GET['id'])){
        http_response_code(404);
        echo json_encode(['error' => 'not_found']);
        exit;
    }

    $id = $_GET['id'];

    $stmt = $pdo->prepare("SELECT id FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$product){
        http_response_code(404);
        echo json_encode(['error' => 'not_found']);
        exit;
    }

    $stmt =$pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);

    http_response_code(200);
    echo json_encode(['deleted' => true]);
    exit;
}

http_response_code(501);
echo json_encode(['error' => 'not implemented']);
?>