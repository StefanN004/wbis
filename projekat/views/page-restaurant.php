<page-restaurant>

    <restaurant-header>
        <image></image>
        <h1><?= htmlspecialchars($restaurant['name']) ?></h1>
        <description><?= htmlspecialchars($restaurant['address']) ?></description>
    </restaurant-header>

    <?php if ($promotions): ?>
        <menu-section>
            <h2>Promotions</h2>

            <items-list>
                <?php foreach ($promotions as $product): ?>
                    <?php if ($product['is_available']): ?>
                    <item>
                        <img src="<?= htmlspecialchars($product['image_path']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">

                        <item-info>
                            <name><?= htmlspecialchars($product['name']) ?></name>
                            <description><?= htmlspecialchars($product['description']) ?></description>

                            <item-footer>
                                <price>
                                    <?= number_format(get_final_price($product['price'], $product['discount']), 2) ?> RSD
                                    <original-price><?= number_format($product['price'], 2) ?> RSD</original-price>
                                </price>

                                <form method="POST" action="<?= FILE_INDEX ?>?module=restaurant&id=<?= (int)$restaurant['id'] ?>">
                                    <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                                    <input type="hidden" name="cart_action" value="add">
                                    <button type="submit" class="btn-add-cart" title="Add to cart">+</button>
                                </form>
                            </item-footer>
                        </item-info>
                    </item>
                    <?php endif; ?>
                <?php endforeach; ?>
            </items-list>
        </menu-section>
    <?php endif; ?>

    <?php foreach ($categories as $category): ?>
        <menu-section>
            <h2><?= htmlspecialchars($category['name']) ?></h2>

            <items-list>
                <?php foreach ($products as $product): ?>
                    <?php if ($product['category_id'] == $category['id']): ?>
                        <item>
                            <img src="<?= htmlspecialchars($product['image_path']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">

                            <item-info>
                                <name><?= htmlspecialchars($product['name']) ?></name>
                                <description><?= htmlspecialchars($product['description']) ?></description>

                                <item-footer>
                                    <price>
                                        <?php if ($product['discount'] > 0): ?>
                                            <?= number_format(get_final_price($product['price'], $product['discount']), 2) ?> RSD
                                            <original-price><?= number_format($product['price'], 2) ?> RSD</original-price>
                                        <?php else: ?>
                                            <?= number_format($product['price'], 2) ?> RSD
                                        <?php endif; ?>
                                    </price>

                                    <form method="POST" action="<?= FILE_INDEX ?>?module=restaurant&id=<?= (int)$restaurant['id'] ?>">
                                        <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                                        <input type="hidden" name="cart_action" value="add">
                                        <button type="submit" class="btn-add-cart" title="Add to cart">+</button>
                                    </form>
                                </item-footer>
                            </item-info>
                        </item>
                    <?php endif; ?>
                <?php endforeach; ?>
            </items-list>
        </menu-section>
    <?php endforeach; ?>

    <?php
    $cart = $_SESSION['carts'][$restaurant['id']] ?? [];
    $total = 0;
    foreach ($cart as $c_item) {
        $total += $c_item['price'] * $c_item['quantity'];
    }
    ?>

    <restaurant-cart>
        <h3>Cart</h3>

        <?php if (empty($cart)): ?>
            <p>Cart is empty.</p>
        <?php else: ?>
            <?php foreach ($cart as $c_item): ?>
                <cart-item>
                    <span><?= htmlspecialchars($c_item['name']) ?> (<?= (int)$c_item['quantity'] ?>)</span>
                    <span><?= number_format($c_item['price'] * $c_item['quantity'], 2) ?> RSD</span>

                    <form method="POST" action="<?= FILE_INDEX ?>?module=restaurant&id=<?= (int)$restaurant['id'] ?>">
                        <input type="hidden" name="product_id" value="<?= (int)$c_item['id'] ?>">
                        <input type="hidden" name="cart_action" value="decrease">
                        <button type="submit">-</button>
                    </form>

                    <form method="POST" action="<?= FILE_INDEX ?>?module=restaurant&id=<?= (int)$restaurant['id'] ?>">
                        <input type="hidden" name="product_id" value="<?= (int)$c_item['id'] ?>">
                        <input type="hidden" name="cart_action" value="increase">
                        <button type="submit">+</button>
                    </form>
                </cart-item>
            <?php endforeach; ?>

            <p><strong>Total: <?= number_format($total, 2) ?> RSD</strong></p>
            <a href="<?= FILE_INDEX ?>?module=checkout&restaurant_id=<?= (int)$restaurant['id'] ?>" class="button-primary green">Order</a>
        <?php endif; ?>
    </restaurant-cart>

</page-restaurant>