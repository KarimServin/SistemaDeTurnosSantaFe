# 📅 Sistema de Turnos Provincial (Santa Fe)

Plataforma unificada y escalable diseñada para la reserva y gestión de turnos on-line, capaz de adaptarse a diversos Ministerios y Reparticiones Públicas, diseñada bajo estándares de **Arquitectura por Capas** (*Clean Architecture*).

---

## 🚀 Características Principales

1. **Dashboard de Empleados** (Simulado): Separación de vistas de cara al ciudadano y al trabajador público, asegurando información sensible.
2. **REST API**: Backend enteramente enfocado en Endpoints sin estado (`GET`, `POST`, `PUT`), fácil de portar a una app móvil o a React/Node.
3. **Escudo Captcha (SVG)**: Sin dependencias pesadas de GD (`imagettftext`) que bloqueen los servidores de hospedaje básico.
4. **Comprobantes Múltibles**: Generación a vuelo de recibos descargables e imprimibles vía Vanilla JS + CSS nativo.
5. **Autoinstalador**: Base de datos lista para desplegar en 1 solo clic.

---

## 🛠 Tecnologías Utilizadas
- **Backend**: Vanilla PHP 8+ (Estándares POO, DTOs, Repository Pattern y UseCases).
- **Control y Persistencia**: MySQL / MariaDB via PDO (Inyecciones Prevenidas).
- **Frontend**: Vanilla Javascript asíncrono (`fetch API`), Formateo nativo HTLM5 y **CSS Root Themes** (sin frameworks pesados).
- **Despliegue**: Nativo en Apache (mediante `.htaccess` y `index.php` Entrypoint) o listo para infraestructura **Docker** (`docker-compose.yml`).

---

## ⚙️ Cómo Instalar el Proyecto

### Opción A (Clásico en XAMPP o PHP Local)
1. Clona el repositorio:
   `git clone https://github.com/tu-usuario/SistemaDeTurnosSantaFe.git`
2. Copia el archivo falso de configuración y completa tus credenciales verdaderas:
   `cp app/config/config.example.php app/config/config.php`
3. Instala la base de datos navegando o corriendo el script de PHP en consola:
   `php install.php`
4. ¡El sistema está listo! Iniciá el servidor (`php -S localhost:8080 -t public`) y abrilo.

### Opción B (Ambientes Aislados, Nivel Dios 🐳)
El repositorio incluye el Stack completo de servidores autoconfigurables mediante los archivos `Dockerfile` y `docker-compose.yml`, que instalan Apache, PHP 8 y MySQL sin ensuciarte la PC.
1. Ejecuta este comando en la raíz:
```bash
docker-compose up -d --build
```
2. La arquitectura bajará sola las imágenes de internet y preparará las bases de datos. Entrarás inmediatamente mediante tu navegador en `http://localhost:8080`.

---
## 🔐 Acceso Público y Administrativo
- **Ciudadanos**: Ingresan al Formulario mediante la web principal, solo de lunes a viernes y seleccionando un horario comprendido en la franja laboral del servicio.
- **Empleados**: Clickean el Botón "Soy Empleado" > Usuarios simulados: Usuario: `admin` | Clave: `1234`. Se les desplegará la tabla completa de DNI's ocultos.