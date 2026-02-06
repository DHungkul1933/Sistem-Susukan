<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once __DIR__ . '/../src/config/connection.php'; 
require_once __DIR__ . '/../src/Controllers/Api/InformasiApiController.php';

$api = new InformasiApiController($conn);

$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'get_home_data':
            echo json_encode($api->getHomeSummary());
            break;

        case 'get_kegiatan':
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            echo json_encode($api->getKegiatanBeranda($page));
            break;

        case 'get_keluhan':
            echo json_encode($api->getKeluhanTerbaru());
            break;

        case 'submit_keluhan':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                echo json_encode($api->submitKeluhan());
            } else {
                http_response_code(405);
                echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
            }
            break;

        case 'get_aspirasi':
            echo json_encode($api->getAspirasiTerbaru());
            break;

        case 'get_detail_kegiatan':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            echo json_encode($api->getDetailKegiatan($id));
            break;

        case 'save_feedback':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                echo json_encode($api->saveFeedback());
            } else {
                http_response_code(405);
                echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
            }
            break;

        case 'get_profil':
            echo json_encode($api->getProfil());
            break;

        case 'get_galeri':
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 6;
            echo json_encode($api->getGaleri($page, $limit));
            break;

        default:
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Action not found']);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}