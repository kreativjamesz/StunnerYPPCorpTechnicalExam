<div class="page-header">
    <h1>Song Lyrics Management</h1>
    <p class="page-description">Manage your song lyrics collection</p>
</div>

<?php 
$success = Helper::getFlash('success');
$error = Helper::getFlash('error');
if ($success): ?>
    <div class="alert alert-success">
        <?php echo htmlspecialchars($success); ?>
    </div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-error">
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">🎵</div>
        <div class="stat-info">
            <div class="stat-value"><?php echo $stats['total']; ?></div>
            <div class="stat-label">Total Songs</div>
        </div>
    </div>
    <div class="stat-card stat-published">
        <div class="stat-icon">✅</div>
        <div class="stat-info">
            <div class="stat-value"><?php echo $stats['published']; ?></div>
            <div class="stat-label">Published</div>
        </div>
    </div>
    <div class="stat-card stat-draft">
        <div class="stat-icon">📝</div>
        <div class="stat-info">
            <div class="stat-value"><?php echo $stats['draft']; ?></div>
            <div class="stat-label">Draft</div>
        </div>
    </div>
    <div class="stat-card stat-artists">
        <div class="stat-icon">👤</div>
        <div class="stat-info">
            <div class="stat-value"><?php echo count($stats['by_artist']); ?></div>
            <div class="stat-label">Artists</div>
        </div>
    </div>
</div>

<!-- Songs Table -->
<div class="content-card">
    <div class="card-header">
        <h2>All Songs</h2>
        <a href="/music/create" class="btn btn-primary">Add New Song</a>
    </div>
    
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Artist</th>
                    <th>Date Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($songs)): ?>
                    <tr>
                        <td colspan="4" class="text-center">
                            <p style="padding: 40px; color: #999;">No songs found. <a href="/music/create">Create your first song</a>!</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($songs as $song): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($song['title']); ?></strong></td>
                            <td><?php echo htmlspecialchars($song['artist']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($song['created_at'])); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="/music/show/<?php echo $song['id']; ?>" class="btn btn-sm btn-info">View</a>
                                    <a href="/music/edit/<?php echo $song['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="/music/delete/<?php echo $song['id']; ?>" class="btn btn-sm btn-danger">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination Component -->
    <?php if (isset($pagination)): ?>
        <?php require_once __DIR__ . '/../components/pagination.php'; ?>
    <?php endif; ?>
</div>
