<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $data app\datas\DataForm */
/* @var $form yii\bootstrap5\ActiveForm */
?>

<div class="data-form-form">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><?= Html::encode($this->title) ?></h3>
        </div>
        <div class="card-body">
            <?php $form = ActiveForm::begin([
            'id' => 'ajax-form',
            'enableAjaxValidation' => false,
            'enableClientValidation' => true,
            'action' => Url::to(['data-form/create', 'id_registrasi' => $id_registrasi]),
            ]); 
            ?>

            <!--input umum -->
             <?= $form->field($dataForm, 'id_registrasi')->hiddenInput()->label(false) ?>
            <?= $form->field($dataForm, 'tanggal_pengkajian')->input('date') ?>
            <?= $form->field($dataForm, 'jam_pengkajian')->input('time') ?>
            <?= $form->field($dataForm, 'klinik')->textInput(['maxlength' => true]) ?>

            <?= $form->field($dataForm, 'cara_masuk')->checkboxList(
                [
                'jalan_tanpa_dibantu' => 'Jalan Tanpa Dibantu',
                'kursi_tanpa_bantuan' => 'Kursi Tanpa Bantuan',
                'tempat_tidur_dorong' => 'Tempat Tidur Dorong',
                'lain_lain' => 'Lain-Lain',
                ],
                [
                    'item' => function ($index, $label, $name, $checked, $value) {
                        $checkedAttr = $checked ? 'checked' : '';
                        return '<div class="form-check form-check-inline">' .
                            '<input type="checkbox" name="' . $name . '" value="' . $value . '" ' . $checkedAttr . ' class="form-check-input" id="warna_kulit_' . $index . '">' .
                            '<label class="form-check-label" for="warna_kulit_' . $index . '">' . $label . '</label>' .
                            '</div>';
                    }
                ]
            )->label('Cara Masuk') ?>
            <?= $form->field($dataForm, 'anamnesis')->checkboxList(
                [
                'autoanamnesis' => 'Autoanamnesis',
                'aloanamnesis' => 'Aloanamnesis',
                ],
                [
                    'item' => function ($index, $label, $name, $checked, $value) {
                        $checkedAttr = $checked ? 'checked' : '';
                        return '<div class="form-check form-check-inline">' .
                            '<input type="checkbox" name="' . $name . '" value="' . $value . '" ' . $checkedAttr . ' class="form-check-input" id="warna_kulit_' . $index . '">' .
                            '<label class="form-check-label" for="warna_kulit_' . $index . '">' . $label . '</label>' .
                            '</div>';
                    }
                ]
            )->label('Anamnesis') ?>
            <?= $form->field($dataForm, 'diperoleh')->textInput(['maxlength' => true]) ?>
            <?= $form->field($dataForm, 'hubungan')->textInput(['maxlength' => true]) ?>
            <?= $form->field($dataForm, 'alergi')->textInput(['maxlength' => true]) ?>
            <?= $form->field($dataForm, 'keluhan')->textInput(['maxlength' => true]) ?>

            <!-- Cek Fisik Section --> 
            <h5 class="mt-4">Cek Fisik</h5>
            <?= $form->field($dataForm, 'cek_fisik[keadaan_umum]')->checkboxList(
                [
                'tidak_tampak_sakit' => 'Tidak Tampak Sakit',
                'sakit_ringan' => 'Sakit Ringan',
                'sedang' => 'Sedang',
                'Berat' => 'Berat',
                ],
                [
                    'item' => function ($index, $label, $name, $checked, $value) {
                        $checkedAttr = $checked ? 'checked' : '';
                        return '<div class="form-check form-check-inline">' .
                            '<input type="checkbox" name="' . $name . '" value="' . $value . '" ' . $checkedAttr . ' class="form-check-input" id="warna_kulit_' . $index . '">' .
                            '<label class="form-check-label" for="warna_kulit_' . $index . '">' . $label . '</label>' .
                            '</div>';
                    }
                ]
            )->label('Keadaan Umum') ?>
            <?= $form->field($dataForm, 'cek_fisik[warna_kulit]')->checkboxList(
                [
                'normal' => 'Normal',
                'sianosis' => 'Sianosis',
                'pucat' => 'Pucat',
                'kemerahan' => 'Kemerahan',
                ],
                [
                    'item' => function ($index, $label, $name, $checked, $value) {
                        $checkedAttr = $checked ? 'checked' : '';
                        return '<div class="form-check form-check-inline">' .
                            '<input type="checkbox" name="' . $name . '" value="' . $value . '" ' . $checkedAttr . ' class="form-check-input" id="warna_kulit_' . $index . '">' .
                            '<label class="form-check-label" for="warna_kulit_' . $index . '">' . $label . '</label>' .
                            '</div>';
                    }
                ]
            )->label('Warna Kulit') ?>
