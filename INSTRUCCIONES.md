# Guía de Instalación y Ejecución

## ✅ Paso 1: Base de Datos (COMPLETADO)
Ya importaste el script `database.sql` y se creó la base de datos `sistema_turnos`.

## ⚙️ Paso 2: Verificar Configuración

Abre el archivo `app/config/config.php` y verifica que las credenciales de tu base de datos sean correctas:

```php
define('DB_HOST', 'localhost');     // ← Tu servidor MySQL
define('DB_NAME', 'sistema_turnos'); // ← Nombre de la BD (ya está)
define('DB_USER', 'root');           // ← Tu usuario MySQL
define('DB_PASS', '');               // ← Tu contraseña MySQL (si tienes)
```

**Si tu contraseña de MySQL no está vacía**, debes actualizarla aquí.

## 🚀 Paso 3: Ejecutar la Aplicación

Tienes dos opciones:

### Opción A: Servidor PHP Built-in (Recomendado para desarrollo)

1. Abre una terminal en la carpeta del proyecto
2. Navega a la carpeta `public`:
   ```bash
   cd public
   ```
3. Ejecuta el servidor:
   ```bash
   php -S localhost:8000
   ```
4. Abre tu navegador en: **http://localhost:8000**

### Opción B: Apache/XAMPP

1. Configura tu servidor Apache para que el DocumentRoot apunte a la carpeta `public`
2. O copia el proyecto a tu carpeta `htdocs` (si usas XAMPP):
   - La carpeta `public` debe ser accesible directamente
   - Ejemplo: `http://localhost/sistemaDeTurnos/public/`

## ✅ Paso 4: Verificar que Funciona

1. **Accede a la aplicación**: Abre `http://localhost:8000` (o tu URL configurada)
2. **Deberías ver**:
   - El título "📅 Sistema de Turnos"
   - Un formulario para crear turnos
   - Filtros para buscar turnos
   - Una tabla de turnos (inicialmente vacía)

3. **Prueba crear un turno**:
   - Completa el formulario
   - Haz clic en "Guardar Turno"
   - Deberías ver el turno en la tabla

## 🔍 Solución de Problemas

### Error de conexión a la base de datos
- Verifica que MySQL esté ejecutándose
- Verifica las credenciales en `app/config/config.php`
- Verifica que la base de datos `sistema_turnos` exista

### Error 404 o página en blanco
- Verifica que estés accediendo a la carpeta `public`
- Verifica que `public/index.php` exista
- Verifica que los archivos `.htaccess` estén correctos (si usas Apache)

### Los CSS/JS no se cargan
- Verifica que las carpetas `public/css` y `public/js` existan
- Verifica que los archivos `app.css` y `app.js` existan
- Verifica en el navegador (F12) si hay errores de carga

## 📝 Notas

- **Puerto 8000**: Si el puerto 8000 está ocupado, usa otro:
  ```bash
  php -S localhost:8080
  ```
  
- **Rutas relativas**: La aplicación usa rutas relativas, así que asegúrate de acceder desde la raíz `/`

## 🎉 ¡Listo!

Si todo está correcto, ya puedes usar el sistema de turnos. Puedes:
- Crear nuevos turnos
- Editar turnos existentes
- Eliminar turnos
- Filtrar turnos por fecha, estado o email

