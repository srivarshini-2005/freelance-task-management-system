<%@ page contentType="text/html; charset=UTF-8" %>  
<%@ page pageEncoding="UTF-8" %>  
<%@ page import="javax.servlet.http.Cookie, java.net.URLDecoder, java.util.Random" %>  

<%! 
    public String getGreeting(String role) {
        if ("Client".equalsIgnoreCase(role)) {
            return "✡️ Post projects and hire top talent!";
        } else {
            return "✡️ Explore projects and grow your career!";
        }
    }
%>


<%
String name = "User";
String role = "Member";

Cookie[] cookies = request.getCookies();

if(cookies != null){
    for(Cookie c : cookies){
        if("name".equals(c.getName())){
            name = URLDecoder.decode(c.getValue(), "UTF-8");
        }
        if("role".equals(c.getName())){
            role = URLDecoder.decode(c.getValue(), "UTF-8");
        }
    }
}

session = request.getSession(false);

String sessionId = session.getId();
String currentUser = (String) session.getAttribute("currentUser");
String currentLoginTime = (String) session.getAttribute("loginTime");
String lastUser = (String) session.getAttribute("lastUser");
String lastLoginTime = (String) session.getAttribute("lastLoginTime");
String visitCookieName = "visitCount_" + name.replaceAll("\\s+","_");
int visitCount = 1;

Cookie[] visitCookies = request.getCookies();

if (visitCookies != null) {
    for (Cookie c : visitCookies) {
        if (visitCookieName.equals(c.getName())) {
            visitCount = Integer.parseInt(c.getValue()) + 1;
        }
    }
}

Cookie visitCookie = new Cookie(visitCookieName, String.valueOf(visitCount));
visitCookie.setMaxAge(60*60*24*30);
visitCookie.setPath("/");

response.addCookie(visitCookie);

    Random r = new Random();
    int avgresponse = r.nextInt(3)+1;
%>  
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard - Sparkaura</title>
<style>
body{
    margin:0;
    font-family:Arial,sans-serif;
    background:#f3f3f3;
}

header{
    background:#6b24b2;
    color:white;
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    font-family: Viner Hand ITC ;
    box-shadow:0 2px 5px rgba(0,0,0,0.2);
}
header a{
    color:white;
    text-decoration:none;
    margin-left:15px;
    font-weight:bold;
}

.container{
    display:flex;
    padding:20px;
    gap:20px;
}

