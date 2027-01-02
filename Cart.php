<?php

declare(strict_types=1);

final class Cart
{
    private array $items = [];
    private array $removedNames = [];

    private function __construct(
        public readonly string $cartId,
        public readonly int $userId
    ) {
    }

    public static function forUser(User $user): self
    {
        static $cart = null;

        if ($cart === null || $cart->userId !== $user->userId) {
            $cart = self::load($user->userId);
        }

        return $cart;
    }

    public function items(): array
    {
        return $this->items;
    }

    public function removedNames(): array
    {
        return $this->removedNames;
    }

    public function isEmpty(): bool
    {
        return $this->items === [];
    }

    public function countItems(): int
    {
        return array_sum(array_map(fn (CartItem $item): int => $item->quantity(), $this->items));
    }

    public function quantityOf(int $foodId): int
    {
        return isset($this->items[$foodId]) ? $this->items[$foodId]->quantity() : 0;
    }

    public function addItem(FoodItem $food, int $quantity): void
    {
        if (isset($this->items[$food->foodId])) {
            $this->items[$food->foodId]->updateQuantity($this->quantityOf($food->foodId) + $quantity);
        } else {
            $this->items[$food->foodId] = new CartItem($food->foodId, $food->name, $food->price, $quantity);
        }

        $this->save();
    }

    public function updateQuantity(int $foodId, int $quantity): void
    {
        if (isset($this->items[$foodId])) {
            $this->items[$foodId]->updateQuantity($quantity);
            $this->save();
        }
    }

    public function removeItem(int $foodId): void
    {
        unset($this->items[$foodId]);
        $this->save();
    }

    public function calculateTotal(): string
    {
        return fromCents(array_sum(array_map(fn (CartItem $item): int => toCents($item->getSubtotal()), $this->items)));
    }

    public function clear(): void
    {
        $this->items = [];
        $this->save();
    }

    private static function load(int $userId): self
    {
        $stored = $_SESSION['cart'] ?? null;

        if ($stored === null || $stored['user_id'] !== $userId) {
            $stored = ['cart_id' => bin2hex(random_bytes(8)), 'user_id' => $userId, 'items' => []];
        }

        $cart = new self($stored['cart_id'], $userId);

        foreach ($stored['items'] as $foodId => $storedItem) {
            $food = FoodItem::findById($foodId);

            if ($food === null || !$food->isAvailable) {
                $cart->removedNames[] = $storedItem['name'];
                continue;
            }

            $cart->items[$foodId] = new CartItem($foodId, $food->name, $food->price, $storedItem['quantity']);
        }

        return $cart;
    }

    private function save(): void
    {
        $_SESSION['cart'] = [
            'cart_id' => $this->cartId,
            'user_id' => $this->userId,
            'items' => array_map(
                fn (CartItem $item): array => ['name' => $item->name, 'quantity' => $item->quantity()],
                $this->items
            ),
        ];
    }

    public function forgetRemovedItems(): void
    {
        $this->removedNames = [];
        $this->save();
    }
}
