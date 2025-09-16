const API_URL = "https://pokeapi.co/api/v2/pokemon";
const container = document.getElementById("pokemonContainer");
const input = document.getElementById("pokemonInput");
const buscarBtn = document.getElementById("buscarBtn");

// Renderizar tarjeta de un Pokémon
function renderPokemon(pokemon) {
  return `
    <div class="pokemon-card">
      <img src="${pokemon.sprites.front_default}" alt="${pokemon.name}" />
      <h3>${pokemon.name.toUpperCase()}</h3>
      <p><strong>ID:</strong> ${pokemon.id}</p>
      <p><strong>Tipo:</strong> ${pokemon.types
        .map((t) => t.type.name)
        .join(", ")}</p>
    </div>
  `;
}

// Cargar los 5 Pokémon iniciales
async function cargarPokemonesIniciales() {
  container.innerHTML = "<p>Cargando...</p>";
  try {
    let html = "";
    for (let i = 1; i <= 5; i++) {
      const res = await fetch(`${API_URL}/${i}`);
      const data = await res.json();
      html += renderPokemon(data);
    }
    container.innerHTML = html;
  } catch (error) {
    container.innerHTML = `<p class="error-message">Error al cargar los Pokémon.</p>`;
  }
}

// Buscar Pokémon específico
async function buscarPokemon() {
  const query = input.value.trim().toLowerCase();
  if (!query) return;

  container.innerHTML = "<p>Buscando...</p>";
  try {
    const res = await fetch(`${API_URL}/${query}`);
    if (!res.ok) throw new Error("Pokémon no encontrado");
    const data = await res.json();
    container.innerHTML = renderPokemon(data);
  } catch (error) {
    container.innerHTML = `<p class="error-message">${error.message}</p>`;
  }
}

// Eventos
buscarBtn.addEventListener("click", buscarPokemon);
input.addEventListener("keypress", (e) => {
  if (e.key === "Enter") buscarPokemon();
});

// Inicializar
cargarPokemonesIniciales();
