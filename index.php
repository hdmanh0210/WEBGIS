<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebGIS - Việt Nam</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ol@v8.2.0/ol.css">
    <script src="https://cdn.jsdelivr.net/npm/ol@v8.2.0/dist/ol.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ol-layerswitcher@4.1.2/dist/ol-layerswitcher.css">
    <script src="https://cdn.jsdelivr.net/npm/ol-layerswitcher@4.1.2"></script>
    <style>
        #search-container {
           
            background: white;
            padding: 10px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            width: 250px;
            display: block;
        }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
            border: 1px solid #ccc;
            border-radius: 3px;
            box-sizing: border-box;
        }
        button {
            padding: 8px 15px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            margin-top: 5px;
        }
        
        button:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
    <table>
        <tr>
            <td>
                <div id="map" style="width: 80vw; height: 100vh;"></div>
            </td>
            <td>
            <div id="search-container">
                  <input type="text" id="search-input" placeholder="Nhập tên tỉnh...">
                  <button id="search-button">Tìm kiếm</button>
                  <input type="text" id="airport-search-input" placeholder="Nhập tên sân bay...">
                  <button id="airport-search-button">Tìm kiếm sân bay</button>

                  <div style="margin-top: 20px; border-top: 1px solid #ccc; padding-top: 20px;">
                        <h3>Thêm sân bay mới</h3>
                        <form id="add-airport-form">
                            <input type="text" id="new-airport-name" placeholder="Tên sân bay" required>
                            <input type="number" id="new-airport-lon" step="any" placeholder="Kinh độ (VD: 105.8)" required>
                            <input type="number" id="new-airport-lat" step="any" placeholder="Vĩ độ (VD: 21.2)" required>
                            <button type="submit" id="add-airport-btn">Thêm sân bay</button>
                        </form>
                    </div>
            </div>
            </td>
            <td>
                
            </td>
        </tr>
    </table>
    <script>
       var mapView = new ol.View({
           center: ol.proj.fromLonLat([105.8, 16.0]),
           zoom: 6
       });

       var layerBG = new ol.layer.Tile({
           title: 'OSM',
           visible: true,
           source: new ol.source.OSM()
       });

       var map = new ol.Map({
           target: 'map',
           view: mapView
       });
       map.addLayer(layerBG);

       var layerGADM41_vnm0 = new ol.layer.Tile({
           title: "Việt Nam",
           source: new ol.source.TileWMS({
               url: 'http://localhost:8080/geoserver/example/wms?',
               params: {'LAYERS': 'example:gadm41_vnm_0', 'Tiled': true},
               serverType: 'geoserver',
               visible: true
           })
       });
       map.addLayer(layerGADM41_vnm0);

       var layerGADM41_vnm1 = new ol.layer.Tile({
           title: "Tỉnh",
           source: new ol.source.TileWMS({
               url: 'http://localhost:8080/geoserver/example/wms?',
               params: {'LAYERS': 'example:gadm41_vnm_1', 'Tiled': true},
               serverType: 'geoserver',
               visible: true
           })
       });
       map.addLayer(layerGADM41_vnm1);

       var layerAirport = new ol.layer.Tile({
           title: "Sân bay",
           source: new ol.source.TileWMS({
               url: 'http://localhost:8080/geoserver/example/wms?',
               params: {'LAYERS': 'example:airport', 'Tiled': true},
               serverType: 'geoserver',
               visible: true
           })
       });
       map.addLayer(layerAirport );

       // Bật tắt Layer
       var layerSwitcher = new ol.control.LayerSwitcher({
           activationMode: 'click',
           startActive: true,
           groupSelectStyle: 'none'
       });
       map.addControl(layerSwitcher);

       // Tạo vector
       var vectorSource = new ol.source.Vector();
       var vectorLayer = new ol.layer.Vector({
           source: vectorSource,
          
           style: new ol.style.Style({
               fill: new ol.style.Fill({
                   color: 'rgba(255, 255, 255, 0)' 
               }),
               stroke: new ol.style.Stroke({
                   color: 'rgba(255, 255, 255, 0)' 
               })
           })
       });
       map.addLayer(vectorLayer);

         var airportVectorSource = new ol.source.Vector();
         var airportVectorLayer = new ol.layer.Vector({
            source: airportVectorSource,
            style: new ol.style.Style({
                image: new ol.style.Circle({
                radius: 5,
                fill: new ol.style.Fill({
                color: 'red'
            }),
            stroke: new ol.style.Stroke({
                color: 'white',
                width: 2
            })
        })
    })
});
map.addLayer(airportVectorLayer);
fetch('getAirport.php')
    .then(response => response.json())
    .then(data => {
        data.forEach(info => {
            const feature = new ol.format.GeoJSON().readFeature(JSON.parse(info.geojson), {
                featureProjection: 'EPSG:3857'
            });
            
            feature.setProperties({
                gid: info.gid,
                ten: info.ten,
                featureType: 'airport' 
            });

            airportVectorSource.addFeature(feature);
        });
    });

   
       fetch('getProvince.php')
           .then(response => response.json())
           .then(data => {
               data.forEach(info => {
                   var feature = new ol.format.GeoJSON().readFeature(JSON.parse(info.geojson), {
                       featureProjection: 'EPSG:3857'
                   });
                   
                   feature.setProperties({
                       gid: info.gid,
                       engtype_1: info.type,
                       varname_1: info.varname_1,
                       dientich: info.dientich
                   });

                   vectorSource.addFeature(feature);
               });
           });

       // Create and add popup overlay
       var popup = new ol.Overlay({
           element: document.createElement('div'),
           positioning: 'bottom-center',
           stopEvent: false,
           offset: [0, -10]
       });
       map.addOverlay(popup);

      
       // Click handler
