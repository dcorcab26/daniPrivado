<?php
// 1. VARIABLES GENERALES DE PHP
// He añadido el campo "imagen" a algunas sedes para que veas cómo se carga en la barra lateral.

$sedes = [
    // --- EUROPA (ESPAÑA) ---
    [
        "nombre" => "España, Europe",
        "oficina" => "Madrid - La Moraleja",
        "direccion" => "C/ Caléndula, Nº 93, Miniparc III. Edif. H, Planta 0. 28109. Alcobendas (Madrid) - España",
        "telefono" => "+34 91 109 13 00",
        "email" => "contacto@negratin.com",
        "region" => "EUROPE",
        "iso" => "ESP",
        "lat" => 40.5305, "lng" => -3.6400,
        "imagen" => "https://via.placeholder.com/400x250/1e3f42/2ed573?text=Foto+Sede+La+Moraleja"
    ],
    [
        "nombre" => "España, Europe",
        "oficina" => "Madrid - Serrano (Investments)",
        "direccion" => "C/ Serrano, 112. Salamanca, 28006. Madrid - España",
        "email" => "contacto@negratin.com",
        "region" => "EUROPE",
        "iso" => "ESP",
        "lat" => 40.4379, "lng" => -3.6877,
        "imagen" => "https://via.placeholder.com/400x250/1e3f42/2ed573?text=Foto+Sede+Serrano"
    ],
    [
        "nombre" => "España, Europe",
        "oficina" => "Granada",
        "direccion" => "C/ Capileira, nº 14, Polígono Industrial Juncaril, 18210. Peligros (Granada) - España",
        "telefono" => "+34 958 490 156",
        "email" => "contacto@negratin.com",
        "region" => "EUROPE",
        "iso" => "ESP",
        "lat" => 37.2343, "lng" => -3.6366,
        "imagen" => "https://via.placeholder.com/400x250/1e3f42/2ed573?text=Foto+Sede+Granada"
    ],
    [
        "nombre" => "España, Europe",
        "oficina" => "Granada - PTS",
        "direccion" => "Av. del Conocimiento, 16. Edificio I+D Armilla, Escalera A, 4ª planta, 18100. Armilla (Granada) - España",
        "telefono" => "+34 958 490 156",
        "email" => "contacto@negratin.com",
        "region" => "EUROPE",
        "iso" => "ESP",
        "lat" => 37.1425, "lng" => -3.6033,
        "imagen" => "" // Si lo dejas vacío, el JS pondrá una imagen genérica
    ],
    [
        "nombre" => "España, Europe",
        "oficina" => "Córdoba",
        "direccion" => "C/ Astrónoma Cecilia Payne. Edificio Centauro, 14. 14014. Córdoba - España",
        "email" => "contacto@negratin.com",
        "region" => "EUROPE",
        "iso" => "ESP",
        "lat" => 37.8916, "lng" => -4.7727
    ],

    // --- América del sur ---
    [
        "nombre" => "Colombia, América del sur",
        "oficina" => "Bogotá",
        "direccion" => "Carrera 10, #131a - 92, Oficina 1. La Carolina, Usaquen - Bogotá D.C.",
        "telefono" => "+57 315 4992116",
        "email" => "colombia@negratin.com",
        "region" => "América del sur",
        "iso" => "COL",
        "lat" => 4.7109, "lng" => -74.0720,
        "imagen" => "https://via.placeholder.com/400x250/1e3f42/2ed573?text=Foto+Bogota"
    ],
    [
        "nombre" => "México, América del sur",
        "oficina" => "Ciudad de México",
        "direccion" => "C/ Bosque de Ciruelos, n° 227. Colonia Bosque de las Lomas, Miguel Hidalgo C.P. 11700",
        "telefono" => "+34 958 490 156",
        "region" => "América del sur",
        "iso" => "MEX",
        "lat" => 19.3956, "lng" => -99.2550
    ],
    [
        "nombre" => "Chile, América del sur",
        "oficina" => "Santiago",
        "direccion" => "Don Carlos, N° 2939, Oficina 904. Las Condes, Santiago - Chile",
        "telefono" => "+56 (2) 233 57275 | +34 958 490 156",
        "region" => "América del sur",
        "iso" => "CHL",
        "lat" => -33.4150, "lng" => -70.5980
    ],
    [
        "nombre" => "Honduras, América del sur",
        "oficina" => "Tegucigalpa",
        "direccion" => "C.C. Lomas del Boulevard, Barrio Pueblo Nuevo. 2° NIVEL, locales 7 y 8. Boulevard Morazán.",
        "telefono" => "+34 630 333 538 | +34 958 490 156",
        "region" => "América del sur",
        "iso" => "HND",
        "lat" => 14.0940, "lng" => -87.1810
    ],
    [
        "nombre" => "Panamá, América del sur",
        "oficina" => "Ciudad de Panamá",
        "direccion" => "Urbanización Obarrio. Calle 56, Edificio Panamá. Design Center. Local 20. Bella Vista.",
        "telefono" => "+34 958 490 156",
        "region" => "América del sur",
        "iso" => "PAN",
        "lat" => 8.9824, "lng" => -79.5199
    ],

    // --- ASIA ---
    [
        "nombre" => "Japón, ASIA",
        "oficina" => "Tokio",
        "direccion" => "Kanda Awaji-cho 1-5-3, KT Awaji-cho Bldg 5F, Chiyoda-Ku Tokyo 101-0063",
        "telefono" => "+81 362609449 | +34 958 490 156",
        "region" => "ASIA",
        "iso" => "JPN",
        "lat" => 35.6961, "lng" => 139.7675
    ]
];

