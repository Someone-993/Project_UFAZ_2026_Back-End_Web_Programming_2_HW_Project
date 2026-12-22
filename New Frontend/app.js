const views = [
  { id: "tasks", title: "Задачи" },
  { id: "users", title: "Пользователи" },
  { id: "folders", title: "Папки" },
  { id: "tags", title: "Теги" }
];

const state = {
  view: "tasks",
  query: "",
  status: "all",
  priority: "all",
  folder: "all"
};

const byId = (list, key, id) => list.find((item) => item[key] === id);

const formatDate = (value) => {
  if (!value) return "без срока";
  const date = new Date(value.replace(" ", "T"));
  return date.toLocaleString("ru-RU", {
    day: "numeric",
    month: "short",
    year: "numeric",
    hour: "2-digit",
    minute: "2-digit"
  });
};

const tagsFor = (idTask) =>
  db.tasks_tags
    .filter((link) => link.idTask === idTask)
    .map((link) => byId(db.tags, "idTag", link.idTag))
    .filter(Boolean);

const tasksForTag = (idTag) =>
  db.tasks_tags
    .filter((link) => link.idTag === idTag)
    .map((link) => byId(db.tasks, "idTask", link.idTask))
    .filter(Boolean);

const priorityClass = (name) =>
  ({ Low: "low", Medium: "medium", High: "high", Urgent: "urgent" }[name] || "");

const statusClass = (name) =>
  ({
    Pending: "pending",
    "In Progress": "progress",
    Completed: "done",
    Archived: "archived"
  }[name] || "");

const enrichedTasks = () =>
  db.tasks
    .map((task) => ({
      ...task,
      user: byId(db.users, "idUser", task.idUser),
      folder: byId(db.folders, "idFolder", task.idFolder),
      status: byId(db.statuses, "idStatus", task.idStatus),
      priority: byId(db.priorities, "idPriority", task.idPriority),
      tags: tagsFor(task.idTask)
    }))
    .filter((task) => {
      const haystack = `${task.titleTask} ${task.descriptionTask || ""}`.toLowerCase();
      const matchesQuery = haystack.includes(state.query.trim().toLowerCase());
      const matchesStatus = state.status === "all" || String(task.idStatus) === state.status;
      const matchesPriority = state.priority === "all" || String(task.idPriority) === state.priority;
      const matchesFolder = state.folder === "all" || String(task.idFolder) === state.folder;
      return matchesQuery && matchesStatus && matchesPriority && matchesFolder;
    })
    .sort((a, b) => new Date(a.dueDate) - new Date(b.dueDate));

const filteredUsers = () => {
  const q = state.query.trim().toLowerCase();
  return db.users.filter((user) =>
    `${user.username} ${user.email}`.toLowerCase().includes(q)
  );
};

const filteredFolders = () => {
  const q = state.query.trim().toLowerCase();
  return db.folders.filter((folder) => folder.nameFolder.toLowerCase().includes(q));
};

const filteredTags = () => {
  const q = state.query.trim().toLowerCase();
  return db.tags.filter((tag) => tag.nameTag.toLowerCase().includes(q));
};

const el = (html) => {
  const node = document.createElement("template");
  node.innerHTML = html.trim();
  return node.content.firstElementChild;
};

const escapeHtml = (value) =>
  String(value)
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;");

const plural = (count, one, few, many) => {
  const mod10 = count % 10;
  const mod100 = count % 100;
  if (mod10 === 1 && mod100 !== 11) return `${count} ${one}`;
  if (mod10 >= 2 && mod10 <= 4 && (mod100 < 12 || mod100 > 14)) return `${count} ${few}`;
  return `${count} ${many}`;
};

const renderTabs = () => {
  const tabs = document.getElementById("tabs");
  tabs.replaceChildren(
    ...views.map((view) => {
      const button = el(
        `<button type="button" aria-selected="${view.id === state.view}">${view.title}</button>`
      );
      button.addEventListener("click", () => {
        state.view = view.id;
        render();
      });
      return button;
    })
  );
};

const select = (id, label, value, options) => {
  const control = el(
    `<label><span class="visually-hidden">${label}</span><select id="${id}" aria-label="${label}">${options}</select></label>`
  );
  control.querySelector("select").value = value;
  control.querySelector("select").addEventListener("change", (event) => {
    state[id] = event.target.value;
    render();
  });
  return control;
};

