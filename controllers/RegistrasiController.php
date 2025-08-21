<?php

namespace app\controllers;

use app\models\Registrasi;
use Yii;
use yii\data\ActiveDataProvider;

class RegistrasiController extends \yii\web\Controller
{
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Registrasi::find(),
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate()
    {
        $registrasi = new Registrasi();

        if ($registrasi->load(Yii::$app->request->post()) && $registrasi->save()) {
            return $this->redirect(['index']);
        }
        return $this->render('create',[
            'registrasi' => $registrasi,
        ]);
    }

    protected function findModel($id)
    {
        if (($model = \app\models\Registrasi::findOne($id)) !== null) {
            return $model;
        }

        throw new \yii\web\NotFoundHttpException('The requested page does not exist.');
    }


    public function actionUpdate($id)
    {
        $registrasi = $this->findModel($id);

        if ($registrasi->load(Yii::$app->request->post()) && $registrasi->save()) {
            return $this->redirect(['index']);
        }
        return $this->render('update',[
            'registrasi' => $registrasi,
        ]);
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        return $this->redirect(['index']);
    }

}
