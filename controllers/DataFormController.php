<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use app\models\DataForm;
use app\models\Registrasi;

class DataFormController extends Controller
{

public function actionCreate($id_registrasi)
    {
        $registrasi = Registrasi::findOne($id_registrasi);
        if (!$registrasi) {
            throw new NotFoundHttpException('Registrasi Tidak Ditemukan');
        }
        $dataForm = DataForm::find()
            ->where(['id_registrasi' => $id_registrasi])
            ->orderBy(['id_registrasi' => SORT_DESC])
            ->one();

        if (!$dataForm) {
            $dataForm = new DataForm();
            $dataForm->id_registrasi = $id_registrasi;
        }

        if ($dataForm->load(Yii::$app->request->post()) && $dataForm->save()) {
            Yii::$app->session->setFlash('success', 'Data Form Berhasil Disimpan');

            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Data berhasil disimpan'];
            }

            return $this->redirect(['create', 'id_registrasi' => $id_registrasi]);
        }

        return $this->render('@app/views/data-form/create', [
            'dataForm' => $dataForm,
            'id_registrasi' => $id_registrasi,
        ]);
    }

    public function actionPrintOut($id_form_data)
    {
        $dataForm = DataForm::findOne($id_form_data);
        if (!$dataForm) {
            throw new NotFoundHttpException("DataForm not found.");
        }

        return $this->render('printout', [
            'dataForm' => $dataForm,
        ]);
    }
}
