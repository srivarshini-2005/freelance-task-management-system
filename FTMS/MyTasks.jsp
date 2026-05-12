<%@ page import="java.sql.*" %>
<%@ page contentType="text/html; charset=UTF-8" %>

<%
String name = "User";
String role = "Member";

Cookie[] cookies = request.getCookies();
if(cookies != null){
    for(Cookie c : cookies){
        if("name".equals(c.getName())){
            name = java.net.URLDecoder.decode(c.getValue(), "UTF-8");
        }
        if("role".equals(c.getName())){
            role = java.net.URLDecoder.decode(c.getValue(), "UTF-8");
        }
    }
}

 session = request.getSession(false);
if(session == null || session.getAttribute("currentUser") == null){
    response.sendRedirect("login.jsp");
    return;
}

String currentUser = (String) session.getAttribute("currentUser");
String editId = request.getParameter("editId");
%>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>My Projects - Skillaura</title>

<style>
body{margin:0;font-family:Arial;background:#f3f3f3;}
header{background:#6b24b2;color:white;padding:15px 30px;display:flex;justify-content:space-between;align-items:center;}
header a{color:white;text-decoration:none;margin-left:15px;font-weight:bold;}

.container{display:flex;padding:20px;gap:20px;}
.left{width:20%;background:white;padding:20px;border-radius:8px;height:fit-content;}
.left h3{color:#6b24b2;margin-top:0;}
.left a{display:block;margin-top:10px;background:#6b24b2;color:white;padding:10px;text-align:center;border-radius:5px;text-decoration:none;}
.left a:hover{background:#520e8a;}

.center{width:75%;}

.task-card{
    background:white;
    padding:20px;
    border-radius:12px;
    margin-bottom:20px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
    border-left:6px solid #6b24b2;
}

.task-card h3{margin:0 0 8px 0;color:#6b24b2;}
.task-card p{margin:5px 0;color:#555;font-size:14px;}

input, textarea{
    width:100%;
    padding:8px;
    margin:6px 0;
    border-radius:6px;
    border:1px solid #ccc;
}

button{
    padding:8px 14px;
    border:none;
    border-radius:6px;
    font-weight:bold;
    cursor:pointer;
}

.edit-btn{background:#e2caff;color:#4a148c;}
.delete-btn{background:#ffdddd;color:#b00020;}
.save-btn{background:#6b24b2;color:white;}
.cancel-btn{background:#ccc;}

.no-task{
    text-align:center;
    margin-top:120px;
    font-size:22px;
    color:#6b24b2;
    font-weight:bold;
}
</style>
</head>

<body>

<header>
    <h2>✨ Skillaura</h2>
    <div>
        Welcome, <b><%= name %></b>
        <a href="dashboard.jsp">Dashboard</a>
        <a href="website.html">Logout</a>
    </div>
</header>

<div class="container">

<div class="left">
    <h3>Quick Actions</h3>
    <a href="postTask.jsp">Post a Project</a>
    <a href="MyTasks.jsp">My Projects</a>
    <a href="http://localhost/FTMS_PHP/viewbids.php?username=<%= currentUser%>">Project Progress</a>
</div>

<div class="center">

<%
String url = "jdbc:oracle:thin:@localhost:1521/XEPDB1";
String dbUser = "FTMS";
String dbPass = "1234";

Connection conn = null;
PreparedStatement pst = null;
ResultSet rs = null;

boolean hasTask = false;

try{
    Class.forName("oracle.jdbc.driver.OracleDriver");
    conn = DriverManager.getConnection(url, dbUser, dbPass);

    String sql = "SELECT * FROM tasks WHERE username=? ORDER BY posted_at DESC";
    pst = conn.prepareStatement(sql);
    pst.setString(1, currentUser);
    rs = pst.executeQuery();

    while(rs.next()){
        hasTask = true;
        String id = String.valueOf(rs.getInt("id"));
        boolean isEdit = editId != null && editId.equals(id);
%>

<div class="task-card">

<% if(isEdit){ %>

<form action="postTask" method="post">
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="<%= id %>">

    <input type="text" name="title" value="<%= rs.getString("title") %>" required>

    <textarea name="description" rows="4" required><%= rs.getString("description") %></textarea>

    <input type="text" name="category" value="<%= rs.getString("category") %>" required>

    <input type="number" name="budget" value="<%= rs.getDouble("budget") %>" required>

    <input type="date" name="deadline"
           value="<%= rs.getDate("deadline") != null ? rs.getDate("deadline").toString() : "" %>" required>

    <button type="submit" class="save-btn">Save</button>
    <a href="MyTasks.jsp"><button type="button" class="cancel-btn">Cancel</button></a>
</form>

<% } else { %>

<h3><%= rs.getString("title") %></h3>
<p><b>Category:</b> <%= rs.getString("category") %></p>
<p><b>Description:</b> <%= rs.getString("description") %></p>
<p><b>Budget:</b> ₹<%= rs.getDouble("budget") %></p>
<p><b>Deadline:</b> <%= rs.getDate("deadline") %></p>

<a href="ViewFreelancers.jsp?taskId=<%= id %>">
    <button class="save-btn">View Freelancers</button>
</a>


<a href="MyTasks.jsp?editId=<%= id %>">
    <button class="edit-btn">Edit</button>
</a>

<form action="postTask" method="post" style="display:inline;">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id" value="<%= id %>">
    <button type="submit" class="delete-btn"
        onclick="return confirm('Are you sure you want to delete this project?');">
        Delete
    </button>
</form>

<% } %>

</div>

<%
    }

    if(!hasTask){
%>
    <div class="no-task">
        No tasks posted yet 🚀
    </div>
<%
    }

}catch(Exception e){
    out.println("Error: " + e.getMessage());
}finally{
    if(rs!=null) rs.close();
    if(pst!=null) pst.close();
    if(conn!=null) conn.close();
}
%>

</div>
</div>

</body>
</html>
