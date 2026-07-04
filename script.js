/* =========================
   MENU TOGGLE
========================= */

const menuBtn = document.querySelector(".menu-btn");
const navbar = document.querySelector(".navbar");

menuBtn.onclick = () => {

    navbar.classList.toggle("active");

};

/* =========================
   CLOSE MENU ON CLICK
========================= */

document.querySelectorAll(".navbar a").forEach(link => {

    link.onclick = () => {

        navbar.classList.remove("active");

    };

});

/* =========================
   HEADER SHADOW ON SCROLL
========================= */

window.addEventListener("scroll", () => {

    const header = document.querySelector(".header");

    if (window.scrollY > 50) {

        header.style.boxShadow =
            "0 0 20px rgba(0,229,255,0.3)";

        header.style.background =
            "rgba(5,10,25,0.75)";

    }

    else {

        header.style.boxShadow = "none";

        header.style.background =
            "rgba(10,15,30,0.4)";

    }

});

/* =========================
   TYPING TEXT EFFECT
========================= */

const typingText =
    document.querySelector(".typing-text");

const words = [

    "Full Stack Developer",
    "Frontend Developer",
    "UI / UX Designer",
    "AI Enthusiast",
    "Python Programmer",
    "Creative Coder"

];

let wordIndex = 0;
let charIndex = 0;
let isDeleting = false;

function typeEffect() {

    const currentWord =
        words[wordIndex];

    if (!isDeleting) {

        typingText.textContent =
            currentWord.substring(0, charIndex + 1);

        charIndex++;

        if (charIndex === currentWord.length) {

            isDeleting = true;

            setTimeout(typeEffect, 1500);

            return;

        }

    }

    else {

        typingText.textContent =
            currentWord.substring(0, charIndex - 1);

        charIndex--;

        if (charIndex === 0) {

            isDeleting = false;

            wordIndex++;

            if (wordIndex >= words.length) {

                wordIndex = 0;

            }

        }

    }

    setTimeout(typeEffect, isDeleting ? 60 : 120);

}

typeEffect();

/* =========================
   ACTIVE NAVBAR LINK
========================= */

const sections =
    document.querySelectorAll("section");

const navLinks =
    document.querySelectorAll(".navbar a");

window.addEventListener("scroll", () => {

    let current = "";

    sections.forEach(section => {

        const sectionTop =
            section.offsetTop - 150;

        const sectionHeight =
            section.offsetHeight;

        if (
            window.scrollY >= sectionTop &&
            window.scrollY <
            sectionTop + sectionHeight
        ) {

            current =
                section.getAttribute("id");

        }

    });

    navLinks.forEach(link => {

        link.classList.remove("active");

        if (
            link.getAttribute("href")
            .includes(current)
        ) {

            link.classList.add("active");

        }

    });

});

/* =========================
   SCROLL REVEAL ANIMATION
========================= */

const revealElements =
    document.querySelectorAll(
        ".skill-box, .project-box, .certificate-box, .contact-box, .internship-box"
    );

function revealOnScroll() {

    revealElements.forEach(element => {

        const windowHeight =
            window.innerHeight;

        const revealTop =
            element.getBoundingClientRect().top;

        const revealPoint = 100;

        if (revealTop < windowHeight - revealPoint) {

            element.style.opacity = "1";

            element.style.transform =
                "translateY(0px)";

        }

        else {

            element.style.opacity = "0";

            element.style.transform =
                "translateY(50px)";

        }

    });

}

window.addEventListener(
    "scroll",
    revealOnScroll
);

revealOnScroll();

/* =========================
   BUBBLE RANDOM MOVEMENT
========================= */

const bubbles =
    document.querySelectorAll(".bubbles span");

bubbles.forEach(bubble => {

    const randomSize =
        Math.random() * 40 + 15;

    bubble.style.width =
        `${randomSize}px`;

    bubble.style.height =
        `${randomSize}px`;

    const randomLeft =
        Math.random() * 100;

    bubble.style.left =
        `${randomLeft}%`;

    const randomDuration =
        Math.random() * 10 + 8;

    bubble.style.animationDuration =
        `${randomDuration}s`;

});

