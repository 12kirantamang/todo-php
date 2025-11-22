<?php
// 1. Fetch all tasks from database
$todos = fetchTodosFromDB();  

// 2. Apply filter
$today = date('Y-m-d');
$filter = $_GET['filter'] ?? 'all';
if ($filter === 'overdue') {
    $todos = array_filter($todos, fn($todo) => $todo['due_date'] && $todo['due_date'] < $today);
}

// 3. Render HTML
include 'views/todo_list.php';