<div class="row">
    <!-- Kesadaran -->
    <div class="col-md-3 border-end">
        <?= $form->field($dataForm, 'kesadaran')->radioList([
            'compos_mentis' => 'Compos Mentis',
            'apatis' => 'Apatis',
            'somnolent' => 'Somnolent',
            'sopor' => 'Sopor',
            'soporokoma' => 'Soporokoma',
            'koma' => 'Koma',
        ], [
            'item' => function($index, $label, $name, $checked, $value) {
                return '<div class="form-check mb-1">'
                    . Html::radio($name, $checked, [
                        'value' => $value,
                        'class' => 'form-check-input',
                        'id'    => 'kesadaran_' . $index
                    ])
                    . Html::label($label, 'kesadaran_' . $index, ['class' => 'form-check-label ms-1'])
                    . '</div>';
            },
            'class' => 'd-flex flex-column'
        ])->label('Kesadaran') ?>
    </div>

    <!-- Tanda Vital -->
    <div class="col-md-3 border-end">
        <label class="control-label">Tanda Vital</label>
        <div class="d-flex flex-column gap-2 mt-2">
            <?php
            $tandaVital = $dataForm->tanda_vital ?? [];
            foreach(['td','p','n','s'] as $tv): ?>
                <div class="d-flex align-items-center gap-2">
                    <?= Html::checkbox("DataForm[tanda_vital][$tv]", isset($tandaVital[$tv]), [
                        'class' => 'form-check-input', 
                        'id' => "tanda_vital_$tv"
                    ]) ?>
                    <label class="form-check-label" for="tanda_vital_<?= $tv ?>"><?= strtoupper($tv) ?> :</label>
                    <?= Html::textInput("DataForm[tanda_vital][{$tv}_value]", $tandaVital["{$tv}_value"] ?? '', [
                        'class' => 'form-control flex-fill',
                        'placeholder' => $tv=='td'?'mmHg':($tv=='s'?'°C':'x/menit')
                    ]) ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Fungsional -->
    <div class="col-md-3 border-end">
        <label class="control-label">Fungsional</label>
        <div class="d-flex flex-column gap-2 mt-2">
            <?php
            $fungsional = $dataForm->fungsional ?? [];
            foreach(['alat_bantu_value','protesa_value','cacat_tubuh_value'] as $f): ?>
                <div class="d-flex align-items-center gap-2">
                    <label for="<?= $f ?>"><?= ucfirst(str_replace('_', ' ', $f)) ?> :</label>
                    <?= Html::textInput("DataForm[fungsional][$f]", $fungsional[$f] ?? '', ['class'=>'form-control flex-fill','placeholder'=>'Sebutkan...']) ?>
                </div>
            <?php endforeach; ?>

            <div class="mt-2">
                <label class="d-block">ADL :</label>
                <?= Html::radioList("DataForm[fungsional][adl]", $fungsional['adl'] ?? null, ['mandiri'=>'Mandiri','dibantu'=>'Dibantu'], [
                    'item' => function($index, $label, $name, $checked, $value){
                        return '<div class="form-check form-check-inline">'
                            . Html::radio($name,$checked,['value'=>$value,'class'=>'form-check-input','id'=>'adl_'.$index])
                            . Html::label($label,'adl_'.$index,['class'=>'form-check-label ms-1'])
                            . '</div>';
                    }
                ]) ?>
            </div>

            <div class="mt-2">
                <label class="d-block">Riwayat jatuh :</label>
                <?= Html::radioList("DataForm[fungsional][riwayat_jatuh]", $fungsional['riwayat_jatuh'] ?? null, ['+'=>'+','-'=>'-'], [
                    'item' => function($index,$label,$name,$checked,$value){
                        return '<div class="form-check form-check-inline">'
                            . Html::radio($name,$checked,['value'=>$value,'class'=>'form-check-input','id'=>'riwayat_jatuh_'.$index])
                            . Html::label($label,'riwayat_jatuh_'.$index,['class'=>'form-check-label ms-1'])
                            . '</div>';
                    }
                ]) ?>
            </div>
        </div>
    </div>

    <!-- Antrapometri -->
    <div class="col-md-3">
        <label class="control-label">Antrapometri</label>
        <div class="mt-2">
            <?php
            $antrapometri = $dataForm->antrapometri ?? [];
            foreach(['bb','tb','pb','lk','imt'] as $a): ?>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <?= Html::checkbox("DataForm[antrapometri][$a]", isset($antrapometri[$a]), [
                        'class'=>'form-check-input','id'=>"antrapometri_$a"
                    ]) ?>
                    <label for="antrapometri_<?= $a ?>"><?= strtoupper($a) ?> :</label>
                    <?= Html::textInput("DataForm[antrapometri][{$a}_value]", $antrapometri["{$a}_value"] ?? '', [
                        'class'=>'form-control flex-fill',
                        'id'=>$a.'_value',
                        'readonly'=>($a=='imt')
                    ]) ?>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
        $this->registerJs(<<<JS
            function hitungIMT() {
                let bb = parseFloat(document.getElementById('bb_value').value);
                let tb = parseFloat(document.getElementById('tb_value').value);
                if(!isNaN(bb) && !isNaN(tb) && tb>0){
                    let tbMeter = tb/100;
                    let imt = bb/(tbMeter*tbMeter);
                    document.getElementById('imt_value').value = imt.toFixed(2);
                } else {
                    document.getElementById('imt_value').value = '';
                }
            }
            document.getElementById('bb_value').addEventListener('input',hitungIMT);
            document.getElementById('tb_value').addEventListener('input',hitungIMT);
        JS);
        ?>
        <div class="mt-3">
            <label class="control-label">Catatan :</label>
            <p class="text-muted">PB & LK Khusus Pediatri</p>
        </div>
    </div>
