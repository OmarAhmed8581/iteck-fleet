var map;
var marker;
var hybrid_layer;
var markers = new L.markerClusterGroup({
  showCoverageOnHover: false,
  iconCreateFunction: function (cluster) {
    var childCount = cluster.getChildCount();
    var c = ' marker-cluster-';
    if (childCount < 10) {
      c += 'small';
    } else if (childCount < 100) {
      c += 'medium';
    } else {
      c += 'large';
    }

    return new L.DivIcon({
      html: '<div><span align="center">' + childCount + '</span></div>',
      className: 'marker-cluster' + c,
      iconSize: new L.Point(40, 40),
    });
  },
});
var tracks = new L.LayerGroup([]);

function playAlarm() {
  var x = document.getElementById('alarm');
  x.play();
}
// var markers = new L.LayerGroup();
// markers = createCluster();
var LeafIcon = L.Icon.extend({
  options: {
    iconSize: [38, 38],
    iconAnchor: [19, 19],
    popupAnchor: [-3, -15],
  },
});

// var final = new L.LayerGroup();
// var markers = new L.markerClusterGroup();
function initialize() {
  //   alert();
  map = L.map('map', {
    zoomControl: true,
    center: [40, 0],
    zoom: 3,
  }).setView([30.3753, 69.3451], 6);
  nsnav_layer = L.tileLayer('http://192.168.20.251/osm/{z}/{x}/{y}.png', {
    attribution:
      'Map data by North Star Navigation</a> contributors, <a href="http://creativecommons.org/licenses/by-sa/2.0/">Technical Development Department-Itecknologi</a>',
    maxZoom: 16,
  });
  osm_layer = L.tileLayer('http://{s}.google.com/vt/lyrs=p&x={x}&y={y}&z={z}', {
    // attribution:
    //   'Map data &copy; <a href="http://openstreetmap.org">OpenStreetMap</a> contributors, <a href="http://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, Imagery © <a href="http://cloudmade.com">CloudMade</a>',
    maxZoom: 16,
    subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
  });

  mapLink = '<a href="http://www.esri.com/">Esri</a>';
  wholink =
    'i-cubed, USDA, USGS, AEX, GeoEye, Getmapping, Aerogrid, IGN, IGP, UPR-EGP, and the GIS User Community';
  esri_layer = L.tileLayer(
    'http://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
    {
      attribution: '&copy; ' + mapLink + ', ' + wholink,
      maxZoom: 16,
    }
  );
  OpenStreetMap_BZH_layer = L.tileLayer(
    'http://{s}.google.com/vt/lyrs=p&x={x}&y={y}&z={z}',
    {
      maxZoom: 16,
      subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],

      attribution:
        '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors, Tiles courtesy of <a href="http://www.openstreetmap.bzh/" target="_blank">Breton OpenStreetMap Team</a>',
    }
  );
  OpenTopoMap_layer = L.tileLayer(
    'https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png',
    {
      maxZoom: 16,

      attribution:
        'Map data: &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors, <a href="http://viewfinderpanoramas.org">SRTM</a> | Map style: &copy; <a href="https://opentopomap.org">OpenTopoMap</a> (<a href="https://creativecommons.org/licenses/by-sa/3.0/">CC-BY-SA</a>)',
    }
  );
  Stadia_AlidadeSmoothDark_layer = L.tileLayer(
    'https://tiles.stadiamaps.com/tiles/alidade_smooth_dark/{z}/{x}/{y}{r}.png',
    {
      maxZoom: 18,
      attribution:
        '&copy; <a href="https://stadiamaps.com/">Stadia Maps</a>, &copy; <a href="https://openmaptiles.org/">OpenMapTiles</a> &copy; <a href="http://openstreetmap.org">OpenStreetMap</a> contributors',
    }
  );
  Thunderforest_SpinalMap = L.tileLayer(
    'https://{s}.tile.thunderforest.com/spinal-map/{z}/{x}/{y}.png?apikey={apikey}',
    {
      attribution:
        '&copy; <a href="http://www.thunderforest.com/">Thunderforest</a>, &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
      apikey: '<your apikey>',
      maxZoom: 22,
    }
  );
  Stamen_Toner = L.tileLayer(
    'https://stamen-tiles-{s}.a.ssl.fastly.net/toner/{z}/{x}/{y}{r}.{ext}',
    {
      attribution:
        'Map tiles by <a href="http://stamen.com">Stamen Design</a>, <a href="http://creativecommons.org/licenses/by/3.0">CC BY 3.0</a> &mdash; Map data &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
      subdomains: 'abcd',
      minZoom: 0,
      maxZoom: 20,
      ext: 'png',
    }
  );
  Stamen_TonerLite = L.tileLayer(
    'https://stamen-tiles-{s}.a.ssl.fastly.net/toner-lite/{z}/{x}/{y}{r}.{ext}',
    {
      attribution:
        'Map tiles by <a href="http://stamen.com">Stamen Design</a>, <a href="http://creativecommons.org/licenses/by/3.0">CC BY 3.0</a> &mdash; Map data &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
      subdomains: 'abcd',
      minZoom: 0,
      maxZoom: 20,
      ext: 'png',
    }
  );
  Stamen_Terrain = L.tileLayer(
    'https://stamen-tiles-{s}.a.ssl.fastly.net/terrain/{z}/{x}/{y}{r}.{ext}',
    {
      attribution:
        'Map tiles by <a href="http://stamen.com">Stamen Design</a>, <a href="http://creativecommons.org/licenses/by/3.0">CC BY 3.0</a> &mdash; Map data &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
      subdomains: 'abcd',
      minZoom: 0,
      maxZoom: 18,
      ext: 'png',
    }
  );
  Stamen_TonerHybrid = L.tileLayer(
    'https://stamen-tiles-{s}.a.ssl.fastly.net/toner-hybrid/{z}/{x}/{y}{r}.{ext}',
    {
      minZoom: 0,
      maxZoom: 20,
      ext: 'png',
    }
  );

  hybrid_layer = new L.LayerGroup([esri_layer, Stamen_TonerHybrid]);

  // var button = new L.Control.Button('Hybrid Layer');
  // button.addTo(map);

  // button.on('click', function () {
  //     // playAlarm();
  //     // map.flyTo([24.56545, 67.4587], 15, {
  //     //         animate: true,
  //     //         duration: 2 // in seconds
  //     //       });
  //     map.eachLayer(function(layer){
  //     map.removeLayer(layer);
  //     esri_layer.addTo(map);
  //     Stamen_TonerHybrid.addTo(map);
  // });
  // });
  var baseMaps = {
    Normal: osm_layer,
    // NSNAV: nsnav_layer,
    Satellite: esri_layer,
    // 'OSM BZH': OpenStreetMap_BZH_layer,
    // OpenTopo: OpenTopoMap_layer,
    // 'Stamen Tonerlite': Stamen_TonerLite,
    // 'Stamen Toner': Stamen_Toner,
    // 'Stamen Hybrid': Stamen_TonerHybrid,
    // Stamen_Terrain: Stamen_Terrain,
  };
  L.control.layers(baseMaps).addTo(map);
  //Stamen_Terrain.addTo(map);
  esri_layer.addTo(map);
  var geojsonFeature = {
    type: 'FeatureCollection',
    generator: 'JOSM',
    bbox: [49.7948173, 19.1176299, 89.2283662, 41.2498032],
    features: [
      {
        type: 'Feature',
        properties: {
          'addr:housenumber': 'Mehboob Petroleum Servis',
          'addr:street': 'Rohilanwali Bypass',
          amenity: 'fuel',
          name: 'Mehboob Petroleum Servis',
        },
        geometry: {
          type: 'Point',
          coordinates: [70.9173776, 29.3882257],
        },
      },
      {
        type: 'Feature',
        properties: {
          'addr:city': 'Bhiria City',
          'addr:housenumber': 'Shell',
          'addr:street': 'National Highway - N5',
          amenity: 'fuel',
          brand: 'Shell',
          name: 'Shell Filling Station',
        },
        geometry: {
          type: 'Point',
          coordinates: [68.2362988, 27.0643316],
        },
      },
      {
        type: 'Feature',
        properties: {
          'addr:city': 'Burewala',
          'addr:housenumber': 'Police Welfare Petrol Station',
          'addr:street': 'Vehari - Burewala Road',
          amenity: 'fuel',
          name: 'Police Welfare Petrol Station',
        },
        geometry: {
          type: 'Point',
          coordinates: [72.6869192, 30.162529],
        },
      },
    ],
  };
  map.on('dragend', function onDragEnd() {
    var width = map.getBounds().getEast() - map.getBounds().getWest();
    var height = map.getBounds().getNorth() - map.getBounds().getSouth();
    // $.ajax({
    //       url: "http://webtrack.itecknologi.com/api/geo.php",
    //       type: "get", //send it through get method
    //       data: {
    //         x: map.getBounds().getNorthWest().lat + "," + map.getBounds().getNorthEast().lat + "," + map.getBounds().getSouthEast().lat + ","+ map.getBounds().getSouthWest().lat ,
    //         y: map.getBounds().getNorthWest().lng + "," + map.getBounds().getNorthEast().lng + "," + map.getBounds().getSouthEast().lng + ","+ map.getBounds().getSouthWest().lng
    //         // UserID: UserID,
    //         // EmailAddress: EmailAddress
    //       },
    //       crossDomain:true,
    //       success: function(response) {
    //         alert(response);
    //       },
    //       error: function(xhr) {
    //         console.log(xhr);
    //         //Do Something to handle error
    //       }
    //     });
    // alert(map.getBounds().getNorthWest()+'\n'+map.getBounds().getNorthEast()+'\n'+map.getBounds().getSouthEast()+'\n'+map.getBounds().getSouthWest());
  });
  // L.geoJSON(geojsonFeature).addTo(map);
  // var parisKievLL = [[24.970538,67.083957], [29.330091,69.619374]];
  // // var marker1 = L.Marker.movingMarker(parisKievLL, [10000]).addTo(map);
  // var marker1 = L.Marker.movingMarker(parisKievLL, [1000],{autostart: true,rotationAngle: 45});
  // markers.addLayer(marker1);
  // map.addLayer(markers);
  // L.polyline(parisKievLL).addTo(map);
  // marker1.once('click', function () {
  //     marker1.start();
  //     marker1.closePopup();
  //     marker1.unbindPopup();
  //     marker1.on('click', function() {
  //         if (marker1.isRunning()) {
  //             marker1.pause();
  //         } else {
  //             marker1.start();
  //         }
  //     });
  //     setTimeout(function() {
  //         marker1.bindPopup('<b>Click me to pause !</b>').openPopup();
  //     }, 2000);
  // });

  // marker1.bindPopup('<b>Click me to start !</b>', {closeOnClick: false});
  // marker1.openPopup();
  // map.fitBounds(parisKievLL);
  // function plot_track()
  // {
  // 	// alert("hello");
  // 	var polyline = new L.Polyline([
  // 	  points
  // 	], {
  // 	  color: ' #a93226',
  // 	  weight: 3,
  // 	  opacity: 0.7
  // 	}).addTo(map);

  // 	map.fitBounds(polyline.getBounds());
  // }
  function plot_track(points) {
    tracks.clearLayers();
    // alert("hello");
    var polyline = new L.Polyline([points], {
      color: ' #a93226',
      weight: 3,
      opacity: 0.7,
    });
    var line_points = points[0];
    var start_icon = L.icon({ iconUrl: 'icons/start.png' });
    var end_icon = L.icon({ iconUrl: 'icons/end.png' });
    var start = L.marker(line_points[0], { icon: start_icon });
    var end = L.marker(line_points[line_points.length - 1], { icon: end_icon });
    console.log('Value');
    console.log(line_points[0]);
    console.log(line_points[line_points.length - 1]);

    tracks.addLayer(polyline);
    tracks.addLayer(start);
    tracks.addLayer(end);
    tracks.addTo(map);
    map.fitBounds(polyline.getBounds());
  }

  function test() {
    hybrid_layer.addTo(map);
  }
  // Stamen_TonerHybrid.addTo(map);
  //    marker1 = L.marker(map.getCenter(), {icon: Icon,rotationAngle: 45});
  // marker2 = L.marker([24.827455,67.024462], {icon: Icon,rotationAngle: 45});
  // marker3 = L.marker([24.918918,67.119662], {icon: Icon,rotationAngle: 45});
  //final.addLayer(marker1);final.addLayer(marker2);final.addLayer(marker3);

  //map.addLayer(final);
  //   marker.setRotationAngle(180);
  //marker.bindPopup("Aisha ka Rabbit!").openPopup();
  //    new QWebChannel(qt.webChannelTransport, function (channel) {
  //      window.MainWindow = channel.objects.MainWindow;
  //    if(typeof MainWindow != 'undefined') {
  //      var onMapMove = function() { MainWindow.onMapMove(map.getCenter().lat, map.getCenter().lng) };
  //    map.on('move', onMapMove);
  //   onMapMove();
  // }
  //});

  //setInterval(change,2000);
  // var pointA = new L.LatLng(28.635308, 77.22496);
  // var pointB = new L.LatLng(28.984461, 77.70641);
  var pointList = [];

  // var firstpolyline = new L.Polyline(pointList, {
  //    color: 'red',
  //    weight: 3,
  //    opacity: 0.5,
  //    smoothFactor: 1
  // });
  // firstpolyline.addTo(map);
}
function createLayer() {}
function all_data(array) {
  console.log(array);
}
function addmarker1(lat, lng, icon) {
  var Icon = new LeafIcon({ iconUrl: icon });
  marker = new L.marker([lat, lng], { icon: Icon, rotationAngle: 0 });
}

