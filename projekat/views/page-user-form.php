<?php $is_edit = isset($edit_user); ?>

<page-user-form>
    <user-form-card>
        <h1><?= $is_edit ? 'Edit User' : 'Add New User' ?></h1>

        <form method="POST" action="<?= FILE_INDEX ?>?module=users&action=<?= $is_edit ? 'edit&id=' . (int)$edit_user['id'] : 'add' ?>">
            
            <form-group>
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="input-primary" value="<?= htmlspecialchars($_POST['username'] ?? $edit_user['username'] ?? '') ?>" required>
            </form-group>

            <form-group>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="input-primary" value="<?= htmlspecialchars($_POST['email'] ?? $edit_user['email'] ?? '') ?>" required>
            </form-group>

            <form-group>
                <label for="password">Password <?= $is_edit ? '<span>(leave blank to keep current)</span>' : '' ?></label>
                <input type="password" id="password" name="password" class="input-primary" <?= $is_edit ? '' : 'required' ?>>
            </form-group>

            <form-group>
                <label for="user_level">Role</label>
                <select id="user_level" name="user_level" class="input-primary">
                    <?php $selected_level = $_POST['user_level'] ?? $edit_user['user_level'] ?? USER_LEVEL_USER; ?>
                    <?php foreach ($user_levels as $level_id => $level_name): ?>
                        <option value="<?= $level_id ?>" <?= (int)$selected_level === (int)$level_id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($level_name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form-group>

            <form-checkbox>
                <?php $checked = $_SERVER['REQUEST_METHOD'] === 'POST' ? isset($_POST['is_active']) : ($edit_user['is_active'] ?? 1); ?>
                <input type="checkbox" id="is_active" name="is_active" <?= $checked ? 'checked' : '' ?>>
                <label for="is_active">Active Account</label>
            </form-checkbox>

            <form-actions>
                <button type="submit" class="button-primary green">
                    <?= $is_edit ? 'Save Changes' : 'Create User' ?>
                </button>
                <a href="<?= FILE_INDEX ?>?module=users" class="button-primary gray">Cancel</a>
            </form-actions>

        </form>
    </user-form-card>
</page-user-form>