<?php
header('Content-Type: application/json');

// Nhận dữ liệu từ request
$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['ten']) || !isset($data['longitude']) || !isset($data['latitude'])) {
    echo json_encode(['success' => false, 'message' => 'Dữ liệu không hợp lệ']);
    exit;
}

$conn = pg_connect("host=localhost port=5432 dbname=CSDLkhonggian user=postgres password=123456");
if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Không thể kết nối đến cơ sở dữ liệu']);
    exit;
}

// Sửa lại query và tham số
$query = "INSERT INTO airport (ten, geom) VALUES ($1, ST_SetSRID(ST_MakePoint($2, $3), 4326))";
$result = pg_query_params($conn, $query, array(
    $data['ten'],
    $data['longitude'], // Sửa từ long_gra thành longitude
    $data['latitude']   // Sửa từ lat_gra thành latitude
));

if ($result) {
    echo json_encode(['success' => true, 'message' => 'Thêm sân bay thành công']);
} else {
    echo json_encode(['success' => false, 'message' => 'Lỗi khi thêm sân bay: ' . pg_last_error($conn)]);
}

pg_close($conn);
?>