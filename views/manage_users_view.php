<?php include 'includes/header.php'; ?>

<div class="layout-wrapper">
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">

        <div class="section-header mb-6">
            <h2 class="section-title">
                <i class="fa-solid fa-users-gear"></i>
                Manage Users
            </h2>
            <span style="font-size:0.85rem; color:var(--text-faint);"><?= count($users) ?> users total</span>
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

        <div class="card no-hover" style="overflow:hidden;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:0.75rem;">
                                    <img src="uploads/avatars/<?= htmlspecialchars($u['avatar'] ?? '../assets/img/default.png') ?>"
                                         style="width:36px; height:36px; border-radius:50%; object-fit:cover; border:1px solid var(--glass-border);"
                                         onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($u['username']) ?>&background=7c3aed&color=fff&size=36'">
                                    <div>
                                        <div style="font-weight:600; font-size:0.875rem;"><?= htmlspecialchars($u['username']) ?></div>
                                        <?php if ($u['id'] == $_SESSION['user_id']): ?>
                                            <div style="font-size:0.72rem; color:var(--primary);">You</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td style="color:var(--text-muted); font-size:0.875rem;"><?= htmlspecialchars($u['email']) ?></td>
                            <td>
                                <span class="badge <?= $u['role'] === 'admin' ? 'badge-primary' : ($u['role'] === 'artist' ? 'badge-secondary' : 'badge-success') ?>"
                                      style="text-transform:capitalize;">
                                    <?= htmlspecialchars($u['role']) ?>
                                </span>
                            </td>
                            <td style="font-size:0.8rem; color:var(--text-faint); white-space:nowrap;">
                                <?= date('M d, Y', strtotime($u['created_at'])) ?>
                            </td>
                            <td style="text-align:right;">
                                <?php if ($u['id'] !== $_SESSION['user_id']): ?>
                                    <div style="display:inline-flex; gap:0.4rem; align-items:center;">
                                        <form method="POST" style="display:inline-block;">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="target_user_id" value="<?= $u['id'] ?>">
                                            <input type="hidden" name="action" value="change_role">
                                            <select name="new_role" class="form-control"
                                                    style="width:auto; padding:0.3rem 2rem 0.3rem 0.7rem; font-size:0.82rem; height:auto;"
                                                    onchange="this.form.submit()">
                                                <option value="member"  <?= $u['role'] === 'member'  ? 'selected' : '' ?>>Member</option>
                                                <option value="artist"  <?= $u['role'] === 'artist'  ? 'selected' : '' ?>>Artist</option>
                                                <option value="admin"   <?= $u['role'] === 'admin'   ? 'selected' : '' ?>>Admin</option>
                                            </select>
                                        </form>
                                        <form method="POST" style="display:inline-block;">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="target_user_id" value="<?= $u['id'] ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <button type="submit" class="btn btn-danger"
                                                    style="padding:0.3rem 0.65rem; font-size:0.8rem;" title="Delete User"
                                                    onclick="return confirm('Delete this user? This will also delete all their albums and reviews.');">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    <span style="font-size:0.78rem; color:var(--text-faint);">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </main>
</div>

<?php include 'includes/footer.php'; ?>
