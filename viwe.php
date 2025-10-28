<?php
session_start();

// حماية بكلمة مرور
$password = "admin123";
if (isset($_POST['pass'])) {
    if ($_POST['pass'] === $password) {
        $_SESSION['loggedin'] = true;
    } else {
        $error = "كلمة المرور غير صحيحة!";
    }
}
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    ?>
    <!doctype html>
    <html lang="ar">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <style>
    body { background: #0b1d3a; font-family: "Segoe UI", Arial, sans-serif; color: #fff; display: flex; justify-content: center; align-items: center; height: 100vh; }
    .login-box { background: #1a2b4c; padding: 40px; border-radius: 12px; box-shadow: 0 8px 30px rgba(0,0,0,0.5); width: 360px; text-align: center; }
    input[type=password] { width: 100%; padding: 10px; margin: 16px 0; border-radius: 8px; border: none; background: #0f2a5c; color: #fff; font-size: 14px; }
    button { padding: 12px 20px; border-radius: 8px; border: none; background: #0077cc; color: #fff; font-size: 16px; cursor: pointer; }
    button:hover { background: #005fa3; }
    .error { color: #ff5555; margin-bottom: 12px; }
    </style>
    </head>
    <body>
      <div class="login-box">
        <h2>🔒 أدخل كلمة المرور</h2>
        <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
        <form method="post">
          <input type="password" name="pass" placeholder="كلمة المرور" required>
          <br>
          <button type="submit">دخول</button>
        </form>
      </div>
    </body>
    </html>
    <?php
    exit;
}

// ===== عرض الردود =====
$file = 'responses.csv';
?>
<!doctype html>
<html lang="ar">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Saved Responses</title>
<style>
body { background: #0b1d3a; font-family: "Segoe UI", Arial, sans-serif; color: #fff; padding: 40px; }
.container { max-width: 1000px; margin: auto; }
h1 { text-align: center; color: #fff; margin-bottom: 30px; }
a { text-decoration: none; }
a.back, a.download { display: inline-block; margin-bottom: 20px; padding: 10px 16px; border-radius: 8px; background: #0077cc; color: #fff; font-weight: bold; transition: 0.3s; }
a.back:hover, a.download:hover { background: #005fa3; }
table { border-collapse: collapse; width: 100%; background: #1a2b4c; border-radius: 10px; overflow: hidden; }
th, td { border-bottom: 1px solid #2b3f6d; text-align: left; padding: 12px 16px; }
th { background: #0077cc; color: #fff; font-weight: bold; }
tr:hover { background: #0f2a5c; }
</style>
</head>
<body>
<div class="container">
  <h1>📋 Responses List</h1>
  <div style="margin-bottom: 20px;">
    <a href="index.html" class="back">← Back to form</a>
    <?php if (file_exists($file)) : ?>
      <a href="<?php echo $file; ?>" class="download" download>⬇️ Download CSV File</a>
    <?php endif; ?>
  </div>

  <?php
  if (!file_exists($file)) {
      echo "<p>No data found yet.</p>";
  } else {
      echo "<table>";
      if (($handle = fopen($file, "r")) !== FALSE) {
          $rowNum = 0;
          while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
              echo "<tr>";
              foreach ($data as $cell) {
                  $tag = $rowNum === 0 ? "th" : "td";
                  echo "<$tag>" . htmlspecialchars($cell) . "</$tag>";
              }
              echo "</tr>";
              $rowNum++;
          }
          fclose($handle);
      }
      echo "</table>";
  }
  ?>
</div>
</body>
</html>