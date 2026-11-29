<page-user-profile>

    <h1>My Profile</h1>

    <profile-section>
        <h2>Personal Information</h2>

        <p>Username: <?= $user['username'] ?></p>
        <p>First Name: <?= $user['first_name'] ?></p>
        <p>Last Name: <?= $user['last_name'] ?></p>
        <p>Email Address: <?= $user['email'] ?></p>
        <p>Phone Number: <?= $user['phone'] ?></p>
        <p>Member Since: <?= $user['datereg'] ?></p>

    </profile-section>

    <profile-section>
        <h2>Order History</h2>

        <?php if (empty($orders)): ?>
            <p>You haven't placed any orders yet.</p>
        <?php else: ?>
            <user-orders-list>
                <?php foreach ($orders as $order): ?>
                    <user-order-card>
                        <img src="<?= htmlspecialchars($order['restaurant_image']) ?>" alt="<?= htmlspecialchars($order['restaurant_name']) ?>">

                        <order-details>
                            <strong><?= htmlspecialchars($order['restaurant_name']) ?></strong>
                            <span><?= htmlspecialchars($order['items_list']) ?></span>
                        </order-details>

                        <order-meta>
                            <span class="badge <?= htmlspecialchars($order['status']) ?>">
                                <?= htmlspecialchars(ucfirst(str_replace('_', ' ', $order['status']))) ?>
                            </span>
                            <strong><?= number_format($order['total_price'], 2) ?> RSD</strong>
                        </order-meta>
                    </user-order-card>
                <?php endforeach; ?>
            </user-orders-list>
        <?php endif; ?>
    </profile-section>

</page-user-profile>