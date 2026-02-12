<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

include 'config.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = $_GET['action'] ?? 'get';
$response = [];

switch ($action) {
    case 'add':
        $id = (int)($_POST['id'] ?? 0);
        $name = htmlspecialchars($_POST['name'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);
        
        if ($id && $name && $price > 0) {
            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['quantity'] += $quantity;
            } else {
                $_SESSION['cart'][$id] = [
                    'id' => $id,
                    'name' => $name,
                    'price' => $price,
                    'quantity' => $quantity
                ];
            }
            $response['success'] = true;
            $response['message'] = "$name ajouté au panier";
            $response['cartCount'] = count($_SESSION['cart']);
        } else {
            $response['success'] = false;
            $response['message'] = 'Données invalides';
        }
        break;

    case 'update':
        $id = (int)($_POST['id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 0);
        
        if ($id && isset($_SESSION['cart'][$id])) {
            if ($quantity > 0) {
                $_SESSION['cart'][$id]['quantity'] = $quantity;
                $response['success'] = true;
                $response['message'] = 'Quantité mise à jour';
            } else {
                unset($_SESSION['cart'][$id]);
                $response['success'] = true;
                $response['message'] = 'Produit retiré';
            }
            $response['cartCount'] = count($_SESSION['cart']);
        } else {
            $response['success'] = false;
            $response['message'] = 'Produit non trouvé';
        }
        break;

    case 'remove':
        $id = (int)($_POST['id'] ?? 0);
        
        if ($id && isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
            $response['success'] = true;
            $response['message'] = 'Produit retiré du panier';
            $response['cartCount'] = count($_SESSION['cart']);
        } else {
            $response['success'] = false;
            $response['message'] = 'Produit non trouvé';
        }
        break;

    case 'clear':
        $_SESSION['cart'] = [];
        $response['success'] = true;
        $response['message'] = 'Panier vidé';
        $response['cartCount'] = 0;
        break;

    case 'get':
    default:
        $cartData = [];
        $total = 0;
        
        foreach ($_SESSION['cart'] as $item) {
            $subtotal = $item['price'] * $item['quantity'];
            $cartData[] = [
                'id' => $item['id'],
                'name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'subtotal' => $subtotal
            ];
            $total += $subtotal;
        }
        
        $response['success'] = true;
        $response['items'] = $cartData;
        $response['total'] = $total;
        $response['cartCount'] = count($_SESSION['cart']);
        break;
}

echo json_encode($response);
?>
