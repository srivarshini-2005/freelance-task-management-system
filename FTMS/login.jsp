<%@ page import="java.sql.*" %>
<%@ page contentType="text/html;charset=UTF-8" language="java" %>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Login - Skillaura</title>
  <link rel="stylesheet" href="login.css">
  <script>
    function validateLogin(){
      var email = document.getElementById("email").value.trim();
      var password = document.getElementById("password").value.trim();
      if(email === "" || password === ""){
        alert("All fields are required");
        return false;
      }
      return true;
    }
  </script>
</head>
<body>

<div class="header">
  <h2 style = "font-family: Viner Hand ITC ;">✨ Skillaura</h2>
</div>

<div class="container">
  <div class="image-box">
    <img src="images/freelance.png" alt="Skillaura">
  </div>

  <div class="login-box">
    <h2>Login</h2><br>

    <form method="post" onsubmit="return validateLogin()" action = "login">
      Email:<br><br>
      <input type="email" name="email" id="email" required><br><br><br>
      Password:<br><br>
      <input type="password" name="password" id="password" required><br><br><br><br>
      <input type="submit" value="Login">
    </form>
  </div>
</div>

</body>
</html>
