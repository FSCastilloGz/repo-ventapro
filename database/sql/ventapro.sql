-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: mysql
-- Tiempo de generación: 27-12-2026 a las 02:29:35
-- Versión del servidor: 8.0.32
-- Versión de PHP: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `ventapro`
--

DELIMITER $$
--
-- Procedimientos
--
CREATE DEFINER=`ventapro`@`%` PROCEDURE `get_productos_por_categoria` (IN `cat_id` INT)   BEGIN
    SELECT * FROM productos
    WHERE estado = 1 AND id_categoria = cat_id;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_active_permiso` ()   BEGIN
    SELECT id_permiso
    FROM permisos
    WHERE estado = 1
    ORDER BY id_permiso;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_asignar_permiso_a_rol` (IN `p_id_permiso` INT, IN `p_id_rol_usuario` INT)   BEGIN
    INSERT INTO permisos_roles (id_permiso, id_rol_usuario)
    VALUES (p_id_permiso, p_id_rol_usuario);
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_categoria_producto` ()   BEGIN
    SELECT id_categoria, imagen, nombre_categoria, descripcion, estado FROM `categorias` 	WHERE estado = 1;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_clientes_nuevos_mes_actual` ()   BEGIN
    SELECT COUNT(*) AS total_nuevos_clientes
    FROM clientes
    WHERE estado = 1
      AND MONTH(creado_en) = MONTH(CURRENT_DATE())
      AND YEAR(creado_en) = YEAR(CURRENT_DATE());
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_cliente_pos` ()   BEGIN  
	SELECT
	cl.id_cliente,
    cl.tipo_cliente,
    cl.estado,
	ac.numero_documento,
    tido.nombre_documento,
    peju.imagen as peju_imagen,
    peju.razon_social,
    peju.nombre_comercial,
    peju.sitio_web,
    peju.correo_electronico as peju_correo_electronico,
    pena.imagen as pena_imagen,
    pena.nombre,
    pena.apellido_paterno,
    pena.apellido_materno,
    se.denominacion_sexo,
    pena.fecha_nacimiento,
    pena.correo_electronico as pena_correo_electronico,
    di.detalle_via,
    di.numero,
    tivi.denominacion_via,
    tizo.denominacion_zona,
    ub.ubigeo,
    ub.departamento,
    ub.provincia,
    ub.distrito,
    te.numero_telefono,
    te.operador,
           --  Aquí está la columna que usará Blade: nombre correspondiente según tipo
        CASE
            WHEN cl.tipo_cliente = 0 THEN peju.nombre_comercial
            WHEN cl.tipo_cliente = 1 THEN pena.nombre
            ELSE 'Nombre no disponible'
        END AS nombre_visible,
        
		CASE
            WHEN cl.tipo_cliente = 0 THEN peju.imagen
            WHEN cl.tipo_cliente = 1 THEN pena.imagen
            ELSE 'Nombre no disponible'
        END AS imagen_visible,
		CASE
            WHEN cl.tipo_cliente = 0 THEN peju.correo_electronico
            WHEN cl.tipo_cliente = 1 THEN pena.correo_electronico
            ELSE 'Nombre no disponible'
        END AS correo_visible

	FROM `clientes` cl
    LEFT JOIN actores ac ON cl.id_actor = ac.id_actor
    LEFT JOIN tipos_documentos tido ON ac.id_tipo_documento = tido.id_tipo_documento
	LEFT JOIN personas_juridicas peju ON ac.id_actor = peju.id_actor
    LEFT JOIN personas_naturales pena ON ac.id_actor = pena.id_actor
    LEFT JOIN sexos se ON pena.id_sexo = se.id_sexo
    LEFT JOIN direcciones di ON ac.id_actor = di.id_actor
    LEFT JOIN tipos_vias tivi ON di.id_tipo_via = tivi.id_tipo_via
    LEFT JOIN tipos_zonas tizo ON di.id_tipo_zona = tizo.id_tipo_zona
    LEFT JOIN ubigeos ub ON di.id_ubigeo = ub.id_ubigeo
    LEFT JOIN telefonos te ON ac.id_actor = te.id_actor
    WHERE cl.estado = 1;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_cliente_venta` ()   BEGIN  
	SELECT
	cl.id_cliente,
    cl.tipo_cliente,
    cl.estado,
	ac.numero_documento,
    tido.nombre_documento,
    peju.imagen as peju_imagen,
    peju.razon_social,
    peju.nombre_comercial,
    peju.sitio_web,
    peju.correo_electronico as peju_correo_electronico,
    pena.imagen as pena_imagen,
    pena.nombre,
    pena.apellido_paterno,
    pena.apellido_materno,
    se.denominacion_sexo,
    pena.fecha_nacimiento,
    pena.correo_electronico as pena_correo_electronico,
    di.detalle_via,
    di.numero,
    tivi.denominacion_via,
    tizo.denominacion_zona,
    ub.ubigeo,
    ub.departamento,
    ub.provincia,
    ub.distrito,
    te.numero_telefono,
    te.operador,
           --  Aquí está la columna que usará Blade: nombre correspondiente según tipo
        CASE
            WHEN cl.tipo_cliente = 0 THEN peju.nombre_comercial
            WHEN cl.tipo_cliente = 1 THEN pena.nombre
            ELSE 'Nombre no disponible'
        END AS nombre_visible,
        
		CASE
            WHEN cl.tipo_cliente = 0 THEN peju.imagen
            WHEN cl.tipo_cliente = 1 THEN pena.imagen
            ELSE 'Nombre no disponible'
        END AS imagen_visible,
		CASE
            WHEN cl.tipo_cliente = 0 THEN peju.correo_electronico
            WHEN cl.tipo_cliente = 1 THEN pena.correo_electronico
            ELSE 'Nombre no disponible'
        END AS correo_visible

	FROM `clientes` cl
    LEFT JOIN actores ac ON cl.id_actor = ac.id_actor
    LEFT JOIN tipos_documentos tido ON ac.id_tipo_documento = tido.id_tipo_documento
	LEFT JOIN personas_juridicas peju ON ac.id_actor = peju.id_actor
    LEFT JOIN personas_naturales pena ON ac.id_actor = pena.id_actor
    LEFT JOIN sexos se ON pena.id_sexo = se.id_sexo
    LEFT JOIN direcciones di ON ac.id_actor = di.id_actor
    LEFT JOIN tipos_vias tivi ON di.id_tipo_via = tivi.id_tipo_via
    LEFT JOIN tipos_zonas tizo ON di.id_tipo_zona = tizo.id_tipo_zona
    LEFT JOIN ubigeos ub ON di.id_ubigeo = ub.id_ubigeo
    LEFT JOIN telefonos te ON ac.id_actor = te.id_actor
    WHERE cl.estado = 1;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_count_categorias` ()   BEGIN
    SELECT COUNT(*) AS total_categorias FROM categorias;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_count_categorias_mas_vendidas` ()   BEGIN
SELECT 
    c.nombre_categoria,
    SUM(dv.cantidad) AS total_vendidos
FROM detalle_venta dv
INNER JOIN productos p ON dv.id_producto = p.id_producto
INNER JOIN categorias c ON p.id_categoria = c.id_categoria
INNER JOIN ventas v ON dv.id_venta = v.id_venta
INNER JOIN comprobantes com ON v.id_comprobante = com.id_comprobante
WHERE MONTH(com.creado_en) = MONTH(CURDATE())
  AND YEAR(com.creado_en) = YEAR(CURDATE())
GROUP BY c.id_categoria, c.nombre_categoria
ORDER BY total_vendidos DESC
LIMIT 7;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_count_clientes` ()   BEGIN
    SELECT COUNT(*) AS total_clientes FROM clientes;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_count_compras` ()   BEGIN
    SELECT COUNT(*) AS total_compras FROM comprobantes com
    INNER JOIN compras co ON com.id_comprobante = co.id_comprobante
    WHERE com.estado = 1;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_count_compras_mes_actual` ()   BEGIN
    SELECT COUNT(*) AS total_compras_mes
    FROM comprobantes com
    INNER JOIN compras co ON com.id_comprobante = co.id_comprobante
    WHERE com.estado = 0
      AND MONTH(com.creado_en) = MONTH(CURRENT_DATE())
      AND YEAR(com.creado_en) = YEAR(CURRENT_DATE());
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_count_marcas` ()   BEGIN
    SELECT COUNT(*) AS total_marcas FROM marcas;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_count_presentaciones` ()   BEGIN
    SELECT COUNT(*) AS total_presentaciones FROM unidades_medidas;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_count_productos` ()   BEGIN
    SELECT COUNT(*) AS total_productos FROM productos;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_count_proveedores` ()   BEGIN
    SELECT COUNT(*) AS total_proveedores FROM proveedores;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_count_ventas` ()   BEGIN
    SELECT COUNT(*) AS total_ventas FROM comprobantes com
    INNER JOIN ventas ve ON com.id_comprobante = ve.id_comprobante
    WHERE com.estado = 1;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_delete_categoria` (IN `p_id_categoria` INT)   BEGIN
    DELETE FROM categorias WHERE id_categoria = p_id_categoria;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_delete_cliente` (IN `p_id_cliente` INT)   BEGIN
	DECLARE p_id_ubigeo_r INT;
	DECLARE p_id_actor_r INT;
    DECLARE P_tipo_cliente_r BIT;
	SELECT id_actor INTO p_id_actor_r FROM clientes WHERE id_cliente = p_id_cliente;
    SELECT id_ubigeo INTO p_id_ubigeo_r FROM direcciones WHERE id_actor = p_id_actor_r;
	SELECT tipo_cliente INTO P_tipo_cliente_r FROM clientes WHERE id_actor = p_id_actor_r;
    -- Eliminar en el orden inverso al insert para respetar claves foráneas
    DELETE FROM clientes WHERE id_actor = p_id_actor_r;
    DELETE FROM telefonos WHERE id_actor = p_id_actor_r;
    DELETE FROM direcciones WHERE id_actor = p_id_actor_r;
    DELETE FROM ubigeos WHERE id_ubigeo = p_id_ubigeo_r;
    IF P_tipo_cliente_r = 1 THEN
    DELETE FROM personas_naturales WHERE id_actor = p_id_actor_r;
    ELSE
		DELETE FROM personas_juridicas WHERE id_actor = p_id_actor_r;
    END IF;
    DELETE FROM actores WHERE id_actor = p_id_actor_r;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_delete_compra` (IN `p_id_compra` INT)   BEGIN
	DECLARE v_id_comprobante INT;
	DECLARE v_compra_numero INT;

	SELECT id_comprobante INTO v_id_comprobante
    FROM compras
    WHERE id_compra = p_id_compra;

    -- Eliminar productos vinculados a la orden
    DELETE FROM detalle_compra
    WHERE id_compra = p_id_compra;
    
	-- Eliminar la orden de compra en sí
    DELETE FROM compras
    WHERE id_compra = p_id_compra;
    
	DELETE FROM comprobantes
    WHERE id_comprobante = v_id_comprobante;
    
	UPDATE empresa
    SET compra_numero = compra_numero - 1
    WHERE id_empresa = 1;
    

	SELECT compra_numero INTO v_compra_numero
	FROM empresa
	WHERE id_empresa = 1;
    IF v_compra_numero = 0 then
		UPDATE empresa
        SET compra_numero = 1
		WHERE id_empresa = 1;
    end if;
    
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_delete_compra_kardex` (IN `p_id_compra` INT)   BEGIN
    DELETE FROM kardex WHERE id_compra = p_id_compra;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_delete_empleado` (IN `p_id_empleado` INT)   BEGIN
	DECLARE p_id_ubigeo_r INT;
	DECLARE p_id_actor_r INT;
    DECLARE P_tipo_cliente_r BIT;
	SELECT id_actor INTO p_id_actor_r FROM empleados WHERE id_empleado = p_id_empleado;
    SELECT id_ubigeo INTO p_id_ubigeo_r FROM direcciones WHERE id_actor = p_id_actor_r;
	SELECT tipo_cliente INTO P_tipo_cliente_r FROM clientes WHERE id_actor = p_id_actor_r;
    -- Eliminar en el orden inverso al insert para respetar claves foráneas
    DELETE FROM empleados WHERE id_actor = p_id_actor_r;
    DELETE FROM telefonos WHERE id_actor = p_id_actor_r;
    DELETE FROM direcciones WHERE id_actor = p_id_actor_r;
    DELETE FROM ubigeos WHERE id_ubigeo = p_id_ubigeo_r;
    DELETE FROM personas_naturales WHERE id_actor = p_id_actor_r;
    DELETE FROM actores WHERE id_actor = p_id_actor_r;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_delete_kardex` (IN `p_id_producto` INT)   BEGIN
    DELETE FROM kardex WHERE id_producto = p_id_producto;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_delete_marca` (IN `p_id_marca` INT)   BEGIN
    DELETE FROM `marcas`
    WHERE `id_marca` = p_id_marca;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_delete_orden_compra` (IN `p_id_compra` INT)   BEGIN
	DECLARE v_id_comprobante INT;
	SELECT id_comprobante INTO v_id_comprobante
    FROM compras
    WHERE id_compra = p_id_compra;

    -- Eliminar productos vinculados a la orden
    DELETE FROM detalle_compra
    WHERE id_compra = p_id_compra;
    
	-- Eliminar la orden de compra en sí
    DELETE FROM compras
    WHERE id_compra = p_id_compra;
    
	DELETE FROM comprobantes
    WHERE id_comprobante = v_id_comprobante;
    
	UPDATE empresa
    SET orden_compra_numero = orden_compra_numero - 1
    WHERE id_empresa = 1;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_delete_permiso_rol` (IN `p_id_rol_usuario` INT)   BEGIN
    DELETE FROM permisos_roles
    WHERE id_rol_usuario = p_id_rol_usuario;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_delete_producto` (IN `p_id_producto` INT)   BEGIN
    DELETE FROM productos
    WHERE id_producto = p_id_producto;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_delete_producto_por_compra` (IN `p_id_compra` INT)   BEGIN
    DELETE FROM detalle_compra
    WHERE id_compra = p_id_compra;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_delete_producto_por_venta` (IN `p_id_venta` INT)   BEGIN
    DELETE FROM detalle_venta
    WHERE id_venta = p_id_venta;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_delete_proveedor` (IN `p_id_proveedor` INT)   BEGIN
	DECLARE p_id_ubigeo_r INT;
	DECLARE p_id_actor_r INT;
    DECLARE P_tipo_proveedor_r BIT;
	SELECT id_actor INTO p_id_actor_r FROM proveedores WHERE id_proveedor = p_id_proveedor;
    SELECT id_ubigeo INTO p_id_ubigeo_r FROM direcciones WHERE id_actor = p_id_actor_r;
	SELECT tipo_proveedor INTO P_tipo_proveedor_r FROM proveedores WHERE id_actor = p_id_actor_r;
    -- Eliminar en el orden inverso al insert para respetar claves foráneas
    DELETE FROM proveedores WHERE id_actor = p_id_actor_r;
    DELETE FROM telefonos WHERE id_actor = p_id_actor_r;
    DELETE FROM direcciones WHERE id_actor = p_id_actor_r;
    DELETE FROM ubigeos WHERE id_ubigeo = p_id_ubigeo_r;
    IF P_tipo_proveedor_r = 1 THEN
    DELETE FROM personas_naturales WHERE id_actor = p_id_actor_r;
    ELSE
		DELETE FROM personas_juridicas WHERE id_actor = p_id_actor_r;
    END IF;
    DELETE FROM actores WHERE id_actor = p_id_actor_r;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_delete_rol` (IN `p_id_rol_usuario` INT)   BEGIN
    DELETE FROM roles_usuarios
    WHERE id_rol_usuario = p_id_rol_usuario;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_delete_unidad_medida` (IN `p_id_unidad_medida` INT)   BEGIN
    DELETE FROM unidades_medidas
    WHERE id_unidad_medida = p_id_unidad_medida;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_delete_usuario` (IN `p_id_usuario` INT)   BEGIN
	DECLARE var_id_actor_id INT;
	select id_actor into var_id_actor_id from usuarios WHERE id_usuario = p_id_usuario;
    UPDATE empleados set seleccionado = 0 where id_actor = var_id_actor_id;
    DELETE FROM usuarios WHERE id_usuario = p_id_usuario;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_delete_venta` (IN `p_id_venta` INT)   BEGIN
	DECLARE v_id_comprobante INT;
    	DECLARE v_venta_numero INT;

	SELECT id_comprobante INTO v_id_comprobante
    FROM ventas
    WHERE id_venta = p_id_venta;

    -- Eliminar productos vinculados a la orden
    DELETE FROM detalle_venta
    WHERE id_venta = p_id_venta;
    
	-- Eliminar la orden de compra en sí
    DELETE FROM ventas
    WHERE id_venta = p_id_venta;
    
	DELETE FROM comprobantes
    WHERE id_comprobante = v_id_comprobante;
    -- Si tienes comprobantes relacionados, también puedes limpiar eso aquí si lo deseas:
    	UPDATE empresa
    SET venta_numero = venta_numero - 1
    WHERE id_empresa = 1;
    
    	SELECT venta_numero INTO v_venta_numero
	FROM empresa
	WHERE id_empresa = 1;
    IF v_venta_numero = 0 then
		UPDATE empresa
        SET venta_numero = 1
		WHERE id_empresa = 1;
    end if;
    
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_delete_venta_kardex` (IN `p_id_venta` INT)   BEGIN
    DELETE FROM kardex WHERE id_venta = p_id_venta;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_edit_categoria_producto` (IN `p_id_categoria_usada` INT)   BEGIN
    SELECT id_categoria, imagen, nombre_categoria, descripcion, estado FROM `categorias` 	WHERE estado = 1 or id_categoria = p_id_categoria_usada;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_edit_cliente_venta` (IN `p_id_cliente_usado` INT)   BEGIN  
	SELECT
	cl.id_cliente,
    cl.tipo_cliente,
    cl.estado,
	ac.numero_documento,
    tido.nombre_documento,
    peju.imagen as peju_imagen,
    peju.razon_social,
    peju.nombre_comercial,
    peju.sitio_web,
    peju.correo_electronico as peju_correo_electronico,
    pena.imagen as pena_imagen,
    pena.nombre,
    pena.apellido_paterno,
    pena.apellido_materno,
    se.denominacion_sexo,
    pena.fecha_nacimiento,
    pena.correo_electronico as pena_correo_electronico,
    di.detalle_via,
    di.numero,
    tivi.denominacion_via,
    tizo.denominacion_zona,
    ub.ubigeo,
    ub.departamento,
    ub.provincia,
    ub.distrito,
    te.numero_telefono,
    te.operador,
           --  Aquí está la columna que usará Blade: nombre correspondiente según tipo
        CASE
            WHEN cl.tipo_cliente = 0 THEN peju.nombre_comercial
            WHEN cl.tipo_cliente = 1 THEN pena.nombre
            ELSE 'Nombre no disponible'
        END AS nombre_visible,
        
		CASE
            WHEN cl.tipo_cliente = 0 THEN peju.imagen
            WHEN cl.tipo_cliente = 1 THEN pena.imagen
            ELSE 'Nombre no disponible'
        END AS imagen_visible,
		CASE
            WHEN cl.tipo_cliente = 0 THEN peju.correo_electronico
            WHEN cl.tipo_cliente = 1 THEN pena.correo_electronico
            ELSE 'Nombre no disponible'
        END AS correo_visible

	FROM `clientes` cl
    LEFT JOIN actores ac ON cl.id_actor = ac.id_actor
    LEFT JOIN tipos_documentos tido ON ac.id_tipo_documento = tido.id_tipo_documento
	LEFT JOIN personas_juridicas peju ON ac.id_actor = peju.id_actor
    LEFT JOIN personas_naturales pena ON ac.id_actor = pena.id_actor
    LEFT JOIN sexos se ON pena.id_sexo = se.id_sexo
    LEFT JOIN direcciones di ON ac.id_actor = di.id_actor
    LEFT JOIN tipos_vias tivi ON di.id_tipo_via = tivi.id_tipo_via
    LEFT JOIN tipos_zonas tizo ON di.id_tipo_zona = tizo.id_tipo_zona
    LEFT JOIN ubigeos ub ON di.id_ubigeo = ub.id_ubigeo
    LEFT JOIN telefonos te ON ac.id_actor = te.id_actor
    WHERE cl.estado = 1 or cl.id_cliente = p_id_cliente_usado;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_edit_marca_producto` (IN `sp_marca_usada` INT)   BEGIN
    SELECT id_marca, nombre_marca, descripcion, estado FROM `marcas` WHERE estado = 1 or id_marca = sp_marca_usada;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_edit_producto_compra` (IN `p_id_compra` INT)   BEGIN
    SELECT 
        p.id_producto,
        p.imagen,
        p.nombre_producto,
        p.descripcion,
        p.sku,
        p.codigo_barra,
        p.stock_estante,
        p.stock_almacen,
        (p.stock_estante + p.stock_almacen) AS stock_total,
        p.color,
        p.tamano,
        p.material,
        p.estilo,
        p.precio,
        p.estado,
        m.nombre_marca,
        c.nombre_categoria,
        u.unidad_medida,
        de.id_producto_bonus,
        de.cantidad_bonus,
        de.cantidad,
        de.precio_total,
        de.subtotal,
        CASE WHEN de.id_compra IS NOT NULL THEN 1 ELSE 0 END AS seleccionado
    FROM productos p
    LEFT JOIN marcas m ON p.id_marca = m.id_marca
    LEFT JOIN categorias c ON p.id_categoria = c.id_categoria
    LEFT JOIN unidades_medidas u ON p.id_unidad_medida = u.id_unidad_medida
    LEFT JOIN detalle_compra de 
        ON de.id_producto = p.id_producto AND de.id_compra = p_id_compra
    -- WHERE p.estado = 1 OR (de.id_compra IS NOT NULL);
    WHERE p.servicio <> 1;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_edit_producto_venta` (IN `p_id_venta` INT)   BEGIN
    SELECT 
        p.id_producto,
        p.imagen,
        p.nombre_producto,
        p.descripcion,
        p.sku,
        p.codigo_barra,
        p.stock_estante,
        p.stock_almacen,
        p.color,
        p.tamano,
        p.material,
        p.estilo,
        p.precio,
        p.estado,
        p.servicio,
        m.nombre_marca,
        c.nombre_categoria,
        u.unidad_medida,
        de.cantidad,
        de.precio_total,
        de.subtotal,
        CASE WHEN de.id_venta IS NOT NULL THEN 1 ELSE 0 END AS seleccionado
    FROM productos p
    LEFT JOIN marcas m ON p.id_marca = m.id_marca
    LEFT JOIN categorias c ON p.id_categoria = c.id_categoria
    LEFT JOIN unidades_medidas u ON p.id_unidad_medida = u.id_unidad_medida
    LEFT JOIN detalle_venta de 
        ON de.id_producto = p.id_producto AND de.id_venta = p_id_venta
	WHERE p.estado = 1 OR (de.id_venta IS NOT NULL);
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_edit_proveedor_compra` (IN `p_id_proveedor_usado` INT)   BEGIN  
	SELECT
    pr.id_proveedor,
    pr.tipo_proveedor,
    pr.estado,
	ac.numero_documento,
    tido.nombre_documento,
    peju.imagen as peju_imagen,
    peju.razon_social,
    peju.nombre_comercial,
    peju.sitio_web,
    peju.correo_electronico as peju_correo_electronico,
    pena.imagen as pena_imagen,
    pena.nombre,
    pena.apellido_paterno,
    pena.apellido_materno,
    se.denominacion_sexo,
    pena.fecha_nacimiento,
    pena.correo_electronico as pena_correo_electronico,
    di.detalle_via,
    di.numero,
    tivi.denominacion_via,
    tizo.denominacion_zona,
    ub.ubigeo,
    ub.departamento,
    ub.provincia,
    ub.distrito,
    te.numero_telefono,
    te.operador,
           --  Aquí está la columna que usará Blade: nombre correspondiente según tipo
        CASE
            WHEN pr.tipo_proveedor = 0 THEN peju.nombre_comercial
            WHEN pr.tipo_proveedor = 1 THEN pena.nombre
            ELSE 'Nombre no disponible'
        END AS nombre_visible,
        
		CASE
            WHEN pr.tipo_proveedor = 0 THEN peju.imagen
            WHEN pr.tipo_proveedor = 1 THEN pena.imagen
            ELSE 'Nombre no disponible'
        END AS imagen_visible,
		CASE
            WHEN pr.tipo_proveedor = 0 THEN peju.correo_electronico
            WHEN pr.tipo_proveedor = 1 THEN pena.correo_electronico
            ELSE 'Nombre no disponible'
        END AS correo_visible

	FROM `proveedores` pr
    LEFT JOIN actores ac ON pr.id_actor = ac.id_actor
    LEFT JOIN tipos_documentos tido ON ac.id_tipo_documento = tido.id_tipo_documento
	LEFT JOIN personas_juridicas peju ON ac.id_actor = peju.id_actor
    LEFT JOIN personas_naturales pena ON ac.id_actor = pena.id_actor
    LEFT JOIN sexos se ON pena.id_sexo = se.id_sexo
    LEFT JOIN direcciones di ON ac.id_actor = di.id_actor
    LEFT JOIN tipos_vias tivi ON di.id_tipo_via = tivi.id_tipo_via
    LEFT JOIN tipos_zonas tizo ON di.id_tipo_zona = tizo.id_tipo_zona
    LEFT JOIN ubigeos ub ON di.id_ubigeo = ub.id_ubigeo
    LEFT JOIN telefonos te ON ac.id_actor = te.id_actor
    WHERE pr.estado = 1 or pr.id_proveedor = p_id_proveedor_usado;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_edit_rol_usuario` (IN `p_id_rol_usuario_inicio_sesion` INT, `p_id_rol_usuario_seleccionado` INT)   BEGIN
    SELECT 
        id_rol_usuario,
        nombre_rol_usuario,
        estado
    FROM roles_usuarios
    WHERE estado = 1 and id_rol_usuario <> 3 and id_rol_usuario <> p_id_rol_usuario_inicio_sesion or id_rol_usuario = p_id_rol_usuario_seleccionado;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_edit_unidad_medida_producto` (IN `p_unidad_usada` INT)   BEGIN
    SELECT id_unidad_medida,unidad_medida, sigla, descripcion, estado
    FROM unidades_medidas WHERE estado = 1 or id_unidad_medida = p_unidad_usada;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_exception_categoria` (IN `p_id_categoria` INTEGER)   BEGIN
	IF p_id_categoria IS NOT NULL THEN
		SELECT * FROM `categorias` 	WHERE estado = 1 AND id_categoria <> p_id_categoria;
	else
		SELECT * FROM `categorias` 	WHERE estado = 1;
    END IF;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_exception_marca` (IN `p_id_marca` INTEGER)   BEGIN
	IF p_id_marca IS NOT NULL THEN
        SELECT * FROM `marcas` WHERE estado = 1 AND id_marca <> p_id_marca;
    ELSE
        SELECT * FROM `marcas` WHERE estado = 1;
    END IF;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_exception_sexo` (IN `p_id_sexo` INT)   BEGIN
	IF p_id_sexo IS NOT NULL THEN
		SELECT * FROM `sexos` WHERE id_sexo <> p_id_sexo;
	ELSE
		SELECT * FROM `sexos`;
    END IF;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_exception_tipo_documento` (IN `p_id_tipo_documento` INT)   BEGIN
	IF p_id_tipo_documento IS NOT NULL THEN
		SELECT * FROM `tipos_documentos` WHERE id_tipo_documento <> p_id_tipo_documento;
    ELSE
		SELECT * FROM `tipos_documentos`;
    END IF;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_exception_tipo_via` (IN `p_id_tipo_via` INT)   BEGIN
	IF p_id_tipo_via IS NOT NULL THEN
		SELECT * FROM tipos_vias WHERE id_tipo_via <> p_id_tipo_via;
    ELSE
		SELECT * FROM tipos_vias;
    END IF;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_exception_tipo_zona` (IN `p_id_tipo_zona` INT)   BEGIN
	IF p_id_tipo_zona IS NOT NULL THEN
		SELECT * FROM tipos_zonas WHERE id_tipo_zona <> p_id_tipo_zona;
	ELSE
		SELECT * FROM tipos_zonas;
    END IF;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_exception_unidad_medida` (IN `p_id_unidad_medida` INTEGER)   BEGIN
	IF p_id_unidad_medida IS NOT NULL THEN
        SELECT * FROM unidades_medidas WHERE estado = 1 AND id_unidad_medida <> p_id_unidad_medida;
    ELSE
        SELECT * FROM unidades_medidas WHERE estado = 1;
    END IF;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insertar_permiso_rol` (IN `p_id_rol_usuario` INT, IN `p_id_permiso` INT)   BEGIN
    INSERT INTO permisos_roles (id_rol_usuario, id_permiso)
    VALUES (p_id_rol_usuario, p_id_permiso);
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_active_compra` (IN `p_id` INT, IN `p_fecha` DATE, IN `p_monto_total` DECIMAL(10,2), IN `p_monto_igv` DECIMAL(10,2), IN `p_monto_percepcion` DECIMAL(10,2), IN `p_estado_igv` BIT, IN `p_porcentaje_igv` DECIMAL(5,2), IN `p_id_tipo_medio_pago` INT, IN `p_id_proveedor` INT, IN `p_observaciones` VARCHAR(256), IN `p_numero_comprobante` INT, IN `p_serie` VARCHAR(10), IN `p_id_usuario` INT, IN `p_id_tipo_comprobante` INT, IN `p_archivo` VARCHAR(255), IN `p_estado` BIT, IN `p_estado_p_c` BIT, IN `p_estado_a_i` BIT)   BEGIN
    DECLARE last_comprobante_id INT;
	DECLARE last_compra_id INT;
	DECLARE v_id_comprobante INT;
    
	INSERT INTO comprobantes (numero_comprobante, 
    serie, id_usuario, id_tipo_comprobante, 
    archivo, estado, estado_p_c, estado_a_i)
	VALUES (p_numero_comprobante, 
    p_serie, p_id_usuario, p_id_tipo_comprobante, 
    p_archivo, p_estado, p_estado_p_c, p_estado_a_i);
	SET last_comprobante_id = LAST_INSERT_ID();

    
	INSERT INTO compras (fecha, 
    monto_total, monto_igv, 
    monto_percepcion, estado_igv,
    porcentaje_igv, id_tipo_medio_pago, 
    id_proveedor,id_comprobante, observaciones)
	VALUES (p_fecha, 
    p_monto_total, p_monto_igv, 
    p_monto_percepcion, p_estado_igv,
    p_porcentaje_igv, p_id_tipo_medio_pago, 
    p_id_proveedor,last_comprobante_id, p_observaciones);
  	SET last_compra_id = LAST_INSERT_ID();

    SELECT id_comprobante INTO v_id_comprobante
    FROM compras
    WHERE id_compra = p_id;

	UPDATE comprobantes
    SET  estado_p_c = p_estado_p_c
    WHERE id_comprobante = v_id_comprobante;
    
	SELECT last_compra_id;

    
	
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_categoria` (IN `p_imagen` VARCHAR(255), IN `p_nombre_categoria` VARCHAR(30), IN `p_descripcion` VARCHAR(256), IN `p_estado` BIT)   BEGIN
    INSERT INTO categorias (imagen, nombre_categoria, descripcion, estado)
    VALUES (p_imagen, p_nombre_categoria, p_descripcion, p_estado);
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_cliente_legal` (IN `p_imagen` VARCHAR(255), IN `p_razon_social` VARCHAR(24), IN `p_nombre_comercial` VARCHAR(30), IN `p_sitio_web` VARCHAR(60), IN `p_peju_email` VARCHAR(50), IN `p_tipo_cliente` BIT, IN `p_estado` BIT, IN `p_id_tipo_documento` INT, IN `p_numero_documento` VARCHAR(24), IN `p_numero_telefono` VARCHAR(20), IN `p_operador` VARCHAR(50), IN `p_detalle_via` VARCHAR(24), IN `p_numero` INT, IN `p_id_tipo_via` INT, IN `p_id_tipo_zona` INT, IN `p_ubigeo` CHAR(6), IN `p_departamento` VARCHAR(30), IN `p_provincia` VARCHAR(30), IN `p_distrito` VARCHAR(30))   BEGIN
    DECLARE last_actor_id INT;
    DECLARE last_ubigeo_id INT;

	IF p_id_tipo_documento IS NOT NULL OR p_numero_documento IS NOT NULL THEN
		INSERT INTO actores (id_tipo_documento, numero_documento)
		VALUES (p_id_tipo_documento, p_numero_documento);
		SET last_actor_id = LAST_INSERT_ID();
	ELSE
    	INSERT INTO actores (id_tipo_documento, numero_documento)
		VALUES (NULL, NULL);
		SET last_actor_id = LAST_INSERT_ID();
	END IF;

	INSERT INTO personas_juridicas (id_actor, imagen, razon_social, nombre_comercial, sitio_web, correo_electronico)
	VALUES (last_actor_id, p_imagen, p_razon_social, p_nombre_comercial, p_sitio_web, p_peju_email);  
    
	IF p_ubigeo IS NOT NULL OR p_departamento IS NOT NULL OR p_provincia IS NOT NULL OR p_distrito IS NOT NULL THEN
    	INSERT INTO ubigeos (ubigeo, departamento, provincia, distrito)
		VALUES (p_ubigeo, p_departamento, p_provincia, p_distrito);
		SET last_ubigeo_id = LAST_INSERT_ID();
    ELSE
		INSERT INTO ubigeos (ubigeo, departamento, provincia, distrito)
		VALUES (NULL, NULL, NULL, NULL);
		SET last_ubigeo_id = LAST_INSERT_ID();
    END IF;

    INSERT INTO direcciones (id_actor, detalle_via, numero, id_tipo_via, id_ubigeo, id_tipo_zona)
    VALUES (last_actor_id, p_detalle_via, p_numero, p_id_tipo_via, last_ubigeo_id, p_id_tipo_zona);

    INSERT INTO telefonos (id_actor, numero_telefono, operador)
    VALUES (last_actor_id, p_numero_telefono, p_operador);

    INSERT INTO clientes (id_actor, tipo_cliente, estado)
    VALUES (last_actor_id, p_tipo_cliente, p_estado);
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_cliente_natural` (IN `p_imagen` VARCHAR(255), IN `p_nombre` VARCHAR(24), IN `p_apellido_paterno` VARCHAR(30), IN `p_apellido_materno` VARCHAR(30), IN `p_id_sexo` INT, IN `p_fecha_nacimiento` DATE, IN `p_pena_email` VARCHAR(50), IN `p_tipo_cliente` BIT, IN `p_estado` BIT, IN `p_id_tipo_documento` INT, IN `p_numero_documento` VARCHAR(24), IN `p_numero_telefono` VARCHAR(20), IN `p_operador` VARCHAR(50), IN `p_detalle_via` VARCHAR(24), IN `p_numero` INT, IN `p_id_tipo_via` INT, IN `p_id_tipo_zona` INT, IN `p_ubigeo` CHAR(6), IN `p_departamento` VARCHAR(30), IN `p_provincia` VARCHAR(30), IN `p_distrito` VARCHAR(30))   BEGIN
    DECLARE last_actor_id INT;
    DECLARE last_ubigeo_id INT;

	IF p_id_tipo_documento IS NOT NULL OR p_numero_documento IS NOT NULL THEN
		INSERT INTO actores (id_tipo_documento, numero_documento)
		VALUES (p_id_tipo_documento, p_numero_documento);
		SET last_actor_id = LAST_INSERT_ID();
	ELSE
    	INSERT INTO actores (id_tipo_documento, numero_documento)
		VALUES (NULL, NULL);
		SET last_actor_id = LAST_INSERT_ID();
	END IF;
    
	INSERT INTO personas_naturales (id_actor, imagen, nombre, apellido_paterno, apellido_materno, id_sexo, fecha_nacimiento, correo_electronico)
	VALUES (last_actor_id, p_imagen, p_nombre, p_apellido_paterno, p_apellido_materno, p_id_sexo, p_fecha_nacimiento, p_pena_email);


	IF p_ubigeo IS NOT NULL OR p_departamento IS NOT NULL OR p_provincia IS NOT NULL OR p_distrito IS NOT NULL THEN
    	INSERT INTO ubigeos (ubigeo, departamento, provincia, distrito)
		VALUES (p_ubigeo, p_departamento, p_provincia, p_distrito);
		SET last_ubigeo_id = LAST_INSERT_ID();
    ELSE
		INSERT INTO ubigeos (ubigeo, departamento, provincia, distrito)
		VALUES (NULL, NULL, NULL, NULL);
		SET last_ubigeo_id = LAST_INSERT_ID();
    END IF;
	
	INSERT INTO direcciones (id_actor, detalle_via, numero, id_tipo_via, id_ubigeo, id_tipo_zona)
	VALUES (last_actor_id, p_detalle_via, p_numero, p_id_tipo_via, last_ubigeo_id, p_id_tipo_zona);

	INSERT INTO telefonos (id_actor, numero_telefono, operador)
	VALUES (last_actor_id, p_numero_telefono, p_operador);

	INSERT INTO clientes (id_actor, tipo_cliente, estado)
	VALUES (last_actor_id, p_tipo_cliente, p_estado);
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_compra` (IN `p_fecha` DATE, IN `p_monto_total` DECIMAL(10,2), IN `p_monto_igv` DECIMAL(10,2), IN `p_monto_percepcion` DECIMAL(10,2), IN `p_estado_igv` BIT, IN `p_porcentaje_igv` DECIMAL(5,2), IN `p_id_tipo_medio_pago` INT, IN `p_id_proveedor` INT, IN `p_observaciones` VARCHAR(256), IN `p_numero_comprobante` INT, IN `p_serie` VARCHAR(10), IN `p_id_usuario` INT, IN `p_id_tipo_comprobante` INT, IN `p_archivo` VARCHAR(255), IN `p_estado` BIT, IN `p_estado_p_c` BIT, IN `p_estado_a_i` BIT)   BEGIN
    DECLARE last_comprobante_id INT;
	DECLARE last_compra_id INT;

    
	INSERT INTO comprobantes (numero_comprobante, 
    serie, id_usuario, id_tipo_comprobante, 
    archivo, estado, estado_p_c, estado_a_i)
	VALUES (p_numero_comprobante, 
    p_serie, p_id_usuario, p_id_tipo_comprobante, 
    p_archivo, p_estado, p_estado_p_c, p_estado_a_i);
	SET last_comprobante_id = LAST_INSERT_ID();

    
	INSERT INTO compras (fecha, 
    monto_total, monto_igv, 
    monto_percepcion, estado_igv,
    porcentaje_igv, id_tipo_medio_pago, 
    id_proveedor,id_comprobante, observaciones)
	VALUES (p_fecha, 
    p_monto_total, p_monto_igv, 
    p_monto_percepcion, p_estado_igv,
    p_porcentaje_igv, p_id_tipo_medio_pago, 
    p_id_proveedor,last_comprobante_id, p_observaciones);
  	SET last_compra_id = LAST_INSERT_ID();
         
	UPDATE empresa
    SET compra_numero = compra_numero + 1
    WHERE id_empresa = 1;

	SELECT last_compra_id;

    
	
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_empleado` (IN `p_imagen` VARCHAR(255), IN `p_nombre` VARCHAR(24), IN `p_apellido_paterno` VARCHAR(30), IN `p_apellido_materno` VARCHAR(30), IN `p_id_sexo` INT, IN `p_fecha_nacimiento` DATE, IN `p_pena_email` VARCHAR(50), IN `p_estado` BIT, IN `p_cargo` VARCHAR(100), IN `p_id_tipo_documento` INT, IN `p_numero_documento` VARCHAR(24), IN `p_numero_telefono` VARCHAR(20), IN `p_operador` VARCHAR(50), IN `p_detalle_via` VARCHAR(24), IN `p_numero` INT, IN `p_id_tipo_via` INT, IN `p_id_tipo_zona` INT, IN `p_ubigeo` CHAR(6), IN `p_departamento` VARCHAR(30), IN `p_provincia` VARCHAR(30), IN `p_distrito` VARCHAR(30), IN `p_seleccionado` BIT)   BEGIN
    DECLARE last_actor_id INT;
    DECLARE last_ubigeo_id INT;

	IF p_id_tipo_documento IS NOT NULL OR p_numero_documento IS NOT NULL THEN
		INSERT INTO actores (id_tipo_documento, numero_documento)
		VALUES (p_id_tipo_documento, p_numero_documento);
		SET last_actor_id = LAST_INSERT_ID();
	ELSE
    	INSERT INTO actores (id_tipo_documento, numero_documento)
		VALUES (NULL, NULL);
		SET last_actor_id = LAST_INSERT_ID();
	END IF;
    
	INSERT INTO personas_naturales (id_actor, imagen, nombre, apellido_paterno, apellido_materno, id_sexo, fecha_nacimiento, correo_electronico)
	VALUES (last_actor_id, p_imagen, p_nombre, p_apellido_paterno, p_apellido_materno, p_id_sexo, p_fecha_nacimiento, p_pena_email);


	IF p_ubigeo IS NOT NULL OR p_departamento IS NOT NULL OR p_provincia IS NOT NULL OR p_distrito IS NOT NULL THEN
    	INSERT INTO ubigeos (ubigeo, departamento, provincia, distrito)
		VALUES (p_ubigeo, p_departamento, p_provincia, p_distrito);
		SET last_ubigeo_id = LAST_INSERT_ID();
    ELSE
		INSERT INTO ubigeos (ubigeo, departamento, provincia, distrito)
		VALUES (NULL, NULL, NULL, NULL);
		SET last_ubigeo_id = LAST_INSERT_ID();
    END IF;
	
	INSERT INTO direcciones (id_actor, detalle_via, numero, id_tipo_via, id_ubigeo, id_tipo_zona)
	VALUES (last_actor_id, p_detalle_via, p_numero, p_id_tipo_via, last_ubigeo_id, p_id_tipo_zona);

	INSERT INTO telefonos (id_actor, numero_telefono, operador)
	VALUES (last_actor_id, p_numero_telefono, p_operador);

	INSERT INTO empleados (id_actor, estado, cargo, seleccionado)
	VALUES (last_actor_id, p_estado, p_cargo, p_seleccionado);
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_kardex` (IN `p_id_producto` INT, IN `p_transaccion` VARCHAR(50), IN `p_fecha` DATE, IN `p_descripcion` VARCHAR(100), IN `p_entrada` INT, IN `p_salida` INT, IN `p_saldo` INT, IN `p_precio_total` DECIMAL(10,2), IN `p_subtotal` DECIMAL(10,2), IN `p_id_tipo_comprobante` INT, IN `p_id_usuario` INT, IN `p_id_venta` INT, IN `p_id_compra` INT)   BEGIN
    INSERT INTO kardex (
        id_producto,
        transaccion,
        fecha,
        descripcion,
        entrada,
        salida,
        saldo,
        precio_total,
        subtotal,
        id_tipo_comprobante,
        id_usuario,
        id_venta,
        id_compra
    ) VALUES (
        p_id_producto,
        p_transaccion,
        p_fecha,
        p_descripcion,
        p_entrada,
        p_salida,
        p_saldo,
        p_precio_total,
        p_subtotal,
        p_id_tipo_comprobante,
        p_id_usuario,
        p_id_venta,
        p_id_compra
    );
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_marca` (IN `p_nombre_marca` VARCHAR(30), IN `p_descripcion` VARCHAR(256), IN `p_estado` BIT)   BEGIN
    INSERT INTO `marcas` (`nombre_marca`, `descripcion`, `estado`)
    VALUES (p_nombre_marca, p_descripcion, p_estado);
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_orden_compra` (IN `p_fecha` DATE, IN `p_monto_total` DECIMAL(10,2), IN `p_monto_igv` DECIMAL(10,2), IN `p_monto_percepcion` DECIMAL(10,2), IN `p_estado_igv` BIT, IN `p_porcentaje_igv` DECIMAL(5,2), IN `p_id_tipo_medio_pago` INT, IN `p_id_proveedor` INT, IN `p_observaciones` VARCHAR(256), IN `p_numero_comprobante` INT, IN `p_serie` VARCHAR(10), IN `p_id_usuario` INT, IN `p_id_tipo_comprobante` INT, IN `p_archivo` VARCHAR(255), IN `p_estado` BIT, IN `p_estado_p_c` BIT, IN `p_estado_a_i` BIT)   BEGIN
    DECLARE last_comprobante_id INT;
	DECLARE last_compra_id INT;

    
	INSERT INTO comprobantes (numero_comprobante, 
    serie, id_usuario, id_tipo_comprobante, 
    archivo, estado, estado_p_c, estado_a_i)
	VALUES (p_numero_comprobante, 
    p_serie, p_id_usuario, p_id_tipo_comprobante, 
    p_archivo, p_estado, p_estado_p_c, p_estado_a_i);
	SET last_comprobante_id = LAST_INSERT_ID();

    
	INSERT INTO compras (fecha, 
    monto_total, monto_igv, 
    monto_percepcion, estado_igv,
    porcentaje_igv, id_tipo_medio_pago, 
    id_proveedor,id_comprobante, observaciones)
	VALUES (p_fecha, 
    p_monto_total, p_monto_igv, 
    p_monto_percepcion, p_estado_igv,
    p_porcentaje_igv, p_id_tipo_medio_pago, 
    p_id_proveedor,last_comprobante_id, p_observaciones);
  	SET last_compra_id = LAST_INSERT_ID();
         
	UPDATE empresa
    SET orden_compra_numero = orden_compra_numero + 1
    WHERE id_empresa = 1;

	SELECT last_compra_id;

    
	
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_permiso` (IN `p_nombre_permiso` VARCHAR(50), IN `p_estado` BIT)   BEGIN
    INSERT INTO permisos (nombre_permiso, estado) VALUES (p_nombre_permiso, p_estado);
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_pos` (IN `p_fecha` DATE, IN `p_monto_total` DECIMAL(10,2), IN `p_monto_igv` DECIMAL(10,2), IN `p_monto_percepcion` DECIMAL(10,2), IN `p_estado_igv` BIT, IN `p_porcentaje_igv` DECIMAL(5,2), IN `p_id_tipo_medio_pago` INT, IN `p_id_cliente` INT, IN `p_observaciones` VARCHAR(256), IN `p_numero_comprobante` INT, IN `p_serie` VARCHAR(10), IN `p_id_usuario` INT, IN `p_id_tipo_comprobante` INT, IN `p_archivo` VARCHAR(255), IN `p_estado` BIT, IN `p_estado_p_c` BIT, IN `p_estado_a_i` BIT)   BEGIN
    DECLARE last_comprobante_id INT;
	DECLARE last_venta_id INT;

    
	INSERT INTO comprobantes (numero_comprobante, 
    serie, id_usuario, id_tipo_comprobante, 
    archivo, estado, estado_p_c, estado_a_i)
	VALUES (p_numero_comprobante, 
    p_serie, p_id_usuario, p_id_tipo_comprobante, 
    p_archivo, p_estado, p_estado_p_c, p_estado_a_i);
	SET last_comprobante_id = LAST_INSERT_ID();

    
	INSERT INTO ventas (fecha, 
    monto_total, monto_igv, 
    monto_percepcion, estado_igv,
    porcentaje_igv, id_tipo_medio_pago, 
    id_cliente,id_comprobante, observaciones)
	VALUES (p_fecha, 
    p_monto_total, p_monto_igv, 
    p_monto_percepcion, p_estado_igv,
    p_porcentaje_igv, p_id_tipo_medio_pago, 
    p_id_cliente,last_comprobante_id, p_observaciones);
  	SET last_venta_id = LAST_INSERT_ID();
         

	SELECT last_venta_id;

	UPDATE empresa
    SET venta_numero = venta_numero + 1
    WHERE id_empresa = 1;

	
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_producto` (IN `p_imagen` VARCHAR(255), IN `p_nombre_producto` VARCHAR(30), IN `p_descripcion` VARCHAR(256), IN `p_sku` VARCHAR(30), IN `p_codigo_barra` VARCHAR(30), IN `p_stock_estante` INT, IN `p_stock_almacen` INT, IN `p_color` VARCHAR(30), IN `p_tamano` VARCHAR(30), IN `p_material` VARCHAR(30), IN `p_estilo` VARCHAR(30), IN `p_precio` DECIMAL(10,2), IN `p_estado` BIT, IN `p_servicio` BIT, IN `p_id_marca` INT, IN `p_id_categoria` INT, IN `p_id_unidad_medida` INT)   BEGIN
	DECLARE last_producto_id INT;
  INSERT INTO productos (
    imagen, nombre_producto, descripcion, sku, codigo_barra,
    stock_estante, stock_almacen, color, tamano, material,
    estilo, precio, estado, servicio, id_marca, id_categoria, id_unidad_medida
  ) VALUES (
    p_imagen, p_nombre_producto, p_descripcion, p_sku, p_codigo_barra,
    p_stock_estante, p_stock_almacen, p_color, p_tamano, p_material,
    p_estilo, p_precio, p_estado, p_servicio, p_id_marca, p_id_categoria, p_id_unidad_medida
  );
	SET last_producto_id = LAST_INSERT_ID();
	SELECT last_producto_id;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_producto_compra` (IN `last_compra_id` INT, IN `p_id_producto` INT, IN `p_id_producto_bonus` INT, IN `p_cantidad_bonus` INT, IN `p_cantidad` INT, IN `p_precio_total` DECIMAL(10,2), IN `p_subtotal` DECIMAL(10,2))   BEGIN
       
	INSERT INTO detalle_compra (id_compra, 
    id_producto, id_producto_bonus, 
    cantidad_bonus, cantidad, 
    precio_total, subtotal)
	VALUES (last_compra_id, 
    p_id_producto, p_id_producto_bonus, 
    p_cantidad_bonus, p_cantidad, 
    p_precio_total, p_subtotal);
    
    -- Incrementar stock del producto principal
    UPDATE productos
    SET stock_almacen = stock_almacen + p_cantidad
    WHERE id_producto = p_id_producto;

    -- Incrementar stock del producto bonus si existe
    IF p_id_producto_bonus IS NOT NULL AND p_id_producto_bonus IS NOT NULL THEN
        UPDATE productos
        SET stock_almacen = stock_almacen + p_cantidad_bonus
        WHERE id_producto = p_id_producto_bonus;
    END IF;

END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_producto_orden_compra` (IN `last_compra_id` INT, IN `p_id_producto` INT, IN `p_id_producto_bonus` INT, IN `p_cantidad_bonus` INT, IN `p_cantidad` INT, IN `p_precio_total` DECIMAL(10,2), IN `p_subtotal` DECIMAL(10,2))   BEGIN
       
	INSERT INTO detalle_compra (id_compra, 
    id_producto, id_producto_bonus, 
    cantidad_bonus, cantidad, 
    precio_total, subtotal)
	VALUES (last_compra_id, 
    p_id_producto, p_id_producto_bonus, 
    p_cantidad_bonus, p_cantidad, 
    p_precio_total, p_subtotal);
    

