const API_URL = "http://localhost:8000/api/students"; // Ajusta al endpoint correcto

// Cargar estudiantes
async function cargarEstudiantes() {
  try {
    const res = await fetch(API_URL);
    if (!res.ok) throw new Error("Error en la respuesta");
    const data = await res.json();

    const tbody = document.getElementById("tabla-estudiantes");
    tbody.innerHTML = "";

    data.forEach(est => {
      const tr = document.createElement("tr");

      const status = est.grade >= 3.0 ? "Aprobado" : "Reprobado";

      tr.innerHTML = `
        <td>${est.id}</td>
        <td>${est.name}</td>
        <td>${est.grade}</td>
        <td>${status}</td>
        <td>
          <button onclick="eliminarEstudiante(${est.id})">Eliminar</button>
          <button onclick="editarEstudiante(${est.id}, '${est.name}', ${est.grade})">Editar</button>
        </td>
      `;

      tbody.appendChild(tr);
    });
  } catch (err) {
    console.error("Error cargando estudiantes:", err);
  }
}

// Agregar estudiante
document.getElementById("form-estudiante").addEventListener("submit", async (e) => {
  e.preventDefault();

  const nombre = document.getElementById("nombre").value;
  const nota = parseFloat(document.getElementById("nota").value);

  try {
    const res = await fetch(API_URL, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ name: nombre, grade: nota })
    });

    if (!res.ok) throw new Error("Error al agregar");

    await cargarEstudiantes();
    e.target.reset();
  } catch (err) {
    console.error(err);
  }
});

// Eliminar estudiante
async function eliminarEstudiante(id) {
  try {
    const res = await fetch(`${API_URL}/${id}`, { method: "DELETE" });
    if (!res.ok) throw new Error("Error al eliminar");
    await cargarEstudiantes();
  } catch (err) {
    console.error(err);
  }
}

// Editar estudiante
async function editarEstudiante(id, nombre, nota) {
  const nuevoNombre = prompt("Nuevo nombre:", nombre);
  const nuevaNota = prompt("Nueva nota:", nota);

  if (nuevoNombre && nuevaNota !== null) {
    try {
      const res = await fetch(`${API_URL}/${id}`, {
        method: "PUT",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          name: nuevoNombre,
          grade: parseFloat(nuevaNota)
        })
      });

      if (!res.ok) throw new Error("Error al actualizar");
      await cargarEstudiantes();
    } catch (err) {
      console.error(err);
    }
  }
}

// Inicializar
cargarEstudiantes();
