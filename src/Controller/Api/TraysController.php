<?php

namespace App\Controller\Api;

use App\Entity\Tray;
use App\Enum\CablesPlacement;
use App\Model\Project\SelectedCable;
use App\Model\Shared\ApiResponseData;
use App\Repository\TrayRepository;
use App\Service\Cable\FindCable;
use App\Service\Project\Section\CalculateSectionParameters;
use App\Service\Tray\GetTrayView;
use App\Service\TraySystemIncrementMapper;
use App\Service\User\GetCurrentUser;
use FOS\RestBundle\Controller\Annotations\Get;
use FOS\RestBundle\View\View;
use Symfony\Component\HttpFoundation\Request;

class TraysController extends AbstractRestController
{
    #[Get(path: '/trays')]
    public function get(
        CalculateSectionParameters $calculateSectionParameters,
        FindCable $findCable,
        GetCurrentUser $getCurrentUser,
        GetTrayView $getTrayView,
        TrayRepository $productRepository,
        TraySystemIncrementMapper $traySystemIncrementMapper,
        Request $request,
    ): View {
        $user = $getCurrentUser->getSafeUser();
        $finishId = $request->query->get('finishId');
        $traySystemId = $request->query->getInt('traySystemId');
        $distanceQuery = $request->query->get('distance', null);
        if ($distanceQuery === null) {
            return $this->createView(new ApiResponseData(
                false,
                'Cables placement not found',
                []
            ));
        }
        $distance = \floatval($distanceQuery);

        $cablesPlacementEnum  = null;
        $cablesPlacement = $request->query->get('cablesPlacement');
        if ($cablesPlacement !== null) {
            $cablesPlacementEnum = CablesPlacement::tryFrom($cablesPlacement);
        }
        if ($cablesPlacementEnum === null) {
            return $this->createView(new ApiResponseData(
                false,
                'Cables placement not found',
                []
            ));
        }

        $extension = $request->query->getInt('extension');
        $sectionCablesQuery = $request->query->get('sectionCables');
        /** @var SelectedCable[] */
        $selectedCables = [];
        if ($sectionCablesQuery !== null) {
            foreach (explode(',', $sectionCablesQuery) as $sectionCableQuery) {
                [$id, $units] = explode('-', $sectionCableQuery);
                $selectedCables[] = new SelectedCable(
                    ($findCable)($id),
                    \intval($units)
                );
            }
        }

        $finishIdParam = intval($finishId);
        if ($finishIdParam === "") {
            $finishIdParam = null;
        }

        $sectionParameters = ($calculateSectionParameters)($extension, $selectedCables);
        $flangeIncrement = $traySystemIncrementMapper->getFlangeIncrementBySystem($traySystemId);
        $widthIncrement = $traySystemIncrementMapper->getWidthIncrementBySystem($traySystemId);
        $trays = $productRepository->findByCriteria(
            traySystemId: $traySystemId,
            finishId: $finishIdParam,
            cablesPlacement: $cablesPlacementEnum,
            sectionParameters: $sectionParameters,
            flangeIncrement: $flangeIncrement,
            widthIncrement: $widthIncrement,
            distance: $distance
        );

        $trayViews = array_map(fn (Tray $tray) => ($getTrayView)(
            $tray->getSafeId(),
            $user->getLocale(),
            $distance,
            $sectionParameters
        ), $trays);

        $responseData = new ApiResponseData(
            true,
            'Trays' . $finishIdParam,
            $trayViews
        );
        return $this->createView($responseData);
    }
}
