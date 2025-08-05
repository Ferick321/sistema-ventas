<?php
require_once 'config.php';

// Función para obtener todos los roles
function obtenerRoles() {
    global $conn;
    try {
        $stmt = $conn->prepare("SELECT * FROM roles ORDER BY nombre_rol");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Registrar error en un archivo de log en producción
        error_log("Error al obtener roles: " . $e->getMessage());
        return [];
    }
}

// Función para obtener productos
function obtenerProductos($categoria = null) {
    global $conn;
    $sql = "SELECT p.*, c.nombre_categoria FROM productos p JOIN categorias c ON p.id_categoria = c.id_categoria";
    if ($categoria) {
        $sql .= " WHERE p.id_categoria = :categoria";
    }
    $stmt = $conn->prepare($sql);
    if ($categoria) {
        $stmt->bindParam(':categoria', $categoria, PDO::PARAM_INT);
    }
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Función para obtener categorías
function obtenerCategorias() {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM categorias");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Función para obtener clientes
function obtenerClientes() {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM clientes ORDER BY nombre");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Función para registrar un cliente
function registrarCliente($datos) {
    global $conn;
    try {
        $stmt = $conn->prepare("INSERT INTO clientes (nombre, cedula, direccion, email, telefono) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $datos['nombre'],
            $datos['cedula'],
            $datos['direccion'],
            $datos['email'],
            $datos['telefono']
        ]);
        return $conn->lastInsertId();
    } catch (PDOException $e) {
        if ($e->getCode() == '23000') {
            return false; // Cédula duplicada
        }
        throw $e;
    }
}

// Función para registrar una venta
function registrarVenta($id_empleado, $id_cliente, $productos) {
    global $conn;
    $conn->beginTransaction();
    
    try {
        // Calcular total
        $total = 0;
        foreach ($productos as $producto) {
            $total += $producto['precio'] * $producto['cantidad'];
        }
        
        // Insertar venta
        $stmt = $conn->prepare("INSERT INTO ventas (id_empleado, id_cliente, total) VALUES (?, ?, ?)");
        $stmt->execute([$id_empleado, $id_cliente, $total]);
        $id_venta = $conn->lastInsertId();
        
        // Insertar detalles de venta
        foreach ($productos as $producto) {
            $stmt = $conn->prepare("INSERT INTO detalle_venta (id_venta, id_producto, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
            $stmt->execute([$id_venta, $producto['id_producto'], $producto['cantidad'], $producto['precio']]);
            
            // Actualizar stock
            $stmt = $conn->prepare("UPDATE productos SET stock = stock - ? WHERE id_producto = ?");
            $stmt->execute([$producto['cantidad'], $producto['id_producto']]);
        }
        
        $conn->commit();
        return $id_venta;
    } catch (Exception $e) {
        $conn->rollBack();
        throw $e;
    }
}

// Función para generar enlace de WhatsApp
function generarEnlaceWhatsApp($telefono, $mensaje) {
    $telefono = preg_replace('/[^0-9]/', '', $telefono);
    if (substr($telefono, 0, 1) === '0') {
        $telefono = '+593' . substr($telefono, 1);
    }
    $mensaje = urlencode($mensaje);
    return "https://wa.me/$telefono?text=$mensaje";
}
?>