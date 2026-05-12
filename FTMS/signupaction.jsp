<%@ page import="javax.servlet.http.Cookie, java.net.URLEncoder" %>
<%@ page import="java.sql.*" %>
<%

    String name = request.getParameter("name");
    String contact = request.getParameter("contact");
    String email = request.getParameter("email");
    String pass = request.getParameter("pass");
    String role = request.getParameter("role");
    String skill = request.getParameter("skill");      
    String company = request.getParameter("company");  
    if(name == null) name = "User";
    if(role == null) role = "Member";
    String skillOrCompany = "";
    if(role.equalsIgnoreCase("Freelancer")) {
        skillOrCompany = skill != null ? skill : "";
    } else if(role.equalsIgnoreCase("Client")) {
        skillOrCompany = company != null ? company : "";
    }

    String url = "jdbc:oracle:thin:@localhost:1521/XEPDB1"; 
    String dbUser = "FTMS";
    String dbPass = "1234";

    try {
       
        Class.forName("oracle.jdbc.driver.OracleDriver");
        Connection conn = DriverManager.getConnection(url, dbUser, dbPass);
        String sql = "INSERT INTO users1(name, contact, email, password, role, skill_or_company) VALUES(?,?,?,?,?,?)";
        PreparedStatement pst = conn.prepareStatement(sql);

        pst.setString(1, name);
        pst.setString(2, contact);
        pst.setString(3, email);
        pst.setString(4, pass);
        pst.setString(5, role);
        pst.setString(6, skillOrCompany);

        int i = pst.executeUpdate(); 

        pst.close();
        conn.close();

        if(i > 0){
         
            String encName = URLEncoder.encode(name, "UTF-8");
            String encRole = URLEncoder.encode(role, "UTF-8");

            Cookie nameCookie = new Cookie("name", encName);
            Cookie roleCookie = new Cookie("role", encRole);

            nameCookie.setPath("/");
            roleCookie.setPath("/");

            nameCookie.setMaxAge(60*60*24);  
            roleCookie.setMaxAge(60*60*24);

            response.addCookie(nameCookie);
            response.addCookie(roleCookie);
            
            session = request.getSession(true);

           session.setAttribute("currentUser", email);

           java.text.SimpleDateFormat sdf = new java.text.SimpleDateFormat("dd-MM-yyyy HH:mm:ss");
           String loginTime = sdf.format(new java.util.Date());

           session.setAttribute("loginTime", loginTime);
           session.setAttribute("lastUser", null);
           session.setAttribute("lastLoginTime", null);
           
            response.sendRedirect("dashboard.jsp"); 
        } else {
            out.println("<h3>Signup Failed!</h3>");
        }

    } catch(Exception e){
        out.println("<h3>Error: "+e.getMessage()+"</h3>");
        e.printStackTrace();
    }
%>

