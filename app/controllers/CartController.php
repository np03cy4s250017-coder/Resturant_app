<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\MenuItem;
use App\Models\Order;

class CartController
{
    private function cart(): array
    {
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        return $_SESSION['cart'];
    }

    private function saveCart(array $cart): void
    {
        $_SESSION['cart'] = $cart;
    }

    private function cartTotals(array $cart): array
    {
        $total = 0.0;
        foreach ($cart as $row) {
            $total += ((float)$row['price']) * ((int)$row['qty']);
        }
        return ['total' => $total];
    }

    public function view(): void
    {
        require_login();
        $cart = $this->cart();
        $totals = $this->cartTotals($cart);

        View::render('customer/cart', [
            'cart' => $cart,
            'total' => $totals['total']
        ]);
    }

    public function add(): void
    {
        require_login();
        if (!is_post()) redirect('index.php');
        csrf_require();

        global $db;

        $id = request_int('item_id');
        $item = MenuItem::find($db, $id);

        if (!$item || (int)$item['is_available'] !== 1) {
            flash_set('global', 'Item is not available.', 'warning');
            redirect('index.php');
        }

        $cart = $this->cart();

        if (isset($cart[$id])) {
            $cart[$id]['qty'] += 1;
        } else {
            $cart[$id] = [
                'id' => (int)$item['id'],
                'name' => (string)$item['name'],
                'price' => (float)$item['price'],
                'qty' => 1,
            ];
        }

        $this->saveCart($cart);
        flash_set('global', 'Added to cart.', 'success');
        redirect('index.php');
    }

    public function update(): void
    {
        require_login();
        if (!is_post()) redirect('index.php?url=cart');
        csrf_require();

        $cart = $this->cart();

        // If user clicked a remove button
        $removeId = isset($_POST['remove_id']) && is_numeric($_POST['remove_id']) ? (int)$_POST['remove_id'] : 0;
        if ($removeId > 0) {
            unset($cart[$removeId]);
            $this->saveCart($cart);
            flash_set('global', 'Item removed.', 'success');
            redirect('index.php?url=cart');
        }

        $qtys = $_POST['qty'] ?? [];
        if (is_array($qtys)) {
            foreach ($qtys as $id => $qty) {
                $id = (int)$id;
                $qty = (int)$qty;
                if (!isset($cart[$id])) continue;

                if ($qty <= 0) {
                    unset($cart[$id]);
                } else {
                    if ($qty > 20) $qty = 20;
                    $cart[$id]['qty'] = $qty;
                }
            }
        }

        $this->saveCart($cart);
        flash_set('global', 'Cart updated.', 'success');
        redirect('index.php?url=cart');
    }

    public function remove(): void
    {
        require_login();
        if (!is_post()) redirect('index.php?url=cart');
        csrf_require();

        $id = request_int('item_id');
        $cart = $this->cart();
        unset($cart[$id]);
        $this->saveCart($cart);

        flash_set('global', 'Item removed.', 'success');
        redirect('index.php?url=cart');
    }

    public function checkout(): void
    {
        require_login();
        if (!is_post()) redirect('index.php?url=cart');
        csrf_require();

        global $db;

        $cart = $this->cart();
        if (empty($cart)) {
            flash_set('global', 'Your cart is empty.', 'warning');
            redirect('index.php');
        }

        // verify items still exist (simple)
        $total = 0.0;
        $validRows = [];
        foreach ($cart as $row) {
            $id = (int)$row['id'];
            $qty = (int)$row['qty'];
            $item = MenuItem::find($db, $id);
            if (!$item || (int)$item['is_available'] !== 1) continue;

            $price = (float)$item['price'];
            $total += $price * $qty;

            $validRows[] = [
                'id' => (int)$item['id'],
                'name' => (string)$item['name'],
                'price' => $price,
                'qty' => $qty,
            ];
        }

        if (empty($validRows)) {
            flash_set('global', 'Items in your cart are not available anymore.', 'warning');
            $_SESSION['cart'] = [];
            redirect('index.php');
        }

        $userId = (int)($_SESSION['user']['id'] ?? 0);
        $orderId = Order::create($db, $userId, $total, 'pending');

        foreach ($validRows as $r) {
            Order::addItem($db, $orderId, $r['id'], $r['name'], $r['price'], $r['qty']);
        }

        $_SESSION['cart'] = [];
        flash_set('global', 'Order placed successfully!', 'success');
        redirect('index.php?url=my-orders');
    }
}