END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_producto_pos` (IN `last_venta_id` INT, IN `p_id_producto` INT, IN `p_cantidad` INT, IN `p_precio_total` DECIMAL(10,2), IN `p_subtotal` DECIMAL(10,2))   BEGIN
    -- Insertar detalle de la venta
    INSERT INTO detalle_venta (
        id_venta, 
        id_producto, 
        cantidad, 
        precio_total, 
        subtotal
    )
    VALUES (
        last_venta_id, 
        p_id_producto, 
        p_cantidad, 
        p_precio_total, 
        p_subtotal
    );

    -- Restar la cantidad del producto en inventario
    UPDATE productos
    SET stock_estante = stock_estante - p_cantidad
    WHERE id_producto = p_id_producto;

END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_producto_venta` (IN `last_venta_id` INT, IN `p_id_producto` INT, IN `p_cantidad` INT, IN `p_precio_total` DECIMAL(10,2), IN `p_subtotal` DECIMAL(10,2))   BEGIN
       DECLARE v_stock_estante INT;
	INSERT INTO detalle_venta (id_venta, 
    id_producto, 
    cantidad, 
    precio_total, subtotal)
	VALUES (last_venta_id, 
    p_id_producto, 
    p_cantidad, 
    p_precio_total, p_subtotal);
    
        -- Restar la cantidad del producto en inventario
    UPDATE productos
    SET stock_estante = stock_estante - p_cantidad
    WHERE id_producto = p_id_producto;

    select stock_estante into v_stock_estante from productos where id_producto = p_id_producto;
    
    IF v_stock_estante = 0 then
    update productos
    set estado = 0
    where id_producto = p_id_producto;
    else 
        update productos
    set estado = 1
    where id_producto = p_id_producto;

    end if;
    

