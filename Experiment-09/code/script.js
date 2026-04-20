const searchInput = document.getElementById("searchInput");
const reloadBtn = document.getElementById("reloadBtn");
const statusEl = document.getElementById("status");
const countEl = document.getElementById("count");
const resultList = document.getElementById("resultList");

let users = [];

function render(items) {
  resultList.innerHTML = "";

  if (items.length === 0) {
    countEl.textContent = "0 results";
    resultList.innerHTML = '<div class="empty">No users match your search.</div>';
    return;
  }

  countEl.textContent = `${items.length} result(s)`;

  items.forEach((user) => {
    const card = document.createElement("article");
    card.className = "card";
    card.innerHTML = `
      <h3 class="name">${user.name}</h3>
      <p class="meta">@${user.username}</p>
      <p class="meta">${user.email}</p>
      <p class="meta">${user.company.name}</p>
    `;
    resultList.appendChild(card);
  });
}

function applyFilter() {
  const query = searchInput.value.trim().toLowerCase();

  const filtered = users.filter((user) => {
    return (
      user.name.toLowerCase().includes(query) ||
      user.username.toLowerCase().includes(query) ||
      user.email.toLowerCase().includes(query)
    );
  });

  render(filtered);
}

async function loadUsers() {
  statusEl.textContent = "Loading users from public API...";
  countEl.textContent = "";
  resultList.innerHTML = "";

  try {
    const response = await fetch("https://jsonplaceholder.typicode.com/users");
    if (!response.ok) {
      throw new Error("Failed to fetch API data.");
    }

    users = await response.json();
    statusEl.textContent = "Data loaded. Start typing to filter results.";
    applyFilter();
  } catch (error) {
    statusEl.textContent = error.message;
    resultList.innerHTML = '<div class="empty">Could not load API results.</div>';
  }
}

searchInput.addEventListener("input", applyFilter);
reloadBtn.addEventListener("click", loadUsers);

loadUsers();
