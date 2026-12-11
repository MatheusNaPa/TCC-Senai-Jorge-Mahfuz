document.addEventListener('DOMContentLoaded', function () {
    const map = L.map('map').setView([-23.55052, -46.633308], 11); // Posição inicial do mapa
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: 'Map data © <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors'
    }).addTo(map);

    let origemMarker = null;
    let destinoMarker = null;
    let origemCoords = null;
    let distanciaKm = 0; // Para armazenar a distância calculada

    document.body.addEventListener('click', function (event) {
        if (event.target.classList.contains('btn-mostrar-mapa')) {
            event.preventDefault();
            document.getElementById('map').style.display = 'block';
            setTimeout(() => map.invalidateSize(), 100);

            document.getElementById('enderecoDestino').disabled = false;
            document.getElementById('btnDestino').disabled = false;

            const enderecoPrestador = event.target.getAttribute('endereco-prestador');
            geocodificarOrigem(enderecoPrestador);
        }
    });

    function geocodificarOrigem(endereco) {
        fetch(`https://nominatim.openstreetmap.org/search?q=${encodeURIComponent(endereco)}&format=json`)
            .then(res => res.json())
            .then(data => {
                if (data.length > 0) {
                    const lat = parseFloat(data[0].lat);
                    const lon = parseFloat(data[0].lon);
                    origemCoords = [lat, lon];
                    if (origemMarker) map.removeLayer(origemMarker);
                    origemMarker = L.marker([lat, lon], {
                        icon: L.icon({ iconUrl: 'https://maps.google.com/mapfiles/ms/icons/green-dot.png' })
                    }).addTo(map)
                        .bindPopup('Origem (Prestador)')
                        .openPopup();
                    map.setView([lat, lon], 15);
                } else {
                    alert("Endereço de origem não encontrado!");
                }
            });
    }

    window.geocodificarDestino = function () {
        const enderecoDestino = document.getElementById('enderecoDestino').value;
        if (!enderecoDestino) {
            alert("Digite o endereço de destino!");
            return;
        }
        fetch(`https://nominatim.openstreetmap.org/search?q=${encodeURIComponent(enderecoDestino)}&format=json`)
            .then(res => res.json())
            .then(data => {
                if (data.length > 0) {
                    const lat = parseFloat(data[0].lat);
                    const lon = parseFloat(data[0].lon);
                    if (destinoMarker) map.removeLayer(destinoMarker);
                    destinoMarker = L.marker([lat, lon])
                        .addTo(map)
                        .bindPopup('Destino (Cliente)')
                        .openPopup();
                    map.setView([lat, lon], 13);

                    calcularDistancia(origemCoords[0], origemCoords[1], lat, lon);
                } else {
                    alert("Endereço de destino não encontrado!");
                }
            });
    };

    function calcularDistancia(lat1, lon1, lat2, lon2) {
        const R = 6371; // Raio da Terra em km
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon / 2) * Math.sin(dLon / 2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        distanciaKm = R * c; // Distância em km

        window.location.href = `./pagina_cliente.php?distancia=${distanciaKm.toFixed(2)}`;
        
    }

    // Exibir o resultado na div com id 'resultado'
        function exibirResultado() {
            document.getElementById('resultado').innerHTML = resultadoHTML;
        }
         
});
