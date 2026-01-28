<?php
/**
 * Music Controller
 * Handles music/song lyrics requests
 */

require_once __DIR__ . '/../models/Music.php';

class MusicController {
    
    public function indexAction() {
        $musicModel = new Music();
        $songs = $musicModel->findAll();
        $stats = $musicModel->getStats();
        
        $data = [
            'title' => 'Song Lyrics - Dashboard',
            'songs' => $songs,
            'stats' => $stats
        ];
        
        $this->render('music/index', $data);
    }
    
    public function showAction($id = null) {
        if (!$id) {
            Helper::redirect('/music');
            return;
        }
        
        $musicModel = new Music();
        $song = $musicModel->findById($id);
        
        if (!$song) {
            http_response_code(404);
            echo "Song not found";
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
