<?php

namespace app\models;


use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * This is the model class for table "registrasi".
 *
 * @property int $id_registrasi Primary Key
 * @property int|null $no_registrasi
 * @property int|null $no_rekam_medis
 * @property string|null $nama_pasien
 * @property string|null $tanggal_lahir
 * @property int|null $nik
 * @property int|null $create_by
 * @property string|null $create_time_at
 * @property int|null $update_by
 * @property string|null $update_time_at
 */
class Registrasi extends ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'registrasi';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['no_registrasi', 'no_rekam_medis', 'nama_pasien', 'tanggal_lahir', 'nik', 'create_by', 'update_by'], 'default', 'value' => null],
            [['no_registrasi', 'no_rekam_medis', 'nik', 'create_by', 'update_by'], 'default', 'value' => null],
            [['no_registrasi', 'no_rekam_medis', 'nik', 'create_by', 'update_by'], 'integer'],
            [['tanggal_lahir', 'create_time_at', 'update_time_at'], 'safe'],
            [['nama_pasien'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_registrasi' => 'Id Registrasi',
            'no_registrasi' => 'No Registrasi',
            'no_rekam_medis' => 'No Rekam Medis',
            'nama_pasien' => 'Nama Pasien',
            'tanggal_lahir' => 'Tanggal Lahir',
            'nik' => 'Nik',
            'create_by' => 'Create By',
            'create_time_at' => 'Create Time At',
            'update_by' => 'Update By',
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
    

}
