<section class="dashboard-section">
    <div class="section-heading">
        <div>
            <p class="eyebrow-label">Summary</p>
            <h2>Dashboard Cards</h2>
        </div>

        <button class="ghost-button" type="button">
            <i class="fa-solid fa-sliders"></i>
            <span>Filter</span>
        </button>
    </div>

    <div class="dashboard-card-grid">
        <?php foreach ($dashboardCards as $card): ?>
            <article class="stat-card stat-card--<?php echo htmlspecialchars($card['tone'], ENT_QUOTES, 'UTF-8'); ?>">
                <div class="stat-card__header">
                    <div class="stat-card__icon">
                        <i class="fa-solid <?php echo htmlspecialchars($card['icon'], ENT_QUOTES, 'UTF-8'); ?>"></i>
                    </div>

                    <span class="stat-card__badge stat-card__badge--<?php echo htmlspecialchars($card['delta_type'], ENT_QUOTES, 'UTF-8'); ?>">
                        <i class="fa-solid <?php echo $card['delta_type'] === 'positive' ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down'; ?>"></i>
                        <?php echo htmlspecialchars($card['delta'], ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                </div>

                <div class="stat-card__body">
                    <p><?php echo htmlspecialchars($card['title'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <strong><?php echo htmlspecialchars($card['value'], ENT_QUOTES, 'UTF-8'); ?></strong>
                    <span><?php echo htmlspecialchars($card['note'], ENT_QUOTES, 'UTF-8'); ?></span>
                </div>

                <div class="stat-card__progress">
                    <div class="stat-card__progress-track">
                        <span style="width: <?php echo (int) $card['progress']; ?>%;"></span>
                    </div>
                    <small><?php echo (int) $card['progress']; ?>% toward target</small>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

