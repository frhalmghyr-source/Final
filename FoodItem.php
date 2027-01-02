<?php

declare(strict_types=1);

final class FoodItem
{
    private function __construct(
        public readonly int $foodId,
        public readonly string $name,
        public readonly string $description,
        public readonly string $price,
        public readonly bool $isAvailable
    ) {
    }

    public static function getAvailableItems(): array
    {
        return self::fromRows(Database::run('SELECT * FROM food_items WHERE is_available = 1 ORDER BY food_id')->fetchAll());
    }

    public static function getAll(): array
    {
        return self::fromRows(Database::run('SELECT * FROM food_items ORDER BY food_id')->fetchAll());
    }

    public static function findById(int $foodId): ?self
    {
        $row = Database::run('SELECT * FROM food_items WHERE food_id = ?', [$foodId])->fetch();

        return $row === false ? null : self::fromRow($row);
    }

    public static function create(string $name, string $description, string $price, bool $isAvailable): void
    {
        Database::run(
            'INSERT INTO food_items (name, description, price, is_available) VALUES (?, ?, ?, ?)',
            [$name, $description, $price, (int) $isAvailable]
        );
    }

    public function update(string $name, string $description, string $price, bool $isAvailable): void
    {
        Database::run(
            'UPDATE food_items SET name = ?, description = ?, price = ?, is_available = ? WHERE food_id = ?',
            [$name, $description, $price, (int) $isAvailable, $this->foodId]
        );
    }

    public function setAvailability(bool $isAvailable): void
    {
        Database::run('UPDATE food_items SET is_available = ? WHERE food_id = ?', [(int) $isAvailable, $this->foodId]);
    }

    private static function fromRows(array $rows): array
    {
        return array_map(self::fromRow(...), $rows);
    }

    private static function fromRow(array $row): self
    {
        return new self(
            (int) $row['food_id'],
            $row['name'],
            $row['description'],
            $row['price'],
            (bool) $row['is_available']
        );
    }
}