const renderToolbar = () => {
  const toolbar = document.getElementById("toolbar");
  const search = el(
    `<input id="search" type="search" placeholder="${
      state.view === "tasks"
        ? "Поиск по задаче"
        : state.view === "users"
          ? "Поиск по имени или почте"
          : "Поиск"
    }" aria-label="Поиск" value="${escapeHtml(state.query)}">`
  );
  search.addEventListener("input", (event) => {
    state.query = event.target.value;
    renderView();
  });

  toolbar.replaceChildren(search);

  if (state.view !== "tasks") return;

  const statusOptions = [
    `<option value="all">Все статусы</option>`,
    ...db.statuses.map(
      (status) => `<option value="${status.idStatus}">${escapeHtml(status.nameStatus)}</option>`
    )
  ].join("");
  const priorityOptions = [
    `<option value="all">Все приоритеты</option>`,
    ...db.priorities.map(
      (priority) =>
        `<option value="${priority.idPriority}">${escapeHtml(priority.namePriority)}</option>`
    )
  ].join("");
  const folderOptions = [
    `<option value="all">Все папки</option>`,
    ...db.folders.map(
      (folder) => `<option value="${folder.idFolder}">${escapeHtml(folder.nameFolder)}</option>`
    )
  ].join("");

  toolbar.append(
    select("status", "Статус", state.status, statusOptions),
    select("priority", "Приоритет", state.priority, priorityOptions),
    select("folder", "Папка", state.folder, folderOptions)
  );
};

const renderTasks = (tasks) => {
  if (!tasks.length) return [el(`<p class="empty">Ничего не найдено</p>`)];
  return tasks.map((task) => {
    const card = el(`<article class="card">
      <div class="card-head">
        <h2>${escapeHtml(task.titleTask)}</h2>
        <div class="badges">
          <span class="badge ${priorityClass(task.priority?.namePriority)}">${escapeHtml(task.priority?.namePriority || "—")}</span>
          <span class="badge ${statusClass(task.status?.nameStatus)}">${escapeHtml(task.status?.nameStatus || "—")}</span>
        </div>
      </div>
      <p class="desc">${escapeHtml(task.descriptionTask || "")}</p>
      <p class="meta">
        <span>${escapeHtml(task.user?.username || "—")}</span>
        <span>${escapeHtml(task.folder?.nameFolder || "без папки")}</span>
        <span>срок ${escapeHtml(formatDate(task.dueDate))}</span>
      </p>
      ${
        task.tags.length
          ? `<div class="tags">${task.tags
              .map((tag) => `<span class="tag">${escapeHtml(tag.nameTag)}</span>`)
              .join("")}</div>`
          : ""
      }
    </article>`);
    return card;
  });
};

const renderUsers = (users) => {
  if (!users.length) return [el(`<p class="empty">Ничего не найдено</p>`)];
  return users.map((user) => {
    const taskCount = db.tasks.filter((task) => task.idUser === user.idUser).length;
    const folderCount = db.folders.filter((folder) => folder.idUser === user.idUser).length;
    return el(`<article class="row">
      <div>
        <strong>${escapeHtml(user.username)}</strong>
        <p class="sub">${escapeHtml(user.email)}</p>
      </div>
      <p class="meta"><span>${plural(taskCount, "задача", "задачи", "задач")}</span><span>${plural(folderCount, "папка", "папки", "папок")}</span></p>
    </article>`);
  });
};

const renderFolders = (folders) => {
  if (!folders.length) return [el(`<p class="empty">Ничего не найдено</p>`)];
  return folders.map((folder) => {
    const owner = byId(db.users, "idUser", folder.idUser);
    const taskCount = db.tasks.filter((task) => task.idFolder === folder.idFolder).length;
    return el(`<article class="row">
      <div>
        <strong>${escapeHtml(folder.nameFolder)}</strong>
        <p class="sub">${escapeHtml(owner?.username || "—")} · ${escapeHtml(formatDate(folder.createdAt))}</p>
      </div>
      <p class="meta"><span>${plural(taskCount, "задача", "задачи", "задач")}</span></p>
    </article>`);
  });
};

const renderTags = (tags) => {
  if (!tags.length) return [el(`<p class="empty">Ничего не найдено</p>`)];
  return tags.map((tag) => {
    const titles = tasksForTag(tag.idTag).map((task) => task.titleTask);
    return el(`<article class="row">
      <strong>${escapeHtml(tag.nameTag)}</strong>
      <p class="sub">${titles.length ? escapeHtml(titles.join(", ")) : "нет задач"}</p>
    </article>`);
  });
};

const currentItems = () => {
  if (state.view === "tasks") return enrichedTasks();
  if (state.view === "users") return filteredUsers();
  if (state.view === "folders") return filteredFolders();
  return filteredTags();
};

const renderView = () => {
  const items = currentItems();
  const view = document.getElementById("view");
  const nodes =
    state.view === "tasks"
      ? renderTasks(items)
      : state.view === "users"
        ? renderUsers(items)
        : state.view === "folders"
          ? renderFolders(items)
          : renderTags(items);
  view.replaceChildren(...nodes);

  const titles = { tasks: "Задачи", users: "Пользователи", folders: "Папки", tags: "Теги" };
  const labels = {
    tasks: plural(items.length, "задача", "задачи", "задач"),
    users: plural(items.length, "пользователь", "пользователя", "пользователей"),
    folders: plural(items.length, "папка", "папки", "папок"),
    tags: plural(items.length, "тег", "тега", "тегов")
  };
  document.getElementById("title").textContent = titles[state.view];
  document.getElementById("count").textContent = labels[state.view];
  document.title = `${titles[state.view]} · yeapidowork`;
};

const render = () => {
  renderTabs();
  renderToolbar();
  renderView();
};

render();
