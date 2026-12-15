<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Kamsis</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        .required {
            color: red;
            font-weight: bold;
        }

        .error {
            color: red;
            font-size: 14px;
            margin-top: 5px;
        }
    </style>
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card shadow p-4">

                <h2 class="text-center mb-4">
                    Borang Permohonan Kamsis
                </h2>


                <!-- THREE BUTTONS -->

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
                    <div class="alert alert-info">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php } ?>


                <form action="proses.php" method="POST">

                    <input type="hidden"
                           name="sumber"
                           value="<?php echo htmlspecialchars($sumber); ?>">


                    <!-- NAMA -->

                    <div class="mb-3">

                        <label class="form-label">
                            Nama <span class="required">*</span>
                        </label>

                        <input type="text"
                               name="nama"
                               class="form-control"
                               placeholder="Masukkan nama anda"
                               value="<?php echo htmlspecialchars($data['nama']); ?>">

                        <?php if (isset($errors['nama'])) { ?>
                            <div class="error">
                                <?php echo $errors['nama']; ?>
                            </div>
                        <?php } ?>

                    </div>


                    <!-- EMAIL -->

                    <div class="mb-3">

                        <label class="form-label">
                            Email <span class="required">*</span>
                        </label>

                        <input type="text"
                               name="email"
                               class="form-control"
                               placeholder="Masukkan email anda"
                               value="<?php echo htmlspecialchars($data['email']); ?>">

                        <?php if (isset($errors['email'])) { ?>
                            <div class="error">
                                <?php echo $errors['email']; ?>
                            </div>
                        <?php } ?>

                    </div>


                    <!-- TUJUAN -->

                    <div class="mb-3">

                        <label class="form-label">
                            Tujuan Permohonan
                            <span class="required">*</span>
                        </label>

                        <input type="text"
                               name="tujuan"
                               class="form-control"
                               placeholder="Masukkan tujuan permohonan"
                               value="<?php echo htmlspecialchars($data['tujuan']); ?>">

                        <?php if (isset($errors['tujuan'])) { ?>
                            <div class="error">
                                <?php echo $errors['tujuan']; ?>
                            </div>
                        <?php } ?>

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