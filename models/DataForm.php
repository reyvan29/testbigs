<?php

namespace app\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "data_form".
 *
 * @property int $id_form_data Primary Key
 * @property int|null $id_form
 * @property int|null $id_registrasi
 * @property string|null $data
 * @property bool|null $is_delete
 * @property int|null $create_by
 * @property int|null $update_by
 * @property string|null $create_time_at
 * @property string|null $update_time_at
 */
class DataForm extends \yii\db\ActiveRecord
{
    public $tanggal_pengkajian;
    public $jam_pengkajian;
    public $klinik;

    public $cara_masuk;
    public $anamnesis;
    public $diperoleh;
    public $hubungan;
    public $alergi;
    public $keluhan;
    public $cek_fisik = [];
    public $kesadaran;
    public $tanda_vital = [];
    public $fungsional = [];
    public $antrapometri = [];

    public $status_gizi;
    public $riwayat_penyakit_sekarang;
    public $riwayat_penyakit_dulu;
    public $riwayat_penyakit;
    public $riwayat_penyakit_keluarga;
    public $riwayat_operasi = [];
    public $riwayat_pernah_dirawat = [];

    public $pengkajian_resiko_jatuh = [];

    public $petugas_tanggal;
    public $petugas_nama;
    public $petugas_ttd;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'data_form';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_form', 'id_registrasi', 'data', 'create_by', 'update_by'], 'default', 'value' => null],
            [['is_delete'], 'default', 'value' => 0],
            [['id_form', 'id_registrasi', 'create_by', 'update_by'], 'default', 'value' => null],
            [['id_form', 'id_registrasi', 'create_by', 'update_by'], 'integer'],
            [['data', 'create_time_at', 'update_time_at'], 'safe'],
            [['is_delete'], 'boolean'],
            [[
                'tanggal_pengkajian', 'jam_pengkajian', 'klinik',
                'cara_masuk', 'anamnesis', 'diperoleh', 'hubungan',
                'alergi', 'keluhan', 'cek_fisik', 'kesadaran',
                'tanda_vital', 'fungsional', 'antrapometri',
                'status_gizi', 'riwayat_penyakit_sekarang',
                'riwayat_penyakit_dulu', 'riwayat_penyakit',
                'riwayat_penyakit_keluarga', 'riwayat_operasi',
                'riwayat_pernah_dirawat', 'pengkajian_resiko_jatuh',
                'petugas_tanggal', 'petugas_nama', 'petugas_ttd'
            ], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_form_data' => 'Id Form Data',
            'id_form' => 'Id Form',
            'id_registrasi' => 'Id Registrasi',
            'data' => 'Data',
            'is_delete' => 'Is Delete',
            'create_by' => 'Create By',
            'update_by' => 'Update By',
            'create_time_at' => 'Create Time At',
            'update_time_at' => 'Update Time At',
        ];
    }

        public function behaviors()
    {
        return[
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'create_time_at',
                'updatedAtAttribute' => 'update_time_at',
                'value' => new Expression('NOW()'),
            ],
            [
                'class' => BlameableBehavior::class,
                'createdByAttribute' => 'create_by',
                'updatedByAttribute' => 'update_by',
            ],
            ];
    }
    
    public function getRegistrasi()
    {
        return $this->hasOne(Registrasi::class, ['id_registrasi' => 'id_registrasi']);
    }

    public function beforeSave($insert)
    {
        $this->data = json_encode([
            'tanggal_pengkajian' => $this->tanggal_pengkajian,
            'jam_pengkajian' => $this->jam_pengkajian,
            'klinik' => $this->klinik,
            'cara_masuk' => $this->cara_masuk,
            'anamnesis' => $this->anamnesis,
            'diperoleh' => $this->diperoleh,
            'hubungan' => $this->hubungan,
            'alergi' => $this->alergi,
            'keluhan' => $this->keluhan,
            'cek_fisik' => $this->cek_fisik,
            'kesadaran' => $this->kesadaran,
            'tanda_vital' => $this->tanda_vital,
            'fungsional' => $this->fungsional,
            'antrapometri' => $this->antrapometri,
            'status_gizi' => $this->status_gizi,
            'riwayat_penyakit_sekarang' => $this->riwayat_penyakit_sekarang,
            'riwayat_penyakit_dulu' => $this->riwayat_penyakit_dulu,
            'riwayat_penyakit' => $this->riwayat_penyakit,
            'riwayat_penyakit_keluarga' => $this->riwayat_penyakit_keluarga,
            'riwayat_operasi' => $this->riwayat_operasi,
            'riwayat_pernah_dirawat' => $this->riwayat_pernah_dirawat,
            'pengkajian_resiko_jatuh' => $this->pengkajian_resiko_jatuh,
            'petugas_tanggal' => $this->petugas_tanggal,
            'petugas_nama' => $this->petugas_nama,
            'petugas_ttd' => $this->petugas_ttd,
        ], JSON_UNESCAPED_UNICODE);

        return parent::beforeSave($insert);
    }
    
    public function afterFind()
    {
        parent::afterFind();

        if ($this->data) {
            $json = json_decode($this->data, true);

            foreach ($json as $key => $value) {
                if (property_exists($this, $key)) {
                    $this->$key = $value;
                }
            }
        }
    }
}
