<?php

    class ServiceImageTransaction extends CComponent {

        public $service;
        public $serviceImage;

        public function __construct($service, $serviceImage)
        {
            $this->service = $service;
            $this->serviceImage = $serviceImage;
        }

        public function save($dbConnection)
        {
            $dbTransaction = $dbConnection->beginTransaction();
            try {
                $valid = $this->validate() && $this->flush();
                if ($valid)
                    $dbTransaction->commit();
                else
                    $dbTransaction->rollback();
            } catch (Exception $e) {
                $dbTransaction->rollback();
                $valid = false;
            }

            return $valid;
        }

        public function validate()
        {
            $valid = $this->service->validate(array('files'));

            $valid = $this->serviceImage->validate(array('service_id', 'admin_id')) && $valid;

            return $valid;
        }

        public function flush()
        {
            require_once( dirname(Yii::app()->request->scriptFile) . '/protected/extensions/phpthumb/ThumbLib.inc.php' );

            $valid = true;

            foreach ($this->service->files as $file) {
                $serviceImage = new serviceImage();
                $serviceImage->service_id = $this->serviceImage->service_id;
                $serviceImage->file_extension = $file->extensionName;
                $serviceImage->admin_id = Yii::app()->user->id;
                $valid = $serviceImage->save(false) && $valid;

                $originalPath = dirname(Yii::app()->request->scriptFile) . '/images/service/' . $serviceImage->filename;
                $file->saveAs($originalPath);
                $image = PhpThumbFactory::create($originalPath);
                $image->resize(600, 420)->save($originalPath);
            }

            return $valid;
        }

    }
    