<?php require 'config.php'; checkAuth(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>EcoPass - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-success">
        <div class="container">
            <span class="navbar-brand">🌱 EcoPass</span>
            <span class="text-white">Hola, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <button onclick="logout()" class="btn btn-sm btn-light">Salir</button>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Estadísticas de Ahorro -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-header">Papel Ahorrado</div>
                    <div class="card-body">
                        <h2 class="card-title" id="paperStats">0 g</h2>
                        <p class="card-text">Gracias a no imprimir contraseñas.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Añadir Nueva Contraseña</div>
                    <div class="card-body">
                        <form id="addPassForm" class="row g-3">
                            <div class="col-md-3">
                                <input type="text" class="form-control" id="service" placeholder="Servicio (ej. Gmail)" required>
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control" id="svc_user" placeholder="Usuario" required>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="svc_pass" placeholder="Contraseña" required>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">Guardar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista de Contraseñas -->
        <div class="card">
            <div class="card-header">Tu Bóveda</div>
            <div class="card-body">
                <table class="table table-striped" id="passTable">
                    <thead>
                        <tr>
                            <th>Servicio</th>
                            <th>Usuario</th>
                            <th>Contraseña</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody><!-- JS llenará esto --></tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Cargar datos al inicio
        document.addEventListener('DOMContentLoaded', () => {
            loadPasswords();
            loadStats();
        });

        async function loadPasswords() {
            const formData = new FormData();
            formData.append('action', 'get_passwords');
            const res = await fetch('api.php', { method: 'POST', body: formData });
            const data = await res.json();

            const tbody = document.querySelector('#passTable tbody');
            tbody.innerHTML = '';
            data.data.forEach(p => {
                tbody.innerHTML += `
                    <tr>
                        <td>${p.service_name}</td>
                        <td>${p.service_user}</td>
                        <td><code>${p.service_pass}</code></td>
                        <td><button class="btn btn-sm btn-danger" onclick="deletePass(${p.id})">Borrar</button></td>
                    </tr>
                `;
            });
        }

        async function loadStats() {
            const formData = new FormData();
            formData.append('action', 'get_stats');
            const res = await fetch('api.php', { method: 'POST', body: formData });
            const data = await res.json();
            document.getElementById('paperStats').innerText = `${data.paper_saved_grams} g (${data.total_passwords} claves)`;
        }

        document.getElementById('addPassForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData();
            formData.append('action', 'add_password');
            formData.append('service', document.getElementById('service').value);
            formData.append('svc_user', document.getElementById('svc_user').value);
            formData.append('svc_pass', document.getElementById('svc_pass').value);

            await fetch('api.php', { method: 'POST', body: formData });
            e.target.reset();
            loadPasswords();
            loadStats();
        });

        async function deletePass(id) {
            if(!confirm('¿Seguro?')) return;
            const formData = new FormData();
            formData.append('action', 'delete_password');
            formData.append('id', id);
            await fetch('api.php', { method: 'POST', body: formData });
            loadPasswords();
            loadStats();
        }

        async function logout() {
            const formData = new FormData();
            formData.append('action', 'logout');
            const res = await fetch('auth.php', { method: 'POST', body: formData });
            const data = await res.json();
            if(data.success) window.location.href = data.redirect;
        }
    </script>
</body>
</html>
