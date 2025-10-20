<?php

namespace App\Controller\Api;

use App\Entity\TraySystem;
use App\Model\Project\TraySystemView;
use App\Model\Shared\ApiResponseData;
use App\Repository\TraySystemRepository;
use App\Service\User\GetCurrentUser;
use FOS\RestBundle\Controller\Annotations\Get;
use FOS\RestBundle\View\View;

class TraySystemsController extends AbstractRestController
{
    #[Get(path: '/tray-systems')]
    public function get(
        TraySystemRepository $traySystemRepository,
        GetCurrentUser $getCurrentUser
    ): View {
        $user = $getCurrentUser->getSafeUser();
        $traySystems = $traySystemRepository->findBy([], ['reference' => 'ASC']);


        $responseData = new ApiResponseData(
            true,
            'Tray Systems',
            array_map(
                fn (TraySystem $traySystem) => new TraySystemView(
                    $traySystem->getSafeId(),
                    $traySystem->getReference(),
                    $traySystem->getName()->getTranslation($user->getLocale()) ?? ''
                ),
                $traySystems
            )
        );
        return $this->createView($responseData);
    }
}
