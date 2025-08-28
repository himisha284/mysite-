<?php
// Database connection
$servername = "localhost"; // Change if necessary
$username = "root"; // Your database username
$password = ""; // Your database password
$dbname = "resume"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Increment visitor count
$sql = "UPDATE visitors SET visit_count = visit_count + 1 WHERE id = 1";
$conn->query($sql);

// Fetch visitor count
$sql = "SELECT visit_count FROM visitors WHERE id = 1";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$visit_count = $row['visit_count'];

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Himisha Kolha's Resume</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Himisha Kolha</h1>
        <p>Web Developer | BCA Graduate</p>
        <p>Email: himishapatel04@gmail.com | Phone: 7096585972</p>
    </header>

    <section id="about">
        <h2>About Me</h2>
        <p> An enthusiastic Bachelor of Computer Applications graduate with a
 growing interest in web development and generative AI. Driven by
 curiosity and a strong desire to expand expertise across diverse areas of
 technology, I thrive on tackling new challenges, asking critical questions,
 and building a strong technical foundation. Adaptable, enthusiastic, and
 eager to contribute effectively in collaborative environments that value
 innovation and continuous learning.</section>

    <section id="skills">
        <h2>Skills</h2>
        <ul>
            <li>PHP, HTML, CSS, JavaScrip, Reactjs t</li>
            <li>MySQL Database Management</li>
            <li>Microsoft Office Suite</li>
            <li>Responsive Design</li>
            <li>DevTools for debugging and inspecting web elements</li>
        </ul>
    </section>

    <section id="education">
        <h2>Education</h2>
        <ul>
            <li>Bachelor of Computer Applications (BCA) - Shrinathji College of Computer Application (Expected 2025)</li>
            <li>Higher Secondary (12th Grade) - Shree Machhi Mahajan English Medium School (2022)</li>
            <li>Secondary (10th Grade) - Shree Machhi Mahajan English Medium School (2020)</li>
        </ul>
    </section>

   <section id="certifications">
    <h2>Certifications</h2>
    <ul>
        <li>
            Generative AI Foundations Certificate Program - upGrad & Microsoft
            <ul>
                <li>Introduction to Generative AI</li>
                <li>Prompt Engineering (Basic & Advanced)</li>
                <li>AI-powered Research, Learning & Content Creation</li>
                <li>Generative AI for Analysis, Presentation & Automation</li>
                <li>Problem-Solving with Generative AI</li>
            </ul>
        </li>

        <li>
            Learn Vibe Coding with AI Tools - Great Learning
            <ul>
                <li>Hands-on coding with AI-enhanced tools</li>
                <li>Practical applications of AI in development workflow</li>
            </ul>
        </li>
    </ul>
</section>


    <footer>
        <p>&copy; 2025 Himisha Kolha. All rights reserved.</p>
    </footer>
</body>
</html>