.left{
    width:20%;
    background:rgb(248, 244, 253);
    padding:20px;
    border-radius:8px;
    height:fit-content;
}
.left h3{color:#6b24b2; margin-top:0;}
.left a{
    display:block;
    margin-top:10px;
    background:#6b24b2;
    color:white;
    padding:10px;
    text-align:center;
    border-radius:5px;
    text-decoration:none;
    transition:0.2s;
}
.left a:hover{background:#520e8a;}
.left .role-desc{
    margin-top:15px;
    background:#e2caff;
    border-radius:8px;
    padding:10px;
    font-size:14px;
    line-height:1.5;
    text-align:center;
}
.left .role-img{
    width:100%;
    height:350px;
    border-radius:8px;
    background: url('images/freelance1.png') no-repeat center center;
    background-size: cover;
}

.center{
    width:55%;
    max-height:90vh;
    overflow-y:auto;
}
.feed-card{
    background:white;
    padding:20px;
    border-radius:8px;
    margin-bottom:15px;
    display:flex;
    gap:15px;
    align-items:flex-start;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}
.feed-card img{
    width:120px;
    height:80px;
    border-radius:5px;
    object-fit:cover;
}
.feed-card-content{
    flex:1;
}
.feed-card-content h4{
    margin:0 0 5px 0;
    color:#6b24b2;
}
.feed-card-content p{
    margin:0 0 5px 0;
    font-size:14px;
    line-height:1.5;
}
.feed-card-content span{
    font-size:12px;
    color:#555;
}

.right{
    width:20%;
}
.right-img{
    width:100%;
    height:300px;
    margin-top:10px;
    background-size: cover;
}
.stat{
    background: #e2caff;
    padding:10px;
    border-radius:8px;
    text-align:center;
    margin-bottom:15px;
    position:relative;
}
.stat h3{margin:0; color:#6b24b2;}
.stat p{font-size:22px; font-weight:bold; margin:5px 0;}

.center::-webkit-scrollbar{width:8px;}
.center::-webkit-scrollbar-thumb{background:#6b24b2;border-radius:4px;}
</style>
</head>
<script>
    setTimeout(function(){
        document.getElementById("postmessage").style.display = "none";
    }, 3000);
</script>
<body>

<header>
    <h2 >✨ Skillaura</h2>
    <div style = "font-family: sans-serif ;font-size: 18px";>
        Welcome, <b><%= name %></b> | Role: <%= role %>
        <a href="website.html">Logout</a>
        <a href="http://localhost/FTMS_PHP/profile.php?username=<%= currentUser%>">Profile</a>
    </div>
</header>
<div class="container">


<div class="left">
    <h3>Quick Actions</h3>
    <% if("Client".equalsIgnoreCase(role)){ %>
        <a href="postTask.jsp">Post a Project</a>
        <a href="MyTasks.jsp">My Projects</a>
        <a href="http://localhost/FTMS_PHP/viewbids.php?username=<%= currentUser%>">Project Progress</a>
    <% } else { %>
        <a href="http://localhost/FTMS_PHP/browseProjects.php?username=<%= currentUser%>">Browse Projects</a>
        <a href="http://localhost/FTMS_PHP/FreelancerProjects.php?username=<%= currentUser%>">Accepted Projects</a>
        <a href="#">My Applications</a>
    <% } %>
    <div class="role-desc">
        <% if("Client".equalsIgnoreCase(role)){ %>
            Manage projects, review proposals, hire top freelancers, track deadlines, and communicate efficiently.
        <% } else { %>
            Browse projects, participate in contests, apply to tasks, and increase your visibility to clients.
        <% } %>
    </div>
    <div class="role-img"></div>
</div>


<div class="center">
<% if(request.getAttribute("postMsg") != null){ %>
    <div id = "postmessage" style="
        background:#e9d6ff;
        border-left:6px solid #6b24b2;
        padding:15px;
        margin-bottom:15px;
        border-radius:8px;
        font-weight:bold;
        color:#4a148c;
    ">
        <%= request.getAttribute("postMsg") %>
    </div>
<% } %>

<% if("Freelancer".equalsIgnoreCase(role)){ %>

 <div class="feed-card">
        <img src="images/website1.png" alt="Website Project">
        <div class="feed-card-content">
            <h4>Business Website Development</h4>
            <p>Build a responsive business website with HTML, CSS, JavaScript. Backend integration with PHP or Node.js. Client wants a modern UI, responsive design, and fast loading.</p>
            <span>Skills: HTML, CSS, JS | Budget: ₹18,000</span>
        </div>
    </div>

    <div class="feed-card">
        <img src="images/logo1.png" alt="Logo Design">
        <div class="feed-card-content">
            <h4>Startup Logo Design</h4>
            <p>Create a modern, memorable logo for a new startup. Include brand colors and typography suggestions. Multiple revisions expected.</p>
            <span>Design Contest | Prize: ₹6,000</span>
        </div>
    </div>
 
    <div class="feed-card">
        <img src="images/app.png" alt="Mobile App UI">
        <div class="feed-card-content">
            <h4>Food Delivery App UI</h4>
            <p>Design user-friendly Android app UI screens. Must provide Figma or Adobe XD files with interactive prototypes. Focus on usability and clean design.</p>
            <span>Skills: UI/UX, Figma | Budget: ₹22,000</span>
        </div>
    </div>

    <div class="feed-card">
        <img src="images/blog.png" alt="Content Writing">
        <div class="feed-card-content">
            <h4>SEO Blog Writing</h4>
            <p>Write SEO-optimized articles for a tech blog. Research topics, structure content well, and maintain readability for online audience.</p>
            <span>Skills: Writing | Budget: ₹8,000</span>
        </div>
    </div>

    <div class="feed-card">
        <img src="images/appdev.png" alt="App Development">
        <div class="feed-card-content">
            <h4>Cross-Platform App Development</h4>
            <p>Develop a Flutter app integrated with API. Deliver smooth performance on both Android and iOS, implement state management and UI animations.</p>
            <span>Skills: Flutter, API Integration | Budget: ₹25,000</span>
        </div>
    </div>




<% } else { %>

    <div class="feed-card">
        <img src="images/dashboard.png" alt="Welcome">
        <div class="feed-card-content">
            <h4>Welcome to Sparkaura</h4>
            <p>Post your projects and connect with millions of skilled freelancers worldwide. Describe your requirements clearly to get quality proposals and ensure timely delivery.</p>
            <span>Trusted by professionals globally</span>
        </div>
    </div>
    
    <div class="feed-card">
        <img src="images/guide.png" alt="Guide">
        <div class="feed-card-content">
            <h4>How Posting a Project Helps</h4>
            <p>Receive multiple freelancer proposals, compare skills, timelines, and hire the best fit. You can manage applications, edit project details, and track milestones easily.</p>
        </div>
    </div>

    <div class="feed-card">
        <img src="images/next.png" alt="Next Steps">
        <div class="feed-card-content">
            <h4>Next Steps</h4>
            <p>Click <b>Post a Project</b> to get started. Freelancers will apply once your project is live. Track, communicate, and complete projects efficiently.</p>
        </div>
    </div>

    <div class="feed-card">
        <img src="images/project.png" alt="Project Tips">
        <div class="feed-card-content">
            <h4>Project Management Tips</h4>
            <p>Break projects into milestones, set clear deadlines, provide detailed requirements, and review freelancer proposals carefully to ensure successful outcomes.</p>
        </div>
    </div>

    <div class="feed-card">
        <img src="images/contest.png" alt="Client Contests">
        <div class="feed-card-content">
            <h4>Contests & Promotions</h4>
            <p>Engage freelancers via contests to get creative options and innovative solutions. Reward top submissions and boost your project visibility.</p>
        </div>
    </div>

<% } %>
</div>


<div class="right">
   
    <p style="color:#6b24b2;font-size: large;">
    <%= getGreeting(role) %>
    </p>

    <div class ="right-img">
        <img src="images/freelancerr2.png" alt="freelance" style="width: 100%;">
    </div>
  
    <div class="stat">
        <h3>Average response time(hrs)</h3>
        <p><%= avgresponse%></p>
        
    </div>
    <div style="background:linear-gradient(135deg,#e2caff,#f5e6ff);padding:14px;border-radius:12px;font-size:13px;margin-top:15px;box-shadow:0 2px 8px rgba(0,0,0,0.08);">

    <h4 style="margin:0 0 10px 0;text-align: center;">Your Activity</h4>

    <p style="margin:4px 0;">
    <b>Session ID:</b> <%= sessionId.substring(0,8) %>...
    </p>

     <p style="margin:4px 0;">
       <b>Current User:</b> <%= currentUser %>
     </p>

    <p style="margin:4px 0;">
    <b>Login Time:</b> <%= currentLoginTime %>
    </p>

    <p style="margin:4px 0;">
    <b>Last Login:</b> <%= lastLoginTime != null ? lastLoginTime : "First Login" %>
    </p>

    <p style="margin:4px 0;">
    <b>Visits:</b> <%= visitCount %>
    </p>

</div>
   
</div>

</div>
<style>

#chatBtn {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 55px;
    height: 55px;
    background: #3f0875;
    color: white;
    border-radius: 50%;
    font-size: 25px;
    text-align: center;
    line-height: 55px;
    cursor: pointer;
    box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    z-index: 1000;
}

#chatBox {
    position: fixed;
    bottom: 80px;
    right: 20px;
    width: 300px;
    max-height: 350px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
    display: none;
    flex-direction: column;
    overflow: hidden;
    z-index: 1000;
    font-family: Arial, sans-serif;
}

#chatHeader {
    background: #451674;
    color: white;
    padding: 10px;
    text-align: center;
    font-weight: bold;
    cursor: pointer;
}

#chatBody {
    flex: 1;
    padding: 10px;
    overflow-y: auto;
    background: #f4f4f4;
    font-size: 14px;
}

