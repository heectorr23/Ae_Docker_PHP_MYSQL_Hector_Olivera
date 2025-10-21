<?php
    try {
        //mysqli_report(MYSQLI_REPORT_ALL);
        $mysqli = new mysqli('mysql', 'root', 'super-secret-password');
        $database_name = "ej_login";
        $mysqli->execute_query('CREATE DATABASE ' . $database_name);
        $mysqli->close();

        $mysqli = new mysqli('mysql', 'root', 'super-secret-password', $database_name);
        $sql_crear_tabla = "CREATE TABLE usuarios (
            id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            nombre VARCHAR(30) NOT NULL,
            apellidos VARCHAR(30) NOT NULL,
            user VARCHAR(50),
            pass VARCHAR(50),
            reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CONSTRAINT user_unico UNIQUE (user)
        )";
        $mysqli->execute_query($sql_crear_tabla);
        $mysqli->close();
    } catch (mysqli_sql_exception $e) {
        echo $e->getMessage();
        exit;
    }
?>