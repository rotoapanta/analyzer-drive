<?php
namespace Modules\AnalyzerDrive\Actions;

use CController;
use CControllerResponseData;

class AnalyzerDrive extends CController {

    protected function init(): void {
        $this->disableCsrfValidation();
    }

    protected function checkInput(): bool {
        return true;
    }

    protected function checkPermissions(): bool {
        return true;
    }

    protected function doAction(): void {
        $this->setResponse(new CControllerResponseData([
            'title' => 'Analyzer Drive'
        ]));
    }
}