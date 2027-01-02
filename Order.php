<?php

declare(strict_types=1);

final class Order
{
    public const STATUS_PENDING = 'Pending';
    public const UPDATE_STATUSES = ['Preparing', 'Ready', 'Delivered', 'Cancelled'];
    public const ALL_STATUSES = [self::STATUS_PENDING, ...self::UPDATE_STATUSES];

    private const SELECT = 'SELECT orders.*, users.name AS customer_name, users.email AS customer_email
        FROM orders
        JOIN users ON users.user_id = orders.user_id';

    private function __construct(
        public readonly int $orderId,
        public readonly int $userId,
        public readonly string $orderDate,
        public readonly string $total,
        private string $status,
        public readonly string $customerName,
        public readonly string $customerEmail
    ) {
    }

    public static function create(Cart $cart): int
    {
        $connection = Database::connection();
        $connection->beginTransaction();

        try {
            Database::run(
                'INSERT INTO orders (user_id, order_date, total, status) VALUES (?, ?, ?, ?)',
                [$cart->userId, date('Y-m-d H:i:s'), $cart->calculateTotal(), self::STATUS_PENDING]
            );
            $orderId = (int) $connection->lastInsertId();

            foreach ($cart->items() as $item) {
                OrderItem::create($orderId, $item);
            }

            $connection->commit();
        } catch (Throwable $exception) {
            $connection->rollBack();
            throw $exception;
        }

        return $orderId;
    }

    public static function findById(int $orderId): ?self
    {
        $row = Database::run(self::SELECT . ' WHERE orders.order_id = ?', [$orderId])->fetch();

        return $row === false ? null : self::fromRow($row);
    }

    public static function getByCustomer(int $userId): array
    {
        $rows = Database::run(self::SELECT . ' WHERE orders.user_id = ? ORDER BY orders.order_id DESC', [$userId])->fetchAll();

        return array_map(self::fromRow(...), $rows);
    }

    public static function getAll(?string $status = null): array
    {
        $condition = $status === null ? '' : ' WHERE orders.status = ?';
        $params = $status === null ? [] : [$status];
        $rows = Database::run(self::SELECT . $condition . ' ORDER BY orders.order_id DESC', $params)->fetchAll();

        return array_map(self::fromRow(...), $rows);
    }

    public function status(): string
    {
        return $this->status;
    }

    public function items(): array
    {
        return OrderItem::getByOrder($this->orderId);
    }

    public function updateStatus(string $status): void
    {
        Database::run('UPDATE orders SET status = ? WHERE order_id = ?', [$status, $this->orderId]);
        $this->status = $status;
    }

    private static function fromRow(array $row): self
    {
        return new self(
            (int) $row['order_id'],
            (int) $row['user_id'],
            $row['order_date'],
            $row['total'],
            $row['status'],
            $row['customer_name'],
            $row['customer_email']
        );
    }
}
