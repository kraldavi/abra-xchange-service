<?php

declare(strict_types=1);

namespace App\Presenters;

use App\Xchange\Model\PingModel;
use Nette\Application\UI\Presenter;

final class HomepagePresenter extends Presenter
{
    private PingModel $pingModel;

    public function __construct(PingModel $pingModel)
    {
        parent::__construct();
        $this->pingModel = $pingModel;
    }

    public function actionHealth(): void
    {
    }

    public function renderHealth(): void
    {
        $ping = $this->pingModel->getPingInfo();
        $this->template->pingOk = $ping['ok'];
        $this->template->pingMessage = $ping['message'];
    }
}
