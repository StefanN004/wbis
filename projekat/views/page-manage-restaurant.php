<page-manage-restaurant>

    <manage-section>
        <h2>Categories</h2>

        <form method="POST" action="<?= FILE_INDEX ?>?module=manage-restaurant&id=<?= (int)$rid ?>&action=add-category">
            <input name="name" type="text" class="input-primary" placeholder="Category name" required>
            <button type="submit" class="button-primary green">Add</button>
        </form>

        <?php if (!empty($categories)): ?>
            <categories-list>
                <?php foreach ($categories as $category): ?>
                    <category>
                        <span><?= htmlspecialchars($category['name']) ?></span>
                        <form method="POST" action="<?= FILE_INDEX ?>?module=manage-restaurant&id=<?= (int)$rid ?>&action=remove-category">
                            <input type="hidden" name="category_id" value="<?= (int)$category['id'] ?>">
                            <button type="submit">&times;</button>
                        </form>
                    </category>
                <?php endforeach; ?>
            </categories-list>
        <?php endif; ?>
    </manage-section>

    <manage-section>
        <h2>Add a product</h2>

        <?php if (empty($categories)): ?>
            <p>Create a category first before adding products.</p>
        <?php else: ?>
            <form method="POST" action="<?= FILE_INDEX ?>?module=manage-restaurant&id=<?= (int)$rid ?>&action=add-product" class="product-form">
                <select name="category_id" class="input-primary" required>
                    <option value="">Category...</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int)$category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <input name="name" type="text" class="input-primary" placeholder="Product name" required>
                <input name="price" type="number" step="0.01" min="1" class="input-primary" placeholder="Price" required>
                <input name="image_url" type="text" class="input-primary" placeholder="Image URL (optional)">
                <input name="description" type="text" class="input-primary full" placeholder="Description" required>
                <button type="submit" class="button-primary green">Add Product</button>
            </form>
        <?php endif; ?>
    </manage-section>

    <?php if (!empty($products)): ?>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Discount (%)</th>
                    <th>Available</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $prod): ?>
                    <?php $pid = (int)$prod['id']; ?>
                    <tr>
                        <td><?= htmlspecialchars($prod['name']) ?></td>
                        <td><?= htmlspecialchars($prod['category_name']) ?></td>
                        <td><input type="number" step="0.01" min="1" name="price" class="input-primary" value="<?= $prod['price'] ?>" form="upd-<?= $pid ?>" required></td>
                        <td><input type="number" min="0" max="100" name="discount" class="input-primary" value="<?= (int)$prod['discount'] ?>" form="upd-<?= $pid ?>"></td>
                        <td><input type="checkbox" name="is_available" value="1" form="upd-<?= $pid ?>" <?= $prod['is_available'] ? 'checked' : '' ?>></td>
                        <td class="actions">
                            <form id="upd-<?= $pid ?>" method="POST" action="<?= FILE_INDEX ?>?module=manage-restaurant&id=<?= (int)$rid ?>&action=update-product">
                                <input type="hidden" name="product_id" value="<?= $pid ?>">
                                <button type="submit" class="button-primary green">Save</button>
                            </form>
                            <form method="POST" action="<?= FILE_INDEX ?>?module=manage-restaurant&id=<?= (int)$rid ?>&action=remove-product">
                                <input type="hidden" name="product_id" value="<?= $pid ?>">
                                <button type="submit" class="button-primary gray">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</page-manage-restaurant>