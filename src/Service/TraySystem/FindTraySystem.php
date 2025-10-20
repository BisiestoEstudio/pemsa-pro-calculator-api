<?php

namespace App\Service\TraySystem;

use App\Entity\TraySystem;
use App\Repository\TraySystemRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class FindTraySystem
{

    public function __construct(private TraySystemRepository $traySystemRepository)
    {
    }

    public function __invoke(int|string $traySystemId): TraySystem
    {
        $traySystem = $this->traySystemRepository->find($traySystemId);
        if ($traySystem === null) {
            throw new NotFoundHttpException("Tray system with id \"$traySystemId\" not found");
        }
        return $traySystem;
    }
}
