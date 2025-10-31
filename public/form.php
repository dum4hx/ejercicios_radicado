<?php
session_start();
require_once '../src/db.php';
// Obtener radicados desde la base de datos
$stmt = $pdo->prepare("SELECT 
                        id_rad, num_rad
                    FROM 
                        radicado AS ra
                    JOIN 
                        estado AS st
                    ON
                        ra.id_estad=st.id_estad
                    WHERE
                        st.estado='Disponible'
                        ");

$stmt->execute();

$radicados = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
</head>

<body>
    <form id="form" action="#" method="post">
        <label for="radicado">Radicado:</label>
        <select name="radicado" id="radicado" required>
            <option value="">-- Seleccione --</option>
            <?php foreach ($radicados as $radicado): ?>
                <option value="<?php echo $radicado['id_rad']; ?>">
                    <?php echo $radicado['num_rad']; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <div>
            <label for="fecha">Fecha y hora (fecha del radicado):</label>
            <input type="datetime-local" id="fecha" name="fecha" required />
        </div>

        <div>
            <label for="cedula_dest">Cédula destinatario:</label>
            <input type="text" id="cedula_dest" name="cedula_dest" required />
        </div>

        <div>
            <label for="cedula_remit">Cédula remitente:</label>
            <input type="text" id="cedula_remit" name="cedula_remit" required />
        </div>

        <div>
            <label for="nombre_remit">Nombre remitente:</label>
            <input type="text" id="nombre_remit" name="nombre_remit" required />
        </div>

        <!-- Botón de envío -->
        <button type="submit">Registrar externo</button>
    </form>

    <script>
        const BASE_CRUD_URL = "../src/crud"
        // 5 minutos de timeout
        const reserveTimeoutMs = 5 * 60 * 1000;

        let radicadoId;
        let reserveTimer = null;

        const radicadoSelect = document.getElementById('radicado');

        radicadoSelect.addEventListener('change', async (e) => {
            const newId = e.target.value || null;

            // Si había uno seleccionado, eliminar su reserva
            if (radicadoId) {
                await eliminarReserva(radicadoId);
                radicadoId = null;
            }

            if (newId) {
                radicadoId = newId;
                await reservarRadicado(radicadoId);

                // Limpiar timer anterior y establecer nuevo timer para eliminar reserva a los 5 minutos
                if (reserveTimer) clearTimeout(reserveTimer);
                reserveTimer = setTimeout(() => {
                    if (radicadoId) {
                        eliminarReserva(radicadoId);
                        radicadoId = null;
                    }
                }, reserveTimeoutMs);
            }
        });

        async function reservarRadicado(id) {
            try {
                const res = await fetch(BASE_CRUD_URL + '/reservar_radicado.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        radicado_id: id
                    })
                });
                const data = await res.json();
                console.log('reservar:', data);
            } catch (err) {
                console.error('Error reservando:', err);
            }
        }

        async function eliminarReserva(id) {
            try {
                const res = await fetch(BASE_CRUD_URL + '/eliminar_reserva.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        radicado_id: id
                    })
                });
                const data = await res.json();
                console.log('eliminar:', data);
            } catch (err) {
                console.error('Error eliminando reserva:', err);
            }
        }

        // Envío del formulario para guardar en radicado_externo
        document.getElementById('form').addEventListener('submit', async function(event) {
            event.preventDefault();

            const id_rad = document.getElementById('radicado').value;
            const fecha = document.getElementById('fecha').value;
            const cedula_dest = document.getElementById('cedula_dest').value.trim();
            const cedula_remit = document.getElementById('cedula_remit').value.trim();
            const nombre_remit = document.getElementById('nombre_remit').value.trim();

            if (!id_rad) {
                alert('Seleccione un radicado.');
                return;
            }

            try {
                const res = await fetch(BASE_CRUD_URL + '/registrar_externo.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id_rad,
                        fecha,
                        cedula_dest,
                        cedula_remit,
                        nombre_remit
                    })
                });

                const data = await res.json();
                console.log('registrar_externo:', data);

                if (data.ok) {
                    alert('Registro guardado correctamente.');
                    if (id_rad) {
                        await eliminarReserva(id_rad);
                        radicadoId = null;
                        if (reserveTimer) clearTimeout(reserveTimer);
                    }
                } else {
                    alert('Error: ' + (data.message || 'No se pudo guardar'));
                }
            } catch (err) {
                console.error(err);
                alert('Error al comunicarse con el servidor.');
            }
        });
    </script>
</body>

</html>