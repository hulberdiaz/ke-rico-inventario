# Ke-Rico — Inventario y ventas

Aplicación web en PHP y CodeIgniter 4 para administrar productos, existencias,
compras, ventas y usuarios.

## Funciones principales

- Registro y consulta de productos.
- Control de existencias y movimientos.
- Registro de compras y ventas.
- Reportes básicos e información de usuarios.

## Requisitos

- PHP 8.2 o superior con las extensiones `intl`, `mbstring` y `mysqli`.
- MySQL o MariaDB.
- Composer.
- WampServer o un entorno compatible con Apache.

## Preparar una copia local

Ejecuta los comandos siguientes desde la carpeta raíz del proyecto:

1. Instala las dependencias con `composer install`.
2. Copia `.env.example` como `.env` y configura la URL y los datos de conexión a
   tu base de datos.
3. Crea la base de datos `kerico` e importa un esquema y datos de prueba
   autorizados.
4. Inicia Apache y MySQL en WampServer. Abre:
   `http://localhost/invenkerico/public/index.php/login`

## Configuración de la base de datos

Define `database.default.hostname`, `database.default.database`,
`database.default.username` y `database.default.password` en `.env`.

El archivo local `kerico.sql` y `.env` no se incluyen en el paquete. El SQL
contiene registros de usuarios/datos de prueba y debe revisarse antes de
compartirlo. Para ejecutar la aplicación, solicita un esquema limpio y una base
de datos de prueba; no uses datos de producción.

## Ejecutar las pruebas

Si las dependencias de desarrollo están instaladas, ejecuta:

```bash
composer test
```

## Importante

- No publiques `.env`, contraseñas ni datos reales.
- Los respaldos y comprobantes disponibles en la aplicación son funciones
  internas de demostración; no equivalen a copias descargables ni a facturación
  electrónica.

## Roles de acceso

El acceso a las operaciones debe verificarse mediante autenticación y filtros
de roles. No confíes únicamente en que un elemento esté oculto en la interfaz.

## Estructura del proyecto

- `app/Controllers`: controladores HTTP.
- `app/Models`: acceso y validación de datos.
- `app/Views`: vistas del sistema.
- `app/Config`: configuración de rutas y servicios.

## Solución rápida de problemas

- Si falla Composer, confirma que PHP 8.2 o superior está disponible en `PATH`.
- Si falla la conexión a MySQL, revisa Apache, MySQL y los datos de `.env`.
- Si una ruta no abre, utiliza la URL con `public/index.php/login`.

## Consideraciones de seguridad

- No habilites códigos de depuración o registros sensibles en producción.
- Usa contraseñas únicas y permisos mínimos para la cuenta de la base de datos.
- Mantén fuera del control de versiones los archivos con secretos.

## Respaldos

El respaldo real de la información debe realizarse desde MySQL o desde una
herramienta de administración. Los enlaces internos no sustituyen
un procedimiento de copia de seguridad.

## Ejecución local

Mantén Apache apuntando a la raíz de WampServer y abre la aplicación mediante
`public/index.php`. Evita exponer la raíz del proyecto fuera de un entorno local
o de pruebas.

## Módulos disponibles

La interfaz incluye categorías, productos, compras, ventas, movimientos,
reportes, usuarios y configuración. El acceso varía según el rol autenticado.

## Reportes

Los reportes se generan a partir de los registros almacenados. Verifica fechas,
productos y usuarios antes de interpretar o exportar resultados.

## Privacidad de datos

Antes de compartir capturas o respaldos, elimina datos personales, credenciales
e información fiscal o comercial que no sea necesaria.

## Desarrollo

Realiza cambios pequeños, ejecuta las pruebas disponibles y describe claramente
las configuraciones o migraciones necesarias en cada commit.
