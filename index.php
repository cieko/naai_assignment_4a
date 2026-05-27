<?php
$pageTitle = 'Admin';
$currentDate = date('F j, Y');

$sidebarMenu = [
    ['label' => 'Overview', 'icon' => 'fa-chart-pie', 'active' => true],
    ['label' => 'Analytics', 'icon' => 'fa-chart-line', 'active' => false],
    ['label' => 'Orders', 'icon' => 'fa-bag-shopping', 'active' => false],
    ['label' => 'Customers', 'icon' => 'fa-users', 'active' => false],
    ['label' => 'Reports', 'icon' => 'fa-file-lines', 'active' => false],
    ['label' => 'Messages', 'icon' => 'fa-comments', 'active' => false],
    ['label' => 'Settings', 'icon' => 'fa-gear', 'active' => false],
];

$performanceHighlights = [
    ['value' => '24', 'label' => 'Active projects'],
    ['value' => '1.8h', 'label' => 'Avg. response'],
    ['value' => '99.7%', 'label' => 'SLA uptime'],
];

$dashboardCards = [
    [
        'title' => 'Monthly Revenue',
        'value' => 'Rs. 48,200',
        'delta' => '+12.4%',
        'delta_type' => 'positive',
        'note' => 'Compared to last month',
        'icon' => 'fa-indian-rupee-sign',
        'tone' => 'blue',
        'progress' => 78,
    ],
    [
        'title' => 'New Orders',
        'value' => '1,284',
        'delta' => '+8.1%',
        'delta_type' => 'positive',
        'note' => 'Orders captured this week',
        'icon' => 'fa-cart-plus',
        'tone' => 'amber',
        'progress' => 64,
    ],
    [
        'title' => 'Conversion Rate',
        'value' => '6.84%',
        'delta' => '+1.2%',
        'delta_type' => 'positive',
        'note' => 'Visitors turning into leads',
        'icon' => 'fa-bolt',
        'tone' => 'emerald',
        'progress' => 89,
    ],
    [
        'title' => 'Open Tickets',
        'value' => '18',
        'delta' => '-4 today',
        'delta_type' => 'negative',
        'note' => 'Support issues still in queue',
        'icon' => 'fa-headset',
        'tone' => 'rose',
        'progress' => 41,
    ],
];

$recentOrders = [
    [
        'order_id' => '#3012',
        'client' => 'Rahul Sharma',
        'project' => 'Mobile App Redesign',
        'status' => 'In Progress',
        'amount' => 'Rs. 4,820',
        'due_date' => 'May 29, 2026',
    ],
    [
        'order_id' => '#3009',
        'client' => 'Priya Verma',
        'project' => 'Marketing Dashboard',
        'status' => 'Review',
        'amount' => 'Rs. 3,150',
        'due_date' => 'May 30, 2026',
    ],
    [
        'order_id' => '#3004',
        'client' => 'Arjun Mehta',
        'project' => 'Inventory Portal',
        'status' => 'Completed',
        'amount' => 'Rs. 6,420',
        'due_date' => 'June 2, 2026',
    ],
    [
        'order_id' => '#2998',
        'client' => 'Neha Kapoor',
        'project' => 'Support Center Revamp',
        'status' => 'Pending',
        'amount' => 'Rs. 2,740',
        'due_date' => 'June 4, 2026',
    ],
    [
        'order_id' => '#2987',
        'client' => 'Vikram Iyer',
        'project' => 'Subscription Report Suite',
        'status' => 'Completed',
        'amount' => 'Rs. 5,960',
        'due_date' => 'June 6, 2026',
    ],
];

$activityFeed = [
    ['title' => 'Finance report approved by operations', 'time' => '12 min ago', 'icon' => 'fa-circle-check'],
    ['title' => '4 new support tickets assigned', 'time' => '28 min ago', 'icon' => 'fa-ticket'],
    ['title' => 'Warehouse sync completed successfully', 'time' => '54 min ago', 'icon' => 'fa-rotate'],
    ['title' => 'Campaign assets uploaded by design team', 'time' => '1 hr ago', 'icon' => 'fa-cloud-arrow-up'],
];

$resourceUsage = [
    ['label' => 'Storage usage', 'value' => '72%', 'progress' => 72, 'tone' => 'blue'],
    ['label' => 'Team capacity', 'value' => '58%', 'progress' => 58, 'tone' => 'emerald'],
    ['label' => 'Automation rules', 'value' => '84%', 'progress' => 84, 'tone' => 'amber'],
];

require __DIR__ . '/partials/head.php';
?>
<div class="dashboard-shell">
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <?php require __DIR__ . '/partials/sidebar.php'; ?>

    <div class="dashboard-main-area">
        <?php require __DIR__ . '/partials/topbar.php'; ?>

        <main class="dashboard-content">
            <?php require __DIR__ . '/partials/page-intro.php'; ?>
            <?php require __DIR__ . '/partials/dashboard-cards.php'; ?>
            <?php require __DIR__ . '/partials/table-section.php'; ?>
        </main>

        <?php require __DIR__ . '/partials/footer.php'; ?>
    </div>
</div>

<script src="assets/js/dashboard.js"></script>
</body>
</html>
