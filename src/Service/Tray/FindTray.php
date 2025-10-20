<?php

namespace App\Service\Tray;

use App\Entity\Tray;
use App\Repository\TrayRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class FindTray
{

    public function __construct(private TrayRepository $trayRepository)
    {
    }

    public function __invoke(int|string $trayId): Tray
    {
        $tray = $this->trayRepository->find($trayId);
        if ($tray === null) {
            throw new NotFoundHttpException("Tray with id \"$trayId\" not found");
        }
        return $tray;
    }
}
