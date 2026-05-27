<section class="page-intro">
    <div class="page-intro__content">
        <p class="eyebrow-label">Today - <?php echo htmlspecialchars($currentDate, ENT_QUOTES, 'UTF-8'); ?></p>
        <h2>Welcome to the admin dashboard</h2>
        <p>This page shows a simple summary of reports, orders, and team activity.</p>

        <div class="page-intro__actions">
            <button class="primary-button" type="button">
                <i class="fa-solid fa-file-arrow-down"></i>
                <span>Download Report</span>
            </button>

            <button class="secondary-button" type="button">
                <i class="fa-solid fa-user-plus"></i>
                <span>Add User</span>
            </button>
        </div>
    </div>

    <div class="page-intro__highlights">
        <?php foreach ($performanceHighlights as $highlight): ?>
            <article class="highlight-card">
                <strong><?php echo htmlspecialchars($highlight['value'], ENT_QUOTES, 'UTF-8'); ?></strong>
                <span><?php echo htmlspecialchars($highlight['label'], ENT_QUOTES, 'UTF-8'); ?></span>
            </article>
        <?php endforeach; ?>
    </div>
</section>
