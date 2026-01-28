<div class="page-header">
    <h1>Song Lyrics Management</h1>
    <p class="page-description">Manage your song lyrics collection</p>
</div>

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
        <button class="btn btn-primary">Add New Song</button>
    </div>
    
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Artist</th>
                    <th>Album</th>
                    <th>Genre</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($songs)): ?>
                    <tr>
                        <td colspan="8" class="text-center">
                            <p style="padding: 40px; color: #999;">No songs found. Run migrations and seeders first!</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($songs as $song): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($song['id']); ?></td>
                            <td><strong><?php echo htmlspecialchars($song['title']); ?></strong></td>
                            <td><?php echo htmlspecialchars($song['artist']); ?></td>
                            <td><?php echo htmlspecialchars($song['album'] ?? 'N/A'); ?></td>
                            <td>
                                <span class="badge badge-genre"><?php echo htmlspecialchars($song['genre'] ?? 'N/A'); ?></span>
                            </td>
                            <td>
                                <span class="badge badge-<?php echo $song['status'] === 'published' ? 'success' : 'warning'; ?>">
                                    <?php echo ucfirst($song['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($song['created_at'])); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="/music/show/<?php echo $song['id']; ?>" class="btn btn-sm btn-info">View</a>
                                    <button class="btn btn-sm btn-warning">Edit</button>
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
