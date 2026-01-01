<?php
session_start();
// Koneksi ke database
include_once("koneksi.php");

// Menentukan URL berdasarkan id_admin
if (isset($_SESSION['id_admin'])) {
    if ($_SESSION['id_admin'] == '1') {
        //$redirectUrl = "../HRD.php#LHK";
    } else {
        //$redirectUrl = "../HRD - Copy.php#LHK";
    }
} else {
    // Jika session id_admin tidak ditemukan, tentukan URL default
    header("refresh:2; url=../logout.php"); // Ganti dengan URL default yang sesuai
}

if (isset($_GET['id_LHK'])) {
    $id_LHK = $_GET['id_LHK'];

    // Query untuk mengambil data laporan harian dan nama karyawan
    $query = "SELECT lhk.*, kry.nama_KRY, sts_hadir.sts_hadir
          FROM lhk
          JOIN kry ON lhk.id_KRY = kry.id_KRY
          JOIN sts_hadir ON lhk.id_hadir = sts_hadir.id_hadir
          WHERE lhk.id_LHK = '$id_LHK'";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);

    if ($data) {
        /*/ Menampilkan informasi laporan harian beserta nama karyawan
        echo "<h3>Apakah Anda yakin ingin menghapus laporan harian ini?</h3>";
        echo "<p><b>ID Karyawan:</b> " . $data['id_KRY'] . "<br>";
        echo "<b>Nama Karyawan:</b> " . $data['nama_KRY'] . "<br>";
        echo "<b>Waktu Masuk:</b> " . $data['Wmasuk_LHK'] . "<br>";
        echo "<b>Waktu Keluar:</b> " . $data['Wkeluar_LHK'] . "<br>";
        echo "<b>Status Kehadiran:</b> " . $data['sts_hadir'] . "<br></p>";
        echo "<a href='hapus.php?id_LHK=$id_LHK'>Ya, Hapus</a> | ";
        echo "<a href='../HRD.php#LHK'>Batal</a>";*/
    } else {
        echo "Data tidak ditemukan.";
        header("refresh:2;url=../logout.php");
    }
} else {
    echo "ID laporan tidak ditemukan.";
    header("refresh:2;url=../logout.php");
}
?>
<!doctype html>
<html lang="en" data-bs-theme="auto">
  <head><script src="../assets/js/color-modes.js"></script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.122.0">
    <title>Tambah laporan kehadiran harian karyawan</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/checkout/">

    <link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/badges/">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@docsearch/css@3">

