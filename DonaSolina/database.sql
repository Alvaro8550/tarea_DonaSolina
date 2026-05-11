CREATE DATABASE dona_solina;
USE dona_solina;

CREATE TABLE usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre_usuario VARCHAR(50),
    correo VARCHAR(100),
    contrasena VARCHAR(100),
    rol VARCHAR(30),
    estado VARCHAR(20)
);

INSERT INTO usuario(nombre_usuario,correo,contrasena,rol,estado)
VALUES('admin','admin@gmail.com','123456','Administrador','Activo');
