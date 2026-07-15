CREATE DATABASE SisBecasP;
USE SisBecasP;

-- Tabla de tipos de beca
CREATE TABLE tipos_beca (
    id_tipo INT IDENTITY(1,1) PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL,
    monto_mensual DECIMAL(8,2),
    cupo_anual INT,
    activo BIT DEFAULT 1
);

-- Tabla de aspirantes
CREATE TABLE aspirantes (
    id_aspirante INT IDENTITY(1,1) PRIMARY KEY,
    dui VARCHAR(10) UNIQUE NOT NULL,
    nombres VARCHAR(60) NOT NULL,
    apellidos VARCHAR(60) NOT NULL,
    fecha_nacimiento DATE,
    sexo CHAR(1),
    telefono VARCHAR(9),
    correo VARCHAR(80),
    institucion_estudio VARCHAR(100),
    promedio DECIMAL(4,2),
    ingreso_familiar DECIMAL(8,2),
    id_tipo INT,
    fecha_registro DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (id_tipo) REFERENCES tipos_beca(id_tipo)
);

