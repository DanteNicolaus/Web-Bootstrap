<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>PT PRIMA CITRA MEDIA</title>

    <!-- Bootstrap -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link href="stylesheet.css" rel="stylesheet" />

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  </head>

  <body>
    <!-- Navbar -->
    <nav
      class="navbar navbar-expand-sm navbar-dark fixed-top"
      style="background-color: #055e99"
    >
      <div
        class="container-fluid d-flex justify-content-between align-items-center"
      >
        <a class="navbar-brand d-flex align-items-center" href="#">
          <img
            src="img/logo.jfif"
            alt="Logo"
            style="width: 50px"
            class="rounded-circle"
          />
          <span class="fw-bold site-title ms-2 text-white"
            >PT PRIMA CITRA MEDIA</span
          >
        </a>

        <!-- Tombol toggle untuk mobile -->
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#collapsibleNavbar"
          aria-controls="collapsibleNavbar"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu navigasi -->
        <div class="collapse navbar-collapse" id="collapsibleNavbar">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link text-white" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white" href="#tentang">Tentang</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white" href="#produk">Produk</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white" href="#penjualan">Penjualan</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white" href="#lokasi">Lokasi</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-white" href="#kontak">Kontak</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Hero -->
    <section class="hero d-flex align-items-center">
      <div
        class="container d-flex flex-column flex-md-row align-items-center justify-content-between"
      >
        <div class="hero-text">
          <h1><span class="text-danger">Customer Satisfaction</span></h1>
          <h1 class="fw-bold text-dark">PT PRIMA CITRA MEDIA</h1>
          <p class="text-dark">
            Kualitas & Kepuasan Pelanggan adalah Tujuan Kami
          </p>
          <button class="btn btn-custom btn-lg">Lihat Selengkapnya</button>
        </div>

        <div class="hero-video ms-md-5">
          <video controls autoplay muted loop class="video-hero">
            <source src="vid/pencetakan mmt.mp4" type="video/mp4" />
          </video>
        </div>
      </div>
    </section>

    <!-- Tentang -->
    <section id="tentang" class="about py-5">
      <div
        class="container d-flex flex-column flex-md-row align-items-center gap-5"
      >
        <div class="about-img">
          <img
            src="img/lokasi kantor.jpeg"
            alt="Suasana Kantor"
            width="100%"
            class="mt-3 rounded shadow-sm"
          />
        </div>
        <div class="future-text">
          <h2>Tentang Prima Citra Media</h2>
          <p>
            Prima Citra Media merupakan perusahaan yang bergerak di bidang
            advertising / periklanan. Perusahaan ini berpusat di kota Surakarta.
            Hasil produksi serta pemasangan yang dihasilkan berupa Baliho,
            X-Banner, Roll-Banner, Vertikal Banner, Spanduk, dan pencetakan MMT.
          </p>
        </div>
      </div>
    </section>

<!-- Produk -->
<section id="produk" class="py-5 text-center" style="background-color: #cfe4f6; padding: 60px 0;">
  <div class="container">
    <h2 class="fw-bold display-5 mb-5" style="color:#0d3b66;">Produk Kami</h2>
    <div class="row justify-content-center g-4">

      <?php
      include("koneksi.php");
      $sql = "SELECT gambar, judul, keterangan FROM produk";
      $result = $koneksi->query($sql);

      if ($result->num_rows > 0) {
        echo '
        <style>
          .img-hover {
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            cursor: pointer;
          }
          .img-hover:hover {
            transform: scale(1.08);
            box-shadow: 0 6px 20px rgba(0,0,0,0.2);
          }
        </style>
        ';

        while ($row = $result->fetch_assoc()) {
          echo '
          <div class="col-md-4 col-sm-6" style="margin-bottom:30px;">
            <div style="
              background:#fff;
              border-radius:20px;
              box-shadow:0 4px 10px rgba(0,0,0,0.1);
              padding:20px;
              height:100%;
              transition: transform 0.3s ease;
            ">
              <div style="
                width:100%;
                height:250px;
                display:flex;
                justify-content:center;
                align-items:center;
                overflow:hidden;
                border-radius:15px;
                background-color:#f8f9fa;
              ">
                <img src="img/' . htmlspecialchars($row['gambar']) . '" 
                     alt="' . htmlspecialchars($row['judul']) . '" 
                     class="img-hover"
                     style="
                       max-height:240px;
                       max-width:90%;
                       object-fit:contain;
                       border-radius:12px;
                     ">
              </div>
              <div style="margin-top:15px;">
                <h5 style="font-weight:bold; color:#003366; margin-bottom:5px;">' . htmlspecialchars($row['judul']) . '</h5>
                <p style="color:#555; font-size:15px; margin:0;">' . htmlspecialchars($row['keterangan']) . '</p>
              </div>
            </div>
          </div>';
        }
      } else {
        echo "<p>Belum ada produk yang ditambahkan.</p>";
      }

      $koneksi->close();
      ?>
    </div>
  </div>