$sedes_json = json_encode($sedes);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mapa Interactivo Corporativo</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <style>
        :root {
            --bg-dark: #12282a; --bg-map: #173336; --text-light: #ffffff;
            --text-muted: #a0b2b5; --accent: #2ed573; --accent-hover: #7bed9f;
            --country-empty: #0d1e20; --border-color: #1e3f42;
        }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; padding: 0; background-color: var(--bg-dark); color: var(--text-light); display: flex; flex-direction: column; height: 100vh; overflow: hidden; }
        .top-nav { display: flex; background-color: var(--bg-dark); border-bottom: 1px solid var(--border-color); height: 60px; }
        .nav-item { flex: 1; display: flex; justify-content: center; align-items: center; border-right: 1px solid var(--border-color); cursor: pointer; font-size: 14px; color: var(--text-muted); transition: all 0.3s; text-transform: uppercase; }
        .nav-item:hover, .nav-item.active { color: var(--accent); border-bottom: 2px solid var(--accent); }
        .nav-item.global { flex: 0 0 80px; font-size: 20px; }
        .main-container { display: flex; flex: 1; height: calc(100vh - 60px); }
        
        .sidebar { width: 400px; background-color: var(--bg-dark); padding: 40px; display: flex; flex-direction: column; box-sizing: border-box; border-right: 1px solid var(--border-color); position: relative; z-index: 10; overflow-y: auto; }
        
        .sidebar-subtitle { font-size: 12px; letter-spacing: 1px; margin-bottom: 30px; color: var(--text-muted);}
        .location-title { font-size: 32px; font-weight: 400; margin-bottom: 20px; color: var(--accent); }
        .info-block { margin-bottom: 25px; }
        .info-label { font-size: 12px; font-weight: bold; margin-bottom: 8px; color: var(--text-muted); }
        .info-data { font-size: 14px; color: var(--text-light); line-height: 1.5; }
        #map { flex: 1; height: 100%; background-color: var(--bg-map); }

        /* NUEVOS ESTILOS PARA LA IMAGEN Y BOTÓN VOLVER */
        .sede-imagen {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 6px;
            margin-bottom: 25px;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }
        .btn-volver {
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 0;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: color 0.2s;
        }
        .btn-volver:hover { color: var(--accent); }
        
        /* ESTILO PARA QUITAR EL BORDE AZUL DEL MAPA AL HACER CLIC */
        .leaflet-container:focus { outline: none; }
        
        /* ESTILO PARA EL ICONO VERDE CUSTOM */
        .custom-green-icon svg {
            width: 30px;
            height: 42px;
            filter: drop-shadow(0px 4px 4px rgba(0,0,0,0.4));
        }
        /* Para que el cursor parezca clicable en la lista de oficinas */
        .oficina-item { cursor: pointer; transition: background 0.2s; padding: 10px; border-radius: 4px; margin-left: -10px; }
        .oficina-item:hover { background-color: rgba(46, 213, 115, 0.05); }
    </style>
