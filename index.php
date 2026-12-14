<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>My Daily Journal</title>
        <link rel="icon" href="img/camera2.svg" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"/>
    </head>
    <body>

    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">My Daily Journal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 fw-semibold">
                    <li class="nav-item">
                        <a class="nav-link" href="#hero"><i class="bi bi-house-door"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#article"><i class="bi bi-newspaper"></i> Article</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#gallery"><i class="bi bi-images"></i> Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#schedule"><i class="bi bi-calendar3"></i> Schedule</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#profile"><i class="bi bi-person-circle"></i> Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php"><i class="bi bi-box-arrow-in-right"></i> Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- nav end -->
    
    <!-- hero begin -->
    <section id="hero" class="text-center p-5 bg-primary-subtle text-sm-start">
        <div class="container">
            <div class="d-sm-flex flex-sm-row-reverse align-items-center justify-content-between">
                <img src="img/camera2.svg" class="img-fluid" width="300" />
                <div>
                    <h1>Create Memories, Save Memories, Everyday</h1>
                    <h4>Capturing all daily activities, without exception.</h4>
                    <span id="tanggal"></span>
                    <span id="jam"></span>
                </div>
            </div>
        </div>
    </section>
    <!-- hero end -->
    
    <!-- article begin -->
    <section id="article" class="text-center p-5">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">Article</h1>
            <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
                <?php
                $sql = "SELECT * FROM article ORDER BY tanggal DESC";
                $hasil = $conn->query($sql); 

                while($row = $hasil->fetch_assoc()){ 
                ?>    
                <!-- col begin -->
                <div class="col">
                    <div class="card h-100">
                        <img src="img/<?= $row['gambar'] ?>" class="card-img-top" alt="<?= $row['judul'] ?>" />
                        <div class="card-body">
                            <h5 class="card-title"><?= $row['judul'] ?></h5>
                            <p class="card-text"><?= $row['isi'] ?></p>
                        </div>
                        <div class="card-footer">
                            <small class="text-body-secondary"><?= $row['tanggal'] ?></small>
                        </div>
                    </div>
                </div>
                <!-- col end -->
                <?php
                }
                ?>    
            </div>        
        </div>
    </section>
    <!-- article end -->

    <!-- gallery begin -->
    <section id="gallery" class="text-center p-5 bg-warning-subtle">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">Gallery</h1>
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <div id="carouselExample" class="carousel slide">
                        <div class="carousel-inner rounded shadow-sm">
                            <div class="carousel-item active">
                                <img src="img/bunga3.jpeg" class="d-block w-100" alt="bunga3">
                            </div>
                            <div class="carousel-item">
                                <img src="img/bunga2.jpeg" class="d-block w-100" alt="bunga2">
                            </div>
                            <div class="carousel-item">
                                <img src="img/bunga1.jpeg" class="d-block w-100" alt="bunga1">
                            </div>
                            <div class="carousel-item">
                                <img src="img/hutan.jpeg" class="d-block w-100" alt="hutan">
                            </div>
                            <div class="carousel-item">
                                <img src="img/pantai.jpeg" class="d-block w-100" alt="pantai">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- gallery end -->

    <!-- schedule begin -->
    <section id="schedule" class="text-center p-5">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">Jadwal Kuliah & Kegiatan Mahasiswa</h1>
            <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
                <!-- Senin -->
                <div class="col">
                    <div class="card h-100 border-primary shadow-sm">
                        <div class="card-header bg-primary text-white fw-bold py-3">Senin</div>
                        <div class="card-body d-flex flex-column justify-content-center">
                            <div class="mb-3">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-1">09:30 - 12:00</span>
                                <h6 class="card-title fw-bold mb-0">Logika Informatika</h6>
                                <small class="text-body-secondary">Ruang H.3.8</small>
                            </div>
                            <hr class="my-2 text-secondary opacity-25">
                            <div>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-1">14:10 - 15:50</span>
                                <h6 class="card-title fw-bold mb-0">Basis Data</h6>
                                <small class="text-body-secondary">Ruang H.5.4</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Selasa -->
                <div class="col">
                    <div class="card h-100 border-success shadow-sm">
                        <div class="card-header bg-success text-white fw-bold py-3">Selasa</div>
                        <div class="card-body d-flex flex-column justify-content-center">
                            <div class="mb-3">
                                <span class="badge bg-success-subtle text-success border border-success-subtle mb-1">07:00 - 09:30</span>
                                <h6 class="card-title fw-bold mb-0">Sistem Operasi</h6>
                                <small class="text-body-secondary">Ruang H.3.1</small>
                            </div>
                            <hr class="my-2 text-secondary opacity-25">
                            <div>
                                <span class="badge bg-success-subtle text-success border border-success-subtle mb-1">12:30 - 15:00</span>
                                <h6 class="card-title fw-bold mb-0">Rekayasa Perangkat Lunak</h6>
                                <small class="text-body-secondary">Ruang H.5.8</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rabu -->
                <div class="col">
                    <div class="card h-100 border-danger shadow-sm">
                        <div class="card-header bg-danger text-white fw-bold py-3">Rabu</div>
                        <div class="card-body d-flex flex-column justify-content-center">
                            <div class="mb-2">
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle mb-1">09:30 - 12:00</span>
                                <h6 class="card-title fw-bold mb-0">Kriptografi</h6>
                                <small class="text-body-secondary">Ruang H.7.1 | Kulino</small>
                            </div>
                            <hr class="my-2 text-secondary opacity-25">
                            <div class="mb-2">
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle mb-1">12:30 - 14:10</span>
                                <h6 class="card-title fw-bold mb-0">Pemrograman Berbasis Web</h6>
                                <small class="text-body-secondary">Ruang H.7.1</small>
                            </div>
                            <hr class="my-2 text-secondary opacity-25">
                            <div>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle mb-1">16:20 - 18:00</span>
                                <h6 class="card-title fw-bold mb-0">Basis Data</h6>
                                <small class="text-body-secondary">Ruang D.3.M</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kamis -->
                <div class="col">
                    <div class="card h-100 border-warning shadow-sm">
                        <div class="card-header bg-warning text-dark fw-bold py-3">Kamis</div>
                        <div class="card-body d-flex flex-column justify-content-center align-items-center">
                            <p class="card-text text-body-tertiary fw-medium my-3">Tidak Ada Jadwal</p>
                        </div>
                    </div>
                </div>

                <!-- Jumat -->
                <div class="col">
                    <div class="card h-100 border-info shadow-sm">
                        <div class="card-header bg-info text-white fw-bold py-3">Jumat</div>
                        <div class="card-body d-flex flex-column justify-content-center">
                            <div class="mb-3">
                                <span class="badge bg-info-subtle text-info border border-info-subtle mb-1">09:30 - 12:00</span>
                                <h6 class="card-title fw-bold mb-0">Probabilitas dan Statistik</h6>
                                <small class="text-body-secondary">Ruang G.3.2</small>
                            </div>
                            <hr class="my-2 text-secondary opacity-25">
                            <div>
                                <span class="badge bg-info-subtle text-info border border-info-subtle mb-1">12:30 - 15:00</span>
                                <h6 class="card-title fw-bold mb-0">Penambangan Data</h6>
                                <small class="text-body-secondary">Ruang H.5.1 | Kulino</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sabtu -->
                <div class="col">
                    <div class="card h-100 border-secondary shadow-sm">
                        <div class="card-header bg-secondary text-white fw-bold py-3">Sabtu</div>
                        <div class="card-body d-flex flex-column justify-content-center align-items-center">
                            <p class="card-text text-body-tertiary fw-medium my-3">Tidak Ada Jadwal</p>
                        </div>
                    </div>
                </div>

                <!-- Minggu -->
                <div class="col">
                    <div class="card h-100 border-dark shadow-sm">
                        <div class="card-header bg-dark text-white fw-bold py-3">Minggu</div>
                        <div class="card-body d-flex flex-column justify-content-center align-items-center">
                            <p class="card-text text-body-tertiary fw-medium my-3">Tidak Ada Jadwal</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- schedule end -->

    <!-- profile begin -->
    <section id="profile" class="p-5 bg-info-subtle">
        <div class="container">
            <h1 class="fw-bold display-4 text-center pb-4 pt-4 pt-md-0">Profil Mahasiswa</h1>
            <div class="row align-items-center justify-content-center g-4">
                <div class="col-12 col-md-4 text-center text-md-end pe-md-4">
                    <img src="img/foto profile.jpg" class="rounded-circle img-fluid shadow border border-4 border-white" alt="Foto Profil" width="200" height="200" style="object-fit: cover;">
                </div>
                <div class="col-12 col-md-6 text-center text-md-start">
                    <h2 class="fw-bold mb-3 text-dark">Alya Nuha Shabira Faidh</h2>
                    <div class="d-flex justify-content-center justify-content-md-start">
                        <table class="table table-borderless align-middle text-start" style="--bs-table-bg: transparent; width: auto; max-width: 100%;">
                            <tbody>
                                <tr>
                                    <th scope="row" class="ps-0 fw-bold text-nowrap" style="width: 120px;">NIM</th>
                                    <td class="px-1">:</td>
                                    <td>A11.2025.16370</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="ps-0 fw-bold text-nowrap">Program Studi</th>
                                    <td class="px-1">:</td>
                                    <td>Teknik Informatika</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="ps-0 fw-bold text-nowrap">Email</th>
                                    <td class="px-1">:</td>
                                    <td class="text-break">111202516370@mhs.dinus.ac.id</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="ps-0 fw-bold text-nowrap">Telepon</th>
                                    <td class="px-1">:</td>
                                    <td>+62 877-1165-8755</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="ps-0 fw-bold text-nowrap">Alamat</th>
                                    <td class="px-1">:</td>
                                    <td>Gedawang, Banyumanik, Semarang</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- profile end -->

    <!-- footer begin -->
    <footer class="text-center p-5">
        <div>
            <a href="https://www.instagram.com/alyaansf16_?mdxt=a2UwNmE3eGJ3aG1k"><i class="bi bi-instagram h2 p-2 text-dark"></i></a>
            <a href="https://github.com/dhrahaya"><i class="bi bi-github h2 p-2 text-dark"></i></a>
            <a href="https://wa.me/6281936430371"><i class="bi bi-whatsapp h2 p-2 text-dark"></i></a>
        </div>
        <div>
            Alya Nuha Shabira Faidh &copy; 2026    
        </div>
    </footer>
    <!-- footer end -->

    <!-- Tombol Back to Top -->
    <button
        id="backToTop"
        class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 d-none">
        <i class="bi bi-arrow-up" title="Back to Top"></i>
    </button>
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"> 
    </script>
    <script type="text/javascript">
        function tampilWaktu() {
            const waktu = new Date();
            const tanggal = waktu.getDate();
            const bulan = waktu.getMonth();
            const tahun = waktu.getFullYear();
            const jam = waktu.getHours();
            const menit = waktu.getMinutes();
            const detik = waktu.getSeconds();

            const arrBulan = ["1", "2", "3", "4","5","6","7","8","9","10","11","12"];

            const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
            const jam_full = jam + ":" + menit + ":" + detik;
            
            document.getElementById("tanggal").innerHTML = tanggal_full;    
            document.getElementById("jam").innerHTML = jam_full;
        }

        setInterval(tampilWaktu, 1000);
    </script>
    <script type="text/javascript"> 
        const backToTop = document.getElementById("backToTop");

        window.addEventListener("scroll", function () {
            if (window.scrollY > 300) {
                backToTop.classList.remove("d-none");
                backToTop.classList.add("d-block");
            } else {
                backToTop.classList.remove("d-block");
                backToTop.classList.add("d-none");
            }
        });

        backToTop.addEventListener("click", function () {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    </script>
    </body>
</html>