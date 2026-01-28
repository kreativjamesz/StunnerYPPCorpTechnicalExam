<div class="page-header">
    <a href="/music" class="back-link">← Back to Songs</a>
    <h1><?php echo htmlspecialchars($song['title']); ?></h1>
    <p class="page-description">by <?php echo htmlspecialchars($song['artist']); ?></p>
</div>

<div class="content-grid">
    <!-- Song Details -->
    <div class="content-card">
        <div class="card-header">
            <h2>Song Information</h2>
            <span class="badge badge-<?php echo $song['status'] === 'published' ? 'success' : 'warning'; ?>">
                <?php echo ucfirst($song['status']); ?>
            </span>
        </div>
        <div class="card-body">
            <div class="info-row">
                <label>Title:</label>
                <span><?php echo htmlspecialchars($song['title']); ?></span>
            </div>
            <div class="info-row">
                <label>Artist:</label>
                <span><?php echo htmlspecialchars($song['artist']); ?></span>
            </div>
            <div class="info-row">
                <label>Album:</label>
                <span><?php echo htmlspecialchars($song['album'] ?? 'N/A'); ?></span>
            </div>
            <div class="info-row">
                <label>Genre:</label>
                <span class="badge badge-genre"><?php echo htmlspecialchars($song['genre'] ?? 'N/A'); ?></span>
            </div>
            <div class="info-row">
                <label>Created:</label>
                <span><?php echo date('F j, Y g:i A', strtotime($song['created_at'])); ?></span>
            </div>
            <div class="info-row">
                <label>Updated:</label>
                <span><?php echo date('F j, Y g:i A', strtotime($song['updated_at'])); ?></span>
            </div>
        </div>
    </div>

    <!-- Lyrics -->
    <div class="content-card lyrics-card">
        <div class="card-header">
            <h2>Lyrics</h2>
        </div>
        <div class="card-body">
            <div class="lyrics-content">
                <?php echo nl2br(htmlspecialchars($song['lyrics'])); ?>
            </div>
        </div>
    </div>
</div>

<div class="action-bar">
    <a href="/music/edit/<?php echo $song['id']; ?>" class="btn btn-primary">Edit Song</a>
    <a href="/music/delete/<?php echo $song['id']; ?>" class="btn btn-danger">Delete Song</a>
    <a href="/music" class="btn btn-secondary">Back to List</a>
</div>
