<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Placed Successfully</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="{{ asset('userassets/images/') }}/favicon.ico">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Lottie Player -->
  <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

  <style>
    body {
      background-color: #ffe6f0;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      flex-direction: column;
      text-align: center;
      margin: 0;
    }

    .success-box {
      background-color: #ffffff;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 0 30px rgba(0, 0, 0, 0.08);
      max-width: 500px;
    }

    h1 {
      color: #d63384; /* Bootstrap pink */
      font-size: 2.4rem;
      margin-top: 20px;
    }

    p {
      color: #6c757d;
      font-size: 1.1rem;
    }

    .btn-home {
      margin-top: 20px;
    }
  </style>
</head>
<body>

  <div class="success-box">
    <!-- Lottie Animation -->
    <lottie-player
      src="https://lottie.host/97cd9a8e-5cd9-48bc-8dfe-7f4f3970b537/f6HZIixkOe.json"
      background="transparent"
      speed="1"
      style="width: 260px; height: 260px; margin:auto"
      loop
      autoplay>
    </lottie-player>

    <h1>Payment Failed!</h1>
    <p>Please Contact Admin</p>
    <a href="{{ url('/')}}" class="btn btn-outline-pink btn-home btn-sm border-0 shadow-sm" style="background-color: #d63384; color: #fff;">Back to Home</a>
  </div>

</body>
</html>
