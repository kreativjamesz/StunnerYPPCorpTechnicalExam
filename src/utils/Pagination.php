<?php
/**
 * Pagination Helper Class
 * Handles pagination calculations and data
 */

class Pagination {
    private $totalItems;
    private $itemsPerPage;
    private $currentPage;
    private $baseUrl;
    
    public function __construct($totalItems, $itemsPerPage = 10, $currentPage = 1, $baseUrl = '') {
        $this->totalItems = (int)$totalItems;
        $this->itemsPerPage = (int)$itemsPerPage;
        $this->currentPage = max(1, (int)$currentPage);
        $this->baseUrl = $baseUrl;
    }
    
    /**
     * Get total number of pages
     */
    public function getTotalPages() {
        return $this->totalItems > 0 ? ceil($this->totalItems / $this->itemsPerPage) : 1;
    }
    
    /**
     * Get current page
     */
    public function getCurrentPage() {
        return $this->currentPage;
    }
    
    /**
     * Get items per page
     */
    public function getItemsPerPage() {
        return $this->itemsPerPage;
    }
    
    /**
     * Get total items
     */
    public function getTotalItems() {
        return $this->totalItems;
    }
    
    /**
     * Get offset for database query
     */
    public function getOffset() {
        return ($this->currentPage - 1) * $this->itemsPerPage;
    }
    
    /**
     * Get limit for database query
     */
    public function getLimit() {
        return $this->itemsPerPage;
    }
    
    /**
     * Get starting item number (for display)
     */
    public function getStartItem() {
        if ($this->totalItems === 0) {
            return 0;
        }
        return $this->getOffset() + 1;
    }
    
    /**
     * Get ending item number (for display)
     */
    public function getEndItem() {
        $end = $this->getOffset() + $this->itemsPerPage;
        return min($end, $this->totalItems);
    }
    
    /**
     * Check if there's a previous page
     */
    public function hasPrevious() {
        return $this->currentPage > 1;
    }
    
    /**
     * Check if there's a next page
     */
    public function hasNext() {
        return $this->currentPage < $this->getTotalPages();
    }
    
    /**
     * Get previous page number
     */
    public function getPreviousPage() {
        return max(1, $this->currentPage - 1);
    }
    
    /**
     * Get next page number
     */
    public function getNextPage() {
        return min($this->getTotalPages(), $this->currentPage + 1);
    }
    
    /**
     * Get page numbers to display (with ellipsis)
     */
    public function getPageNumbers($maxPages = 7) {
        $totalPages = $this->getTotalPages();
        $current = $this->currentPage;
        $pages = [];
        
        if ($totalPages <= $maxPages) {
            // Show all pages if total is less than max
            for ($i = 1; $i <= $totalPages; $i++) {
                $pages[] = $i;
            }
        } else {
            // Show pages with ellipsis
            if ($current <= 3) {
                // Show first pages
                for ($i = 1; $i <= 5; $i++) {
                    $pages[] = $i;
                }
                $pages[] = '...';
                $pages[] = $totalPages;
            } elseif ($current >= $totalPages - 2) {
                // Show last pages
                $pages[] = 1;
                $pages[] = '...';
                for ($i = $totalPages - 4; $i <= $totalPages; $i++) {
                    $pages[] = $i;
                }
            } else {
                // Show middle pages
                $pages[] = 1;
                $pages[] = '...';
                for ($i = $current - 1; $i <= $current + 1; $i++) {
                    $pages[] = $i;
                }
                $pages[] = '...';
                $pages[] = $totalPages;
            }
        }
        
        return $pages;
    }
    
    /**
     * Build URL with pagination parameters
     */
    public function buildUrl($page, $perPage = null) {
        $url = $this->baseUrl;
        $params = [];
        
        if ($page > 1) {
            $params['page'] = $page;
        }
        
        if ($perPage && $perPage != 10) {
            $params['per_page'] = $perPage;
        } elseif ($this->itemsPerPage != 10) {
            $params['per_page'] = $this->itemsPerPage;
        }
        
        if (!empty($params)) {
            $url .= (strpos($url, '?') !== false ? '&' : '?') . http_build_query($params);
        }
        
        return $url;
    }
    
    /**
     * Get pagination info text
     */
    public function getInfoText() {
        if ($this->totalItems === 0) {
            return 'No entries found';
        }
        
        $start = $this->getStartItem();
        $end = $this->getEndItem();
        $total = $this->totalItems;
        
        return "Showing $start to $end of $total entries";
    }
}
