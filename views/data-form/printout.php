<style>
    body {
        font-family: Arial, sans-serif;
        font-size: 10pt;
    }
    .main-table {
        width: 100%;
        border-collapse: collapse;
    }
    .main-table td {
        border: 1px solid black;
        padding: 10px;
        vertical-align: top;
    }
    .header-logo {
        position: absolute;
        top: 10px;
        left: 10px;
        width: 120px;
    }
    .header-info {
        text-align: right;
        font-size: 8pt;
    }
    .form-title {
        text-align: center;
        font-size: 14pt;
        font-weight: bold;
        margin-top: 20px;
    }
    .form-subtitle {
        text-align: center;
        font-size: 10pt;
    }
    .section-title {
        font-weight: bold;
        margin-bottom: 10px;
    }
    .sub-section-title {
        font-weight: bold;
        display: inline-block;
        width: 100px;
    }
    .radio-option, .checkbox-option {
        margin-bottom: 5px;
    }
    .table-risk {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }
    .table-risk td, .table-risk th {
        border: 1px solid black;
        padding: 5px;
        vertical-align: top;
        font-size: 9pt;
    }
    .signature-box {
        margin-top: 40px;
        text-align: right;
    }
</style>

<div class="header-logo">
    <img src="logo.png" alt="Logo">
</div>
<div class="header-info">
    <p>PT BIGS INTEGRASI TEKNOLOGI</p>
    <p>Nama Lengkap: <?= $dataForm->registrasi->nama_pasien ?? '-' ?></p>
    <p>Tanggal Lahir: <?= isset($dataForm->registrasi->tanggal_lahir) ? date('d/m/Y', strtotime($dataForm->registrasi->tanggal_lahir)) : '-' ?></p>
    <p>No. RM: <?= $dataForm->registrasi->no_rekam_medis ?? '-' ?></p>
</div>
<div class="form-title">
    PENGKAJIAN KEPERAWATAN <br> POLIKLINIK KEBIDANAN
</div>
<div class="form-subtitle">
    Tanggal Pengkajian : <?= isset($dataForm->tanggal_pengkajian) ? date('d/m/Y', strtotime($dataForm->tanggal_pengkajian)) : '-' ?> &emsp;
    Jam Pengkajian : <?= isset($dataForm->jam_pengkajian) ? date('H:i', strtotime($dataForm->jam_pengkajian)) : '-' ?> &emsp;
    Poliklinik : <?= $dataForm->klinik ?? '-' ?>
</div>

<div style="border: 1px solid black; padding: 5px; margin-top: 10px;">
    <span style="font-weight: bold;">Pengkajian saat datang (diisi oleh perawat)</span>
    <div style="margin-top: 5px;">
        <span style="display:inline-block; width: 150px;">1. Cara masuk :</span> <?= is_array($dataForm->cara_masuk) ? implode(', ', $dataForm->cara_masuk) : ($dataForm->cara_masuk ?? '-') ?>
    </div>
    <div style="margin-top: 5px;">
        <span style="display:inline-block; width: 150px;">2. Anamnesis :</span> <?= is_array($dataForm->anamnesis) ? implode(', ', $dataForm->anamnesis) : ($dataForm->anamnesis ?? '-') ?>
        <span style="display:inline-block; width: 100px; margin-left: 20px;">Diperoleh :</span> <?= $dataForm->diperoleh ?? '-' ?>
        <span style="display:inline-block; width: 100px; margin-left: 20px;">Hubungan :</span> <?= $dataForm->hubungan ?? '-' ?>
    </div>
    <div style="margin-top: 5px;">
        <span style="display:inline-block; width: 150px;">3. Keluhan utama saat ini :</span> <?= is_array($dataForm->keluhan) ? implode(', ', $dataForm->keluhan) : ($dataForm->keluhan ?? '-') ?>
    </div>
    <div style="margin-top: 5px;">
        <span style="display:inline-block; width: 150px;">4. Keadaan umum :</span> <?= !empty($dataForm->cek_fisik['keadaan_umum']) ? implode(', ', (array)$dataForm->cek_fisik['keadaan_umum']) : '-' ?>
    </div>
