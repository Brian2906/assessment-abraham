-- Tarea 5 SQL: Top 3 descripciones mas largas
-- Devuelve las 3 entidades con las descripciones mas largas, de mayor a menor

SELECT
    id,
    nombre,
    descripcion,
    -- LENGTH mide cuantos caracteres tiene la descripcion
    -- COALESCE es por si viene NULL, lo cuenta como 0 para que no falle
    LENGTH(COALESCE(descripcion, '')) AS largo_descripcion
FROM productos
-- Ordena de mayor a menor por el largo de la descripcion
ORDER BY largo_descripcion DESC
-- Solo trae las primeras 3
LIMIT 3;
