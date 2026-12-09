package main

import (
	"bytes"
	"encoding/json"
	"fmt"
	"html/template"
	"io"
	"net/http"
	"os"
	"strings"
)

const apiBaseHotel = "http://localhost:8080/api/hotel"

type ReservaHotel struct {
	ID           any    `json:"id"`
	Nombre       string `json:"nombre"`
	Correo       string `json:"correo"`
	Habitacion   string `json:"habitacion"`
	FechaEntrada string `json:"fecha_entrada"`
}

func (r ReservaHotel) IDTexto() string {
	if r.ID == nil {
		return ""
	}
	return fmt.Sprintf("%v", r.ID)
}

func (r ReservaHotel) FechaCorta() string {
	partes := strings.Split(strings.TrimSpace(r.FechaEntrada), " ")
	if len(partes) > 0 {
		return partes[0]
	}
	return r.FechaEntrada
}

type VistaDatos struct {
	Endpoint       string
	MetodoUsado    string
	URLConsultada  string
	PayloadEnviado string
	RespuestaJSON  string
	ErrorMsg       string
	Seleccionada   ReservaHotel
}

var plantillaHTML = template.Must(template.New("crud").Parse(`<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>GO API - Porgra web</title>
</head>
<body>
    <h1>Go - Reservaciones del Hotel</h1>

    {{if .ErrorMsg}}
    <p><b>Error:</b> {{.ErrorMsg}}</p>
    {{end}}

    {{if .RespuestaJSON}}
    <h2>Respuesta de la API</h2>
    <p><b>Metodo:</b> {{.MetodoUsado}} | <b>URL:</b> {{.URLConsultada}}</p>
    {{if .PayloadEnviado}}
    <p><b>JSON enviado:</b></p>
    <pre>{{.PayloadEnviado}}</pre>
    {{end}}
    <p><b>JSON recibido:</b></p>
    <pre>{{.RespuestaJSON}}</pre>
    <hr>
    {{end}}

    <h2>GET</h2>
    <form method="POST" action="/">
        <input type="hidden" name="accion" value="get_all">
        <button type="submit">GET All</button>
    </form>
    <br>
    <form method="POST" action="/">
        <input type="hidden" name="accion" value="get_one">
        <label>ID:</label>
        <input type="number" name="id" required>
        <button type="submit">GET ONE</button>
    </form>

    <hr>

    <h2>POST</h2>
    <form method="POST" action="/">
        <input type="hidden" name="accion" value="post">
        <p>
            <label>Nombre:</label><br>
            <input type="text" name="nombre" required>
        </p>
        <p>
            <label>Correo:</label><br>
            <input type="email" name="correo" required>
        </p>
        <p>
            <label>Habitacion:</label><br>
            <select name="habitacion" required>
                <option value="Turista">Turista</option>
                <option value="Sencilla Turista">Sencilla Turista</option>
                <option value="Ejecutiva">Ejecutiva</option>
                <option value="Presidencial">Presidencial</option>
            </select>
        </p>
        <p>
            <label>Fecha de entrada:</label><br>
            <input type="date" name="fecha_entrada" required>
        </p>
        <button type="submit">POST</button>
    </form>

    <hr>

    <h2> PUT </h2>
    <form method="POST" action="/">
        <input type="hidden" name="accion" value="put">
        <p>
            <label>ID:</label><br>
            <input type="number" name="id" value="{{.Seleccionada.IDTexto}}" required>
        </p>
        <p>
            <label>Nombre:</label><br>
            <input type="text" name="nombre" value="{{.Seleccionada.Nombre}}" required>
        </p>
        <p>
            <label>Correo:</label><br>
            <input type="email" name="correo" value="{{.Seleccionada.Correo}}" required>
        </p>
        <p>
            <label>Habitacion:</label><br>
            <input type="text" name="habitacion" value="{{if .Seleccionada.Habitacion}}{{.Seleccionada.Habitacion}}{{else}}Turista{{end}}" required>
        </p>
        <p>
            <label>Fecha de entrada:</label><br>
            <input type="date" name="fecha_entrada" value="{{.Seleccionada.FechaCorta}}" required>
        </p>
        <button type="submit">PUT </button>
    </form>

    <hr>

    <h2>DELETE</h2>
    <form method="POST" action="/">
        <input type="hidden" name="accion" value="delete">
        <label>ID:</label>
        <input type="number" name="id" required>
        <button type="submit">DELETE </button>
    </form>
</body>
</html>`))

