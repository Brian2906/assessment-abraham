# Tarea 2 - Python - Informe de Entidades
# Este programa lee un archivo CSV con entidades y genera un informe en JSON
# Cuenta cuántas hay en total, cuántas están activas, inactivas y cuáles no tienen descripción

import csv  # Para leer el archivo CSV
import json  # Para guardar el informe en formato JSON
import os  # Para verificar si el archivo existe

# Ruta de archivos
# Se asume que los archivos están en la misma carpeta que este script
CSV_PATH = "entidades.csv"  # Archivo de entrada con los datos
JSON_PATH = "informe.json"  # Archivo de salida donde se guarda el informe

# Columnas que debe tener el CSV
# Si falta alguna, el programa muestra error y se detiene
COLUMNAS_REQUERIDAS = ["id", "nombre", "descripcion", "estado", "fecha_creacion"]

def main():
    # Función principal donde se hace todo el proceso

    # 1. Validar que el archivo exista
    # Si no existe el CSV no podemos continuar
    if not os.path.exists(CSV_PATH):
        print(f"Error: No se encontro el archivo {CSV_PATH}")
        return

    # Variables para contar los resultados, empiezan en 0
    total = 0  # Total de entidades
    activas = 0  # Cuántas tienen estado activo
    inactivas = 0  # Cuántas tienen estado inactivo
    sin_descripcion = []  # Lista para guardar las que no tienen descripción

    # 2. Leer CSV
    # Se abre el archivo en modo lectura, con utf-8 para que acepte acentos
    with open(CSV_PATH, newline='', encoding='utf-8') as archivo:
        lector = csv.DictReader(archivo)  # Lee el CSV usando la primera fila como encabezados

        # 3. Validar columnas
        # Si el archivo está vacío, no hay nada que procesar
        if lector.fieldnames is None:
            print("Error: El CSV esta vacio")
            return

        # Revisa que existan todas las columnas requeridas
        for col in COLUMNAS_REQUERIDAS:
            if col not in lector.fieldnames:
                print(f"Error: Falta la columna requerida: {col}")
                return

        # 4. Recorrer filas
        # Por cada fila del CSV se hace el conteo
        for fila in lector:
            total += 1  # Cada fila es una entidad, se suma 1 al total

            # Se limpia el estado: se quitan espacios y se pasa a minúsculas para comparar bien
            estado = fila["estado"].strip().lower()
            if estado == "activo":
                activas += 1
            elif estado == "inactivo":
                inactivas += 1

            # Se limpia la descripción, si viene vacía o None se deja como texto vacío
            descripcion = fila["descripcion"].strip() if fila["descripcion"] else ""
            # Si no tiene descripción, se guarda su id y nombre en la lista
            if descripcion == "":
                sin_descripcion.append({
                    "id": fila["id"],
                    "nombre": fila["nombre"]
                })

    # 5. Armar informe
    # Se crea un diccionario con los resultados finales
    informe = {
        "total": total,
        "activas": activas,
        "inactivas": inactivas,
        "sin_descripcion": sin_descripcion
    }

    # 6. Guardar JSON
    # Se guarda el informe en informe.json con indent=2 para que se vea ordenado
    with open(JSON_PATH, "w", encoding="utf-8") as salida:
        json.dump(informe, salida, indent=2, ensure_ascii=False)

    # Se muestra el informe también en pantalla
    print("Informe generado correctamente:")
    print(json.dumps(informe, indent=2, ensure_ascii=False))

# Esto hace que main() solo se ejecute si corres este archivo directamente
if __name__ == "__main__":
    main()