END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_proveedor_legal` (IN `p_imagen` VARCHAR(255), IN `p_razon_social` VARCHAR(24), IN `p_nombre_comercial` VARCHAR(30), IN `p_sitio_web` VARCHAR(60), IN `p_peju_email` VARCHAR(50), IN `p_tipo_proveedor` BIT, IN `p_estado` BIT, IN `p_id_tipo_documento` INT, IN `p_numero_documento` VARCHAR(24), IN `p_numero_telefono` VARCHAR(20), IN `p_operador` VARCHAR(50), IN `p_detalle_via` VARCHAR(24), IN `p_numero` INT, IN `p_id_tipo_via` INT, IN `p_id_tipo_zona` INT, IN `p_ubigeo` CHAR(6), IN `p_departamento` VARCHAR(30), IN `p_provincia` VARCHAR(30), IN `p_distrito` VARCHAR(30))   BEGIN
    DECLARE last_actor_id INT;
    DECLARE last_ubigeo_id INT;

	IF p_id_tipo_documento IS NOT NULL OR p_numero_documento IS NOT NULL THEN
		INSERT INTO actores (id_tipo_documento, numero_documento)
		VALUES (p_id_tipo_documento, p_numero_documento);
		SET last_actor_id = LAST_INSERT_ID();
	ELSE
    	INSERT INTO actores (id_tipo_documento, numero_documento)
		VALUES (NULL, NULL);
		SET last_actor_id = LAST_INSERT_ID();
	END IF;

	INSERT INTO personas_juridicas (id_actor, imagen, razon_social, nombre_comercial, sitio_web, correo_electronico)
	VALUES (last_actor_id, p_imagen, p_razon_social, p_nombre_comercial, p_sitio_web, p_peju_email);  
    
	IF p_ubigeo IS NOT NULL OR p_departamento IS NOT NULL OR p_provincia IS NOT NULL OR p_distrito IS NOT NULL THEN
    	INSERT INTO ubigeos (ubigeo, departamento, provincia, distrito)
		VALUES (p_ubigeo, p_departamento, p_provincia, p_distrito);
		SET last_ubigeo_id = LAST_INSERT_ID();
    ELSE
		INSERT INTO ubigeos (ubigeo, departamento, provincia, distrito)
		VALUES (NULL, NULL, NULL, NULL);
		SET last_ubigeo_id = LAST_INSERT_ID();
    END IF;

    INSERT INTO direcciones (id_actor, detalle_via, numero, id_tipo_via, id_ubigeo, id_tipo_zona)
    VALUES (last_actor_id, p_detalle_via, p_numero, p_id_tipo_via, last_ubigeo_id, p_id_tipo_zona);

    INSERT INTO telefonos (id_actor, numero_telefono, operador)
    VALUES (last_actor_id, p_numero_telefono, p_operador);

    INSERT INTO proveedores (id_actor, tipo_proveedor, estado)
    VALUES (last_actor_id, p_tipo_proveedor, p_estado);
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_proveedor_natural` (IN `p_imagen` VARCHAR(255), IN `p_nombre` VARCHAR(24), IN `p_apellido_paterno` VARCHAR(30), IN `p_apellido_materno` VARCHAR(30), IN `p_id_sexo` INT, IN `p_fecha_nacimiento` DATE, IN `p_pena_email` VARCHAR(50), IN `p_tipo_proveedor` BIT, IN `p_estado` BIT, IN `p_id_tipo_documento` INT, IN `p_numero_documento` VARCHAR(24), IN `p_numero_telefono` VARCHAR(20), IN `p_operador` VARCHAR(50), IN `p_detalle_via` VARCHAR(24), IN `p_numero` INT, IN `p_id_tipo_via` INT, IN `p_id_tipo_zona` INT, IN `p_ubigeo` CHAR(6), IN `p_departamento` VARCHAR(30), IN `p_provincia` VARCHAR(30), IN `p_distrito` VARCHAR(30))   BEGIN
    DECLARE last_actor_id INT;
    DECLARE last_ubigeo_id INT;

	IF p_id_tipo_documento IS NOT NULL OR p_numero_documento IS NOT NULL THEN
		INSERT INTO actores (id_tipo_documento, numero_documento)
		VALUES (p_id_tipo_documento, p_numero_documento);
		SET last_actor_id = LAST_INSERT_ID();
	ELSE
    	INSERT INTO actores (id_tipo_documento, numero_documento)
		VALUES (NULL, NULL);
		SET last_actor_id = LAST_INSERT_ID();
	END IF;
    
	INSERT INTO personas_naturales (id_actor, imagen, nombre, apellido_paterno, apellido_materno, id_sexo, fecha_nacimiento, correo_electronico)
	VALUES (last_actor_id, p_imagen, p_nombre, p_apellido_paterno, p_apellido_materno, p_id_sexo, p_fecha_nacimiento, p_pena_email);


	IF p_ubigeo IS NOT NULL OR p_departamento IS NOT NULL OR p_provincia IS NOT NULL OR p_distrito IS NOT NULL THEN
    	INSERT INTO ubigeos (ubigeo, departamento, provincia, distrito)
		VALUES (p_ubigeo, p_departamento, p_provincia, p_distrito);
		SET last_ubigeo_id = LAST_INSERT_ID();
    ELSE
		INSERT INTO ubigeos (ubigeo, departamento, provincia, distrito)
		VALUES (NULL, NULL, NULL, NULL);
		SET last_ubigeo_id = LAST_INSERT_ID();
    END IF;
	
	INSERT INTO direcciones (id_actor, detalle_via, numero, id_tipo_via, id_ubigeo, id_tipo_zona)
	VALUES (last_actor_id, p_detalle_via, p_numero, p_id_tipo_via, last_ubigeo_id, p_id_tipo_zona);

	INSERT INTO telefonos (id_actor, numero_telefono, operador)
	VALUES (last_actor_id, p_numero_telefono, p_operador);

	INSERT INTO proveedores (id_actor, tipo_proveedor, estado)
	VALUES (last_actor_id, p_tipo_proveedor, p_estado);
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_registro` (IN `p_id_usuario` INT, IN `p_accion` VARCHAR(100), IN `p_modulo` VARCHAR(100), IN `p_icono` VARCHAR(100), IN `p_paths` INT)   BEGIN
    INSERT INTO registros (id_usuario, accion, modulo, icono, paths)
    VALUES (p_id_usuario, p_accion, p_modulo, p_icono, p_paths);
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_rol` (IN `p_nombre_rol_usuario` VARCHAR(50), IN `p_estado` BIT(1))   BEGIN
DECLARE var_id_rol int;
    -- Inserción
    INSERT INTO roles_usuarios (
        nombre_rol_usuario,
        estado
    ) VALUES (
        p_nombre_rol_usuario,
        p_estado
    );
	SET var_id_rol = LAST_INSERT_ID();
	SELECT var_id_rol;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_servicio_venta` (IN `last_venta_id` INT, IN `p_id_producto` INT, IN `p_cantidad` INT, IN `p_precio_total` DECIMAL(10,2), IN `p_subtotal` DECIMAL(10,2))   BEGIN
	INSERT INTO detalle_venta (id_venta, 
    id_producto, 
    cantidad, 
    precio_total, subtotal)
	VALUES (last_venta_id, 
    p_id_producto, 
    p_cantidad, 
    p_precio_total, p_subtotal);
      

END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_sesion` (IN `p_id_usuario` INT, IN `p_inicio` DATETIME, IN `p_fin` DATETIME, IN `p_ip` VARCHAR(15), IN `p_net_addres` CHAR(12))   BEGIN
  INSERT INTO sesiones (
    id_usuario,
    inicio,
    fin,
    ip,
    net_addres
  ) VALUES (
    p_id_usuario,
    p_inicio,
    p_fin,
    p_ip,
    p_net_addres
  );
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_unidad_medida` (IN `p_unidad_medida` VARCHAR(30), IN `p_sigla` VARCHAR(10), IN `p_descripcion` VARCHAR(256), IN `p_estado` BIT)   BEGIN
    INSERT INTO unidades_medidas (unidad_medida, sigla, descripcion, estado)
    VALUES (p_unidad_medida, p_sigla, p_descripcion, p_estado);
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_usuario` (IN `p_id_empleado` INT, IN `p_id_rol_usuario` INT, IN `p_estado` BIT, IN `p_usuario` VARCHAR(100), IN `p_contrasena` VARCHAR(255), IN `p_seleccionado` BIT)   BEGIN
	DECLARE var_id_actor INT;
	SELECT id_actor into var_id_actor from empleados where id_empleado = p_id_empleado;
    UPDATE empleados set seleccionado = p_seleccionado where id_empleado = p_id_empleado;
    INSERT INTO usuarios (
        id_rol_usuario,
        id_actor,
        estado,
        usuario,
        contrasena,
        creado_en,
        actualizado_en
    )
    VALUES (
        p_id_rol_usuario,
        var_id_actor,
        p_estado,
        p_usuario,
        p_contrasena,
        CURRENT_TIMESTAMP,
        CURRENT_TIMESTAMP
    );
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_insert_venta` (IN `p_fecha` DATE, IN `p_monto_total` DECIMAL(10,2), IN `p_monto_igv` DECIMAL(10,2), IN `p_monto_percepcion` DECIMAL(10,2), IN `p_estado_igv` BIT, IN `p_porcentaje_igv` DECIMAL(5,2), IN `p_id_tipo_medio_pago` INT, IN `p_id_cliente` INT, IN `p_observaciones` VARCHAR(256), IN `p_numero_comprobante` INT, IN `p_serie` VARCHAR(10), IN `p_id_usuario` INT, IN `p_id_tipo_comprobante` INT, IN `p_archivo` VARCHAR(255), IN `p_estado` BIT, IN `p_estado_p_c` BIT, IN `p_estado_a_i` BIT)   BEGIN
    DECLARE last_comprobante_id INT;
	DECLARE last_venta_id INT;

    
	INSERT INTO comprobantes (numero_comprobante, 
    serie, id_usuario, id_tipo_comprobante, 
    archivo, estado, estado_p_c, estado_a_i)
	VALUES (p_numero_comprobante, 
    p_serie, p_id_usuario, p_id_tipo_comprobante, 
    p_archivo, p_estado, p_estado_p_c, p_estado_a_i);
	SET last_comprobante_id = LAST_INSERT_ID();

    
	INSERT INTO ventas (fecha, 
    monto_total, monto_igv, 
    monto_percepcion, estado_igv,
    porcentaje_igv, id_tipo_medio_pago, 
    id_cliente,id_comprobante, observaciones)
	VALUES (p_fecha, 
    p_monto_total, p_monto_igv, 
    p_monto_percepcion, p_estado_igv,
    p_porcentaje_igv, p_id_tipo_medio_pago, 
    p_id_cliente,last_comprobante_id, p_observaciones);
  	SET last_venta_id = LAST_INSERT_ID();
         
	UPDATE empresa
    SET venta_numero = venta_numero + 1
    WHERE id_empresa = 1;
    
	SELECT last_venta_id;
	
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_marca_producto` ()   BEGIN
    SELECT id_marca, nombre_marca, descripcion, estado FROM `marcas` WHERE estado = 1;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_obtener_permisos_usuario` (IN `p_id_usuario` INT)   BEGIN
    SELECT pr.nombre_permiso
    FROM permisos pr
    INNER JOIN permisos_roles prr ON pr.id_permiso = prr.id_permiso
    INNER JOIN roles_usuarios ru ON ru.id_rol_usuario = prr.id_rol_usuario
    INNER JOIN usuarios us ON us.id_rol_usuario = ru.id_rol_usuario
    WHERE us.id_usuario = p_id_usuario AND pr.estado = 1;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_productos_mas_vendidos_mes` ()   BEGIN
    SELECT 
        p.id_producto,
        p.nombre_producto,
        p.sku,
        p.imagen,
        p.precio,
        SUM(dv.cantidad) AS total_vendido
    FROM detalle_venta dv
    INNER JOIN productos p ON dv.id_producto = p.id_producto
    INNER JOIN ventas v ON dv.id_venta = v.id_venta
    WHERE MONTH(v.fecha) = MONTH(CURDATE())
      AND YEAR(v.fecha) = YEAR(CURDATE())
    GROUP BY p.id_producto, p.nombre_producto, p.imagen, p.precio
    ORDER BY total_vendido DESC
    LIMIT 6;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_producto_compra` ()   BEGIN
    SELECT p.id_producto,p.imagen, p.nombre_producto, p.descripcion, p.sku, p.codigo_barra, 
           p.stock_estante, p.stock_almacen, (p.stock_estante + p.stock_almacen) AS stock_total, 
           p.color, p.tamano, p.material, p.estilo, 
           p.precio, p.estado, 
           m.nombre_marca, c.nombre_categoria, u.unidad_medida 
    FROM productos p
    LEFT JOIN marcas m ON p.id_marca = m.id_marca
    LEFT JOIN categorias c ON p.id_categoria = c.id_categoria
    LEFT JOIN unidades_medidas u ON p.id_unidad_medida = u.id_unidad_medida
    WHERE p.servicio <> 1
    ;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_producto_kardex` ()   BEGIN
    SELECT p.id_producto,p.imagen, p.nombre_producto, p.descripcion, p.sku, p.codigo_barra, 
           p.stock_estante, p.stock_almacen, p.stock_estante , p.color, p.tamano, p.material, p.estilo, 
           p.precio, p.estado, 
           m.nombre_marca, c.nombre_categoria, u.unidad_medida 
    FROM productos p
    LEFT JOIN marcas m ON p.id_marca = m.id_marca
    LEFT JOIN categorias c ON p.id_categoria = c.id_categoria
    LEFT JOIN unidades_medidas u ON p.id_unidad_medida = u.id_unidad_medida;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_producto_venta` ()   BEGIN
    SELECT p.id_producto,p.imagen, p.nombre_producto, p.descripcion, p.sku, p.codigo_barra, 
           p.stock_estante, p.stock_almacen, p.stock_estante , p.color, p.tamano, p.material, p.estilo, 
           p.precio, p.estado, p.servicio,
           m.nombre_marca, c.nombre_categoria, u.unidad_medida 
    FROM productos p
    LEFT JOIN marcas m ON p.id_marca = m.id_marca
    LEFT JOIN categorias c ON p.id_categoria = c.id_categoria
    LEFT JOIN unidades_medidas u ON p.id_unidad_medida = u.id_unidad_medida
    WHERE p.estado = 1;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_proveedor_compra` ()   BEGIN  
	SELECT
    pr.id_proveedor,
    pr.tipo_proveedor,
    pr.estado,
	ac.numero_documento,
    tido.nombre_documento,
    peju.imagen as peju_imagen,
    peju.razon_social,
    peju.nombre_comercial,
    peju.sitio_web,
    peju.correo_electronico as peju_correo_electronico,
    pena.imagen as pena_imagen,
    pena.nombre,
    pena.apellido_paterno,
    pena.apellido_materno,
    se.denominacion_sexo,
    pena.fecha_nacimiento,
    pena.correo_electronico as pena_correo_electronico,
    di.detalle_via,
    di.numero,
    tivi.denominacion_via,
    tizo.denominacion_zona,
    ub.ubigeo,
    ub.departamento,
    ub.provincia,
    ub.distrito,
    te.numero_telefono,
    te.operador,
           --  Aquí está la columna que usará Blade: nombre correspondiente según tipo
        CASE
            WHEN pr.tipo_proveedor = 0 THEN peju.nombre_comercial
            WHEN pr.tipo_proveedor = 1 THEN pena.nombre
            ELSE 'Nombre no disponible'
        END AS nombre_visible,
        
		CASE
            WHEN pr.tipo_proveedor = 0 THEN peju.imagen
            WHEN pr.tipo_proveedor = 1 THEN pena.imagen
            ELSE 'Nombre no disponible'
        END AS imagen_visible,
		CASE
            WHEN pr.tipo_proveedor = 0 THEN peju.correo_electronico
            WHEN pr.tipo_proveedor = 1 THEN pena.correo_electronico
            ELSE 'Nombre no disponible'
        END AS correo_visible

	FROM `proveedores` pr
    LEFT JOIN actores ac ON pr.id_actor = ac.id_actor
    LEFT JOIN tipos_documentos tido ON ac.id_tipo_documento = tido.id_tipo_documento
	LEFT JOIN personas_juridicas peju ON ac.id_actor = peju.id_actor
    LEFT JOIN personas_naturales pena ON ac.id_actor = pena.id_actor
    LEFT JOIN sexos se ON pena.id_sexo = se.id_sexo
    LEFT JOIN direcciones di ON ac.id_actor = di.id_actor
    LEFT JOIN tipos_vias tivi ON di.id_tipo_via = tivi.id_tipo_via
    LEFT JOIN tipos_zonas tizo ON di.id_tipo_zona = tizo.id_tipo_zona
    LEFT JOIN ubigeos ub ON di.id_ubigeo = ub.id_ubigeo
    LEFT JOIN telefonos te ON ac.id_actor = te.id_actor
    WHERE pr.estado = 1;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_reporte_stock` ()   BEGIN
    SELECT 
        p.id_producto,
        p.nombre_producto,
        p.sku,
        p.precio,
        p.imagen,
        p.creado_en,
        (p.stock_estante + p.stock_almacen) AS stock_total,
        ca.id_categoria,
        CASE 
            WHEN (p.stock_estante + p.stock_almacen) = 0 THEN 'Agotado'
            WHEN (p.stock_estante + p.stock_almacen) <= 10 THEN 'Stock bajo'
            ELSE 'En stock'
        END AS estado_stock
    FROM productos p
    INNER JOIN categorias ca ON p.id_categoria = ca.id_categoria
    WHERE p.estado = 1
    ORDER BY p.creado_en DESC;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_show_categoria` (IN `p_categoria_id` INT)   BEGIN
    SELECT * FROM categorias WHERE id_categoria = p_categoria_id;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_show_cliente` (IN `p_id_cliente` INT)   BEGIN  
	SELECT
    cl.id_cliente,
    cl.id_actor,
    cl.tipo_cliente,
    cl.estado,
	ac.numero_documento,
    tido.id_tipo_documento,
    tido.nombre_documento,
    peju.imagen as peju_imagen,
    peju.razon_social,
    peju.nombre_comercial,
    peju.sitio_web,
    peju.correo_electronico as peju_correo_electronico,
    pena.imagen as pena_imagen,
    pena.nombre,
    pena.apellido_paterno,
    pena.apellido_materno,
    se.id_sexo,
    se.denominacion_sexo,
    pena.fecha_nacimiento,
    pena.correo_electronico as pena_correo_electronico,
    di.detalle_via,
    di.numero,
    tivi.id_tipo_via,
    tivi.denominacion_via,
    tizo.id_tipo_zona,
    tizo.denominacion_zona,
    ub.id_ubigeo,
    ub.ubigeo,
    ub.departamento,
    ub.provincia,
    ub.distrito,
    te.numero_telefono,
    te.operador
	FROM `clientes` cl
    LEFT JOIN actores ac ON cl.id_actor = ac.id_actor
    LEFT JOIN tipos_documentos tido ON ac.id_tipo_documento = tido.id_tipo_documento
	LEFT JOIN personas_juridicas peju ON ac.id_actor = peju.id_actor
    LEFT JOIN personas_naturales pena ON ac.id_actor = pena.id_actor
    LEFT JOIN sexos se ON pena.id_sexo = se.id_sexo
    LEFT JOIN direcciones di ON ac.id_actor = di.id_actor
    LEFT JOIN tipos_vias tivi ON di.id_tipo_via = tivi.id_tipo_via
    LEFT JOIN tipos_zonas tizo ON di.id_tipo_zona = tizo.id_tipo_zona
    LEFT JOIN ubigeos ub ON di.id_ubigeo = ub.id_ubigeo
    LEFT JOIN telefonos te ON ac.id_actor = te.id_actor
    WHERE cl.id_cliente = p_id_cliente;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_show_cliente_venta` (IN `p_id_cliente` INT)   BEGIN  
	SELECT
    cl.id_cliente,
    cl.tipo_cliente,
    cl.estado,
	ac.numero_documento,
    tido.nombre_documento,
    peju.imagen as peju_imagen,
    peju.razon_social,
    peju.nombre_comercial,
    peju.sitio_web,
    peju.correo_electronico as peju_correo_electronico,
    pena.imagen as pena_imagen,
    pena.nombre,
    pena.apellido_paterno,
    pena.apellido_materno,
    se.denominacion_sexo,
    pena.fecha_nacimiento,
    pena.correo_electronico as pena_correo_electronico,
    di.detalle_via,
    di.numero,
    tivi.denominacion_via,
    tizo.denominacion_zona,
    ub.ubigeo,
    ub.departamento,
    ub.provincia,
    ub.distrito,
    te.numero_telefono,
    te.operador,

           --  Aquí está la columna que usará Blade: nombre correspondiente según tipo
        CASE
            WHEN cl.tipo_cliente = 0 THEN peju.nombre_comercial
            WHEN cl.tipo_cliente = 1 THEN pena.nombre
            ELSE 'Nombre no disponible'
        END AS nombre_visible,
        
		CASE
            WHEN cl.tipo_cliente = 0 THEN peju.imagen
            WHEN cl.tipo_cliente = 1 THEN pena.imagen
            ELSE 'Nombre no disponible'
        END AS imagen_visible,
		CASE
            WHEN cl.tipo_cliente = 0 THEN peju.correo_electronico
            WHEN cl.tipo_cliente = 1 THEN pena.correo_electronico
            ELSE 'Nombre no disponible'
        END AS correo_visible

	FROM `clientes` cl
    LEFT JOIN actores ac ON cl.id_actor = ac.id_actor
    LEFT JOIN tipos_documentos tido ON ac.id_tipo_documento = tido.id_tipo_documento
	LEFT JOIN personas_juridicas peju ON ac.id_actor = peju.id_actor
    LEFT JOIN personas_naturales pena ON ac.id_actor = pena.id_actor
    LEFT JOIN sexos se ON pena.id_sexo = se.id_sexo
    LEFT JOIN direcciones di ON ac.id_actor = di.id_actor
    LEFT JOIN tipos_vias tivi ON di.id_tipo_via = tivi.id_tipo_via
    LEFT JOIN tipos_zonas tizo ON di.id_tipo_zona = tizo.id_tipo_zona
    LEFT JOIN ubigeos ub ON di.id_ubigeo = ub.id_ubigeo
    LEFT JOIN telefonos te ON ac.id_actor = te.id_actor
    WHERE cl.estado = 1 AND cl.id_cliente = p_id_cliente;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_show_compra` (IN `p_id_compra` INT)   BEGIN
   SELECT
   co.id_compra,
   co.fecha,
   co.monto_total,
   co.monto_igv,
   co.monto_percepcion,
   co.estado_igv,
   co.porcentaje_igv,
   co.id_tipo_medio_pago,
   co.id_proveedor,
   co.observaciones,
   co.id_comprobante,
   com.numero_comprobante,
   com.serie,
   com.id_usuario,
   com.id_tipo_comprobante,
   com.archivo,
   com.estado,
   com.estado_p_c,
   com.estado_a_i
   FROM compras co
   LEFT JOIN comprobantes com ON com.id_comprobante = co.id_comprobante
   WHERE co.id_compra = p_id_compra;
 END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_show_empleado` (IN `p_id_empleado` INT)   BEGIN 
	SELECT
    em.id_empleado,
    em.id_actor,
    em.estado,
    em.cargo,
	ac.numero_documento,
    tido.id_tipo_documento,
    tido.nombre_documento,
    pena.imagen as pena_imagen,
    pena.nombre,
    pena.apellido_paterno,
    pena.apellido_materno,
    se.id_sexo,
    se.denominacion_sexo,
    pena.fecha_nacimiento,
    pena.correo_electronico as pena_correo_electronico,
    di.detalle_via,
    di.numero,
    tivi.id_tipo_via,
    tivi.denominacion_via,
    tizo.id_tipo_zona,
    tizo.denominacion_zona,
    ub.id_ubigeo,
    ub.ubigeo,
    ub.departamento,
    ub.provincia,
    ub.distrito,
    te.numero_telefono,
    te.operador
	FROM `empleados` em
    LEFT JOIN actores ac ON em.id_actor = ac.id_actor
    LEFT JOIN tipos_documentos tido ON ac.id_tipo_documento = tido.id_tipo_documento
    LEFT JOIN personas_naturales pena ON ac.id_actor = pena.id_actor
    LEFT JOIN sexos se ON pena.id_sexo = se.id_sexo
    LEFT JOIN direcciones di ON ac.id_actor = di.id_actor
    LEFT JOIN tipos_vias tivi ON di.id_tipo_via = tivi.id_tipo_via
    LEFT JOIN tipos_zonas tizo ON di.id_tipo_zona = tizo.id_tipo_zona
    LEFT JOIN ubigeos ub ON di.id_ubigeo = ub.id_ubigeo
    LEFT JOIN telefonos te ON ac.id_actor = te.id_actor
    WHERE em.id_empleado = p_id_empleado;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_show_marca` (IN `p_id_marca` INT)   BEGIN
    SELECT * FROM `marcas`
    WHERE `id_marca` = p_id_marca;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_show_orden_compra` (IN `p_id_compra` INT)   BEGIN
   SELECT
   co.id_compra,
   co.fecha,
   co.monto_total,
   co.monto_igv,
   co.monto_percepcion,
   co.estado_igv,
   co.porcentaje_igv,
   co.id_tipo_medio_pago,
   co.id_proveedor,
   co.observaciones,
   com.numero_comprobante,
   com.serie,
   com.id_usuario,
   com.id_tipo_comprobante,
   com.archivo,
   com.estado 
   FROM compras co
   LEFT JOIN comprobantes com ON com.id_comprobante = co.id_comprobante
   WHERE co.id_compra = p_id_compra;
 END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_show_permisos_rol` (IN `p_id_rol_usuario` INT)   BEGIN
    SELECT id_permiso
    FROM permisos_roles
    WHERE id_rol_usuario = p_id_rol_usuario;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_show_producto` (IN `prod_id` INT)   BEGIN
    SELECT p.id_producto, p.imagen, p.nombre_producto, p.descripcion, p.sku, p.codigo_barra, 
           p.stock_estante, p.stock_almacen, p.servicio,
           (p.stock_estante + p.stock_almacen) AS stock_total, 
           p.color, p.tamano, p.material, p.estilo, 
           p.precio, p.estado, p.id_marca, p.id_categoria, p.id_unidad_medida,
           m.nombre_marca, c.nombre_categoria, u.unidad_medida 
    FROM productos p
    LEFT JOIN marcas m ON p.id_marca = m.id_marca
    LEFT JOIN categorias c ON p.id_categoria = c.id_categoria
    LEFT JOIN unidades_medidas u ON p.id_unidad_medida = u.id_unidad_medida
    WHERE p.id_producto = prod_id;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_show_producto_compra` (IN `p_id_compra` INT)   BEGIN
    SELECT p.id_producto,p.imagen, p.nombre_producto, p.descripcion, p.sku, p.codigo_barra, 
           p.stock_estante, p.stock_almacen, (p.stock_estante + p.stock_almacen) AS stock_total, p.color, p.tamano, p.material, p.estilo, 
           p.precio, p.estado,
           m.nombre_marca, c.nombre_categoria, u.unidad_medida,
           de.id_producto_bonus, de.cantidad_bonus, de.cantidad, de.precio_total, de.subtotal,
           CASE WHEN de.id_compra IS NOT NULL THEN 1 ELSE 0 END AS seleccionado
    FROM productos p
    LEFT JOIN marcas m ON p.id_marca = m.id_marca
    LEFT JOIN categorias c ON p.id_categoria = c.id_categoria
    LEFT JOIN unidades_medidas u ON p.id_unidad_medida = u.id_unidad_medida
    LEFT JOIN detalle_compra de ON de.id_producto = p.id_producto
    WHERE de.id_compra = p_id_compra AND (de.id_compra IS NOT NULL);
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_show_producto_kardex` (IN `p_id_producto` INT)   BEGIN
  SELECT
	ka.id_movimiento,
    ka.id_producto,
    ka.transaccion,
    ka.fecha,
    ka.descripcion,
    ka.entrada,
    ka.salida,
    ka.saldo,
    ka.precio_total,
    ka.subtotal,
    ka.id_tipo_comprobante,
    ti.nombre_comprobante,
    ka.id_usuario,
    pena.nombre
  FROM kardex ka
  LEFT JOIN tipos_comprobantes ti ON ka.id_tipo_comprobante = ti.id_tipo_comprobante
  JOIN usuarios us ON ka.id_usuario = us.id_usuario
  JOIN actores ac ON us.id_actor = ac.id_actor
  JOIN personas_naturales pena ON ac.id_actor = pena.id_actor
  WHERE ka.id_producto = p_id_producto
  ORDER BY ka.fecha ASC;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_show_producto_venta` (IN `p_id_venta` INT)   BEGIN
    SELECT p.id_producto,p.imagen, p.nombre_producto, p.descripcion, p.sku, p.codigo_barra, 
           p.stock_estante, p.stock_almacen, (p.stock_estante + p.stock_almacen) AS stock_total, p.color, p.tamano, p.material, p.estilo, 
           p.precio, p.estado, p.servicio,
           m.nombre_marca, c.nombre_categoria, u.unidad_medida,
           de.cantidad, de.precio_total, de.subtotal,
           CASE WHEN de.id_venta IS NOT NULL THEN 1 ELSE 0 END AS seleccionado
    FROM productos p
    LEFT JOIN marcas m ON p.id_marca = m.id_marca
    LEFT JOIN categorias c ON p.id_categoria = c.id_categoria
    LEFT JOIN unidades_medidas u ON p.id_unidad_medida = u.id_unidad_medida
    LEFT JOIN detalle_venta de ON de.id_producto = p.id_producto
    WHERE (de.id_venta IS NOT NULL) AND de.id_venta = p_id_venta;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_show_profile` (IN `p_id_profile` INT)   BEGIN 
	IF p_id_profile = 3 THEN
    	SELECT
		pro.id_propietario as id,
		pro.id_actor,
		1 as estado,
		'propietario' as cargo,
		ac.numero_documento,
		tido.id_tipo_documento,
		tido.nombre_documento,
		pena.imagen as pena_imagen,
		pena.nombre,
		pena.apellido_paterno,
		pena.apellido_materno,
		se.id_sexo,
		se.denominacion_sexo,
		pena.fecha_nacimiento,
		pena.correo_electronico as pena_correo_electronico,
		di.detalle_via,
		di.numero,
		tivi.id_tipo_via,
		tivi.denominacion_via,
		tizo.id_tipo_zona,
		tizo.denominacion_zona,
		ub.id_ubigeo,
		ub.ubigeo,
		ub.departamento,
		ub.provincia,
		ub.distrito,
		te.numero_telefono,
		te.operador
		FROM `propietarios` pro
		LEFT JOIN actores ac ON pro.id_actor = ac.id_actor
        LEFT JOIN usuarios us ON ac.id_actor = us.id_actor
		LEFT JOIN tipos_documentos tido ON ac.id_tipo_documento = tido.id_tipo_documento
		LEFT JOIN personas_naturales pena ON ac.id_actor = pena.id_actor
		LEFT JOIN sexos se ON pena.id_sexo = se.id_sexo
		LEFT JOIN direcciones di ON ac.id_actor = di.id_actor
		LEFT JOIN tipos_vias tivi ON di.id_tipo_via = tivi.id_tipo_via
		LEFT JOIN tipos_zonas tizo ON di.id_tipo_zona = tizo.id_tipo_zona
		LEFT JOIN ubigeos ub ON di.id_ubigeo = ub.id_ubigeo
		LEFT JOIN telefonos te ON ac.id_actor = te.id_actor
		WHERE us.id_usuario = p_id_profile;
    END IF;
	IF p_id_profile != 3 THEN
    	SELECT
		em.id_empleado as id,
		em.id_actor,
		em.estado,
		em.cargo,
		ac.numero_documento,
		tido.id_tipo_documento,
		tido.nombre_documento,
		pena.imagen as pena_imagen,
		pena.nombre,
		pena.apellido_paterno,
		pena.apellido_materno,
		se.id_sexo,
		se.denominacion_sexo,
		pena.fecha_nacimiento,
		pena.correo_electronico as pena_correo_electronico,
		di.detalle_via,
		di.numero,
		tivi.id_tipo_via,
		tivi.denominacion_via,
		tizo.id_tipo_zona,
		tizo.denominacion_zona,
		ub.id_ubigeo,
		ub.ubigeo,
		ub.departamento,
		ub.provincia,
		ub.distrito,
		te.numero_telefono,
		te.operador
		FROM `empleados` em
		LEFT JOIN actores ac ON em.id_actor = ac.id_actor
		LEFT JOIN usuarios us ON ac.id_actor = us.id_actor
		LEFT JOIN tipos_documentos tido ON ac.id_tipo_documento = tido.id_tipo_documento
		LEFT JOIN personas_naturales pena ON ac.id_actor = pena.id_actor
		LEFT JOIN sexos se ON pena.id_sexo = se.id_sexo
		LEFT JOIN direcciones di ON ac.id_actor = di.id_actor
		LEFT JOIN tipos_vias tivi ON di.id_tipo_via = tivi.id_tipo_via
		LEFT JOIN tipos_zonas tizo ON di.id_tipo_zona = tizo.id_tipo_zona
		LEFT JOIN ubigeos ub ON di.id_ubigeo = ub.id_ubigeo
		LEFT JOIN telefonos te ON ac.id_actor = te.id_actor
		WHERE us.id_usuario = p_id_profile;
    END IF;

