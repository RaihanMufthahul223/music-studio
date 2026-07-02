<?php include 'includes/header.php'; ?>

<div class="layout-wrapper">
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">

        <div class="section-header mb-6">
            <h2 class="section-title">
                <i class="fa-solid fa-shield-halved"></i>
                Review Moderation
            </h2>
            <div style="display:flex; gap:0.5rem;">
                <a href="index.php?page=admin_reviews&filter=flagged"
                   class="btn <?= $filter === 'flagged' ? 'btn-primary' : 'btn-ghost' ?>" style="font-size:0.85rem;">
                    <i class="fa-solid fa-flag"></i> Flagged
                </a>
                <a href="index.php?page=admin_reviews&filter=all"
                   class="btn <?= $filter === 'all' ? 'btn-primary' : 'btn-ghost' ?>" style="font-size:0.85rem;">
                    <i class="fa-solid fa-list"></i> All Reviews
                </a>
            </div>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (count($reviews) > 0): ?>
            <div class="card no-hover" style="overflow:hidden;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Album</th>
                            <th>Rating</th>
                            <th>Content</th>
                            <th>Status</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reviews as $rev): ?>
                            <tr>
                                <td>
                                    <strong style="font-size:0.875rem;"><?= htmlspecialchars($rev['username']) ?></strong>
                                </td>
                                <td>
                                    <a href="index.php?page=album_detail&id=<?= $rev['album_id'] ?>"
                                       style="color:var(--primary); font-size:0.875rem; font-weight:500;">
                                        <?= htmlspecialchars($rev['album_title']) ?>
                                    </a>
                                </td>
                                <td>
                                    <span class="stars" style="font-size:0.8rem;">
                                        <?= str_repeat('<i class="fa-solid fa-star"></i>', $rev['rating']) ?>
                                    </span>
                                </td>
                                <td style="max-width:280px; font-size:0.875rem; color:var(--text-muted);">
                                    <?= htmlspecialchars(mb_substr($rev['content'], 0, 100)) ?><?= mb_strlen($rev['content']) > 100 ? '…' : '' ?>
                                </td>
                                <td>
                                    <?php if ($rev['flagged']): ?>
                                        <span class="badge badge-danger">
                                            <i class="fa-solid fa-flag" style="font-size:0.6rem;"></i> Flagged
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-success">
                                            <i class="fa-solid fa-circle-check" style="font-size:0.6rem;"></i> OK
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align:right;">
                                    <form method="POST" style="display:inline-flex; gap:0.4rem;">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="review_id" value="<?= $rev['id'] ?>">
                                        <?php if ($rev['flagged']): ?>
                                            <button type="submit" name="action" value="unflag"
                                                class="btn btn-ghost" style="padding:0.3rem 0.65rem; font-size:0.8rem;" title="Clear Flag">
                                                <i class="fa-solid fa-check"></i>
                                            </button>
                                        <?php endif; ?>
                                        <button type="submit" name="action" value="delete"
                                            class="btn btn-danger" style="padding:0.3rem 0.65rem; font-size:0.8rem;" title="Delete Review"
                                            onclick="return confirm('Delete this review?');">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <span class="empty-state-icon"><i class="fa-solid fa-shield-check"></i></span>
                <h3>All clear!</h3>
                <p>No reviews found for this filter.</p>
            </div>
        <?php endif; ?>

    </main>
</div>

<?php include 'includes/footer.php'; ?>
