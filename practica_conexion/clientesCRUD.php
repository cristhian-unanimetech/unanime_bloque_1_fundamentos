<?php
include 'database.php';

function getClientes($conn) {
    $sql = "SELECT * FROM clientes";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function insertCliente($conn, $nombre, $ciudad, $edad) {
    $stmt = $conn->prepare("INSERT INTO clientes (nombre, ciudad, edad) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $nombre, $ciudad, $edad);

    if ($stmt->execute()) {
        return "Creado correctamente";
    } else {
        return "Error: " . $stmt->error;
    }
}

function deleteCliente($conn, $id) {
    $stmt = $conn->prepare("DELETE FROM clientes WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        return "Eliminado correctamente";
    } else {
        return "Error: " . $stmt->error;
    }
}