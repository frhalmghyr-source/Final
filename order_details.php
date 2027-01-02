<table>
    <thead>
    <tr><th>Item</th><th class="number">Unit price</th><th class="number">Quantity</th><th class="number">Subtotal</th></tr>
    </thead>
    <tbody>
    <?php foreach ($order->items() as $item): ?>
        <tr>
            <td data-label="Item"><?= e($item->foodName) ?></td>
            <td data-label="Unit price" class="number"><?= e(money($item->unitPrice)) ?></td>
            <td data-label="Quantity" class="number"><?= e($item->quantity) ?></td>
            <td data-label="Subtotal" class="number"><?= e(money($item->getSubtotal())) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<div class="total-row">
    <span>Total</span>
    <strong><?= e(money($order->total)) ?></strong>
</div>
