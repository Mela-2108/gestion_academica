CREATE DATABASE IF NOT EXISTS gestion_academica
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE gestion_academica;

CREATE TABLE IF NOT EXISTS alumno (
    id_alumno INT PRIMARY KEY AUTO_INCREMENT,
    cedula VARCHAR(10) NOT NULL UNIQUE,
    nombres VARCHAR(60) NOT NULL,
    apellidos VARCHAR(60) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    telefono VARCHAR(15) NULL,
    fecha_nacimiento DATE NULL,
    direccion VARCHAR(150) NULL,
    estado ENUM('Activo', 'Inactivo') NOT NULL DEFAULT 'Activo',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS titulacion (
    id_titulacion INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(120) NOT NULL UNIQUE,
    nivel_academico ENUM('Tecnología', 'Ingeniería', 'Licenciatura', 'Maestría') NOT NULL,
    duracion_semestres TINYINT UNSIGNED NOT NULL,
    modalidad ENUM('Presencial', 'Virtual', 'Híbrida') NOT NULL,
    descripcion TEXT NULL,
    estado ENUM('Activa', 'Inactiva') NOT NULL DEFAULT 'Activa'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS asignatura (
    id_asignatura INT PRIMARY KEY AUTO_INCREMENT,
    id_titulacion INT NOT NULL,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    nombre VARCHAR(100) NOT NULL,
    creditos TINYINT UNSIGNED NOT NULL,
    semestre TINYINT UNSIGNED NOT NULL,
    horas_semanales TINYINT UNSIGNED NOT NULL,
    descripcion TEXT NULL,
    estado ENUM('Activa', 'Inactiva') NOT NULL DEFAULT 'Activa',
    CONSTRAINT fk_asignatura_titulacion
        FOREIGN KEY (id_titulacion)
        REFERENCES titulacion(id_titulacion)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS convocatoria (
    id_convocatoria INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    periodo_academico VARCHAR(20) NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    tipo ENUM('Ordinaria', 'Extraordinaria', 'Especial') NOT NULL,
    estado ENUM('Planificada', 'Abierta', 'Cerrada') NOT NULL DEFAULT 'Planificada',
    descripcion TEXT NULL,
    CONSTRAINT uk_convocatoria_periodo_tipo
        UNIQUE (periodo_academico, tipo)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS matricula (
    id_matricula INT PRIMARY KEY AUTO_INCREMENT,
    id_alumno INT NOT NULL,
    id_asignatura INT NOT NULL,
    id_convocatoria INT NOT NULL,
    fecha_matricula DATE NOT NULL,
    nota_final DECIMAL(5,2) NULL,
    estado ENUM('Matriculado', 'Aprobado', 'Reprobado', 'Retirado') NOT NULL DEFAULT 'Matriculado',
    observacion VARCHAR(200) NULL,
    CONSTRAINT uk_matricula_alumno_asignatura_convocatoria
        UNIQUE (id_alumno, id_asignatura, id_convocatoria),
    CONSTRAINT fk_matricula_alumno
        FOREIGN KEY (id_alumno)
        REFERENCES alumno(id_alumno)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_matricula_asignatura
        FOREIGN KEY (id_asignatura)
        REFERENCES asignatura(id_asignatura)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_matricula_convocatoria
        FOREIGN KEY (id_convocatoria)
        REFERENCES convocatoria(id_convocatoria)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;
