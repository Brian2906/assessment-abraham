"""
Tarea 5: Top 3 descripciones mas largas
Devuelve las 3 entidades con las descripciones mas largas,
ordenadas de mayor a menor.
"""

def top_3_descripciones_mas_largas(entidades):
    """
    Recibe una lista de diccionarios con al menos 'nombre' y 'descripcion'.
    Devuelve una lista con maximo 3 entidades, ordenadas por largo de descripcion.

    Maneja:
    - Lista vacia -> devuelve []
    - Lista con menos de 3 -> devuelve las que haya
    - Descripcion None o faltante -> se cuenta como 0
    """
    if not entidades:
        return []

    ordenadas = sorted(
        entidades,
        key=lambda e: len(e.get("descripcion") or ""),
        reverse=True
    )
    return ordenadas[:3]

# --- Casos de prueba ---
if __name__ == "__main__":
    datos = [
        {"id": 1, "nombre": "A", "descripcion": "Corta"},
        {"id": 2, "nombre": "B", "descripcion": "Esta es una descripcion mucho mas larga que las demas"},
        {"id": 3, "nombre": "C", "descripcion": "Mediana descripcion"},
        {"id": 4, "nombre": "D", "descripcion": "X"},
    ]
    print("Caso 1:", [e["nombre"] for e in top_3_descripciones_mas_largas(datos)])
    print("Caso 2:", top_3_descripciones_mas_largas([]))
    print("Caso 3:", [e["nombre"] for e in top_3_descripciones_mas_largas(datos[:2])])
    print("Caso 4:", top_3_descripciones_mas_largas([{"nombre": "E", "descripcion": None}]))
