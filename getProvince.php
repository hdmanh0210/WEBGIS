<?php
header('Content-Type: application/json');

// Kết nối đến PostgreSQL
$conn = pg_connect("host=localhost port=5432 dbname=CSDLkhonggian user=postgres password=123456");
if (!$conn) {
    echo json_encode(["error" => "Không thể kết nối đến cơ sở dữ liệu"]);
    exit;
}

// Truy vấn dữ liệu tỉnh thành
$query = "SELECT engtype_1, gid, name_1, varname_1, ST_AsGeoJson(geom) AS geojson, ST_area(geom) as dientich FROM gadm41_vnm_1";
$result = pg_query($conn, $query);

if (!$result) {
    echo json_encode(["error" => "Truy vấn thất bại"]);
    exit;
}

$data = [];
while ($row = pg_fetch_assoc($result)) {
    $data[] = [
        "name_1" => $row['name_1'], // Tên tỉnh/thành phố
        "varname_1" => $row['varname_1'], // Dân số hoặc thông tin khác
        "geojson" => $row['geojson'], // Dữ liệu hình học dưới dạng GeoJSON
        "dientich" => $row['dientich'],
        "gid" => $row['gid'],
        "type" => $row['engtype_1'],
    ];
}

// Trả về JSON
echo json_encode($data);

// Đóng kết nối
pg_close($conn);
?>
