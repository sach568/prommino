<!DOCTYPE html>
<html>

<head>
  <title>Logging out...</title>
  <script>
    // Clear localStorage
    localStorage.removeItem('auth_token');
    localStorage.removeItem('user_role');
    localStorage.removeItem('user_name');

    // Clear sessionStorage
    sessionStorage.clear();

    // Redirect to login page
    setTimeout(function () {
      window.location.href = '/login';
    }, 1000);
  </script>
</head>

<body>
  <div style="text-align: center; margin-top: 100px;">
    <h3>Logging out...</h3>
    <p>Please wait while we redirect you to the login page.</p>
  </div>
</body>

</html>