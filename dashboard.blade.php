
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPLG SMKN 4 Tasikmalaya</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #c5def7;
        }

        /* NAVBAR */
        header {
            width: 100%;
            height: 42px;
            background-color: #91c8f7;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 18px 0 5px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .logo img {
            width: 30px;
            height: 35px;
        }

        .logo-text {
            font-size: 13px;
        }

        .logo-text strong {
            display: block;
            font-size: 14px;
            font-weight: normal;
        }

        nav {
            display: flex;
            gap: 65px;
        }

        nav a {
            text-decoration: none;
            color: #111;
            font-size: 13px;
        }

        /* KONTEN */
        main {
            padding: 6px;
        }

        h2 {
            text-align: center;
            font-size: 16px;
            margin-bottom: 9px;
        }

        .deskripsi {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .deskripsi p {
            flex: 1;
            font-size: 13px;
            font-weight: bold;
            line-height: 1.2;
        }

        .deskripsi img {
            width: 100px;
            height: 92px;
            object-fit: contain;
        }

        /* KARTU */
        .card {
            width: 165px;
            margin-top: 27px;
        }

        .card-image {
            height: 93px;
            background-color: #d6d6d6;
        }

        .card-footer {
            height: 29px;
            background-color: #91c8f7;
        }

        /* DAFTAR KARTU */
        .cards {
            display: flex;
            justify-content: space-around;
            gap: 24px;
            margin-top: 27px;
            padding: 0 10px;
        }

        .cards .card {
            width: 120px;
            margin-top: 0;
        }

        .cards .card-image {
            height: 123px;
        }

        .cards .card-footer {
            height: 20px;
        }

        /* RESPONSIVE */
        @media (max-width: 430px) {
            header {
                padding-right: 10px;
            }

            nav {
                gap: 14px;
            }

            nav a {
                font-size: 11px;
            }

            .deskripsi p {
                font-size: 12px;
            }

            .deskripsi img {
                width: 78px;
                height: 78px;
            }

            .cards {
                gap: 12px;
                padding: 0;
            }

            .cards .card {
                width: 31%;
            }

            .cards .card-image {
                height: 95px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header>
        <div class="logo">
            <div class="logo-text">
                <strong>PPLG</strong>
                SMKN 4 Tasikmalaya
            </div>
        </div>

        <nav>
            <a href="#dashboard">Dashboard</a>
            <a href="#data-guru">Data Guru</a>
            <a href="#about">About</a>
        </nav>
    </header>

    <!-- KONTEN UTAMA -->
    <main id="dashboard">

        <h2>PENGERTIAN PPLG</h2>

        <section class="deskripsi" id="about">
            <p>
                PPLG adalah singkatan dari Pengembangan Perangkat
                Lunak dan Gim, yaitu salah satu program keahlian
                di Sekolah Menengah Kejuruan (SMK) yang berfokus
                pada pembuatan, pengembangan, pengujian, dan
                pemeliharaan perangkat lunak serta permainan
                digital. Jurusan ini merupakan perubahan nama
                dari RPL (Rekayasa Perangkat Lunak) seiring
                penerapan Kurikulum Merdeka.
            </p>

            <img src="gambar.png" alt="Ilustrasi PPLG">
        </section>

        <!-- KARTU PERTAMA -->
        <div class="card">
            <div class="card-image"></div>
            <div class="card-footer"></div>
        </div>

        <!-- KARTU INFORMASI -->
        <section class="cards" id="data-guru">

            <div class="card">
                <div class="card-image"></div>
                <div class="card-footer"></div>
            </div>

            <div class="card">
                <div class="card-image"></div>
                <div class="card-footer"></div>
            </div>

            <div class="card">
                <div class="card-image"></div>
                <div class="card-footer"></div>
            </div>

        </section>

    </main>

</body>
</html>
