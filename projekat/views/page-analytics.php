<?php
$daily_labels = [];
$daily_values = [];
foreach ($daily_sales as $day) {
    $daily_labels[] = date('d.m.', strtotime($day['order_date']));
    $daily_values[] = (float)$day['daily_revenue'];
}

$cat_labels = [];
$cat_values = [];
foreach ($category_sales as $cat) {
    $cat_labels[] = $cat['category_name'];
    $cat_values[] = (float)$cat['category_revenue'];
}
?>

<page-analytics>

    <analytics-header>
        <h1>Analytics — <?= htmlspecialchars($restaurant['name']) ?></h1>
        <a href="<?= FILE_INDEX ?>?module=restaurant&id=<?= (int)$restaurant['id'] ?>" class="button-primary gray">Back</a>
    </analytics-header>

    <stats-grid>
        <stats-card>
            <span>Total Revenue</span>
            <strong class="green"><?= number_format($stats['total_revenue'], 2) ?> RSD</strong>
        </stats-card>

        <stats-card>
            <span>Total Orders</span>
            <strong><?= (int)$stats['total_orders'] ?></strong>
        </stats-card>

        <stats-card>
            <span>Average Order</span>
            <strong><?= number_format($stats['average_order_value'], 2) ?> RSD</strong>
        </stats-card>

        <stats-card>
            <span>Cancelled Orders</span>
            <strong class="red"><?= (int)$stats['cancelled_orders'] ?></strong>
        </stats-card>
    </stats-grid>

    <charts-grid>
        <analytics-card>
            <h2>Daily Revenue (Last 7 Days)</h2>
            <chart-box>
                <canvas id="dailySalesChart"
                    data-labels="<?= htmlspecialchars(json_encode($daily_labels)) ?>"
                    data-values="<?= htmlspecialchars(json_encode($daily_values)) ?>">
                </canvas>
            </chart-box>
        </analytics-card>

        <analytics-card>
            <h2>Revenue by Category</h2>
            <chart-box>
                <canvas id="categoryChart"
                    data-labels="<?= htmlspecialchars(json_encode($cat_labels)) ?>"
                    data-values="<?= htmlspecialchars(json_encode($cat_values)) ?>">
                </canvas>
            </chart-box>
        </analytics-card>
    </charts-grid>

    <analytics-card>
        <h2>Top 5 Products</h2>

        <?php if (empty($top_products)): ?>
            <p>No sales data available yet.</p>
        <?php else: ?>
            <table class="analytics-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Sold</th>
                        <th>Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($top_products as $index => $prod): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($prod['product_name']) ?></td>
                            <td><?= (int)$prod['total_sold'] ?> pcs</td>
                            <td class="green"><strong><?= number_format($prod['product_revenue'], 2) ?> RSD</strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </analytics-card>

</page-analytics>