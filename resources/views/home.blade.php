<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Feedback Home</title>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>
<body>
<h1>Welcome to Task Home</h1>
<div class="form-container">
<form id="form" onsubmit="return false;">
<label>Employee Name</label><br />
<input id="employee_name" type="text" name="employee_name" placeholder="Your name in full e.g Akintola Patrick"><br />
<label>Task Title</label><br />
<input id="task_title" type="text" name="task_title" placeholder="Task working on e.g File Creation, Sending mails"><br />
<label>Priority</label><br />
<select id="priority" name="task_priority">
	<option value="low">Low</option>
	<option value="medium">Medium</option>
	<option value="high">High</option>
</select>

<button onclick="submitForm()" id="submit" type="submit">Submit</button>
</form>
</div>
<style>
form > *{

	padding: 10px 10px;
	margin-top: 5px;
	width: 80%;
}
button{
	color:white;
	background:black;
	display: block;
}
.form-container{
	margin:0px auto;
	width: 80%;
	padding:20px 25px;
	background-color:grey;
}
</style>
<script>
	function submitForm() {

    let customer_name = $("#employee_name").val();
    let task_title = $("#task_title").val();
    let priority = $("#priority").val();

    let url = "api/create_task";

    $.ajax({
        url: `http://localhost:8000/${url}`,
        type: "POST",
        dataType: "JSON",
        data: {
            customer_name: customer_name,
            task_title: task_title,
            priority: priority
        },
        success: function (response) {
            alert(response.message);
        },
        error: function (xhr) {
            console.log(xhr.responseText);
        }
    });
}

</script>
</body>
</html>