<section class="dashboard-panels">
    <article class="panel-card panel-card--table">
        <div class="section-heading section-heading--tight">
            <div>
                <p class="eyebrow-label">Recent Work</p>
                <h2>Orders and project status</h2>
            </div>

            <button class="ghost-button" type="button">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>Export</span>
            </button>
        </div>

        <div class="table-wrapper">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Client</th>
                        <th>Project</th>
                        <th>Status</th>
                        <th>Amount</th>
                        <th>Due Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $order): ?>
                        <?php $statusClass = strtolower(str_replace(' ', '-', $order['status'])); ?>
                        <tr>
                            <td data-label="Order"><?php echo htmlspecialchars($order['order_id'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td data-label="Client"><?php echo htmlspecialchars($order['client'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td data-label="Project"><?php echo htmlspecialchars($order['project'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td data-label="Status">
                                <span class="status-badge status-badge--<?php echo htmlspecialchars($statusClass, ENT_QUOTES, 'UTF-8'); ?>">
                                    <?php echo htmlspecialchars($order['status'], ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            </td>
                            <td data-label="Amount"><?php echo htmlspecialchars($order['amount'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td data-label="Due Date"><?php echo htmlspecialchars($order['due_date'], ENT_QUOTES, 'UTF-8'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </article>

    <aside class="panel-sidebar">
        <article class="panel-card">
            <div class="section-heading section-heading--tight">
                <div>
                    <p class="eyebrow-label">Activity Feed</p>
                    <h2>Latest updates</h2>
                </div>
            </div>

            <div class="activity-list">
                <?php foreach ($activityFeed as $activity): ?>
                    <article class="activity-item">
                        <span class="activity-item__icon">
                            <i class="fa-solid <?php echo htmlspecialchars($activity['icon'], ENT_QUOTES, 'UTF-8'); ?>"></i>
                        </span>
                        <div class="activity-item__content">
                            <strong><?php echo htmlspecialchars($activity['title'], ENT_QUOTES, 'UTF-8'); ?></strong>
                            <span><?php echo htmlspecialchars($activity['time'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </article>

        <article class="panel-card">
            <div class="section-heading section-heading--tight">
                <div>
                    <p class="eyebrow-label">Usage Overview</p>
                    <h2>Resource health</h2>
                </div>
            </div>

            <div class="usage-list">
                <?php foreach ($resourceUsage as $usage): ?>
                    <div class="usage-item">
                        <div class="usage-item__meta">
                            <span><?php echo htmlspecialchars($usage['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <strong><?php echo htmlspecialchars($usage['value'], ENT_QUOTES, 'UTF-8'); ?></strong>
                        </div>
                        <div class="usage-item__track">
                            <span class="usage-item__bar usage-item__bar--<?php echo htmlspecialchars($usage['tone'], ENT_QUOTES, 'UTF-8'); ?>" style="width: <?php echo (int) $usage['progress']; ?>%;"></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </article>
    </aside>
</section>