/* =========================
   BUTTON GLOW EFFECT
========================= */

const buttons =
    document.querySelectorAll(".btn");

buttons.forEach(button => {

    button.addEventListener("mouseenter", () => {

        button.style.boxShadow =
            "0 0 25px #00e5ff, 0 0 50px #b300ff";

    });

    button.addEventListener("mouseleave", () => {

        button.style.boxShadow = "none";

    });

});

/* =========================
   AI CHATBOT
========================= */


/* =========================
   SMOOTH SCROLL
========================= */

document.querySelectorAll('a[href^="#"]')
.forEach(anchor => {

    anchor.addEventListener("click", function (e) {

        e.preventDefault();

        const target =
            document.querySelector(
                this.getAttribute("href")
            );

        target.scrollIntoView({

            behavior: "smooth"

        });

    });

});

/* =========================
   DYNAMIC THEME ROTATOR (Changes every 10 seconds)
========================= */

const themes = [
    {
        bg: "#070b1a",
        secondBg: "#11182d",
        mainColor: "#00e5ff",
        purple: "#b300ff",
        pink: "#ff2d75"
    },
    {
        bg: "#0f051d",
        secondBg: "#1a0b2e",
        mainColor: "#ff007f",
        purple: "#9d00ff",
        pink: "#00ffff"
    },
    {
        bg: "#030f06",
        secondBg: "#08210e",
        mainColor: "#00ff66",
        purple: "#00aa50",
        pink: "#adff2f"
    },
    {
        bg: "#14050d",
        secondBg: "#280b1e",
        mainColor: "#ff5e62",
        purple: "#ff9966",
        pink: "#ff2a6d"
    },
    {
        bg: "#030f1a",
        secondBg: "#081d33",
        mainColor: "#0088ff",
        purple: "#00c8ff",
        pink: "#00ffcc"
    }
];

const fonts = [
    "'Poppins', sans-serif",
    "'Inter', sans-serif",
    "'Outfit', sans-serif",
    "'Montserrat', sans-serif",
    "'Fira Code', monospace"
];

let themeIndex = 0;
let fontIndex = 0;

function changeAllFunctions() {
    themeIndex = (themeIndex + 1) % themes.length;
    fontIndex = (fontIndex + 1) % fonts.length;

    const t = themes[themeIndex];
    const f = fonts[fontIndex];

    // Change CSS custom properties dynamically
    document.documentElement.style.setProperty('--bg-color', t.bg);
    document.documentElement.style.setProperty('--second-bg', t.secondBg);
    document.documentElement.style.setProperty('--main-color', t.mainColor);
    document.documentElement.style.setProperty('--purple', t.purple);
    document.documentElement.style.setProperty('--pink', t.pink);
    
    // Change font-family custom property
    document.documentElement.style.setProperty('--font-family', f);
}

// Start rotation every 10 seconds (10000ms)
setInterval(changeAllFunctions, 10000);

/* =========================
   LIVE DATE & TIME UPDATE
========================= */
function updateLiveDateTime() {
    const timeEl = document.getElementById("current-time");
    const dateEl = document.getElementById("current-date");
    if (!timeEl || !dateEl) return;

    const now = new Date();
    
    // Format Time: hh:mm:ss AM/PM
    let hours = now.getHours();
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');
    const ampm = hours >= 12 ? 'PM' : 'AM';
    hours = hours % 12;
    hours = hours ? hours : 12;
    const formattedTime = `${String(hours).padStart(2, '0')}:${minutes}:${seconds} ${ampm}`;

    // Format Date: DD MMM YYYY
    const days = String(now.getDate()).padStart(2, '0');
    const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    const month = months[now.getMonth()];
    const year = now.getFullYear();
    const formattedDate = `${days} ${month} ${year}`;

    timeEl.innerText = formattedTime;
    dateEl.innerText = formattedDate;
}

// Run update initially and then every 1 second (1000ms)
updateLiveDateTime();
setInterval(updateLiveDateTime, 1000);