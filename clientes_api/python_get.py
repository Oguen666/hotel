from http.server import BaseHTTPRequestHandler, HTTPServer
import urllib.request
import urllib.parse
import urllib.error
import json
import html
import sys

API_MENU = "http://localhost:8080/api/menu"


def esc(valor):
    if valor is None:
        return ""
    return html.escape(str(valor), quote=True)


def llamar_api(metodo, url, payload=None):
    datos_bytes = None
    cabeceras = {}
    if payload is not None:
        datos_bytes = json.dumps(payload, ensure_ascii=False, indent=2).encode("utf-8")
        cabeceras["Content-Type"] = "application/json; charset=UTF-8"

    req = urllib.request.Request(url, data=datos_bytes, headers=cabeceras, method=metodo)
    with urllib.request.urlopen(req, timeout=10) as resp:
        return resp.read().decode("utf-8", errors="replace")


def construir_html(metodo_usado, url_consultada, payload_enviado, respuesta_json, error_msg, seleccionado):
    cat_sel = seleccionado.get("categoria", "Comida") if isinstance(seleccionado, dict) else "Comida"
    img_sel = seleccionado.get("imagen", "/images/comida.jpg") if isinstance(seleccionado, dict) else "/images/comida.jpg"
    if not img_sel:
        img_sel = "/images/comida.jpg"

    partes = [
        "<!DOCTYPE html>",
        "<html lang=\"es\">",
        "<head>",
        "<meta charset=\"UTF-8\">",
        "<title>Python - CRUD Progra web</title>",
        "</head>",
        "<body>",
        "<h1>Python - platillos del restaurante</h1>",
    ]

    if error_msg:
        partes.append(f"<p><b>Error:</b> {esc(error_msg)}</p>")

    if respuesta_json:
        partes.append("<h2>Respuesta de la API</h2>")
        partes.append(f"<p><b>Metodo:</b> {esc(metodo_usado)} | <b>URL:</b> {esc(url_consultada)}</p>")
        if payload_enviado:
            partes.append("<p><b>JSON enviado:</b></p>")
            partes.append(f"<pre>{esc(payload_enviado)}</pre>")
        partes.append("<p><b>JSON recibido:</b></p>")
        partes.append(f"<pre>{esc(respuesta_json)}</pre>")
        partes.append("<hr>")

    partes.extend([
        "<h2>GET platillos</h2>",
        "<form method=\"POST\" action=\"/\">",
        "<input type=\"hidden\" name=\"accion\" value=\"get_all\">",
        "<button type=\"submit\">GET All </button>",
        "</form>",
        "<br>",
        "<form method=\"POST\" action=\"/\">",
        "<input type=\"hidden\" name=\"accion\" value=\"get_one\">",
        "<label>ID del platillo:</label> ",
        "<input type=\"number\" name=\"id\" required> ",
        "<button type=\"submit\">GET One</button>",
        "</form>",
        "<hr>",
        "<h2>POST nuevo platillo</h2>",
        "<form method=\"POST\" action=\"/\">",
        "<input type=\"hidden\" name=\"accion\" value=\"post\">",
        "<p><label>Nombre:</label><br><input type=\"text\" name=\"nombre\" required></p>",
        "<p><label>Descripcion:</label><br><input type=\"text\" name=\"descripcion\" required></p>",
        "<p><label>Categoria:</label><br>",
        "<select name=\"categoria\" required>",
        "<option value=\"Desayuno\">Desayuno</option>",
        "<option value=\"Comida\" selected>Comida</option>",
        "<option value=\"Bebida\">Bebida</option>",
        "</select></p>",
        "<p><label>Precio:</label><br><input type=\"number\" step=\"0.01\" name=\"precio\" required></p>",
        "<p><label>Ruta de imagen:</label><br><input type=\"text\" name=\"imagen\" value=\"/images/comida.jpg\" required></p>",
        "<button type=\"submit\">POST </button>",
        "</form>",
        "<hr>",
        "<h2>PUT platillo</h2>",
        "<form method=\"POST\" action=\"/\">",
        "<input type=\"hidden\" name=\"accion\" value=\"put\">",
        f"<p><label>ID a actualizar:</label><br><input type=\"number\" name=\"id\" value=\"{esc(seleccionado.get('id', ''))}\" required></p>",
        f"<p><label>Nombre:</label><br><input type=\"text\" name=\"nombre\" value=\"{esc(seleccionado.get('nombre', ''))}\" required></p>",
        f"<p><label>Descripcion:</label><br><input type=\"text\" name=\"descripcion\" value=\"{esc(seleccionado.get('descripcion', ''))}\" required></p>",
        "<p><label>Categoria:</label><br>",
        "<select name=\"categoria\" required>",
        f"<option value=\"Desayuno\" {'selected' if cat_sel == 'Desayuno' else ''}>Desayuno</option>",
        f"<option value=\"Comida\" {'selected' if cat_sel == 'Comida' else ''}>Comida</option>",
        f"<option value=\"Bebida\" {'selected' if cat_sel == 'Bebida' else ''}>Bebida</option>",
        "</select></p>",
        f"<p><label>Precio:</label><br><input type=\"number\" step=\"0.01\" name=\"precio\" value=\"{esc(seleccionado.get('precio', ''))}\" required></p>",
        f"<p><label>Ruta de imagen:</label><br><input type=\"text\" name=\"imagen\" value=\"{esc(img_sel)}\" required></p>",
        "<button type=\"submit\">PUT </button>",
        "</form>",
        "<hr>",
        "<h2>DELETE</h2>",
        "<form method=\"POST\" action=\"/\">",
        "<input type=\"hidden\" name=\"accion\" value=\"delete\">",
        "<label>ID:</label> ",
        "<input type=\"number\" name=\"id\" required> ",
        "<button type=\"submit\">DELETE</button>",
        "</form>",
        "</body></html>",
    ])
    return "\n".join(partes)


