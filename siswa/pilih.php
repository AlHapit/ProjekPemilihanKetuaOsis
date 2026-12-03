<?php

session_start();

require '../config/database.php';

$page_title = "Voting";

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

$user_id = (int) $_SESSION['user_id'];

/*
|--------------------------------------------------------------------------
| CEK USER
|--------------------------------------------------------------------------
*/

$userQuery = mysqli_query(
    $conn,
    "SELECT *
     FROM users
     WHERE id = $user_id
     LIMIT 1"
);

$user = mysqli_fetch_assoc($userQuery);

if (!$user) {
    session_destroy();
    header('Location: ../index.php');
    exit;
}

/*
|--------------------------------------------------------------------------
| CEK SUDAH MEMILIH
|--------------------------------------------------------------------------
*/

if ($user['sudah_memilih'] == 1) {
    header('Location: status.php');
    exit;
}

/*
|--------------------------------------------------------------------------
| CEK STATUS VOTING
|--------------------------------------------------------------------------
*/

$settingQuery = mysqli_query(
    $conn,
    "SELECT status
     FROM voting_settings
     LIMIT 1"
);

$setting = mysqli_fetch_assoc($settingQuery);

$voting_status = $setting['status'] ?? 'tutup';

/*
|--------------------------------------------------------------------------
| PROSES VOTING
|--------------------------------------------------------------------------
*/

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && $voting_status === 'aktif'
) {

    $candidate_id = (int) ($_POST['candidate_id'] ?? 0);

    if ($candidate_id >
0) { $candidateCheck = mysqli_query( $conn, "SELECT id FROM candidates WHERE id
= $candidate_id LIMIT 1" ); if (mysqli_num_rows($candidateCheck) === 1) {
$cekVote = mysqli_query( $conn, "SELECT id FROM votes WHERE user_id = $user_id
LIMIT 1" ); if (mysqli_num_rows($cekVote) === 0) { mysqli_query( $conn, "INSERT
INTO votes ( user_id, candidate_id, voted_at ) VALUES ( $user_id, $candidate_id,
NOW() )" ); mysqli_query( $conn, "UPDATE users SET sudah_memilih = 1 WHERE id =
$user_id" ); } header('Location: status.php'); exit; } } } /*
|-------------------------------------------------------------------------- |
AMBIL KANDIDAT
|-------------------------------------------------------------------------- */
$candidates = mysqli_query( $conn, "SELECT * FROM candidates WHERE status =
'aktif' ORDER BY nomor_urut ASC" ); ?>

<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />

    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Pilih Kandidat</title>

    <link rel="stylesheet" href="../assets/css/variables.css" />
    <link rel="stylesheet" href="../assets/css/layout.css" />
    <link rel="stylesheet" href="../assets/css/sidebar.css" />
    <link rel="stylesheet" href="../assets/css/navbar.css" />
    <link rel="stylesheet" href="../assets/css/pages/pilih.css" />
    <link rel="stylesheet" href="../assets/css/mobile.css" />
    <link rel="stylesheet" href="../assets/css/pilih-mobile.css" />

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    />
  </head>

  <body>
    <div class="container">
      <?php include '../includes/sidebar.php'; ?>

      <main class="content">
        <?php include '../includes/navbar.php'; ?>

        <section class="candidate-section">
          <div class="section-header">
            <h2>Pilih Kandidat Ketua OSIS</h2>

            <p>
              Pilih satu kandidat yang menurut Anda paling layak menjadi Ketua
              OSIS.
            </p>
          </div>

          <?php if ($voting_status === 'aktif') : ?>

<div class="warning-box">
    ⚠ Pilihan hanya dapat dilakukan satu kali dan tidak dapat diubah.
</div>

<?php else : ?>

<div class="warning-box voting-closed">
    🔒 Voting saat ini ditutup oleh Admin.
</div>

<?php endif; ?>

          <form method="POST">
            <div class="candidate-grid">
              <?php while ($candidate = mysqli_fetch_assoc($candidates)) : ?>

              <label class="candidate-card">
                <input
                  type="radio"
                  name="candidate_id"
                  value="<?= $candidate['id']; ?>"
                  required
                />

                <span class="candidate-number">
                  <?= $candidate['nomor_urut']; ?>
                </span>

                <div class="vote-check">
                  <i class="fa-solid fa-check"></i>
                </div>

                <img
                  src="../assets/images/<?= htmlspecialchars($candidate['foto']); ?>"
                  alt="<?= htmlspecialchars($candidate['nama']); ?>"
                  class="candidate-image"
                />

                <div class="candidate-content">
                  <h3><?= htmlspecialchars($candidate['nama']); ?></h3>

                  <span class="candidate-class">
                    <?= htmlspecialchars($candidate['kelas']); ?>
                  </span>

                  <div class="candidate-info">
                    <h4>Visi</h4>

                    <p><?= htmlspecialchars($candidate['visi']); ?></p>
                  </div>

                  <div class="candidate-info">
                    <h4>Misi</h4>

                    <p><?= htmlspecialchars($candidate['misi']); ?></p>
                  </div>
                </div>
              </label>

              <?php endwhile; ?>
            </div>

            <div class="next-step">
              <div class="next-step-left">
                <div class="next-step-icon">
                  <i class="fa-solid fa-shield-halved"></i>
                </div>

                <div>
                  <h3>Pastikan pilihan Anda sudah tepat!</h3>

                  <p>Setelah dikonfirmasi, pilihan tidak dapat diubah.</p>
                </div>
              </div>

              <?php if ($voting_status === 'aktif') : ?>

<button type="submit" class="vote-btn" id="voteBtn" disabled>
    <i class="fa-solid fa-lock"></i>
    Konfirmasi Pilihan
</button>

<?php else : ?>

<button
    type="button"
    class="vote-btn voting-disabled"
    disabled
>
    <i class="fa-solid fa-lock"></i>
    Voting Ditutup
</button>

<?php endif; ?>
            </div>
          </form>
        </section>
      </main>
    </div>
<?php include '../includes/mobile-nav.php'; ?>
    <script src="../assets/js/pages/pilih.js"></script>
  </body>
</html>
