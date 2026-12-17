# BallesTech

Tienda de tecnología y panel de gestión comercial en Laravel, Blade, Tailwind y MySQL. La tienda permite explorar el catálogo, comprar, guardar favoritos, seguir pedidos y reseñar productos comprados. El panel administra inventario, categorías, marcas, clientes y órdenes. El pago es simulado.

- [Relevamiento y casos de uso](docs/analisis.md)
- [Modelo entidad-relación](docs/diagrama-er.png)
- [Colección Postman](docs/BallesTech.postman_collection.json)

## Arranque para la presentación

En esta instalación de Laragon, abrí PowerShell y ejecutá:

```powershell
powershell.exe -NoProfile -ExecutionPolicy Bypass -File "C:\laragon\www\ecommerce\iniciar-demo.ps1"
```

El comando inicia MySQL si hace falta, usa los recursos compilados de Vite y levanta Laravel con la base local `ecommerce_ballestech_demo`, que debe estar preparada con los datos de demostración. Dejá abierta la terminal.

- Tienda: <http://127.0.0.1:8000/tienda/catalogo>
- Panel: <http://127.0.0.1:8000/login>

Si el puerto 8000 está ocupado, agregá `-Port 8001` al comando y usá los enlaces que indique la terminal.

## Instalación local

Requisitos: PHP 8.3 o superior con PDO MySQL, Composer, Node.js, npm y MySQL.

1. Ejecutá `composer install` y copiá `.env.example` a `.env`.
2. Creá una base MySQL vacía para la demostración y configurá `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD`. Configurá `APP_URL=http://127.0.0.1:8000`.
3. Ejecutá `php artisan key:generate` y `php artisan storage:link`.
4. En la base de demostración, ejecutá `php artisan migrate --seed`. Para incorporar el esquema a una instalación con datos propios, usá `php artisan migrate`.
5. Ejecutá `npm install` y `npm run dev` en una terminal. Podés usar `npm run build` si preferís compilar una sola vez.
6. Ejecutá `php artisan serve` en otra terminal.
7. Para correr las pruebas aisladas, ejecutá `php artisan test`. PHPUnit usa SQLite en memoria.

Para reutilizar la base local `ecommerce_ballestech_demo`, configurá ese nombre en `DB_DATABASE` o iniciá el servidor en PowerShell con estas variables de sesión:

```powershell
$env:DB_DATABASE = 'ecommerce_ballestech_demo'
$env:APP_URL = 'http://127.0.0.1:8000'
php artisan serve --host=127.0.0.1 --port=8000
```

## Cuentas de demostración

| Cuenta | Correo | Contraseña |
| --- | --- | --- |
| Administración | admin@ballestech.com | 12345678 |
| Cliente | cliente@ballestech.test | DemoBalles2026! |

El seeder agrega un producto y pedidos pendientes, pagados y entregados. Usá estas cuentas solo en un entorno local de demostración.

## Decisiones de diseño

- `users` contiene las cuentas internas y su rol. `clients` mantiene las cuentas de la tienda con un guard de sesión propio. En el modelo académico, ambas tablas representan actores autenticados.
- `category_product` relaciona productos y categorías N:M. `products.category_id` conserva la categoría principal de las instalaciones anteriores. `brands` se relaciona 1:N con productos.
- Un cliente puede tener varios pedidos y direcciones. Cada pedido online nuevo referencia la dirección usada en el checkout. Los pedidos previos y las ventas internas admiten una dirección nula. Un usuario interno puede registrar varias ventas.
- `order_items` relaciona órdenes y productos con cantidad, precio unitario y subtotal. El checkout guarda pedido, ítems, dirección y stock en una transacción.
- `favorites` implementa la wishlist N:M. `reviews` agrega puntuación y comentario, con un máximo de una reseña por cliente y producto.
- Los pedidos avanzan de pendiente a pagado, enviado y entregado. Se admite el paso intermedio «En preparación». Cancelar antes del envío devuelve stock una vez.
- Las migraciones históricas de MySQL usan SQL DDL para ampliar y reducir los valores de columnas ENUM de roles y estados. Los reportes existentes calculan agregados de ingresos, ventas y márgenes.

## Rutas principales

| Ruta | Función |
| --- | --- |
| `/tienda`, `/tienda/catalogo` | Inicio y catálogo |
| `/tienda/producto/{product}` | Detalle y reseñas |
| `/tienda/registro`, `/tienda/login` | Cuenta de la tienda |
| `/tienda/carrito`, `/tienda/mi-cuenta` | Compra y cuenta |
| `/tienda/pedidos`, `/tienda/favoritos` | Pedidos y lista de deseos |
| `/login`, `/dashboard` | Acceso interno y panel |
| `/categories`, `/products`, `/orders` | Catálogo y operaciones |

## API REST

| Endpoint | Resultado |
| --- | --- |
| `GET /api/products` | 200, catálogo activo y con stock paginado |
| `GET /api/products/{id}` | 200, detalle público. 404 si no está disponible |
| `GET /api/orders` | 200, pedidos del cliente autenticado. 401 sin sesión |

Importá la colección de Postman y configurá `base_url` y `product_id`. Para verificar pedidos autenticados, iniciá sesión en la tienda usando el mismo host, transferí la cookie de sesión de la aplicación al gestor de cookies de Postman y cambiá `orders_status` a `200`. Sin sesión, conservá el valor `401`.
