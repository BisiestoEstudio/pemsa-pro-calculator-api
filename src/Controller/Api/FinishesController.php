<?php

namespace App\Controller\Api;

use App\Model\Project\FinishView;
use App\Model\Shared\ApiResponseData;
use App\Repository\FinishRepository;
use App\Service\User\GetCurrentUser;
use FOS\RestBundle\Controller\Annotations\Get;
use FOS\RestBundle\View\View;
use Symfony\Component\HttpFoundation\Request;

class FinishesController extends AbstractRestController
{
    #[Get(path: '/finishes')]
    public function get(
        FinishRepository $finishRepository,
        GetCurrentUser $getCurrentUser,
        Request $request
    ): View {
        $user = $getCurrentUser->getSafeUser();
        $traySystemId = $request->query->getInt('traySystemId');
        $finishes = $finishRepository->findByTraySystemId($traySystemId);

        $data = [];
        foreach ($finishes as $finish) {
            $data[] = new FinishView(
                $finish->getSafeId(),
                $finish->getReference(),
                $finish->getName()->getTranslation($user->getLocale()) ?? ''
            );
        }

        $responseData = new ApiResponseData(
            true,
            'Finishes',
            $data
        );
        return $this->createView($responseData);
    }
}
