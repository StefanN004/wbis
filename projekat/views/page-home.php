<page-home>

    <h1>Food</h1>

    <restaurants-list>
        <?php foreach ($restaurants as $restaurant): ?>
            <?php if ($restaurant['is_active']): ?>
            <restaurant-card>
                <a href="?module=restaurant&id=<?= $restaurant['id'] ?>">
                    <img src="<?= htmlspecialchars($restaurant['image_path']) ?>" alt="Restaurant">

                    <restaurant-info>
                        <h3><?= htmlspecialchars($restaurant['name']) ?></h3>
                    </restaurant-info>
                </a>
            </restaurant-card>
            <?php endif; ?>
        <?php endforeach; ?>
    </restaurants-list>

</page-home>