END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_show_propietario` (IN `p_id_propietario` INT)   BEGIN 
	SELECT
    p.id_propietario,
    p.id_actor,
    'propietario' as cargo,
	ac.numero_documento,
    tido.id_tipo_documento,
    tido.nombre_documento,
    pena.imagen as pena_imagen,
    pena.nombre,
    pena.apellido_paterno,
    pena.apellido_materno,
    se.id_sexo,
    se.denominacion_sexo,
    pena.fecha_nacimiento,
    pena.correo_electronico as pena_correo_electronico,
    di.detalle_via,
    di.numero,
    tivi.id_tipo_via,
    tivi.denominacion_via,
    tizo.id_tipo_zona,
    tizo.denominacion_zona,
    ub.id_ubigeo,
    ub.ubigeo,
    ub.departamento,
    ub.provincia,
    ub.distrito,
    te.numero_telefono,
    te.operador
	FROM `propietarios` p
    LEFT JOIN actores ac ON p.id_actor = ac.id_actor
    LEFT JOIN tipos_documentos tido ON ac.id_tipo_documento = tido.id_tipo_documento
    LEFT JOIN personas_naturales pena ON ac.id_actor = pena.id_actor
    LEFT JOIN sexos se ON pena.id_sexo = se.id_sexo
    LEFT JOIN direcciones di ON ac.id_actor = di.id_actor
    LEFT JOIN tipos_vias tivi ON di.id_tipo_via = tivi.id_tipo_via
    LEFT JOIN tipos_zonas tizo ON di.id_tipo_zona = tizo.id_tipo_zona
    LEFT JOIN ubigeos ub ON di.id_ubigeo = ub.id_ubigeo
    LEFT JOIN telefonos te ON ac.id_actor = te.id_actor
    WHERE p.id_propietario = p_id_propietario;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_show_proveedor` (IN `p_id_proveedor` INT)   BEGIN  
	SELECT
    pr.id_proveedor,
    pr.id_actor,
    pr.tipo_proveedor,
    pr.estado,
	ac.numero_documento,
    tido.id_tipo_documento,
    tido.nombre_documento,
    peju.imagen as peju_imagen,
    peju.razon_social,
    peju.nombre_comercial,
    peju.sitio_web,
    peju.correo_electronico as peju_correo_electronico,
    pena.imagen as pena_imagen,
    pena.nombre,
    pena.apellido_paterno,
    pena.apellido_materno,
    se.id_sexo,
    se.denominacion_sexo,
    pena.fecha_nacimiento,
    pena.correo_electronico as pena_correo_electronico,
    di.detalle_via,
    di.numero,
    tivi.id_tipo_via,
    tivi.denominacion_via,
    tizo.id_tipo_zona,
    tizo.denominacion_zona,
    ub.id_ubigeo,
    ub.ubigeo,
    ub.departamento,
    ub.provincia,
    ub.distrito,
    te.numero_telefono,
    te.operador
	FROM `proveedores` pr
    LEFT JOIN actores ac ON pr.id_actor = ac.id_actor
    LEFT JOIN tipos_documentos tido ON ac.id_tipo_documento = tido.id_tipo_documento
	LEFT JOIN personas_juridicas peju ON ac.id_actor = peju.id_actor
    LEFT JOIN personas_naturales pena ON ac.id_actor = pena.id_actor
    LEFT JOIN sexos se ON pena.id_sexo = se.id_sexo
    LEFT JOIN direcciones di ON ac.id_actor = di.id_actor
    LEFT JOIN tipos_vias tivi ON di.id_tipo_via = tivi.id_tipo_via
    LEFT JOIN tipos_zonas tizo ON di.id_tipo_zona = tizo.id_tipo_zona
    LEFT JOIN ubigeos ub ON di.id_ubigeo = ub.id_ubigeo
    LEFT JOIN telefonos te ON ac.id_actor = te.id_actor
    WHERE pr.id_proveedor = p_id_proveedor;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_show_proveedor_compra` (IN `p_id_proveedor` INT)   BEGIN  
	SELECT
    pr.id_proveedor,
    pr.tipo_proveedor,
    pr.estado,
	ac.numero_documento,
    tido.nombre_documento,
    peju.imagen as peju_imagen,
    peju.razon_social,
    peju.nombre_comercial,
    peju.sitio_web,
    peju.correo_electronico as peju_correo_electronico,
    pena.imagen as pena_imagen,
    pena.nombre,
    pena.apellido_paterno,
    pena.apellido_materno,
    se.denominacion_sexo,
    pena.fecha_nacimiento,
    pena.correo_electronico as pena_correo_electronico,
    di.detalle_via,
    di.numero,
    tivi.denominacion_via,
    tizo.denominacion_zona,
    ub.ubigeo,
    ub.departamento,
    ub.provincia,
    ub.distrito,
    te.numero_telefono,
    te.operador,

           --  Aquí está la columna que usará Blade: nombre correspondiente según tipo
        CASE
            WHEN pr.tipo_proveedor = 0 THEN peju.nombre_comercial
            WHEN pr.tipo_proveedor = 1 THEN pena.nombre
            ELSE 'Nombre no disponible'
        END AS nombre_visible,
        
		CASE
            WHEN pr.tipo_proveedor = 0 THEN peju.imagen
            WHEN pr.tipo_proveedor = 1 THEN pena.imagen
            ELSE 'Nombre no disponible'
        END AS imagen_visible,
		CASE
            WHEN pr.tipo_proveedor = 0 THEN peju.correo_electronico
            WHEN pr.tipo_proveedor = 1 THEN pena.correo_electronico
            ELSE 'Nombre no disponible'
        END AS correo_visible

	FROM `proveedores` pr
    LEFT JOIN actores ac ON pr.id_actor = ac.id_actor
    LEFT JOIN tipos_documentos tido ON ac.id_tipo_documento = tido.id_tipo_documento
	LEFT JOIN personas_juridicas peju ON ac.id_actor = peju.id_actor
    LEFT JOIN personas_naturales pena ON ac.id_actor = pena.id_actor
    LEFT JOIN sexos se ON pena.id_sexo = se.id_sexo
    LEFT JOIN direcciones di ON ac.id_actor = di.id_actor
    LEFT JOIN tipos_vias tivi ON di.id_tipo_via = tivi.id_tipo_via
    LEFT JOIN tipos_zonas tizo ON di.id_tipo_zona = tizo.id_tipo_zona
    LEFT JOIN ubigeos ub ON di.id_ubigeo = ub.id_ubigeo
    LEFT JOIN telefonos te ON ac.id_actor = te.id_actor
    WHERE pr.estado = 1 or pr.id_proveedor = p_id_proveedor;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_show_roles_usuarios` (IN `p_id` INT)   BEGIN
    SELECT 
        id_rol_usuario,
        nombre_rol_usuario,
        estado,
        creado_en,
        actualizado_en
    FROM roles_usuarios WHERE id_rol_usuario = p_id;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_show_tipo_comprobante` (IN `p_id_tipo_comprobante` INT)   BEGIN  
	SELECT
    id_tipo_comprobante,
    nombre_comprobante
    FROM `tipos_comprobantes` WHERE id_tipo_comprobante = p_id_tipo_comprobante;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_show_tipo_medio_pago` (IN `p_id_tipo_medio_pago` INT)   BEGIN
  SELECT id_tipo_medio_pago,
  nombre_medio
  FROM tipos_medios_pagos WHERE id_tipo_medio_pago = p_id_tipo_medio_pago;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_show_unidad_medida` (IN `p_id_unidad_medida` INT)   BEGIN
    SELECT id_unidad_medida, unidad_medida, sigla, descripcion, estado
    FROM unidades_medidas
    WHERE id_unidad_medida = p_id_unidad_medida;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_show_usuario` (IN `p_id_usuario` INT)   BEGIN  
	SELECT
    us.id_usuario,
    us.id_rol_usuario,
    us.id_actor,
    us.estado as estado_us,
    us.usuario,
    us.contrasena,
    us.creado_en,
    us.actualizado_en,
    ro.nombre_rol_usuario,
    ro.estado,
	ac.numero_documento,
    tido.nombre_documento,
    pena.imagen as pena_imagen,
    pena.nombre,
    pena.apellido_paterno,
    pena.apellido_materno,
    se.denominacion_sexo,
    pena.fecha_nacimiento,
    pena.correo_electronico as pena_correo_electronico,
    di.detalle_via,
    di.numero,
    tivi.denominacion_via,
    tizo.denominacion_zona,
    ub.ubigeo,
    ub.departamento,
    ub.provincia,
    ub.distrito,
    te.numero_telefono,
    te.operador,
    ses.inicio,
    em.id_empleado
	FROM `usuarios` us
    LEFT JOIN actores ac ON us.id_actor = ac.id_actor
    LEFT JOIN empleados em ON ac.id_actor = em.id_actor
    LEFT JOIN clientes cli ON ac.id_actor = cli.id_actor
    LEFT JOIN proveedores pro ON ac.id_actor = pro.id_actor
    LEFT JOIN roles_usuarios ro ON us.id_rol_usuario = ro.id_rol_usuario
	LEFT JOIN sesiones ses ON ses.id_sesion = (
	  SELECT s2.id_sesion
	  FROM sesiones s2
	  WHERE s2.id_usuario = us.id_usuario
	  ORDER BY s2.inicio DESC
	  LIMIT 1
	)
    LEFT JOIN tipos_documentos tido ON ac.id_tipo_documento = tido.id_tipo_documento
    LEFT JOIN personas_naturales pena ON ac.id_actor = pena.id_actor
    LEFT JOIN sexos se ON pena.id_sexo = se.id_sexo
    LEFT JOIN direcciones di ON ac.id_actor = di.id_actor
    LEFT JOIN tipos_vias tivi ON di.id_tipo_via = tivi.id_tipo_via
    LEFT JOIN tipos_zonas tizo ON di.id_tipo_zona = tizo.id_tipo_zona
    LEFT JOIN ubigeos ub ON di.id_ubigeo = ub.id_ubigeo
    LEFT JOIN telefonos te ON ac.id_actor = te.id_actor
    where ac.id_actor = p_id_usuario;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_show_venta` (IN `p_id_venta` INT)   BEGIN
   SELECT
   ve.id_venta,
   ve.fecha,
   ve.monto_total,
   ve.monto_igv,
   ve.monto_percepcion,
   ve.estado_igv,
   ve.porcentaje_igv,
   ve.id_tipo_medio_pago,
   ve.id_cliente,
   ve.observaciones,
   ve.id_comprobante,
   com.numero_comprobante,
   com.serie,
   com.id_usuario,
   com.id_tipo_comprobante,
   com.archivo,
   com.estado,
   com.estado_p_c,
   com.estado_a_i
   FROM ventas ve
   LEFT JOIN comprobantes com ON com.id_comprobante = ve.id_comprobante
   WHERE ve.id_venta = p_id_venta;
 END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_signin_usuario` (IN `p_usuario` VARCHAR(8))   BEGIN
    SELECT us.id_usuario, us.estado, us.usuario, us.contrasena, pe.imagen, ro.nombre_rol_usuario as rol, pe.nombre, pe.apellido_paterno FROM usuarios us
    inner join roles_usuarios ro on us.id_rol_usuario = ro.id_rol_usuario
    inner join actores ac on ac.id_actor = us.id_actor
    inner join personas_naturales pe on pe.id_actor = ac.id_actor
    WHERE usuario = p_usuario;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_status_categoria` (IN `p_id_categoria` INT)   BEGIN
    UPDATE categorias
    SET estado = IF(estado = 1, 0, 1)
    WHERE id_categoria = p_id_categoria;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_status_cliente` (IN `p_id_cliente` INT)   BEGIN
    UPDATE clientes
    SET estado = IF(estado = 1, 0, 1)
    WHERE id_cliente = p_id_cliente;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_status_compra` (IN `p_id_comprobante` INT)   BEGIN
    UPDATE comprobantes
    SET estado_a_i = IF(estado_a_i = 1, 0, 1)
    WHERE id_comprobante = p_id_comprobante;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_status_empleado` (IN `p_id_empleado` INT)   BEGIN
    UPDATE empleados
    SET estado = IF(estado = 1, 0, 1)
    WHERE id_empleado = p_id_empleado;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_status_marca` (IN `p_id_marca` INT)   BEGIN
    UPDATE marcas
    SET estado = IF(estado = 1, 0, 1)
    WHERE id_marca = p_id_marca;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_status_producto` (IN `p_id_producto` INT)   BEGIN
    UPDATE productos
    SET estado = IF(estado = 1, 0, 1)
    WHERE id_producto = p_id_producto;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_status_proveedor` (IN `p_id_proveedor` INT)   BEGIN
    UPDATE proveedores
    SET estado = IF(estado = 1, 0, 1)
    WHERE id_proveedor = p_id_proveedor;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_status_rol` (IN `p_id_rol` INT)   BEGIN
    UPDATE roles_usuarios
    SET estado = IF(estado = 1, 0, 1)
    WHERE id_rol_usuario = p_id_rol;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_status_unidad_medida` (IN `p_id_unidad_medida` INT)   BEGIN
    UPDATE unidades_medidas
    SET estado = IF(estado = 1, 0, 1)
    WHERE id_unidad_medida = p_id_unidad_medida;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_status_usuario` (IN `p_id_usuario` INT)   BEGIN
    UPDATE usuarios
    SET estado = IF(estado = 1, 0, 1)
    WHERE id_usuario = p_id_usuario;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_total_por_venta` (IN `p_id_venta` INT)   BEGIN
    SELECT
        SUM(subtotal) AS total_venta
    FROM
        detalle_venta
    WHERE
        id_venta = p_id_venta;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_total_ventas_mes_actual` ()   BEGIN
    SELECT 
        ROUND(SUM(monto_total), 2) AS total_mes
    FROM ventas
    WHERE MONTH(fecha) = MONTH(CURDATE())
      AND YEAR(fecha) = YEAR(CURDATE());
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_unidad_medida_producto` ()   BEGIN
    SELECT id_unidad_medida,unidad_medida, sigla, descripcion, estado
    FROM unidades_medidas WHERE estado = 1;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_update_categoria` (IN `p_id_categoria` INT, IN `p_imagen` VARCHAR(255), IN `p_nombre_categoria` VARCHAR(30), IN `p_descripcion` VARCHAR(256), IN `p_estado` BIT)   BEGIN
    UPDATE categorias
    SET 
        imagen = p_imagen,
        nombre_categoria = p_nombre_categoria,
        descripcion = p_descripcion,
        estado = p_estado
    WHERE id_categoria = p_id_categoria;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_update_cliente_legal` (IN `p_id_cliente` INT, IN `p_imagen` VARCHAR(255), IN `p_razon_social` VARCHAR(24), IN `p_nombre_comercial` VARCHAR(30), IN `p_sitio_web` VARCHAR(30), IN `p_peju_email` VARCHAR(50), IN `p_tipo_cliente` BIT, IN `p_estado` BIT, IN `p_id_tipo_documento` INT, IN `p_numero_documento` VARCHAR(24), IN `p_numero_telefono` VARCHAR(20), IN `p_operador` VARCHAR(50), IN `p_detalle_via` VARCHAR(24), IN `p_numero` INT, IN `p_id_tipo_via` INT, IN `p_id_tipo_zona` INT, IN `p_ubigeo` CHAR(6), IN `p_departamento` VARCHAR(30), IN `p_provincia` VARCHAR(30), IN `p_distrito` VARCHAR(30))   BEGIN
	DECLARE p_id_actor_r INT;
	SELECT id_actor INTO p_id_actor_r FROM clientes WHERE id_cliente = p_id_cliente;
    
	UPDATE actores
	SET id_tipo_documento = p_id_tipo_documento,
		numero_documento = p_numero_documento
	WHERE id_actor = p_id_actor_r;

	UPDATE personas_juridicas
	SET imagen = p_imagen,
		razon_social = p_razon_social,
		nombre_comercial = p_nombre_comercial,
		sitio_web = p_sitio_web,
		correo_electronico = p_peju_email
	WHERE id_actor = p_id_actor_r;

	UPDATE telefonos
	SET numero_telefono = p_numero_telefono,
		operador = p_operador
	WHERE id_actor = p_id_actor_r;

	UPDATE clientes
	SET tipo_cliente = p_tipo_cliente,
		estado = p_estado
	WHERE id_actor = p_id_actor_r;

	-- Suponiendo que la dirección es única por actor
	UPDATE direcciones
	SET detalle_via = p_detalle_via,
		numero = p_numero,
		id_tipo_via = p_id_tipo_via,
		id_tipo_zona = p_id_tipo_zona
	WHERE id_actor = p_id_actor_r;

	-- Actualiza también los datos del ubigeo relacionado
	UPDATE ubigeos u
	JOIN direcciones d ON u.id_ubigeo = d.id_ubigeo
	SET u.ubigeo = p_ubigeo,
		u.departamento = p_departamento,
		u.provincia = p_provincia,
		u.distrito = p_distrito
	WHERE d.id_actor = p_id_actor_r;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_update_cliente_natural` (IN `p_id_cliente` INT, IN `p_imagen` VARCHAR(255), IN `p_nombre` VARCHAR(24), IN `p_apellido_paterno` VARCHAR(30), IN `p_apellido_materno` VARCHAR(30), IN `p_id_sexo` INT, IN `p_fecha_nacimiento` DATE, IN `p_pena_email` VARCHAR(50), IN `p_tipo_cliente` BIT, IN `p_estado` BIT, IN `p_id_tipo_documento` INT, IN `p_numero_documento` VARCHAR(24), IN `p_numero_telefono` VARCHAR(20), IN `p_operador` VARCHAR(50), IN `p_detalle_via` VARCHAR(24), IN `p_numero` INT, IN `p_id_tipo_via` INT, IN `p_id_tipo_zona` INT, IN `p_ubigeo` CHAR(6), IN `p_departamento` VARCHAR(30), IN `p_provincia` VARCHAR(30), IN `p_distrito` VARCHAR(30))   BEGIN
	DECLARE p_id_actor_r INT;
	SELECT id_actor INTO p_id_actor_r FROM clientes WHERE id_cliente = p_id_cliente;
    
	UPDATE actores
	SET id_tipo_documento = p_id_tipo_documento,
		numero_documento = p_numero_documento
	WHERE id_actor = p_id_actor_r;

	UPDATE personas_naturales
	SET imagen = p_imagen,
		nombre = p_nombre,
		apellido_paterno = p_apellido_paterno,
		apellido_materno = p_apellido_materno,
		id_sexo = p_id_sexo,
		fecha_nacimiento = p_fecha_nacimiento,
		correo_electronico = p_pena_email
	WHERE id_actor = p_id_actor_r;

	UPDATE telefonos
	SET numero_telefono = p_numero_telefono,
		operador = p_operador
	WHERE id_actor = p_id_actor_r;

	UPDATE clientes
	SET tipo_cliente = p_tipo_cliente,
		estado = p_estado
	WHERE id_actor = p_id_actor_r;

	-- Suponiendo que la dirección es única por actor
	UPDATE direcciones
	SET detalle_via = p_detalle_via,
		numero = p_numero,
		id_tipo_via = p_id_tipo_via,
		id_tipo_zona = p_id_tipo_zona
	WHERE id_actor = p_id_actor_r;

	-- Actualiza también los datos del ubigeo relacionado
	UPDATE ubigeos u
	JOIN direcciones d ON u.id_ubigeo = d.id_ubigeo
	SET u.ubigeo = p_ubigeo,
		u.departamento = p_departamento,
		u.provincia = p_provincia,
		u.distrito = p_distrito
	WHERE d.id_actor = p_id_actor_r;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_update_compra` (IN `p_id_compra` INT, IN `p_fecha` DATE, IN `p_monto_total` DECIMAL(10,2), IN `p_monto_igv` DECIMAL(10,2), IN `p_monto_percepcion` DECIMAL(10,2), IN `p_estado_igv` BIT, IN `p_porcentaje_igv` DECIMAL(5,2), IN `p_id_tipo_medio_pago` INT, IN `p_id_proveedor` INT, IN `p_observaciones` VARCHAR(256), IN `p_numero_comprobante` INT, IN `p_serie` VARCHAR(10), IN `p_id_usuario` INT, IN `p_id_tipo_comprobante` INT, IN `p_archivo` VARCHAR(255), IN `p_estado` BIT, IN `p_estado_p_c` BIT, IN `p_estado_a_i` BIT)   BEGIN
    DECLARE v_id_comprobante INT;
    -- Actualizar tabla compras
    UPDATE compras
    SET fecha = p_fecha,
        monto_total = p_monto_total,
        monto_igv = p_monto_igv,
        monto_percepcion = p_monto_percepcion,
        estado_igv = p_estado_igv,
        porcentaje_igv = p_porcentaje_igv,
        id_tipo_medio_pago = p_id_tipo_medio_pago,
        id_proveedor = p_id_proveedor,
        observaciones = p_observaciones
    WHERE id_compra = p_id_compra;

    -- Obtener el id_comprobante asociado a la compra

    SELECT id_comprobante INTO v_id_comprobante
    FROM compras
    WHERE id_compra = p_id_compra;


    -- Actualizar tabla comprobantes
    UPDATE comprobantes
    SET numero_comprobante = p_numero_comprobante,
        serie = p_serie,
        id_usuario = p_id_usuario,
        id_tipo_comprobante = p_id_tipo_comprobante,
        archivo = p_archivo,
        estado = p_estado,
        estado_p_c = p_estado_p_c,
        estado_a_i = p_estado_a_i
    WHERE id_comprobante = v_id_comprobante;
    
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_update_empleado` (IN `p_id_empleado` INT, IN `p_imagen` VARCHAR(255), IN `p_nombre` VARCHAR(24), IN `p_apellido_paterno` VARCHAR(30), IN `p_apellido_materno` VARCHAR(30), IN `p_id_sexo` INT, IN `p_fecha_nacimiento` DATE, IN `p_pena_email` VARCHAR(50), IN `p_estado` BIT, IN `p_cargo` VARCHAR(100), IN `p_id_tipo_documento` INT, IN `p_numero_documento` VARCHAR(24), IN `p_numero_telefono` VARCHAR(20), IN `p_operador` VARCHAR(50), IN `p_detalle_via` VARCHAR(24), IN `p_numero` INT, IN `p_id_tipo_via` INT, IN `p_id_tipo_zona` INT, IN `p_ubigeo` CHAR(6), IN `p_departamento` VARCHAR(30), IN `p_provincia` VARCHAR(30), IN `p_distrito` VARCHAR(30))   BEGIN
	DECLARE p_id_actor_r INT;
	SELECT id_actor INTO p_id_actor_r FROM empleados WHERE id_empleado = p_id_empleado;
    
	UPDATE actores
	SET id_tipo_documento = p_id_tipo_documento,
		numero_documento = p_numero_documento
	WHERE id_actor = p_id_actor_r;

	UPDATE personas_naturales
	SET imagen = p_imagen,
		nombre = p_nombre,
		apellido_paterno = p_apellido_paterno,
		apellido_materno = p_apellido_materno,
		id_sexo = p_id_sexo,
		fecha_nacimiento = p_fecha_nacimiento,
		correo_electronico = p_pena_email
	WHERE id_actor = p_id_actor_r;

	UPDATE telefonos
	SET numero_telefono = p_numero_telefono,
		operador = p_operador
	WHERE id_actor = p_id_actor_r;

	UPDATE empleados
	SET estado = p_estado,
		cargo = p_cargo
	WHERE id_actor = p_id_actor_r;

	-- Suponiendo que la dirección es única por actor
	UPDATE direcciones
	SET detalle_via = p_detalle_via,
		numero = p_numero,
		id_tipo_via = p_id_tipo_via,
		id_tipo_zona = p_id_tipo_zona
	WHERE id_actor = p_id_actor_r;

	-- Actualiza también los datos del ubigeo relacionado
	UPDATE ubigeos u
	JOIN direcciones d ON u.id_ubigeo = d.id_ubigeo
	SET u.ubigeo = p_ubigeo,
		u.departamento = p_departamento,
		u.provincia = p_provincia,
		u.distrito = p_distrito
	WHERE d.id_actor = p_id_actor_r;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_update_empresa` (IN `p_id_empresa` INT, IN `p_nombre_empresa` VARCHAR(100), IN `p_propietario` VARCHAR(100), IN `p_ruc` VARCHAR(11), IN `p_direccion` VARCHAR(100), IN `p_porcentaje` DECIMAL(5,2), IN `p_correo` VARCHAR(100), IN `p_telefono` VARCHAR(16), IN `p_orden_compra_serie` VARCHAR(10), IN `p_orden_compra_numero` INT, IN `p_orden_compra_igv` BIT, IN `p_compra_serie` VARCHAR(10), IN `p_compra_numero` INT, IN `p_compra_igv` BIT, IN `p_venta_serie` VARCHAR(10), IN `p_venta_numero` INT, IN `p_venta_igv` BIT, IN `p_tipo_comprobante_id` INT)   BEGIN
    UPDATE empresa
    SET 
        nombre_empresa = p_nombre_empresa,
        propietario = p_propietario,
        ruc = p_ruc,
        direccion = p_direccion,
        porcentaje = p_porcentaje,
        correo = p_correo,
        telefono = p_telefono,
        orden_compra_serie = p_orden_compra_serie,
        orden_compra_numero = p_orden_compra_numero,
        orden_compra_igv = p_orden_compra_igv,
        compra_serie = p_compra_serie,
        compra_numero = p_compra_numero,
        compra_igv = p_compra_igv,
        venta_serie = p_venta_serie,
        venta_numero = p_venta_numero,
        venta_igv = p_venta_igv,
        tipo_comprobante_id = p_tipo_comprobante_id
    WHERE id_empresa = p_id_empresa;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_update_marca` (IN `p_id_marca` INT, IN `p_nombre_marca` VARCHAR(30), IN `p_descripcion` VARCHAR(256), IN `p_estado` BIT)   BEGIN
    UPDATE `marcas`
    SET `nombre_marca` = p_nombre_marca,
        `descripcion` = p_descripcion,
        `estado` = p_estado
    WHERE `id_marca` = p_id_marca;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_update_name_password` (IN `p_id_usuario` INT, IN `p_password` VARCHAR(255))   BEGIN
    -- Actualizar datos del usuario
    UPDATE usuarios
    SET contrasena = p_password
    WHERE id_usuario = p_id_usuario;

END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_update_name_user` (IN `p_id_usuario` INT, IN `p_usuario` VARCHAR(100))   BEGIN
    -- Actualizar datos del usuario
    UPDATE usuarios
    SET usuario = p_usuario
    WHERE id_usuario = p_id_usuario;

END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_update_orden_compra` (IN `p_id_compra` INT, IN `p_fecha` DATE, IN `p_monto_total` DECIMAL(10,2), IN `p_monto_igv` DECIMAL(10,2), IN `p_monto_percepcion` DECIMAL(10,2), IN `p_estado_igv` BIT, IN `p_porcentaje_igv` DECIMAL(5,2), IN `p_id_tipo_medio_pago` INT, IN `p_id_proveedor` INT, IN `p_observaciones` VARCHAR(256), IN `p_numero_comprobante` INT, IN `p_serie` VARCHAR(10), IN `p_id_usuario` INT, IN `p_id_tipo_comprobante` INT, IN `p_archivo` VARCHAR(255), IN `p_estado` BIT, IN `p_estado_p_c` BIT, IN `p_estado_a_i` BIT)   BEGIN
    DECLARE v_id_comprobante INT;
    -- Actualizar tabla compras
    UPDATE compras
    SET fecha = p_fecha,
        monto_total = p_monto_total,
        monto_igv = p_monto_igv,
        monto_percepcion = p_monto_percepcion,
        estado_igv = p_estado_igv,
        porcentaje_igv = p_porcentaje_igv,
        id_tipo_medio_pago = p_id_tipo_medio_pago,
        id_proveedor = p_id_proveedor,
        observaciones = p_observaciones
    WHERE id_compra = p_id_compra;

    -- Obtener el id_comprobante asociado a la compra

    SELECT id_comprobante INTO v_id_comprobante
    FROM compras
    WHERE id_compra = p_id_compra;


    -- Actualizar tabla comprobantes
    UPDATE comprobantes
    SET numero_comprobante = p_numero_comprobante,
        serie = p_serie,
        id_usuario = p_id_usuario,
        id_tipo_comprobante = p_id_tipo_comprobante,
        archivo = p_archivo,
        estado = p_estado,
        estado_p_c = p_estado_p_c,
        estado_a_i = p_estado_a_i
    WHERE id_comprobante = v_id_comprobante;
    
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_update_producto` (IN `p_id_producto` INT, IN `p_imagen` VARCHAR(255), IN `p_nombre_producto` VARCHAR(30), IN `p_descripcion` VARCHAR(256), IN `p_sku` VARCHAR(30), IN `p_codigo_barra` VARCHAR(30), IN `p_stock_estante` INT, IN `p_stock_almacen` INT, IN `p_color` VARCHAR(30), IN `p_tamano` VARCHAR(30), IN `p_material` VARCHAR(30), IN `p_estilo` VARCHAR(30), IN `p_precio` DECIMAL(10,2), IN `p_estado` BIT, IN `p_servicio` BIT, IN `p_id_marca` INT, IN `p_id_categoria` INT, IN `p_id_unidad_medida` INT)   BEGIN
    UPDATE productos
    SET
        imagen = p_imagen,
        nombre_producto = p_nombre_producto,
        descripcion = p_descripcion,
        sku = p_sku,
        codigo_barra = p_codigo_barra,
        stock_estante = p_stock_estante,
        stock_almacen = p_stock_almacen,
        color = p_color,
        tamano = p_tamano,
        material = p_material,
        estilo = p_estilo,
        precio = p_precio,
        estado = p_estado,
        servicio = p_servicio,
        id_marca = p_id_marca,
        id_categoria = p_id_categoria,
        id_unidad_medida = p_id_unidad_medida
    WHERE id_producto = p_id_producto;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_update_propietario` (IN `p_id_propietario` INT, IN `p_imagen` VARCHAR(255), IN `p_nombre` VARCHAR(24), IN `p_apellido_paterno` VARCHAR(30), IN `p_apellido_materno` VARCHAR(30), IN `p_id_sexo` INT, IN `p_fecha_nacimiento` DATE, IN `p_pena_email` VARCHAR(50), IN `p_estado` BIT, IN `p_cargo` VARCHAR(100), IN `p_id_tipo_documento` INT, IN `p_numero_documento` VARCHAR(24), IN `p_numero_telefono` VARCHAR(20), IN `p_operador` VARCHAR(50), IN `p_detalle_via` VARCHAR(24), IN `p_numero` INT, IN `p_id_tipo_via` INT, IN `p_id_tipo_zona` INT, IN `p_ubigeo` CHAR(6), IN `p_departamento` VARCHAR(30), IN `p_provincia` VARCHAR(30), IN `p_distrito` VARCHAR(30))   BEGIN
	DECLARE p_id_actor_r INT;
	SELECT id_actor INTO p_id_actor_r FROM propietarios WHERE id_propietario = p_id_propietario;
    
	UPDATE actores
	SET id_tipo_documento = p_id_tipo_documento,
		numero_documento = p_numero_documento
	WHERE id_actor = p_id_actor_r;

	UPDATE personas_naturales
	SET imagen = p_imagen,
		nombre = p_nombre,
		apellido_paterno = p_apellido_paterno,
		apellido_materno = p_apellido_materno,
		id_sexo = p_id_sexo,
		fecha_nacimiento = p_fecha_nacimiento,
		correo_electronico = p_pena_email
	WHERE id_actor = p_id_actor_r;

	UPDATE telefonos
	SET numero_telefono = p_numero_telefono,
		operador = p_operador
	WHERE id_actor = p_id_actor_r;

	UPDATE empleados
	SET estado = p_estado,
		cargo = p_cargo
	WHERE id_actor = p_id_actor_r;

	-- Suponiendo que la dirección es única por actor
	UPDATE direcciones
	SET detalle_via = p_detalle_via,
		numero = p_numero,
		id_tipo_via = p_id_tipo_via,
		id_tipo_zona = p_id_tipo_zona
	WHERE id_actor = p_id_actor_r;

	-- Actualiza también los datos del ubigeo relacionado
	UPDATE ubigeos u
	JOIN direcciones d ON u.id_ubigeo = d.id_ubigeo
	SET u.ubigeo = p_ubigeo,
		u.departamento = p_departamento,
		u.provincia = p_provincia,
		u.distrito = p_distrito
	WHERE d.id_actor = p_id_actor_r;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_update_proveedor_legal` (IN `p_id_proveedor` INT, IN `p_imagen` VARCHAR(255), IN `p_razon_social` VARCHAR(24), IN `p_nombre_comercial` VARCHAR(30), IN `p_sitio_web` VARCHAR(30), IN `p_peju_email` VARCHAR(50), IN `p_tipo_proveedor` BIT, IN `p_estado` BIT, IN `p_id_tipo_documento` INT, IN `p_numero_documento` VARCHAR(24), IN `p_numero_telefono` VARCHAR(20), IN `p_operador` VARCHAR(50), IN `p_detalle_via` VARCHAR(24), IN `p_numero` INT, IN `p_id_tipo_via` INT, IN `p_id_tipo_zona` INT, IN `p_ubigeo` CHAR(6), IN `p_departamento` VARCHAR(30), IN `p_provincia` VARCHAR(30), IN `p_distrito` VARCHAR(30))   BEGIN
	DECLARE p_id_actor_r INT;
	SELECT id_actor INTO p_id_actor_r FROM proveedores WHERE id_proveedor = p_id_proveedor;
    
	UPDATE actores
	SET id_tipo_documento = p_id_tipo_documento,
		numero_documento = p_numero_documento
	WHERE id_actor = p_id_actor_r;

	UPDATE personas_juridicas
	SET imagen = p_imagen,
		razon_social = p_razon_social,
		nombre_comercial = p_nombre_comercial,
		sitio_web = p_sitio_web,
		correo_electronico = p_peju_email
	WHERE id_actor = p_id_actor_r;

	UPDATE telefonos
	SET numero_telefono = p_numero_telefono,
		operador = p_operador
	WHERE id_actor = p_id_actor_r;

	UPDATE proveedores
	SET tipo_proveedor = p_tipo_proveedor,
		estado = p_estado
	WHERE id_actor = p_id_actor_r;

	-- Suponiendo que la dirección es única por actor
	UPDATE direcciones
	SET detalle_via = p_detalle_via,
		numero = p_numero,
		id_tipo_via = p_id_tipo_via,
		id_tipo_zona = p_id_tipo_zona
	WHERE id_actor = p_id_actor_r;

	-- Actualiza también los datos del ubigeo relacionado
	UPDATE ubigeos u
	JOIN direcciones d ON u.id_ubigeo = d.id_ubigeo
	SET u.ubigeo = p_ubigeo,
		u.departamento = p_departamento,
		u.provincia = p_provincia,
		u.distrito = p_distrito
	WHERE d.id_actor = p_id_actor_r;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_update_proveedor_natural` (IN `p_id_proveedor` INT, IN `p_imagen` VARCHAR(255), IN `p_nombre` VARCHAR(24), IN `p_apellido_paterno` VARCHAR(30), IN `p_apellido_materno` VARCHAR(30), IN `p_id_sexo` INT, IN `p_fecha_nacimiento` DATE, IN `p_pena_email` VARCHAR(50), IN `p_tipo_proveedor` BIT, IN `p_estado` BIT, IN `p_id_tipo_documento` INT, IN `p_numero_documento` VARCHAR(24), IN `p_numero_telefono` VARCHAR(20), IN `p_operador` VARCHAR(50), IN `p_detalle_via` VARCHAR(24), IN `p_numero` INT, IN `p_id_tipo_via` INT, IN `p_id_tipo_zona` INT, IN `p_ubigeo` CHAR(6), IN `p_departamento` VARCHAR(30), IN `p_provincia` VARCHAR(30), IN `p_distrito` VARCHAR(30))   BEGIN
	DECLARE p_id_actor_r INT;
	SELECT id_actor INTO p_id_actor_r FROM proveedores WHERE id_proveedor = p_id_proveedor;
    
	UPDATE actores
	SET id_tipo_documento = p_id_tipo_documento,
		numero_documento = p_numero_documento
	WHERE id_actor = p_id_actor_r;

	UPDATE personas_naturales
	SET imagen = p_imagen,
		nombre = p_nombre,
		apellido_paterno = p_apellido_paterno,
		apellido_materno = p_apellido_materno,
		id_sexo = p_id_sexo,
		fecha_nacimiento = p_fecha_nacimiento,
		correo_electronico = p_pena_email
	WHERE id_actor = p_id_actor_r;

	UPDATE telefonos
	SET numero_telefono = p_numero_telefono,
		operador = p_operador
	WHERE id_actor = p_id_actor_r;

	UPDATE proveedores
	SET tipo_proveedor = p_tipo_proveedor,
		estado = p_estado
	WHERE id_actor = p_id_actor_r;

	-- Suponiendo que la dirección es única por actor
	UPDATE direcciones
	SET detalle_via = p_detalle_via,
		numero = p_numero,
		id_tipo_via = p_id_tipo_via,
		id_tipo_zona = p_id_tipo_zona
	WHERE id_actor = p_id_actor_r;

	-- Actualiza también los datos del ubigeo relacionado
	UPDATE ubigeos u
	JOIN direcciones d ON u.id_ubigeo = d.id_ubigeo
	SET u.ubigeo = p_ubigeo,
		u.departamento = p_departamento,
		u.provincia = p_provincia,
		u.distrito = p_distrito
	WHERE d.id_actor = p_id_actor_r;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_update_rol` (IN `p_id_rol_usuario` INT, IN `p_nombre_rol_usuario` VARCHAR(50), IN `p_estado` BIT(1))   BEGIN
    UPDATE roles_usuarios
    SET 
        nombre_rol_usuario = p_nombre_rol_usuario,
        estado = p_estado,
        actualizado_en = CURRENT_TIMESTAMP
    WHERE id_rol_usuario = p_id_rol_usuario;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_update_unidad_medida` (IN `p_id_unidad_medida` INT, IN `p_unidad_medida` VARCHAR(30), IN `p_sigla` VARCHAR(10), IN `p_descripcion` VARCHAR(256), IN `p_estado` BIT)   BEGIN
    UPDATE unidades_medidas
    SET unidad_medida = p_unidad_medida,
        sigla = p_sigla,
        descripcion = p_descripcion,
        estado = p_estado
    WHERE id_unidad_medida = p_id_unidad_medida;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_update_usuario` (IN `p_id_empleado` INT, IN `p_id_usuario` INT, IN `p_id_rol_usuario` INT, IN `p_estado` BIT, IN `p_usuario` VARCHAR(100), IN `p_contrasena` VARCHAR(255), IN `p_seleccionado` BIT)   BEGIN
    UPDATE empleados set seleccionado = p_seleccionado where id_empleado = p_id_empleado;
    -- Actualizar datos del usuario
    UPDATE usuarios
    SET
        id_rol_usuario = p_id_rol_usuario,
        estado = p_estado,
        usuario = p_usuario,
        contrasena = p_contrasena,
        actualizado_en = CURRENT_TIMESTAMP
    WHERE id_usuario = p_id_usuario;

