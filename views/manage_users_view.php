<?php include 'includes/header.php'; ?>

<div class="layout-wrapper">
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <h2 class="mb-6"><i class="fa-solid fa-users"></i> Manage Users</h2>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <table style="width: 100%; text-align: left; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--border);">
                            <th style="padding: 1rem 0;">Username</th>
                            <th style="padding: 1rem 0;">Email</th>
                            <th style="padding: 1rem 0;">Role</th>
                            <th style="padding: 1rem 0;">Joined</th>
                            <th style="padding: 1rem 0; text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr style="border-bottom: 1px solid var(--border);">
                                <td style="padding: 1rem 0;"><strong><?= htmlspecialchars($u['username']) ?></strong></td>
                                <td style="padding: 1rem 0;"><?= htmlspecialchars($u['email']) ?></td>
                                <td style="padding: 1rem 0;">
                                    <span class="badge <?= $u['role'] === 'admin' ? 'badge-primary' : 'badge-secondary' ?>" style="text-transform: capitalize;">
                                        <?= htmlspecialchars($u['role']) ?>
                                    </span>
                                </td>
                                <td style="padding: 1rem 0;"><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                                <td style="padding: 1rem 0; text-align: right;">
                                    <?php if ($u['id'] !== $_SESSION['user_id']): ?>
                                    <form method="POST" style="display: inline-block; margin-right: 0.5rem;">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="target_user_id" value="<?= $u['id'] ?>">
                                        <input type="hidden" name="action" value="change_role">
                                        <select name="new_role" class="form-control" style="display: inline-block; width: auto; padding: 0.2rem;" onchange="this.form.submit()">
                                            <option value="member" <?= $u['role'] === 'member' ? 'selected' : '' ?>>Member</option>
                                            <option value="artist" <?= $u['role'] === 'artist' ? 'selected' : '' ?>>Artist</option>
                                            <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                        </select>
                                    </form>
                                    <form method="POST" style="display: inline-block;">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="target_user_id" value="<?= $u['id'] ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <button type="submit" class="btn btn-danger" style="padding: 0.3rem 0.6rem; font-size: 0.85rem;" title="Delete User" onclick="return confirm('Are you sure you want to delete this user? This will also delete their albums and reviews.');">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>
