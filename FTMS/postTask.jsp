<%@ page contentType="text/html; charset=UTF-8" %>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Post a Task - Skillaura</title>

<style>
body{
    margin:0;
    font-family:Arial, sans-serif;
    background:#f3f3f3;
}

.container{
    display:flex;
    height:100vh;
}


.right{
    width:50%;
    background:rgb(245, 245, 245);
    padding:40px;
}

.right h2{
    color:#6b24b2;
    margin-bottom:10px;
}

.right p{
    color:#555;
    font-size:14px;
}

input, textarea, select{
    width:100%;
    padding:12px;
    margin-top:12px;
    border-radius:6px;
     outline-color: #9534da;
    border:2px solid #b68bf3;
    font-size:14px;
}

textarea{
    resize:none;
}

button{
    margin-top:20px;
    width:100%;
    padding:14px;
    background:#6b24b2;
    color:white;
    border:none;
    border-radius:6px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#520e8a;
}


.left{
    width:50%;
    background:url("images/client3.png") no-repeat center center;
    background-size:cover;
}
</style>
</head>

<body>

<div class="container">
    
    <div class="left">
    </div>


  
    <div class="right">
        <h2>✔️ Post a New Task</h2>
        <p>Describe your project clearly to get the best freelancers.</p>

         <form action="postTask" method="post">

    <input type="hidden" name="action" value="add">

    <input type="text" name="title" placeholder="Project Title" required><br><br>

    <textarea name="description" rows="5"
        placeholder="Project Description (Explain requirements clearly)" required></textarea><br><br>

    <select name="category">
        <option>Select Category</option>
        <option>Web Development</option>
        <option>App Development</option>
        <option>UI / UX Design</option>
        <option>Content Writing</option>
        <option>Digital Marketing</option>
    </select><br><br>

    <input type="number" name="budget" placeholder="Budget (₹)" required><br><br>

    <input type="date" name="deadline" required><br><br>

    <button type="submit">Post Task</button>

</form>

    </div>

</div>

</body>
</html>


