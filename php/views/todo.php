<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>TODOアプリ</title>
    
</head>
    <link rel="stylesheet" href="...views/style.css">
<style>
         .completed {
            text-decoration: line-through;
            color: gray;
        }
        .due {
            font-size: 0.9em;
            color: #666;
        }
        /* Reset some default styles */
/* Reset some default styles */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

/* Base layout */


h1 {
    text-align: center;
    margin-bottom: 20px;
}

h2 {
    margin-top: 40px;
    margin-bottom: 10px;
    font-size: 1.4em;
    border-bottom: 2px solid #ccc;
    padding-bottom: 5px;
    max-width: 600px; /* Align with list width */
    margin-left: auto;
    margin-right: auto;
    display:flex;
    justify-content: center;
    color: #aa00b3ff;
    
}

/* Form for adding a TODO */
form {
    margin-bottom: 20px;
    text-align: center; /* Center the form elements */
}

input[type="text"],
input[type="date"] {
    padding: 8px;
    margin-right: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    /* Optional: make inputs a bit wider */
    width: 200px; 
}

button {
    padding: 8px 12px;
    background-color: #4CAF50;
    border: none;
    border-radius: 4px;
    color: white;
    cursor: pointer;
    font-weight: bold;
    transition: background-color 0.3s;
}

button:hover {
    background-color: #45a049;
}

/* Todo list container */
ul {
    list-style-type: none;
    padding: 0;
    max-width: 600px;
    margin: 0 auto; /* Center the list */
}

/* List Item styling */
li {
    background-color: white;
    margin-bottom: 10px;
    padding: 12px 15px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    /* Space between task description and action buttons */
    justify-content: flex-start; 
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

/* Completed task style */
.completed {
    text-decoration: line-through;
    color: gray !important; /* Ensure text color is gray */
}

/* Due date style */
.due,
li span.due {
    font-size: 0.85em;
    color: #999;
    /* Add space to the left of the due date */
    margin-left: 10px; 
    /* Prevent wrapping between task and due date */
    white-space: nowrap; 
}

/* Inline button forms to align action buttons */
li > form {
    display: inline;
    margin-left: 10px; /* Space between buttons */
}

/* Adjust button size for action forms */
li > form button {
    background-color: #2196F3; /* Blue for Complete/Incomplete */
    font-size: 0.85em;
    padding: 5px 8px;
    /* Add margin to separate the task text from the buttons */
    margin-left: 10px; 
}

li > form button:hover {
    background-color: #0b7dda;
}

/* Special button styling for Delete/Incomplete (if used) */
/* The provided PHP structure doesn't use the .completed-btn class, 
   but it's good practice to style the "Delete" button uniquely */
li > form:last-child button {
    background-color: #f44336; /* Red for Delete */
}

li > form:last-child button:hover {
    background-color: #d32f2f;
}

/* Filter links container */
div {
    display: flex;
    justify-content: center; /* Center the filter links */
    max-width: 600px;
    margin: 0px auto 20px auto; /* Center and add bottom margin */
}

/* Filter links styling */
div a {
    color: #007bff;
    text-decoration: none;
    padding: 0 8px; /* Spacing for the links */
}

div a:hover {
    text-decoration: underline;
}
</style>
<body>
    <h1>TODOリスト</h1>

    <!-- TODO追加フォーム -->
    <form action="/add" method="POST">
        <input type="text" name="task" placeholder="やることを入力" required>
        <input type="date" name="due_date">
        <button type="submit">追加</button>
    </form>

    <!-- <h2>やること一覧</h2> -->
    <h2>やること一覧</h2>

<!-- フィルターリンク -->
<div>
    <a href="/?filter=all">すべて</a> 
    <a href="/?filter=active">未完了</a> 
    <a href="/?filter=completed">完了済み</a>
</div>

<ul>
    <!-- ここにフィルター結果のTODOが並ぶ -->
</ul>
    <ul>
        
        <?php foreach ($todos as $todo): ?>
            <li class="<?= $todo['is_completed'] ? 'completed' : '' ?>">
                <?= htmlspecialchars($todo['task'], ENT_QUOTES, 'UTF-8') ?>

                <?php if ($todo['due_date']): ?>
                    <span class="due">（期限：<?= htmlspecialchars($todo['due_date'], ENT_QUOTES, 'UTF-8') ?>）</span>
                <?php endif; ?>
                

                <!-- 完了トグル -->
                <form action="/complete" method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                    <button type="submit">
                        <?= $todo['is_completed'] ? '未完了に戻す' : '完了' ?>
                    </button>
                </form>
                <form action="/edit" method="GET" style="display:inline;">
        <input type="hidden" name="id" value="<?= $todo['id'] ?>">
        <button type="submit">編集</button>
    </form>

                <!-- 削除 -->
                <form action="/delete" method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                    <button type="submit">削除</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>