<!DOCTYPE html>
<html>
<head>
    <title>Formulir Pendaftaran Siswa Baru | SMK Coding</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 30px 15px;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f4f5f7;
            font-family: Arial, sans-serif;
            color: #333;
        }

        .container {
            width: 100%;
            max-width: 550px;
            background: #fff;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        h3 {
            text-align: center;
            margin-bottom: 10px;
            font-size: 24px;
        }

        .subtitle {
            text-align: center;
            color: #888;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            background: #fff;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #e9b2c6;
        }

        .radio-group {
            display: flex;
            gap: 20px;
        }

        .radio-group label {
            font-weight: normal;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        input[type="radio"] {
            accent-color: #df9db7;
        }

        input[type="submit"] {
            width: 100%;
            padding: 13px;
            background: #e9b2c6;
            color: #553442;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background: #df9db7;
        }

        @media (max-width: 480px) {
            .container {
                padding: 25px 20px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <header>
            <h3>Formulir Pendaftaran Siswa Baru</h3>
            <p class="subtitle">SMK Coding</p>
        </header>

        <form action="proses-pendaftaran-2.php" method="POST">

            <div class="form-group">
                <label for="nama">Nama:</label>
                <input type="text" name="nama"
                    id="nama"
                    placeholder="Nama lengkap" required>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat:</label>
                <textarea name="alamat"
                    id="alamat" required></textarea>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin:</label>

                <div class="radio-group">
                    <label>
                        <input type="radio"
                            name="jenis_kelamin"
                            value="laki-laki" required>
                        Laki-laki
                    </label>

                    <label>
                        <input type="radio"
                               name="jenis_kelamin"
                               value="perempuan" required>
                        Perempuan
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label for="agama">Agama:</label>

                <select name="agama" id="agama" required>
                    <option>Islam</option>
                    <option>Kristen</option>
                    <option>Hindu</option>
                    <option>Budha</option>
                    <option>Atheis</option>
                </select>
            </div>

            <div class="form-group">
                <label for="sekolah_asal">Sekolah Asal:</label>

                <input type="text"
                    name="sekolah_asal"
                    id="sekolah_asal"
                    placeholder="Nama sekolah" required>
            </div>

            <div class="form-group">
                <input type="submit"
                       value="Daftar"
                       name="daftar">
            </div>

        </form>

    </div>

</body>
</html>
