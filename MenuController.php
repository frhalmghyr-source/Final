<?php

declare(strict_types=1);

final class MenuController
{
    public function availableItems(): array
    {
        return FoodItem::getAvailableItems();
    }

    public function addToCart(Cart $cart, ?int $foodId, ?int $quantity): ?string
    {
        $food = $foodId === null ? null : FoodItem::findById($foodId);

        if ($food === null || !$food->isAvailable) {
            return 'This item is not available.';
        }

        if (!CartItem::isValidQuantity($quantity)) {
            return 'Quantity must be between 1 and ' . CartItem::MAX_QUANTITY . '.';
        }

        if ($cart->quantityOf($food->foodId) + $quantity > CartItem::MAX_QUANTITY) {
            return 'You can order up to ' . CartItem::MAX_QUANTITY . ' of each item.';
        }

        $cart->addItem($food, $quantity);

        return null;
    }

    public function saveItem(?FoodItem $food, string $name, string $description, string $price, bool $isAvailable): array
    {
        $errors = [];

        if ($name === '' || mb_strlen($name) > 100) {
            $errors['name'] = 'Enter a name (up to 100 characters).';
        }

        if ($description === '' || mb_strlen($description) > 500) {
            $errors['description'] = 'Enter a description (up to 500 characters).';
        }

        if (!preg_match('/^\d{1,4}(\.\d{1,2})?$/', $price) || toCents($price) === 0) {
            $errors['price'] = 'Enter a price between 0.01 and 9999.99.';
        }

        if ($errors !== []) {
            return $errors;
        }

        if ($food === null) {
            FoodItem::create($name, $description, $price, $isAvailable);
        } else {
            $food->update($name, $description, $price, $isAvailable);
        }

        return [];
    }
}
