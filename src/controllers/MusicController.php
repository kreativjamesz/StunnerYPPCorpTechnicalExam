<?php
/**
 * Music Controller
 * Handles music/song lyrics requests
 */

require_once __DIR__ . '/../models/Music.php';

class MusicController {
    
    public function indexAction() {
        require_once __DIR__ . '/../utils/Pagination.php';
        
        $musicModel = new Music();
        
        // Get pagination parameters
        $page = max(1, (int)Helper::getGet('page', 1));
        $perPage = (int)Helper::getGet('per_page', 10);
        
        // Validate per_page (allowed: 5, 10, 25, 50, 100)
        $allowedPerPage = [5, 10, 25, 50, 100];
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 10;
        }
        
        // Get total count
        $totalItems = $musicModel->countAll();
        
        // Create pagination
        $pagination = new Pagination($totalItems, $perPage, $page, '/music');
        
        // Get paginated songs
        $songs = $musicModel->findAll($pagination->getLimit(), $pagination->getOffset());
        
        // Get stats
        $stats = $musicModel->getStats();
        
        $data = [
            'title' => 'Song Lyrics - Dashboard',
            'songs' => $songs,
            'stats' => $stats,
            'pagination' => $pagination
        ];
        
        $this->render('music/index', $data);
    }
    
    public function createAction() {
        $errors = [];
        $data = [
            'title' => 'Add New Song',
            'errors' => $errors
        ];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim(Helper::getPost('title', ''));
            $artist = trim(Helper::getPost('artist', ''));
            $lyrics = trim(Helper::getPost('lyrics', ''));
            
            // Validation
            if (empty($title)) {
                $errors['title'] = 'Title is required';
            }
            if (empty($artist)) {
                $errors['artist'] = 'Artist is required';
            }
            if (empty($lyrics)) {
                $errors['lyrics'] = 'Lyrics is required';
            }
            
            if (empty($errors)) {
                $musicModel = new Music();
                $songData = [
                    'title' => $title,
                    'artist' => $artist,
                    'lyrics' => $lyrics,
                    'status' => 'published'
                ];
                
                $id = $musicModel->create($songData);
                
                if ($id) {
                    Helper::setFlash('success', 'Song created successfully!');
                    Helper::redirect('/music');
                    return;
                } else {
                    $errors['general'] = 'Failed to create song. Please try again.';
                }
            }
            
            $data['errors'] = $errors;
            $data['old'] = [
                'title' => $title,
                'artist' => $artist,
                'lyrics' => $lyrics
            ];
        }
        
        $this->render('music/create', $data);
    }
    
    public function editAction($id = null) {
        if (!$id) {
            Helper::redirect('/music');
            return;
        }
        
        $musicModel = new Music();
        $song = $musicModel->findById($id);
        
        if (!$song) {
            Helper::setFlash('error', 'Song not found');
            Helper::redirect('/music');
            return;
        }
        
        $errors = [];
        $data = [
            'title' => 'Edit Song',
            'song' => $song,
            'errors' => $errors
        ];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim(Helper::getPost('title', ''));
            $artist = trim(Helper::getPost('artist', ''));
            $lyrics = trim(Helper::getPost('lyrics', ''));
            
            // Validation
            if (empty($title)) {
                $errors['title'] = 'Title is required';
            }
            if (empty($artist)) {
                $errors['artist'] = 'Artist is required';
            }
            if (empty($lyrics)) {
                $errors['lyrics'] = 'Lyrics is required';
            }
            
            if (empty($errors)) {
                $songData = [
                    'title' => $title,
                    'artist' => $artist,
                    'lyrics' => $lyrics
                ];
                
                $success = $musicModel->update($id, $songData);
                
                if ($success) {
                    Helper::setFlash('success', 'Song updated successfully!');
                    Helper::redirect('/music');
                    return;
                } else {
                    $errors['general'] = 'Failed to update song. Please try again.';
                }
            }
            
            $data['errors'] = $errors;
            $data['song'] = array_merge($song, [
                'title' => $title,
                'artist' => $artist,
                'lyrics' => $lyrics
            ]);
        }
        
        $this->render('music/edit', $data);
    }
    
    public function deleteAction($id = null) {
        if (!$id) {
            Helper::redirect('/music');
            return;
        }
        
        $musicModel = new Music();
        $song = $musicModel->findById($id);
        
        if (!$song) {
            Helper::setFlash('error', 'Song not found');
            Helper::redirect('/music');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $success = $musicModel->delete($id);
            
            if ($success) {
                Helper::setFlash('success', 'Song deleted successfully!');
            } else {
                Helper::setFlash('error', 'Failed to delete song. Please try again.');
            }
            
            Helper::redirect('/music');
            return;
        }
        
        // Show confirmation page
        $data = [
            'title' => 'Delete Song',
            'song' => $song
        ];
        
        $this->render('music/delete', $data);
    }
    
    public function showAction($id = null) {
        if (!$id) {
            Helper::redirect('/music');
            return;
        }
        
        $musicModel = new Music();
        $song = $musicModel->findById($id);
        
        if (!$song) {
            Helper::setFlash('error', 'Song not found');
            Helper::redirect('/music');
            return;
        }
        
        $data = [
            'title' => $song['title'] . ' - ' . $song['artist'],
            'song' => $song
        ];
        
        $this->render('music/show', $data);
    }
    
    protected function render($view, $data = []) {
        extract($data);
        $view_file = __DIR__ . '/../views/' . $view . '.php';
        
        if (file_exists($view_file)) {
            require_once __DIR__ . '/../views/layout/admin_header.php';
            require_once $view_file;
            require_once __DIR__ . '/../views/layout/admin_footer.php';
        } else {
            die("View not found: $view");
        }
    }
}
