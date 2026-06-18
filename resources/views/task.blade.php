<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Task Dashboard</title>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        h1 {
            background: #111;
            color: white;
            margin: 0;
            padding: 20px;
            text-align: center;
        }

        .container {
            max-width: 900px;
            margin: 20px auto;
            padding: 10px;
        }

        .task-card {
            background: white;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }

        .title {
            font-weight: bold;
        }

        .meta {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            color: white;
            text-transform: capitalize;
        }

        .low { background: green; }
        .medium { background: orange; }
        .high { background: red; }

        .status {
            background: #444;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: #777;
        }
    </style>
</head>

<body>

<h1>Task Dashboard</h1>

<div class="container" id="taskList"></div>

<script>

const API = "http://localhost:8000/api";

/* LOAD TASKS */
function loadTasks() {
    $.ajax({
        url: `${API}/tasks`,
        type: "GET",
        dataType: "json",
        success: function (res) {

            if (!res.data || res.data.length === 0) {
                $("#taskList").html(`<div class="empty">No tasks found</div>`);
                return;
            }

            let html = "";

            res.data.forEach(task => {
                html += `
                    <div class="task-card">
                        <div>
                            <div class="title">${task.task_title}</div>
                            <small>ID: ${task.id}</small>
                        </div>

                        <div class="meta">
                            <span class="badge ${task.priority}">${task.priority}</span>
                            <span class="badge status">${task.status}</span>
                        </div>
                    </div>
                `;
            });

            $("#taskList").html(html);
        },
        error: function () {
            $("#taskList").html(`<div class="empty">Failed to load tasks</div>`);
        }
    });
}

/* INIT */
$(document).ready(function () {
    loadTasks();
});

</script>

</body>
</html>