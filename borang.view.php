
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Kamsis</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card shadow">

                <div class="card-body p-4">

                    <!-- THREE DATA SOURCE BUTTONS -->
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

                    <!-- FORM TITLE -->
                    <h2 class="text-center mb-4">
                        Borang Permohonan Kamsis
                    </h2>

                    <!-- MESSAGE -->
                    <?php if (!empty($message)) : ?>

                        <div class="alert alert-info">
                            <?= htmlspecialchars($message) ?>
                        </div>

                    <?php endif; ?>

                    <!-- APPLICATION FORM -->
                    <form action="proses.php" method="POST">

                        <input type="hidden"
                               name="sumber"
                               value="<?= htmlspecialchars($sumber) ?>">

                        <!-- NAME -->
                        <div class="mb-3">

                            <label class="form-label">
                                Nama
                                <span class="text-danger fw-bold">*</span>
                            </label>

                            <input type="text"
                                   name="nama"
                                   class="form-control"
                                   value="<?= htmlspecialchars($data['nama'] ?? '') ?>"
                                   required>

                            <?php if (isset($errors['nama'])) : ?>
                                <div class="text-danger small mt-1">
                                    <?= htmlspecialchars($errors['nama']) ?>
                                </div>
                            <?php endif; ?>

                        </div>

                        <!-- EMAIL -->
                        <div class="mb-3">

                            <label class="form-label">
                                Email
                                <span class="text-danger fw-bold">*</span>
                            </label>

                            <input type="text"
                                   name="email"
                                   class="form-control"
                                   value="<?= htmlspecialchars($data['email'] ?? '') ?>"
                                   required>

                            <?php if (isset($errors['email'])) : ?>
                                <div class="text-danger small mt-1">
                                    <?= htmlspecialchars($errors['email']) ?>
                                </div>
                            <?php endif; ?>

                        </div>

                        <!-- PURPOSE -->
                        <div class="mb-3">

                            <label class="form-label">
                                Tujuan Permohonan
                                <span class="text-danger fw-bold">*</span>
                            </label>

                            <textarea name="tujuan"
                                      class="form-control"
                                      rows="4"
                                      required><?= htmlspecialchars($data['tujuan'] ?? '') ?></textarea>

                            <?php if (isset($errors['tujuan'])) : ?>
                                <div class="text-danger small mt-1">
                                    <?= htmlspecialchars($errors['tujuan']) ?>
                                </div>
                            <?php endif; ?>

                        </div>

                        <!-- SAVE BUTTON -->
                        <button type="submit"
                                class="btn btn-primary w-100">
                            Simpan
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
