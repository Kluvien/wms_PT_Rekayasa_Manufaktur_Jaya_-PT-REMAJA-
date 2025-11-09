<?php
/**
 * File utama yang menangani routing sederhana
 */

require_once 'controllers/SparePartController.php';

$controller = new SparePartController();
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

switch ($action) {
    case 'create':
        $controller->create();
        break;
    
    case 'store':
        $controller->store();
        break;
    
    case 'edit':
        $id = isset($_GET['id']) ? $_GET['id'] : die('ID tidak ditemukan');
        $controller->edit($id);
        break;
    
    case 'update':
        $controller->update();
        break;
    
    case 'delete':
        $id = isset($_GET['id']) ? $_GET['id'] : die('ID tidak ditemukan');
        $controller->delete($id);
        break;
    
    default:
        $controller->index();
        break;
}
?>