<link href="../assets/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }

      .b-example-divider {
        width: 100%;
        height: 3rem;
        background-color: rgba(0, 0, 0, .1);
        border: solid rgba(0, 0, 0, .15);
        border-width: 1px 0;
        box-shadow: inset 0 .5em 1.5em rgba(0, 0, 0, .1), inset 0 .125em .5em rgba(0, 0, 0, .15);
      }

      .b-example-vr {
        flex-shrink: 0;
        width: 1.5rem;
        height: 100vh;
      }

      .bi {
        vertical-align: -.125em;
        fill: currentColor;
      }

      .nav-scroller {
        position: relative;
        z-index: 2;
        height: 2.75rem;
        overflow-y: hidden;
      }

      .nav-scroller .nav {
        display: flex;
        flex-wrap: nowrap;
        padding-bottom: 1rem;
        margin-top: -1px;
        overflow-x: auto;
        text-align: center;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
      }

      .btn-bd-primary {
        --bd-violet-bg: #712cf9;
        --bd-violet-rgb: 112.520718, 44.062154, 249.437846;

        --bs-btn-font-weight: 600;
        --bs-btn-color: var(--bs-white);
        --bs-btn-bg: var(--bd-violet-bg);
        --bs-btn-border-color: var(--bd-violet-bg);
        --bs-btn-hover-color: var(--bs-white);
        --bs-btn-hover-bg: #6528e0;
        --bs-btn-hover-border-color: #6528e0;
        --bs-btn-focus-shadow-rgb: var(--bd-violet-rgb);
        --bs-btn-active-color: var(--bs-btn-hover-color);
        --bs-btn-active-bg: #5a23c8;
        --bs-btn-active-border-color: #5a23c8;
      }

      .bd-mode-toggle {
        z-index: 1500;
      }

      .bd-mode-toggle .dropdown-menu .active .bi {
        display: block !important;
      }
    </style>

    
    <!-- Custom styles for this template -->
    <link href="checkout.css" rel="stylesheet">
    <link href="badges.css" rel="stylesheet">
    <script>
    function handleStatusChange() {
        var status = document.getElementById('id_hadir').value;
        var Wmasuk = document.getElementById('Wmasuk_LHK');
        var Wkeluar = document.getElementById('Wkeluar_LHK');
        var catatan = document.getElementById('catatan_LHK');

        // Reset waktu jika status adalah Cuti atau Absen
        if (status == 4 || status == 5) {
            Wmasuk.value = '';
            Wkeluar.value = '';
            Wmasuk.disabled = false; // Disable input waktu
            Wkeluar.disabled = true; // Disable input waktu
        } else {
            Wmasuk.disabled = false; // Enable input waktu
            Wkeluar.disabled = false; // Enable input waktu
        }

        // Peringatan jika status adalah Izin
        if (status == 3) {
            var confirmIzin = confirm("Anda memilih status Izin, apakah karyawan tetap masuk atau tidak masuk sama sekali? OK = masuk, Cancel = tidak");
            if (!confirmIzin) {
                Wmasuk.value = '';
                Wkeluar.value = '';
                Wmasuk.disabled = false; // Disable input waktu
                Wkeluar.disabled = true; // Disable input waktu
            } else {
                Wmasuk.disabled = false; // Enable input waktu
                Wkeluar.disabled = false; // Enable input waktu
            }
        }

        // Peringatan untuk mengisi catatan jika status 3 (Izin), 4 (Cuti), atau 5 (Absen)
        if (status == 3 || status == 4 || status == 5) {
            if (catatan.value.trim() === "") {
                alert("Harap mengisi catatan jika status adalah Izin, Cuti, atau Absen.");
            }
        }
    }

    function validateForm() {
        var Wmasuk = document.getElementById('Wmasuk_LHK').value;
        var Wkeluar = document.getElementById('Wkeluar_LHK').value;

        // Memeriksa apakah waktu masuk lebih besar dari waktu keluar
        if (Wmasuk && Wkeluar) {
            if (new Date(Wmasuk) > new Date(Wkeluar)) {
                alert("Waktu masuk tidak boleh lebih besar dari waktu keluar.");
                return false;
            }
        }
        return true;
    }
</script>
  </head>
  <body class="bg-body-tertiary">
    <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
      <symbol id="check2" viewBox="0 0 16 16">
        <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
      </symbol>
      <symbol id="circle-half" viewBox="0 0 16 16">
        <path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"/>
      </symbol>
      <symbol id="moon-stars-fill" viewBox="0 0 16 16">
        <path d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278z"/>
        <path d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z"/>
      </symbol>
      <symbol id="sun-fill" viewBox="0 0 16 16">
        <path d="M8 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"/>
      </symbol>
    </svg>

    <div class="dropdown position-fixed bottom-0 end-0 mb-3 me-3 bd-mode-toggle">
      <button class="btn btn-bd-primary py-2 dropdown-toggle d-flex align-items-center"
              id="bd-theme"
              type="button"
              aria-expanded="false"
              data-bs-toggle="dropdown"
              aria-label="Toggle theme (auto)">
        <svg class="bi my-1 theme-icon-active" width="1em" height="1em"><use href="#circle-half"></use></svg>
        <span class="visually-hidden" id="bd-theme-text">Toggle theme</span>
      </button>
      <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="bd-theme-text">
        <li>
          <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="light" aria-pressed="false">
            <svg class="bi me-2 opacity-50" width="1em" height="1em"><use href="#sun-fill"></use></svg>
            Light
            <svg class="bi ms-auto d-none" width="1em" height="1em"><use href="#check2"></use></svg>
          </button>
        </li>
        <li>
          <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="dark" aria-pressed="false">
            <svg class="bi me-2 opacity-50" width="1em" height="1em"><use href="#moon-stars-fill"></use></svg>
            Dark
            <svg class="bi ms-auto d-none" width="1em" height="1em"><use href="#check2"></use></svg>
          </button>
        </li>
        <li>
          <button type="button" class="dropdown-item d-flex align-items-center active" data-bs-theme-value="auto" aria-pressed="true">
            <svg class="bi me-2 opacity-50" width="1em" height="1em"><use href="#circle-half"></use></svg>
            Auto
            <svg class="bi ms-auto d-none" width="1em" height="1em"><use href="#check2"></use></svg>
          </button>
        </li>
      </ul>
    </div>

    
