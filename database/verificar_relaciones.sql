USE mi_clinica;

-- Pacientes sin diagnóstico válido
SELECT p.id_pac, p.nombre, p.apellido, p.id_diagno
FROM paciente p
LEFT JOIN diagnostico d
ON p.id_diagno = d.id_diagno
WHERE d.id_diagno IS NULL;

-- Consultas sin paciente válido
SELECT c.id_consulta, c.id_pac
FROM consulta c
LEFT JOIN paciente p
ON c.id_pac = p.id_pac
WHERE p.id_pac IS NULL;