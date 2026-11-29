<page-users>

    <table-header>
        <h2>Users Management</h2>
        <a href="<?= FILE_INDEX ?>?module=users&action=add" class="button-primary green">+ Add User</a>
    </table-header>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Date Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($users as $user): ?>
                <tr>
                    <td><?= (int)$user['id'] ?></td>
                    <td><?= htmlspecialchars($user['username']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= htmlspecialchars($user_levels[$user['user_level']] ?? 'Unknown') ?></td>
                    <td><?= htmlspecialchars($user_active[$user['is_active']] ?? 'Unknown') ?></td>
                    <td><?= htmlspecialchars($user['datereg']) ?></td>
                    <td>
                        <actions>
                            <a href="<?= FILE_INDEX . "?module=users&action=edit&id={$user['id']}"?>" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                            <form method="POST" action="<?= FILE_INDEX ?>?module=users&action=delete">
                                <input type="hidden" name="id" value="<?= (int)$user['id'] ?>">

                                <button type="submit" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </actions>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <pagination>
        <pagination-info>
            Showing <?= count($users) ?> of <?= $total_users ?> users
        </pagination-info>

        <pagination-buttons>
            <?php if ($current_page > 1): ?>
                <a href="<?= FILE_INDEX ?>?module=users&page=<?= $current_page - 1 ?>">Previous</a>
            <?php endif; ?>

            <?php
            $range = 2;
            for ($i = 1; $i <= $total_pages; $i++):
                if ($i === 1 || $i === $total_pages || ($i >= $current_page - $range && $i <= $current_page + $range)):
            ?>
                    <a href="<?= FILE_INDEX ?>?module=users&page=<?= $i ?>" class="<?= $current_page == $i ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>
            <?php
                elseif ($i === $current_page - $range - 1 || $i === $current_page + $range + 1):
            ?>
                    <span>...</span>
            <?php
                endif;
            endfor;
            ?>

            <?php if ($current_page < $total_pages): ?>
                <a href="<?= FILE_INDEX ?>?module=users&page=<?= $current_page + 1 ?>">Next</a>
            <?php endif; ?>
        </pagination-buttons>
    </pagination>

</page-users>