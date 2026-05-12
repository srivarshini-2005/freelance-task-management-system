<%@ page contentType="text/html;charset=UTF-8" %>
<%
String msg = request.getParameter("message");
String reply = "Sorry, I didn't understand.";
if(msg != null){
    msg = msg.toLowerCase();
    if(msg.contains("post")) reply="Click 'Post a Project' to create a new project.";
    else if(msg.contains("hire")) reply="You can hire freelancers from proposals in 'My Projects'.";
    else if(msg.contains("proposal")) reply="Check proposals under 'My Projects'.";
    else if(msg.contains("track")) reply="Track progress using 'Project Progress'.";
    else if(msg.contains("contest")) reply="Create contests to get creative submissions.";
    else if(msg.contains("browse")) reply="Browse Projects to see available tasks.";
    else if(msg.contains("apply") || msg.contains("bid")) reply="Open a project and submit your proposal.";
    else if(msg.contains("accepted")) reply="Check 'Accepted Projects' for your tasks.";
    else if(msg.contains("payment")) reply="Payments are released after project completion.";
    else if(msg.contains("profile")) reply="Update your profile to attract clients.";
    else if(msg.contains("hello")) reply="Hello 👋 Welcome to Skillaura!";
    else if(msg.contains("help")) reply="Ask about posting, browsing, applying, hiring, or profile.";
}
out.print(reply);
%>