USE SisBecasP;

-- Insertar tipos de beca iniciales
INSERT INTO tipos_beca (nombre, monto_mensual, cupo_anual, activo)
VALUES 
('Beca Excelencia Académica', 250.00, 50, 1),
('Beca por Vulnerabilidad', 150.00, 100, 1),
('Beca Deportiva', 200.00, 30, 1),
('Beca de Transporte', 80.00, 200, 1),
('Beca de Alimentación', 120.00, 150, 1);

SELECT * FROM tipos_beca;
SELECT * FROM aspirantes;