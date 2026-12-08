
import os
import csv
from datetime import datetime
from selenium import webdriver
from selenium.webdriver.chrome.options import Options


CARPETA = r"D:\PTECNOMAYOR"

EVIDENCIAS = os.path.join(
    CARPETA,
    "evidencias_compatibilidad"
)

os.makedirs(EVIDENCIAS, exist_ok=True)


proyecto = "TecnoMayor"
tipo_prueba = "Prueba no funcional - Compatibilidad responsiva"
fecha = datetime.now().strftime("%d/%m/%Y")


dispositivos = [
    ("Computadora", 1366, 768),
    ("Tableta", 768, 1024),
    ("Celular", 390, 844)
]


paginas = [
    "Portada.html",
    "formulario.html",
    "Catalogo.html"
]


opciones = Options()
driver = webdriver.Chrome(options=opciones)


resultados = []

try:
    for nombre_pagina in paginas:

        ruta_pagina = os.path.join(
            CARPETA,
            nombre_pagina
        )

        if not os.path.exists(ruta_pagina):
            print("No se encontró:", nombre_pagina)
            continue

        for dispositivo, ancho, alto in dispositivos:

            
            driver.execute_cdp_cmd(
                "Emulation.setDeviceMetricsOverride",
                {
                    "width": ancho,
                    "height": alto,
                    "deviceScaleFactor": 1,
                    "mobile": False
                }
            )

            
            driver.get(
                "file:///" +
                ruta_pagina.replace("\\", "/")
            )

           
            datos = driver.execute_script("""
                return {
                    ventana: document.documentElement.clientWidth,
                    contenido: document.documentElement.scrollWidth
                };
            """)

            ancho_ventana = datos["ventana"]
            ancho_contenido = datos["contenido"]

            
            if ancho_contenido > ancho_ventana:
                desbordamiento = "Sí"
                resultado = "Requiere corrección"
            else:
                desbordamiento = "No"
                resultado = "Correcto"

            
            nombre_archivo = (
                os.path.splitext(nombre_pagina)[0]
                + "_"
                + dispositivo
                + ".png"
            )

            ruta_captura = os.path.join(
                EVIDENCIAS,
                nombre_archivo
            )

            
            driver.save_screenshot(ruta_captura)

            
            resultados.append([
                proyecto,
                tipo_prueba,
                fecha,
                nombre_pagina,
                dispositivo,
                f"{ancho} x {alto}",
                ancho_ventana,
                ancho_contenido,
                desbordamiento,
                resultado
            ])

            print(
                nombre_pagina,
                "|",
                dispositivo,
                "|",
                resultado
            )

finally:
    driver.quit()


archivo_csv = os.path.join(
    EVIDENCIAS,
    "resultados_compatibilidad.csv"
)

with open(
    archivo_csv,
    "w",
    newline="",
    encoding="utf-8-sig"
) as archivo:

    escritor = csv.writer(archivo)

    escritor.writerow([
        "Proyecto",
        "Tipo de prueba",
        "Fecha",
        "Página",
        "Dispositivo",
        "Resolución",
        "Ancho de ventana",
        "Ancho del contenido",
        "Desbordamiento horizontal",
        "Resultado"
    ])

    escritor.writerows(resultados)

print()

print("PRUEBA TERMINADA")

print("Resultados:", archivo_csv)
print("Evidencias:", EVIDENCIAS)
print("Total de pruebas:", len(resultados))
