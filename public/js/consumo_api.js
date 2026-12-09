const URL_API = '/api/hotel';

function mostrar(datos) {
    console.log(datos);
    document.getElementById('resultado').textContent = JSON.stringify(datos, null, 4);
}

function getAll() {
    fetch(URL_API, { method: 'GET' })
        .then(res => res.json())
        .then(data => mostrar(data));
}

function getOne() {
    const id = document.getElementById('id').value;
    fetch(`${URL_API}?id=${id}`, { method: 'GET' })
        .then(res => res.json())
        .then(data => mostrar(data));
}

function crear() {
    const body = {
        nombre: document.getElementById('nombre').value,
        correo: document.getElementById('correo').value,
        habitacion: document.getElementById('habitacion').value,
        fecha_entrada: document.getElementById('fecha_entrada').value
    };

    fetch(URL_API, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(body)
    })
        .then(res => res.json())
        .then(data => {
            if (data.id) document.getElementById('id').value = data.id;
            mostrar(data);
        });
}

function actualizar() {
    const id = document.getElementById('id').value;
    const body = {
        nombre: document.getElementById('nombre').value,
        correo: document.getElementById('correo').value,
        habitacion: document.getElementById('habitacion').value,
        fecha_entrada: document.getElementById('fecha_entrada').value
    };

    fetch(`${URL_API}?id=${id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(body)
    })
        .then(res => res.json())
        .then(data => mostrar(data));
}

function eliminar() {
    const id = document.getElementById('id').value;
    fetch(`${URL_API}?id=${id}`, { method: 'DELETE' })
        .then(res => res.json())
        .then(data => mostrar(data));
}
