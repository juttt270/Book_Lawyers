<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login | Lawyer Portal</title>

    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <style>
      body {
		background: linear-gradient(to right, #001f3f, #00c6ff);
		color:white;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      }

      .login-container {
        margin: 50px auto;
        /* background: #ffffff; */
          background: linear-gradient(to right, #001f3f, #00c6ff);
		color:white !important;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0px 0px 15px rgba(0,0,0,0.1);
        max-width: 500px;
      }

      .login-title {
        text-align: center;
        margin-bottom: 30px;
        /* color: #2c3e50; */
      }

      .form-group label {
        font-weight: 600;
        /* color: #2c3e50; */
      }

      .form-control {
        border-radius: 6px;
        border: 1px solid #ccc;
      }

      .btn-primary {
        background-color: #2c3e50;
        border-color: #2c3e50;
        font-weight: bold;
        transition: 0.3s;
      }

      .btn-primary:hover {
        background-color: #1a242f;
        border-color: #1a242f;
      }

      .form-footer {
        text-align: center;
        margin-top: 20px;
        /* color: #777; */
      }

      .form-footer a {
        /* color: #fff !important; */
        text-decoration: none;
        font-weight: 600;
        transition:all 0.5s ease;
      }

      .form-footer a:hover {
        text-decoration: underline;
      }

    </style>
  </head>
  <body>

    <div class="container">
      <div class="login-container">
        <h2 class="login-title">Login  <i class="fas fa-gavel"></i></h2>
        <form action="code.php" method="POST" id="validateForm">
          <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email" required>
          </div>

          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" class="form-control" name="password" id="password" placeholder="Enter your password" required>
          </div>

          <button name="login" type="submit" class="btn btn-block btn-primary">Login</button>
        </form>
  <!-- Forgot Password Link -->
  <small class="d-block mt-2">
    <a href="user_register.php" style="color:#fff; font-weight:500; text-decoration:underline;">
      Forgot Password?
    </a>
  </small>
        <div class="form-footer">
          Don't have an account?
           <!-- <a href="user_register.php">Register here</a> -->
            <div class="dropdown d-inline-block">
  <a class="dropdown-toggle text-light" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    Register here
  </a>
  <div class="dropdown-menu">
    <a class="dropdown-item" href="user_register.php">Register as User</a>
    <a class="dropdown-item" href="../Lawyer_Panel/lawyer_register.php">Register as Lawyer</a>
  </div>
</div>

        </div>
      </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
