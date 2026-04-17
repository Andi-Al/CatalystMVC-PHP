<?php
/**
 * Page Controller
 * Handle public pages (home, about, manual)
 */

class PageController extends Controller {
    
    public function home(): void {
        $this->view('home/index', [
            'title' => 'Home'
        ]);
    }
    
    public function about(): void {
        $this->view('about/index', [
            'title' => 'About'
        ]);
    }
    
    public function manual(): void {
        $this->view('manual/index', [
            'title' => 'Manual'
        ]);
    }
}
