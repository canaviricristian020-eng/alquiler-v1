# alquilerapp

Sistema de alquiler de locales/espacios dentro de una casa. Proyecto escolar.

## Stack
- PHP 8.2 + PDO (prepared statements)
- MySQL (base: alquilerapp)
- Bootstrap 5 por CDN

## Roles
- admin: gestiona usuarios, locales, contratos, pagos
- propietario: gestiona sus locales y solicitudes
- inquilino: ve locales, solicita alquiler, ve sus contratos y pagos

## Entidades
usuarios (id, nombre, email, password_hash, rol, telefono, activo, creado_en)
locales (id, propietario_id, nombre, descripcion, direccion, precio_mensual, disponible, creado_en)
contratos (id, local_id, inquilino_id, fecha_inicio, fecha_fin, monto, estado, creado_en)
pagos (id, contrato_id, monto, fecha_pago, metodo, referencia)

## Convenciones
- Conexión en config/db.php ($pdo)
- Todo output escapado con e()
- Acceso por rol con requerirRol()
- Vistas con includes/header.php y footer.php