</div>

<table class="main-table" style="margin-top: 10px;">
    <tr>
        <td style="width: 25%;">
            <div class="section-title">Kesadaran :</div>
            <?php
                $kesadaran_options = ['compos_mentis' => 'Compos Mentis', 'apatis' => 'Apatis', 'somnolent' => 'Somnolent', 'sopor' => 'Sopor', 'soporokoma' => 'Soporokoma', 'koma' => 'Koma'];
                foreach ($kesadaran_options as $key => $label) {
                    echo '<div class="radio-option">';
                    echo '<span style="display:inline-block; width: 15px;">' . ($dataForm->kesadaran === $key ? '&#9679;' : '&#9675;') . '</span>' . $label;
                    echo '</div>';
                }
            ?>
        </td>
        <td style="width: 25%;">
            <div class="section-title">Tanda vital :</div>
            <div style="margin-bottom: 5px;">
                <span class="sub-section-title">TD :</span>
                <?= $dataForm->tanda_vital['td_value'] ?? '-' ?> mmHg
            </div>
            <div style="margin-bottom: 5px;">
                <span class="sub-section-title">P :</span>
                <?= $dataForm->tanda_vital['p_value'] ?? '-' ?> x/menit
            </div>
            <div style="margin-bottom: 5px;">
                <span class="sub-section-title">N :</span>
                <?= $dataForm->tanda_vital['n_value'] ?? '-' ?> x/menit
            </div>
            <div style="margin-bottom: 5px;">
                <span class="sub-section-title">S :</span>
                <?= $dataForm->tanda_vital['s_value'] ?? '-' ?> °C
            </div>
        </td>
        <td style="width: 25%;">
            <div class="section-title">Fungsional :</div>
            <div style="margin-bottom: 5px;">1. Alat bantu : <?= !empty($dataForm->fungsional['alat_bantu']) ? '✓' : '✗' ?></div>
            <div style="margin-bottom: 5px;">2. Prosthesa : <?= !empty($dataForm->fungsional['protesa']) ? '✓' : '✗' ?></div>
            <div style="margin-bottom: 5px;">3. Cacat tubuh : <?= !empty($dataForm->fungsional['cacat_tubuh']) ? '✓' : '✗' ?></div>
            <div style="margin-top: 10px;">4. ADL :</div>
            <div style="margin-left: 15px;">
                <span style="display:inline-block; width: 15px;">
                    <?= ($dataForm->fungsional['adl'] ?? null) === 'mandiri' ? '&#9679;' : '&#9675;' ?>
                </span> Mandiri
            </div>
            <div style="margin-left: 15px;">
                <span style="display:inline-block; width: 15px;">
                    <?= ($dataForm->fungsional['adl'] ?? null) === 'dibantu' ? '&#9679;' : '&#9675;' ?>
                </span> Dibantu
            </div>
            <div style="margin-top: 10px;">5. Riwayat jatuh :</div>
            <div style="margin-left: 15px;">
                <span style="display:inline-block; width: 15px;">
                    <?= ($dataForm->fungsional['riwayat_jatuh'] ?? null) === '+' ? '&#9679;' : '&#9675;' ?>
                </span> +
            </div>
            <div style="margin-left: 15px;">
                <span style="display:inline-block; width: 15px;">
                    <?= ($dataForm->fungsional['riwayat_jatuh'] ?? null) === '-' ? '&#9679;' : '&#9675;' ?>
                </span> -
            </div>
        </td>
        <td style="width: 25%;">
            <div class="section-title">Antropometri :</div>
            <div style="margin-bottom: 5px;">
                <span style="display:inline-block; width: 100px;">
                    <span style="display:inline-block; width: 15px;"><?= !empty($dataForm->antrapometri['bb']) ? '✓' : '✗' ?></span>Berat badan :
                </span>
                <?= $dataForm->antrapometri['bb_value'] ?? '-' ?> Kg
            </div>
            <div style="margin-bottom: 5px;">
                <span style="display:inline-block; width: 100px;">
                    <span style="display:inline-block; width: 15px;"><?= !empty($dataForm->antrapometri['tb']) ? '✓' : '✗' ?></span>Tinggi badan :
                </span>
                <?= $dataForm->antrapometri['tb_value'] ?? '-' ?> Cm
            </div>
            <div style="margin-bottom: 5px;">
                <span style="display:inline-block; width: 100px;">
                    <span style="display:inline-block; width: 15px;"><?= !empty($dataForm->antrapometri['pb']) ? '✓' : '✗' ?></span>Panjang badan (PB) :
                </span>
                <?= $dataForm->antrapometri['pb_value'] ?? '-' ?> Cm
            </div>
            <div style="margin-bottom: 5px;">
                <span style="display:inline-block; width: 100px;">
                    <span style="display:inline-block; width: 15px;"><?= !empty($dataForm->antrapometri['lk']) ? '✓' : '✗' ?></span>Lingkar kepala (LK) :
                </span>
                <?= $dataForm->antrapometri['lk_value'] ?? '-' ?> Cm
            </div>
            <div style="margin-bottom: 5px;">
                <span style="display:inline-block; width: 100px;">
                    <span style="display:inline-block; width: 15px;"><?= !empty($dataForm->antrapometri['imt']) ? '✓' : '✗' ?></span>IMT :
                </span>
                <?= $dataForm->antrapometri['imt_value'] ?? '-' ?>
            </div>
            <div style="margin-top: 10px; font-weight: bold;">Catatan :</div>
            <p style="font-size: 8pt;">PB & LK Khusus Pediatri</p>
        </td>
    </tr>
