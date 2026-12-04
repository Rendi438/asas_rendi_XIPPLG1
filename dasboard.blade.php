
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKN 4 Tasikmalaya</title>

    <style>
         {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f5f5f5;
            font-family: "Times New Roman", serif;
        }

        .container {
            width: 720px;
            max-width: 100%;
            margin: auto;
            background: white;
        }

        header {
            height: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            background: white;
        }

        .logo {
            color: #168f99;
            font-size: 25px;
            font-weight: bold;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 25px;
            font-size: 10px;
        }

        nav {
            display: flex;
            gap: 25px;
        }

        nav a {
            font-size: 10px;
            text-decoration: none;
            color: black;
            cursor: pointer;
        }

        .page {
            display: none;
        }

        .page.active {
            display: block;
        }

        .hero {
            height: 188px;
            background: #5b76e9;
            display: flex;
            position: relative;
            padding: 20px 12px;
        }

        .hero-text {
            font-size: 10px;
            line-height: 1.5;
            width: 68%;
        }

        .poster {
            position: absolute;
            right: 42px;
            top: 12px;
            width: 132px;
            height: 166px;
            background: #e6f4ed;
            border: 3px solid #20c2c2;
            border-radius: 8px;
            text-align: center;
            padding: 8px;
            color: #13534d;
        }

        .poster h3 {
            font-size: 12px;
            margin-top: 10px;
        }

        .poster p {
            font-size: 8px;
            margin-top: 10px;
        }

        .btn-guru {
            position: absolute;
            left: 50%;
            bottom: 15px;
            transform: translateX(-50%);
            width: 140px;
            height: 34px;
            background: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-family: inherit;
            font-size: 10px;
        }

        .cards {
            height: 198px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 26px;
            padding: 18px 8.5%;
        }

        .card {
            height: 161px;
            background: #5b76e9;
            border-radius: 4px;
            padding: 6px;
            text-align: center;
            color: white;
        }

        .photo {
            height: 87px;
            background: white;
            border-radius: 4px;
        }

        .card p {
            font-size: 12px;
            margin-top: 14px;
        }

        .title {
            height: 32px;
            background: #5b76e9;
            color: white;
            padding: 8px 12px;
            font-size: 14px;
        }

        .teacher-area {
            height: 176px;
            border: 2px solid #12a0ff;
            padding: 17px 34px;
        }

        .teacher-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            grid-template-rows: repeat(2, 70px);
            gap: 10px 38px;
        }

        .teacher-card {
            background: #5b76e9;
            color: white;
            padding: 12px 10px;
            text-align: center;
        }

        .teacher-card .photo {
            height: 37px;
        }

        .teacher-card p {
            font-size: 9px;
            margin-top: 5px;
        }

        .about-title {
            height: 41px;
            background: #5b76e9;
            color: white;
            padding: 10px 20px;
            font-size: 14px;
        }

        .about-title small {
            display: block;
            font-size: 10px;
        }

        .profile {
            width: 298px;
            height: 100px;
            margin: 19px auto;
            background: #5b76e9;
            color: white;
            display: flex;
            align-items: center;
            padding: 15px 25px;
            gap: 27px;
        }

        .profile-photo {
            width: 55px;
            height: 56px;
            background: #8bb5cf;
            border-radius: 4px;
        }

        .profile-info {
            font-size: 9px;
            line-height: 1.5;
            white-space: nowrap;
        }

        .profile-info h4 {
            font-size: 10px;
            margin-bottom: 7px;
        }

        @media(max-width: 600px) {
            .cards {
                gap: 10px;
                padding: 18px 5%;
            }

            .teacher-area {
                padding: 14px 15px;
            }

            .teacher-grid {
                gap: 10px;
            }

            nav {
                gap: 12px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <header>
        <div class="brand">
            <div class="logo">◖●</div>
            <span>SMKN 4 TASIKMALAYA</span>
        </div>

        <nav>
            <a onclick="showPage('dashboard')">dashboard</a>
            <a onclick="showPage('guru')">Data Guru</a>
            <a onclick="showPage('about')">about</a>
        </nav>
    </header>

    <!-- DASHBOARD -->
    <section id="dashboard" class="page active">

        <div class="hero">

            <div class="hero-text">
                jurusan di Sekolah Menengah Kejuruan (SMK)<br>
                yang mempelajari pembuatan, pengelolaan, pengujian,<br>
                dan pemeliharaan perangkat lunak (software), aplikasi,
                situs web, serta gim
            </div>

            <div class="poster">
                <small>SMK NEGERI 4 TASIKMALAYA</small>
                <h3>PENGEMBANGAN<br>
                    PERANGKAT LUNAK<br>
                    DAN PPLG</h3>
                <p>Profil jurusan dan informasi sekolah</p>
            </div>

            <button class="btn-guru"
                onclick="showPage('guru')">
                Kenali Guru　⟶
            </button>

        </div>

        <div class="cards">

            <div class="card">
                <div class="photo"></div>
                <p>Nama1</p>
            </div>

            <div class="card">
                <div class="photo"></div>
                <p>Nama2</p>
            </div>

            <div class="card">
                <div class="photo"></div>
                <p>Nama3</p>
            </div>

            <div class="card">
                <div class="photo"></div>
                <p>Nama4</p>
            </div>

        </div>

    </section>

    <section id="guru" class="page">

        <div class="title">
            Data Guru
        </div>

        <div class="teacher-area">

            <div class="teacher-grid">

                <div class="teacher-card">
                    <div class="photo"></div>
                    <p>Bu Lisye</p>
                </div>

                <div class="teacher-card">
                    <div class="photo"></div>
                    <p>pak andi</p>
                </div>

                <div class="teacher-card">
                    <div class="photo"></div>
                    <p>pak bintang</p>
                </div>

                <div class="teacher-card">
                    <div class="photo"></div>
                    <p>Bu suminar</p>
                </div>

                <div class="teacher-card">
                    <div class="photo"></div>
                    <p>Pak imat</p>
                </div>

                <div class="teacher-card">
                    <div class="photo"></div>
                    <p>Pak adi</p>
                </div>

            </div>

        </div>

    </section>

    <section id="about" class="page">

        <div class="about-title">
            About
            <small>identitas singkat membuat web</small>
        </div>

        <div class="profile">

            <div class="profile-photo"></div>

            <div class="profile-info">

                <h4>RENDI AHMAD ZAENUDIN</h4>

                <p>kelas: XI PPLG 1</p>

                <p>hobi: tidak tahu</p>

                <p>cita-cita: membahagiakan orang tua</p>

            </div>

        </div>

    </section>

</div>

<script>
    function showPage(pageId) {

        document.querySelectorAll('.page').forEach(function(page) {
            page.classList.remove('active');
        });

        document.getElementById(pageId).classList.add('active');
    }
</script>

</body>
</html>
