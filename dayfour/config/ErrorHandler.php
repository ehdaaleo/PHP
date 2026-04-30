<?php
namespace App\Config;

class ErrorHandler {
    private static $instance = null;
    private $errors = [];

    private function __construct() {}

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function addError($field, $message) {
        $this->errors[$field] = $message;
    }

    public function hasErrors() {
        return !empty($this->errors);
    }

    public function getErrors() {
        return $this->errors;
    }

    public function getError($field) {
        return $this->errors[$field] ?? '';
    }

    public function clearErrors() {
        $this->errors = [];
    }

    public function displayErrors() {
        if ($this->hasErrors()) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
            echo '<ul class="mb-0">';
            foreach ($this->errors as $error) {
                echo '<li>' . htmlspecialchars($error) . '</li>';
            }
            echo '</ul>';
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
            echo '</div>';
            $this->clearErrors();
        }
    }
}

// Custom exception handler
function customExceptionHandler($exception) {
    error_log("Exception: " . $exception->getMessage() . " in " . $exception->getFile() . ":" . $exception->getLine());
    
    if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
        echo '<div class="alert alert-danger">';
        echo '<h4>Exception Occurred</h4>';
        echo '<p><strong>Message:</strong> ' . htmlspecialchars($exception->getMessage()) . '</p>';
        echo '<p><strong>File:</strong> ' . htmlspecialchars($exception->getFile()) . '</p>';
        echo '<p><strong>Line:</strong> ' . htmlspecialchars($exception->getLine()) . '</p>';
        echo '</div>';
    } else {
        echo '<div class="alert alert-danger">';
        echo '<h4>An error occurred</h4>';
        echo '<p>Please try again later or contact support.</p>';
        echo '</div>';
    }
}

// Custom error handler
function customErrorHandler($errno, $errstr, $errfile, $errline) {
    error_log("Error [$errno]: $errstr in $errfile on line $errline");
    
    if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
        echo '<div class="alert alert-danger">';
        echo '<h4>Error Occurred</h4>';
        echo '<p><strong>Message:</strong> ' . htmlspecialchars($errstr) . '</p>';
        echo '<p><strong>File:</strong> ' . htmlspecialchars($errfile) . '</p>';
        echo '<p><strong>Line:</strong> ' . htmlspecialchars($errline) . '</p>';
        echo '</div>';
    }
    
    return true; // Don't execute PHP internal error handler
}

// Set custom error and exception handlers
set_exception_handler('customExceptionHandler');
set_error_handler('customErrorHandler');

// Define environment (set to 'production' in production)
if (!defined('ENVIRONMENT')) {
    define('ENVIRONMENT', 'development');
}