</section>


    </div>
  </div>
</section>

    </div>
  </div>
</section>

            
    </section>

    <!-- Penjualan -->
    <section id="penjualan" class="py-5">
      <div class="container text-center">
        <h2 class="fw-bold mb-4">Data Penjualan Produk</h2>
        <canvas id="salesChart" width="600" height="300"></canvas>


    <!--  Keterangan tambahan -->
    <div class="mt-4 text-start">
      <h5 class="fw-bold">Tentang Grafik:</h5>
      <p>
        Grafik di atas menunjukkan jumlah penjualan setiap jenis produk yang
        dihasilkan oleh PT Prima Citra Media selama 1 tahun.
        <br />Data ini membantu perusahaan dalam menentukan strategi produksi dan promosi di tahun berikutnya.
      </p>
    </div>
  </div>
</section>




    <!-- Lokasi -->
    <section id="lokasi" class="lokasi py-5">
      <div class="container">
        <h2 class="fw-bold text-center mb-4">Lokasi Kami</h2>
        <div class="row d-flex align-items-center">
          <div class="col-md-6 mb-4 mb-md-0">
            <h5 class="fw-bold">PT Prima Citra Media</h5>
            <p>
              Jl. Sumbing Raya No.9 RT/RW : 07/09, Mertoudan, Mojosongo,
              Jebres<br />
              Kota Surakarta, Jawa Tengah, 57127
            </p>
            <a
              href="https://maps.app.goo.gl/qyouDcEPBvbLpVhx9?g_st=iw"
              target="_blank"
              class="btn btn-primary mt-2"
            >
              Buka di Google Maps
            </a>
          </div>
          <div class="col-md-6">
            <div class="map-container shadow-sm">
              <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d988.8178868985597!2d110.84800041308824!3d-7.545337674145102!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a16ddec8420b1%3A0xd1bc09c7f118f2cf!2sPrima%20Citra%20Adv!5e0!3m2!1sid!2sid!4v1717475205223!5m2!1sid!2sid"
                width="100%"
                height="350"
                style="border: 0"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
              ></iframe>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Kontak -->
    <section id="kontak" class="py-5 text-center">
      <div class="container">
        <h2 class="fw-bold mb-4">Kontak Kami</h2>
        <p><strong>Telp/WA:</strong> 0823-1488-8890</p>
        <p><strong>Instagram:</strong> @primacitraadv</p>
        <p><strong>E-mail:</strong> primacitramediasolo@gmail.com</p>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3">
      <p class="mb-0">© 2025 Prima Citra Advertising | Kota Surakarta</p>
    </footer>

    <!-- Script Chart -->
    <script>
let chart; // simpan chart agar bisa diperbarui nanti

async function loadData() {
  try {
    const response = await fetch("get_grafik.php");
    const data = await response.json();

    const labels = data.map(item => item.produk);
    const values = data.map(item => item.jumlah);

    const ctx = document.getElementById("salesChart").getContext("2d");

    if (!chart) {
      // Buat chart pertama kali
      const gradient = ctx.createLinearGradient(0, 0, 0, 300);
      gradient.addColorStop(0, "#4facfe");
      gradient.addColorStop(1, "#00f2fe");

      chart = new Chart(ctx, {
        type: "bar",
        data: {
          labels: labels,
          datasets: [{
            label: "Jumlah Penjualan (Unit)",
            data: values,
            backgroundColor: gradient,
            borderRadius: 8,
            borderSkipped: false,
          }],
        },
        options: {
          scales: {
            y: { beginAtZero: true },
            x: { grid: { display: false } },
          },
          plugins: { legend: { display: true } },
          animation: { duration: 800, easing: "easeOutQuart" },
        },
      });
    } else {
      // Jika chart sudah ada, update datanya
      chart.data.labels = labels;
      chart.data.datasets[0].data = values;
      chart.update();
    }
  } catch (error) {
    console.error("Gagal memuat data grafik:", error);
  }
}

// Panggil pertama kali
loadData();

// Update otomatis setiap 5 detik
setInterval(loadData, 5000);
</script>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
