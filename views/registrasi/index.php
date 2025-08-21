<?php
/** @var yii\web\View $this */
use yii\helpers\Html;
use yii\grid\GridView;
use yii\grid\ActionColumn;

$this->title = 'Data Registrasi';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="registrasi-index">
    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title m-0">
                <i class="fas fa-users"></i> <?= Html::encode($this->title) ?>
            </h3>
            <?= Html::a('<i class="fas fa-plus"></i> Tambah Registrasi', 
                ['create'], 
                ['class' => 'btn btn-primary btn-sm']) ?>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'summary' => false,
                    'tableOptions' => ['class' => 'table table-striped table-hover table-bordered mb-0'],
                    'pager' => [
                        'options' => ['class' => 'pagination justify-content-center m-3'],
                        
                    ],
                    'columns' => [
                        ['class' => 'yii\grid\SerialColumn', 'header' => 'No'],
                        [
                            'attribute' => 'no_registrasi',
                            'headerOptions' => ['style' => 'color:#212529; font-weight:bold; background:#f8f9fa;'],
                            'contentOptions' => ['class' => 'text-center fw-bold'],
                        ],
                        [
                            'attribute' => 'no_rekam_medis',
                            'contentOptions' => ['class' => 'text-center'],
                        ],
                        'nama_pasien',
                        [
                            'attribute' => 'tanggal_lahir',
                            'format' => ['date', 'php:d M Y'], 
                            'contentOptions' => ['class' => 'text-center'],
                        ],
                        'nik',
                        [
                            'attribute' => 'create_by',
                            'format' => 'raw',
                            'value' => fn($model) => '<span class="badge bg-success">'.$model->create_by.'</span>',
                            'contentOptions' => ['class' => 'text-center'],
                        ],
                        [
                            'attribute' => 'create_time_at',
                            'format' => ['datetime', 'php:d M Y H:i'],
                            'contentOptions' => ['class' => 'text-center'],
                        ],
                        [
                            'attribute' => 'update_by',
                            'format' => 'raw',
                            'value' => fn($model) => '<span class="badge bg-info">'.$model->update_by.'</span>',
                            'contentOptions' => ['class' => 'text-center'],
                        ],
                        [
                            'attribute' => 'update_time_at',
                            'format' => ['datetime', 'php:d M Y H:i'],
                            'contentOptions' => ['class' => 'text-center'],
                        ],
                        

                        [
                            'class' => ActionColumn::class,
                            'header' => 'Aksi',
                            'headerOptions' => ['class' => 'text-center'],
                            'contentOptions' => ['class' => 'text-center'],
                            'template' => '<div class="d-flex justify-content-center gap-2">{addForm} {update} {delete}</div>',
                            'buttons' => [
                            'addForm' => function($url, $model, $key) {
                                return Html::a(
                                    '<i class="fa-regular fa-square-plus"></i>',
                                    ['data-form/create', 'id_registrasi' => $model->id_registrasi],
                                    ['class' => 'btn btn-sm btn-outline-primary', 'title' => 'Tambah Form Data']
                                );
                            },
                                'update' => fn($url) => Html::a('<i class="fas fa-edit"></i>', $url, [
                                    'class' => 'btn btn-sm btn-outline-warning',
                                    'title' => 'Edit'
                                ]),
                                'delete' => fn($url) => Html::a('<i class="fas fa-trash"></i>', $url, [
                                    'class' => 'btn btn-sm btn-outline-danger',
                                    'title' => 'Hapus',
                                    'data-confirm' => 'Yakin ingin menghapus data ini?',
                                    'data-method' => 'post',
                                ]),
                            ],
                        ],
                    ],
                ]); ?>
            </div>
        </div>
    </div>
</div>
