<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ANDRIE MATARO | Portfolio</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        /* Unique animated background shapes */
        .bg-shape {
            position: fixed;
            z-index: 0;
            border-radius: 50%;
            opacity: 0.18;
            filter: blur(16px);
            animation: floatShape 12s ease-in-out infinite alternate;
        }
        .bg-shape1 {
            width: 320px; height: 320px;
            background: #ff9800;
            left: -80px; top: 60px;
            animation-delay: 0s;
        }
        .bg-shape2 {
            width: 220px; height: 220px;
            background: #6a82fb;
            right: -60px; top: 320px;
            animation-delay: 2s;
        }
        .bg-shape3 {
            width: 180px; height: 180px;
            background: #00c9a7;
            left: 40vw; bottom: -90px;
            animation-delay: 4s;
        }
        @keyframes floatShape {
            0% { transform: translateY(0) scale(1); }
            100% { transform: translateY(-40px) scale(1.08); }
        }
        /* Floating badges */
        .floating-badges {
            position: absolute;
            right: 2vw;
            top: 2vw;
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
            z-index: 10;
        }
        .badge {
            background: linear-gradient(90deg, #ff9800 0%, #6a82fb 100%);
            color: #fff;
            padding: 0.5rem 1.2rem;
            border-radius: 20px;
            font-size: 1rem;
            font-weight: bold;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            letter-spacing: 1px;
            animation: badgeFloat 3s ease-in-out infinite alternate;
        }
        .badge:nth-child(2) { animation-delay: 1s; background: linear-gradient(90deg, #00c9a7 0%, #6a82fb 100%); }
        .badge:nth-child(3) { animation-delay: 2s; background: linear-gradient(90deg, #ff9800 0%, #00c9a7 100%); }
        @keyframes badgeFloat {
            0% { transform: translateY(0); }
            100% { transform: translateY(-12px) scale(1.06); }
        }
        /* Custom section dividers */
        .section-divider {
            width: 100%;
            height: 40px;
            background: url('data:image/svg+xml;utf8,<svg width="100%25" height="100%25" viewBox="0 0 1200 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg"><path d="M0,0V46.29c47.29,22.09,104.09,29,158,17.39C230.44,51.86,284.15,27.09,339,14.22c54.77-12.82,112.13-14.19,167.95-2.57C617.44,25.6,673.76,48.77,729,59.13c55.18,10.34,112.14,6.13,167.95-7.74C951.85,38.09,1005.56,13.32,1079,6.1c53.91-5.09,111.71,1.3,158,17.39V0Z" opacity=".25" fill="%236a82fb"></path><path d="M0,0V15.81C47.29,37.9,104.09,44.81,158,33.2C230.44,20.77,284.15-4,339-16.87c54.77-12.82,112.13-14.19,167.95-2.57C617.44,11.6,673.76,34.77,729,45.13c55.18,10.34,112.14,6.13,167.95-7.74C951.85,24.09,1005.56-0.68,1079-7.9c53.91-5.09,111.71,1.3,158,17.39V0Z" opacity=".5" fill="%23ff9800"></path><path d="M0,0V5.63C47.29,27.72,104.09,34.63,158,23.02C230.44,10.59,284.15-14.18,339-27.05c54.77-12.82,112.13-14.19,167.95-2.57C617.44,1.6,673.76,24.77,729,35.13c55.18,10.34,112.14,6.13,167.95-7.74C951.85,14.09,1005.56-10.68,1079-17.9c53.91-5.09,111.71,1.3,158,17.39V0Z" fill="%2300c9a7"></path></svg>');
            background-size: cover;
            margin: 0;
            border: none;
        }
        html {
            scroll-behavior: smooth;
        }
        body::before {
            content: '';
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            z-index: -1;
            background: linear-gradient(120deg, #ff9800 0%, #6a82fb 100%);
            background-size: 200% 200%;
            animation: gradientMove 8s ease-in-out infinite;
        }
        @keyframes gradientMove {
            0% {background-position: 0% 50%;}
            50% {background-position: 100% 50%;}
            100% {background-position: 0% 50%;}
        }
        .glass {
            background: rgba(255,255,255,0.7);
            box-shadow: 0 8px 32px 0 rgba(31,38,135,0.18);
            backdrop-filter: blur(8px);
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.18);
        }
        .social-icons {
            display: flex;
            gap: 1.2rem;
            justify-content: center;
            margin: 1rem 0 0.5rem 0;
        }
        .social-icons a {
            color: #333;
            font-size: 1.5rem;
            transition: color 0.2s, transform 0.2s;
        }
        .social-icons a:hover {
            color: #ff9800;
            transform: scale(1.2);
        }
        .project .project-img {
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .project:hover .project-img {
            transform: scale(1.05) rotate(-2deg);
            box-shadow: 0 4px 24px rgba(106,130,251,0.18);
        }
        .project h3 {
            margin-top: 0.5rem;
        }
        .project a {
            color: #6a82fb;
            text-decoration: underline;
        }
        .project a:hover {
            color: #ff9800;
        }
        .profile-img {
            box-shadow: 0 4px 24px rgba(255,152,0,0.12);
        }
        .skills-list li {
            font-weight: 500;
        }
        .glass-section {
            margin-bottom: 2rem;
        }
        .sticky-nav {
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(12px);
            background: rgba(255,255,255,0.85);
            box-shadow: 0 2px 16px rgba(106,130,251,0.08);
            border-radius: 0 0 16px 16px;
        }
        .sticky-nav ul {
            display: flex;
            justify-content: center;
            gap: 2rem;
            padding: 1rem 0;
            margin: 0;
            list-style: none;
        }
        .sticky-nav a {
            font-weight: bold;
            color: #6a82fb;
            transition: color 0.2s;
        }
        .sticky-nav a:hover {
            color: #ff9800;
        }
        .gradient-text {
            background: linear-gradient(90deg, #ff9800, #6a82fb, #00c9a7);
            background-size: 200% 200%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradientTextMove 4s ease-in-out infinite;
        }
        @keyframes gradientTextMove {
            0% {background-position: 0% 50%;}
            50% {background-position: 100% 50%;}
            100% {background-position: 0% 50%;}
        }
        .modern-footer {
            margin-top: 2rem;
            padding: 1.5rem 0;
            text-align: center;
            background: rgba(255,255,255,0.85);
            border-radius: 16px 16px 0 0;
            box-shadow: 0 -2px 16px rgba(106,130,251,0.08);
        }
        .footer-social {
            margin-top: 0.5rem;
            display: flex;
            justify-content: center;
            gap: 1.2rem;
        }
        .footer-social a {
            color: #6a82fb;
            font-size: 1.4rem;
            transition: color 0.2s, transform 0.2s;
        }
        .footer-social a:hover {
            color: #ff9800;
            transform: scale(1.2);
        }
    </style>
</head>
<body>
    <!-- Unique animated background shapes -->
    <div class="bg-shape bg-shape1"></div>
    <div class="bg-shape bg-shape2"></div>
    <div class="bg-shape bg-shape3"></div>
    <!-- Floating badges -->
    <div class="floating-badges">
        <div class="badge">Top Rated</div>
        <div class="badge">Open for Work</div>
        <div class="badge">100% Client Satisfaction</div>
    </div>
<?php
// Portfolio Homepage
?>
    <header class="glass">
        <div class="header-content">
            <img src="assets/images/andrie.png" alt="Profile Photo" class="profile-img">
            <div>
                <h1>
    <span id="shuffle-name" class="gradient-text">ANDRIE V. MATARO</span>
</h1>
                <p class="tagline">Web Developer | Designer | Coder</p>
                <div class="social-icons">
                    <a href="https://github.com/Zarah21?tab=repositories" title="GitHub"><i class="fab fa-github"></i></a>
                    <a href="#" title="LinkedIn"><i class="fab fa-linkedin"></i></a>
                    <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
        <nav class="glass sticky-nav">
            <ul>
                <li><a href="#about">About</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#timeline">Timeline</a></li>
                <li><a href="#testimonials">Testimonials</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
        <div class="hero-animated">
            <h2 id="typewriter"></h2>
            <p class="hero-desc">I build beautiful, interactive, and modern web experiences.</p>
            <a href="#projects" class="hero-btn">See My Work <i class="fas fa-arrow-down"></i></a>
        </div>
    </header>
    <main>
    <div class="section-divider"></div>
    <section id="about" class="glass glass-section">
            <h2>About Me</h2>
            <p>Hello! I'm <strong>Andrie Mataro</strong>, a passionate web developer with experience in building modern, responsive websites and web applications. I love turning ideas into reality using code and design. I specialize in PHP, JavaScript, and UI/UX design.</p>
            <ul class="about-list">
                <li><strong>Location:</strong> Palo Leyte, Philippines</li>
                <li><strong>Email:</strong> mataroandrie455@gmail.com</li>
                <li><strong>Education:</strong> BSIT, Eastern Visayas State University - Tanauan Campus</li>
            </ul>
        </section>
        <section id="skills" class="glass glass-section">
    <div class="section-divider"></div>
            <h2>Skills</h2>
            <ul class="skills-list">
                <li>HTML5 & CSS3</li>
                <li>JavaScript (ES6+)</li>
                <li>PHP & MySQL</li>
                <li>Responsive Design</li>
                <li>Git & GitHub</li>
                <li>UI/UX Design</li>
                <li>Figma</li>
                <li>React Basics</li>
                <li>GSAP Animations</li>
                <li>WordPress</li>
            </ul>
        </section>
        <section id="projects" class="glass glass-section">
    <div class="section-divider"></div>
            <h2>Projects</h2>
            <div class="project-list">
                <div class="project interactive-card">
                    <img src="assets/images/webmdr.png" alt="Project 1" class="project-img">
                    <h3>Project One</h3>
                    <p>Short description of project one. <br><a href="https://mdrrmotabon.66ghz.com/homepage.php">View Details</a></p>
                </div>
                <div class="project interactive-card">
                    <img src="assets/images/project2.png" alt="Project 2" class="project-img">
                    <h3>Project Two</h3>
                    <p>Short description of project two. <br><a href="#">View Details</a></p>
                </div>
                <div class="project interactive-card">
                    <img src="assets/images/project3.jpg" alt="Project 3" class="project-img">
                    <h3>Project Three</h3>
                    <p>Short description of project three. <br><a href="#">View Details</a></p>
                </div>
            </div>
        </section>
        <section id="timeline" class="glass glass-section">
    <div class="section-divider"></div>
            <h2>My Journey</h2>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <h4>2025</h4>
                        <p>Started as a freelance web developer.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <h4>2024</h4>
                        <p>Graduated from University with a degree in Computer Science.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <h4>2023</h4>
                        <p>Interned at a top tech company.</p>
                    </div>
                </div>
            </div>
        </section>
        <section id="testimonials" class="glass glass-section">
    <div class="section-divider"></div>
            <h2>Testimonials</h2>
            <div class="testimonials">
                <div class="testimonial">
                    <p>“Andrie is a fantastic developer! He delivered our project on time and exceeded expectations.”</p>
                    <span>- Client A</span>
                </div>
                <div class="testimonial">
                    <p>“Creative, reliable, and highly skilled. Highly recommended!”</p>
                    <span>- Client B</span>
                </div>
            </div>
        </section>
        <section id="contact" class="glass glass-section">
    <div class="section-divider"></div>
            <h2>Contact Me</h2>
            <form id="contactForm" method="post" action="contact.php">
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>
                <textarea name="message" placeholder="Your Message" required></textarea>
                <button type="submit">Send</button>
            </form>
            <div id="formMessage"></div>
        </section>
    </main>
    
    <script src="assets/script.js"></script>
    <script>
    // Typewriter effect
    const typewriterText = [
        "Turning Ideas Into Reality",
        "Crafting Modern Web Experiences",
        "Design. Code. Inspire."
    ];
    let twIndex = 0, charIndex = 0;
    const twElem = document.getElementById('typewriter');
    function typeWriter() {
        if (charIndex < typewriterText[twIndex].length) {
            twElem.textContent += typewriterText[twIndex][charIndex];
            charIndex++;
            setTimeout(typeWriter, 80);
        } else {
            setTimeout(() => {
                twElem.textContent = '';
                charIndex = 0;
                twIndex = (twIndex + 1) % typewriterText.length;
                typeWriter();
            }, 1800);
        }
    }
    typeWriter();
</script>
<footer class="glass modern-footer">
    <div>
        <p>&copy; <?php echo date('Y'); ?> Andrie Mataro. All rights reserved.</p>
        <div class="footer-social">
            <a href="https://github.com/Zarah21?tab=repositories"><i class="fab fa-github"></i></a>
            <a href="#"><i class="fab fa-linkedin"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
        </div>
    </div>
</footer>
</body>
</html> 