</head>
<body>

    <header class="top-nav">
        <div class="nav-item global active" data-region="ALL" title="Volver al mapa global">🌐</div>
        <div class="nav-item" data-region="EUROPE">Europe</div>
        <div class="nav-item" data-region="USA">USA</div>
        <div class="nav-item" data-region="América del sur">América del sur</div>
        <div class="nav-item" data-region="ASIA">Asia</div>
    </header>

    <div class="main-container">
        <aside class="sidebar">
            <div class="sidebar-subtitle">OUR HEADQUARTERS AROUND THE WORLD</div>
            <div id="dynamic-content">
                <h2 class="location-title">Mapa Global</h2>
                <p class="info-data">Selecciona una región arriba o haz clic en un país resaltado en verde para ver sus oficinas exactas.</p>
            </div>
        </aside>
        <div id="map"></div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const sedesPHP = <?php echo $sedes_json; ?>;
        let mapLayer; 
        let geojsonWorldData = null;
        let sedesFiltradas = sedesPHP;
        
        let paisSeleccionado = null; 
        let capaPines = L.layerGroup(); 

        const map = L.map('map').setView([20.0, -10.0], 3);
        capaPines.addTo(map); 

        // NUEVO: CREAR EL ICONO VERDE EN SVG
        const iconoVerde = L.divIcon({
            className: 'custom-green-icon',
            // Este es un código SVG de un marcador típico de mapa, relleno con la variable CSS de color verde
            html: `<svg viewBox="0 0 24 24" fill="var(--accent)" stroke="#12282a" stroke-width="1.5"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>`,
            iconSize: [30, 42],
            iconAnchor: [15, 42], // La "punta" del icono se ancla exactamente a las coordenadas
            popupAnchor: [0, -40] // El globito de info sale por encima
        });

        fetch('https://raw.githubusercontent.com/johan/world.geo.json/master/countries.geo.json')
            .then(response => response.json())
            .then(data => {
                geojsonWorldData = data;
                dibujarMapa();
            });

        function dibujarMapa() {
            if (mapLayer) { map.removeLayer(mapLayer); }
            mapLayer = L.geoJSON(geojsonWorldData, {
                style: configurarColorPais,
                onEachFeature: configurarInteracciones
            }).addTo(map);
        }

        function configurarColorPais(feature) {
            const isoPais = feature.id;
            const tieneSede = sedesFiltradas.some(sede => sede.iso === isoPais);

            if (paisSeleccionado === isoPais) {
                return { fillColor: 'var(--country-empty)', weight: 1, color: 'var(--border-color)', fillOpacity: 0.3 };
            }
            if (tieneSede) {
                return { fillColor: 'var(--accent)', weight: 1, color: 'var(--border-color)', fillOpacity: 0.8 };
            } else {
                return { fillColor: 'var(--country-empty)', weight: 1, color: 'var(--bg-map)', fillOpacity: 1 };
            }
        }

        function configurarInteracciones(feature, layer) {
            const isoPais = feature.id;
            const tieneSede = sedesFiltradas.some(sede => sede.iso === isoPais);

            if (tieneSede) {
                layer.on({
                    mouseover: (e) => {
                        if (paisSeleccionado !== isoPais) { e.target.setStyle({ fillColor: 'var(--accent-hover)', fillOpacity: 1 }); }
                    },
                    mouseout: (e) => {
                        if (paisSeleccionado !== isoPais) { mapLayer.resetStyle(e.target); }
                    },
                    click: (e) => {
                        paisSeleccionado = isoPais;
                        map.fitBounds(e.target.getBounds(), { padding: [50, 50], maxZoom: 6 });
                        mapLayer.setStyle(configurarColorPais);
                        mostrarPines(isoPais);
                        actualizarSidebarPais(isoPais);
                    }
                });
            }
        }

        function mostrarPines(isoPais) {
            capaPines.clearLayers(); 
            const oficinasDelPais = sedesFiltradas.filter(sede => sede.iso === isoPais);
            
            oficinasDelPais.forEach(oficina => {
                // AQUÍ APLICAMOS EL NUEVO ICONO VERDE ({icon: iconoVerde})
                const marker = L.marker([oficina.lat, oficina.lng], {icon: iconoVerde});
                
                // Globito emergente que indica que es clicable
                marker.bindPopup(`<b>${oficina.oficina}</b><br>Haz clic para ver detalles`);
                
                // NUEVO: AL HACER CLIC EN EL PIN, CAMBIA LA BARRA LATERAL A ESA OFICINA ESPECÍFICA
                marker.on('click', () => {
                    mostrarDetalleSedeEspecifica(oficina);
                });

                capaPines.addLayer(marker);
            });
        }

        // FUNCION 1: MUESTRA TODAS LAS SEDES DEL PAÍS (Como ya tenías)
        function actualizarSidebarPais(isoPais) {
            const oficinasDelPais = sedesFiltradas.filter(sede => sede.iso === isoPais);
            const contenedor = document.getElementById('dynamic-content');
            
            let html = `<h2 class="location-title">${oficinasDelPais[0].nombre.split(',')[0]}</h2>`;
            html += `<p class="info-data" style="margin-bottom: 30px;">Hemos encontrado ${oficinasDelPais.length} oficina(s) en este país. <b>Haz clic en un pin del mapa</b> o en la lista para ver más detalles.</p>`;
            
            oficinasDelPais.forEach(sede => {
                // Fíjate que le he puesto un onclick también a la lista por si el usuario hace clic aquí en vez de en el mapa
                // Usamos JSON.stringify para poder pasar el objeto entero en el HTML
                const sedeJson = JSON.stringify(sede).replace(/'/g, "&apos;").replace(/"/g, "&quot;");
                
                html += `
                <div class="oficina-item" onclick="mostrarDetalleSedeEspecifica(JSON.parse('${sedeJson}'))" style="border-left: 2px solid var(--accent); padding-left: 15px; margin-bottom: 25px;">
                    <div class="info-label">${sede.oficina.toUpperCase()}</div>
                    <div class="info-data" style="font-size: 13px; margin-bottom: 5px;">📍 ${sede.direccion}</div>
                    ${sede.email ? `<div class="info-data" style="font-size: 13px; margin-bottom: 5px;">✉️ ${sede.email}</div>` : ''}
                </div>`;
            });
            
            contenedor.innerHTML = html;
        }

        // NUEVA FUNCION 2: MUESTRA LA INFO DE UNA SOLA SEDE CON SU FOTO
        function mostrarDetalleSedeEspecifica(sede) {
            const contenedor = document.getElementById('dynamic-content');
            
            // Si la sede tiene imagen la usamos, si no, ponemos un placeholder gris neutro
            const urlImagen = sede.imagen ? sede.imagen : 'https://via.placeholder.com/400x250/1e3f42/a0b2b5?text=Imagen+No+Disponible';

            let html = `
                <button class="btn-volver" onclick="actualizarSidebarPais('${sede.iso}')">
                    ← Volver a oficinas en ${sede.nombre.split(',')[0]}
                </button>
                
                <img src="${urlImagen}" alt="${sede.oficina}" class="sede-imagen" />
                
                <h2 class="location-title" style="font-size: 26px;">${sede.oficina}</h2>
                
                <div style="margin-bottom: 25px;">
                    <div class="info-label">DIRECCIÓN</div>
                    <div class="info-data" style="margin-bottom: 15px;">📍 ${sede.direccion}</div>
                    
                    ${sede.email ? `
                        <div class="info-label">EMAIL DE CONTACTO</div>
                        <div class="info-data" style="margin-bottom: 15px;">✉️ <a href="mailto:${sede.email}" style="color: var(--accent); text-decoration: none;">${sede.email}</a></div>
                    ` : ''}
                    
                    ${sede.telefono ? `
                        <div class="info-label">TELÉFONO</div>
                        <div class="info-data">📞 ${sede.telefono}</div>
                    ` : ''}
                </div>
            `;
            
            contenedor.innerHTML = html;

            // Centramos el mapa levemente en la sede seleccionada (opcional, da buen feedback visual)
            map.flyTo([sede.lat, sede.lng], 6, { duration: 0.5 });
        }


        // RESETEO AL CAMBIAR DE REGIÓN EN EL MENÚ SUPERIOR
        document.querySelectorAll('.nav-item').forEach(boton => {
            boton.addEventListener('click', (e) => {
                document.querySelectorAll('.nav-item').forEach(b => b.classList.remove('active'));
                e.target.classList.add('active');
                
                paisSeleccionado = null;
                capaPines.clearLayers();
                document.getElementById('dynamic-content').innerHTML = `
                    <h2 class="location-title">Mapa Global</h2>
                    <p class="info-data">Selecciona un país resaltado en verde para ver sus sedes.</p>`;

                const region = e.target.getAttribute('data-region');
                if (region === 'ALL') {
                    sedesFiltradas = sedesPHP;
                    map.flyTo([20.0, -10.0], 3); 
                } else {
                    sedesFiltradas = sedesPHP.filter(s => s.region === region);
                    map.flyTo([20.0, -10.0], 3); 
                }
                
                dibujarMapa();
            });
        });
    </script>
</body>
</html>