function addMarker1(lat, lng, angle, icon, data, load) {
  // console.log(angle);
  // console.log(icon);
  data = data.split('|');
  var a = '<table>';
  //a+="<tr><td><strong>";
  for (var i = 0; i < data.length; i++) {
    a += '<tr><td><strong>';
    a += String(data[i].split(';')[0]);
    a += ':</strong></td>';
    a += '<td>';
    a += String(data[i].split(';')[1]);
    a += '</td></tr>';
  }
  var Icon = new LeafIcon({ iconUrl: icon });
  marker = new L.marker([lat, lng], { icon: Icon, rotationAngle: angle })
    .bindPopup(a)
    .addTo(map);

  // 	// a+="<table>";
  //  // if (icon.includes("motorbike"))
  //  //        {var Icon = new LeafIcon({iconUrl: './icons/motorbike.png'});}
  //  //    else if (icon.includes("truck"))
  //  //        {var Icon = new LeafIcon({iconUrl: './icons/truck.png'});}
  //  //    else
  //  //        {var Icon = new LeafIcon({iconUrl: './icons/car.png'});}
  //  if(load == "1")
  //  {
  //     data = data.split("|");
  // 	var a = "<table>";
  // 	//a+="<tr><td><strong>";
  // 	for (var i = 0; i < data.length; i++) {
  // 		a+="<tr><td><strong>";
  // 		a+=String(data[i].split(";")[0]);
  // 		a+=":</strong></td>";
  // 		a+="<td>";
  // 		a+=String(data[i].split(";")[1]);
  // 		a+="</td></tr>";
  // 	}
  //     marker = new L.marker([lat,lng],{icon: Icon,rotationAngle: angle}).bindPopup(a).addTo(map).openPopup();
  //  }
  //  else{

  //     marker = new L.marker([lat,lng],{icon: Icon,rotationAngle: angle});
  //  }

  markers.addLayer(marker);

  // for (var i in markers){
  //     markers[i].openPopup();
  // }

  // alert(a);

  //.bindPopup("<table><tr><td><strong>ID: </strong></td><td></td></tr><tr><td><strong>Name: </strong></td><td></td></tr><tr><td><strong>Status: </strong></td><td></td></tr><tr><td><strong>Odometer: </strong></td><td>Km</td></tr><table>"));
}

