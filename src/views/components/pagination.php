<?php
/**
 * Reusable Pagination Component
 * Usage: include this file and pass $pagination object
 */

if (!isset($pagination) || !($pagination instanceof Pagination)) {
    return;
}

$totalPages = $pagination->getTotalPages();
$currentPage = $pagination->getCurrentPage();
$itemsPerPage = $pagination->getItemsPerPage();
$allowedPerPage = [5, 10, 25, 50, 100];
?>

<div class="pagination-wrapper">
    <!-- Pagination Info & Controls -->
    <div class="pagination-controls">
        <div class="pagination-info">
            <span><?php echo $pagination->getInfoText(); ?></span>
        </div>
        
        <!-- Pagination Navigation (Center) -->
        <?php if ($totalPages > 1): ?>
            <nav class="pagination-nav" aria-label="Pagination">
                <ul class="pagination">
                    <!-- Previous Button -->
                    <li class="page-item <?php echo !$pagination->hasPrevious() ? 'disabled' : ''; ?>">
                        <a class="page-link" href="<?php echo $pagination->hasPrevious() ? $pagination->buildUrl($pagination->getPreviousPage()) : '#'; ?>" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                    
                    <!-- Page Numbers -->
                    <?php foreach ($pagination->getPageNumbers() as $pageNum): ?>
                        <?php if ($pageNum === '...'): ?>
                            <li class="page-item disabled">
                                <span class="page-link">...</span>
                            </li>
                        <?php else: ?>
                            <li class="page-item <?php echo $pageNum == $currentPage ? 'active' : ''; ?>">
                                <a class="page-link" href="<?php echo $pagination->buildUrl($pageNum); ?>">
                                    <?php echo $pageNum; ?>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    
                    <!-- Next Button -->
                    <li class="page-item <?php echo !$pagination->hasNext() ? 'disabled' : ''; ?>">
                        <a class="page-link" href="<?php echo $pagination->hasNext() ? $pagination->buildUrl($pagination->getNextPage()) : '#'; ?>" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
        
        <div class="pagination-actions">
            <!-- Rows per page dropdown -->
            <div class="per-page-selector">
                <label for="perPageSelect">Rows per page:</label>
                <select id="perPageSelect" class="per-page-select" onchange="changePerPage(this.value)">
                    <?php foreach ($allowedPerPage as $option): ?>
                        <option value="<?php echo $option; ?>" <?php echo $itemsPerPage == $option ? 'selected' : ''; ?>>
                            <?php echo $option; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>
</div>

<script>
function changePerPage(value) {
    const url = new URL(window.location.href);
    url.searchParams.set('per_page', value);
    url.searchParams.set('page', '1'); // Reset to first page
    window.location.href = url.toString();
}
</script>