</table>

<table class="main-table" style="margin-top: 10px;">
    <tr>
        <td style="width: 50%;">
            <div style="margin-bottom: 5px;"><span style="font-weight: bold; width: 15px; display: inline-block;">c.</span> Status gizi : <?= is_array($dataForm->status_gizi) ? implode(', ', $dataForm->status_gizi) : ($dataForm->status_gizi ?? '-') ?></div>
            <div style="margin-bottom: 5px;"><span style="font-weight: bold; width: 15px; display: inline-block;">e.</span> Riwayat penyakit sekarang : <?= is_array($dataForm->riwayat_penyakit_sekarang) ? implode(', ', $dataForm->riwayat_penyakit_sekarang) : ($dataForm->riwayat_penyakit_sekarang ?? '-') ?></div>
            <div style="margin-bottom: 5px;"><span style="font-weight: bold; width: 15px; display: inline-block;">f.</span> Riwayat penyakit keluarga : <?= is_array($dataForm->riwayat_penyakit_keluarga) ? implode(', ', $dataForm->riwayat_penyakit_keluarga) : ($dataForm->riwayat_penyakit_keluarga ?? '-') ?></div>
            <div style="margin-bottom: 5px;"><span style="font-weight: bold; width: 15px; display: inline-block;">9.</span> Riwayat operasi :
                <?= isset($dataForm->riwayat_operasi['status']) ? ucfirst($dataForm->riwayat_operasi['status']) : '-' ?>
                <?= !empty($dataForm->riwayat_operasi['apa']) ? ', '.implode(', ', (array)$dataForm->riwayat_operasi['apa']) : '' ?>
                <?= !empty($dataForm->riwayat_operasi['kapan']) ? ' ('.$dataForm->riwayat_operasi['kapan'].')' : '' ?>
            </div>
            <div style="margin-bottom: 5px;"><span style="font-weight: bold; width: 15px; display: inline-block;">10.</span> Riwayat pernah dirawat di RS :
                <?= isset($dataForm->riwayat_pernah_dirawat['status']) ? ucfirst($dataForm->riwayat_pernah_dirawat['status']) : '-' ?>
                <?= !empty($dataForm->riwayat_pernah_dirawat['apa']) ? ', '.implode(', ', (array)$dataForm->riwayat_pernah_dirawat['apa']) : '' ?>
                <?= !empty($dataForm->riwayat_pernah_dirawat['kapan']) ? ' ('.$dataForm->riwayat_pernah_dirawat['kapan'].')' : '' ?>
            </div>
        </td>
    </tr>