function addMarker(lat, lng, angle, icon, data, load) {
  // console.log(angle);
  // console.log(icon);
  data = data.split('|');
  var a = '<table>';
  //a+="<tr><td><strong>";
  for (var i = 0; i < data.length; i++) {
    a += '<tr><td><strong>';
    a += String(data[i].split(';')[0]);
    a += ':</strong></td>';
    a += '<td>';
    a += String(data[i].split(';')[1]);
    a += '</td></tr>';
  }
  var Icon = new LeafIcon({ iconUrl: icon });
  marker = new L.marker([lat, lng], { icon: Icon, rotationAngle: angle })
    .bindPopup(a)
    .addTo(map)
    .openPopup();

  // 	// a+="<table>";
  //  // if (icon.includes("motorbike"))
  //  //        {var Icon = new LeafIcon({iconUrl: './icons/motorbike.png'});}
  //  //    else if (icon.includes("truck"))
  //  //        {var Icon = new LeafIcon({iconUrl: './icons/truck.png'});}
  //  //    else
  //  //        {var Icon = new LeafIcon({iconUrl: './icons/car.png'});}
  //  if(load == "1")
  //  {
  //     data = data.split("|");
  // 	var a = "<table>";
  // 	//a+="<tr><td><strong>";
  // 	for (var i = 0; i < data.length; i++) {
  // 		a+="<tr><td><strong>";
  // 		a+=String(data[i].split(";")[0]);
  // 		a+=":</strong></td>";
  // 		a+="<td>";
  // 		a+=String(data[i].split(";")[1]);
  // 		a+="</td></tr>";
  // 	}
  //     marker = new L.marker([lat,lng],{icon: Icon,rotationAngle: angle}).bindPopup(a).addTo(map).openPopup();
  //  }
  //  else{

  //     marker = new L.marker([lat,lng],{icon: Icon,rotationAngle: angle});
  //  }

  markers.addLayer(marker);

  // for (var i in markers){
  //     markers[i].openPopup();
  // }

  // alert(a);

  //.bindPopup("<table><tr><td><strong>ID: </strong></td><td></td></tr><tr><td><strong>Name: </strong></td><td></td></tr><tr><td><strong>Status: </strong></td><td></td></tr><tr><td><strong>Odometer: </strong></td><td>Km</td></tr><table>"));
}

