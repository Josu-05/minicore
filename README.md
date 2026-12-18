# Minicore: cálculo de comisiones de venta

Aplicación web que filtra las ventas por un rango de fechas y calcula la comisión de cada vendedor.

## Tecnologías
CodeIgniter 4, PHP 8.3, MySQL/MariaDB y Bootstrap 5.

## Lógica
1. Se filtran las ventas entre la fecha inicio y la fecha fin, incluidas.
2. Se suman por vendedor.
3. Se aplica la regla con el mayor monto mínimo alcanzado.
4. Comisión = total × porcentaje. Si no alcanza ninguna regla, es $0.

## Estructura MVC
- Modelos: `app/Models` (VendedorModel, VentaModel, ReglaModel)
- Vista: `app/Views/comision.php`
- Controlador: `app/Controllers/Comision.php`

## Base de datos
Tablas `vendedores`, `ventas` y `reglas`.

## Cómo ejecutarlo
1. `composer install`
2. Crear la base de datos `minicore`
3. `copy env .env` y configurar la conexión
4. `php spark migrate`
5. `php spark db:seed DatosIniciales`
6. `php spark serve` y abrir http://localhost:8080

## Enlaces
- Aplicación desplegada: https://minicore-lyis.onrender.com
- Video: https://youtu.be/YZTEPp95PQI
- Documentación de CodeIgniter 4: https://codeigniter.com/user_guide/

## Contacto
Josué Villalva

josue.villalva@udla.edu.ec

josuevillalva05@hotmail.com
