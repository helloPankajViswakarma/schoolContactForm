<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Form</title>
  <style>
    /* ===== Global Styles ===== */
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Arial', sans-serif; background: #f9f9f9; color: #333; }

    /* ===== Header ===== */
    header {
      background: linear-gradient(135deg, #667eea, #764ba2);
      color: #fff;
      padding: 20px 50px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }
    header h1 { font-size: 24px; letter-spacing: 1px; }
    nav a { color: #fff; text-decoration: none; margin-left: 20px; font-weight: bold; transition: 0.3s; cursor:pointer; }
    nav a:hover { text-decoration: underline; }

    /* ===== Contact Form ===== */
    main {
      padding: 50px 20px;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
    }
    h2 { text-align: center; margin-bottom: 25px; color: #333; }
    form { background: #fff; max-width: 500px; width: 100%; padding: 30px; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); border: 1px solid #eee; }
    input, textarea { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; font-size: 14px; }
    input:focus, textarea:focus { border-color: #667eea; outline: none; box-shadow: 0 0 5px rgba(102,126,234,0.4); }
    button { width: 100%; padding: 12px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; transition: 0.3s; }
    button:hover { background: linear-gradient(135deg, #764ba2, #667eea); box-shadow: 0 4px 10px rgba(0,0,0,0.2); }

    /* ===== Footer ===== */
    footer { background: #222; color: #ccc; text-align: center; padding: 20px; margin-top: 50px; }
    footer a { color: #667eea; text-decoration: none; margin: 0 10px; transition: 0.3s; }
    footer a:hover { color: #fff; }

    /* ===== Modal Styles ===== */
    .modal {
      display: none;
      position: fixed;
      top:0; left:0; width:100%; height:100%;
      background: rgba(0,0,0,0.6);
      justify-content:center; align-items:center;
      z-index: 1000;
    }
    .modal .modal-content {
      background:#fff;
      padding: 30px;
      border-radius: 10px;
      width: 400px;
      position: relative;
      box-shadow: 0 5px 15px rgba(0,0,0,0.3);
      animation: fadeIn 0.4s ease;
    }
    .modal input { margin: 10px 0; }
    .modal span.close {
      position: absolute;
      top:10px;
      right:15px;
      font-size: 24px;
      cursor: pointer;
      color:#333;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* ===== Responsive ===== */
    @media (max-width: 600px) {
      header { flex-direction: column; text-align: center; }
      nav { margin-top: 10px; }
      nav a { display: inline-block; margin: 5px 10px; }
      .modal .modal-content { width: 90%; }
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header>
    <h1>My Company</h1>
    <nav>
      <a href="#">Home</a>
      <a href="#">About</a>
      <a onclick="openRegisterModal()">Register</a>
      <a onclick="openLoginModal()">Login</a>
      <a href="#">Contact</a>
    </nav>
  </header>






  
  <!-- Main Contact Form -->
  <main>
    <h2>Contact Us</h2>
    <form method="POST" action="submit.php">
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Your Email" required>
      <input type="text" name="subject" placeholder="Subject" required>
      <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
      <button type="submit">Send Message</button>
    </form>
  </main>

  <!-- Footer -->
  <footer>
    <p>© 2025 My Company | All Rights Reserved</p>
    <div>
      <a href="#">Privacy Policy</a> |
      <a href="#">Terms of Service</a>
    </div>
  </footer>

  <!-- Register Modal -->
  <div id="registerModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeRegisterModal()">&times;</span>
      <h2>Register</h2>
      <form method="POST" action="register.php">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Register</button>
      </form>
      <p style="margin-top:15px; text-align:center;">
        Already have an account? 
        <a href="#" style="color:#667eea; text-decoration:underline;" onclick="switchToLogin()">Login here</a>
      </p>
    </div>
  </div>

  <!-- Login Modal -->
  <div id="loginModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeLoginModal()">&times;</span>
      <h2>Login</h2>
      <form method="POST" action="login.php">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
      </form>
      <p style="margin-top:15px; text-align:center;">
        Don’t have an account? 
        <a href="#" style="color:#667eea; text-decoration:underline;" onclick="switchToRegister()">Register here</a>
      </p>
    </div>
  </div>

  <script>
    // ==== Register Modal ====
    function openRegisterModal() {
      document.getElementById('registerModal').style.display = 'flex';
    }
    function closeRegisterModal() {
      document.getElementById('registerModal').style.display = 'none';
    }

    // ==== Login Modal ====
    function openLoginModal() {
      document.getElementById('loginModal').style.display = 'flex';
    }
    function closeLoginModal() {
      document.getElementById('loginModal').style.display = 'none';
    }

    // ==== Switch between modals ====
    function switchToLogin() {
      closeRegisterModal();
      openLoginModal();
    }
    function switchToRegister() {
      closeLoginModal();
      openRegisterModal();
    }

    // ==== Close when clicking outside ====
    window.onclick = function(event) {
      const registerModal = document.getElementById('registerModal');
      const loginModal = document.getElementById('loginModal');
      if (event.target === registerModal) closeRegisterModal();
      if (event.target === loginModal) closeLoginModal();
    }

    // ✅ Auto-open Register Modal when page loads (after 2 seconds)
    window.addEventListener('load', function() {
      setTimeout(openRegisterModal, 2000);
    });
  </script>
</body>
</html>
