db={
  "tasks": [
    {"idTask": 1, "titleTask": "Setup React App", "descriptionTask": "Initial project structure using Vite", "createdAt": "2026-04-30 07:18:33", "dueDate": "2026-05-10 12:00:00", "idUser": 1, "idFolder": 1, "idStatus": 3, "idPriority": 3},
    {"idTask": 2, "titleTask": "Fix Login CSS", "descriptionTask": "Align the login button to the center", "createdAt": "2026-04-30 07:18:33", "dueDate": "2026-05-02 18:00:00", "idUser": 1, "idFolder": 1, "idStatus": 2, "idPriority": 2},
    {"idTask": 3, "titleTask": "Buy Milk", "descriptionTask": "Grocery shopping list", "createdAt": "2026-04-30 07:18:33", "dueDate": "2026-04-30 20:00:00", "idUser": 1, "idFolder": 2, "idStatus": 1, "idPriority": 1},
    {"idTask": 4, "titleTask": "Team Sync", "descriptionTask": "Weekly meeting with the design team", "createdAt": "2026-04-30 07:18:33", "dueDate": "2026-05-04 10:00:00", "idUser": 2, "idFolder": 3, "idStatus": 1, "idPriority": 4}
  ],
  "users": [
    {"idUser": 1, "username": "alex_dev", "email": "alex@example.com", "password": "hash_pass_123"},
    {"idUser": 2, "username": "marina_manager", "email": "marina@work.com", "password": "secure_pass_456"}
  ],
  "priorities": [
    {"idPriority": 1, "namePriority": "Low"},
    {"idPriority": 2, "namePriority": "Medium"},
    {"idPriority": 3, "namePriority": "High"},
    {"idPriority": 4, "namePriority": "Urgent"}
  ],
  "statuses": [
    {"idStatus": 1, "nameStatus": "Pending"},
    {"idStatus": 2, "nameStatus": "In Progress"},
    {"idStatus": 3, "nameStatus": "Completed"},
    {"idStatus": 4, "nameStatus": "Archived"}
  ],
  "folders": [
    {"idFolder": 1, "nameFolder": "Work Project", "createdAt": "2026-04-30 07:18:33", "idUser": 1},
    {"idFolder": 2, "nameFolder": "Personal Goals", "createdAt": "2026-04-30 07:18:33", "idUser": 1},
    {"idFolder": 3, "nameFolder": "Marketing Campaign", "createdAt": "2026-04-30 07:18:33", "idUser": 2}
  ],
  "tags": [
    {"idTag": 1, "nameTag": "Frontend"},
    {"idTag": 2, "nameTag": "Bug"},
    {"idTag": 3, "nameTag": "Meeting"},
    {"idTag": 4, "nameTag": "Urgent"},
    {"idTag": 5, "nameTag": "Learning"}
  ],
  "tasks_tags": [
    {"idTask": 1, "idTag": 1},
    {"idTask": 2, "idTag": 2},
    {"idTask": 4, "idTag": 3},
    {"idTask": 4, "idTag": 4},
    {"idTask": 1, "idTag": 5}
  ]
}
