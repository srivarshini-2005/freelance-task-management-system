package com.sparkaura.servlet;

import java.io.*;
import java.sql.*;
import java.text.SimpleDateFormat;
import java.util.Date;
import javax.servlet.*;
import javax.servlet.http.*;
import java.net.URLEncoder;

public class LoginServlet extends HttpServlet {

    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        String email = request.getParameter("email");
        String pass  = request.getParameter("password");

        response.setContentType("text/html");
        PrintWriter out = response.getWriter();

        HttpSession session = request.getSession();

        String loginTime = new SimpleDateFormat("dd-MM-yyyy HH:mm:ss")
                .format(new Date());

    
        if(email.equalsIgnoreCase("admin@gmail.com") && pass.equals("admin123")){

            session.setAttribute("currentUser", email);
            session.setAttribute("loginTime", loginTime);

            Cookie roleCookie = new Cookie("role", "Admin");
            roleCookie.setMaxAge(60*60*24);
            roleCookie.setPath("/");
            response.addCookie(roleCookie);

            out.println("<script>");
            out.println("alert('Admin Login Successful');");
            out.println("window.location='http://localhost/FTMS_PHP/admin_dashboard.php';");
            out.println("</script>");
            return;
        }

        try {

            Class.forName("oracle.jdbc.driver.OracleDriver");
            Connection conn = DriverManager.getConnection(
                "jdbc:oracle:thin:@localhost:1521/XEPDB1", "FTMS", "1234"
            );

            String sql = "SELECT name, role FROM users1 WHERE TRIM(LOWER(email))=? AND TRIM(password)=?";
            PreparedStatement pst = conn.prepareStatement(sql);

            pst.setString(1, email.trim().toLowerCase());
            pst.setString(2, pass.trim());

            ResultSet rs = pst.executeQuery();

            if (rs.next()) {

                String name = rs.getString("name");
                String role = rs.getString("role").trim();

           
                Cookie nameCookie = new Cookie("name", URLEncoder.encode(name, "UTF-8"));
                nameCookie.setMaxAge(60*60*24);
                nameCookie.setPath("/");
                response.addCookie(nameCookie);

                Cookie roleCookie = new Cookie("role", URLEncoder.encode(role, "UTF-8"));
                roleCookie.setMaxAge(60*60*24);
                roleCookie.setPath("/");
                response.addCookie(roleCookie);

                Object lastTime = session.getAttribute("loginTime");

                if(lastTime != null){
                    session.setAttribute("lastLoginTime", lastTime);
                }

                session.setAttribute("currentUser", email);
                session.setAttribute("loginTime", loginTime);

                out.println("<script>");
                out.println("alert('Login Successful');");
                out.println("window.location='dashboard.jsp';");
                out.println("</script>");

            } else {

                out.println("<script>");
                out.println("alert('Invalid Email or Password');");
                out.println("window.location='login.jsp';");
                out.println("</script>");
            }

            rs.close();
            pst.close();
            conn.close();

        } catch (Exception e) {
            out.println("<h3>Error: " + e.getMessage() + "</h3>");
        }
    }
}