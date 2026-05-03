<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sakshi Jadhav | Portfolio</title>
    <style>* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f5f7fb;
    color: #333;
}
.profile-img {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid white;
    margin-bottom: 20px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
}

/* Navbar */
.navbar {
    display: flex;
    justify-content: space-between;
    padding: 20px 50px;
    background: #fff;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
}

.navbar a {
    margin: 0 10px;
    text-decoration: none;
    color: #333;
    font-weight: 500;
}

.navbar a:hover {
    color: #0077b6;
}

/* Hero */
.hero {
    text-align: center;
    padding: 100px 20px;
    background: linear-gradient(120deg, #0077b6, #00b4d8);
    color: white;
}

.hero h1 {
    font-size: 3rem;
}

.hero p {
    margin: 10px 0 20px;
}

.btn {
    background: white;
    color: #0077b6;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
}

/* Sections */
.section {
    padding: 60px 20px;
    text-align: center;
}

.section h2 {
    margin-bottom: 20px;
    color: #0077b6;
}

/* Skills */
.skills-box span {
    display: inline-block;
    background: #e0f7ff;
    padding: 8px 15px;
    margin: 5px;
    border-radius: 20px;
}

/* Projects */
.project {
    background: white;
    margin: 10px auto;
    padding: 15px;
    max-width: 500px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

/* Footer */
footer {
    text-align: center;
    padding: 20px;
    background: #fff;
    margin-top: 20px;
}</style>
</head>
<body>

    <!-- Header / Navbar -->
    <header class="navbar">
        <h2 class="logo">Sakshi Jadhav</h2>
        <nav>
            <a href="#">Home</a>
            <a href="#about">About</a>
            <a href="#skills">Skills</a>
            <a href="#projects">Projects</a>
            <a href="#contact">Contact</a>
            <a href="resume.php"> Resume</a>
        </nav>
    </header>

    <!-- Hero Section -->
    
    <section class="hero">
    
    <img src=" sakshi.jpeg" alt="Sakshi Jadhav" class="profile-img">

    <h1>Hi, I'm Sakshi 👋</h1>
    <p>Aspiring Web Developer | Frontend Enthusiast</p>
    <a href="hire_me.php" class="btn">Hire Me</a>
</section>

    <!-- About -->
    <section id="about" class="section">
        <h2>About Me</h2>
        <p>
           I am a passionate and dedicated fresher web developer with a strong interest in building modern, responsive, and user-friendly websites. I have a solid foundation in front-end technologies like HTML, CSS, and JavaScript, and I am continuously improving my skills by learning frameworks such as React.

I enjoy turning ideas into real-world web applications and focusing on writing clean, efficient, and maintainable code. I am highly motivated to learn new technologies and work in a collaborative environment where I can grow as a developer.

As a beginner, I am eager to gain practical experience, contribute to real projects, and improve my problem-solving abilities. My goal is to become a skilled full-stack developer and build impactful digital experiences.
        </p><hr>
    </section>

    <!-- Skills -->
    <section id="skills" class="section">
        <h2>Skills</h2>
        <div class="skills-box">
            <span>HTML</span>
            <span>CSS</span>
            <span>JavaScript</span>
            <span>React</span>
            <span>GitHub</span>
        </div>
    </section><hr>

    <!-- Projects Preview -->
    <section id="projects" class="section">
        <h2>Projects</h2>

        <div class="project">
            <h3>Portfolio Website</h3>
            <p>Responsive personal portfolio using HTML & CSS.</p>
        </div>

        <div class="project">
            <h3>E-commerce Landing Page</h3>
            <p>Simple landing page with product layout and JS interactivity.</p>
        </div>
    </section><hr>

    <!-- Contact -->
    <section id="contact" class="section">
        <h2>Contact Me</h2>
        <p>Email: <a href="mailto:sakshijadhav6379913@gmail.com">sakshijadhav6379913@gmail.com</a></p>
    </section><hr>

    <!-- Footer -->
    <footer>
        <p>© 2026 Sakshi Jadhav | All Rights Reserved</p>
    </footer>

</body>
</html>