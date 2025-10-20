<?php

namespace App\Controller\Api;

use App\Model\Shared\ApiResponseData;
use App\Model\User\UserForm;
use App\Model\User\UserView;
use App\Service\User\AuthenticateUser;
use App\Service\User\GetCurrentUser;
use App\Service\User\PatchUser;
use Exception;
use FOS\RestBundle\Controller\Annotations\{Get, Patch, Post};
use FOS\RestBundle\View\View;
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Firebase\JWT\{JWT, Key};
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class UserController extends AbstractRestController
{
    #[Post(path: '/authenticate')]
    public function authenticate(
        AuthenticateUser $authenticateUser,
        Request $request,
        #[Autowire('%app.wordpress.secret_key%')]
        string $wordpressSecretKey
    ): View {

        $wordpressId = $request->request->get('wordpressId');
        if ($wordpressId === null) {
            return $this->createView(new ApiResponseData(
                false,
                'User not valid',
                null
            ), Response::HTTP_BAD_REQUEST);
        }

        try {
            $payload = JWT::decode($wordpressId, new Key($wordpressSecretKey, 'HS256'));
            $wordpressId = $payload->userId;
            $authenticateUserView = ($authenticateUser)($wordpressId, $payload->name);
            $responseData = new ApiResponseData(
                true,
                'Auth tokens',
                $authenticateUserView
            );
            return $this->createView($responseData);
        } catch (Exception) {
            return $this->createView(new ApiResponseData(
                false,
                'User not valid',
                null
            ), Response::HTTP_BAD_REQUEST);
        }
    }

    #[Get(path: '/user')]
    public function get(GetCurrentUser $getCurrentUser): View
    {
        $user = $getCurrentUser->getSafeUser();
        $userView = new UserView($user->getName(), $user->getLocale());
        $responseData = new ApiResponseData(
            true,
            'User',
            $userView
        );
        return $this->createView($responseData);
    }

    #[Patch(path: '/user')]
    public function patch(PatchUser $patchUser, GetCurrentUser $getCurrentUser, Request $request, ValidatorInterface $validator): View
    {
        $json = json_decode($request->getContent(), true);
        $userForm = UserForm::fromJson($json);
        $violations = $validator->validate($userForm);
        if (\count($violations) > 0) {
            return $this->createView(new ApiResponseData(
                false,
                'UserForm not valid',
                $this->violationsToString($violations)
            ), Response::HTTP_BAD_REQUEST);
        }
        $user = $getCurrentUser->getSafeUser();
        $userView = ($patchUser)($user->getId(), $userForm);
        $responseData = new ApiResponseData(
            true,
            'User',
            $userView
        );
        return $this->createView($responseData);
    }
}
