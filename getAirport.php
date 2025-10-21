<?php
header('Content-Type: application/json');

$conn = pg_connect("host=localhost port=5432 dbname=CSDLkhonggian user=postgres password=123456");
if (!$conn) {
    echo json_encode(["error" => "Không thể kết nối đến cơ sở dữ liệu"]);
    exit;
}

$query = "SELECT gid, ten, ST_AsGeoJson(geom) AS geojson FROM airport";
$result = pg_query($conn, $query);

if (!$result) {
    echo json_encode(["error" => "Truy vấn thất bại"]);
    exit;
}

$data = [];
while ($row = pg_fetch_assoc($result)) {
    $data[] = [
        "gid" => $row['gid'],
        "ten" => $row['ten'],
        "geojson" => $row['geojson']
    ];
}

echo json_encode($data);
pg_close($conn);
?>