<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Portfolio</title>
  <link rel="stylesheet" href="style.css">
  <script src="script.js"></script>
</head>
<body>

  <header><h1>Welcome to My Portfolio</h1></header>

  <nav>
    <a href="#about">About</a> |
    <a href="#contact">Contact</a>
  </nav>

  <section id="about">
    <h2>About Me</h2>
    <p>I’m learning web development using HTML, CSS, JavaScript, PHP & MySQL.</p>
  </section>

  <section id="contact">
    <h2>Contact Me</h2>
    <form action="submit.php" method="POST">
      <input type="text" name="name" placeholder="Enter your name" required>
      <input type="submit" value="Submit">
    </form>
  </section>

  <footer><p>&copy; 2025 My Portfolio</p></footer>

</body>
</html>
