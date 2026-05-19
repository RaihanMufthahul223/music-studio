<?php include 'includes/header.php'; ?>

<div class="layout-wrapper">
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <div class="flex justify-between items-center mb-6">
            <h2><i class="fa-solid fa-flag"></i> Review Moderation</h2>
            <div>
                <a href="index.php?page=admin_reviews&filter=flagged" class="btn <?= $filter === 'flagged' ? 'btn-primary' : 'btn-outline' ?>">Flagged</a>
                <a href="index.php?page=admin_reviews&filter=all" class="btn <?= $filter === 'all' ? 'btn-primary' : 'btn-outline' ?>">All Reviews</a>
            </div>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <?php if (count($reviews) > 0): ?>
                    <table style="width: 100%; text-align: left; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 2px solid var(--border);">
                                <th style="padding: 1rem 0;">User</th>
                                <th style="padding: 1rem 0;">Album</th>
                                <th style="padding: 1rem 0;">Rating</th>
                                <th style="padding: 1rem 0;">Content</th>
                                <th style="padding: 1rem 0; text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reviews as $rev): ?>
                                <tr style="border-bottom: 1px solid var(--border);">
                                    <td style="padding: 1rem 0;"><strong><?= htmlspecialchars($rev['username']) ?></strong></td>
                                    <td style="padding: 1rem 0;"><?= htmlspecialchars($rev['album_title']) ?></td>
                                    <td style="padding: 1rem 0;">
                                        <div class="stars" style="font-size: 0.8rem;">
                                            <?= str_repeat('<i class="fa-solid fa-star"></i>', $rev['rating']) ?>
                                        </div>
                                    </td>
                                    <td style="padding: 1rem 0; max-width: 300px;">
                                        <?= nl2br(htmlspecialchars($rev['content'])) ?>
                                        <?php if ($rev['flagged']): ?>
                                            <span class="badge badge-secondary" style="margin-top: 0.5rem; display: inline-block;">Flagged</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="padding: 1rem 0; text-align: right;">
                                        <form method="POST" style="display: inline-block;">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="review_id" value="<?= $rev['id'] ?>">
                                            <?php if ($rev['flagged']): ?>
                                                <button type="submit" name="action" value="unflag" class="btn btn-outline" style="padding: 0.3rem 0.6rem; font-size: 0.85rem;" title="Clear Flag">
                                                    <i class="fa-solid fa-check"></i>
                                                </button>
                                            <?php endif; ?>
                                            <button type="submit" name="action" value="delete" class="btn btn-danger" style="padding: 0.3rem 0.6rem; font-size: 0.85rem;" title="Delete Review" onclick="return confirm('Are you sure you want to delete this review?');">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-center text-muted">No reviews found in this filter.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>
