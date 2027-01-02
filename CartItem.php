<?php

declare(strict_types=1);

final class CartItem
{
    public const MAX_QUANTITY = 20;

    public function __construct(
        public readonly int $foodId,
        public readonly string $name,
        public readonly string $unitPrice,
        private int $quantity
    ) {
    }

    public static function isValidQuantity(?int $quantity): bool
    {
        return $quantity !== null && $quantity >= 1 && $quantity <= self::MAX_QUANTITY;
    }

    public function quantity(): int
    {
        return $this->quantity;
    }

    public function updateQuantity(int $quantity): void
    {
        $this->quantity = $quantity;
    }

    public function getSubtotal(): string
    {
        return fromCents(toCents($this->unitPrice) * $this->quantity);
    }
}
