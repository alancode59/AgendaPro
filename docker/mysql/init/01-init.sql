SET NAMES utf8mb4;

DROP TABLE IF EXISTS mensajes;

CREATE TABLE mensajes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(100) NOT NULL,
  contenido TEXT NOT NULL
) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

INSERT INTO mensajes (titulo, contenido)
VALUES ('Hola desde MySQL', 'Este dato salió de la base de datos y llegó al frontend a través del backend.');

CREATE TABLE IF NOT EXISTS usuarios (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  rol VARCHAR(20) NOT NULL DEFAULT 'medico',
  activo TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuarios_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS pacientes (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  curp CHAR(18) NOT NULL,
  nombre VARCHAR(100) NOT NULL,
  apellido_paterno VARCHAR(100) NOT NULL,
  apellido_materno VARCHAR(100) NULL,
  fecha_nacimiento DATE NOT NULL,
  sexo CHAR(1) NOT NULL,
  telefono VARCHAR(20) NULL,
  email VARCHAR(150) NULL,
  domicilio VARCHAR(255) NULL,
  contacto_emergencia VARCHAR(150) NULL,
  telefono_emergencia VARCHAR(20) NULL,
  alergias TEXT NULL,
  antecedentes TEXT NULL,
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  deleted_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_pacientes_curp (curp),
  KEY idx_pacientes_nombre (apellido_paterno, nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS citas (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  paciente_id INT UNSIGNED NOT NULL,
  usuario_id INT UNSIGNED NULL,
  fecha_inicio DATETIME NOT NULL,
  fecha_fin DATETIME NOT NULL,
  motivo VARCHAR(255) NOT NULL,
  tipo VARCHAR(20) NOT NULL DEFAULT 'primera_vez',
  estado VARCHAR(20) NOT NULL DEFAULT 'programada',
  notas TEXT NULL,
  consulta_origen_id INT UNSIGNED NULL,
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  PRIMARY KEY (id),
  KEY idx_citas_fechas (fecha_inicio, fecha_fin),
  KEY idx_citas_paciente (paciente_id),
  KEY idx_citas_estado (estado),
  KEY idx_citas_consulta_origen (consulta_origen_id),
  CONSTRAINT fk_citas_paciente FOREIGN KEY (paciente_id) REFERENCES pacientes (id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_citas_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS consultas (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  cita_id INT UNSIGNED NOT NULL,
  paciente_id INT UNSIGNED NOT NULL,
  usuario_id INT UNSIGNED NULL,
  peso DECIMAL(5,2) NULL,
  talla DECIMAL(4,2) NULL,
  presion_arterial VARCHAR(10) NULL,
  frecuencia_cardiaca SMALLINT UNSIGNED NULL,
  temperatura DECIMAL(4,1) NULL,
  motivo_consulta TEXT NOT NULL,
  exploracion TEXT NULL,
  diagnostico TEXT NOT NULL,
  tratamiento TEXT NULL,
  indicaciones TEXT NULL,
  requiere_seguimiento TINYINT(1) NOT NULL DEFAULT 0,
  fecha_seguimiento DATE NULL,
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_consultas_cita (cita_id),
  KEY idx_consultas_paciente (paciente_id, created_at),
  KEY idx_consultas_seguimiento (requiere_seguimiento, fecha_seguimiento),
  CONSTRAINT fk_consultas_cita FOREIGN KEY (cita_id) REFERENCES citas (id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_consultas_paciente FOREIGN KEY (paciente_id) REFERENCES pacientes (id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_consultas_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO usuarios (nombre, email, password_hash, rol, activo, created_at, updated_at)
VALUES ('Administrador', 'admin@agenda.local', '$2y$10$SZRPvxB0GzjbU0MrYJaZM..b2Sa0kimEBFlxsIw9TeG/C4VtizJH.', 'admin', 1, NOW(), NOW());