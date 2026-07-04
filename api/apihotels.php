<?php
// api/hotels.php
require_once __DIR__ . '/../config/database.php';

$action = $_GET['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true);

// Data hotel statis (sama dengan yang di index.html)
$hotels = [
    [
        'id' => 1,
        'nama' => 'Rumah Karang Uluwatu',
        'lokasi' => 'Uluwatu, Bali',
        'pulau' => 'Bali',
        'deskripsi' => 'Vila tebing dengan kolam infinity menghadap laut selatan.',
        'foto' => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?q=80&w=800&auto=format&fit=crop',
        'harga' => 850000,
        'rating' => 4.9,
        'extra_bed_price' => 150000,
        'status' => true,
        'fasilitas' => ['Kolam infinity', 'Sarapan', 'Dekat pantai'],
        'avg_rating' => 4.9
    ],
    [
        'id' => 2,
        'nama' => 'Losmen Gili Biru',
        'lokasi' => 'Gili Trawangan, NTB',
        'pulau' => 'Lombok',
        'deskripsi' => 'Losmen keluarga tepi pantai dengan suasana santai.',
        'foto' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?q=80&w=800&auto=format&fit=crop',
        'harga' => 420000,
        'rating' => 4.7,
        'extra_bed_price' => 100000,
        'status' => true,
        'fasilitas' => ['Sepeda gratis', 'Snorkeling', 'Teras pantai'],
        'avg_rating' => 4.7
    ],
    [
        'id' => 3,
        'nama' => 'Padma Heritage Yogya',
        'lokasi' => 'Malioboro, Yogyakarta',
        'pulau' => 'Yogyakarta',
        'deskripsi' => 'Hotel butik bergaya kolonial di jantung Malioboro.',
        'foto' => 'https://images.unsplash.com/photo-1582719508461-905c673771fd?q=80&w=800&auto=format&fit=crop',
        'harga' => 610000,
        'rating' => 4.8,
        'extra_bed_price' => 200000,
        'status' => true,
        'fasilitas' => ['Dekat Malioboro', 'Spa', 'Sarapan'],
        'avg_rating' => 4.8
    ],
    [
        'id' => 4,
        'nama' => 'Labuan Bajo Cliff House',
        'lokasi' => 'Labuan Bajo, NTT',
        'pulau' => 'Flores',
        'deskripsi' => 'Penginapan di atas tebing dengan pemandangan gugusan pulau.',
        'foto' => 'https://images.unsplash.com/photo-1518733057094-95b53143d2a7?q=80&w=800&auto=format&fit=crop',
        'harga' => 980000,
        'rating' => 4.9,
        'extra_bed_price' => 250000,
        'status' => true,
        'fasilitas' => ['Pemandangan laut', 'Tur kapal', 'Kolam renang'],
        'avg_rating' => 4.9
    ],
    [
        'id' => 5,
        'nama' => 'Braga Boutique Inn',
        'lokasi' => 'Braga, Bandung',
        'pulau' => 'Bandung',
        'deskripsi' => 'Bangunan art deco yang direnovasi di tengah kawasan kafe.',
        'foto' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?q=80&w=800&auto=format&fit=crop',
        'harga' => 390000,
        'rating' => 4.6,
        'extra_bed_price' => 100000,
        'status' => false,
        'fasilitas' => ['Kota tua', 'Kafe', 'Wifi cepat'],
        'avg_rating' => 4.6
    ],
    [
        'id' => 6,
        'nama' => 'Raja Ampat Floating Lodge',
        'lokasi' => 'Raja Ampat, Papua Barat',
        'pulau' => 'Raja Ampat',
        'deskripsi' => 'Pondok terapung di atas laguna jernih.',
        'foto' => 'https://images.unsplash.com/photo-1573843981267-be1999ff37cd?q=80&w=800&auto=format&fit=crop',
        'harga' => 1450000,
        'rating' => 5.0,
        'extra_bed_price' => 300000,
        'status' => true,
        'fasilitas' => ['Diving spot', 'Full board', 'Perahu privat'],
        'avg_rating' => 5.0
    ]
];

switch($action) {
    case 'list':
        listHotels();
        break;
    case 'get':
        getHotel($_GET['id'] ?? null);
        break;
    case 'add':
        addHotel($input);
        break;
    case 'update':
        updateHotel($input);
        break;
    case 'delete':
        deleteHotel($input);
        break;
    default:
        sendResponse(false, null, 'Action tidak valid');
}

function listHotels() {
    global $hotels;
    sendResponse(true, $hotels, 'Data hotel berhasil dimuat');
}

function getHotel($id) {
    global $hotels;
    if (!$id) {
        sendResponse(false, null, 'ID hotel diperlukan');
    }
    
    foreach ($hotels as $h) {
        if ($h['id'] == $id) {
            sendResponse(true, $h, 'Data hotel ditemukan');
        }
    }
    sendResponse(false, null, 'Hotel tidak ditemukan');
}

function addHotel($data) {
    // Simulasi sukses
    sendResponse(true, ['id' => 99], 'Hotel berhasil ditambahkan (simulasi)');
}

function updateHotel($data) {
    // Simulasi sukses
    sendResponse(true, null, 'Hotel berhasil diupdate (simulasi)');
}

function deleteHotel($data) {
    // Simulasi sukses
    sendResponse(true, null, 'Hotel berhasil dihapus (simulasi)');
}
?>