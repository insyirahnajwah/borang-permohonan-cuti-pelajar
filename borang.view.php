<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Cuti Pelajar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<div class="container mt-4 mb-5">

    <!-- Butang Session, Cookies dan MySQL -->
    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="index.php?source=session" class="btn btn-primary">
            Session
        </a>

        <a href="index.php?source=cookies" class="btn btn-primary">
            Cookies
        </a>

        <a href="index.php?source=mysql" class="btn btn-primary">
            MySQL
        </a>

    </div>

    <!-- Tajuk Borang -->
    <h2 class="text-center mb-4">
        BORANG PERMOHONAN CUTI PELAJAR
    </h2>

    <!-- Mesej -->
    <?php if (!empty($message)): ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <!-- Borang Permohonan -->
    <form action="proses.php" method="POST">

        <!-- Nama Penuh -->
        <div class="mb-3">
            <label class="form-label">
                Nama Penuh <span class="text-danger">*</span>
            </label>

            <input type="text" name="nama" class="form-control"
                   value="<?= old('nama', $data) ?>">

            <div class="text-danger small mt-1">
                <?= htmlspecialchars($errors['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </div>
        </div>

        <!-- No. Pendaftaran -->
        <div class="mb-3">
            <label class="form-label">
                No. Pendaftaran <span class="text-danger">*</span>
            </label>

            <input type="text" name="no_pendaftaran" class="form-control"
                   value="<?= old('no_pendaftaran', $data) ?>">

            <div class="text-danger small mt-1">
                <?= htmlspecialchars($errors['no_pendaftaran'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </div>
        </div>

        <!-- No. Kad Pengenalan -->
        <div class="mb-3">
            <label class="form-label">
                No. Kad Pengenalan <span class="text-danger">*</span>
            </label>

            <input type="text" name="ic" class="form-control"
                   value="<?= old('ic', $data) ?>">

            <div class="text-danger small mt-1">
                <?= htmlspecialchars($errors['ic'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </div>
        </div>

        <!-- Kelas -->
        <div class="mb-3">
            <label class="form-label">
                Kelas <span class="text-danger">*</span>
            </label>

            <input type="text" name="kelas" class="form-control"
                   value="<?= old('kelas', $data) ?>">

            <div class="text-danger small mt-1">
                <?= htmlspecialchars($errors['kelas'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </div>
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label class="form-label">
                Email <span class="text-danger">*</span>
            </label>

            <input type="text" name="email" class="form-control"
                   value="<?= old('email', $data) ?>">

            <div class="text-danger small mt-1">
                <?= htmlspecialchars($errors['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </div>
        </div>

        <!-- Jenis Cuti -->
        <div class="mb-3">
            <label class="form-label">
                Jenis Cuti <span class="text-danger">*</span>
            </label>

            <select name="jenis_cuti" class="form-select">

                <option value="">Pilih Jenis Cuti</option>

                <?php
                $jenis = [
                    'Cuti Sakit',
                    'Cuti Kecemasan',
                    'Cuti Urusan Keluarga',
                    'Cuti Peribadi'
                ];

                foreach ($jenis as $pilihan) {
                    $selected = (
                        ($data['jenis_cuti'] ?? '') == $pilihan
                    ) ? 'selected' : '';

                    echo '<option value="' .
                         htmlspecialchars($pilihan, ENT_QUOTES, 'UTF-8') .
                         '" ' . $selected . '>' .
                         htmlspecialchars($pilihan, ENT_QUOTES, 'UTF-8') .
                         '</option>';
                }
                ?>

            </select>

            <div class="text-danger small mt-1">
                <?= htmlspecialchars($errors['jenis_cuti'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </div>
        </div>

        <!-- Tarikh Mula -->
        <div class="mb-3">
            <label class="form-label">
                Tarikh Mula Cuti <span class="text-danger">*</span>
            </label>

            <input type="date" name="tarikh_mula" class="form-control"
                   value="<?= old('tarikh_mula', $data) ?>">

            <div class="text-danger small mt-1">
                <?= htmlspecialchars($errors['tarikh_mula'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </div>
        </div>

        <!-- Tarikh Akhir -->
        <div class="mb-3">
            <label class="form-label">
                Tarikh Akhir Cuti <span class="text-danger">*</span>
            </label>

            <input type="date" name="tarikh_akhir" class="form-control"
                   value="<?= old('tarikh_akhir', $data) ?>">

            <div class="text-danger small mt-1">
                <?= htmlspecialchars($errors['tarikh_akhir'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </div>
        </div>

        <!-- Sebab Permohonan Cuti -->
        <div class="mb-3">
            <label class="form-label">
                Sebab Permohonan Cuti <span class="text-danger">*</span>
            </label>

            <textarea name="sebab" class="form-control" rows="3"><?= old('sebab', $data) ?></textarea>

            <div class="text-danger small mt-1">
                <?= htmlspecialchars($errors['sebab'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </div>
        </div>

        <!-- Butang Submit -->
        <button type="submit" class="btn btn-success">
            Submit
        </button>

    </form>

</div>

</body>
</html>