END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_update_venta` (IN `p_id_venta` INT, IN `p_fecha` DATE, IN `p_monto_total` DECIMAL(10,2), IN `p_monto_igv` DECIMAL(10,2), IN `p_monto_percepcion` DECIMAL(10,2), IN `p_estado_igv` BIT, IN `p_porcentaje_igv` DECIMAL(5,2), IN `p_id_tipo_medio_pago` INT, IN `p_id_cliente` INT, IN `p_observaciones` VARCHAR(256), IN `p_numero_comprobante` INT, IN `p_serie` VARCHAR(10), IN `p_id_usuario` INT, IN `p_id_tipo_comprobante` INT, IN `p_archivo` VARCHAR(255), IN `p_estado` BIT, IN `p_estado_p_c` BIT, IN `p_estado_a_i` BIT)   BEGIN
    DECLARE v_id_comprobante INT;
    -- Actualizar tabla compras
    UPDATE ventas
    SET fecha = p_fecha,
        monto_total = p_monto_total,
        monto_igv = p_monto_igv,
        monto_percepcion = p_monto_percepcion,
        estado_igv = p_estado_igv,
        porcentaje_igv = p_porcentaje_igv,
        id_tipo_medio_pago = p_id_tipo_medio_pago,
        id_cliente = p_id_cliente,
        observaciones = p_observaciones
    WHERE id_venta = p_id_venta;

    -- Obtener el id_comprobante asociado a la compra

    SELECT id_comprobante INTO v_id_comprobante
    FROM ventas
    WHERE id_venta = p_id_venta;


    -- Actualizar tabla comprobantes
    UPDATE comprobantes
    SET numero_comprobante = p_numero_comprobante,
        serie = p_serie,
        id_usuario = p_id_usuario,
        id_tipo_comprobante = p_id_tipo_comprobante,
        archivo = p_archivo,
        estado = p_estado,
        estado_p_c = p_estado_p_c,
        estado_a_i = p_estado_a_i
    WHERE id_comprobante = v_id_comprobante;
    
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_ventas_diarias_promedio` ()   BEGIN
    SELECT 
        ROUND(SUM(monto_total) / NULLIF(COUNT(DISTINCT fecha), 0), 2) AS promedio_diario
    FROM ventas
    WHERE monto_total > 0
      AND fecha >= CURDATE() - INTERVAL 7 DAY;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_ventas_mes_actual` ()   BEGIN
    SELECT 
        DATE(fecha) AS dia,
        SUM(monto_total) AS total
    FROM ventas
    WHERE MONTH(fecha) = MONTH(CURDATE()) AND YEAR(fecha) = YEAR(CURDATE())
    GROUP BY DATE(fecha)
    ORDER BY dia ASC;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_ventas_ultimos_7_dias` ()   BEGIN
    SELECT DATE(fecha) AS dia, SUM(monto_total) AS total
    FROM ventas
    WHERE fecha >= CURDATE() - INTERVAL 7 DAY
    GROUP BY DATE(fecha)
    ORDER BY dia ASC;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_activate_orden_compra` ()   BEGIN
   SELECT
   co.id_compra,
   co.fecha,
   co.monto_total,
   co.observaciones,
   ti.id_tipo_medio_pago,
   ti.nombre_medio,
   po.id_proveedor,
   po.id_actor,
   po.tipo_proveedor,
   po.estado as estado_po,
   com.id_comprobante,
   com.serie,
   com.numero_comprobante,
   com.id_usuario,
   com.archivo,
   com.estado as estado_com,
   com.estado_p_c,
   tico.id_tipo_comprobante,
   tico.nombre_comprobante,
   pe.imagen,
   pe.nombre_comercial,
   ac.numero_documento,
   pena.imagen,
   pena.nombre,
              --  Aquí está la columna que usará Blade: nombre correspondiente según tipo
        CASE
            WHEN po.tipo_proveedor = 0 THEN pe.nombre_comercial
            WHEN po.tipo_proveedor = 1 THEN pena.nombre
            ELSE 'Nombre no disponible'
        END AS nombre_visible,
        
		CASE
            WHEN po.tipo_proveedor = 0 THEN pe.imagen
            WHEN po.tipo_proveedor = 1 THEN pena.imagen
            ELSE 'Nombre no disponible'
        END AS imagen_visible
   
   FROM compras co
   LEFT JOIN tipos_medios_pagos ti ON ti.id_tipo_medio_pago = co.id_tipo_medio_pago
   LEFT JOIN proveedores po ON po.id_proveedor = co.id_proveedor
   LEFT JOIN actores ac ON ac.id_actor = po.id_actor
   LEFT JOIN personas_juridicas pe ON pe.id_actor = ac.id_actor
   LEFT JOIN personas_naturales pena ON pena.id_actor = ac.id_actor
   LEFT JOIN comprobantes com ON com.id_comprobante = co.id_comprobante
   LEFT JOIN tipos_comprobantes tico ON tico.id_tipo_comprobante = com.id_tipo_comprobante
   WHERE com.estado = 0 AND com.estado_p_c = 0;

 END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_active_categoria` ()   BEGIN
    SELECT ca.id_categoria, ca.nombre_categoria, ca.imagen, count(pro.id_producto) as cantidad_producto
    FROM categorias ca
    left join productos pro ON ca.id_categoria = pro.id_categoria
    WHERE ca.estado = 1
	group by ca.id_categoria, ca.nombre_categoria, ca.imagen;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_active_empleado` ()   BEGIN  
	SELECT
    em.id_empleado,
    em.estado,
    em.cargo,
    em.id_actor,
	ac.numero_documento,
    tido.nombre_documento,
    pena.imagen as pena_imagen,
    pena.nombre,
    pena.apellido_paterno,
    pena.apellido_materno,
    se.denominacion_sexo,
    pena.fecha_nacimiento,
    pena.correo_electronico as pena_correo_electronico,
    di.detalle_via,
    di.numero,
    tivi.denominacion_via,
    tizo.denominacion_zona,
    ub.ubigeo,
    ub.departamento,
    ub.provincia,
    ub.distrito,
    te.numero_telefono,
    te.operador
	FROM `empleados` em
    LEFT JOIN actores ac ON em.id_actor = ac.id_actor
    LEFT JOIN tipos_documentos tido ON ac.id_tipo_documento = tido.id_tipo_documento
    LEFT JOIN personas_naturales pena ON ac.id_actor = pena.id_actor
    LEFT JOIN sexos se ON pena.id_sexo = se.id_sexo
    LEFT JOIN direcciones di ON ac.id_actor = di.id_actor
    LEFT JOIN tipos_vias tivi ON di.id_tipo_via = tivi.id_tipo_via
    LEFT JOIN tipos_zonas tizo ON di.id_tipo_zona = tizo.id_tipo_zona
    LEFT JOIN ubigeos ub ON di.id_ubigeo = ub.id_ubigeo
    LEFT JOIN telefonos te ON ac.id_actor = te.id_actor
    WHERE em.estado = 1 AND em.seleccionado = 0;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_admin_empleado` ()   BEGIN  
	SELECT
    em.id_empleado,
    em.estado,
    em.id_actor,
    em.cargo,
	ac.numero_documento,
    tido.nombre_documento,
    pena.imagen as pena_imagen,
    pena.nombre,
    pena.apellido_paterno,
    pena.apellido_materno,
    se.denominacion_sexo,
    pena.fecha_nacimiento,
    pena.correo_electronico as pena_correo_electronico,
    di.detalle_via,
    di.numero,
    tivi.denominacion_via,
    tizo.denominacion_zona,
    ub.ubigeo,
    ub.departamento,
    ub.provincia,
    ub.distrito,
    te.numero_telefono,
    te.operador,
    count(us.id_usuario) as cantidad_usuarios
	FROM `empleados` em
    LEFT JOIN actores ac ON em.id_actor = ac.id_actor
    LEFT JOIN tipos_documentos tido ON ac.id_tipo_documento = tido.id_tipo_documento
    LEFT JOIN personas_naturales pena ON ac.id_actor = pena.id_actor
    LEFT JOIN sexos se ON pena.id_sexo = se.id_sexo
    LEFT JOIN direcciones di ON ac.id_actor = di.id_actor
    LEFT JOIN tipos_vias tivi ON di.id_tipo_via = tivi.id_tipo_via
    LEFT JOIN tipos_zonas tizo ON di.id_tipo_zona = tizo.id_tipo_zona
    LEFT JOIN ubigeos ub ON di.id_ubigeo = ub.id_ubigeo
    LEFT JOIN telefonos te ON ac.id_actor = te.id_actor
    left join usuarios us on ac.id_actor = us.id_actor
    group by
    em.id_empleado,
    em.estado,
    em.id_actor,
    em.cargo,
	ac.numero_documento,
    tido.nombre_documento,
    pena.imagen,
    pena.nombre,
    pena.apellido_paterno,
    pena.apellido_materno,
    se.denominacion_sexo,
    pena.fecha_nacimiento,
    pena.correo_electronico,
    di.detalle_via,
    di.numero,
    tivi.denominacion_via,
    tizo.denominacion_zona,
    ub.ubigeo,
    ub.departamento,
    ub.provincia,
    ub.distrito,
    te.numero_telefono,
    te.operador;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_Categoria` ()   BEGIN
    SELECT ca.id_categoria, ca.imagen, ca.nombre_categoria, ca.descripcion, ca.estado, 
    COUNT(pro.id_producto) AS cantidad_productos  FROM `categorias` ca
    left join productos pro on ca.id_categoria = pro.id_categoria
    group by ca.id_categoria, ca.imagen, ca.nombre_categoria, ca.descripcion, ca.estado;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_cliente` ()   BEGIN  
	SELECT
    cl.id_cliente,
    cl.tipo_cliente,
    cl.estado,
	ac.numero_documento,
    tido.nombre_documento,
    peju.imagen as peju_imagen,
    peju.razon_social,
    peju.nombre_comercial,
    peju.sitio_web,
    peju.correo_electronico as peju_correo_electronico,
    pena.imagen as pena_imagen,
    pena.nombre,
    pena.apellido_paterno,
    pena.apellido_materno,
    se.denominacion_sexo,
    pena.fecha_nacimiento,
    pena.correo_electronico as pena_correo_electronico,
    di.detalle_via,
    di.numero,
    tivi.denominacion_via,
    tizo.denominacion_zona,
    ub.ubigeo,
    ub.departamento,
    ub.provincia,
    ub.distrito,
    te.numero_telefono,
    te.operador,
    count(ve.id_venta) as cantidad_ventas
	FROM `clientes` cl
    LEFT JOIN actores ac ON cl.id_actor = ac.id_actor
    LEFT JOIN tipos_documentos tido ON ac.id_tipo_documento = tido.id_tipo_documento
	LEFT JOIN personas_juridicas peju ON ac.id_actor = peju.id_actor
    LEFT JOIN personas_naturales pena ON ac.id_actor = pena.id_actor
    LEFT JOIN sexos se ON pena.id_sexo = se.id_sexo
    LEFT JOIN direcciones di ON ac.id_actor = di.id_actor
    LEFT JOIN tipos_vias tivi ON di.id_tipo_via = tivi.id_tipo_via
    LEFT JOIN tipos_zonas tizo ON di.id_tipo_zona = tizo.id_tipo_zona
    LEFT JOIN ubigeos ub ON di.id_ubigeo = ub.id_ubigeo
    LEFT JOIN telefonos te ON ac.id_actor = te.id_actor
    left join ventas ve on cl.id_cliente = ve.id_cliente
    group by 
	cl.id_cliente,
    cl.tipo_cliente,
    cl.estado,
	ac.numero_documento,
    tido.nombre_documento,
    peju.imagen,
    peju.razon_social,
    peju.nombre_comercial,
    peju.sitio_web,
    peju.correo_electronico ,
    pena.imagen,
    pena.nombre,
    pena.apellido_paterno,
    pena.apellido_materno,
    se.denominacion_sexo,
    pena.fecha_nacimiento,
    pena.correo_electronico,
    di.detalle_via,
    di.numero,
    tivi.denominacion_via,
    tizo.denominacion_zona,
    ub.ubigeo,
    ub.departamento,
    ub.provincia,
    ub.distrito,
    te.numero_telefono,
    te.operador;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_compra` ()   BEGIN
   SELECT
   co.id_compra,
   co.fecha,
   co.monto_total,
   co.observaciones,
   ti.id_tipo_medio_pago,
   ti.nombre_medio,
   po.id_proveedor,
   po.id_actor,
   po.tipo_proveedor,
   po.estado as estado_po,
   com.id_comprobante,
   com.serie,
   com.numero_comprobante,
   com.id_usuario,
   com.archivo,
   com.estado as estado_com,
   com.estado_a_i as estado,
   tico.id_tipo_comprobante,
   tico.nombre_comprobante,
   pe.imagen,
   pe.nombre_comercial,
   ac.numero_documento,
   pena.imagen,
   pena.nombre,
              --  Aquí está la columna que usará Blade: nombre correspondiente según tipo
        CASE
            WHEN po.tipo_proveedor = 0 THEN pe.nombre_comercial
            WHEN po.tipo_proveedor = 1 THEN pena.nombre
            ELSE 'Nombre no disponible'
        END AS nombre_visible,
        
		CASE
            WHEN po.tipo_proveedor = 0 THEN pe.imagen
            WHEN po.tipo_proveedor = 1 THEN pena.imagen
            ELSE 'Nombre no disponible'
        END AS imagen_visible
   
   FROM compras co
   LEFT JOIN tipos_medios_pagos ti ON ti.id_tipo_medio_pago = co.id_tipo_medio_pago
   LEFT JOIN proveedores po ON po.id_proveedor = co.id_proveedor
   LEFT JOIN actores ac ON ac.id_actor = po.id_actor
   LEFT JOIN personas_juridicas pe ON pe.id_actor = ac.id_actor
   LEFT JOIN personas_naturales pena ON pena.id_actor = ac.id_actor
   LEFT JOIN comprobantes com ON com.id_comprobante = co.id_comprobante
   LEFT JOIN tipos_comprobantes tico ON tico.id_tipo_comprobante = com.id_tipo_comprobante
   WHERE com.estado = 1;

 END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_empleado` (IN `p_id_empleado` INT)   BEGIN  
	SELECT
    em.id_empleado,
    em.estado,
    em.id_actor,
    em.cargo,
	ac.numero_documento,
    tido.nombre_documento,
    pena.imagen as pena_imagen,
    pena.nombre,
    pena.apellido_paterno,
    pena.apellido_materno,
    se.denominacion_sexo,
    pena.fecha_nacimiento,
    pena.correo_electronico as pena_correo_electronico,
    di.detalle_via,
    di.numero,
    tivi.denominacion_via,
    tizo.denominacion_zona,
    ub.ubigeo,
    ub.departamento,
    ub.provincia,
    ub.distrito,
    te.numero_telefono,
    te.operador,
    count(us.id_usuario) as cantidad_usuarios
	FROM `empleados` em
    LEFT JOIN actores ac ON em.id_actor = ac.id_actor
    LEFT JOIN tipos_documentos tido ON ac.id_tipo_documento = tido.id_tipo_documento
    LEFT JOIN personas_naturales pena ON ac.id_actor = pena.id_actor
    LEFT JOIN sexos se ON pena.id_sexo = se.id_sexo
    LEFT JOIN direcciones di ON ac.id_actor = di.id_actor
    LEFT JOIN tipos_vias tivi ON di.id_tipo_via = tivi.id_tipo_via
    LEFT JOIN tipos_zonas tizo ON di.id_tipo_zona = tizo.id_tipo_zona
    LEFT JOIN ubigeos ub ON di.id_ubigeo = ub.id_ubigeo
    LEFT JOIN telefonos te ON ac.id_actor = te.id_actor
    left join usuarios us on ac.id_actor = us.id_actor
    where em.id_empleado <> p_id_empleado
    group by
    em.id_empleado,
    em.estado,
    em.id_actor,
    em.cargo,
	ac.numero_documento,
    tido.nombre_documento,
    pena.imagen,
    pena.nombre,
    pena.apellido_paterno,
    pena.apellido_materno,
    se.denominacion_sexo,
    pena.fecha_nacimiento,
    pena.correo_electronico,
    di.detalle_via,
    di.numero,
    tivi.denominacion_via,
    tizo.denominacion_zona,
    ub.ubigeo,
    ub.departamento,
    ub.provincia,
    ub.distrito,
    te.numero_telefono,
    te.operador;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_empresa` (IN `p_id` INT)   BEGIN
    SELECT 
        id_empresa,
        nombre_empresa,
        propietario,
        ruc,
        direccion,
        porcentaje,
        correo,
        telefono,
        orden_compra_serie,
        orden_compra_numero,
        orden_compra_igv,
        compra_serie,
        compra_numero,
        compra_igv,
        venta_serie,
        venta_numero,
        venta_igv,
        tipo_comprobante_id,
        cliente_id
    FROM empresa 
    WHERE id_empresa = p_id;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_marca` ()   BEGIN
    SELECT ma.id_marca, ma.nombre_marca, ma.descripcion, ma.estado, 
    COUNT(pro.id_producto) AS cantidad_productos
    FROM `marcas` ma
    left join productos pro on ma.id_marca = pro.id_marca
    group by ma.id_marca, ma.nombre_marca, ma.descripcion, ma.estado;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_orden_compra` ()   BEGIN
   SELECT
   co.id_compra,
   co.fecha,
   co.monto_total,
   co.observaciones,
   ti.id_tipo_medio_pago,
   ti.nombre_medio,
   po.id_proveedor,
   po.id_actor,
   po.tipo_proveedor,
   po.estado as estado_po,
   com.id_comprobante,
   com.serie,
   com.numero_comprobante,
   com.id_usuario,
   com.archivo,
   com.estado as estado_com,
   com.estado_p_c,
   tico.id_tipo_comprobante,
   tico.nombre_comprobante,
   pe.imagen,
   pe.nombre_comercial,
   ac.numero_documento,
   pena.imagen,
   pena.nombre,
              --  Aquí está la columna que usará Blade: nombre correspondiente según tipo
        CASE
            WHEN po.tipo_proveedor = 0 THEN pe.nombre_comercial
            WHEN po.tipo_proveedor = 1 THEN pena.nombre
            ELSE 'Nombre no disponible'
        END AS nombre_visible,
        
		CASE
            WHEN po.tipo_proveedor = 0 THEN pe.imagen
            WHEN po.tipo_proveedor = 1 THEN pena.imagen
            ELSE 'Nombre no disponible'
        END AS imagen_visible
   
   FROM compras co
   LEFT JOIN tipos_medios_pagos ti ON ti.id_tipo_medio_pago = co.id_tipo_medio_pago
   LEFT JOIN proveedores po ON po.id_proveedor = co.id_proveedor
   LEFT JOIN actores ac ON ac.id_actor = po.id_actor
   LEFT JOIN personas_juridicas pe ON pe.id_actor = ac.id_actor
   LEFT JOIN personas_naturales pena ON pena.id_actor = ac.id_actor
   LEFT JOIN comprobantes com ON com.id_comprobante = co.id_comprobante
   LEFT JOIN tipos_comprobantes tico ON tico.id_tipo_comprobante = com.id_tipo_comprobante
   WHERE com.estado = 0;

 END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_permiso` ()   BEGIN
    SELECT 
        id_permiso,
        nombre_permiso,
        nombre,
        estado,
        creado_en,
        actualizado_en
    FROM permisos;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_producto` ()   BEGIN
    SELECT p.id_producto,p.imagen, p.nombre_producto, p.descripcion, p.sku, p.codigo_barra, 
           p.stock_estante, p.stock_almacen, p.color, p.tamano, p.material, p.estilo, 
           p.precio, p.estado,p.servicio,
           m.nombre_marca, c.nombre_categoria, u.unidad_medida, 
COUNT(DISTINCT deco.id_detalle_compra) AS cantidad_detalle_compra,
COUNT(DISTINCT deve.id_detalle_venta) AS cantidad_detalle_venta
    FROM productos p
    LEFT JOIN marcas m ON p.id_marca = m.id_marca
    LEFT JOIN categorias c ON p.id_categoria = c.id_categoria
    left join detalle_compra deco on p.id_producto = deco.id_producto
	left join detalle_venta deve on p.id_producto = deve.id_producto
    LEFT JOIN unidades_medidas u ON p.id_unidad_medida = u.id_unidad_medida
    group by p.id_producto,p.imagen, p.nombre_producto, p.descripcion, p.sku, p.codigo_barra, 
           p.stock_estante, p.stock_almacen, p.color, p.tamano, p.material, p.estilo, 
           p.precio, p.estado, 
           m.nombre_marca, c.nombre_categoria, u.unidad_medida;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_proveedor` ()   BEGIN  
	SELECT
		pr.id_proveedor,
		pr.tipo_proveedor,
		pr.estado,
		ac.numero_documento,
		tido.nombre_documento,
		peju.imagen AS peju_imagen,
		peju.razon_social,
		peju.nombre_comercial,
		peju.sitio_web,
		peju.correo_electronico AS peju_correo_electronico,
		pena.imagen AS pena_imagen,
		pena.nombre,
		pena.apellido_paterno,
		pena.apellido_materno,
		se.denominacion_sexo,
		pena.fecha_nacimiento,
		pena.correo_electronico AS pena_correo_electronico,
		di.detalle_via,
		di.numero,
		tivi.denominacion_via,
		tizo.denominacion_zona,
		ub.ubigeo,
		ub.departamento,
		ub.provincia,
		ub.distrito,
		te.numero_telefono,
		te.operador,
		COUNT(co.id_compra) AS cantidad_compras
	FROM proveedores pr
	LEFT JOIN actores ac ON pr.id_actor = ac.id_actor
	LEFT JOIN tipos_documentos tido ON ac.id_tipo_documento = tido.id_tipo_documento
	LEFT JOIN personas_juridicas peju ON ac.id_actor = peju.id_actor
	LEFT JOIN personas_naturales pena ON ac.id_actor = pena.id_actor
	LEFT JOIN sexos se ON pena.id_sexo = se.id_sexo
	LEFT JOIN direcciones di ON ac.id_actor = di.id_actor
	LEFT JOIN tipos_vias tivi ON di.id_tipo_via = tivi.id_tipo_via
	LEFT JOIN tipos_zonas tizo ON di.id_tipo_zona = tizo.id_tipo_zona
	LEFT JOIN ubigeos ub ON di.id_ubigeo = ub.id_ubigeo
	LEFT JOIN telefonos te ON ac.id_actor = te.id_actor
	LEFT JOIN compras co ON pr.id_proveedor = co.id_proveedor
	GROUP BY
		pr.id_proveedor,
		pr.tipo_proveedor,
		pr.estado,
		ac.numero_documento,
		tido.nombre_documento,
		peju.imagen,
		peju.razon_social,
		peju.nombre_comercial,
		peju.sitio_web,
		peju.correo_electronico,
		pena.imagen,
		pena.nombre,
		pena.apellido_paterno,
		pena.apellido_materno,
		se.denominacion_sexo,
		pena.fecha_nacimiento,
		pena.correo_electronico,
		di.detalle_via,
		di.numero,
		tivi.denominacion_via,
		tizo.denominacion_zona,
		ub.ubigeo,
		ub.departamento,
		ub.provincia,
		ub.distrito,
		te.numero_telefono,
		te.operador;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_registro` ()   BEGIN
    SELECT 
        re.id_registro,
        re.id_usuario,
        re.accion,
        re.modulo,
        re.icono,
        re.paths,
        re.creado_en,
        per.apellido_paterno,
        per.nombre,
        per.imagen
    FROM registros re
    inner join usuarios us on us.id_usuario = re.id_usuario
    inner join personas_naturales per on per.id_actor = us.id_actor
    ORDER BY creado_en DESC
    limit 20;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_registro_datatable` ()   BEGIN
    SELECT 
        re.id_registro,
        re.id_usuario,
        re.accion,
        re.modulo,
        re.icono,
        re.paths,
        re.creado_en,
        per.apellido_paterno,
        per.nombre,
        per.imagen
    FROM registros re
    inner join usuarios us on us.id_usuario = re.id_usuario
    inner join personas_naturales per on per.id_actor = us.id_actor
    ORDER BY creado_en DESC;
    
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_rol` (IN `p_id_rol_usuario` INT)   BEGIN
    SELECT 
        ru.id_rol_usuario,
        ru.nombre_rol_usuario,
        ru.estado,
        COUNT(u.id_usuario) AS cantidad_usuarios
    FROM roles_usuarios ru
    LEFT JOIN usuarios u ON ru.id_rol_usuario = u.id_rol_usuario
    WHERE ru.id_rol_usuario <> 3 and ru.id_rol_usuario <> p_id_rol_usuario
    GROUP BY ru.id_rol_usuario, ru.nombre_rol_usuario;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_rol_usuario` (IN `p_id_rol_usuario` INT)   BEGIN
    SELECT 
        id_rol_usuario,
        nombre_rol_usuario,
        estado
    FROM roles_usuarios
    WHERE estado = 1 and id_rol_usuario <> 3 and id_rol_usuario <> p_id_rol_usuario;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_sexo` ()   BEGIN  
	SELECT *
	FROM `sexos`;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_tipo_comprobante` ()   BEGIN  
	SELECT
    *
    FROM `tipos_comprobantes`;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_tipo_documento` ()   BEGIN  
	SELECT *
	FROM `tipos_documentos`;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_tipo_medio_pago` ()   BEGIN
  SELECT *
  FROM tipos_medios_pagos;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_tipo_via` ()   BEGIN
    SELECT *
    FROM tipos_vias;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_tipo_zona` ()   BEGIN
    SELECT *
    FROM tipos_zonas;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_unidad_medida` ()   BEGIN
    SELECT un.id_unidad_medida, un.unidad_medida, un.sigla, un.descripcion, un.estado,
    count(pro.id_producto) as cantidad_productos
    FROM unidades_medidas un 
    left join productos pro on un.id_unidad_medida = pro.id_unidad_medida
    group by un.id_unidad_medida, un.unidad_medida, un.sigla, un.descripcion, un.estado;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_usuario` (IN `p_actor` INT)   BEGIN  
	SELECT
    us.id_usuario,
    us.estado as estado_usuario,
    us.usuario,
    us.contrasena,
    us.creado_en,
    us.actualizado_en,
    ro.nombre_rol_usuario,
    ro.estado,
	ac.numero_documento,
    tido.nombre_documento,
    pena.imagen as pena_imagen,
    pena.nombre,
    pena.apellido_paterno,
    pena.apellido_materno,
    se.denominacion_sexo,
    pena.fecha_nacimiento,
    pena.correo_electronico as pena_correo_electronico,
    di.detalle_via,
    di.numero,
    tivi.denominacion_via,
    tizo.denominacion_zona,
    ub.ubigeo,
    ub.departamento,
    ub.provincia,
    ub.distrito,
    te.numero_telefono,
    te.operador,
    ses.inicio,
    count(com.id_comprobante) as cantidad_comprobante
	FROM `usuarios` us
    LEFT JOIN actores ac ON us.id_actor = ac.id_actor
    LEFT JOIN empleados em ON ac.id_actor = em.id_actor
    LEFT JOIN clientes cli ON ac.id_actor = cli.id_actor
    LEFT JOIN proveedores pro ON ac.id_actor = pro.id_actor
    LEFT JOIN roles_usuarios ro ON us.id_rol_usuario = ro.id_rol_usuario
	LEFT JOIN sesiones ses ON ses.id_sesion = (
	  SELECT s2.id_sesion
	  FROM sesiones s2
	  WHERE s2.id_usuario = us.id_usuario
	  ORDER BY s2.inicio DESC
	  LIMIT 1
	)
    LEFT JOIN tipos_documentos tido ON ac.id_tipo_documento = tido.id_tipo_documento
    LEFT JOIN personas_naturales pena ON ac.id_actor = pena.id_actor
    LEFT JOIN sexos se ON pena.id_sexo = se.id_sexo
    LEFT JOIN direcciones di ON ac.id_actor = di.id_actor
    LEFT JOIN tipos_vias tivi ON di.id_tipo_via = tivi.id_tipo_via
    LEFT JOIN tipos_zonas tizo ON di.id_tipo_zona = tizo.id_tipo_zona
    LEFT JOIN ubigeos ub ON di.id_ubigeo = ub.id_ubigeo
    LEFT JOIN telefonos te ON ac.id_actor = te.id_actor
    left join comprobantes com on us.id_usuario = com.id_usuario
    where ac.id_actor <> 8 and ac.id_actor <> p_actor
    group by
    us.id_usuario,
    us.estado,
    us.usuario,
    us.contrasena,
    us.creado_en,
    us.actualizado_en,
    ro.nombre_rol_usuario,
    ro.estado,
	ac.numero_documento,
    tido.nombre_documento,
    pena.imagen,
    pena.nombre,
    pena.apellido_paterno,
    pena.apellido_materno,
    se.denominacion_sexo,
    pena.fecha_nacimiento,
    pena.correo_electronico,
    di.detalle_via,
    di.numero,
    tivi.denominacion_via,
    tizo.denominacion_zona,
    ub.ubigeo,
    ub.departamento,
    ub.provincia,
    ub.distrito,
    te.numero_telefono,
    te.operador,
    ses.inicio;
END$$

CREATE DEFINER=`ventapro`@`%` PROCEDURE `sp_view_venta` ()   BEGIN
   SELECT
   ve.id_venta,
   ve.fecha,
   ve.monto_total,
   ve.monto_igv,
   ve.observaciones,
   ti.id_tipo_medio_pago,
   ti.nombre_medio,
   cl.id_cliente,
   cl.id_actor,
   cl.tipo_cliente,
   cl.estado as estado_cl,
   com.id_comprobante,
   com.serie,
   com.numero_comprobante,
   com.id_usuario,
   com.archivo,
   com.estado as estado_com,
   com.estado_a_i as estado,
   tico.id_tipo_comprobante,
   tico.nombre_comprobante,
   tido.nombre_documento,
   pe.imagen,
   pe.nombre_comercial,
   ac.numero_documento,
   pena.imagen,
   pena.nombre,
   di.detalle_via,
   di.numero,
              --  Aquí está la columna que usará Blade: nombre correspondiente según tipo
	CASE
		WHEN cl.tipo_cliente = 0 THEN pe.nombre_comercial
		WHEN cl.tipo_cliente = 1 THEN 
			CONCAT_WS(' ', pena.nombre, pena.apellido_paterno)
		ELSE 'Nombre no disponible'
	END AS nombre_visible,
    
    	CASE
		WHEN cl.tipo_cliente = 0 THEN pe.nombre_comercial
		WHEN cl.tipo_cliente = 1 THEN 
			CONCAT_WS(' ', pena.nombre, pena.apellido_paterno, pena.apellido_materno)
		ELSE 'Nombre no disponible'
	END AS nombre_apellidos_visible,
        
		CASE
            WHEN cl.tipo_cliente = 0 THEN pe.imagen
            WHEN cl.tipo_cliente = 1 THEN pena.imagen
            ELSE 'Nombre no disponible'
        END AS imagen_visible	
   
   FROM ventas ve
   LEFT JOIN tipos_medios_pagos ti ON ti.id_tipo_medio_pago = ve.id_tipo_medio_pago
   LEFT JOIN clientes cl ON cl.id_cliente = ve.id_cliente
   LEFT JOIN actores ac ON ac.id_actor = cl.id_actor
	LEFT JOIN tipos_documentos tido ON ac.id_tipo_documento = tido.id_tipo_documento
   LEFT JOIN personas_juridicas pe ON pe.id_actor = ac.id_actor
   LEFT JOIN personas_naturales pena ON pena.id_actor = ac.id_actor
   LEFT JOIN comprobantes com ON com.id_comprobante = ve.id_comprobante
   LEFT JOIN tipos_comprobantes tico ON tico.id_tipo_comprobante = com.id_tipo_comprobante
   LEFT JOIN direcciones di ON ac.id_actor = di.id_actor

   WHERE com.estado = 1;

 END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `actores`
--