map.on('click', function(evt) {
    var feature = map.forEachFeatureAtPixel(evt.pixel, function(feature) {
        return feature;
    });

    if (feature) {
        var element = popup.getElement();
        var coordinates = evt.coordinate;
        
        if (feature.get('featureType') == 'airport') {
            
            element.innerHTML = `
                <div style="background: white; padding: 10px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
                    <h3>Sân bay: ${feature.get('ten')}</h3>
                   
                </div>
            `;
        } else {
            
            element.innerHTML = `
                <div style="background: white; padding: 10px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
                    <h3>ID: ${feature.get('gid')}</h3>
                    <h3>Type: ${feature.get('engtype_1')}</h3>
                    <h3>${feature.get('engtype_1')}: ${feature.get('varname_1')}</h3>
                    <p>Diện tích: ${feature.get('dientich')}</p>
                </div>
            `;
        }
        
        popup.setPosition(coordinates);
    } else {
        popup.setPosition(undefined);
    }
});
       

       function searchProvince() {
        var searchText = document.getElementById('search-input').value.trim().toLowerCase();
        var features = vectorSource.getFeatures();
        const foundFeature = features.find(feature => 
            feature.get('varname_1').toLowerCase().includes(searchText)
        );

        if (foundFeature) {
           
            currentHighlightedFeature = foundFeature;

            var extent = foundFeature.getGeometry().getExtent();
            map.getView().fit(extent, {
                padding: [50, 50, 50, 50],
                duration: 1000
            });
        } else {
            alert('Không tìm thấy tỉnh này!');
        }
    }

    document.getElementById('search-button').addEventListener('click', searchProvince);

    document.getElementById('search-input').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            searchProvince();
        }
    });



    var currentHighlightedAirport = null;

    function searchAndHighlightAirport() {
        var searchText = document.getElementById('airport-search-input').value.trim().toLowerCase();
    
    // Reset style cho sân bay được highlight trước đó
        if (currentHighlightedAirport) {
        currentHighlightedAirport.setStyle(null);
    }

    var features = airportVectorSource.getFeatures();
    var foundFeature = features.find(feature => 
        feature.get('ten').toLowerCase().includes(searchText)
    );

    if (foundFeature) {
        // Highlight sân bay được tìm thấy
        currentHighlightedAirport = foundFeature;
        
        // Style mới cho sân bay được tìm thấy
        foundFeature.setStyle(new ol.style.Style({
            image: new ol.style.Circle({
                radius: 8,
                fill: new ol.style.Fill({
                    color: 'yellow'
                }),
                stroke: new ol.style.Stroke({
                    color: 'red',
                    width: 3
                })
            })
        }));

        // Zoom đến sân bay
        var geometry = foundFeature.getGeometry();
        var coordinate = geometry.getCoordinates();
        
        // Animate zoom
        map.getView().animate({
            center: coordinate,
            zoom: 12,
            duration: 1000
        });

        // Hiển thị popup thông tin
        var element = popup.getElement();
        element.innerHTML = `
            <div style="background: white; padding: 10px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
                <h3>Sân bay: ${foundFeature.get('ten')}</h3>
               
            </div>
        `;
        popup.setPosition(coordinate);
    } else {
        alert('Không tìm thấy sân bay này!');
        popup.setPosition(undefined);
    }
}

// Thêm event listener cho nút tìm kiếm sân bay
document.getElementById('airport-search-button').addEventListener('click', searchAndHighlightAirport);

// Thêm event listener cho phím Enter trong ô input tìm kiếm sân bay
document.getElementById('airport-search-input').addEventListener('keypress', function(e) {
    if (e.key == 'Enter') {
        searchAndHighlightAirport();
    }
});

// Thêm event listener cho map để reset highlight khi click ra ngoài
map.on('click', function(evt) {
    var clickedFeature = map.forEachFeatureAtPixel(evt.pixel, function(feature) {
        return feature;
    });
    
    if (!clickedFeature && currentHighlightedAirport) {
        currentHighlightedAirport.setStyle(null);
        currentHighlightedAirport = null;
    }
});


document.getElementById('add-airport-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const airportName = document.getElementById('new-airport-name').value;
        const lon = parseFloat(document.getElementById('new-airport-lon').value);
        const lat = parseFloat(document.getElementById('new-airport-lat').value);

        // Tạo feature mới cho sân bay
        const point = new ol.geom.Point(ol.proj.fromLonLat([lon, lat]));
        const newAirportFeature = new ol.Feature({
            geometry: point,
            ten: airportName,
            featureType: 'airport'
        });

        // Thêm feature vào source
        airportVectorSource.addFeature(newAirportFeature);

        // Zoom đến sân bay mới
        map.getView().animate({
            center: ol.proj.fromLonLat([lon, lat]),
            zoom: 12,
            duration: 1000
        });

        // Gửi dữ liệu đến server để lưu vào database
        fetch('addAirport.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                ten: airportName,
                longitude: lon,
                latitude: lat
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Thêm sân bay thành công!');
                // Reset form
                document.getElementById('add-airport-form').reset();
            } else {
                alert('Có lỗi xảy ra khi thêm sân bay!');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra khi thêm sân bay!');
        });
    });

    </script>
</body>
</html>