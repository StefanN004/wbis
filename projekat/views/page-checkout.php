<page-checkout>

    <checkout-form-section>
        <h1>Checkout — <?= htmlspecialchars($restaurant['name']) ?></h1>

        <form method="POST" action="<?= FILE_INDEX ?>?module=checkout&restaurant_id=<?= (int)$restaurant['id'] ?>">

            <form-group>
                <label for="delivery_address">Delivery Address</label>
                <?php if (!empty($addresses)): ?>
                    <select id="saved_address" class="input-primary" onchange="document.getElementById('delivery_address').value = this.value;">
                        <option value="">-- Choose saved address or type below --</option>
                        <?php foreach ($addresses as $addr): ?>
                            <option value="<?= htmlspecialchars($addr['address']) ?>">
                                <?= htmlspecialchars($addr['address']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>

                <input type="text" id="delivery_address" name="delivery_address" class="input-primary" placeholder="Street, number, floor/apartment..." required value="<?= htmlspecialchars($_POST['delivery_address'] ?? ($addresses[0]['address'] ?? '')) ?>">
            </form-group>

            <form-group>
                <label for="customer_note">Note for Restaurant / Courier <span>(optional)</span></label>
                <textarea id="customer_note" name="customer_note" class="input-primary" rows="3" placeholder="Intercom code, no onions, ring the bell..."><?= htmlspecialchars($_POST['customer_note'] ?? '') ?></textarea>
            </form-group>
            <form-checkbox>
                <input type="checkbox" id="save_address" name="save_address" value="1">
                <label for="save_address">Save this address for future orders</label>
            </form-checkbox>

            <form-actions>
                <button type="submit" class="button-primary green">Place Order</button>
                <a href="<?= FILE_INDEX ?>?module=restaurant&id=<?= (int)$restaurant['id'] ?>" class="button-primary gray">Back to Menu</a>
            </form-actions>

        </form>
    </checkout-form-section>

    <checkout-summary>
        <h2>Order Summary</h2>

        <summary-items>
            <?php foreach ($cart as $item): ?>
                <summary-item>
                    <span><?= (int)$item['quantity'] ?>x <?= htmlspecialchars($item['name']) ?></span>
                    <span><?= number_format($item['price'] * $item['quantity'], 2) ?> RSD</span>
                </summary-item>
            <?php endforeach; ?>
        </summary-items>

        <summary-total>
            <span>Total</span>
            <span><?= number_format($total, 2) ?> RSD</span>
        </summary-total>
    </checkout-summary>

</page-checkout>