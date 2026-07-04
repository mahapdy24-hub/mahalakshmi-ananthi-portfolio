<?php
date_default_timezone_set('Asia/Kolkata');

// Store unique IPs per day in a JSON file
$today = date('Y-m-d');
$visitsFile = __DIR__ . "/visits_{$today}.json";
if (!file_exists($visitsFile)) {
    file_put_contents($visitsFile, json_encode([]));
}
$visitsData = json_decode(file_get_contents($visitsFile), true);
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
if (!in_array($ip, $visitsData)) {
    $visitsData[] = $ip;
    file_put_contents($visitsFile, json_encode($visitsData));
}
$dailyVisits = count($visitsData);

// Time-based Greeting
$hour = (int)date('G');
if ($hour >= 5 && $hour < 12) {
    $greeting = "Good Morning";
} elseif ($hour >= 12 && $hour < 18) {
    $greeting = "Good Afternoon";
} else {
    $greeting = "Good Evening";
}
$name = "Mahalakshmi Ananthi";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mahalakshmi Portfolio</title>

    <!-- CSS FILE -->
    <link rel="stylesheet" href="style.css">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
    /* ================= AI CHAT ICON ================= */
    .chat-icon {
        position: fixed;
        bottom: 90px;
        right: 20px;
        background: #4a90e2;
        color: white;
        width: 55px;
        height: 55px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 22px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        z-index: 999;
    }

    /* CHAT BOX */
    .chatbot-container {
        width: 300px;
        background: black;
        border-radius: 10px;
        position: fixed;
        bottom: 160px;
        right: 20px;
        display: none;
        flex-direction: column;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        z-index: 999;
    }

    .chat-header {
        background: #4a90e2;
        color: white;
        padding: 10px;
        text-align: center;
    }

    .chat-box {
        height: 250px;
        overflow-y: auto;
        padding: 10px;
    }

    .bot-message {
        background: blue;
        padding: 8px;
        margin: 5px 0;
        border-radius: 8px;
    }

    .user-message {
        background: blueviolet;
        color: white;
        padding: 8px;
        margin: 5px 0;
        border-radius: 8px;
        margin-left: auto;
        text-align: right;
    }

    .chat-input {
        display: flex;
        border-top: 1px solid #ddd;
    }

    .chat-input input {
        flex: 1;
        padding: 8px;
        border: none;
        outline: none;
    }

    .chat-input button {
        background: blueviolet;
        color: white;
        border: none;
        padding: 8px;
        cursor: pointer;
    }

    /* ================= WHATSAPP ICON ================= */
    .whatsapp-icon {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 55px;
        height: 55px;
        background: #25D366;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        animation: pulse 1.5s infinite;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        z-index: 999;
    }

    .whatsapp-icon img {
        width: 30px;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    
    .visitor-counter {
        margin-left: 15px;
        font-weight: 500;
        color: var(--main-color);
        text-shadow: 0 0 10px var(--main-color);
    }
    
    .datetime-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--glass-bg);
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 8px 16px;
        border-radius: 50px;
        font-size: 1.4rem;
        font-weight: 500;
        color: var(--main-color);
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        text-shadow: 0 0 8px var(--main-color);
    }
    
    .datetime-badge i {
        color: var(--pink);
    }
    
    .datetime-badge .separator {
        color: rgba(255, 255, 255, 0.3);
        margin: 0 4px;
    }
    </style>
</head>

