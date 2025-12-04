<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Password Reset</title>
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f8f9fa;
      margin: 0;
      padding: 0;
    }

    .email-wrapper {
      width: 100%;
      padding: 20px 0;
      background-color: #f8f9fa;
    }

    .email-container {
      max-width: 600px;
      margin: 0 auto;
      background-color: #ffffff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
    }

    .email-header {
      background-color: #7367F0;
      color: #ffffff;
      padding: 20px;
      text-align: center;
    }

    .email-header h1 {
      margin: 0;
      font-size: 24px;
    }

    .email-body {
      padding: 30px 25px;
      color: #495057;
      font-size: 16px;
      line-height: 1.5;
    }

    .email-body p {
      margin: 15px 0;
    }

    .btn-primary {
      display: inline-block;
      padding: 12px 25px;
      background-color: #7367F0;
      color: #ffffff !important;
      text-decoration: none;
      border-radius: 6px;
      font-weight: 600;
      margin-top: 20px;
    }

    .email-footer {
      text-align: center;
      padding: 20px;
      font-size: 12px;
      color: #adb5bd;
    }

    .email-footer a {
      color: #7367F0;
      text-decoration: none;
    }
  </style>
</head>

<body>
  <div class="email-wrapper">
    <div class="email-container">
      <!-- Header -->
      <div class="email-header">
        <h1>{{ config('variables.templateName') }}</h1>
      </div>

      <!-- Body -->
      <div class="email-body">
        <p>Hello,</p>
        <p>You recently requested to reset your password. Click the button below to reset it:</p>
        <p style="text-align:center;">
          <a href="{{ route('password.reset', $token) }}" class="btn-primary">Reset Password</a>
        </p>
        <p>If you did not request a password reset, please ignore this email.</p>
        <p>Thanks,<br>The {{ config('variables.templateName') }} Team</p>
      </div>

      <!-- Footer -->
      <div class="email-footer">
        <p>&copy; {{ date('Y') }} {{ config('variables.templateName') }}. All rights reserved.</p>
        <p><a href="{{ url('/') }}">Visit our website</a></p>
      </div>
    </div>
  </div>
</body>

</html>
