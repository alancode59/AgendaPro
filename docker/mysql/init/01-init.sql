SET NAMES utf8mb4;

DROP TABLE IF EXISTS mensajes;

CREATE TABLE mensajes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(100) NOT NULL,
  contenido TEXT NOT NULL
) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

INSERT INTO mensajes (titulo, contenido)
VALUES ('Hola desde MySQL', 'Este dato salió de la base de datos y llegó al frontend a través del backend.');