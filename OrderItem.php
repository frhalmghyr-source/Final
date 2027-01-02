<?php

declare(strict_types=1);

final class OrderItem
{
    private function __construct(
        public readonly int $orderItemId,
        public readonly int $orderId,
        public readonly int $foodId,
        public readonly string $foodName,
        public readonly int $quantity,
        public readonly string $unitPrice
    ) {
    }

    public static function create(int $orderId, CartItem $item): void
    {
        Database::run(
            'INSERT INTO order_items (order_id, food_id, quantity, unit_price) VALUES (?, ?, ?, ?)',
            [$orderId, $item->foodId, $item->quantity(), $item->unitPrice]
        );
    }

    public static function getByOrder(int $orderId): array
    {
        $rows = Database::run(
            'SELECT order_items.*, food_items.name AS food_name
             FROM order_items
             JOIN food_items ON food_items.food_id = order_items.food_id
             WHERE order_items.order_id = ?
             ORDER BY order_items.order_item_id',
            [$orderId]
        )->fetchAll();

        return array_map(fn (array $row): self => new self(
            (int) $row['order_item_id'],
            (int) $row['order_id'],
            (int) $row['food_id'],
            $row['food_name'],
            (int) $row['quantity'],
            $row['unit_price']
        ), $rows);
    }

    public function getSubtotal(): string
    {
        return fromCents(toCents($this->unitPrice) * $this->quantity);
    }
}
