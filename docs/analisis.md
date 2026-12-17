# Relevamiento de BallesTech

## Actores

- **Visitante:** explora el catálogo y puede registrarse.
- **Cliente:** compra, guarda favoritos, consulta sus pedidos y reseña sus compras.
- **Empleado:** registra ventas internas y consulta las operaciones.
- **Administrador:** administra el catálogo y los usuarios, actualiza pedidos y consulta reportes.

## Requisitos funcionales

| ID | Requisito | Actor |
| --- | --- | --- |
| RF01 | Registrarse e iniciar sesión con correo y contraseña. | Cliente |
| RF02 | Buscar productos y filtrar por categorías y marcas. | Visitante |
| RF03 | Agregar y quitar productos de favoritos. | Cliente |
| RF04 | Agregar productos al carrito y cambiar cantidades. | Cliente |
| RF05 | Registrar una dirección de envío con el pedido. | Cliente |
| RF06 | Calcular el total a partir de los ítems y descontar existencias al confirmar. | Sistema |
| RF07 | Consultar pedidos propios, su estado y datos de seguimiento. | Cliente |
| RF08 | Puntuar y comentar un producto de una compra pagada, una sola vez. | Cliente |
| RF09 | Crear, editar y eliminar categorías sin productos asociados. | Administrador |
| RF10 | Gestionar productos y asignarlos a varias categorías. | Administrador |
| RF11 | Actualizar el estado y los datos de envío del pedido. | Administrador |
| RF12 | Registrar ventas internas y consultar reportes y exportaciones. | Empleado y administrador |
| RF13 | Consultar el catálogo y los pedidos propios en formato JSON. | Visitante y cliente |

## Requisitos no funcionales

- RNF01. La aplicación usa Laravel, Blade y MySQL, con configuración por entorno.
- RNF02. El catálogo y el carrito se adaptan a pantallas móviles.
- RNF03. Las rutas privadas requieren sesión y la administración de catálogo requiere rol administrador.
- RNF04. Los errores de validación se muestran en los formularios y la API usa códigos HTTP.
- RNF05. Las migraciones, datos de demostración y pasos de instalación permiten reproducir el proyecto.
- RNF06. El checkout y las transiciones con impacto en stock se guardan en transacciones.

## Casos de uso

```mermaid
flowchart LR
    V[Visitante] --> R[Registrarse]
    V --> C[Explorar catálogo]
    U[Cliente] --> F[Gestionar favoritos]
    U --> P[Realizar pedido]
    U --> E[Dejar reseña]
    A[Administrador] --> G[Gestionar catálogo]
    A --> S[Actualizar estado del pedido]
    T[Empleado] --> I[Registrar venta interna]
```

## Alcance y supuestos

La tienda simula el pago y registra el seguimiento cargado por el administrador. Quedan fuera la pasarela real, la facturación fiscal y la integración con transportistas. El stock es compartido con las ventas internas. Un pedido cuenta como compra a efectos de reseñas una vez pagado y mientras siga vigente.