</div>


        <!--Section -->
            <?= $form->field($dataForm, 'status_gizi')->checkboxList(
                [
                'ideal' => 'Ideal',
                'kurang' => 'Kurang',
                'obesitas' => 'Obesitas / overweight',
                'lain_lain' => 'Lain-lain',
                ],
                [
                    'item' => function ($index, $label, $name, $checked, $value) {
                        $checkedAttr = $checked ? 'checked' : '';
                        return '<div class="form-check form-check-inline">' .
                            '<input type="checkbox" name="' . $name . '" value="' . $value . '" ' . $checkedAttr . ' class="form-check-input" id="warna_kulit_' . $index . '">' .
                            '<label class="form-check-label" for="warna_kulit_' . $index . '">' . $label . '</label>' .
                            '</div>';
                    }
                ]
                )->label('Status Gizi') ?>
            <?= $form->field($dataForm, 'riwayat_penyakit_sekarang')->textInput(['maxlength' => true])->label('Riwayat Penyakit Sekarang') ?>
            <?= $form->field($dataForm, 'riwayat_penyakit_dulu')->checkboxList(
                [
                    'dm' => 'DM',
                    'hipertensi' => 'Hipertensi',
                    'jantung' => 'Jantung',
                    'lain_lain' => 'Lain-lain',
                ],
                [
                    'item' => function ($index, $label, $name, $checked, $value) {
                        $checkedAttr = $checked ? 'checked' : '';
                        return '<div class="form-check form-check-inline">' .
                            '<input type="checkbox" name="' . $name . '" value="' . $value . '" ' . $checkedAttr . ' class="form-check-input" id="warna_kulit_' . $index . '">' .
                            '<label class="form-check-label" for="warna_kulit_' . $index . '">' . $label . '</label>' .
                            '</div>';
                    }
                ]
                )->label('Riwayat Penyakit Dulu') ?>
                <?= $form->field($dataForm, 'riwayat_penyakit_keluarga')->textInput(['maxlength' => true])->label('Riwayat Penyakit Keluarga') ?>

                <div class="form-group">
                    <label class="control-label d-block">Riwayat Operasi</label>
                    <div class="d-flex align-items-center gap-3">
                        <?= Html::radioList('DataForm[riwayat_operasi][status]', $dataForm->riwayat_operasi['status'] ?? null, [
                            'tidak' => 'Tidak',
                            'ya'    => 'Ya',
                        ], [
                            'class' => 'd-flex gap-3',
                            'itemOptions' => [
                                'class' => 'form-check-input me-1'
                            ],
                            'id' => 'riwayat_operasi_radio'
                        ]) ?>
                    </div>

                    <div id="riwayat_operasi_fields" class="mt-2" style="display:none;">
                        <div class="align-items-end gap-2 mb-2">
                            <label for="riwayat_operasi_apa" class="me-2">Operasi apa:</label>
                            <?= Html::textInput('DataForm[riwayat_operasi][apa]', $dataForm->riwayat_operasi['apa'] ?? null, [
                                'id' => 'riwayat_operasi_apa',
                                'class' => 'form-control w-auto',
                                'placeholder' => 'Sebutkan jenis operasi...'
                            ]) ?>
                        </div>

                        <div class="align-items-end gap-2">
                            <label for="riwayat_operasi_kapan" class="me-2">Kapan:</label>
                            <?= Html::textInput('DataForm[riwayat_operasi][kapan]', $dataForm->riwayat_operasi['kapan'] ?? null, [
                                'id' => 'riwayat_operasi_kapan',
                                'class' => 'form-control w-auto',
                                'placeholder' => 'Tahun atau tanggal operasi...'
                            ]) ?>
                        </div>
                    </div>
                </div>

                <?php
                $this->registerJs(<<<JS
                function toggleRiwayatOperasiFields() {
                    var status = $('input[name="DataForm[riwayat_operasi][status]"]:checked').val();
                    if(status === 'ya') {
                        $('#riwayat_operasi_fields').slideDown();
                    } else {
                        $('#riwayat_operasi_fields').slideUp();
                        $('#riwayat_operasi_fields').find('input').val('');
                    }
                }
                toggleRiwayatOperasiFields();
                $('input[name="DataForm[riwayat_operasi][status]"]').on('change', function() {
                    toggleRiwayatOperasiFields();
                });
                JS);
                ?>

                <div class="form-group">
                    <label class="control-label d-block">Riwayat Operasi</label>
                    <div class="d-flex align-items-center gap-3">
                        <?= Html::radioList('DataForm[riwayat_pernah_dirawat][status]', $dataForm->riwayat_pernah_dirawat['status'] ?? null, [
                            'tidak' => 'Tidak',
                            'ya'    => 'Ya',
                        ], [
                            'class' => 'd-flex gap-3',
                            'itemOptions' => [
                                'class' => 'form-check-input me-1'
                            ],
                            'id' => 'riwayat_pernah_dirawat_radio'
                        ]) ?>
                    </div>

                    <div id="riwayat_pernah_dirawat_fields" class="mt-2" style="display:none;">
                        <div class="align-items-end gap-2 mb-2">
                            <label for="riwayat_pernah_dirawat_apa" class="me-2">Operasi apa:</label>
                            <?= Html::textInput('DataForm[riwayat_pernah_dirawat][apa]', $dataForm->riwayat_pernah_dirawat['apa'] ?? null, [
                                'id' => 'riwayat_pernah_dirawat_apa',
                                'class' => 'form-control w-auto',
                                'placeholder' => 'Sebutkan jenis operasi...'
                            ]) ?>
                        </div>

                        <div class="align-items-end gap-2">
                            <label for="riwayat_pernah_dirawat_kapan" class="me-2">Kapan:</label>
                            <?= Html::textInput('DataForm[riwayat_pernah_dirawat][kapan]', $dataForm->riwayat_pernah_dirawat['kapan'] ?? null, [
                                'id' => 'riwayat_operasi_kapan',
                                'class' => 'form-control w-auto',
                                'placeholder' => 'Tahun atau tanggal operasi...'
                            ]) ?>
                        </div>
                    </div>
                </div>

                <?php
                $this->registerJs(<<<JS
                function toggleRiwayatOperasiFields() {
                    var status = $('input[name="DataForm[riwayat_operasi][status]"]:checked').val();
                    if(status === 'ya') {
                        $('#riwayat_operasi_fields').slideDown();
                    } else {
                        $('#riwayat_operasi_fields').slideUp();
                        $('#riwayat_operasi_fields').find('input').val('');
                    }
                }
                toggleRiwayatOperasiFields();
                $('input[name="DataForm[riwayat_operasi][status]"]').on('change', function() {
                    toggleRiwayatOperasiFields();
                });
                JS);
                ?>



            <!-- Section Pengkajian  -->
            <div class="form-group">
                <label class="control-label">Pengkajian Risiko Jatuh</label>
                <?= Html::hiddenInput('DataForm[pengkajian_resiko_jatuh_total]', $dataForm->pengkajian_resiko_jatuh_total ?? 0, ['id' => 'input_total_nilai']) ?>
                <?= Html::hiddenInput('DataForm[pengkajian_resiko_jatuh_kategori]', $dataForm->pengkajian_resiko_jatuh_kategori ?? '-', ['id' => 'input_kategori_resiko']) ?>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Resiko</th>
                            <th>Skala</th>
                            <th>Hasil</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $items = [
                            ['label'=>'Riwayat jatuh yang baru atau dalam 3 bulan terakhir','key'=>'riwayat_jatuh','options'=>[0=>'Tidak (0)',25=>'Ya (25)']],
                            ['label'=>'Diagnosa medis sekunder > 1','key'=>'diagnosa','options'=>[0=>'Tidak (0)',15=>'Ya (15)']],
                            ['label'=>'Alat bantu jalan','key'=>'alat_bantu','options'=>[0=>'Mandiri / kursi roda (0)',15=>'Penopang, tongkat/walker (15)',16=>'Mencengkeram furniture (16)']],
                            ['label'=>'Ada akses IV atau terapi heparin lock','key'=>'iv','options'=>[0=>'Tidak (0)',20=>'Ya (20)']],
                            ['label'=>'Cara berjalan/berpindah','key'=>'berjalan','options'=>[0=>'Normal (0)',10=>'Lemah, langkah diseret (10)',20=>'Terganggu, perlu bantuan (20)']],
                            ['label'=>'Status mental','key'=>'mental','options'=>[0=>'Orientasi sesuai kemampuan diri (0)',15=>'Lupa keterbatasan diri (15)']],
                        ];

                        foreach($items as $i => $item): ?>
                        <tr>
                            <td><?= $i+1 ?></td>
                            <td><?= $item['label'] ?></td>
                            <td>
                                <?= Html::radioList('DataForm[pengkajian_resiko_jatuh]['.$item['key'].']', $dataForm->pengkajian_resiko_jatuh[$item['key']] ?? null, $item['options'], ['class'=>'form-check']) ?>
                            </td>
                            <td><span class="hasil" data-target="<?= $item['key'] ?>">0</span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Nilai Total</th>
                            <th><span id="total_nilai">0</span></th>
                        </tr>
                        <tr>
                            <th colspan="3" class="text-end">Kategori</th>
                            <th><span id="kategori_resiko">-</span></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <?php
            $this->registerJs(<<<JS
            function hitungTotal() {
                let total = 0;
                $('input[type=radio]:checked').each(function() {
                    let val = parseInt($(this).val());
                    total += isNaN(val) ? 0 : val;

                    let name = $(this).attr('name');
                    let match = name.match(/\\[(.*?)\\]/g); 
                    let target = match ? match.pop().replace(/\\[|\\]/g,'') : null;

                    if (target) {
                        $('.hasil[data-target="'+target+'"]').text(val);
                    }
                });

                $('#total_nilai').text(total);
                $('#input_total_nilai').val(total);

                let kategori = '-';
                if(total >= 0 && total <= 24) kategori = 'Resiko Rendah';
                else if(total >= 25 && total <= 50) kategori = 'Resiko Sedang';
                else if(total > 50) kategori = 'Resiko Tinggi';

                $('#kategori_resiko').text(kategori);
                $('#input_kategori_resiko').val(kategori);
            }

            $('input[type=radio]').on('change', hitungTotal);
            hitungTotal();
            JS);
            ?>


            <!-- field tambahan -->
            <h5 class="mt-4">Petugas</h5>
            <?= $form->field($dataForm, 'petugas_tanggal')->input('date') ?>
            <?= $form->field($dataForm, 'petugas_nama')->textInput(['maxlength' => true]) ?>

            <div class="form-group mt-4">
                <?= Html::submitButton('Simpan', ['class' => 'btn btn-success']) ?>
                <?= Html::a('Print', ['data-form/print-out', 'id_form_data' => $dataForm->id_form_data], [
                        'class' => 'btn btn-primary ms-2',
                        'target' => '_blank'
                    ]) ?>
            </div>

           <?php ActiveForm::end(); ?>
            <div id="result"></div>

            <?php
            $script = <<< JS
            $('#ajax-form').on('beforeSubmit', function(e) {
                e.preventDefault();
                var form = $(this);
                $.ajax({
                    url: form.attr('action'),
                    type: 'post',
                    data: form.serialize(),
                    success: function(res){
                        
                        $('#result').html(res.message);
                        
                        
                        form[0].reset();
                    },
                    error: function(){
                        alert('Gagal simpan data');
                    }
                });
                return false;
            });
            JS;
            $this->registerJs($script);
            ?>
        </div>
    </div>
</div>
