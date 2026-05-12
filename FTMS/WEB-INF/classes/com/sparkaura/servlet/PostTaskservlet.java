package com.sparkaura.servlet;

import java.io.*;
import java.sql.*;
import javax.servlet.*;
import javax.servlet.http.*;

public class PostTaskservlet extends HttpServlet {

    private final String url = "jdbc:oracle:thin:@localhost:1521/XEPDB1";
    private final String dbUser = "FTMS";
    private final String dbPass = "1234";
    protected void doGet(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        handleRequest(request, response);
    }

    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        handleRequest(request, response);
    }

    private void handleRequest(HttpServletRequest request, HttpServletResponse response)
        throws IOException {

    String action = request.getParameter("action");

    HttpSession session = request.getSession(false);
    if (session == null || session.getAttribute("currentUser") == null) {
        response.sendRedirect("login.jsp");
        return;
    }

    String username = (String) session.getAttribute("currentUser");

    if (action == null) {
        response.sendRedirect("dashboard.jsp");
        return;
    }

    try {
        Class.forName("oracle.jdbc.driver.OracleDriver");
        Connection conn = DriverManager.getConnection(url, dbUser, dbPass);

        if ("add".equals(action)) {

            String title = request.getParameter("title");
            String description = request.getParameter("description");
            String category = request.getParameter("category");
            String budget = request.getParameter("budget");
            String deadline = request.getParameter("deadline");

            if (title == null || description == null ||
                budget == null || deadline == null ||
                budget.isEmpty() || deadline.isEmpty()) {

                response.sendRedirect("dashboard.jsp");
                return;
            }

            String sql = "INSERT INTO tasks (id, username, title, description, category, budget, deadline) "
                       + "VALUES (tasks_seq.NEXTVAL, ?, ?, ?, ?, ?, ?)";

            PreparedStatement pst = conn.prepareStatement(sql);
            pst.setString(1, username);
            pst.setString(2, title);
            pst.setString(3, description);
            pst.setString(4, category);
            pst.setDouble(5, Double.parseDouble(budget));
            pst.setDate(6, java.sql.Date.valueOf(deadline));

            pst.executeUpdate();
            pst.close();
        }

        else if ("delete".equals(action)) {

            String idParam = request.getParameter("id");  

            if (idParam == null || idParam.isEmpty()) {  
                response.sendRedirect("MyTasks.jsp");  
                return;  
            }  

            int id = Integer.parseInt(idParam);    
            String deleteBids = "DELETE FROM bids WHERE task_id=?";
            PreparedStatement pstBids = conn.prepareStatement(deleteBids);
            pstBids.setInt(1, id);
            pstBids.executeUpdate();
            pstBids.close();   
            String sql = "DELETE FROM tasks WHERE id=? AND username=?";
            PreparedStatement pst = conn.prepareStatement(sql);
            pst.setInt(1, id);
            pst.setString(2, username);
            pst.executeUpdate();
            pst.close();
        }
        else if ("update".equals(action)) {

            String idParam = request.getParameter("id");
            String title = request.getParameter("title");
            String description = request.getParameter("description");
            String category = request.getParameter("category");
            String budget = request.getParameter("budget");
            String deadline = request.getParameter("deadline");

            if (idParam == null || idParam.isEmpty() ||
                budget == null || budget.isEmpty() ||
                deadline == null || deadline.isEmpty()) {

                response.sendRedirect("MyTasks.jsp");
                return;
            }

            int id = Integer.parseInt(idParam);

            String sql = "UPDATE tasks SET title=?, description=?, category=?, budget=?, deadline=? "
                       + "WHERE id=? AND username=?";

            PreparedStatement pst = conn.prepareStatement(sql);
            pst.setString(1, title);
            pst.setString(2, description);
            pst.setString(3, category);
            pst.setDouble(4, Double.parseDouble(budget));
            pst.setDate(5, java.sql.Date.valueOf(deadline));
            pst.setInt(6, id);
            pst.setString(7, username);

            pst.executeUpdate();
            pst.close();
        }

        conn.close();
        response.sendRedirect("MyTasks.jsp");

    } catch (Exception e) {
        e.printStackTrace();
        response.getWriter().println("Error: " + e.getMessage());
    }
}

}
