<?php

abstract class Controller {
    /**
     * Render a view file with data variables extracted
     */
    protected function view($view, $data = []) {
        // Extract data array to local variables
        extract($data);

        $viewFile = dirname(__DIR__) . '/views/' . $view . '.php';

        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            // View not found
            die("View '{$view}' not found.");
        }
    }

    /**
     * Instantiates a model
     */
    protected function model($model) {
        $modelFile = dirname(__DIR__) . '/models/' . $model . '.php';
        if (file_exists($modelFile)) {
            require_once $modelFile;
            return new $model();
        } else {
            die("Model '{$model}' not found.");
        }
    }
}
?>
