
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
from selenium.common.exceptions import (
    TimeoutException,
    NoAlertPresentException
)
from datetime import datetime
from pathlib import Path

# =========================================
# DATOS DEL ADMINISTRADOR
# =========================================

NOMBRE = "Jose Daniel Flores Sánchez"
CORREO = "joseDaniel@gamil.com"
CONTRASENA = "123456"

# =========================================
# DIRECCIONES
# =========================================

CARPETA = "http://localhost/PTECNOMAYOR/"

PAGINAS_LOGIN = [
    CARPETA + "Inicio%20de%20sesion.html",
    CARPETA + "Inicio%20de%20Sesi%C3%B3n.html"
]

# =========================================
# CARPETA PARA LAS CAPTURAS
# =========================================

CARPETA_CAPTURAS = (
    Path(__file__).resolve().parent / "capturas_crud"
)

CARPETA_CAPTURAS.mkdir(
    parents=True,
    exist_ok=True
)

driver = None
resultados = []

# =========================================
# FUNCION PARA TOMAR CAPTURAS
# =========================================

def tomar_captura(nombre_archivo):

    ruta = CARPETA_CAPTURAS / nombre_archivo

    driver.save_screenshot(str(ruta))

    print("Captura guardada:", ruta.name)


# =========================================
# FUNCION PARA ESPERAR MENSAJES
# =========================================

def esperar_mensaje(elemento, mensajes_temporales):

    return espera.until(
        lambda d: (
            texto
            if (texto := d.find_element(
                By.ID, elemento
            ).text.strip())
            and texto not in mensajes_temporales
            else False
        )
    )