<body>
    <!-- FLOATING BUBBLES -->
    <div class="bubbles">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>

    <!-- HEADER -->
    <header class="header">
        <a href="#" class="logo">Mahalakshmi</a>
        <nav class="navbar">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#skills">Skills</a>
            <a href="#internship">Internship</a>
            <a href="#projects">Projects</a>
            <a href="#certifications">Certificates</a>
            <a href="#contact">Contact</a>
        </nav>
        <div class="menu-btn">
            <i class="fa-solid fa-bars"></i>
        </div>
    </header>

    <!-- HOME SECTION -->
    <section class="home" id="home">
        <div class="home-content">
            <!-- DYNAMIC DATETIME BADGE -->
            <div class="datetime-badge">
                <i class="fa-regular fa-calendar-days"></i> <span id="current-date"><?php echo date('d M Y'); ?></span>
                <span class="separator">|</span>
                <i class="fa-regular fa-clock"></i> <span id="current-time"><?php echo date('h:i:s A'); ?></span>
            </div>
            <h3>Hello, <?php echo $greeting; ?>, It's Me</h3>
            <h1 class="name-animation"><?php echo $name; ?></h1>
            <h3>And I'm a <span class="typing-text"></span></h3>
            <p>
                Aspiring Full Stack Developer and AI Intern passionate
                about futuristic UI/UX design, responsive websites,
                animations, scalable applications, and modern
                frontend technologies.
            </p>
            <!-- SOCIAL ICONS -->
            <div class="social-icons">
                <a href="https://github.com/mahapdy24-hub" target="_blank">
                    <i class="fa-brands fa-github"></i>
                </a>
                <a href="https://www.linkedin.com/in/mahalakshmi-ananthi-08a9a8370/" target="_blank">
                    <i class="fa-brands fa-linkedin"></i>
                </a>
                <a href="https://www.hackerrank.com/profile/mahapdy24" target="_blank">
                    <i class="fa-brands fa-hackerrank"></i>
                </a>
            </div>
            <!-- BUTTON -->
            <a href="Two Column Modern Resume.pdf" class="btn" download="Mahalakshmi_Ananthi_Resume.pdf">Download Resume</a>
        </div>
        <!-- PROFILE IMAGE -->
        <div class="home-image">
            <img src="ChatGPT Image May 10, 2026, 12_40_53 PM.png" alt="Mahalakshmi">
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section class="about" id="about">
        <div class="about-image">
            <img src="ChatGPT Image May 10, 2026, 12_40_53 PM.png" alt="About Image">
        </div>
        <div class="about-content">
            <h2 class="heading">About <span>Me</span></h2>
            <p>
                I am a 1st Year BCA student at Theivanai Ammal College for Women.
                Passionate about creating responsive, user-friendly, animated websites and
                modern web applications using Full Stack technologies.
                Interested in futuristic UI/UX, AI technologies, scalable web applications, and problem-solving.
            </p>
            <p style="margin-top: 15px; font-weight: 500; font-size: 1.6rem; color: var(--main-color);">
                🎓 Academic Performance: <br>
                <span style="color: var(--text-color);">Semester 1: 75% | Semester 2: 74.6%</span>
            </p>
        </div>
    </section>

    <!-- SKILLS SECTION -->
    <section class="skills" id="skills">
        <h2 class="heading">My <span>Skills</span></h2>
        <div class="skills-container">
            <div class="skill-box">
                <i class="fa-brands fa-html5"></i>
                <h3>HTML5</h3>
            </div>
            <div class="skill-box">
                <i class="fa-brands fa-css3-alt"></i>
                <h3>CSS3</h3>
            </div>
            <div class="skill-box">
                <i class="fa-brands fa-js"></i>
                <h3>JavaScript</h3>
            </div>
            <div class="skill-box">
                <i class="fa-brands fa-node-js"></i>
                <h3>Node JS</h3>
            </div>
            <div class="skill-box">
                <i class="fa-brands fa-python"></i>
                <h3>Python</h3>
            </div>
            <div class="skill-box">
                <i class="fa-solid fa-database"></i>
                <h3>MySQL</h3>
            </div>
            <div class="skill-box">
                <i class="fa-solid fa-wand-magic-sparkles"></i>
                <h3>Animation</h3>
            </div>
            <div class="skill-box">
                <i class="fa-solid fa-brain"></i>
                <h3>Problem Solving</h3>
            </div>
        </div>
    </section>

    <!-- INTERNSHIP SECTION -->
    <section class="internship" id="internship">
        <h2 class="heading">My <span>Internships</span></h2>
        <div class="internship-container" style="display: flex; flex-direction: column; gap: 3rem;">
            <div class="internship-box">
                <div class="internship-image">
                    <img src="Picture1.png" alt="Internship Certificate">
                </div>
                <div class="internship-content">
                    <h3>Aginrva AI Internship</h3>
                    <h4>3 Months Internship Experience</h4>
                    <p>
                        Learned AI fundamentals, neural network concepts, teamwork collaboration, technical workflows, and real-world problem solving.
                    </p>
                </div>
            </div>
            <div class="internship-box">
                <div class="internship-image">
                    <img src="WhatsApp Image 2026-07-04 at 11.32.50 AM.jpeg" alt="Cloud Computing and AI">
                </div>
                <div class="internship-content">
                    <h3>Cloud Computing and AI</h3>
                    <h4>Internship Experience</h4>
                    <p>
                        Gained hands-on experience in cloud computing technologies and artificial intelligence, focusing on modern infrastructure and AI solutions.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- PROJECT SECTION -->
    <section class="projects" id="projects">
        <h2 class="heading">My <span>Projects</span></h2>
        <div class="projects-container">
            <div class="project-box">
                <img src="Screenshot 2026-05-10 124829.png" alt="Project Image">
                <div class="project-layer">
                    <h4>Personal Portfolio Architecture</h4>
                    <p>
                        Responsive futuristic portfolio website using HTML, CSS, JavaScript animations, Glassmorphism UI, and mobile-first design.
                    </p>
                    <a href="#">
                        <i class="fa-solid fa-up-right-from-square"></i>
                    </a>
                </div>
            </div>
            <div class="project-box">
                <img src="cybershield.png" alt="CyberShield">
                <div class="project-layer">
                    <h4>CyberShield</h4>
                    <p>
                        Cybersecurity project focused on protection and security.
                    </p>
                    <a href="https://mahapdy24-hub.github.io/CyberShield/" target="_blank">
                        <i class="fa-solid fa-up-right-from-square"></i>
                    </a>
                </div>
            </div>
            <div class="project-box">
                <img src="social media.png" alt="Social Media Captions Generator">
                <div class="project-layer">
                    <h4>Social Media Captions Generator</h4>
                    <p>
                        An application that generates catchy and creative captions for social media posts.
                    </p>
                    <a href="https://mahapdy24-hub.github.io/Social-media-captions-generator/" target="_blank">
                        <i class="fa-solid fa-up-right-from-square"></i>
                    </a>
                </div>
            </div>
            <div class="project-box">
                <img src="foodie.png" alt="Foodie Maha Recipe">
                <div class="project-layer">
                    <h4>Foodie Maha Recipe</h4>
                    <p>
                        A recipe application sharing delicious food recipes and cooking instructions.
                    </p>
                    <a href="https://mahapdy24-hub.github.io/Foodiemaharecipe/" target="_blank">
                        <i class="fa-solid fa-up-right-from-square"></i>
                    </a>
                </div>
            </div>
            <div class="project-box">
                <img src="bank.png" alt="Bank Exam Prep">
                <div class="project-layer">
                    <h4>Bank Exam Prep</h4>
                    <p>
                        A comprehensive preparation platform for banking examinations.
                    </p>
                    <a href="https://bankingprep.netlify.app/" target="_blank">
                        <i class="fa-solid fa-up-right-from-square"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- CERTIFICATIONS SECTION -->
    <section class="certifications" id="certifications">
        <h2 class="heading">My <span>Certificates</span></h2>
        <div class="certificate-container">
            <!-- SQL BASIC -->
            <div class="certificate-box">
                <img src="1.png" alt="SQL Basic">
                <div class="certificate-content">
                    <h3>SQL (Basic)</h3>
                    <p>HackerRank Certification</p>
                </div>
            </div>
            <!-- SQL INTERMEDIATE -->
            <div class="certificate-box">
                <img src="2.png" alt="SQL Intermediate">
                <div class="certificate-content">
                    <h3>SQL (Intermediate)</h3>
                    <p>HackerRank Certification</p>
                </div>
            </div>
            <!-- SQL ADVANCED -->
            <div class="certificate-box">
                <img src="3.png" alt="SQL Advanced">
                <div class="certificate-content">
                    <h3>SQL (Advanced)</h3>
                    <p>HackerRank Certification</p>
                </div>
            </div>
            <!-- PYTHON BASIC -->
            <div class="certificate-box">
                <img src="4.png" alt="Python Basic">
                <div class="certificate-content">
                    <h3>Python (Basic)</h3>
                    <p>HackerRank Certification</p>
                </div>
            </div>
            <!-- PROBLEM SOLVING BASIC -->
            <div class="certificate-box">
                <img src="5.png" alt="Problem Solving Basic">
                <div class="certificate-content">
                    <h3>Problem Solving (Basic)</h3>
                    <p>HackerRank Certification</p>
                </div>
            </div>
            <!-- PROBLEM SOLVING INTERMEDIATE -->
            <div class="certificate-box">
                <img src="6.png" alt="Problem Solving Intermediate">
                <div class="certificate-content">
                    <h3>Problem Solving (Intermediate)</h3>
                    <p>HackerRank Certification</p>
                </div>
            </div>
            <!-- COMPUTER & MOBILE DEVICES -->
            <div class="certificate-box">
                <img src="Screenshot 2026-05-10 141811.png" alt="Computer Devices">
                <div class="certificate-content">
                    <h3>Using Computer and Mobile Devices</h3>
                    <p>Cisco Networking Academy</p>
                </div>
            </div>
            <!-- CYBERSECURITY -->
            <div class="certificate-box">
                <img src="7.png" alt="Cybersecurity">
                <div class="certificate-content">
                    <h3>Introduction to Cybersecurity</h3>
                    <p>Cisco Networking Academy</p>
                </div>
            </div>
            <!-- IOT -->
            <div class="certificate-box">
                <img src="8.png" alt="IoT">
                <div class="certificate-content">
                    <h3>Introduction to IoT and Digital Transformation</h3>
                    <p>Cisco Networking Academy</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTACT SECTION -->
    <section class="contact" id="contact">
        <h2 class="heading">Contact <span>Me</span></h2>
        <div class="contact-container">
            <div class="contact-info">
                <div class="contact-box">
                    <i class="fa-solid fa-user"></i>
                    <div>
                        <h3>Name</h3>
                        <p>Mahalakshmi Ananthi</p>
                    </div>
                </div>
                <div class="contact-box">
                    <i class="fa-solid fa-phone"></i>
                    <div>
                        <h3>Phone</h3>
                        <p>+91 7010939797</p>
                    </div>
                </div>
                <div class="contact-box">
                    <i class="fa-solid fa-envelope"></i>
                    <div>
                        <h3>Email</h3>
                        <p>mahapdy24@gmail.com</p>
                    </div>
                </div>
                <div class="contact-box">
                    <i class="fa-solid fa-location-dot"></i>
                    <div>
                        <h3>Location</h3>
                        <p>V.S Nagar, Madukarai, Puducherry - 605105</p>
                    </div>
                </div>
                <!-- SOCIAL -->
                <div class="contact-social">
                    <a href="https://github.com/mahapdy24-hub" target="_blank">
                        <i class="fa-brands fa-github"></i>
                    </a>
                    <a href="https://www.linkedin.com/in/mahalakshmi-ananthi-08a9a8370/" target="_blank">
                        <i class="fa-brands fa-linkedin"></i>
                    </a>
                    <a href="https://www.hackerrank.com/profile/mahapdy24" target="_blank">
                        <i class="fa-brands fa-hackerrank"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= AI CHAT ICON ================= -->
    <div class="chat-icon" onclick="toggleChat()">💬</div>
    
    <div class="chatbot-container" id="chatBoxContainer">
        <div class="chat-header">
            AI Assistant
        </div>
        <div class="chat-box" id="chatBox">
            <div class="bot-message">
                Hi 👋 I'm your AI Assistant
            </div>
        </div>
        <div class="chat-input">
            <input type="text" id="userInput" placeholder="Type message...">
            <button onclick="sendMessage()">Send</button>
        </div>
    </div>

    <!-- ================= WHATSAPP ICON ================= -->
    <div class="whatsapp-icon" onclick="openWhatsApp()">
        <img src="https://cdn-icons-png.flaticon.com/512/124/124034.png" alt="WhatsApp">
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-text">
            <p>
                © 2025 Mahalakshmi Ananthi | Full Stack Developer Portfolio | 
                <span class="visitor-counter"><i class="fas fa-users"></i> Daily Visitors: <?php echo $dailyVisits; ?></span>
            </p>
        </div>
    </footer>

    <!-- JAVASCRIPT -->
    <script src="script.js"></script>
    <script>
    /* ================= AI CHAT ================= */
    function toggleChat() {
        let box = document.getElementById("chatBoxContainer");
        box.style.display = (box.style.display === "flex") ? "none" : "flex";
    }

    function sendMessage() {
        let input = document.getElementById("userInput");
        let chatBox = document.getElementById("chatBox");

        let text = input.value.trim();
        if (!text) return;

        let user = document.createElement("div");
        user.className = "user-message";
        user.innerText = text;
        chatBox.appendChild(user);

        let bot = document.createElement("div");
        bot.className = "bot-message";

        let msg = text.toLowerCase();

        if (msg.includes("hi") || msg.includes("hello")) {
            bot.innerText = "Hello 👋 / வணக்கம்!";
        }
        else if (msg.includes("portfolio")) {
            bot.innerText = "Check my Projects section 👍";
        }
        else if (msg.includes("who are you")) {
            bot.innerText = "I'm Mahalakshmi AI Assistant 🤖";
        }
        else if (msg.includes("vanakkam")) {
            bot.innerText = "வணக்கம் 🙏 எப்படி உதவலாம்?";
        }
        else {
            bot.innerText = "I'm here to help 😊 / நான் உதவ இங்கே இருக்கேன்";
        }

        chatBox.appendChild(bot);
        input.value = "";
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    /* ================= WHATSAPP ================= */
    function openWhatsApp() {
        let number = "917010939797";
        let message = "Hello! I visited your portfolio.";
        let url = "https://wa.me/" + number + "?text=" + encodeURIComponent(message);
        window.open(url, "_blank");
    }
    </script>
</body>

</html>
(url, "_blank");
    }
    </script>
</body>

</html>
