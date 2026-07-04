<?php
// api/bookings.php
require_once __DIR__ . '/../config/database.php';

$action = $_GET['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true);
$bookings = [];

$BOOKINGS_FILE = __DIR__ . '/../data/bookings.json';

if (!file_exists($BOOKINGS_FILE)) {
    file_put_contents($BOOKINGS_FILE, json_encode([], JSON_PRETTY_PRINT));
}

function getBookings() {
    global $BOOKINGS_FILE;
    return json_decode(file_get_contents($BOOKINGS_FILE), true);
}

function saveBookings($data) {
    global $BOOKINGS_FILE;
    file_put_contents($BOOKINGS_FILE, json_encode($data, JSON_PRETTY_PRINT));
}

switch($action) {
    case 'list':
        listBookings();
        break;
    case 'get':
        getBooking($_GET['id'] ?? null);
        break;
    case 'add':
        addBooking($input);
        break;
    case 'update_status':
        updateStatus($input);
        break;
    case 'my':
        getMyBookings($_GET['email'] ?? null);
        break;
    case 'cancel':
        cancelBooking($input);
        break;
    default:
        sendResponse(false, null, 'Action tidak valid');
}

function listBookings() {
    $bookings = getBookings();
    sendResponse(true, $bookings, 'Data pesanan berhasil dimuat');
}

function getBooking($id) {
    $bookings = getBookings();
    foreach ($bookings as $b) {
        if ($b['id'] == $id) {
            sendResponse(true, $b, 'Data pesanan ditemukan');
        }
    }
    sendResponse(false, null, 'Pesanan tidak ditemukan');
}

function addBooking($data) {
    $bookings = getBookings();
    $newBooking = [
        'id' => count($bookings) + 1,
        'user_id' => $data['user_id'] ?? null,
        'hotel_id' => $data['hotel_id'] ?? null,
        'hotel_name' => 'Hotel ' . ($data['hotel_id'] ?? ''),
        'room_id' => $data['room_id'] ?? null,
        'room_name' => 'Kamar Standar',
        'check_in' => $data['check_in'] ?? date('Y-m-d'),
        'check_out' => $data['check_out'] ?? date('Y-m-d', strtotime('+2 days')),
        'guest' => $data['guest'] ?? 2,
        'room_count' => $data['room_count'] ?? 1,
        'extra_bed_count' => $data['extra_bed_count'] ?? 0,
        'total' => $data['total'] ?? 0,
        'payment_method' => $data['payment_method'] ?? 'cash',
        'proof_file' => $data['proof_file'] ?? null,
        'nights' => $data['nights'] ?? 2,
        'status' => 'pending',
        'created_at' => date('Y-m-d H:i:s'),
        'user_name' => 'Tamu',
        'user_email' => 'tamu@labuh.com',
        'hotel_loc' => 'Lokasi Hotel'
    ];
    $bookings[] = $newBooking;
    saveBookings($bookings);
    sendResponse(true, ['id' => $newBooking['id']], 'Pesanan berhasil dibuat');
}

function updateStatus($data) {
    $bookings = getBookings();
    $id = $data['id'] ?? null;
    $status = $data['status'] ?? null;
    
    if (!$id || !$status) {
        sendResponse(false, null, 'Data tidak lengkap');
    }
    
    foreach ($bookings as &$b) {
        if ($b['id'] == $id) {
            $b['status'] = $status;
            saveBookings($bookings);
            sendResponse(true, null, 'Status berhasil diupdate');
        }
    }
    sendResponse(false, null, 'Pesanan tidak ditemukan');
}

function getMyBookings($email) {
    $bookings = getBookings();
    // Filter by email (simulasi)
    $result = [];
    foreach ($bookings as $b) {
        if (isset($b['user_email']) && $b['user_email'] === $email) {
            $result[] = $b;
        }
    }
    sendResponse(true, $result, 'Data pesanan user berhasil dimuat');
}

function cancelBooking($data) {
    $bookings = getBookings();
    $id = $data['id'] ?? null;
    
    if (!$id) {
        sendResponse(false, null, 'ID pesanan diperlukan');
    }
    
    $newBookings = [];
    foreach ($bookings as $b) {
        if ($b['id'] != $id) {
            $newBookings[] = $b;
        }
    }
    saveBookings($newBookings);
    sendResponse(true, null, 'Pesanan berhasil dibatalkan');
}
?>