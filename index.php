<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <!-- Card -->
      <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-4">
          <h3 class="card-title text-center mb-4 text-primary">✨ Register ✨</h3>

          <!-- Form -->
          <form action="./controllers/register_controller.php" method="POST">
            <div class="mb-3">
              <label for="username" class="form-label">👤 Username</label>
              <input type="text" class="form-control" id="name" name="name" placeholder="Enter your username" >
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">📧 Email</label>
              <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" >
            </div>

            <div class="mb-3">
              <label for="phone" class="form-label">📱 Phone</label>
              <input type="tel" class="form-control" id="phone" name="phone" placeholder="Enter your phone number" >
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">🔒 Password</label>
              <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" >
            </div>

            <div class="mb-3">
              <label for="confirmPassword" class="form-label">🔒 Confirm Password</label>
              <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Re-enter your password" >
            </div>

            <div class="mb-3">
              <label for="linkedin" class="form-label">🔗 LinkedIn Profile</label>
              <input type="url" class="form-control" id="link" name="link" placeholder="https://www.linkedin.com/in/your-profile">
            </div>

            <div class="d-grid">
              <button type="submit" class="btn btn-success">✅ Register</button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>

</body>
</html>
