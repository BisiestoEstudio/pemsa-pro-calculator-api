<?php

namespace App\Controller\Api;

use App\Model\Cable\CableForm;
use App\Model\Shared\ApiResponseData;
use App\Service\Cable\{CreateCable, GetCableManufacturers, GetCables, FindCable, UpdateCable};
use App\Service\User\GetCurrentUser;
use FOS\RestBundle\Controller\Annotations\{Get, Post, Put};
use FOS\RestBundle\View\View;
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\Validator\Validator\ValidatorInterface;

class CablesController extends AbstractRestController
{
    #[Get(path: '/cable-manufacturers')]
    public function getCablesManufacturers(GetCableManufacturers $getCableManufacturers, GetCurrentUser $getCurrentUser): View
    {
        $user = $getCurrentUser->getSafeUser();
        $manufacturersViews = ($getCableManufacturers)($user->getId());

        $responseData = new ApiResponseData(
            true,
            'cables manufacturers',
            $manufacturersViews
        );
        return $this->createView($responseData);
    }

    #[Get(path: '/cables')]
    public function get(GetCables $getCables, Request $request, GetCurrentUser $getCurrentUser): View
    {
        $manufacturerId = $request->query->get('manufacturerId', '');
        $user = $getCurrentUser->getSafeUser();
        $cablesViews = ($getCables)($user->getId(), $manufacturerId);

        $responseData = new ApiResponseData(
            true,
            'cables',
            $cablesViews
        );
        return $this->createView($responseData);
    }

    #[Post(path: '/cables')]
    public function post(
        CreateCable $createCable,
        Request $request,
        ValidatorInterface $validator,
        GetCurrentUser $getCurrentUser
    ): View {
        $json = json_decode($request->getContent(), true);
        $cableForm = CableForm::fromJson($json);
        $violations = $validator->validate($cableForm);
        $currentUser = $getCurrentUser->getSafeUser();
        if (\count($violations) > 0) {
            return $this->createView(new ApiResponseData(
                false,
                'SectionForm not valid',
                $this->violationsToString($violations)
            ), Response::HTTP_BAD_REQUEST);
        }

        $cableView = ($createCable)($cableForm, $currentUser->getId());

        $responseData = new ApiResponseData(
            true,
            'cable',
            $cableView
        );
        return $this->createView($responseData);
    }

    #[Put(path: '/cables/{id}')]
    public function put(
        int $id,
        UpdateCable $updateCable,
        Request $request,
        ValidatorInterface $validator,
        FindCable $findCable,
        GetCurrentUser $getCurrentUser
    ): View {
        $json = json_decode($request->getContent(), true);
        $cableForm = CableForm::fromJson($json);
        $violations = $validator->validate($cableForm);
        if (\count($violations) > 0) {
            return $this->createView(new ApiResponseData(
                false,
                'SectionForm not valid',
                $this->violationsToString($violations)
            ), Response::HTTP_BAD_REQUEST);
        }

        $cable = ($findCable)($id);
        $currentUser = $getCurrentUser->getSafeUser();
        if ($cable->getUserId() !== $currentUser->getId()) {
            return $this->createView(new ApiResponseData(
                false,
                'That cable does not belon to that user',
                null
            ), Response::HTTP_FORBIDDEN);
        }

        $cableView = ($updateCable)($id, $cableForm);

        $responseData = new ApiResponseData(
            true,
            'cable',
            $cableView
        );
        return $this->createView($responseData);
    }
}
