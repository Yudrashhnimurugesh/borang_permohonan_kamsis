<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Kamsis</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card shadow p-4">

                <h2 class="text-center mb-4">
                    Borang Permohonan Kamsis
                </h2>


                <!-- THREE BUTTONS AT THE TOP -->

                <div class="d-flex gap-2 mb-4">

                    <a href="index.php?sumber=session"
                       class="btn btn-primary flex-fill">
                        Session
                    </a>

                    <a href="index.php?sumber=cookies"
                       class="btn btn-success flex-fill">
                        Cookies
                    </a>

                    <a href="index.php?sumber=mysql"
                       class="btn btn-info flex-fill">
                        MySQL
                    </a>

                </div>


                <!-- Display message -->

                <?php if ($message != "") { ?>

                    <div class="alert alert-<?php echo $alertType; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>

                <?php } ?>


                <!-- APPLICATION FORM -->

                <form action="proses.php" method="POST">

                    <div class="mb-3">

                        <label class="form-label">Nama</label>

                        <input type="text"
                               name="nama"
                               class="form-control"
                               placeholder="Masukkan nama anda"
                               value="<?php echo htmlspecialchars($data['nama']); ?>"
                               required>

                    </div>


                    <div class="mb-3">

                        <label class="form-label">Email</label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               placeholder="Masukkan email anda"
                               value="<?php echo htmlspecialchars($data['email']); ?>"
                               required>

                    </div>


                    <div class="mb-3">

                        <label class="form-label">Tujuan Permohonan</label>

                        <input type="text"
                               name="tujuan"
                               class="form-control"
                               placeholder="Masukkan tujuan permohonan"
                               value="<?php echo htmlspecialchars($data['tujuan']); ?>"
                               required>

                    </div>


                    <!-- SAVE BUTTON -->

                    <button type="submit"
                            name="submit"
                            class="btn btn-primary w-100">

                        Simpan

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</body>
</html>
