<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Login E-Voting OSIS</title>

    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
      rel="stylesheet"
    />

    <link rel="stylesheet" href="assets/css/pages/login.css" />
  </head>
  <body>
    <div class="overlay"></div>

    <div class="login-container">
      <img src="assets/images/LOGO.png" alt="Logo Sekolah" class="logo" />

      <h1>Selamat Datang</h1>

      <p class="subtitle">Masukkan NIS untuk melanjutkan ke sistem E-Voting.</p>

      <form action="auth/login.php" method="POST">
        <label>NIS</label>
        <div class="input-group">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M5.121 17.804A9 9 0 1118.88 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z"
            />
          </svg>

          <input type="text" name="nis" placeholder="Masukkan NIS" required />
        </div>
        <button type="submit">Masuk</button>
        <p class="help-text">
          Butuh bantuan? Hubungi <span>Administrator Sekolah</span>
        </p>
      </form>
    </div>
  </body>
</html>
