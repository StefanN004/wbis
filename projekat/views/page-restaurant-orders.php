<page-restaurant-orders>

    <h1>Orders — <?= htmlspecialchars($restaurant['name']) ?></h1>

    <?php if (empty($orders)): ?>
        <p>No orders yet.</p>
    <?php else: ?>
        <?php foreach ($orders as $order): ?>
            <?php
                $oid = (int)$order['id'];
                $status = $order['status'];
                $items = $items_by_order[$oid] ?? [];
            ?>
            <order-card class="status-<?= htmlspecialchars($status) ?>">

                <order-row>
                    <strong>Order #<?= $oid ?> (<?= date('d.m.Y H:i', strtotime($order['created_at'])) ?>)</strong>
                    <span class="badge <?= htmlspecialchars($status) ?>"><?= ucfirst($status) ?></span>
                </order-row>

                <p>
                    <strong>Customer:</strong> <?= htmlspecialchars($order['username']) ?> |
                    <strong>Phone:</strong> <?= htmlspecialchars($order['phone'] ?? '-') ?> |
                    <strong>Address:</strong> <?= htmlspecialchars($order['delivery_address']) ?>
                </p>

                <?php if (!empty($order['customer_note'])): ?>
                    <p class="note"><strong>Note:</strong> <?= htmlspecialchars($order['customer_note']) ?></p>
                <?php endif; ?>

                <order-items>
                    <?php foreach ($items as $item): ?>
                        <order-row>
                            <span><?= (int)$item['quantity'] ?>x <?= htmlspecialchars($item['product_name']) ?></span>
                            <span><?= number_format($item['quantity'] * $item['unit_price'], 2) ?> RSD</span>
                        </order-row>
                    <?php endforeach; ?>
                </order-items>

                <order-row>
                    <strong>Total: <?= number_format($order['total_price'], 2) ?> RSD</strong>

                    <?php if ($status === 'pending' || $status === 'preparing'): ?>
                        <form method="POST">
                            <input type="hidden" name="order_id" value="<?= $oid ?>">

                            <?php if ($status === 'pending'): ?>
                                <button type="submit" name="new_status" value="preparing" class="button-primary green">Accept</button>
                            <?php else: ?>
                                <button type="submit" name="new_status" value="delivered" class="button-primary green">Mark Delivered</button>
                            <?php endif; ?>

                            <button type="submit" name="new_status" value="cancelled" class="button-primary gray">Cancel</button>
                        </form>
                    <?php endif; ?>
                </order-row>

            </order-card>
        <?php endforeach; ?>
    <?php endif; ?>

</page-restaurant-orders>