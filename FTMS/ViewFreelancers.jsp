<%@ page import="java.sql.*" %>
<%@ page contentType="text/html; charset=UTF-8" %>

<%
response.setContentType("text/html;charset=UTF-8");
response.setCharacterEncoding("UTF-8");

String url = "jdbc:oracle:thin:@localhost:1521/XEPDB1";
String dbUser = "FTMS";
String dbPass = "1234";

String taskId = request.getParameter("taskId");
String acceptId = request.getParameter("acceptId");

if(taskId == null || taskId.trim().equals("")){
    out.println("Invalid Task ID");
    return;
}

Class.forName("oracle.jdbc.driver.OracleDriver");
Connection conn = DriverManager.getConnection(url, dbUser, dbPass);

if(acceptId != null){
    String updateSql = "UPDATE bids SET status='ACCEPTED' WHERE id=?";
    PreparedStatement upst = conn.prepareStatement(updateSql);
    upst.setInt(1, Integer.parseInt(acceptId));
    upst.executeUpdate();
    upst.close();
}

String sql = "SELECT id, bid_amount, proposal, bid_date, fuser, NVL(status,'PENDING') status " +
             "FROM bids WHERE task_id=? ORDER BY bid_date DESC";

PreparedStatement pst = conn.prepareStatement(sql);
pst.setInt(1, Integer.parseInt(taskId));
ResultSet rs = pst.executeQuery();
%>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Freelancer Bids - Skillaura</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#f3f3f3;
}
header{
    background:#6b24b2;
    color:white;
    padding:15px 30px;
}
.container{
    padding:30px;
}
.card{
    background:white;
    padding:20px;
    margin-bottom:15px;
    border-radius:10px;
    box-shadow:0 3px 8px rgba(0,0,0,0.1);
    border-left:5px solid #6b24b2;
}
button{
    background:#6b24b2;
    color:white;
    border:none;
    padding:8px 15px;
    border-radius:6px;
    cursor:pointer;
}
button:hover{
    background:#4e1c85;
}
.status{
    font-weight:bold;
}
.accepted{
    color:green;
}
</style>
</head>

<body>

<header>
    <h2>✨ Skillaura - Freelancer Bids <a href="http://localhost:8080/FTMS/dashboard.jsp" style="margin-left:15px;font-size:20px;text-decoration:none;color:white;">🏠</a></h2>
</header>

<div class="container">

<%
boolean hasData = false;

while(rs.next()){
    hasData = true;
%>

<div class="card">
    <p><b>Freelancer:</b> 
        <%= rs.getString("fuser") != null ? rs.getString("fuser") : "Unknown" %>
    </p>

    <p><b>Bid Amount:</b> ₹<%= rs.getDouble("bid_amount") %></p>

    <p><b>Proposal:</b> <%= rs.getString("proposal") %></p>

    <p><b>Date:</b> <%= rs.getTimestamp("bid_date") %></p>

    <p class="status">
        <b>Status:</b> 
        <span class="<%= "ACCEPTED".equals(rs.getString("status")) ? "accepted" : "" %>">
            <%= rs.getString("status") %>
        </span>
    </p>

    <% if(!"ACCEPTED".equals(rs.getString("status"))){ %>
        <form method="get">
            <input type="hidden" name="taskId" value="<%= taskId %>">
            <input type="hidden" name="acceptId" value="<%= rs.getInt("id") %>">
            <button type="submit">Accept</button>
        </form>
    <% } %>

</div>

<%
}

if(!hasData){
%>
    <h3>No bids available for this task.</h3>
<%
}

rs.close();
pst.close();
conn.close();
%>

</div>
</body>
</html>