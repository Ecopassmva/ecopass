# EcoPass - Gestor de Contraseñas Eco-Friendly

> Proyecto educativo para la asignatura [Nombre] - [Curso] - [Fecha]

## Descripción
EcoPass es un gestor de contraseñas web que no solo almacena tus credenciales de forma segura, sino que también calcula en tiempo real cuánto papel estás ahorrando al no imprimirlas.

## Objetivos
- [x] Implementar autenticación de usuarios segura
- [x] Encriptar contraseñas con AES-256-CBC
- [x] Calcular impacto ambiental (ahorro de papel)
- [x] Desplegar con Docker en Ubuntu Server
- [x] Servir sobre HTTPS con certificados SSL

## Tecnologías
| Capa | Tecnología | Versión |
|------|-----------|---------|
| SO | Ubuntu Server | 22.04 LTS |
| Contenedores | Docker & Compose | 24.0+ |
| Web Server | Nginx | 1.24+ |
| Backend | PHP | 8.1 FPM |
| Base de Datos | MariaDB | 10.6+ |
| Frontend | HTML5, Bootstrap 5, Vanilla JS | - |
| Seguridad | OpenSSL AES-256, Let's Encrypt | - |

## Instalación Rápida
```bash
# Clonar repositorio
git clone https://github.com/tu-usuario/ecopass.git
cd ecopass

# Configurar variables de entorno
cp .env.example .env
# Editar .env con tus credenciales

# Levantar servicios
docker compose up -d

# Acceder a la aplicación
https://localhost (o IP del servidor)
