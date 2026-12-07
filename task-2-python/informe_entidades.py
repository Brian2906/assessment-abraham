import csv
import json
import os

# Ruta de archivos
CSV_PATH = "entidades.csv"
JSON_PATH = "informe.json"

# Columnas que debe tener el CSV
COLUMNAS_REQUERIDAS = ["id", "nombre", "descripcion", "estado", "fecha_creacion"]

def main():
    # 1. Validar que el archivo exista
    if not os.path.exists(CSV_PATH):
        print(f"Error: No se encontro el archivo {CSV_PATH}")
        return

    total = 0
    activas = 0
    inactivas = 0
    sin_descripcion = []

    # 2. Leer CSV
    with open(CSV_PATH, newline='', encoding='utf-8') as archivo:
        lector = csv.DictReader(archivo)

        # 3. Validar columnas
        if lector.fieldnames is None:
            print("Error: El CSV esta vacio")
            return

        for col in COLUMNAS_REQUERIDAS:
            if col not in lector.fieldnames:
                print(f"Error: Falta la columna requerida: {col}")
                return

        # 4. Recorrer filas
        for fila in lector:
            total += 1

            estado = fila["estado"].strip().lower()
            if estado == "activo":
                activas += 1
            elif estado == "inactivo":
                inactivas += 1

            descripcion = fila["descripcion"].strip() if fila["descripcion"] else ""
            if descripcion == "":
                sin_descripcion.append({
                    "id": fila["id"],
                    "nombre": fila["nombre"]
                })

    # 5. Armar informe
    informe = {
        "total": total,
        "activas": activas,
        "inactivas": inactivas,
        "sin_descripcion": sin_descripcion
    }

    # 6. Guardar JSON
    with open(JSON_PATH, "w", encoding="utf-8") as salida:
        json.dump(informe, salida, indent=2, ensure_ascii=False)

    print("Informe generado correctamente:")
    print(json.dumps(informe, indent=2, ensure_ascii=False))

if __name__ == "__main__":
    main()