#chatInput {
    display: flex;
    border-top: 1px solid #ddd;
}
#chatInput input {
    flex: 1;
    padding: 8px;
    border: none;
    outline: none;
}
#chatInput button {
    background: #6b24b2;
    color: white;
    border: none;
    padding: 8px 12px;
    cursor: pointer;
}

.user { text-align: right; margin-bottom: 5px; }
.bot { text-align: left; margin-bottom: 5px; color: #6b24b2; }
</style>
<div id="chatBtn">💬</div>
<div id="chatBox">
    <div id="chatHeader">Skillaura Bot</div>
    <div id="chatBody"></div>
    <div id="chatInput">
        <input type="text" id="userMsg" placeholder="Type a message...">
        <button onclick="sendMsg()">Send</button>
    </div>
</div>

<script>

const chatBtn = document.getElementById("chatBtn");
const chatBox = document.getElementById("chatBox");
const chatBody = document.getElementById("chatBody");
const userMsg = document.getElementById("userMsg");

chatBtn.onclick = () => {
    chatBox.style.display = 'flex';
    chatBtn.style.display = 'none';
    chatBody.innerHTML += "<div class='bot'>Hello! Ask me anything about Skillaura.</div>";
    chatBody.scrollTop = chatBody.scrollHeight;
}

document.getElementById("chatHeader").onclick = () => {
    chatBox.style.display = 'none';
    chatBtn.style.display = 'block';
}

function sendMsg(){
    let msg = userMsg.value.trim();
    if(msg === "") return;

    chatBody.innerHTML += "<div class='user'><b>You:</b> "+msg+"</div>";

    const xhr = new XMLHttpRequest();
    xhr.open("POST","chatbot.jsp",true);
    xhr.setRequestHeader("Content-type","application/x-www-form-urlencoded");
    xhr.onload = function(){
        chatBody.innerHTML += "<div class='bot'><b>Bot:</b> "+this.responseText+"</div>";
        chatBody.scrollTop = chatBody.scrollHeight;
    }
    xhr.send("message="+encodeURIComponent(msg));

    userMsg.value = "";
}

userMsg.addEventListener("keypress", e => { if(e.key==="Enter") sendMsg(); });
</script>
</body>
</html>