func llamarAPI(metodo, url string, cuerpo []byte) (string, error) {
	var lector io.Reader
	if len(cuerpo) > 0 {
		lector = bytes.NewReader(cuerpo)
	}
	req, err := http.NewRequest(metodo, url, lector)
	if err != nil {
		return "", err
	}
	if len(cuerpo) > 0 {
		req.Header.Set("Content-Type", "application/json")
	}
	res, err := http.DefaultClient.Do(req)
	if err != nil {
		return "", err
	}
	defer res.Body.Close()

	datos, err := io.ReadAll(res.Body)
	if err != nil {
		return "", err
	}
	return string(datos), nil
}

func manejador(w http.ResponseWriter, r *http.Request) {
	vista := VistaDatos{
		Endpoint: apiBaseHotel,
	}

	if r.Method == http.MethodPost {
		_ = r.ParseForm()
		accion := r.FormValue("accion")
		id := strings.TrimSpace(r.FormValue("id"))

		switch accion {
		case "get_all":
			vista.MetodoUsado = "GET"
			vista.URLConsultada = apiBaseHotel
			texto, err := llamarAPI("GET", apiBaseHotel, nil)
			if err != nil {
				vista.ErrorMsg = err.Error()
			} else {
				vista.RespuestaJSON = texto
			}

		case "get_one":
			vista.MetodoUsado = "GET"
			vista.URLConsultada = apiBaseHotel + "?id=" + id
			texto, err := llamarAPI("GET", vista.URLConsultada, nil)
			if err != nil {
				vista.ErrorMsg = err.Error()
			} else {
				vista.RespuestaJSON = texto
				var item ReservaHotel
				if json.Unmarshal([]byte(texto), &item) == nil {
					vista.Seleccionada = item
				}
			}

		case "post":
			payloadMap := map[string]string{
				"nombre":        strings.TrimSpace(r.FormValue("nombre")),
				"correo":        strings.TrimSpace(r.FormValue("correo")),
				"habitacion":    strings.TrimSpace(r.FormValue("habitacion")),
				"fecha_entrada": strings.TrimSpace(r.FormValue("fecha_entrada")),
			}
			cuerpo, _ := json.MarshalIndent(payloadMap, "", "  ")
			vista.MetodoUsado = "POST"
			vista.URLConsultada = apiBaseHotel
			vista.PayloadEnviado = string(cuerpo)
			texto, err := llamarAPI("POST", vista.URLConsultada, cuerpo)
			if err != nil {
				vista.ErrorMsg = err.Error()
			} else {
				vista.RespuestaJSON = texto
			}

		case "put":
			payloadMap := map[string]string{
				"nombre":        strings.TrimSpace(r.FormValue("nombre")),
				"correo":        strings.TrimSpace(r.FormValue("correo")),
				"habitacion":    strings.TrimSpace(r.FormValue("habitacion")),
				"fecha_entrada": strings.TrimSpace(r.FormValue("fecha_entrada")),
			}
			cuerpo, _ := json.MarshalIndent(payloadMap, "", "  ")
			vista.MetodoUsado = "PUT"
			vista.URLConsultada = apiBaseHotel + "?id=" + id
			vista.PayloadEnviado = string(cuerpo)
			texto, err := llamarAPI("PUT", vista.URLConsultada, cuerpo)
			if err != nil {
				vista.ErrorMsg = err.Error()
			} else {
				vista.RespuestaJSON = texto
			}

		case "delete":
			vista.MetodoUsado = "DELETE"
			vista.URLConsultada = apiBaseHotel + "?id=" + id
			texto, err := llamarAPI("DELETE", vista.URLConsultada, nil)
			if err != nil {
				vista.ErrorMsg = err.Error()
			} else {
				vista.RespuestaJSON = texto
			}
		}
	}

	w.Header().Set("Content-Type", "text/html; charset=UTF-8")
	_ = plantillaHTML.Execute(w, vista)
}

func main() {
	puerto := "8090"
	if len(os.Args) > 1 && strings.TrimSpace(os.Args[1]) != "" {
		puerto = strings.TrimSpace(os.Args[1])
	}
	http.HandleFunc("/", manejador)
	fmt.Println("Cliente web Go (CRUD /api/hotel) disponible en http://localhost:" + puerto)
	_ = http.ListenAndServe(":"+puerto, nil)
}
