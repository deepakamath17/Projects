<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edu Tracker - SCMS Cochin School of Business</title>
  <style>
    :root {
      --primary: #1e40af;
      --secondary: #3b82f6;
      --dark: #0f172a;
      --gray: #64748b;
      --light-gray: #f1f5f9;
      --white: #ffffff;
      --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
      --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      line-height: 1.6;
      color: var(--dark);
      background: var(--light-gray);
    }

    /* Enhanced Header */
    .header {
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 50%, #6366f1 100%);
      padding: 2rem 0;
      box-shadow: var(--shadow-lg);
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .header-content {
      max-width: 1200px;
      margin: 0 auto;
      text-align: center;
      color: white;
    }

    .school-logo {
      width: 80px;
      height: 80px;
      background: rgba(255, 255, 255, 0.15);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2.5rem;
      margin: 0 auto 1rem;
      backdrop-filter: blur(10px);
      border: 2px solid rgba(255, 255, 255, 0.2);
    }

    .school-name {
      font-size: 2.2rem;
      font-weight: 800;
      margin-bottom: 0.5rem;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    .school-subtitle {
      font-size: 1.1rem;
      opacity: 0.9;
      font-weight: 500;
    }

    /* Hero */
    .hero {
      background: linear-gradient(135deg, var(--white) 0%, var(--light-gray) 100%);
      padding: 4rem 2rem;
      text-align: center;
    }

    .hero h1 {
      font-size: clamp(2.5rem, 5vw, 3.5rem);
      font-weight: 800;
      color: var(--primary);
      margin-bottom: 1.5rem;
    }

    .hero p {
      font-size: 1.2rem;
      color: var(--gray);
      margin-bottom: 2rem;
      max-width: 800px;
      margin-left: auto;
      margin-right: auto;
    }

    .login-btn {
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      color: white;
      padding: 1rem 2.5rem;
      border-radius: 0.75rem;
      text-decoration: none;
      font-weight: 600;
      font-size: 1.1rem;
      box-shadow: var(--shadow-lg);
      transition: all 0.3s ease;
      display: inline-block;
    }

    .login-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 15px 25px -5px rgba(30, 64, 175, 0.3);
    }

    /* Sections */
    .section {
      max-width: 1200px;
      margin: 3rem auto;
      padding: 0 2rem;
    }

    .about {
      background: var(--white);
      padding: 3rem;
      border-radius: 0.75rem;
      box-shadow: var(--shadow);
      text-align: center;
      border-top: 4px solid var(--primary);
    }

    .about h2 {
      font-size: 2rem;
      color: var(--primary);
      margin-bottom: 1rem;
      font-weight: 700;
    }

    .about p {
      font-size: 1.1rem;
      color: var(--gray);
      max-width: 700px;
      margin: 0 auto;
    }

    /* Features */
    .features {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 2rem;
      margin: 3rem 0;
    }

    .card {
      background: var(--white);
      padding: 2.5rem;
      border-radius: 0.75rem;
      box-shadow: var(--shadow);
      text-align: center;
      border-left: 4px solid var(--secondary);
      transition: all 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-lg);
    }

    .card h3 {
      font-size: 1.5rem;
      color: var(--primary);
      margin-bottom: 1rem;
      font-weight: 600;
    }

    .card p {
      color: var(--gray);
    }

    /* Contact */
    .contact {
      background: var(--white);
      padding: 3rem;
      border-radius: 0.75rem;
      box-shadow: var(--shadow);
      text-align: center;
      border-top: 4px solid var(--secondary);
    }

    .contact h2 {
      font-size: 2rem;
      color: var(--primary);
      margin-bottom: 1.5rem;
      font-weight: 700;
    }

    .contact p {
      color: var(--gray);
      margin-bottom: 0.5rem;
    }

    .school-address {
      font-size: 1.2rem;
      color: var(--primary);
      font-weight: 600;
      margin-bottom: 1rem;
    }

    .contact-info {
      background: var(--light-gray);
      padding: 1rem;
      border-radius: 0.5rem;
      margin-top: 1rem;
      font-weight: 500;
    }

    /* Footer */
    footer {
      background: linear-gradient(135deg, var(--dark) 0%, var(--primary) 100%);
      color: white;
      padding: 2rem;
      text-align: center;
      margin-top: 3rem;
    }

    footer p {
      margin: 0.5rem 0;
      opacity: 0.9;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .header {
        padding: 1.5rem 1rem;
      }
      .school-name {
        font-size: 1.8rem;
      }
      .school-logo {
        width: 60px;
        height: 60px;
        font-size: 2rem;
      }
      .hero {
        padding: 3rem 1rem;
      }
      .section {
        padding: 0 1rem;
      }
      .about, .contact {
        padding: 2rem;
      }
      .card {
        padding: 2rem;
      }
    }
  </style>
</head>
<body>

  <!-- Enhanced Header -->
  <header class="header">
    <div class="header-content">
      <div class="school-logo">🎓</div>
      <h1 class="school-name">SCMS Cochin School of Business</h1>
      <p class="school-subtitle">Academic performance Management System</p>
    </div>
  </header>

  <!-- Hero -->
  <section class="hero">
    <h1>Welcome to Edu Tracker</h1>
    <p>Empowering students, teachers, and parents with seamless academic tracking and management solutions.</p>
    <a href="login.php" class="login-btn">Login to Continue</a>
  </section>

  <!-- About -->
  <section class="section">
    <div class="about">
      <h2>About Edu Tracker</h2>
      <p>EduTracker simplifies academic activities. Students can check results and assignments, teachers can manage classes and track performance, and parents can monitor progress. The platform enhances communication and brings transparency to the academic journey.</p>
    </div>
  </section>

  <!-- Features -->
  <section class="section">
    <div class="features">
      <div class="card">
        <h3>For Students</h3>
        <p>Access results, assignments, and performance records in one secure platform.</p>
      </div>
      <div class="card">
        <h3>For Teachers</h3>
        <p>Manage classes, upload assignments, and monitor student progress efficiently.</p>
      </div>
      <div class="card">
        <h3>For Parents</h3>
        <p>Stay informed about your child's academic journey and track their progress.</p>
      </div>
    </div>
  </section>

  <!-- Contact -->
  <section class="section">
    <div class="contact">
      <h2>Contact Information</h2>
      <p class="school-address">SCMS Cochin School of Business</p>
      <p>Prathap Nagar, Muttom, Alwaye, Kochi – 683106, Kerala, India</p>
      <div class="contact-info">
        Phone: +91-484-2628000 | Email: info@scmsgroup.org
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 Edu Tracker – SCMS Cochin School of Business</p>
    <p>Excellence in Academic Management</p>
  </footer>

</body>
</html>