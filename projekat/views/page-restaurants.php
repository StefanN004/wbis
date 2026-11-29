<page-restaurants>

    <table-header>
        <h2>Restaurants Management</h2>
        <a href="<?= FILE_INDEX ?>?module=restaurants&action=add" class="button-primary green">+ Add Restaurant</a>
    </table-header>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Owner</th>
                <th>Address</th>
                <th>Phone</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($restaurants as $restaurant): ?>
                <tr>
                    <td><?= (int)$restaurant['id'] ?></td>
                    <td><?= htmlspecialchars($restaurant['name']) ?></td>
                    <td><?= htmlspecialchars($restaurant['category_name'] ?? 'None') ?></td>
                    <td><?= htmlspecialchars($restaurant['admin_username'] ?? 'None') ?></td>
                    <td><?= htmlspecialchars($restaurant['address']) ?></td>
                    <td><?= htmlspecialchars($restaurant['phone']) ?></td>
                    <td><?= $restaurant['is_active'] ? 'Active' : 'Inactive' ?></td>
                    <td>
                        <actions>
                            <a href="<?= FILE_INDEX ?>?module=manage-restaurant&id=<?= (int)$restaurant['id'] ?>" title="Manage Menu"><i class="fa-solid fa-utensils"></i></a>
                            <a href="<?= FILE_INDEX ?>?module=restaurants&action=edit&id=<?= (int)$restaurant['id'] ?>" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                            <form method="POST" action="<?= FILE_INDEX ?>?module=restaurants&action=delete">
                                <input type="hidden" name="id" value="<?= (int)$restaurant['id'] ?>">
                                <button type="submit" title="Deactivate">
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
            Showing <?= count($restaurants) ?> of <?= $total_restaurants ?> restaurants
        </pagination-info>

        <pagination-buttons>
            <?php if ($current_page > 1): ?>
                <a href="<?= FILE_INDEX ?>?module=restaurants&page=<?= $current_page - 1 ?>">Previous</a>
            <?php endif; ?>

            <?php
            $range = 2;
            for ($i = 1; $i <= $total_pages; $i++):
                if ($i === 1 || $i === $total_pages || ($i >= $current_page - $range && $i <= $current_page + $range)):
            ?>
                    <a href="<?= FILE_INDEX ?>?module=restaurants&page=<?= $i ?>" class="<?= $current_page == $i ? 'active' : '' ?>">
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
                <a href="<?= FILE_INDEX ?>?module=restaurants&page=<?= $current_page + 1 ?>">Next</a>
            <?php endif; ?>
        </pagination-buttons>
    </pagination>

</page-restaurants>