<div class="container">
  <main>
    <div class="py-5 text-center">
      <img class="d-block mx-auto mb-4" src="Hakim.PNG" alt="" width="72" height="57">
      <h2>Hapus laporan kehadiran harian karyawan</h2>
      <!--<p class="lead">Below is an example form built entirely with Bootstrap’s form controls. Each required form group has a validation state that can be triggered by attempting to submit the form without completing it.</p>-->
    </div>

    <div class="row g-5">
      <div class="col-md-5 col-lg-4 order-md-last">
        <!--<h4 class="d-flex justify-content-between align-items-center mb-3">
          <span class="text-primary">Your cart</span>
          <span class="badge bg-primary rounded-pill">3</span>
        </h4>
        <ul class="list-group mb-3">
          <li class="list-group-item d-flex justify-content-between lh-sm">
            <div>
              <h6 class="my-0">Product name</h6>
              <small class="text-body-secondary">Brief description</small>
            </div>
            <span class="text-body-secondary">$12</span>
          </li>
          <li class="list-group-item d-flex justify-content-between lh-sm">
            <div>
              <h6 class="my-0">Second product</h6>
              <small class="text-body-secondary">Brief description</small>
            </div>
            <span class="text-body-secondary">$8</span>
          </li>
          <li class="list-group-item d-flex justify-content-between lh-sm">
            <div>
              <h6 class="my-0">Third item</h6>
              <small class="text-body-secondary">Brief description</small>
            </div>
            <span class="text-body-secondary">$5</span>
          </li>
          <li class="list-group-item d-flex justify-content-between bg-body-tertiary">
            <div class="text-success">
              <h6 class="my-0">Promo code</h6>
              <small>EXAMPLECODE</small>
            </div>
            <span class="text-success">−$5</span>
          </li>
          <li class="list-group-item d-flex justify-content-between">
            <span>Total (USD)</span>
            <strong>$20</strong>
          </li>
        </ul>

        <form class="card p-2">
          <div class="input-group">
            <input type="text" class="form-control" placeholder="Promo code">
            <button type="submit" class="btn btn-secondary">Redeem</button>
          </div>
        </form>
      </div>-->
      <div class="col-md-7 col-lg-8">
        <!--<h4 class="mb-3">Billing address</h4>-->
        <form class="needs-validation" action="hapus.php?id_LHK=$id_LHK" method="GET" onsubmit="return validateForm()">
        <input type="hidden" name="id_LHK" value="<?= $data['id_LHK'] ?>">
        <div class="col-md-5">
              <label for="id_LHK" class="form-label">ID Laporan Harian Karyawan (LHK)</label>
            <input type="text" class="form-control" value="<?= $data['id_LHK'] ?>" readonly>
              <div class="invalid-feedback">
                Identitas laporan tidak valid.
              </div>
            </div>

          <div style="height:20px"></div>

          <div class="col-md-5">
              <label for="id_KRY" class="form-label">ID Karyawan</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($data['id_KRY']) ?>" readonly>
              <div class="invalid-feedback">
                Identitas karyawan tidak valid.
              </div>
            </div>

          <div style="height:20px"></div>

          <div class="col-md-5">
              <label for="id_KRY" class="form-label">Nama Karyawan</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($data['nama_KRY']) ?>" readonly>
              <div class="invalid-feedback">
                Identitas karyawan tidak valid.
              </div>
            </div>

          <div style="height:20px"></div>

          <div class="row g-3">
            <div class="col-sm-6">
              <label for="Wmasuk_LHK" class="form-label">Waktu masuk</label>
                <input type="datetime-local" id="Wmasuk_LHK" name="Wmasuk_LHK" class="form-control" placeholder="" value="<?= date('Y-m-d\TH:i', strtotime($data['Wmasuk_LHK'])) ?>" readonly>
              <div class="invalid-feedback">
                Waktu masuk harus valid.
              </div>
            </div>

            <div class="col-sm-6">
              <label for="Wkeluar_LHK" class="form-label">Waktu keluar</label>
                <input type="datetime-local" id="Wkeluar_LHK" name="Wkeluar_LHK" class="form-control" placeholder="" value="<?= date('Y-m-d\TH:i', strtotime($data['Wkeluar_LHK'])) ?>" readonly>
              <div class="invalid-feedback">
                Waktu keluar harus valid.
              </div>
            </div>

            <!--<div class="col-12">
              <label for="email" class="form-label">Email <span class="text-body-secondary">(Optional)</span></label>
              <input type="email" class="form-control" id="email" placeholder="you@example.com">
              <div class="invalid-feedback">
                Please enter a valid email address for shipping updates.
              </div>
            </div>

            <div class="col-12">
              <label for="address" class="form-label">Address</label>
              <input type="text" class="form-control" id="address" placeholder="1234 Main St" required>
              <div class="invalid-feedback">
                Please enter your shipping address.
              </div>
            </div>

            <div class="col-12">
              <label for="address2" class="form-label">Address 2 <span class="text-body-secondary">(Optional)</span></label>
              <input type="text" class="form-control" id="address2" placeholder="Apartment or suite">
            </div>-->

            <div class="col-md-4">
              <label for="id_hadir" class="form-label">Status hadir</label>
              <input type="text" name="id_hadir" id="id_hadir" class="form-control" placeholder="" value="<?= $data['sts_hadir'] ?>" readonly>
              <div class="invalid-feedback">
                Status kehadiran tidak valid.
              </div>
            </div>

            <div class="col-12">
              <label for="catatan_LHK" class="form-label">Catatan</label>
              <div class="input-group has-validation">
                <!--<span class="input-group-text">@</span>-->
                <input type="text" name="catatan_LHK" id="catatan_LHK" class="form-control" placeholder="" value="<?= $data['catatan_LHK'] ?>" readonly>
              <div class="invalid-feedback">
                  Catatan harus diisi.
                </div>
              </div>
            </div>

          <hr class="my-4">

          <button class="w-100 btn text-bg-danger btn-primary btn-lg" type="submit">Hapus laporan harian kehadiran</button>
          <?php
