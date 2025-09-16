const FORM_API_URL = "http://localhost:8000/api/contact"; // Ajusta al endpoint de tu backend

document.getElementById("contact-form").addEventListener("submit", async (e) => {
  e.preventDefault();

  const nombre = document.getElementById("nombre").value;
  const email = document.getElementById("email").value;
  const mensaje = document.getElementById("mensaje").value;
  const respuesta = document.getElementById("form-respuesta");

  try {
    const res = await fetch(FORM_API_URL, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ nombre, email, mensaje })
    });

    if (!res.ok) throw new Error("Error en la conexión");

    const data = await res.json();

    respuesta.style.display = "block";
    respuesta.style.color = "green";
    respuesta.textContent = data.message || "Datos recibidos correctamente ✅";

    e.target.reset();
  } catch (err) {
    respuesta.style.display = "block";
    respuesta.style.color = "red";
    respuesta.textContent = "Hubo un error al enviar el formulario ❌";
    console.error(err);
  }
});
