<?php
require_once 'config.php';
require_once 'auth.php';

$auth->logout();
?>
            exit;
        }
    }
    
    public function requireRole($roles = []) {
        $this->requireAuth();
        if (!in_array($this->getUserRole(), $roles)) {
            header("Location: ../index.php");
            exit;
        }
    }
}