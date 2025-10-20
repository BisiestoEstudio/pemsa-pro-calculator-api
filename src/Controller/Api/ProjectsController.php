<?php

namespace App\Controller\Api;


use App\Enum\Locale;
use App\Model\Project\Form\ProjectForm;
use App\Model\Project\Form\SectionCableForm;
use App\Model\Project\Form\SectionForm;
use App\Model\Shared\ApiResponseData;
use App\Repository\ProjectRepository;
use App\Service\Project\CreateProject;
use App\Service\Project\DeleteProject;
use App\Service\Project\FindProject;
use App\Service\Project\GetProjectView;
use App\Service\Project\PutProject;
use App\Service\User\GetCurrentUser;
use Exception;
use FOS\RestBundle\Controller\Annotations\{Delete, Get, Post, Put};
use FOS\RestBundle\View\View;
use Knp\Bundle\SnappyBundle\Snappy\Response\PdfResponse;
use Knp\Snappy\Pdf;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\{Request, RequestStack, Response};
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class ProjectsController extends AbstractRestController
{
    public function __construct(
        protected LoggerInterface $logger,
        protected RequestStack $requestStack,
        private GetCurrentUser $getCurrentUser,
        private FindProject $findProject
    ) {
        parent::__construct($logger, $requestStack);
    }


    #[Get(path: '/projects')]
    public function get(ProjectRepository $projectRepository, GetCurrentUser $getCurrentUser): View
    {
        $currentUser = $getCurrentUser->getSafeUser();
        $projects = $projectRepository->findBy(
            [
                'userId' => $currentUser->getId()
            ],
            [
                'createdAt' => 'DESC'
            ]
        );
        $responseData = new ApiResponseData(
            true,
            'Projects',
            $projects
        );
        return $this->createView($responseData);
    }

    #[Post(path: '/projects')]
    public function post(
        Request $request,
        CreateProject $createProject,
        GetProjectView $getProjectView,
        GetCurrentUser $getCurrentUser
    ): View {
        $content = $request->getContent();
        $json = json_decode($content, true);
        $currentUser = $getCurrentUser->getSafeUser();
        $sourceId = $json['sourceId'] ?? null;

        $project = ($createProject)($currentUser->getId(), $sourceId);
        $projectView = ($getProjectView)($project->getSafeId(), $this->getCurrentLocale());

        $responseData = new ApiResponseData(
            true,
            'Project',
            $projectView
        );
        return $this->createView($responseData);
    }

    #[Get(path: '/projects/{id}')]
    public function detail(
        string $id,
        GetProjectView $getProjectView
    ): View {
        $this->ensureCanViewProject($id);

        $projectView = ($getProjectView)($id, $this->getCurrentLocale());
        $responseData = new ApiResponseData(
            true,
            'Project',
            $projectView
        );
        return $this->createView($responseData);
    }

    #[Delete(path: '/projects/{id}')]
    public function delete(
        string $id,
        DeleteProject $deleteProject
    ): View {
        $this->ensureCanViewProject($id);

        ($deleteProject)($id);
        $responseData = new ApiResponseData(
            true,
            'Project',
            null
        );
        return $this->createView($responseData, Response::HTTP_NO_CONTENT);
    }

    #[Get(path: '/projects/{id}/pdf')]
    public function pdf(
        string $id,
        GetProjectView $getProjectView,
        Pdf $pdf,
        SluggerInterface $slugger
    ): PdfResponse {
        $this->ensureCanViewProject($id);

        $project = ($getProjectView)($id, $this->getCurrentLocale());
        $footer = $this->renderView('api/projects/pdf/footer.html.twig');
        $header = $this->renderView('api/projects/pdf/header.html.twig', ['project' => $project]);
        $html = $this->renderView('api/projects/pdf/project.html.twig', ['project' => $project]);

        $filename = sprintf('%s.pdf', $slugger->slug($project->name));

        return new PdfResponse(
            $pdf->getOutputFromHtml($html, [
                'images' => true,
                'enable-javascript' => true,
                'page-size' => 'A4',
                'viewport-size' => '1280x1024',
                'footer-html' => $footer,
                'header-html' => $header,
                'margin-left' => '10mm',
                'margin-right' => '10mm',
                'margin-top' => '30mm',
                'margin-bottom' => '25mm',
            ]),
            $filename
        );
    }

    #[Put(path: '/projects/{id}')]
    public function put(
        string $id,
        GetProjectView $getProjectView,
        ValidatorInterface $validator,
        PutProject $putProject,
        Request $request
    ): View {
        $this->ensureCanViewProject($id);
        $content = $request->getContent();
        $json = json_decode($content, true);

        $projectForm = ProjectForm::fromJson($json);
        $violations = $validator->validate($projectForm);
        if (\count($violations) > 0) {
            return $this->createView(new ApiResponseData(
                false,
                'Form not valid',
                $this->violationsToString($violations)
            ), Response::HTTP_BAD_REQUEST);
        }
        $sectionForms = [];
        foreach ($json['sections'] as $sectionJson) {
            $sectionCableForms = [];
            foreach ($sectionJson['cables'] as $sectionCableJson) {
                $sectionCableForm = SectionCableForm::fromJson($sectionCableJson);
                $violations = $validator->validate($sectionCableForm);
                if (\count($violations) > 0) {
                    return $this->createView(new ApiResponseData(
                        false,
                        'SectionCableForm not valid',
                        $this->violationsToString($violations)
                    ), Response::HTTP_BAD_REQUEST);
                }
                $sectionCableForms[]  = $sectionCableForm;
            }
            $sectionForm = SectionForm::fromJson($sectionJson, $sectionCableForms);
            $violations = $validator->validate($sectionForm);
            if (\count($violations) > 0) {
                return $this->createView(new ApiResponseData(
                    false,
                    'SectionForm not valid',
                    $this->violationsToString($violations)
                ), Response::HTTP_BAD_REQUEST);
            }
            $sectionForms[] = $sectionForm;
        }

        try {
            $projectId = ($putProject)($id, $projectForm, $sectionForms);
            $projectView = ($getProjectView)($projectId, $this->getCurrentLocale());
            $responseData = new ApiResponseData(
                true,
                'Project',
                $projectView
            );
            return $this->createView($responseData);
        } catch (Exception $e) {
            return $this->createView(new ApiResponseData(
                false,
                $e->getMessage(),
                null
            ), Response::HTTP_BAD_REQUEST);
        }
    }

    private function ensureCanViewProject(int|string $projectId): void
    {
        $project = ($this->findProject)($projectId);
        $currentUser = $this->getCurrentUser->getSafeUser();
        if ($project->getUserId() !== $currentUser->getId()) {
            throw new AccessDeniedHttpException();
        }
    }

    private function getCurrentLocale(): Locale
    {
        return $this->getCurrentUser->getSafeUser()->getLocale();
    }
}
