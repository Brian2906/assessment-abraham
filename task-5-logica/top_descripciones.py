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
    # Si la lista viene vacia o es None, no hay nada que ordenar, regresa lista vacia
    if not entidades:
        return []

    # Ordena las entidades por el largo de su descripcion, de mayor a menor
    # e.get("descripcion") or "" -> si es None o no existe, lo cuenta como texto vacio (0)
    # len(...) -> mide cuantas letras tiene la descripcion
    # reverse=True -> para que quede de mayor a menor, no de menor a mayor
    ordenadas = sorted(
        entidades,
        key=lambda e: len(e.get("descripcion") or ""),
        reverse=True
    )
    # Regresa solo las primeras 3, si hay menos de 3 regresa las que haya
    return ordenadas[:3]

# --- Casos de prueba ---
# Esto solo se ejecuta si corres este archivo directo, no si lo importas de otro lado
if __name__ == "__main__":
    # Datos de ejemplo para probar la funcion
    datos = [
        {"id": 1, "nombre": "A", "descripcion": "Corta"},
        {"id": 2, "nombre": "B", "descripcion": "Esta es una descripcion mucho mas larga que las demas"},
        {"id": 3, "nombre": "C", "descripcion": "Mediana descripcion"},
        {"id": 4, "nombre": "D", "descripcion": "X"},
    ]
    # Caso 1: normal, debe dar B, C, A porque son las 3 mas largas en ese orden
    print("Caso 1:", [e["nombre"] for e in top_3_descripciones_mas_largas(datos)])
    # Caso 2: lista vacia, debe dar []
    print("Caso 2:", top_3_descripciones_mas_largas([]))
    # Caso 3: solo hay 2 entidades, debe dar las 2 que hay, no fallar
    print("Caso 3:", [e["nombre"] for e in top_3_descripciones_mas_largas(datos[:2])])
    # Caso 4: descripcion en None, debe contarlo como 0 y no fallar
    print("Caso 4:", top_3_descripciones_mas_largas([{"nombre": "E", "descripcion": None}]))