</table>

<div class="section-title" style="margin-top: 10px;">15. Pengkajian resiko jatuh</div>
<table class="table-risk">
    <thead>
        <tr>
            <th style="width: 5%;">No.</th>
            <th style="width: 25%;">Pengkajian risiko jatuh</th>
            <th style="width: 10%;">Skala</th>
            <th style="width: 10%;">Hasil</th>
            <th style="width: 25%;"></th>
        </tr>
    </thead>
    <tbody>
<?php
$items = [
    ['label'=>'Riwayat jatuh yang baru atau dalam 3 bulan terakhir','key'=>'riwayat_jatuh'],
    ['label'=>'Diagnosa medis sekunder > 1','key'=>'diagnosa'],
    ['label'=>'Alat bantu jalan','key'=>'alat_bantu'],
    ['label'=>'Ad akses IV atau terapi heparin lock','key'=>'iv'],
    ['label'=>'Cara berjalan/berpindah','key'=>'berjalan'],
    ['label'=>'Status mental','key'=>'mental'],
];

$pengkajian = $dataForm->pengkajian_resiko_jatuh ?? [];
$total = 0;

foreach($items as $i => $item):
    $hasil = isset($pengkajian[$item['key']]) ? (int)$pengkajian[$item['key']] : 0;
    $total += $hasil;
?>
<tr>
    <td><?= $i+1 ?></td>
    <td><?= $item['label'] ?></td>
    <td><?= $hasil ?></td>
    <td><?= $hasil ?></td>
    <?php if($i===0): ?>
    <td rowspan="6" style="text-align: center; vertical-align: middle; border-left: none;">
        <p>Tidak berisiko : 0-24</p>
        <p>Risiko rendah : 25-44</p>
        <p>Risiko tinggi : >45</p>
        <br>
        <p>Lakukan intervensi <br> sesuai risiko</p>
    </td>
    <?php endif; ?>
</tr>
<?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="4" style="text-align: right; font-weight: bold;">Nilai total</td>
            <td><?= $total ?></td>
        </tr>
        <tr>
            <td colspan="4" style="text-align: right; font-weight: bold;">Kategori</td>
            <td>
                <?php
                $kategori = '-';
                if ($total >= 0 && $total <= 24) $kategori = 'Resiko Rendah';
                elseif ($total >= 25 && $total <= 50) $kategori = 'Resiko Sedang';
                elseif ($total > 50) $kategori = 'Resiko Tinggi';
                echo $kategori;
                ?>
            </td>
        </tr>
    </tfoot>
</table>

<div class="signature-box">
    <table style="width: 250px; border: 1px solid black;">
        <tr>
            <td style="border: 1px solid black; padding: 5px; text-align: center;">
                Tanggal / pukul
                <br><br>
                <?= $dataForm->petugas_tanggal ?? '-' ?>
            </td>
        </tr>
        <tr>
            <td style="border: 1px solid black; padding: 5px; text-align: center;">
                Tanda tangan <br> Petugas
            </td>
        </tr>
        <tr>
            <td style="border: 1px solid black; padding: 5px; text-align: center;">
                <?= $dataForm->petugas_nama ?? '-' ?>
            </td>
        </tr>
    </table>
</div>