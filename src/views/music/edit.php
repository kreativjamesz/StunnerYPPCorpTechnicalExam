<div class="page-header">
    <a href="/music" class="back-link">← Back to Songs</a>
    <h1>Edit Song</h1>
    <p class="page-description">Update song information</p>
</div>

<?php if (isset($errors['general'])): ?>
    <div class="alert alert-error">
        <?php echo htmlspecialchars($errors['general']); ?>
    </div>
<?php endif; ?>

<div class="content-card">
    <form method="POST" action="/music/edit/<?php echo $song['id']; ?>" class="song-form">
        <div class="form-group">
            <label for="title">Title <span class="required">*</span></label>
            <input 
                type="text" 
                id="title" 
                name="title" 
                class="form-control <?php echo isset($errors['title']) ? 'error' : ''; ?>"
                value="<?php echo htmlspecialchars($song['title']); ?>"
                required
            >
            <?php if (isset($errors['title'])): ?>
                <span class="error-message"><?php echo htmlspecialchars($errors['title']); ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="artist">Artist <span class="required">*</span></label>
            <input 
                type="text" 
                id="artist" 
                name="artist" 
                class="form-control <?php echo isset($errors['artist']) ? 'error' : ''; ?>"
                value="<?php echo htmlspecialchars($song['artist']); ?>"
                required
            >
            <?php if (isset($errors['artist'])): ?>
                <span class="error-message"><?php echo htmlspecialchars($errors['artist']); ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="lyrics">Lyrics <span class="required">*</span></label>
            <textarea 
                id="lyrics" 
                name="lyrics" 
                class="form-control <?php echo isset($errors['lyrics']) ? 'error' : ''; ?>"
                rows="15"
                required
            ><?php echo htmlspecialchars($song['lyrics']); ?></textarea>
            <?php if (isset($errors['lyrics'])): ?>
                <span class="error-message"><?php echo htmlspecialchars($errors['lyrics']); ?></span>
            <?php endif; ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Song</button>
            <a href="/music" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