// Menentukan URL berdasarkan id_admin
if (isset($_SESSION['id_admin'])) {
    if ($_SESSION['id_admin'] == '1') {
        $redirectUrl = "../HRD.php#LHK";
    } else {
        $redirectUrl = "../HRD - Copy.php#LHK";
    }
} else {
    // Jika session id_admin tidak ditemukan, tentukan URL default
    $redirectUrl = "../logout.php"; // Ganti dengan URL default yang sesuai
}
?>

<a class="w-100 btn btn-primary btn-lg" onclick="window.location.href='<?php echo $redirectUrl; ?>'">
    Kembali ke halaman dashboard
</a>

          <button class="w-100 btn text-bg-warning btn-primary btn-lg" href="../logout.php">Logout</button>
        </form>
      </div>
    </div>
  </main>

  <footer class="my-5 pt-5 text-body-secondary text-center text-small">
    <p class="mb-1"></p>
    <ul class="list-inline">
      <li class="list-inline-item"><a href="#"></a></li>
      <li class="list-inline-item"><a href="#"></a></li>
      <li class="list-inline-item"><a href="#"></a></li>
    </ul>
  </footer>
</div>
<script src="../assets/dist/js/bootstrap.bundle.min.js"></script>

    <script src="checkout.js"></script></body>
</html>