class ManejadorPython(BaseHTTPRequestHandler):
    def responder(self, metodo_usado="", url_consultada="", payload_enviado="", respuesta_json="", error_msg="", seleccionado=None):
        if seleccionado is None:
            seleccionado = {}

        cuerpo = construir_html(
            metodo_usado,
            url_consultada,
            payload_enviado,
            respuesta_json,
            error_msg,
            seleccionado,
        ).encode("utf-8")

        self.send_response(200)
        self.send_header("Content-Type", "text/html; charset=UTF-8")
        self.send_header("Content-Length", str(len(cuerpo)))
        self.end_headers()
        self.wfile.write(cuerpo)

    def do_GET(self):
        self.responder()

    def do_POST(self):
        longitud = int(self.headers.get("Content-Length", "0"))
        datos_raw = self.rfile.read(longitud).decode("utf-8", errors="replace")
        form = urllib.parse.parse_qs(datos_raw)

        def valor(campo, defecto=""):
            return form.get(campo, [defecto])[0].strip()

        accion = valor("accion")
        id_val = valor("id")
        metodo_usado = ""
        url_consultada = ""
        payload_enviado = ""
        respuesta_json = ""
        error_msg = ""
        seleccionado = {}

        try:
            if accion == "get_all":
                metodo_usado = "GET"
                url_consultada = API_MENU
                respuesta_json = llamar_api("GET", url_consultada)

            elif accion == "get_one":
                metodo_usado = "GET"
                url_consultada = f"{API_MENU}?id={urllib.parse.quote(id_val)}"
                respuesta_json = llamar_api("GET", url_consultada)
                try:
                    obj = json.loads(respuesta_json)
                    if isinstance(obj, dict):
                        seleccionado = obj
                except Exception:
                    pass

            elif accion in ("post", "put"):
                payload = {
                    "nombre": valor("nombre"),
                    "descripcion": valor("descripcion"),
                    "categoria": valor("categoria", "Comida"),
                    "precio": valor("precio"),
                    "imagen": valor("imagen", "/images/comida.jpg") or "/images/comida.jpg",
                }
                payload_enviado = json.dumps(payload, ensure_ascii=False, indent=2)
                if accion == "post":
                    metodo_usado = "POST"
                    url_consultada = API_MENU
                else:
                    metodo_usado = "PUT"
                    url_consultada = f"{API_MENU}?id={urllib.parse.quote(id_val)}"
                respuesta_json = llamar_api(metodo_usado, url_consultada, payload)

            elif accion == "delete":
                metodo_usado = "DELETE"
                url_consultada = f"{API_MENU}?id={urllib.parse.quote(id_val)}"
                respuesta_json = llamar_api("DELETE", url_consultada)
        except Exception as e:
            error_msg = str(e)

        self.responder(metodo_usado, url_consultada, payload_enviado, respuesta_json, error_msg, seleccionado)


if __name__ == "__main__":
    puerto = int(sys.argv[1]) if len(sys.argv) > 1 else 8091
    servidor = HTTPServer(("127.0.0.1", puerto), ManejadorPython)
    print(f"Cliente web Python (CRUD /api/menu) disponible en http://localhost:{puerto}")
    servidor.serve_forever()
