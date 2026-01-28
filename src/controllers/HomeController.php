<?php
/**
 * Home Controller
 */

class HomeController {
    
    public function indexAction() {
        $data = [
            'title' => 'Welcome',
            'message' => 'Technical Exam - Full Stack Developer'
        ];
        
        $this->render('home/index', $data);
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
