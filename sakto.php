<?php
// sakto.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Registration Success</title>
  <style>
    body {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: #f0f6fc;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .success-box {
      background: #fff;
      padding: 30px 40px;
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      text-align: center;
      max-width: 400px;
    }
    h2 {
      color: #4aa3f0;
      margin-bottom: 15px;
    }
    p {
      color: #333;
      font-size: 15px;
      margin-bottom: 20px;
    }
    a {
      display: inline-block;
      padding: 12px 20px;
      background: #4aa3f0;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      transition: 0.3s;
      font-weight: bold;
    }
    a:hover {
      background: #2f81d3;
    }
  </style>
</head>
<body>
  <div class="success-box">
    <h2>🎉 Registration Successful!</h2>
    <p>Your account has been created successfully.</p>
    <a href="index.html">Go back to Login / Home</a>
  </div>
</body>
</html>