try:

    print("======================================")
    print("       TECNOMAYOR - PRUEBA CRUD")
    print("======================================")

    # =====================================
    # 1. ABRIR EDGE
    # =====================================

    print("\nAbriendo Microsoft Edge...")

    driver = webdriver.Edge()
    driver.maximize_window()

    espera = WebDriverWait(driver, 20)

    # =====================================
    # 2. ABRIR INICIO DE SESION
    # =====================================

    print("\nAbriendo inicio de sesion...")

    formulario_login = None

    for direccion in PAGINAS_LOGIN:

        driver.get(direccion)

        try:
            formulario_login = WebDriverWait(
                driver, 5
            ).until(
                EC.presence_of_element_located(
                    (By.ID, "formulario-login")
                )
            )

            break

        except TimeoutException:
            continue

    if formulario_login is None:
        raise Exception(
            "No se encontro el formulario de inicio de sesion."
        )

    # =====================================
    # 3. INGRESAR DATOS AUTOMATICAMENTE
    # =====================================

    print("\nIngresando datos del administrador...")

    campo_nombre = formulario_login.find_element(
        By.NAME, "nombre"
    )

    campo_correo = formulario_login.find_element(
        By.NAME, "correo"
    )

    campo_password = formulario_login.find_element(
        By.NAME, "password"
    )

    campo_nombre.send_keys(NOMBRE)
    campo_correo.send_keys(CORREO)
    campo_password.send_keys(CONTRASENA)

    print("Datos ingresados correctamente.")

    # TOMAR CAPTURA DEL INICIO DE SESION

    tomar_captura("01_inicio_sesion.png")

    # =====================================
    # 4. ENVIAR INICIO DE SESION
    # =====================================

    print("\nVerificando credenciales...")

    formulario_login.submit()

    def comprobar_login(d):

        try:
            alerta = d.switch_to.alert
            return ("alerta", alerta.text)

        except NoAlertPresentException:
            pass

        url = d.current_url.lower()

        if "construccion.html" in url:
            return ("administrador", url)

        if "formulario.html" in url:
            return ("usuario", url)

        return False

    estado, informacion = espera.until(comprobar_login)

    if estado == "alerta":

        driver.switch_to.alert.accept()

        raise Exception(
            "Inicio de sesion rechazado: " + informacion
        )

    if estado != "administrador":

        raise Exception(
            "La cuenta no tiene permisos de administrador."
        )

    print("Inicio de sesion exitoso.")
    print("Direccion:", driver.current_url)

    # =====================================
    # 5. ENTRAR A CONSTRUCCION
    # =====================================

    print("\nEntrando al apartado de construccion...")

    espera.until(
        EC.presence_of_element_located(
            (By.ID, "btnCreate")
        )
    )

    espera.until(
        EC.presence_of_element_located(
            (By.ID, "btnEliminar")
        )
    )

    print("Interfaz CRUD encontrada correctamente.")

    # =====================================
    # 6. CREATE - REGISTRAR PRODUCTO
    # =====================================

    print("\n======================================")
    print("PRUEBA 1: CREATE")
    print("======================================")

    driver.find_element(
        By.ID, "btnCreate"
    ).click()

    espera.until(
        EC.visibility_of_element_located(
            (By.ID, "producto")
        )
    )

    nombre_producto = (
        "Prueba Selenium "
        + datetime.now().strftime("%H%M%S")
    )

    driver.find_element(
        By.ID, "producto"
    ).send_keys(nombre_producto)

    driver.find_element(
        By.ID, "precio"
    ).send_keys("150")

    driver.find_element(
        By.ID, "cantidad"
    ).send_keys("2")

    # CAPTURA CON LOS DATOS ANTES DE GUARDAR

    tomar_captura("02_datos_producto.png")

    # GUARDAR PRODUCTO

    driver.find_element(
        By.CSS_SELECTOR,
        "#formCrear button[type='submit']"
    ).click()

    mensaje = esperar_mensaje(
        "mensaje",
        ["Guardando producto..."]
    )

    print("Respuesta:", mensaje)

    if "guardado correctamente" not in mensaje.lower():
        raise Exception("CREATE: " + mensaje)

    id_carrito = driver.find_element(
        By.ID, "idCarrito"
    ).get_attribute("value")

    if not id_carrito:
        raise Exception(
            "No se recibio el ID del producto."
        )

    # CAPTURA DESPUES DEL REGISTRO EXITOSO

    tomar_captura("03_producto_registrado.png")

    resultados.append("CREATE: CORRECTO")

    print("Producto:", nombre_producto)
    print("ID generado:", id_carrito)
    print("CREATE: CORRECTO")

    # =====================================
    # 7. READ - CONSULTAR PRODUCTO
    # =====================================

    print("\n======================================")
    print("PRUEBA 2: READ")
    print("======================================")

    driver.find_element(
        By.ID, "btnEliminar"
    ).click()

    espera.until(
        EC.visibility_of_element_located(
            (By.ID, "idEliminar")
        )
    )

    driver.find_element(
        By.ID, "idEliminar"
    ).send_keys(id_carrito)

    driver.find_element(
        By.ID, "btnBuscar"
    ).click()

    mensaje_read = esperar_mensaje(
        "mensajeEliminar",
        ["Buscando producto..."]
    )

    print("Respuesta:", mensaje_read)

    if "producto encontrado correctamente" not in mensaje_read.lower():
        raise Exception("READ: " + mensaje_read)

    producto_leido = driver.find_element(
        By.ID, "productoEliminar"
    ).get_attribute("value")

    precio_leido = driver.find_element(
        By.ID, "precioEliminar"
    ).get_attribute("value")

    cantidad_leida = driver.find_element(
        By.ID, "cantidadEliminar"
    ).get_attribute("value")

    subtotal_leido = driver.find_element(
        By.ID, "subtotalEliminar"
    ).get_attribute("value")

    print("Producto:", producto_leido)
    print("Precio:", precio_leido)
    print("Cantidad:", cantidad_leida)
    print("Subtotal:", subtotal_leido)

    if producto_leido != nombre_producto:
        raise Exception(
            "El producto consultado no coincide."
        )

    resultados.append("READ: CORRECTO")

    print("READ: CORRECTO")

    # =====================================
    # 8. DELETE - ELIMINAR PRODUCTO
    # =====================================

    print("\n======================================")
    print("PRUEBA 3: DELETE")
    print("======================================")

    driver.find_element(
        By.ID, "btnEliminarProducto"
    ).click()

    WebDriverWait(driver, 10).until(
        EC.alert_is_present()
    )

    driver.switch_to.alert.accept()

    mensaje_delete = esperar_mensaje(
        "mensajeEliminar",
        ["Producto encontrado correctamente."]
    )

    print("Respuesta:", mensaje_delete)

    if "elimin" not in mensaje_delete.lower():
        raise Exception(
            "DELETE: " + mensaje_delete
        )

    # CAPTURA DESPUES DE ELIMINAR EL PRODUCTO

    tomar_captura("04_producto_eliminado.png")

    resultados.append("DELETE: CORRECTO")

    print("DELETE: CORRECTO")

    # =====================================
    # 9. RESULTADOS FINALES
    # =====================================

    print("\n======================================")
    print("          RESULTADOS CRUD")
    print("======================================")

    for resultado in resultados:
        print(resultado)

    print("======================================")

    print("\nTodas las capturas se guardaron en:")
    print(CARPETA_CAPTURAS)

    input("\nPresiona ENTER para cerrar Edge...")

except Exception as error:

    print("\n======================================")
    print("              ERROR")
    print("======================================")

    print(error)

    if driver is not None:
        print("Direccion actual:", driver.current_url)

    input("\nPresiona ENTER para cerrar Edge...")

finally:

    if driver is not None:
        driver.quit()
