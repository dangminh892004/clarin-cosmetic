<?php

namespace Src\DAO;

use Src\Entity\Payment;

require_once dirname(__DIR__) . "/Utils/functions.php";
require_once dirname(__DIR__) . "/Entity/OrderProduct.php";
require_once dirname(__DIR__) . "/Entity/Payment.php";
require_once dirname(__DIR__) . "/Utils/ErrorHandler.php";

use mysqli_sql_exception;
use Src\Entity\OrderProduct;
use Src\Utils\ErrorHandler;

class OrderDAO
{
    private $connection;
    private $prepared_statement = null;
    private $result_set = null;

    public function __construct($database)
    {
        $this->connection = $database;
    }

    public function getAll()
    {
        $list = [];
        $sql = <<<SQL
            SELECT o.id,
                u.name AS user_name,
                o.total,
                o.status,
                o.create_at,
                o.shipping_address
            FROM orders o
            JOIN users u ON o.user_id = u.id
            ORDER BY o.create_at DESC
        SQL;

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            $num = $this->result_set->num_rows;

            if ($num > 0) {
                while ($result = mysqli_fetch_array($this->result_set, MYSQLI_ASSOC)) {
                    $order = [
                        'id' => $result['id'],
                        'userName' => $result['user_name'],
                        'total' => floatval($result['total']),
                        'status' => $result['status'],
                        'orderedDate' => $result['create_at'],
                        'payment' => [],
                        'shippingAddress' => $result['shipping_address']
                    ];

                    $products = $this->getOrderProducts($result['id']);
                    $products = json_decode($products, true);

                    $order['products'] = array_map(fn($product) => [
                        'id' => $product['id'],
                        'name' => $product['name'],
                        'price' => floatval($product['price']),
                        'quantity' => $product['quantity']
                    ], $products);

                    $paymentMethods = $this->getOrderPaymentMethods($result['id']);
                    $paymentMethods = json_decode($paymentMethods, true);

                    $order['payment'] = array_map(fn($payment) => [
                        'paymentMethod' => $payment['paymentMethod'],
                        'paymentStatus' => $payment['paymentStatus'],
                        'paidAt' => $payment['paidAt']
                    ], $paymentMethods);

                    array_push($list, $order);
                }
                return setUnescapedAndPrettyJsonFlags($list);
            } else {
                http_response_code(404);
                return setUnescapedAndPrettyJsonFlags([
                    "code" => 404,
                    "message" => "No order found."
                ]);
            }
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function getById($order_id)
    {
        $sql = <<<SQL
            SELECT o.id,
                u.name AS user_name,
                o.total,
                o.status,
                o.create_at,
                o.shipping_address
            FROM orders o
            JOIN users u ON o.user_id = u.id
            WHERE o.id = ?
        SQL;

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param("i", $order_id);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            if ($this->result_set->num_rows > 0) {
                $result = mysqli_fetch_array($this->result_set, MYSQLI_ASSOC);

                $order = [
                    'id' => $result['id'],
                    'userName' => $result['user_name'],
                    'total' => $result['total'],
                    'status' => $result['status'],
                    'orderedDate' => $result['create_at'],
                    'payment' => [],
                    'shippingAddress' => $result['shipping_address']
                ];

                $products = $this->getOrderProducts($order_id);
                $products = json_decode($products, true);

                $order['products'] = array_map(function ($product) {
                    return [
                        'id' => $product['id'],
                        'name' => $product['name'],
                        'price' => floatval($product['price']),
                        'quantity' => $product['quantity']
                    ];
                }, $products);

                $paymentMethods = $this->getOrderPaymentMethods($order_id);
                $paymentMethods = json_decode($paymentMethods, true);

                $order['payment'] = array_map(fn($payment) => [
                    'paymentMethod' => $payment['paymentMethod'],
                    'paymentStatus' => $payment['paymentStatus'],
                    'paidAt' => $payment['paidAt']
                ], $paymentMethods);

                return setUnescapedAndPrettyJsonFlags($order);
            } else {
                http_response_code(404);
                return setUnescapedAndPrettyJsonFlags([
                    "code" => 404,
                    "message" => "Order not found."
                ]);
            }
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function getOrderPaymentMethods($order_id)
    {
        $list = [];
        $sql = <<<SQL
            SELECT p.payment_method,
                p.payment_status,
                p.paid_at
            FROM orders o
            JOIN users u ON o.user_id = u.id
            JOIN payments p ON o.id = p.order_id
            WHERE o.id = ?
        SQL;

        try {
            $database = new DatabaseConnector();
            $connection = $database->get_connection();

            $prepared_statement = mysqli_prepare($connection, $sql);
            $prepared_statement->bind_param("i", $order_id);
            $prepared_statement->execute();

            $result_set = $prepared_statement->get_result();

            if ($result_set->num_rows > 0) {
                while ($result = mysqli_fetch_array($result_set, MYSQLI_ASSOC)) {
                    $payment = [
                        'paymentMethod' => $result['payment_method'],
                        'paymentStatus' => $result['payment_status'],
                        'paidAt' => $result['paid_at']
                    ];
                    array_push($list, $payment);
                }
                return setUnescapedAndPrettyJsonFlags($list);
            } else {
                return setUnescapedAndPrettyJsonFlags([]);
            }
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function getOrderProducts($order_id)
    {
        $list = [];
        $sql = <<<SQL
            SELECT p.id,
                p.name,
                op.price,
                op.quantity
            FROM order_products op
            JOIN products p ON op.product_id = p.id
            WHERE op.order_id = ?
        SQL;

        try {
            $database = new DatabaseConnector();
            $connection = $database->get_connection();

            $prepared_statement = mysqli_prepare($connection, $sql);
            $prepared_statement->bind_param("i", $order_id);
            $prepared_statement->execute();

            $result_set = $prepared_statement->get_result();

            $num = $result_set->num_rows;

            if ($num > 0) {
                while ($result = mysqli_fetch_array($result_set, MYSQLI_ASSOC)) {
                    $order_product = [
                        'id' => $result['id'],
                        'name' => $result['name'],
                        'price' => floatval($result['price']),
                        'quantity' => $result['quantity']
                    ];
                    array_push($list, $order_product);
                }
                return setUnescapedAndPrettyJsonFlags($list);
            } else {
                return setUnescapedAndPrettyJsonFlags([]);
            }
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    private function create(array $order)
    {
        $sql = <<<SQL
            INSERT INTO orders (user_id, total, `status`, shipping_address, create_at)
            VALUES (?, ?, ?, ?, NOW())
        SQL;

        $userId = $order['userId'] ?? 0;
        $total = $order['total'] ?? 0.0;

        $allowed_statuses = ["pending", "paid", "shipped", "completed", "cancelled"];
        $status = in_array($order['status'], $allowed_statuses) ? $order['status'] : "pending";

        // Assuming shippingAddress is optional, default to an empty string if not provided
        $shippingAddress = $order['shippingAddress'] ?? "";

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param("idss", $userId, $total, $status, $shippingAddress);
            $this->prepared_statement->execute();

            return mysqli_insert_id($this->connection);
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    private function createOrderProducts(array $orderProducts, int $orderId): int
    {
        $sql = <<<SQL
            INSERT INTO order_products (order_id, product_id, price, quantity)
            VALUES (?, ?, ?, ?)
        SQL;

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);

            foreach ($orderProducts as $product) {
                $productId = $product['productId'] ?? 0;
                $price = $product['price'] ?? 0.0;
                $quantity = $product['quantity'] ?? 1;

                $this->prepared_statement->bind_param(
                    "iidi",
                    $orderId,
                    $productId,
                    $price,
                    $quantity
                );
                $this->prepared_statement->execute();
            }

            return mysqli_insert_id($this->connection);
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    private function createPayment(array $orderData, int $orderId): int
    {
        $sql = <<<SQL
            INSERT INTO payments (order_id, payment_method, payment_status, paid_at)
            VALUES (?, ?, ?, NOW())
        SQL;

        $paymentStatus = "pending";

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param(
                "iss",
                $orderId,
                $orderData['paymentMethod'],
                $paymentStatus
                // $orderData['paymentStatus']
            );
            $this->prepared_statement->execute();

            return mysqli_insert_id($this->connection);
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function createOrderWithPayment(array $orderData): int
    {
        $this->connection->autocommit(false); // Tắt autocommit để quản lý transaction thủ công
        $this->connection->begin_transaction(); // Bắt đầu transaction

        try {
            // 1. Tạo đơn hàng
            $orderId = $this->create($orderData);

            // 2. Thêm sản phẩm
            $products = $orderData['products'] ?? [];
            $this->createOrderProducts($products, $orderId);

            // 3. Thêm thông tin thanh toán
            $this->createPayment($orderData, $orderId);

            $this->connection->commit(); // Thành công hết, commit
            return $orderId;
        } catch (mysqli_sql_exception $e) {
            $this->connection->rollback(); // Lỗi thì rollback
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        } finally {
            $this->connection->autocommit(true); // Bật lại autocommit
        }
    }

    public function delete($id)
    {
        $sql = <<<SQL
            DELETE FROM orders
            WHERE id = ?
        SQL;

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param("i", $id);
            $this->prepared_statement->execute();

            return mysqli_affected_rows($this->connection);
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }
}
