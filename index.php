<html>
<head>
    <style>
        body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .mainform {
            background: lightgrey;
            width: 200px;
            height: 100px;
            border-radius: 10px;
            padding: 10px;
        }
        
    </style>
</head>
<body>
    <h1>To Do List</h1>
    
    <form method = "post" action = "index.php" classname = "mainform">
        <label>Enter your task</label><br><br>
        <input type = "text" required name = "task"><br><br>
        <button type = "submit">Add task</button>
    </form>

    <?php 
        $tasks = file ("task.txt", FILE_IGNORE_NEW_LINES);
        
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset ($_POST ['task'])) {
            $task = $_POST ["task"];
            $tasks [] = $task;
            file_put_contents("task.txt", implode (PHP_EOL, $tasks));
        }

        if($_SERVER["REQUEST_METHOD"] == "POST" && isset ($_POST ['delete'])){
            $task = intval ($_POST ["delete"]);
            unset ($tasks [$task]);
            $tasks = array_values ($tasks);
            file_put_contents("task.txt", implode (PHP_EOL, $tasks));
        }
            
        if (empty ($tasks)) {
            echo "<p>No Current Task</p>";
        }
        else{
            foreach ($tasks as $index => $task) {
                echo "<p>Task: ".$task."</p>";
                
                echo "<form method='post' style='display:inline;'>";
                echo "<input type='hidden' name='delete' value='$index'>";
                echo "<button type='submit'>Delete</button>";
                echo "</form>";
            }
        }
    ?>
    
</body>
</html>
