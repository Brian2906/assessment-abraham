-- Tarea 5 SQL: Top 3 descripciones mas largas
-- Devuelve las 3 entidades con las descripciones mas largas, de mayor a menor

SELECT
    id,
    nombre,
    descripcion,
    LENGTH(COALESCE(descripcion, '')) AS largo_descripcion
FROM productos
ORDER BY largo_descripcion DESC
LIMIT 3;
