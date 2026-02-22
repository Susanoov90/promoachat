


var map = L.map('map');
map.setView([51.505, -0.09], 13);

//Getting Map
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
}).addTo(map);

//Geolocalisation
navigator.geolocation.watchPosition(success, error);

let marker, circle, zoomed;

function success(pos) {
    const lat = pos.coords.latitude;
    const lng = pos.coords.longitude;
    const accuracy = pos.coords.accuracy;



    if (marker) {
        map.removeLayer(marker);
        map.removeLayer(circle)
    }

    // let customIcon = L.icon({
    //     iconUrl: 'man.png',
    //     iconSize:[70,70],
    // })

    marker = L.marker([lat, lng], {
        title: "Votre Position actuelle",
        // icon: customIcon
    }).bindPopup("<h3>Votre position</h3>")
    .addTo(map);

    circle = L.circle([lat, lng], {
        radius: accuracy
    }).addTo(map);

    // L.Routing.control({
    //     waypoints:[
    //         L.latLng(lat, lng), //Point de depart, position du livreur
    //         L.latLng(5.45, -4), //Point d'arrivé, position du destinataire

    //     ]
    // }).addTo(map);


    if (!zoomed) {
        zoomed = map.fitBounds(circle.getBounds());
    }

    map.setView([lat, lng])

}

function error(err) {
    if (err.code === 1) {
        alert("activez la geolocalisation s'il vous plait");
    } // else {
    //     alert("Impossible de recuperer votre localisation");
    // }
}