function addMovingMarker(lat, lng, angle, icon, data) {
  data = data.split('|');
  var a = '<table>';
  //a+="<tr><td><strong>";
  for (var i = 0; i < data.length; i++) {
    a += '<tr><td><strong>';
    a += String(data[i].split(';')[0]);
    a += ':</strong></td>';
    a += '<td>';
    a += String(data[i].split(';')[1]);
    a += '</td></tr>';
  }
  var Icon = new LeafIcon({ iconUrl: icon });
  // a+="<table>";
  // if (icon.includes("motorbike"))
  //        {var Icon = new LeafIcon({iconUrl: './icons/motorbike.png'});}
  //    else if (icon.includes("truck"))
  //        {var Icon = new LeafIcon({iconUrl: './icons/truck.png'});}
  //    else
  //        {var Icon = new LeafIcon({iconUrl: './icons/car.png'});}
  point_length = pointList.length;
  marker = L.Marker.movingMarker(
    [pointList[point_length - 2], pointList[point_length - 1]],
    2000,
    { autostart: true, icon: Icon, rotationAngle: angle }
  );
  markers.addLayer(marker);

  // for (var i in markers){
  //     markers[i].openPopup();
  // }

  // alert(a);

  //.bindPopup("<table><tr><td><strong>ID: </strong></td><td></td></tr><tr><td><strong>Name: </strong></td><td></td></tr><tr><td><strong>Status: </strong></td><td></td></tr><tr><td><strong>Odometer: </strong></td><td>Km</td></tr><table>"));
}
function removefrommap() {}
function change(lat, lng) {
  marker.setLatLng([lat, lng]);
  map.setView(marker.getLatLng(), map.getZoom());
  marker.setRotationAngle(angle);
}
