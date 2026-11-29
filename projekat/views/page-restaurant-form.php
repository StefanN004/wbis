<?php $is_edit = isset($edit_restaurant); ?>

<page-restaurant-form>
    <user-form-card>
        <h1><?= $is_edit ? 'Edit Restaurant' : 'Add New Restaurant' ?></h1>

        <form method="POST" action="<?= FILE_INDEX ?>?module=restaurants&action=<?= $is_edit ? 'edit&id=' . (int)$edit_restaurant['id'] : 'add' ?>">

            <form-group>
                <label for="name">Restaurant Name</label>
                <input type="text" id="name" name="name" class="input-primary" value="<?= htmlspecialchars($_POST['name'] ?? $edit_restaurant['name'] ?? '') ?>" required>
            </form-group>

            <form-group>
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" class="input-primary">
                    <option value="0">-- None --</option>
                    <?php $selected_cat = (int)($_POST['category_id'] ?? $edit_restaurant['category_id'] ?? 0); ?>
                    <?php foreach ($categories_list as $cat): ?>
                        <option value="<?= (int)$cat['id'] ?>" <?= $selected_cat === (int)$cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form-group>

            <form-group>
                <label for="admin_id">Owner (User)</label>
                <select id="admin_id" name="admin_id" class="input-primary">
                    <option value="0">-- None --</option>
                    <?php $selected_owner = (int)($_POST['admin_id'] ?? $edit_restaurant['admin_id'] ?? 0); ?>
                    <?php foreach ($users_list as $u): ?>
                        <option value="<?= (int)$u['id'] ?>" <?= $selected_owner === (int)$u['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($u['username']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form-group>

            <form-group>
                <label for="address">Address</label>
                <input type="text" id="address" name="address" class="input-primary" value="<?= htmlspecialchars($_POST['address'] ?? $edit_restaurant['address'] ?? '') ?>" required>
            </form-group>

            <form-group>
                <label for="phone">Phone</label>
                <input type="text" id="phone" name="phone" class="input-primary" value="<?= htmlspecialchars($_POST['phone'] ?? $edit_restaurant['phone'] ?? '') ?>" required>
            </form-group>

            <form-group>
                <label for="image_url">Image URL <span>(optional)</span></label>
                <input type="text" id="image_url" name="image_url" class="input-primary" value="<?= htmlspecialchars($_POST['image_url'] ?? $edit_restaurant['image_url'] ?? '') ?>">
            </form-group>

            <form-group>
                <label for="description">Description <span>(optional)</span></label>
                <textarea id="description" name="description" rows="3" class="input-primary"><?= htmlspecialchars($_POST['description'] ?? $edit_restaurant['description'] ?? '') ?></textarea>
            </form-group>

            <form-checkbox>
                <?php $checked = $_SERVER['REQUEST_METHOD'] === 'POST' ? isset($_POST['is_active']) : ($edit_restaurant['is_active'] ?? 1); ?>
                <input type="checkbox" id="is_active" name="is_active" <?= $checked ? 'checked' : '' ?>>
                <label for="is_active">Active Restaurant</label>
            </form-checkbox>

            <form-actions>
                <button type="submit" class="button-primary green">
                    <?= $is_edit ? 'Save Changes' : 'Create Restaurant' ?>
                </button>
                <a href="<?= FILE_INDEX ?>?module=restaurants" class="button-primary gray">Cancel</a>
            </form-actions>

        </form>
    </user-form-card>
</page-restaurant-form>