const todoForm = document.getElementById("todo-form");
const taskInput = document.getElementById("task-input");
const taskList = document.getElementById("task-list");

todoForm.addEventListener("submit", (event) => {
  event.preventDefault();

  const taskText = taskInput.value.trim();
  if (!taskText) return;

  addTask(taskText);
  taskInput.value = "";
  taskInput.focus();
});

function addTask(text) {
  const listItem = document.createElement("li");
  listItem.className = "task-item";

  const checkbox = document.createElement("input");
  checkbox.type = "checkbox";
  checkbox.setAttribute("aria-label", "Mark task complete");

  const taskSpan = document.createElement("span");
  taskSpan.className = "task-text";
  taskSpan.textContent = text;

  const deleteButton = document.createElement("button");
  deleteButton.type = "button";
  deleteButton.className = "delete-btn";
  deleteButton.textContent = "Delete";

  checkbox.addEventListener("change", () => {
    listItem.classList.toggle("completed", checkbox.checked);
  });

  deleteButton.addEventListener("click", () => {
    listItem.remove();
  });

  listItem.append(checkbox, taskSpan, deleteButton);
  taskList.appendChild(listItem);
}
