<%@ page contentType="text/html; charset=UTF-8" %>
<%@ page pageEncoding="UTF-8" %>
<!DOCTYPE HTML>
<html>
<head>
  <meta charset="UTF-8">
  <title>Signup</title>

  <script>
    
    function selectRole(role) {

      var user = {
        userRole: role
      };

      document.getElementById("signupForm").style.display = "block";
      document.getElementById("role").value = role;

      if (role === "Freelancer") {
        document.getElementById("freelancerFields").style.display = "block";
        document.getElementById("clientFields").style.display = "none";
      } else {
        document.getElementById("clientFields").style.display = "block";
        document.getElementById("freelancerFields").style.display = "none";
      }
    }
    function validateForm() {
      var fields = ["name","contact","email","pass"];
      for (var i = 0; i < fields.length; i++) {
        if (document.getElementById(fields[i]).value === "") {
          alert("All fields are required");
          return false;
        }
      }

    var password = document.getElementById("pass").value.trim();
    if (password.length < 8) {
        alert("Password must be at least 8 characters");
        return false;
    }

    if (!/[A-Z]/.test(password)) {
        alert("Password must contain at least one uppercase letter");
        return false;
    }

    if (!/[a-z]/.test(password)) {
        alert("Password must contain at least one lowercase letter");
        return false;
    }

    if (!/[0-9]/.test(password)) {
        alert("Password must contain at least one number");
        return false;
    }

    alert("Signup Successful!");
    return true;
    }
  </script>

</head>

<body style="margin:0; font-family:Arial; background-color:#f5effc;">

  <div style="background-color:#6b24b2; padding:6px;">
    <h2 style="color:white;font-family: Viner Hand ITC ;font-size: 25px;">✨ Skillaura</h2>
  </div>
  <br>
  <div style="width:400px; margin:10px auto; background:#dec5f8; padding:25px;border-radius: 8px;box-shadow:0 0 4px #c592fc;">
    <h2>Choose how you want to use the platform</h2>
    
    <table width = 100% cellspacing ="0">
      <tr>
    <td><button type="button" onclick="selectRole('Freelancer')" style="font-size:20px; width:90%; background:#6b09b1; color:white;">
      Work as Freelancer
    </button></td>
    <td>
    <button type="button" onclick="selectRole('Client')" style="font-size:20px; width:90%; background:#6b09b1; color:white;">
      Hire a Freelancer
    </button></td>
    </tr>
    </table>
  </div>
  
  <div id="signupForm" style="display:none; width:400px; margin:auto; background:rgb(218, 204, 233); padding:20px;box-shadow:0 0 4px #c691ff;border-radius: 8px;">
  
    <h2>Signup</h2>
    
    <form  onsubmit="return validateForm()" method="post"  novalidate action="signupaction.jsp">

      <input type="hidden" id="role" name="role">
      <table width ="100 %" cellspacing ="10">
        <tr>
         <td>Name:<br>
          <input type="text" id="name" name="name"><br><br></td>
    
          <td>Contact:<br>
          <input type="text" id="contact" name="contact"><br><br></td>
        </tr>
          <tr> 
            <td>Email:<br>
             <input type="test" id="email" name="email"><br><br></td>
  
            <td> Password:<br>
             <input type="password" id="pass" name="pass"><br><br>
             </td>
            
          </tr>

      </table>
      <table width="100%" cellspacing="5">
        <tr id="freelancerFields" style="display:none;">
          <td colspan="2">
            Skill:<br>
            <input type="text" style="width:98%;">
          </td>
        </tr>

        <tr id="clientFields" style="display:none;">
          <td colspan="2">
            Company Name :<br>
            <input type="text" style="width:98%;">
          </td>
        </tr>
      </table>
      <br>
      <input type="submit" value="Sign Up" style="background:#6b09b1; color:white; padding:10px; width:100%;border-radius: 8px;">
    </form>
  </div>

</body>
</html>


