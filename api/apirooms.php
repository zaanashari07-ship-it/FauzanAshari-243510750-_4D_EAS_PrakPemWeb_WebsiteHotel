<?php
// api/rooms.php
require_once __DIR__ . '/../config/database.php';

$action = $_GET['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true);

$rooms = [
    ['id' => 1, 'hotel_id' => 1, 'nama' => 'Kamar Karang', 'tipe' => 'Standard', 'harga' => 850000, 'kapasitas' => 2, 'stok' => 4, 'fasilitas' => ['AC', 'TV', 'Sarapan']],
    ['id' => 2, 'hotel_id' => 1, 'nama' => 'Suite Tebing', 'tipe' => 'Suite', 'harga' => 1350000, 'kapasitas' => 3, 'stok' => 2, 'fasilitas' => ['AC', 'TV', 'Kolam privat']],
    ['id' => 3, 'hotel_id' => 2, 'nama' => 'Kamar Pantai', 'tipe' => 'Standard', 'harga' => 420000, 'kapasitas' => 2, 'stok' => 6, 'fasilitas' => ['Kipas angin', 'Teras']],
    ['id' => 4, 'hotel_id' => 3, 'nama' => 'Deluxe Malioboro', 'tipe' => 'Deluxe', 'harga' => 610000, 'kapasitas' => 2, 'stok' => 5, 'fasilitas' => ['AC', 'TV', 'Sarapan']],
    ['id' => 5, 'hotel_id' => 3, 'nama' => 'Suite Keraton', 'tipe' => 'Suite', 'harga' => 990000, 'kapasitas' => 4, 'stok' => 2, 'fasilitas' => ['AC', 'TV', 'Bathtub']],
    ['id' => 6, 'hotel_id' => 4, 'nama' => 'Cliff View Deluxe', 'tipe' => 'Deluxe', 'harga' => 980000, 'kapasitas' => 2, 'stok' => 3, 'fasilitas' => ['AC', 'Pemandangan laut']],
    ['id' => 7, 'hotel_id' => 6, 'nama' => 'Lodge Terapung', 'tipe' => 'Executive', 'harga' => 1450000, 'kapasitas' => 2, 'stok' => 3, 'fasilitas' => ['Full board', 'Snorkeling']],
];

switch($action) {
    case 'list':
        listRooms();
        break;
    case 'get':
        getRoom($_GET['id'] ?? null);
        break;
    case 'add':
        addRoom($input);
        break;
    case 'update':
        updateRoom($input);
        break;
    case 'delete':
        deleteRoom($input);
        break;
    default:
        sendResponse(false, null, 'Action tidak valid');
}

function listRooms() {
    global $rooms;
    // Tambahkan hotel_nama
    $result = [];
    foreach ($rooms as $r) {
        $r['hotel_nama'] = 'Hotel ' . $r['hotel_id'];
        $result[] = $r;
    }
    sendResponse(true, $result, 'Data kamar berhasil dimuat');
}

function getRoom($id) {
    global $rooms;
    if (!$id) {
        sendResponse(false, null, 'ID kamar diperlukan');
    }
    foreach ($rooms as $r) {
        if ($r['id'] == $id) {
            sendResponse(true, $r, 'Data kamar ditemukan');
        }
    }
    sendResponse(false, null, 'Kamar tidak ditemukan');
}

function addRoom($data) {
    sendResponse(true, ['id' => 99], 'Kamar berhasil ditambahkan (simulasi)');
}

function updateRoom($data) {
    sendResponse(true, null, 'Kamar berhasil diupdate (simulasi)');
}

function deleteRoom($data) {
    sendResponse(true, null, 'Kamar berhasil dihapus (simulasi)');
}
?>