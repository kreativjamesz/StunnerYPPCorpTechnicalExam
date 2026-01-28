<div class="page-header">
    <a href="/music" class="back-link">← Back to Songs</a>
    <h1>Delete Song</h1>
    <p class="page-description">Are you sure you want to delete this song?</p>
</div>

<div class="content-card">
    <div class="delete-warning">
        <h2><?php echo htmlspecialchars($song['title']); ?></h2>
        <p><strong>Artist:</strong> <?php echo htmlspecialchars($song['artist']); ?></p>
        <p><strong>Created:</strong> <?php echo date('F j, Y', strtotime($song['created_at'])); ?></p>
        
        <div class="warning-box">
            <strong>⚠️ Warning:</strong> This action cannot be undone. The song will be permanently deleted.
        </div>
    </div>

    <form method="POST" action="/music/delete/<?php echo $song['id']; ?>" class="delete-form">
        <div class="form-actions">
            <button type="submit" class="btn btn-danger">Yes, Delete Song</button>
            <a href="/music" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
