<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Portfolio - Rakib Mondal</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <style>
    /* Chat Widget CSS */
    #chat-button {
      padding: 10px 15px;
      border: none;
      border-radius: 50%;
      background-color: #007bff;
      color: white;
      font-size: 22px;
      cursor: pointer;
      transition: transform 0.3s ease; /* Smooth zoom animation */
    }

    /* Hover effect → zoom */
    #chat-button:hover {
      transform: scale(1.3); /* 130% bigger */
    }

    /* Chat box design */
    #chat-box {
      display: none;
      position: fixed;
      bottom: 80px;
      right: 20px;
      width: 300px;
      height: 400px;
      background: white;
      border: 1px solid #ccc;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
      z-index: 1000;
    }
    #chat-header {
      background: #007bff;
      color: white;
      padding: 10px;
      border-top-left-radius: 8px;
      border-top-right-radius: 8px;
    }
    #chat-messages {
      height: 300px;
      overflow-y: auto;
      padding: 10px;
    }
    #user-input {
      width: 100%;
      padding: 8px;
      box-sizing: border-box;
    }
    #send-btn {
      width: 100%;
      margin-top: 5px;
      padding: 8px;
      background: #007bff;
      color: white;
      border: none;
      cursor: pointer;
    }
  </style>
</head>
<body>

<!-- ===== Header ===== -->
<header>
  <nav class="navbar">
    <div class="logo">
      <img src="image/rakib.jpg" alt="Rakib" class="avatar-small">
      <span>Rakib Mondal</span>
    </div>

    <!-- Hamburger Menu Icon -->
    <div class="menu-icon" onclick="toggleMenu()">☰</div>

    <ul class="nav-links">
      <li><a href="#home">Home</a></li>
      <li><a href="#about">About</a></li>
      <li><a href="#skills">Skills</a></li>
      <li><a href="#projects">Projects</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
  </nav>
</header>

<!-- ===== Home Section ===== -->
<section id="home" class="fade-in hero">
  <div class="hero-content">
    <h2>Hi, I'm <span class="highlight">Rakib 👋</span></h2>
    <a href="#projects" class="btn">See My Work</a>
  </div>
</section>

<!-- ===== About Section ===== -->
<section id="about" class="fade-in">
  <h2>About Me</h2>
  <p>I am a student and developer skilled in PHP, MySQL, HTML, CSS, Python and JavaScript. I love solving problems and building real-world applications.</p>
</section>

<!-- ===== Skills Section ===== -->
<section id="skills" class="fade-in">
  <h2>Skills</h2>
  <div class="skill-list">
    <span>PHP</span>
    <span>HTML & CSS</span>
    <span>JavaScript</span>
    <span>MySQL</span>
    <span>Python</span>
  </div>
</section>

<!-- ===== Projects Section ===== -->
<section id="projects" class="fade-in">
  <h2>Projects</h2>
  <div class="project-card">
    <h3>PHONE-OTP App</h3>
    <p>I have created an app that takes the mobile number and verifies the number by sending OTP.</p>
  </div>
  <div class="project-card">
    <h3>WEATHER-API</h3>
    <p>I have developed an app that will tell about the weather of a place.</p>
  </div>
</section>

<!-- ===== Contact Section ===== -->
<section id="contact" class="fade-in">
  <h2>Contact Me</h2>
  
  <form action="contact.php" method="POST">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email" placeholder="Your Email" required>
    <textarea name="Message" placeholder="Your Message" required></textarea>
    <button type="submit" class="btn">Send Message</button>
  </form>
  <p id="form-status"></p>
</section>


<!-- Floating Chat Widget -->
<div id="chat-widget" style="position: fixed; bottom: 20px; right: 20px; cursor:pointer; z-index:1000;">
  <button id="chat-button" onclick="toggleChat()">🤖</button>
</div>

<!-- Chat Box -->
<div id="chat-box">
  <div id="chat-header">
    AI Support
    <span onclick="toggleChat()" style="float:right; cursor:pointer;">✖</span>
  </div>
  <div id="chat-messages"></div>
  <div style="padding:10px;">
    <input id="user-input" type="text" placeholder="Type your question..."/>
    <button id="send-btn" onclick="sendMessage()">Send</button>
  </div>
</div>


<!-- JavaScript -->
<script>
  function toggleChat() {
      const box = document.getElementById('chat-box');
      if (box.style.display === 'none' || box.style.display === '') {
        box.style.display = 'block';
        if (!document.getElementById('chat-messages').hasChildNodes()) {
          appendMessage('🤖 Bot', 'Hello! How can I help you today?');
        }
      } else {
        box.style.display = 'none';
      }
    }

    async function sendMessage() {
      const input = document.getElementById('user-input');
      const message = input.value.trim();
      if (!message) return;
      appendMessage('You', message);
      input.value = '';

      // Backend API (PHP file: chat_api.php)
      const response = await fetch('chat_api.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({message})
      });
      const data = await response.json();
      appendMessage('🤖 Bot', data.reply);
    }

    function appendMessage(sender, text) {
      const messages = document.getElementById('chat-messages');
      const div = document.createElement('div');
      div.innerHTML = `<b>${sender}:</b> ${text}`;
      messages.appendChild(div);
      messages.scrollTop = messages.scrollHeight;
    }
</script>
 <script src="work.js"></script>
</body>
</html>
