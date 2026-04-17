<?php
/**
 * Core Controller
 * Base class untuk semua controller di mini-framework ini
 */

class Controller {

    /**
     * Render view dengan layout tertentu
     * 
     * @param string $path Path file view (misal: 'home/index')
     * @param array $data Data yang akan di-extract ke view
     * @param string $layout Nama file layout (default: 'main')
     */
    protected function view(string $path, array $data = [], string $layout = 'main'): void {
        // Extract data menjadi variabel
        extract($data);
        
        // Setup variabel standar untuk layout
        $content = "app/views/{$path}.php";
        $basePath = basePath(); // Dari core/functions.php
        
        // Pastikan file view ada
        if (!file_exists($content)) {
            throw new Exception("View file not found: {$content}");
        }
        
        // Include layout yang akan me-render content
        $layoutFile = "app/views/layouts/{$layout}.php";
        if (!file_exists($layoutFile)) {
            throw new Exception("Layout file not found: {$layoutFile}");
        }
        
        include $layoutFile;
    }

    /**
     * Redirect ke URL tertentu
     */
    protected function redirect(string $url): void {
        header("Location: " . basePath() . $url);
        exit;
    }

    /**
     * Check if request is POST
     */
    protected function isPost(): bool {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
}
