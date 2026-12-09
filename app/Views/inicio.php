<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Prueba CodeIgniter + MySQL</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f4f6f8;
        }
        .card {
            max-width: 700px;
            margin: auto;
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .dato {
            background: #eef5ff;
            border-left: 5px solid #2b6cb0;
            padding: 16px;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Proyecto agenda-clinica</h1>
        <p>La página está cargando un dato desde el backend...</p>
        <div id="resultado" class="dato">Cargando información...</div>
    </div>

    <script>
        async function cargarMensaje() {
            try {
                const res = await fetch('/api/mensaje');
                const data = await res.json();

                document.getElementById('resultado').innerHTML = `
                    <h2>${data.titulo}</h2>
                    <p>${data.contenido}</p>
                `;
            } catch (error) {
                document.getElementById('resultado').innerHTML = `
                    <strong>Error:</strong> No se pudo obtener el dato del backend.
                `;
                console.error(error);
            }
        }

        cargarMensaje();
    </script>
</body>
</html>