CREATE TABLE `actores` (
  `id_actor` int NOT NULL,
  `id_tipo_documento` int DEFAULT NULL,
  `numero_documento` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `actores`
--

INSERT INTO `actores` (`id_actor`, `id_tipo_documento`, `numero_documento`) VALUES
(1, 1, '12345678'),
(2, 2, 'AB987654'),
(3, NULL, '42332423'),
(4, NULL, NULL),
(5, NULL, NULL),
(6, NULL, NULL),
(7, NULL, NULL),
(8, NULL, NULL),
(9, NULL, NULL),
(10, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `nombre_categoria` varchar(30) DEFAULT NULL,
  `descripcion` varchar(256) DEFAULT NULL,
  `estado` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `imagen`, `nombre_categoria`, `descripcion`, `estado`) VALUES
(1, NULL, 'Utiles Escolares', NULL, b'1'),
(2, NULL, 'Artículos de Bazar y Regalos', NULL, b'0'),
(3, 'media/categories/ARGkIYUGZUiHKbJdfw2jxNfWwyqxnMTznUJQNYA8.png', 'Fotocopias', NULL, b'1');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int NOT NULL,
  `id_actor` int DEFAULT NULL,
  `tipo_cliente` bit(1) DEFAULT NULL,
  `estado` bit(1) DEFAULT NULL,
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `id_actor`, `tipo_cliente`, `estado`, `creado_en`, `actualizado_en`) VALUES
(1, 8, b'1', b'1', '2026-12-26 03:10:19', '2026-12-26 03:10:19'),
(2, 9, b'0', b'1', '2026-12-26 03:11:16', '2026-12-26 03:11:16'),
(3, 10, b'1', b'1', '2026-12-26 03:12:29', '2026-12-26 03:12:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `id_compra` int NOT NULL,
  `fecha` date DEFAULT NULL,
  `monto_total` decimal(10,2) DEFAULT NULL,
  `monto_igv` decimal(10,2) DEFAULT NULL,
  `monto_percepcion` decimal(10,2) DEFAULT NULL,
  `estado_igv` bit(1) DEFAULT NULL,
  `porcentaje_igv` decimal(5,2) DEFAULT NULL,
  `id_tipo_medio_pago` int DEFAULT NULL,
  `id_proveedor` int DEFAULT NULL,
  `id_comprobante` int DEFAULT NULL,
  `observaciones` varchar(256) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `compras`
--

INSERT INTO `compras` (`id_compra`, `fecha`, `monto_total`, `monto_igv`, `monto_percepcion`, `estado_igv`, `porcentaje_igv`, `id_tipo_medio_pago`, `id_proveedor`, `id_comprobante`, `observaciones`) VALUES
(1, '2026-12-25', 11.00, 0.00, NULL, b'0', 0.00, 1, 3, 1, NULL),
(2, '2026-12-25', 26.00, 0.00, NULL, b'0', 0.00, 2, 2, 2, NULL),
(3, '2026-12-25', 11.00, 0.00, NULL, b'0', 0.00, 1, 2, 3, NULL),
(4, '2026-12-25', 22.00, 0.00, NULL, b'0', 0.00, 1, 2, 4, NULL),
(5, '2026-12-26', 9.00, 0.00, NULL, b'0', 0.00, 1, 1, 7, NULL),
(6, '2026-12-26', 12.00, 0.00, NULL, b'0', 0.00, 1, 1, 9, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comprobantes`
--

CREATE TABLE `comprobantes` (
  `id_comprobante` int NOT NULL,
  `numero_comprobante` int DEFAULT NULL,
  `serie` varchar(10) DEFAULT NULL,
  `id_usuario` int DEFAULT NULL,
  `id_tipo_comprobante` int DEFAULT NULL,
  `archivo` varchar(255) DEFAULT NULL,
  `estado` bit(1) DEFAULT NULL,
  `estado_p_c` bit(1) DEFAULT NULL,
  `estado_a_i` bit(1) DEFAULT NULL,
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `comprobantes`
--

INSERT INTO `comprobantes` (`id_comprobante`, `numero_comprobante`, `serie`, `id_usuario`, `id_tipo_comprobante`, `archivo`, `estado`, `estado_p_c`, `estado_a_i`, `creado_en`, `actualizado_en`) VALUES
(1, 1, 'BB001', 3, 1, NULL, b'0', b'1', b'1', '2026-12-26 02:19:37', '2026-12-26 02:22:59'),
(2, 2, 'BB001', 3, 1, NULL, b'0', b'0', b'1', '2026-12-26 02:20:31', '2026-12-26 02:20:31'),
(3, 1, 'BB001', 3, 1, NULL, b'1', b'1', b'1', '2026-12-26 02:22:59', '2026-12-26 02:22:59'),
(4, 2, 'BB002', 3, 3, 'media/purchases/2GeLdlJoWOjyywy3DcdJ7vdihGggmq9SSQksXBln.pdf', b'1', b'0', b'1', '2026-12-26 02:28:03', '2026-12-26 02:28:03'),
(5, 3, 'BB003', 3, 1, NULL, b'1', b'0', b'1', '2026-12-26 03:23:51', '2026-12-26 03:23:51'),
(6, 4, 'BB003', 3, 1, NULL, b'1', b'0', b'1', '2026-12-26 03:25:12', '2026-12-26 03:25:12'),
(7, 3, 'BB002', 3, 1, NULL, b'1', b'0', b'1', '2026-12-26 19:24:10', '2026-12-26 19:24:10'),
(8, 5, 'BB003', 3, 1, NULL, b'1', b'0', b'1', '2026-12-26 20:53:20', '2026-12-26 20:53:20'),
(9, 4, 'BB002', 3, 1, NULL, b'1', b'0', b'1', '2026-12-27 00:57:48', '2026-12-27 00:57:48');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_compra`
--

CREATE TABLE `detalle_compra` (
  `id_detalle_compra` int NOT NULL,
  `id_compra` int DEFAULT NULL,
  `id_producto` int DEFAULT NULL,
  `id_producto_bonus` int DEFAULT NULL,
  `cantidad_bonus` int DEFAULT NULL,
  `cantidad` int DEFAULT NULL,
  `precio_total` decimal(10,2) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `detalle_compra`
--

INSERT INTO `detalle_compra` (`id_detalle_compra`, `id_compra`, `id_producto`, `id_producto_bonus`, `cantidad_bonus`, `cantidad`, `precio_total`, `subtotal`) VALUES
(1, 1, 2, NULL, NULL, 1, 11.00, 11.00),
(2, 2, 1, NULL, NULL, 2, 13.00, 26.00),
(3, 3, 2, NULL, NULL, 1, 11.00, 11.00),
(4, 4, 1, NULL, NULL, 2, 11.00, 22.00),
(5, 5, 1, NULL, NULL, 3, 3.00, 9.00),
(6, 6, 1, NULL, NULL, 3, 4.00, 12.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_venta`
--

CREATE TABLE `detalle_venta` (
  `id_detalle_venta` int NOT NULL,
  `id_venta` int DEFAULT NULL,
  `id_producto` int DEFAULT NULL,
  `cantidad` int DEFAULT NULL,
  `precio_total` decimal(10,2) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `detalle_venta`
--

INSERT INTO `detalle_venta` (`id_detalle_venta`, `id_venta`, `id_producto`, `cantidad`, `precio_total`, `subtotal`) VALUES
(1, 1, 3, 8, 1.00, 8.00),
(2, 2, 2, 5, 99.99, 499.95),
(3, 3, 1, 1, 10.00, 0.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `direcciones`
--

CREATE TABLE `direcciones` (
  `id_direccion` int NOT NULL,
  `id_actor` int DEFAULT NULL,
  `detalle_via` varchar(24) DEFAULT NULL,
  `numero` int DEFAULT NULL,
  `estado` bit(1) DEFAULT NULL,
  `id_tipo_via` int DEFAULT NULL,
  `id_ubigeo` int DEFAULT NULL,
  `id_tipo_zona` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `direcciones`
--

INSERT INTO `direcciones` (`id_direccion`, `id_actor`, `detalle_via`, `numero`, `estado`, `id_tipo_via`, `id_ubigeo`, `id_tipo_zona`) VALUES
(1, 3, 'Av. Javier Prado', 1234, b'1', 1, 1, 1),
(2, 4, 'Jr. Libertad', 567, b'1', 2, 2, 2),
(3, 5, NULL, NULL, NULL, NULL, 3, NULL),
(4, 6, NULL, NULL, NULL, NULL, 4, NULL),
(5, 7, NULL, NULL, NULL, NULL, 5, NULL),
(6, 8, NULL, NULL, NULL, NULL, 6, NULL),
(7, 9, NULL, NULL, NULL, NULL, 7, NULL),
(8, 10, NULL, NULL, NULL, NULL, 8, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleados`
--

CREATE TABLE `empleados` (
  `id_empleado` int NOT NULL,
  `id_actor` int DEFAULT NULL,
  `estado` bit(1) DEFAULT NULL,
  `cargo` varchar(100) DEFAULT NULL,
  `seleccionado` bit(1) NOT NULL DEFAULT b'0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `empleados`
--

INSERT INTO `empleados` (`id_empleado`, `id_actor`, `estado`, `cargo`, `seleccionado`) VALUES
(1, 1, b'1', 'Vendedor', b'1'),
(2, 2, b'1', 'Vendedor', b'1'),
(3, 6, b'0', 'limpieza', b'0');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empresa`
--

CREATE TABLE `empresa` (
  `id_empresa` int NOT NULL,
  `nombre_empresa` varchar(100) DEFAULT NULL,
  `propietario` varchar(100) DEFAULT NULL,
  `ruc` varchar(11) DEFAULT NULL,
  `direccion` varchar(100) DEFAULT NULL,
  `porcentaje` decimal(5,2) DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `telefono` varchar(16) DEFAULT NULL,
  `orden_compra_serie` varchar(10) DEFAULT NULL,
  `orden_compra_numero` int DEFAULT NULL,
  `orden_compra_igv` bit(1) DEFAULT NULL,
  `compra_serie` varchar(10) DEFAULT NULL,
  `compra_numero` int DEFAULT NULL,
  `compra_igv` bit(1) DEFAULT NULL,
  `venta_serie` varchar(10) DEFAULT NULL,
  `venta_numero` int DEFAULT NULL,
  `venta_igv` bit(1) DEFAULT NULL,
  `tipo_comprobante_id` int DEFAULT NULL,
  `cliente_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `empresa`
--

INSERT INTO `empresa` (`id_empresa`, `nombre_empresa`, `propietario`, `ruc`, `direccion`, `porcentaje`, `correo`, `telefono`, `orden_compra_serie`, `orden_compra_numero`, `orden_compra_igv`, `compra_serie`, `compra_numero`, `compra_igv`, `venta_serie`, `venta_numero`, `venta_igv`, `tipo_comprobante_id`, `cliente_id`) VALUES
(1, 'Maria Luz', 'Maria Luz Gutierrez Cahuana', '12345678911', 'Calle Madrid 433', 0.00, 'gutierrezx082@gmail.com', '986979175', 'BB001', 3, b'0', 'BB002', 5, b'0', 'BB003', 6, b'0', 1, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `kardex`
--

CREATE TABLE `kardex` (
  `id_movimiento` int NOT NULL,
  `id_producto` int DEFAULT NULL,
  `transaccion` varchar(50) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `descripcion` varchar(100) DEFAULT NULL,
  `entrada` int DEFAULT NULL,
  `salida` int DEFAULT NULL,
  `saldo` int DEFAULT NULL,
  `precio_total` decimal(10,2) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL,
  `id_tipo_comprobante` int DEFAULT NULL,
  `id_usuario` int DEFAULT NULL,
  `id_venta` int DEFAULT NULL,
  `id_compra` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `kardex`
--

INSERT INTO `kardex` (`id_movimiento`, `id_producto`, `transaccion`, `fecha`, `descripcion`, `entrada`, `salida`, `saldo`, `precio_total`, `subtotal`, `id_tipo_comprobante`, `id_usuario`, `id_venta`, `id_compra`) VALUES
(1, 1, 'Ajuste', '2026-12-26', 'Ajuste de producto: Estante: 15 Almacén: 40', NULL, NULL, 55, 10.00, 550.00, NULL, 3, NULL, NULL),
(2, 2, 'Ajuste', '2026-12-26', 'Ajuste de producto: Estante: 25 Almacén: 80', NULL, NULL, 105, 99.99, 10498.95, NULL, 3, NULL, NULL),
(3, 1, 'Ajuste', '2026-12-26', 'Ajuste de producto: Estante: 15 Almacén: 40', NULL, NULL, 55, 10.00, 550.00, NULL, 3, NULL, NULL),
(4, 3, 'Apertura', '2026-12-26', 'Apertura de servicio', NULL, NULL, NULL, NULL, NULL, NULL, 3, NULL, NULL),
(5, 3, 'Ajuste', '2026-12-26', 'Ajuste de servicio', NULL, NULL, NULL, NULL, NULL, NULL, 3, NULL, NULL),
(6, 2, 'Compra', '2026-12-26', 'Compra de producto. Boleta: BB001-0000001', 1, NULL, 105, 11.00, 11.00, 1, 3, NULL, 3),
(7, 1, 'Compra', '2026-12-26', 'Compra de producto. Boleta: BB002-0000002', 2, NULL, 57, 11.00, 22.00, 3, 3, NULL, 4),
(8, 3, 'Venta', '2026-12-26', 'Venta de servicio, boleta: BB003-0000003', NULL, 8, NULL, 1.00, 8.00, 1, 3, 1, NULL),
(9, 2, 'Venta', '2026-12-26', 'Venta de producto, boleta: BB003-0000004', NULL, 5, 100, 99.99, 499.95, 1, 3, 2, NULL),
(10, 1, 'Compra', '2026-12-26', 'Compra de producto. Boleta: BB002-0000003', 3, NULL, 60, 3.00, 9.00, 1, 3, NULL, 5),
(11, 1, 'Venta', '2026-12-26', 'Venta de producto, boleta: BB003-5', NULL, 1, 59, 10.00, 10.00, 1, 3, 3, NULL),
(13, 5, 'Apertura', '2026-12-27', 'Apertura de producto: Estante: 33 Almacén: 22', 55, NULL, 55, 2.00, 110.00, NULL, 3, NULL, NULL),
(14, 1, 'Compra', '2026-12-27', 'Compra de producto. Boleta: BB002-0000004', 3, NULL, 62, 4.00, 12.00, 1, 3, NULL, 6),
(15, 1, 'Venta', '2026-12-27', 'Anular venta de producto. Boleta: BB003-0000005', 1, NULL, 63, 10.00, 10.00, 1, 3, 3, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `marcas`
--

CREATE TABLE `marcas` (
  `id_marca` int NOT NULL,
  `nombre_marca` varchar(30) DEFAULT NULL,
  `descripcion` varchar(256) DEFAULT NULL,
  `estado` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `marcas`
--

INSERT INTO `marcas` (`id_marca`, `nombre_marca`, `descripcion`, `estado`) VALUES
(1, 'Nike', 'Marca de ropa y calzado deportivo', b'0'),
(2, 'Apple', 'Empresa tecnológica especializada en dispositivos electrónicos', b'1'),
(3, 'Toyota', 'Fabricante de automóviles reconocido mundialmente', b'1');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permisos`
--

CREATE TABLE `permisos` (
  `id_permiso` int NOT NULL,
  `nombre_permiso` varchar(50) DEFAULT NULL,
  `nombre` varchar(50) DEFAULT NULL,
  `estado` bit(1) DEFAULT NULL,
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `permisos`
--

INSERT INTO `permisos` (`id_permiso`, `nombre_permiso`, `nombre`, `estado`, `creado_en`, `actualizado_en`) VALUES
(1, 'ver_pos', 'Ver POS', b'1', '2026-12-25 20:46:44', '2026-12-25 23:46:31'),
(2, 'ver_perfil', 'Ver perfil', b'1', '2026-12-25 20:46:44', '2026-12-25 23:46:48'),
(3, 'ver_permiso', 'Ver permiso', b'1', '2026-12-25 20:46:44', '2026-12-25 23:49:54'),
(4, 'ver_rol', 'Ver rol', b'1', '2026-12-25 20:46:44', '2026-12-25 23:49:54'),
(5, 'ver_usuario', 'Ver usuario', b'1', '2026-12-25 20:46:44', '2026-12-25 23:49:54'),
(6, 'ver_empleado', 'Ver empleado', b'1', '2026-12-25 20:46:44', '2026-12-25 23:51:37'),
(7, 'ver_ajuste', 'Ver ajuste', b'1', '2026-12-25 20:46:44', '2026-12-25 23:51:37'),
(8, 'ver_kardex', 'Ver kardex', b'1', '2026-12-25 20:46:44', '2026-12-25 23:51:37'),
(9, 'ver_cliente', 'Ver cliente', b'1', '2026-12-25 20:46:44', '2026-12-25 23:51:37'),
(10, 'ver_venta', 'Ver venta', b'1', '2026-12-25 20:46:44', '2026-12-25 23:51:37'),
(11, 'ver_compra', 'Ver compra', b'1', '2026-12-25 20:46:44', '2026-12-25 23:51:37'),
(12, 'ver_orden_compra', 'Ver orden de compra', b'1', '2026-12-25 20:46:44', '2026-12-25 23:51:37'),
(13, 'ver_proveedor', 'Ver proveedor', b'1', '2026-12-25 20:46:44', '2026-12-25 23:51:37'),
(14, 'ver_presentacion', 'Ver presentación', b'1', '2026-12-25 20:46:44', '2026-12-25 23:51:37'),
(15, 'ver_marca', 'Ver marca', b'1', '2026-12-25 20:46:44', '2026-12-25 23:51:37'),
(16, 'ver_producto', 'Ver producto', b'1', '2026-12-25 20:46:44', '2026-12-25 23:51:37'),
(17, 'ver_categoria', 'Ver categoría', b'1', '2026-12-25 20:46:44', '2026-12-25 23:51:37'),
(18, 'crear_categoria', 'Crear categoría', b'1', '2026-12-25 20:46:44', '2026-12-25 23:52:41'),
(19, 'crear_producto', 'Crear producto', b'1', '2026-12-25 20:46:44', '2026-12-25 23:52:41'),
(20, 'crear_marca', 'Crear marca', b'1', '2026-12-25 20:46:44', '2026-12-25 23:52:41'),
(21, 'crear_presentacion', 'Crear presentación', b'1', '2026-12-25 20:46:44', '2026-12-25 23:52:41'),
(22, 'crear_proveedor', 'Crear proveedor', b'1', '2026-12-25 20:46:44', '2026-12-25 23:52:41'),
(23, 'crear_orden_compra', 'Crear orden de compra', b'1', '2026-12-25 20:46:44', '2026-12-25 23:52:41'),
(24, 'crear_compra', 'Crear compra', b'1', '2026-12-25 20:46:44', '2026-12-25 23:52:41'),
(25, 'crear_cliente', 'Crear cliente', b'1', '2026-12-25 20:46:44', '2026-12-25 23:52:41'),
(26, 'crear_venta', 'Crear venta', b'1', '2026-12-25 20:46:44', '2026-12-25 23:57:29'),
(27, 'crear_empleado', 'Crear empleado', b'1', '2026-12-25 20:46:44', '2026-12-25 23:57:29'),
(28, 'crear_usuario', 'Crear usuario', b'1', '2026-12-25 20:46:44', '2026-12-25 23:57:29'),
(29, 'crear_rol', 'Crear rol', b'1', '2026-12-25 20:46:44', '2026-12-25 23:57:29'),
(30, 'mostrar_categoria', 'Mostrar categoría', b'1', '2026-12-25 20:46:44', '2026-12-25 23:57:29'),
(31, 'mostrar_producto', 'Mostrar producto', b'1', '2026-12-25 20:46:44', '2026-12-25 23:57:29'),
(32, 'mostrar_marca', 'Mostrar marca', b'1', '2026-12-25 20:46:44', '2026-12-25 23:57:29'),
(33, 'mostrar_presentacion', 'Mostrar presentación', b'1', '2026-12-25 20:46:44', '2026-12-25 23:57:29'),
(34, 'mostrar_proveedor', 'Mostrar proveedor', b'1', '2026-12-25 20:46:44', '2026-12-25 23:57:29'),
(35, 'mostrar_orden_compra', 'Mostrar orden de compra', b'1', '2026-12-25 20:46:44', '2026-12-25 23:57:29'),
(36, 'mostrar_compra', 'Mostrar compra', b'1', '2026-12-25 20:46:44', '2026-12-25 23:57:29'),
(37, 'mostrar_cliente', 'Mostrar cliente', b'1', '2026-12-25 20:46:44', '2026-12-25 23:57:29'),
(38, 'mostrar_venta', 'Mostrar venta', b'1', '2026-12-25 20:46:44', '2026-12-25 23:57:29'),
(39, 'mostrar_empleado', 'Mostrar empleado', b'1', '2026-12-25 20:46:44', '2026-12-25 23:57:29'),
(40, 'mostrar_usuario', 'Mostrar usuario', b'1', '2026-12-25 20:46:44', '2026-12-25 23:57:29'),
(41, 'mostrar_rol', 'Mostrar rol', b'1', '2026-12-25 20:46:44', '2026-12-25 23:57:29'),
(42, 'editar_perfil', 'Editar perfil', b'1', '2026-12-25 20:46:44', '2026-12-25 23:57:29'),
(43, 'editar_categoria', 'Editar categoría', b'1', '2026-12-25 20:46:45', '2026-12-25 23:57:29'),
(44, 'editar_producto', 'Editar producto', b'1', '2026-12-25 20:46:45', '2026-12-25 23:57:29'),
(45, 'editar_marca', 'Editar marca', b'1', '2026-12-25 20:46:45', '2026-12-25 23:57:29'),
(46, 'editar_presentacion', 'Editar presentación', b'1', '2026-12-25 20:46:45', '2026-12-25 23:57:29'),
(47, 'editar_proveedor', 'Editar proveedor', b'1', '2026-12-25 20:46:45', '2026-12-25 23:57:29'),
(48, 'editar_orden_compra', 'Editar orden de compra', b'1', '2026-12-25 20:46:45', '2026-12-25 23:57:29'),
(49, 'editar_compra', 'Editar compra', b'1', '2026-12-25 20:46:45', '2026-12-25 23:57:29'),
(50, 'editar_cliente', 'Editar cliente', b'1', '2026-12-25 20:46:45', '2026-12-25 23:57:29'),
(51, 'editar_venta', 'Editar venta', b'1', '2026-12-25 20:46:45', '2026-12-25 23:57:29'),
(52, 'editar_ajuste', 'Editar ajuste', b'1', '2026-12-25 20:46:45', '2026-12-25 23:57:29'),
(53, 'editar_empleado', 'Editar empleado', b'1', '2026-12-25 20:46:45', '2026-12-25 23:57:29'),
(54, 'editar_usuario', 'Editar usuario', b'1', '2026-12-25 20:46:45', '2026-12-25 23:57:29'),
(55, 'editar_rol', 'Editar rol', b'1', '2026-12-25 20:46:45', '2026-12-25 23:57:29'),
(56, 'editar_permiso', 'Editar permiso', b'1', '2026-12-25 20:46:45', '2026-12-25 23:57:29'),
(57, 'eliminar_categoria', 'Eliminar categoría', b'1', '2026-12-25 20:46:45', '2026-12-25 23:57:29'),
(58, 'eliminar_producto', 'Eliminar producto', b'1', '2026-12-25 20:46:45', '2026-12-25 23:57:29'),
(59, 'eliminar_marca', 'Eliminar marca', b'1', '2026-12-25 20:46:45', '2026-12-25 23:57:29'),
(60, 'eliminar_presentacion', 'Eliminar presentación', b'1', '2026-12-25 20:46:45', '2026-12-25 23:57:29'),
(61, 'eliminar_proveedor', 'Eliminar proveedor', b'1', '2026-12-25 20:46:45', '2026-12-25 23:57:29'),
(62, 'eliminar_cliente', 'Eliminar cliente', b'1', '2026-12-25 20:46:45', '2026-12-25 23:57:29'),
(63, 'eliminar_empleado', 'Eliminar empleado', b'1', '2026-12-25 20:46:45', '2026-12-25 23:57:29'),
(64, 'eliminar_usuario', 'Eliminar usuario', b'1', '2026-12-25 20:46:45', '2026-12-25 23:57:29'),
(65, 'eliminar_rol', 'Eliminar rol', b'1', '2026-12-25 20:46:45', '2026-12-25 23:57:29'),
(66, 'ver_registro', 'Ver registro', b'1', '2026-12-26 20:28:04', '2026-12-26 20:28:24');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permisos_roles`
--

CREATE TABLE `permisos_roles` (
  `id_rol_usuario` int NOT NULL,
  `id_permiso` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `permisos_roles`
--

INSERT INTO `permisos_roles` (`id_rol_usuario`, `id_permiso`) VALUES
(2, 1),
(3, 1),
(4, 1),
(1, 2),
(3, 2),
(3, 3),
(3, 4),
(3, 5),
(3, 6),
(3, 7),
(1, 8),
(3, 8),
(1, 9),
(3, 9),
(1, 10),
(3, 10),
(1, 11),
(3, 11),
(1, 12),
(3, 12),
(1, 13),
(3, 13),
(1, 14),
(3, 14),
(1, 15),
(3, 15),
(1, 16),
(2, 16),
(3, 16),
(1, 17),
(2, 17),
(3, 17),
(2, 18),
(3, 18),
(1, 19),
(2, 19),
(3, 19),
(1, 20),
(3, 20),
(1, 21),
(3, 21),
(1, 22),
(3, 22),
(1, 23),
(3, 23),
(1, 24),
(3, 24),
(1, 25),
(3, 25),
(1, 26),
(3, 26),
(1, 27),
(3, 27),
(3, 28),
(3, 29),
(2, 30),
(3, 30),
(2, 31),
(3, 31),
(3, 32),
(1, 33),
(3, 33),
(1, 34),
(3, 34),
(1, 35),
(3, 35),
(1, 36),
(3, 36),
(1, 37),
(3, 37),
(1, 38),
(3, 38),
(1, 39),
(3, 39),
(1, 40),
(3, 40),
(1, 41),
(3, 41),
(3, 42),
(2, 43),
(3, 43),
(2, 44),
(3, 44),
(3, 45),
(1, 46),
(3, 46),
(1, 47),
(3, 47),
(1, 48),
(3, 48),
(1, 49),
(3, 49),
(1, 50),
(3, 50),
(1, 51),
(3, 51),
(1, 52),
(3, 52),
(1, 53),
(3, 53),
(1, 54),
(3, 54),
(3, 55),
(3, 56),
(2, 57),
(3, 57),
(2, 58),
(3, 58),
(1, 59),
(3, 59),
(1, 60),
(3, 60),
(1, 61),
(3, 61),
(1, 62),
(3, 62),
(1, 63),
(3, 63),
(1, 64),
(3, 64),
(3, 65),
(3, 66);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personas_juridicas`
--

CREATE TABLE `personas_juridicas` (
  `id_persona_juridica` int NOT NULL,
  `id_actor` int DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `razon_social` varchar(24) DEFAULT NULL,
  `nombre_comercial` varchar(30) DEFAULT NULL,
  `sitio_web` varchar(60) DEFAULT NULL,
  `correo_electronico` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `personas_juridicas`
--

INSERT INTO `personas_juridicas` (`id_persona_juridica`, `id_actor`, `imagen`, `razon_social`, `nombre_comercial`, `sitio_web`, `correo_electronico`) VALUES
(1, 4, NULL, 'InnovaCorp S.A.', 'Innova', 'https://www.innovacorp.com', 'contacto@innovacorp.com'),
(2, 5, NULL, 'EcoMundo SAC', 'EcoMundo', 'https://www.ecomundo.pe', 'info@ecomundo.pe'),
(3, 9, NULL, NULL, 'Micaela sport sac', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personas_naturales`
--

CREATE TABLE `personas_naturales` (
  `id_persona_natural` int NOT NULL,
  `id_actor` int DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `nombre` varchar(24) DEFAULT NULL,
  `apellido_paterno` varchar(30) DEFAULT NULL,
  `apellido_materno` varchar(30) DEFAULT NULL,
  `id_sexo` int DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `correo_electronico` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `personas_naturales`
--

INSERT INTO `personas_naturales` (`id_persona_natural`, `id_actor`, `imagen`, `nombre`, `apellido_paterno`, `apellido_materno`, `id_sexo`, `fecha_nacimiento`, `correo_electronico`) VALUES
(1, 1, 'media/employees/h4fYn6OIJH0T4iIVOneNV7hmZdccGlFd5RZeTbXJ.jpg', 'Juan', 'Pérez', 'Gómez', 1, '1990-05-15', 'juan@juan.com'),
(2, 2, 'media/employees/eoYIPstPMoBDllzzs2lXSm25FpgvE8yxBEvAbpWu.jpg', 'Estefani', 'Fernández', 'Lopez', 2, '1985-10-22', 'admin@admin.com'),
(3, 3, 'media/employees/gp3N4WUv0ZNcoEi2gsOUlIyPyITKITKjU4TD3rRR.jpg', 'Maria luz', 'Gutierrez', 'Cahuana', 2, NULL, 'gutierrezx082@gmail.com'),
(5, 6, 'media/employees/9thpdbFVdqvev4hCTfGFfEWBH5Zxgvv3YTVpnVFb.jpg', 'Alberto', 'Rodrigez', 'Espinoza', 1, '2026-12-26', NULL),
(6, 7, 'media/providers/bVLAvB7F79gguKCDxzGlpzB7TTo3Piw8XO1IsEhN.jpg', 'Julia', NULL, NULL, 2, NULL, NULL),
(7, 8, 'media/customers/d6DpNaXUzR01YUKXRNGBbqp1JuzZf5V1cPQ7JWZc.jpg', 'Fernando', 'Castillo Gutierrez', 'Gutierrez', 1, NULL, NULL),
(8, 10, NULL, 'Desconocido', NULL, NULL, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` int NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `nombre_producto` varchar(30) DEFAULT NULL,
  `descripcion` varchar(256) DEFAULT NULL,
  `sku` varchar(30) DEFAULT NULL,
  `codigo_barra` varchar(30) DEFAULT NULL,
  `stock_estante` int DEFAULT NULL,
  `stock_almacen` int DEFAULT NULL,
  `color` varchar(30) DEFAULT NULL,
  `tamano` varchar(30) DEFAULT NULL,
  `material` varchar(30) DEFAULT NULL,
  `estilo` varchar(30) DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `estado` bit(1) DEFAULT NULL,
  `id_marca` int DEFAULT NULL,
  `id_categoria` int DEFAULT NULL,
  `id_unidad_medida` int DEFAULT NULL,
  `servicio` bit(1) NOT NULL,
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_producto`, `imagen`, `nombre_producto`, `descripcion`, `sku`, `codigo_barra`, `stock_estante`, `stock_almacen`, `color`, `tamano`, `material`, `estilo`, `precio`, `estado`, `id_marca`, `id_categoria`, `id_unidad_medida`, `servicio`, `creado_en`, `actualizado_en`) VALUES
(1, NULL, 'Cuanderno', NULL, 'LAP-G2025', '7896541237896', 15, 48, 'Negro', NULL, NULL, 'Moderno', 10.00, b'1', 1, 1, 4, b'0', '2026-12-25 20:46:42', '2026-12-27 02:06:03'),
(2, NULL, 'Teclado Mecánico', 'Teclado mecánico RGB con switches rojos', 'TEC-RGB2025', '6543217896543', 20, 80, 'Negro', 'Full-size', 'Plástico', 'Gamer', 99.99, b'1', 2, 2, 4, b'0', '2026-12-25 20:46:42', '2026-12-26 03:25:12'),
(3, 'media/products/xM0I4ZRnV0Ih2RCaKfBMLjAN2laaEFBoMsb8ERT3.png', 'Copia', NULL, '232342', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, b'1', NULL, 3, NULL, b'1', '2026-12-26 02:11:22', '2026-12-26 02:12:26'),
(5, NULL, 'Lapicero', NULL, '456787', NULL, 33, 22, NULL, NULL, NULL, NULL, 2.00, b'1', 2, 3, 4, b'0', '2026-12-27 00:50:04', '2026-12-27 00:50:04');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `propietarios`
--

CREATE TABLE `propietarios` (
  `id_propietario` int NOT NULL,
  `id_actor` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `propietarios`
--

INSERT INTO `propietarios` (`id_propietario`, `id_actor`) VALUES
(1, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `id_proveedor` int NOT NULL,
  `id_actor` int DEFAULT NULL,
  `tipo_proveedor` bit(1) DEFAULT NULL,
  `estado` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`id_proveedor`, `id_actor`, `tipo_proveedor`, `estado`) VALUES
(1, 4, b'0', b'1'),
(2, 5, b'0', b'1'),
(3, 7, b'1', b'1');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `registros`
--

CREATE TABLE `registros` (
  `id_registro` int NOT NULL,
  `id_usuario` int DEFAULT NULL,
  `accion` varchar(100) DEFAULT NULL,
  `modulo` varchar(100) DEFAULT NULL,
  `icono` varchar(100) DEFAULT NULL,
  `paths` int DEFAULT NULL,
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `registros`
--

INSERT INTO `registros` (`id_registro`, `id_usuario`, `accion`, `modulo`, `icono`, `paths`, `creado_en`) VALUES
(1, 3, 'Edicion de ajustes', 'Ajuste', 'ki-pencil', 2, '2026-12-25 23:31:43'),
(2, 3, 'Edicion de ajustes', 'Ajuste', 'ki-pencil', 2, '2026-12-25 23:40:06'),
(3, 3, 'Eliminacion de Administrador', 'Rol', 'ki-pencil', 2, '2026-12-26 00:04:38'),
(4, 3, 'Eliminacion de Administrador', 'Rol', 'ki-pencil', 2, '2026-12-26 00:04:49'),
(5, 3, 'Edicion de Administrador', 'Rol', 'ki-pencil', 2, '2026-12-26 00:16:18'),
(6, 3, 'Edicion de Administrador', 'Rol', 'ki-pencil', 2, '2026-12-26 00:17:22'),
(7, 3, 'Edicion de Vendedor', 'Rol', 'ki-pencil', 2, '2026-12-26 00:18:06'),
(8, 3, 'Edicion de Juan', 'Empleado', 'ki-pencil', 2, '2026-12-26 00:36:27'),
(9, 3, 'Edicion de Juan', 'Empleado', 'ki-pencil', 2, '2026-12-26 00:37:19'),
(10, 3, 'Edicion de Estefani', 'Empleado', 'ki-pencil', 2, '2026-12-26 00:38:05'),
(11, 3, 'Creacion de Alberto', 'Empleado', 'ki-add-item', 3, '2026-12-26 00:45:39'),
(12, 3, 'Edicion de Alberto', 'Empleado', 'ki-pencil', 2, '2026-12-26 01:07:12'),
(13, 3, 'Edicion de Alberto', 'Empleado', 'ki-pencil', 2, '2026-12-26 01:10:25'),
(14, 3, 'Edicion de Alberto', 'Empleado', 'ki-pencil', 2, '2026-12-26 01:16:45'),
(15, 3, 'Edicion de Útiles Escolares y de Oficina', 'Categoria', 'ki-pencil', 2, '2026-12-26 01:51:49'),
(16, 3, 'Edicion de Utiles Escolares y de Oficina', 'Categoria', 'ki-pencil', 2, '2026-12-26 01:53:53'),
(17, 3, 'Edicion de Artículos de Bazar y Regalos', 'Categoria', 'ki-pencil', 2, '2026-12-26 01:54:28'),
(18, 3, 'Edicion de Artículos de Bazar y Regalos', 'Categoria', 'ki-pencil', 2, '2026-12-26 01:54:57'),
(19, 3, 'Creacion de Servicios de Fotocopia', 'Categoria', 'ki-add-item', 3, '2026-12-26 02:00:53'),
(20, 3, 'Edicion de Artículos de Bazar y Regalos', 'Categoria', 'ki-pencil', 2, '2026-12-26 02:01:16'),
(21, 3, 'Creacion de Unidad', 'Presentacion', 'ki-add-item', 3, '2026-12-26 02:05:50'),
(22, 3, 'Edicion de Kilogramo', 'Presentacion', 'ki-pencil', 2, '2026-12-26 02:06:03'),
(23, 3, 'Edicion de Cuanderno', 'Producto', 'ki-pencil', 2, '2026-12-26 02:07:27'),
(24, 3, 'Edicion de Teclado Mecánico', 'Producto', 'ki-pencil', 2, '2026-12-26 02:08:21'),
(25, 3, 'Edicion de Cuanderno', 'Producto', 'ki-pencil', 2, '2026-12-26 02:08:53'),
(26, 3, 'Creacion de servicio:Copia', 'Producto', 'ki-add-item', 3, '2026-12-26 02:11:22'),
(27, 3, 'Edicion de servicio: Copia', 'Producto', 'ki-pencil', 2, '2026-12-26 02:12:26'),
(28, 3, 'Edicion de Innova', 'Proveedor', 'ki-pencil', 2, '2026-12-26 02:16:18'),
(29, 3, 'Edicion de EcoMundo', 'Proveedor', 'ki-pencil', 2, '2026-12-26 02:16:53'),
(30, 3, 'Creacion de Julia', 'Proveedor', 'ki-add-item', 3, '2026-12-26 02:18:08'),
(31, 3, 'Creacion de BB001-0000001', 'Orden de compra', 'ki-add-item', 3, '2026-12-26 02:19:37'),
(32, 3, 'Creacion de BB001-0000002', 'Orden de compra', 'ki-add-item', 3, '2026-12-26 02:20:31'),
(33, 3, 'Edicion de BB001-0000001', 'Compra', 'ki-pencil', 2, '2026-12-26 02:22:59'),
(34, 3, 'Creacion de BB002-0000002', 'Compra', 'ki-add-item', 3, '2026-12-26 02:28:03'),
(35, 3, 'Creacion de Fernando', 'Cliente', 'ki-add-item', 3, '2026-12-26 03:10:19'),
(36, 3, 'Creacion de Micaela sport sac', 'Cliente', 'ki-add-item', 3, '2026-12-26 03:11:16'),
(37, 3, 'Creacion de Desconocido', 'Cliente', 'ki-add-item', 3, '2026-12-26 03:12:29'),
(38, 3, 'Creacion de BB003-0000003', 'Venta', 'ki-add-item', 3, '2026-12-26 03:23:51'),
(39, 3, 'Creacion de BB003-0000004', 'Venta', 'ki-add-item', 3, '2026-12-26 03:25:12'),
(40, 3, 'Edicion de Utiles Escolares', 'Categoria', 'ki-pencil', 2, '2026-12-26 03:38:09'),
(41, 3, 'Creacion de BB002-0000003', 'Compra', 'ki-add-item', 3, '2026-12-26 19:24:10'),
(42, 3, 'Creacion de Ejemplo', 'Rol', 'ki-add-item', 3, '2026-12-26 20:09:29'),
(43, 3, 'Edicion de Vendedor', 'Rol', 'ki-pencil', 2, '2026-12-26 20:55:09'),
(44, 3, 'Edicion de Fotocopias', 'Categoria', 'ki-pencil', 2, '2026-12-26 21:13:55'),
(45, 3, 'Creacion de lapicero', 'Producto', 'ki-add-item', 3, '2026-12-27 00:39:04'),
(46, 3, 'Eliminacion de lapicero', 'Producto', 'ki-trash', 5, '2026-12-27 00:43:43'),
(47, 3, 'Creacion de Lapicero', 'Producto', 'ki-add-item', 3, '2026-12-27 00:50:04'),
(48, 3, 'Creacion de BB002-0000004', 'Compra', 'ki-add-item', 3, '2026-12-27 00:57:48');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles_usuarios`
--

CREATE TABLE `roles_usuarios` (
  `id_rol_usuario` int NOT NULL,
  `nombre_rol_usuario` varchar(50) DEFAULT NULL,
  `estado` bit(1) DEFAULT NULL,
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `roles_usuarios`
--

INSERT INTO `roles_usuarios` (`id_rol_usuario`, `nombre_rol_usuario`, `estado`, `creado_en`, `actualizado_en`) VALUES
(1, 'Administrador', b'1', '2026-12-25 20:46:41', '2026-12-26 00:17:22'),
(2, 'Vendedor', b'1', '2026-12-25 20:46:41', '2026-12-26 20:55:09'),
(3, 'Propietario', b'1', '2026-12-25 20:46:41', '2026-12-25 20:46:41'),
(4, 'Ejemplo', b'1', '2026-12-26 20:09:29', '2026-12-26 20:09:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sesiones`
--

CREATE TABLE `sesiones` (
  `id_sesion` int NOT NULL,
  `id_usuario` int DEFAULT NULL,
  `inicio` datetime DEFAULT NULL,
  `fin` datetime DEFAULT NULL,
  `ip` varchar(15) DEFAULT NULL,
  `net_addres` char(12) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `sesiones`
--

INSERT INTO `sesiones` (`id_sesion`, `id_usuario`, `inicio`, `fin`, `ip`, `net_addres`) VALUES
(1, 2, '2026-12-25 20:50:06', NULL, '172.19.0.1', NULL),
(2, 3, '2026-12-25 21:19:16', NULL, '172.19.0.1', NULL),
(3, 3, '2026-12-25 22:21:45', NULL, '172.19.0.1', NULL),
(4, 3, '2026-12-25 22:51:45', NULL, '172.19.0.1', NULL),
(5, 3, '2026-12-25 23:22:32', NULL, '172.19.0.1', NULL),
(6, 3, '2026-12-26 00:03:04', NULL, '172.19.0.1', NULL),
(7, 3, '2026-12-26 03:37:22', NULL, '172.19.0.1', NULL),
(8, 3, '2026-12-26 18:32:55', NULL, '172.19.0.1', NULL),
(9, 3, '2026-12-26 18:38:19', NULL, '172.19.0.1', NULL),
(10, 3, '2026-12-26 20:49:09', NULL, '172.19.0.1', NULL),
(11, 3, '2026-12-26 20:58:01', NULL, '172.19.0.1', NULL),
(12, 3, '2026-12-26 22:55:09', NULL, '172.19.0.1', NULL),
(13, 3, '2026-12-26 23:29:44', NULL, '172.19.0.1', NULL),
(14, 3, '2026-12-26 23:38:28', NULL, '172.19.0.1', NULL),
(15, 3, '2026-12-26 23:39:27', NULL, '172.19.0.1', NULL),
(16, 3, '2026-12-26 23:56:26', NULL, '172.19.0.1', NULL),
(17, 3, '2026-12-26 23:58:28', NULL, '172.19.0.1', NULL),
(18, 3, '2026-12-27 00:00:32', NULL, '172.19.0.1', NULL),
(19, 3, '2026-12-27 00:06:01', NULL, '172.19.0.1', NULL),
(20, 3, '2026-12-27 00:15:17', NULL, '172.19.0.1', NULL),
(21, 3, '2026-12-27 00:18:32', NULL, '172.19.0.1', NULL),
(22, 3, '2026-12-27 00:22:57', NULL, '172.19.0.1', NULL),
(23, 3, '2026-12-27 00:28:43', NULL, '172.19.0.1', NULL),
(24, 3, '2026-12-27 00:31:56', NULL, '172.19.0.1', NULL),
(25, 3, '2026-12-27 01:56:02', NULL, '172.19.0.1', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('5teEJ2BhLFFb6AHg7zuyHcUsB3Kbo68KU1omHfp4', NULL, '172.19.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 'YToxMjp7czo2OiJfdG9rZW4iO3M6NDA6Ikl3WGZWRU5wVm5rUU5LUkRxNFViclFkaWYxSWxWMDFoNUszdjlwQmsiO3M6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjMxOiJodHRwOi8vbG9jYWxob3N0L2NyZWF0ZS1wcm9kdWN0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo4OiJpZF9hY3RvciI7aTozO3M6NzoidXN1YXJpbyI7czo4OiIyMzQzMjMzMyI7czo2OiJpbWFnZW4iO3M6NjA6Im1lZGlhL2VtcGxveWVlcy9ncDNONFdVdjBaTmNvRWkyZ3NPVWxJeVB5SVRLSVRLalU0VEQzclJSLmpwZyI7czozOiJyb2wiO3M6MTE6IlByb3BpZXRhcmlvIjtzOjY6Im5vbWJyZSI7czo5OiJNYXJpYSBsdXoiO3M6ODoiYXBlbGxpZG8iO3M6OToiR3V0aWVycmV6IjtzOjY6ImVzdGFkbyI7aToxO3M6ODoicGVybWlzb3MiO2E6NjY6e2k6MDtzOjc6InZlcl9wb3MiO2k6MTtzOjEwOiJ2ZXJfcGVyZmlsIjtpOjI7czoxMToidmVyX3Blcm1pc28iO2k6MztzOjc6InZlcl9yb2wiO2k6NDtzOjExOiJ2ZXJfdXN1YXJpbyI7aTo1O3M6MTI6InZlcl9lbXBsZWFkbyI7aTo2O3M6MTA6InZlcl9hanVzdGUiO2k6NztzOjEwOiJ2ZXJfa2FyZGV4IjtpOjg7czoxMToidmVyX2NsaWVudGUiO2k6OTtzOjk6InZlcl92ZW50YSI7aToxMDtzOjEwOiJ2ZXJfY29tcHJhIjtpOjExO3M6MTY6InZlcl9vcmRlbl9jb21wcmEiO2k6MTI7czoxMzoidmVyX3Byb3ZlZWRvciI7aToxMztzOjE2OiJ2ZXJfcHJlc2VudGFjaW9uIjtpOjE0O3M6OToidmVyX21hcmNhIjtpOjE1O3M6MTI6InZlcl9wcm9kdWN0byI7aToxNjtzOjEzOiJ2ZXJfY2F0ZWdvcmlhIjtpOjE3O3M6MTU6ImNyZWFyX2NhdGVnb3JpYSI7aToxODtzOjE0OiJjcmVhcl9wcm9kdWN0byI7aToxOTtzOjExOiJjcmVhcl9tYXJjYSI7aToyMDtzOjE4OiJjcmVhcl9wcmVzZW50YWNpb24iO2k6MjE7czoxNToiY3JlYXJfcHJvdmVlZG9yIjtpOjIyO3M6MTg6ImNyZWFyX29yZGVuX2NvbXByYSI7aToyMztzOjEyOiJjcmVhcl9jb21wcmEiO2k6MjQ7czoxMzoiY3JlYXJfY2xpZW50ZSI7aToyNTtzOjExOiJjcmVhcl92ZW50YSI7aToyNjtzOjE0OiJjcmVhcl9lbXBsZWFkbyI7aToyNztzOjEzOiJjcmVhcl91c3VhcmlvIjtpOjI4O3M6OToiY3JlYXJfcm9sIjtpOjI5O3M6MTc6Im1vc3RyYXJfY2F0ZWdvcmlhIjtpOjMwO3M6MTY6Im1vc3RyYXJfcHJvZHVjdG8iO2k6MzE7czoxMzoibW9zdHJhcl9tYXJjYSI7aTozMjtzOjIwOiJtb3N0cmFyX3ByZXNlbnRhY2lvbiI7aTozMztzOjE3OiJtb3N0cmFyX3Byb3ZlZWRvciI7aTozNDtzOjIwOiJtb3N0cmFyX29yZGVuX2NvbXByYSI7aTozNTtzOjE0OiJtb3N0cmFyX2NvbXByYSI7aTozNjtzOjE1OiJtb3N0cmFyX2NsaWVudGUiO2k6Mzc7czoxMzoibW9zdHJhcl92ZW50YSI7aTozODtzOjE2OiJtb3N0cmFyX2VtcGxlYWRvIjtpOjM5O3M6MTU6Im1vc3RyYXJfdXN1YXJpbyI7aTo0MDtzOjExOiJtb3N0cmFyX3JvbCI7aTo0MTtzOjEzOiJlZGl0YXJfcGVyZmlsIjtpOjQyO3M6MTY6ImVkaXRhcl9jYXRlZ29yaWEiO2k6NDM7czoxNToiZWRpdGFyX3Byb2R1Y3RvIjtpOjQ0O3M6MTI6ImVkaXRhcl9tYXJjYSI7aTo0NTtzOjE5OiJlZGl0YXJfcHJlc2VudGFjaW9uIjtpOjQ2O3M6MTY6ImVkaXRhcl9wcm92ZWVkb3IiO2k6NDc7czoxOToiZWRpdGFyX29yZGVuX2NvbXByYSI7aTo0ODtzOjEzOiJlZGl0YXJfY29tcHJhIjtpOjQ5O3M6MTQ6ImVkaXRhcl9jbGllbnRlIjtpOjUwO3M6MTI6ImVkaXRhcl92ZW50YSI7aTo1MTtzOjEzOiJlZGl0YXJfYWp1c3RlIjtpOjUyO3M6MTU6ImVkaXRhcl9lbXBsZWFkbyI7aTo1MztzOjE0OiJlZGl0YXJfdXN1YXJpbyI7aTo1NDtzOjEwOiJlZGl0YXJfcm9sIjtpOjU1O3M6MTQ6ImVkaXRhcl9wZXJtaXNvIjtpOjU2O3M6MTg6ImVsaW1pbmFyX2NhdGVnb3JpYSI7aTo1NztzOjE3OiJlbGltaW5hcl9wcm9kdWN0byI7aTo1ODtzOjE0OiJlbGltaW5hcl9tYXJjYSI7aTo1OTtzOjIxOiJlbGltaW5hcl9wcmVzZW50YWNpb24iO2k6NjA7czoxODoiZWxpbWluYXJfcHJvdmVlZG9yIjtpOjYxO3M6MTY6ImVsaW1pbmFyX2NsaWVudGUiO2k6NjI7czoxNzoiZWxpbWluYXJfZW1wbGVhZG8iO2k6NjM7czoxNjoiZWxpbWluYXJfdXN1YXJpbyI7aTo2NDtzOjEyOiJlbGltaW5hcl9yb2wiO2k6NjU7czoxMjoidmVyX3JlZ2lzdHJvIjt9czozOiJ1c3UiO086Mjc6IkFwcFxNb2RlbHNcVXN1YXJpb0V4dGVuZGlkbyI6MzY6e3M6MTM6IgAqAGNvbm5lY3Rpb24iO047czo4OiIAKgB0YWJsZSI7TjtzOjEzOiIAKgBwcmltYXJ5S2V5IjtzOjI6ImlkIjtzOjEwOiIAKgBrZXlUeXBlIjtzOjM6ImludCI7czoxMjoiaW5jcmVtZW50aW5nIjtiOjE7czo3OiIAKgB3aXRoIjthOjA6e31zOjEyOiIAKgB3aXRoQ291bnQiO2E6MDp7fXM6MTk6InByZXZlbnRzTGF6eUxvYWRpbmciO2I6MDtzOjEwOiIAKgBwZXJQYWdlIjtpOjE1O3M6NjoiZXhpc3RzIjtiOjA7czoxODoid2FzUmVjZW50bHlDcmVhdGVkIjtiOjA7czoyODoiACoAZXNjYXBlV2hlbkNhc3RpbmdUb1N0cmluZyI7YjowO3M6MTM6IgAqAGF0dHJpYnV0ZXMiO2E6MTp7czoyOiJpZCI7aTozO31zOjExOiIAKgBvcmlnaW5hbCI7YTowOnt9czoxMDoiACoAY2hhbmdlcyI7YTowOnt9czoxMToiACoAcHJldmlvdXMiO2E6MDp7fXM6ODoiACoAY2FzdHMiO2E6MDp7fXM6MTc6IgAqAGNsYXNzQ2FzdENhY2hlIjthOjA6e31zOjIxOiIAKgBhdHRyaWJ1dGVDYXN0Q2FjaGUiO2E6MDp7fXM6MTM6IgAqAGRhdGVGb3JtYXQiO047czoxMDoiACoAYXBwZW5kcyI7YTowOnt9czoxOToiACoAZGlzcGF0Y2hlc0V2ZW50cyI7YTowOnt9czoxNDoiACoAb2JzZXJ2YWJsZXMiO2E6MDp7fXM6MTI6IgAqAHJlbGF0aW9ucyI7YTowOnt9czoxMDoiACoAdG91Y2hlcyI7YTowOnt9czoyNzoiACoAcmVsYXRpb25BdXRvbG9hZENhbGxiYWNrIjtOO3M6MjY6IgAqAHJlbGF0aW9uQXV0b2xvYWRDb250ZXh0IjtOO3M6MTA6InRpbWVzdGFtcHMiO2I6MTtzOjEzOiJ1c2VzVW5pcXVlSWRzIjtiOjA7czo5OiIAKgBoaWRkZW4iO2E6MDp7fXM6MTA6IgAqAHZpc2libGUiO2E6MDp7fXM6MTE6IgAqAGZpbGxhYmxlIjthOjA6e31zOjEwOiIAKgBndWFyZGVkIjthOjE6e2k6MDtzOjE6IioiO31zOjE5OiIAKgBhdXRoUGFzc3dvcmROYW1lIjtzOjg6InBhc3N3b3JkIjtzOjIwOiIAKgByZW1lbWJlclRva2VuTmFtZSI7czoxNDoicmVtZW1iZXJfdG9rZW4iO3M6MTE6IgAqAHBlcm1pc29zIjthOjY2OntpOjA7czo3OiJ2ZXJfcG9zIjtpOjE7czoxMDoidmVyX3BlcmZpbCI7aToyO3M6MTE6InZlcl9wZXJtaXNvIjtpOjM7czo3OiJ2ZXJfcm9sIjtpOjQ7czoxMToidmVyX3VzdWFyaW8iO2k6NTtzOjEyOiJ2ZXJfZW1wbGVhZG8iO2k6NjtzOjEwOiJ2ZXJfYWp1c3RlIjtpOjc7czoxMDoidmVyX2thcmRleCI7aTo4O3M6MTE6InZlcl9jbGllbnRlIjtpOjk7czo5OiJ2ZXJfdmVudGEiO2k6MTA7czoxMDoidmVyX2NvbXByYSI7aToxMTtzOjE2OiJ2ZXJfb3JkZW5fY29tcHJhIjtpOjEyO3M6MTM6InZlcl9wcm92ZWVkb3IiO2k6MTM7czoxNjoidmVyX3ByZXNlbnRhY2lvbiI7aToxNDtzOjk6InZlcl9tYXJjYSI7aToxNTtzOjEyOiJ2ZXJfcHJvZHVjdG8iO2k6MTY7czoxMzoidmVyX2NhdGVnb3JpYSI7aToxNztzOjE1OiJjcmVhcl9jYXRlZ29yaWEiO2k6MTg7czoxNDoiY3JlYXJfcHJvZHVjdG8iO2k6MTk7czoxMToiY3JlYXJfbWFyY2EiO2k6MjA7czoxODoiY3JlYXJfcHJlc2VudGFjaW9uIjtpOjIxO3M6MTU6ImNyZWFyX3Byb3ZlZWRvciI7aToyMjtzOjE4OiJjcmVhcl9vcmRlbl9jb21wcmEiO2k6MjM7czoxMjoiY3JlYXJfY29tcHJhIjtpOjI0O3M6MTM6ImNyZWFyX2NsaWVudGUiO2k6MjU7czoxMToiY3JlYXJfdmVudGEiO2k6MjY7czoxNDoiY3JlYXJfZW1wbGVhZG8iO2k6Mjc7czoxMzoiY3JlYXJfdXN1YXJpbyI7aToyODtzOjk6ImNyZWFyX3JvbCI7aToyOTtzOjE3OiJtb3N0cmFyX2NhdGVnb3JpYSI7aTozMDtzOjE2OiJtb3N0cmFyX3Byb2R1Y3RvIjtpOjMxO3M6MTM6Im1vc3RyYXJfbWFyY2EiO2k6MzI7czoyMDoibW9zdHJhcl9wcmVzZW50YWNpb24iO2k6MzM7czoxNzoibW9zdHJhcl9wcm92ZWVkb3IiO2k6MzQ7czoyMDoibW9zdHJhcl9vcmRlbl9jb21wcmEiO2k6MzU7czoxNDoibW9zdHJhcl9jb21wcmEiO2k6MzY7czoxNToibW9zdHJhcl9jbGllbnRlIjtpOjM3O3M6MTM6Im1vc3RyYXJfdmVudGEiO2k6Mzg7czoxNjoibW9zdHJhcl9lbXBsZWFkbyI7aTozOTtzOjE1OiJtb3N0cmFyX3VzdWFyaW8iO2k6NDA7czoxMToibW9zdHJhcl9yb2wiO2k6NDE7czoxMzoiZWRpdGFyX3BlcmZpbCI7aTo0MjtzOjE2OiJlZGl0YXJfY2F0ZWdvcmlhIjtpOjQzO3M6MTU6ImVkaXRhcl9wcm9kdWN0byI7aTo0NDtzOjEyOiJlZGl0YXJfbWFyY2EiO2k6NDU7czoxOToiZWRpdGFyX3ByZXNlbnRhY2lvbiI7aTo0NjtzOjE2OiJlZGl0YXJfcHJvdmVlZG9yIjtpOjQ3O3M6MTk6ImVkaXRhcl9vcmRlbl9jb21wcmEiO2k6NDg7czoxMzoiZWRpdGFyX2NvbXByYSI7aTo0OTtzOjE0OiJlZGl0YXJfY2xpZW50ZSI7aTo1MDtzOjEyOiJlZGl0YXJfdmVudGEiO2k6NTE7czoxMzoiZWRpdGFyX2FqdXN0ZSI7aTo1MjtzOjE1OiJlZGl0YXJfZW1wbGVhZG8iO2k6NTM7czoxNDoiZWRpdGFyX3VzdWFyaW8iO2k6NTQ7czoxMDoiZWRpdGFyX3JvbCI7aTo1NTtzOjE0OiJlZGl0YXJfcGVybWlzbyI7aTo1NjtzOjE4OiJlbGltaW5hcl9jYXRlZ29yaWEiO2k6NTc7czoxNzoiZWxpbWluYXJfcHJvZHVjdG8iO2k6NTg7czoxNDoiZWxpbWluYXJfbWFyY2EiO2k6NTk7czoyMToiZWxpbWluYXJfcHJlc2VudGFjaW9uIjtpOjYwO3M6MTg6ImVsaW1pbmFyX3Byb3ZlZWRvciI7aTo2MTtzOjE2OiJlbGltaW5hcl9jbGllbnRlIjtpOjYyO3M6MTc6ImVsaW1pbmFyX2VtcGxlYWRvIjtpOjYzO3M6MTY6ImVsaW1pbmFyX3VzdWFyaW8iO2k6NjQ7czoxMjoiZWxpbWluYXJfcm9sIjtpOjY1O3M6MTI6InZlcl9yZWdpc3RybyI7fX19', 1798337612),
('AVVPL2iFoYjINmz5FcY8tdyc3ZuH4Gtm3yJE3NRC', NULL, '172.19.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRWxzVkRBVWFHOGlJY3AyTUJDTUMwcVNQdGZVb295MklwUzY4NUlBUiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly9sb2NhbGhvc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1798328377),
('c0uzKt7KN3yCuutiNx6Noga6MQ4RcTwpEgq6qeMc', NULL, '172.19.0.1', 'Avast Antivirus', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicHRHM215WUh3UUt6ckdVM1QxbTltcG9YY25uaERmSmdKUXNrc2k2ayI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MTg6Imh0dHA6Ly8xOTIuMTY4LjEuNSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798328162),
('f3YFgg9MYAmzzGHvYIyACRXF9TOYuaODHh9XnbaK', NULL, '172.19.0.1', 'Avast Antivirus', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMWlIYWJITWNzMmJIdTVMMmJQYUFaQWRDcUg2b2E2SlJyS2V3SDdKRiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xOTIuMTY4LjEuNS9ibWxpbmtzL2RkZi54bWwiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1798328181),
('Fv5VFPWak7xVtnxYH7iw5e65lc86tKLztOgaFsin', NULL, '172.19.0.1', 'Avast Antivirus', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidEZiNXpPN1dmM242YlF6OE1iZVBqOHNiYzdEOVVURHZMTzVNZ0NTeSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly8xOTIuMTY4LjEuNS91cG5wL0Jhc2ljRGV2aWNlLnhtbCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798328203),
('LoUbcp6M8qwLusiqXgba5ReuFXIkg5Dcwsjwvb9n', NULL, '172.19.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'YToxMjp7czo2OiJfdG9rZW4iO3M6NDA6InlvSXk0TzNHOE1hemtwOEJ1OWJwRmtCaGpwNG1GTWE5dkdzTHNWMEgiO3M6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjMwOiJodHRwOi8vbG9jYWxob3N0L3ByZXNlbnRhdGlvbnMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjg6ImlkX2FjdG9yIjtpOjM7czo3OiJ1c3VhcmlvIjtzOjg6IjIzNDMyMzMzIjtzOjY6ImltYWdlbiI7czo2MDoibWVkaWEvZW1wbG95ZWVzL2dwM040V1V2MFpOY29FaTJnc09VbEl5UHlJVEtJVEtqVTRURDNyUlIuanBnIjtzOjM6InJvbCI7czoxMToiUHJvcGlldGFyaW8iO3M6Njoibm9tYnJlIjtzOjk6Ik1hcmlhIGx1eiI7czo4OiJhcGVsbGlkbyI7czo5OiJHdXRpZXJyZXoiO3M6NjoiZXN0YWRvIjtpOjE7czo4OiJwZXJtaXNvcyI7YTo2Njp7aTowO3M6NzoidmVyX3BvcyI7aToxO3M6MTA6InZlcl9wZXJmaWwiO2k6MjtzOjExOiJ2ZXJfcGVybWlzbyI7aTozO3M6NzoidmVyX3JvbCI7aTo0O3M6MTE6InZlcl91c3VhcmlvIjtpOjU7czoxMjoidmVyX2VtcGxlYWRvIjtpOjY7czoxMDoidmVyX2FqdXN0ZSI7aTo3O3M6MTA6InZlcl9rYXJkZXgiO2k6ODtzOjExOiJ2ZXJfY2xpZW50ZSI7aTo5O3M6OToidmVyX3ZlbnRhIjtpOjEwO3M6MTA6InZlcl9jb21wcmEiO2k6MTE7czoxNjoidmVyX29yZGVuX2NvbXByYSI7aToxMjtzOjEzOiJ2ZXJfcHJvdmVlZG9yIjtpOjEzO3M6MTY6InZlcl9wcmVzZW50YWNpb24iO2k6MTQ7czo5OiJ2ZXJfbWFyY2EiO2k6MTU7czoxMjoidmVyX3Byb2R1Y3RvIjtpOjE2O3M6MTM6InZlcl9jYXRlZ29yaWEiO2k6MTc7czoxNToiY3JlYXJfY2F0ZWdvcmlhIjtpOjE4O3M6MTQ6ImNyZWFyX3Byb2R1Y3RvIjtpOjE5O3M6MTE6ImNyZWFyX21hcmNhIjtpOjIwO3M6MTg6ImNyZWFyX3ByZXNlbnRhY2lvbiI7aToyMTtzOjE1OiJjcmVhcl9wcm92ZWVkb3IiO2k6MjI7czoxODoiY3JlYXJfb3JkZW5fY29tcHJhIjtpOjIzO3M6MTI6ImNyZWFyX2NvbXByYSI7aToyNDtzOjEzOiJjcmVhcl9jbGllbnRlIjtpOjI1O3M6MTE6ImNyZWFyX3ZlbnRhIjtpOjI2O3M6MTQ6ImNyZWFyX2VtcGxlYWRvIjtpOjI3O3M6MTM6ImNyZWFyX3VzdWFyaW8iO2k6Mjg7czo5OiJjcmVhcl9yb2wiO2k6Mjk7czoxNzoibW9zdHJhcl9jYXRlZ29yaWEiO2k6MzA7czoxNjoibW9zdHJhcl9wcm9kdWN0byI7aTozMTtzOjEzOiJtb3N0cmFyX21hcmNhIjtpOjMyO3M6MjA6Im1vc3RyYXJfcHJlc2VudGFjaW9uIjtpOjMzO3M6MTc6Im1vc3RyYXJfcHJvdmVlZG9yIjtpOjM0O3M6MjA6Im1vc3RyYXJfb3JkZW5fY29tcHJhIjtpOjM1O3M6MTQ6Im1vc3RyYXJfY29tcHJhIjtpOjM2O3M6MTU6Im1vc3RyYXJfY2xpZW50ZSI7aTozNztzOjEzOiJtb3N0cmFyX3ZlbnRhIjtpOjM4O3M6MTY6Im1vc3RyYXJfZW1wbGVhZG8iO2k6Mzk7czoxNToibW9zdHJhcl91c3VhcmlvIjtpOjQwO3M6MTE6Im1vc3RyYXJfcm9sIjtpOjQxO3M6MTM6ImVkaXRhcl9wZXJmaWwiO2k6NDI7czoxNjoiZWRpdGFyX2NhdGVnb3JpYSI7aTo0MztzOjE1OiJlZGl0YXJfcHJvZHVjdG8iO2k6NDQ7czoxMjoiZWRpdGFyX21hcmNhIjtpOjQ1O3M6MTk6ImVkaXRhcl9wcmVzZW50YWNpb24iO2k6NDY7czoxNjoiZWRpdGFyX3Byb3ZlZWRvciI7aTo0NztzOjE5OiJlZGl0YXJfb3JkZW5fY29tcHJhIjtpOjQ4O3M6MTM6ImVkaXRhcl9jb21wcmEiO2k6NDk7czoxNDoiZWRpdGFyX2NsaWVudGUiO2k6NTA7czoxMjoiZWRpdGFyX3ZlbnRhIjtpOjUxO3M6MTM6ImVkaXRhcl9hanVzdGUiO2k6NTI7czoxNToiZWRpdGFyX2VtcGxlYWRvIjtpOjUzO3M6MTQ6ImVkaXRhcl91c3VhcmlvIjtpOjU0O3M6MTA6ImVkaXRhcl9yb2wiO2k6NTU7czoxNDoiZWRpdGFyX3Blcm1pc28iO2k6NTY7czoxODoiZWxpbWluYXJfY2F0ZWdvcmlhIjtpOjU3O3M6MTc6ImVsaW1pbmFyX3Byb2R1Y3RvIjtpOjU4O3M6MTQ6ImVsaW1pbmFyX21hcmNhIjtpOjU5O3M6MjE6ImVsaW1pbmFyX3ByZXNlbnRhY2lvbiI7aTo2MDtzOjE4OiJlbGltaW5hcl9wcm92ZWVkb3IiO2k6NjE7czoxNjoiZWxpbWluYXJfY2xpZW50ZSI7aTo2MjtzOjE3OiJlbGltaW5hcl9lbXBsZWFkbyI7aTo2MztzOjE2OiJlbGltaW5hcl91c3VhcmlvIjtpOjY0O3M6MTI6ImVsaW1pbmFyX3JvbCI7aTo2NTtzOjEyOiJ2ZXJfcmVnaXN0cm8iO31zOjM6InVzdSI7TzoyNzoiQXBwXE1vZGVsc1xVc3VhcmlvRXh0ZW5kaWRvIjozNjp7czoxMzoiACoAY29ubmVjdGlvbiI7TjtzOjg6IgAqAHRhYmxlIjtOO3M6MTM6IgAqAHByaW1hcnlLZXkiO3M6MjoiaWQiO3M6MTA6IgAqAGtleVR5cGUiO3M6MzoiaW50IjtzOjEyOiJpbmNyZW1lbnRpbmciO2I6MTtzOjc6IgAqAHdpdGgiO2E6MDp7fXM6MTI6IgAqAHdpdGhDb3VudCI7YTowOnt9czoxOToicHJldmVudHNMYXp5TG9hZGluZyI7YjowO3M6MTA6IgAqAHBlclBhZ2UiO2k6MTU7czo2OiJleGlzdHMiO2I6MDtzOjE4OiJ3YXNSZWNlbnRseUNyZWF0ZWQiO2I6MDtzOjI4OiIAKgBlc2NhcGVXaGVuQ2FzdGluZ1RvU3RyaW5nIjtiOjA7czoxMzoiACoAYXR0cmlidXRlcyI7YToxOntzOjI6ImlkIjtpOjM7fXM6MTE6IgAqAG9yaWdpbmFsIjthOjA6e31zOjEwOiIAKgBjaGFuZ2VzIjthOjA6e31zOjExOiIAKgBwcmV2aW91cyI7YTowOnt9czo4OiIAKgBjYXN0cyI7YTowOnt9czoxNzoiACoAY2xhc3NDYXN0Q2FjaGUiO2E6MDp7fXM6MjE6IgAqAGF0dHJpYnV0ZUNhc3RDYWNoZSI7YTowOnt9czoxMzoiACoAZGF0ZUZvcm1hdCI7TjtzOjEwOiIAKgBhcHBlbmRzIjthOjA6e31zOjE5OiIAKgBkaXNwYXRjaGVzRXZlbnRzIjthOjA6e31zOjE0OiIAKgBvYnNlcnZhYmxlcyI7YTowOnt9czoxMjoiACoAcmVsYXRpb25zIjthOjA6e31zOjEwOiIAKgB0b3VjaGVzIjthOjA6e31zOjI3OiIAKgByZWxhdGlvbkF1dG9sb2FkQ2FsbGJhY2siO047czoyNjoiACoAcmVsYXRpb25BdXRvbG9hZENvbnRleHQiO047czoxMDoidGltZXN0YW1wcyI7YjoxO3M6MTM6InVzZXNVbmlxdWVJZHMiO2I6MDtzOjk6IgAqAGhpZGRlbiI7YTowOnt9czoxMDoiACoAdmlzaWJsZSI7YTowOnt9czoxMToiACoAZmlsbGFibGUiO2E6MDp7fXM6MTA6IgAqAGd1YXJkZWQiO2E6MTp7aTowO3M6MToiKiI7fXM6MTk6IgAqAGF1dGhQYXNzd29yZE5hbWUiO3M6ODoicGFzc3dvcmQiO3M6MjA6IgAqAHJlbWVtYmVyVG9rZW5OYW1lIjtzOjE0OiJyZW1lbWJlcl90b2tlbiI7czoxMToiACoAcGVybWlzb3MiO2E6NjY6e2k6MDtzOjc6InZlcl9wb3MiO2k6MTtzOjEwOiJ2ZXJfcGVyZmlsIjtpOjI7czoxMToidmVyX3Blcm1pc28iO2k6MztzOjc6InZlcl9yb2wiO2k6NDtzOjExOiJ2ZXJfdXN1YXJpbyI7aTo1O3M6MTI6InZlcl9lbXBsZWFkbyI7aTo2O3M6MTA6InZlcl9hanVzdGUiO2k6NztzOjEwOiJ2ZXJfa2FyZGV4IjtpOjg7czoxMToidmVyX2NsaWVudGUiO2k6OTtzOjk6InZlcl92ZW50YSI7aToxMDtzOjEwOiJ2ZXJfY29tcHJhIjtpOjExO3M6MTY6InZlcl9vcmRlbl9jb21wcmEiO2k6MTI7czoxMzoidmVyX3Byb3ZlZWRvciI7aToxMztzOjE2OiJ2ZXJfcHJlc2VudGFjaW9uIjtpOjE0O3M6OToidmVyX21hcmNhIjtpOjE1O3M6MTI6InZlcl9wcm9kdWN0byI7aToxNjtzOjEzOiJ2ZXJfY2F0ZWdvcmlhIjtpOjE3O3M6MTU6ImNyZWFyX2NhdGVnb3JpYSI7aToxODtzOjE0OiJjcmVhcl9wcm9kdWN0byI7aToxOTtzOjExOiJjcmVhcl9tYXJjYSI7aToyMDtzOjE4OiJjcmVhcl9wcmVzZW50YWNpb24iO2k6MjE7czoxNToiY3JlYXJfcHJvdmVlZG9yIjtpOjIyO3M6MTg6ImNyZWFyX29yZGVuX2NvbXByYSI7aToyMztzOjEyOiJjcmVhcl9jb21wcmEiO2k6MjQ7czoxMzoiY3JlYXJfY2xpZW50ZSI7aToyNTtzOjExOiJjcmVhcl92ZW50YSI7aToyNjtzOjE0OiJjcmVhcl9lbXBsZWFkbyI7aToyNztzOjEzOiJjcmVhcl91c3VhcmlvIjtpOjI4O3M6OToiY3JlYXJfcm9sIjtpOjI5O3M6MTc6Im1vc3RyYXJfY2F0ZWdvcmlhIjtpOjMwO3M6MTY6Im1vc3RyYXJfcHJvZHVjdG8iO2k6MzE7czoxMzoibW9zdHJhcl9tYXJjYSI7aTozMjtzOjIwOiJtb3N0cmFyX3ByZXNlbnRhY2lvbiI7aTozMztzOjE3OiJtb3N0cmFyX3Byb3ZlZWRvciI7aTozNDtzOjIwOiJtb3N0cmFyX29yZGVuX2NvbXByYSI7aTozNTtzOjE0OiJtb3N0cmFyX2NvbXByYSI7aTozNjtzOjE1OiJtb3N0cmFyX2NsaWVudGUiO2k6Mzc7czoxMzoibW9zdHJhcl92ZW50YSI7aTozODtzOjE2OiJtb3N0cmFyX2VtcGxlYWRvIjtpOjM5O3M6MTU6Im1vc3RyYXJfdXN1YXJpbyI7aTo0MDtzOjExOiJtb3N0cmFyX3JvbCI7aTo0MTtzOjEzOiJlZGl0YXJfcGVyZmlsIjtpOjQyO3M6MTY6ImVkaXRhcl9jYXRlZ29yaWEiO2k6NDM7czoxNToiZWRpdGFyX3Byb2R1Y3RvIjtpOjQ0O3M6MTI6ImVkaXRhcl9tYXJjYSI7aTo0NTtzOjE5OiJlZGl0YXJfcHJlc2VudGFjaW9uIjtpOjQ2O3M6MTY6ImVkaXRhcl9wcm92ZWVkb3IiO2k6NDc7czoxOToiZWRpdGFyX29yZGVuX2NvbXByYSI7aTo0ODtzOjEzOiJlZGl0YXJfY29tcHJhIjtpOjQ5O3M6MTQ6ImVkaXRhcl9jbGllbnRlIjtpOjUwO3M6MTI6ImVkaXRhcl92ZW50YSI7aTo1MTtzOjEzOiJlZGl0YXJfYWp1c3RlIjtpOjUyO3M6MTU6ImVkaXRhcl9lbXBsZWFkbyI7aTo1MztzOjE0OiJlZGl0YXJfdXN1YXJpbyI7aTo1NDtzOjEwOiJlZGl0YXJfcm9sIjtpOjU1O3M6MTQ6ImVkaXRhcl9wZXJtaXNvIjtpOjU2O3M6MTg6ImVsaW1pbmFyX2NhdGVnb3JpYSI7aTo1NztzOjE3OiJlbGltaW5hcl9wcm9kdWN0byI7aTo1ODtzOjE0OiJlbGltaW5hcl9tYXJjYSI7aTo1OTtzOjIxOiJlbGltaW5hcl9wcmVzZW50YWNpb24iO2k6NjA7czoxODoiZWxpbWluYXJfcHJvdmVlZG9yIjtpOjYxO3M6MTY6ImVsaW1pbmFyX2NsaWVudGUiO2k6NjI7czoxNzoiZWxpbWluYXJfZW1wbGVhZG8iO2k6NjM7czoxNjoiZWxpbWluYXJfdXN1YXJpbyI7aTo2NDtzOjEyOiJlbGltaW5hcl9yb2wiO2k6NjU7czoxMjoidmVyX3JlZ2lzdHJvIjt9fX0=', 1798334227),
('ZxwMBv91Ef4qPOaBaZAfzrsIgcbvzt3Sq89shfSp', NULL, '172.19.0.1', 'Avast Antivirus', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSFRIdjdsMnRVcXd2WGd1NklBRWR3UlVrbHV1ckVLQ1I0dkJ4ZWxPeSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MTg6Imh0dHA6Ly8xOTIuMTY4LjEuNSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1798328146);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sexos`
--

CREATE TABLE `sexos` (
  `id_sexo` int NOT NULL,
  `denominacion_sexo` varchar(24) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `sexos`
--

INSERT INTO `sexos` (`id_sexo`, `denominacion_sexo`) VALUES
(1, 'Masculino'),
(2, 'Femenino'),
(3, 'No binario'),
(4, 'Otro');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `telefonos`
--

CREATE TABLE `telefonos` (
  `id_telefono` int NOT NULL,
  `id_actor` int DEFAULT NULL,
  `numero_telefono` varchar(16) DEFAULT NULL,
  `operador` varchar(20) DEFAULT NULL,
  `estado` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `telefonos`
--

INSERT INTO `telefonos` (`id_telefono`, `id_actor`, `numero_telefono`, `operador`, `estado`) VALUES
(1, 3, '999 123 456', 'Entel', b'1'),
(2, 4, '988654321', 'Bitel', b'1'),
(3, 5, NULL, NULL, NULL),
(4, 6, NULL, NULL, NULL),
(5, 7, NULL, NULL, NULL),
(6, 8, NULL, NULL, NULL),
(7, 9, NULL, NULL, NULL),
(8, 10, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_comprobantes`
--

CREATE TABLE `tipos_comprobantes` (
  `id_tipo_comprobante` int NOT NULL,
  `nombre_comprobante` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `tipos_comprobantes`
--

INSERT INTO `tipos_comprobantes` (`id_tipo_comprobante`, `nombre_comprobante`) VALUES
(1, 'Boleta'),
(2, 'Factura'),
(3, 'Nota de venta');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_documentos`
--

CREATE TABLE `tipos_documentos` (
  `id_tipo_documento` int NOT NULL,
  `nombre_documento` varchar(24) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `tipos_documentos`
--

INSERT INTO `tipos_documentos` (`id_tipo_documento`, `nombre_documento`) VALUES
(1, 'DNI'),
(2, 'Pasaporte'),
(3, 'Carnet de extranjería'),
(4, 'Licencia de conducir'),
(5, 'RUC');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_medios_pagos`
--

CREATE TABLE `tipos_medios_pagos` (
  `id_tipo_medio_pago` int NOT NULL,
  `nombre_medio` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `tipos_medios_pagos`
--

INSERT INTO `tipos_medios_pagos` (`id_tipo_medio_pago`, `nombre_medio`) VALUES
(1, 'Efectivo'),
(2, 'Tarjeta de crédito'),
(3, 'Transferencia bancaria');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_vias`
--

CREATE TABLE `tipos_vias` (
  `id_tipo_via` int NOT NULL,
  `denominacion_via` varchar(24) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `tipos_vias`
--

INSERT INTO `tipos_vias` (`id_tipo_via`, `denominacion_via`) VALUES
(1, 'Avenida'),
(2, 'Jirón');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_zonas`
--

CREATE TABLE `tipos_zonas` (
  `id_tipo_zona` int NOT NULL,
  `denominacion_zona` varchar(24) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `tipos_zonas`
--

INSERT INTO `tipos_zonas` (`id_tipo_zona`, `denominacion_zona`) VALUES
(1, 'Urbana'),
(2, 'Rural');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ubigeos`
--

CREATE TABLE `ubigeos` (
  `id_ubigeo` int NOT NULL,
  `ubigeo` char(6) DEFAULT NULL,
  `departamento` varchar(30) DEFAULT NULL,
  `provincia` varchar(30) DEFAULT NULL,
  `distrito` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `ubigeos`
--

INSERT INTO `ubigeos` (`id_ubigeo`, `ubigeo`, `departamento`, `provincia`, `distrito`) VALUES
(1, '150135', 'Lima', 'Lima', 'San Isidro'),
(2, '110112', 'Ica', 'Ica', 'Subtanjalla'),
(3, NULL, NULL, NULL, NULL),
(4, NULL, NULL, NULL, NULL),
(5, NULL, NULL, NULL, NULL),
(6, NULL, NULL, NULL, NULL),
(7, NULL, NULL, NULL, NULL),
(8, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `unidades_medidas`
--

CREATE TABLE `unidades_medidas` (
  `id_unidad_medida` int NOT NULL,
  `unidad_medida` varchar(30) DEFAULT NULL,
  `sigla` varchar(10) DEFAULT NULL,
  `descripcion` varchar(256) DEFAULT NULL,
  `estado` bit(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `unidades_medidas`
--

INSERT INTO `unidades_medidas` (`id_unidad_medida`, `unidad_medida`, `sigla`, `descripcion`, `estado`) VALUES
(1, 'Kilogramo', 'kg', 'Unidad de peso', b'0'),
(2, 'Metro', 'm', 'Unidad de longitud', b'1'),
(3, 'Litro', 'L', 'Unidad de volumen', b'1'),
(4, 'Unidad', 'U', NULL, b'1');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int NOT NULL,
  `id_rol_usuario` int DEFAULT NULL,
  `id_actor` int DEFAULT NULL,
  `estado` bit(1) DEFAULT NULL,
  `usuario` varchar(100) DEFAULT NULL,
  `contrasena` varchar(255) DEFAULT NULL,
  `seleccionado` bit(1) DEFAULT NULL,
  `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `actualizado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `id_rol_usuario`, `id_actor`, `estado`, `usuario`, `contrasena`, `seleccionado`, `creado_en`, `actualizado_en`) VALUES
(1, 1, 1, b'1', '23243332', '$2y$12$zx72mtY5FvVAEFHtxF59Pu9GNUVJvkhKjQSfMS/6nilLYMQx2J3LO', b'1', '2026-12-25 20:46:41', '2026-12-25 20:46:41'),
(2, 2, 2, b'1', '23432334', '$2y$12$QIEp0DNLahGQnOwJYVGJH.jSzT9UZCbD3tq.wFCTrIvaZRyannTnK', b'0', '2026-12-25 20:46:41', '2026-12-25 20:46:41'),
(3, 3, 3, b'1', '23432333', '$2y$12$khfKb5/l1QYG/45HuqYxpuCgfTTNpYJm/cY5IYVgcBE9GMu69HwAi', b'0', '2026-12-25 20:46:41', '2026-12-25 21:15:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id_venta` int NOT NULL,
  `fecha` date DEFAULT NULL,
  `monto_total` decimal(10,2) DEFAULT NULL,
  `monto_igv` decimal(10,2) DEFAULT NULL,
  `monto_percepcion` decimal(10,2) DEFAULT NULL,
  `estado_igv` bit(1) DEFAULT NULL,
  `porcentaje_igv` decimal(5,2) DEFAULT NULL,
  `id_tipo_medio_pago` int DEFAULT NULL,
  `id_cliente` int DEFAULT NULL,
  `id_comprobante` int DEFAULT NULL,
  `observaciones` varchar(256) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id_venta`, `fecha`, `monto_total`, `monto_igv`, `monto_percepcion`, `estado_igv`, `porcentaje_igv`, `id_tipo_medio_pago`, `id_cliente`, `id_comprobante`, `observaciones`) VALUES
(1, '2026-12-25', 8.00, 0.00, NULL, b'0', 0.00, 1, 1, 5, NULL),
(2, '2026-12-25', 499.95, 0.00, NULL, b'0', 0.00, 2, 2, 6, NULL),
(3, '2026-12-26', 10.00, 0.00, 0.00, b'0', 0.00, 1, 3, 8, '');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `actores`
--
ALTER TABLE `actores`
  ADD PRIMARY KEY (`id_actor`),
  ADD KEY `FK_ActorTipodocumento` (`id_tipo_documento`);

--
-- Indices de la tabla `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indices de la tabla `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`),
  ADD UNIQUE KEY `nombre_categoria` (`nombre_categoria`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`),
  ADD KEY `id_actor` (`id_actor`);

--
-- Indices de la tabla `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`id_compra`),
  ADD KEY `id_tipo_medio_pago` (`id_tipo_medio_pago`),
  ADD KEY `id_proveedor` (`id_proveedor`),
  ADD KEY `id_comprobante` (`id_comprobante`);

--
-- Indices de la tabla `comprobantes`
--
ALTER TABLE `comprobantes`
  ADD PRIMARY KEY (`id_comprobante`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_tipo_comprobante` (`id_tipo_comprobante`);

--
-- Indices de la tabla `detalle_compra`
--
ALTER TABLE `detalle_compra`
  ADD PRIMARY KEY (`id_detalle_compra`),
  ADD KEY `id_compra` (`id_compra`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `detalle_venta`
--
ALTER TABLE `detalle_venta`
  ADD PRIMARY KEY (`id_detalle_venta`),
  ADD KEY `id_venta` (`id_venta`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `direcciones`
--
ALTER TABLE `direcciones`
  ADD PRIMARY KEY (`id_direccion`),
  ADD KEY `id_actor` (`id_actor`),
  ADD KEY `id_tipo_via` (`id_tipo_via`),
  ADD KEY `id_tipo_zona` (`id_tipo_zona`),
  ADD KEY `id_ubigeo` (`id_ubigeo`);

--
-- Indices de la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD PRIMARY KEY (`id_empleado`),
  ADD KEY `id_actor` (`id_actor`);

--
-- Indices de la tabla `empresa`
--
ALTER TABLE `empresa`
  ADD PRIMARY KEY (`id_empresa`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indices de la tabla `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `kardex`
--
ALTER TABLE `kardex`
  ADD PRIMARY KEY (`id_movimiento`);

--
-- Indices de la tabla `marcas`
--
ALTER TABLE `marcas`
  ADD PRIMARY KEY (`id_marca`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `permisos`
--
ALTER TABLE `permisos`
  ADD PRIMARY KEY (`id_permiso`);

--
-- Indices de la tabla `permisos_roles`
--
ALTER TABLE `permisos_roles`
  ADD PRIMARY KEY (`id_rol_usuario`,`id_permiso`),
  ADD KEY `id_permiso` (`id_permiso`);

--
-- Indices de la tabla `personas_juridicas`
--
ALTER TABLE `personas_juridicas`
  ADD PRIMARY KEY (`id_persona_juridica`),
  ADD KEY `id_actor` (`id_actor`);

--
-- Indices de la tabla `personas_naturales`
--
ALTER TABLE `personas_naturales`
  ADD PRIMARY KEY (`id_persona_natural`),
  ADD KEY `FK_PersonanaturalSexo` (`id_sexo`),
  ADD KEY `FK_PersonanaturalActor` (`id_actor`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`),
  ADD KEY `id_marca` (`id_marca`),
  ADD KEY `id_categoria` (`id_categoria`),
  ADD KEY `id_unidad_medida` (`id_unidad_medida`);

--
-- Indices de la tabla `propietarios`
--
ALTER TABLE `propietarios`
  ADD PRIMARY KEY (`id_propietario`),
  ADD KEY `id_actor` (`id_actor`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id_proveedor`),
  ADD KEY `id_actor` (`id_actor`);

--
-- Indices de la tabla `registros`
--
ALTER TABLE `registros`
  ADD PRIMARY KEY (`id_registro`);

--
-- Indices de la tabla `roles_usuarios`
--
ALTER TABLE `roles_usuarios`
  ADD PRIMARY KEY (`id_rol_usuario`);

--
-- Indices de la tabla `sesiones`
--
ALTER TABLE `sesiones`
  ADD PRIMARY KEY (`id_sesion`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indices de la tabla `sexos`
--
ALTER TABLE `sexos`
  ADD PRIMARY KEY (`id_sexo`);

--
-- Indices de la tabla `telefonos`
--
ALTER TABLE `telefonos`
  ADD PRIMARY KEY (`id_telefono`),
  ADD KEY `id_actor` (`id_actor`);

--
-- Indices de la tabla `tipos_comprobantes`
--
ALTER TABLE `tipos_comprobantes`
  ADD PRIMARY KEY (`id_tipo_comprobante`);

--
-- Indices de la tabla `tipos_documentos`
--
ALTER TABLE `tipos_documentos`
  ADD PRIMARY KEY (`id_tipo_documento`);

--
-- Indices de la tabla `tipos_medios_pagos`
--
ALTER TABLE `tipos_medios_pagos`
  ADD PRIMARY KEY (`id_tipo_medio_pago`);

--
-- Indices de la tabla `tipos_vias`
--
ALTER TABLE `tipos_vias`
  ADD PRIMARY KEY (`id_tipo_via`);

--
-- Indices de la tabla `tipos_zonas`
--
ALTER TABLE `tipos_zonas`
  ADD PRIMARY KEY (`id_tipo_zona`);

--
-- Indices de la tabla `ubigeos`
--
ALTER TABLE `ubigeos`
  ADD PRIMARY KEY (`id_ubigeo`);

--
-- Indices de la tabla `unidades_medidas`
--
ALTER TABLE `unidades_medidas`
  ADD PRIMARY KEY (`id_unidad_medida`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD KEY `FK_UsuarioActor` (`id_actor`),
  ADD KEY `FK_RolusuarioUsuario` (`id_rol_usuario`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `id_tipo_medio_pago` (`id_tipo_medio_pago`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_comprobante` (`id_comprobante`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `actores`
--
ALTER TABLE `actores`
  MODIFY `id_actor` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `compras`
--
ALTER TABLE `compras`
  MODIFY `id_compra` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `comprobantes`
--
ALTER TABLE `comprobantes`
  MODIFY `id_comprobante` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `detalle_compra`
--
ALTER TABLE `detalle_compra`
  MODIFY `id_detalle_compra` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `detalle_venta`
--
ALTER TABLE `detalle_venta`
  MODIFY `id_detalle_venta` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `direcciones`
--
ALTER TABLE `direcciones`
  MODIFY `id_direccion` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `empleados`
--
ALTER TABLE `empleados`
  MODIFY `id_empleado` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `empresa`
--
ALTER TABLE `empresa`
  MODIFY `id_empresa` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `kardex`
--
ALTER TABLE `kardex`
  MODIFY `id_movimiento` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `marcas`
--
ALTER TABLE `marcas`
  MODIFY `id_marca` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `permisos`
--
ALTER TABLE `permisos`
  MODIFY `id_permiso` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT de la tabla `permisos_roles`
--
ALTER TABLE `permisos_roles`
  MODIFY `id_rol_usuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `personas_juridicas`
--
ALTER TABLE `personas_juridicas`
  MODIFY `id_persona_juridica` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `personas_naturales`
--
ALTER TABLE `personas_naturales`
  MODIFY `id_persona_natural` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `propietarios`
--
ALTER TABLE `propietarios`
  MODIFY `id_propietario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id_proveedor` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `registros`
--
ALTER TABLE `registros`
  MODIFY `id_registro` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT de la tabla `roles_usuarios`
--
ALTER TABLE `roles_usuarios`
  MODIFY `id_rol_usuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `sesiones`
--
ALTER TABLE `sesiones`
  MODIFY `id_sesion` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `sexos`
--
ALTER TABLE `sexos`
  MODIFY `id_sexo` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `telefonos`
--
ALTER TABLE `telefonos`
  MODIFY `id_telefono` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `tipos_comprobantes`
--
ALTER TABLE `tipos_comprobantes`
  MODIFY `id_tipo_comprobante` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tipos_documentos`
--
ALTER TABLE `tipos_documentos`
  MODIFY `id_tipo_documento` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `tipos_medios_pagos`
--
ALTER TABLE `tipos_medios_pagos`
  MODIFY `id_tipo_medio_pago` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tipos_vias`
--
ALTER TABLE `tipos_vias`
  MODIFY `id_tipo_via` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `tipos_zonas`
--
ALTER TABLE `tipos_zonas`
  MODIFY `id_tipo_zona` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `ubigeos`
--
ALTER TABLE `ubigeos`
  MODIFY `id_ubigeo` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `unidades_medidas`
--
ALTER TABLE `unidades_medidas`
  MODIFY `id_unidad_medida` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `actores`
--
ALTER TABLE `actores`
  ADD CONSTRAINT `FK_ActorTipodocumento` FOREIGN KEY (`id_tipo_documento`) REFERENCES `tipos_documentos` (`id_tipo_documento`);

--
-- Filtros para la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD CONSTRAINT `clientes_ibfk_1` FOREIGN KEY (`id_actor`) REFERENCES `actores` (`id_actor`);

--
-- Filtros para la tabla `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `compras_ibfk_1` FOREIGN KEY (`id_tipo_medio_pago`) REFERENCES `tipos_medios_pagos` (`id_tipo_medio_pago`),
  ADD CONSTRAINT `compras_ibfk_2` FOREIGN KEY (`id_proveedor`) REFERENCES `proveedores` (`id_proveedor`),
  ADD CONSTRAINT `compras_ibfk_3` FOREIGN KEY (`id_comprobante`) REFERENCES `comprobantes` (`id_comprobante`);

--
-- Filtros para la tabla `comprobantes`
--
ALTER TABLE `comprobantes`
  ADD CONSTRAINT `comprobantes_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`),
  ADD CONSTRAINT `comprobantes_ibfk_2` FOREIGN KEY (`id_tipo_comprobante`) REFERENCES `tipos_comprobantes` (`id_tipo_comprobante`);

--
-- Filtros para la tabla `detalle_compra`
--
ALTER TABLE `detalle_compra`
  ADD CONSTRAINT `detalle_compra_ibfk_1` FOREIGN KEY (`id_compra`) REFERENCES `compras` (`id_compra`),
  ADD CONSTRAINT `detalle_compra_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`);

--
-- Filtros para la tabla `detalle_venta`
--
ALTER TABLE `detalle_venta`
  ADD CONSTRAINT `detalle_venta_ibfk_1` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`),
  ADD CONSTRAINT `detalle_venta_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`);

--
-- Filtros para la tabla `direcciones`
--
ALTER TABLE `direcciones`
  ADD CONSTRAINT `direcciones_ibfk_1` FOREIGN KEY (`id_actor`) REFERENCES `actores` (`id_actor`),
  ADD CONSTRAINT `direcciones_ibfk_2` FOREIGN KEY (`id_tipo_via`) REFERENCES `tipos_vias` (`id_tipo_via`),
  ADD CONSTRAINT `direcciones_ibfk_3` FOREIGN KEY (`id_tipo_zona`) REFERENCES `tipos_zonas` (`id_tipo_zona`),
  ADD CONSTRAINT `direcciones_ibfk_4` FOREIGN KEY (`id_ubigeo`) REFERENCES `ubigeos` (`id_ubigeo`);

--
-- Filtros para la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD CONSTRAINT `empleados_ibfk_1` FOREIGN KEY (`id_actor`) REFERENCES `actores` (`id_actor`);

--
-- Filtros para la tabla `permisos_roles`
--
ALTER TABLE `permisos_roles`
  ADD CONSTRAINT `permisos_roles_ibfk_1` FOREIGN KEY (`id_rol_usuario`) REFERENCES `roles_usuarios` (`id_rol_usuario`),
  ADD CONSTRAINT `permisos_roles_ibfk_2` FOREIGN KEY (`id_permiso`) REFERENCES `permisos` (`id_permiso`);

--
-- Filtros para la tabla `personas_juridicas`
--
ALTER TABLE `personas_juridicas`
  ADD CONSTRAINT `personas_juridicas_ibfk_1` FOREIGN KEY (`id_actor`) REFERENCES `actores` (`id_actor`);

--
-- Filtros para la tabla `personas_naturales`
--
ALTER TABLE `personas_naturales`
  ADD CONSTRAINT `FK_PersonanaturalActor` FOREIGN KEY (`id_actor`) REFERENCES `actores` (`id_actor`),
  ADD CONSTRAINT `FK_PersonanaturalSexo` FOREIGN KEY (`id_sexo`) REFERENCES `sexos` (`id_sexo`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`id_marca`) REFERENCES `marcas` (`id_marca`),
  ADD CONSTRAINT `productos_ibfk_2` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`),
  ADD CONSTRAINT `productos_ibfk_3` FOREIGN KEY (`id_unidad_medida`) REFERENCES `unidades_medidas` (`id_unidad_medida`);

--
-- Filtros para la tabla `propietarios`
--
ALTER TABLE `propietarios`
  ADD CONSTRAINT `propietarios_ibfk_1` FOREIGN KEY (`id_actor`) REFERENCES `actores` (`id_actor`);

--
-- Filtros para la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD CONSTRAINT `proveedores_ibfk_1` FOREIGN KEY (`id_actor`) REFERENCES `actores` (`id_actor`);

--
-- Filtros para la tabla `sesiones`
--
ALTER TABLE `sesiones`
  ADD CONSTRAINT `sesiones_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `telefonos`
--
ALTER TABLE `telefonos`
  ADD CONSTRAINT `telefonos_ibfk_1` FOREIGN KEY (`id_actor`) REFERENCES `actores` (`id_actor`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `FK_RolusuarioUsuario` FOREIGN KEY (`id_rol_usuario`) REFERENCES `roles_usuarios` (`id_rol_usuario`),
  ADD CONSTRAINT `FK_UsuarioActor` FOREIGN KEY (`id_actor`) REFERENCES `actores` (`id_actor`);

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`id_tipo_medio_pago`) REFERENCES `tipos_medios_pagos` (`id_tipo_medio_pago`),
  ADD CONSTRAINT `ventas_ibfk_2` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`),
  ADD CONSTRAINT `ventas_ibfk_3` FOREIGN KEY (`id_comprobante`) REFERENCES `comprobantes` (`id_comprobante`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
