<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>EcoPass - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f8ff; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .card { width: 400px; padding: 20px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="card bg-white">
        <h3 class="text-center text-success">🌱 EcoPass</h3>
        <p class="text-center text-muted">Gestor de Contraseñas Eco-Friendly</p>
        <form id="authForm">
            <input type="hidden" id="action" name="action" value="login">
            <div class="mb-3">
                <label>Usuario</label>
                <input type="text" id="username" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Contraseña Maestra</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Entrar</button>
            <button type="button" onclick="toggleRegister()" class="btn btn-link w-100">¿No tienes cuenta? Regístrate</button>
        </form>
        <div id="message" class="mt-3 text-center"></div>
    </div>

    <script>
        function toggleRegister() {
            const actionInput = document.getElementById('action');
            const btn = document.querySelector('button[type="submit"]');
            if (actionInput.value === 'login') {
                actionInput.value = 'register';
                btn.innerText = 'Registrarse';
                btn.classList.replace('btn-success', 'btn-primary');
            } else {
                actionInput.value = 'login';
                btn.innerText = 'Entrar';
                btn.classList.replace('btn-primary', 'btn-success');
            }
        }

        document.getElementById('authForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const res = await fetch('auth.php', { method: 'POST', body: formData });
            const data = await res.json();

            const msgDiv = document.getElementById('message');
            msgDiv.innerText = data.message;
            msgDiv.className = data.success ? 'mt-3 text-center text-success' : 'mt-3 text-center text-danger';

            if (data.success && data.redirect) {
                window.location.href = data.redirect;
            }
        });
    </script>
</body>
</html>
