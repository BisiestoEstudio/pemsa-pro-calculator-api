<?php

namespace App\Controller\Api;

use FOS\RestBundle\Controller\AbstractFOSRestController;
use FOS\RestBundle\View\View;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Validator\ConstraintViolationListInterface;

abstract class AbstractRestController extends AbstractFOSRestController
{

    public function __construct(protected LoggerInterface $logger, protected RequestStack $requestStack)
    {
    }

    /**
     * @param mixed $data
     * @param integer|null $statusCode
     * @param array $headers
     * @param string[] $serializationGroups
     * @return View
     */
    protected function createView(
        mixed $data = null,
        int $statusCode = null,
        array $headers = [],
        array $serializationGroups = []
    ): View {
        $view = $this->view($data, $statusCode, $headers);
        $view->getContext()->enableMaxDepth();
        $view->getContext()->setGroups(array_merge(
            ['api_response'],
            $serializationGroups,
            $this->getSerializationGroups()
        ));
        return $view;
    }

    /**
     * @return string[]
     */
    protected function getSerializationGroups(): array
    {
        return [];
    }

    protected function violationsToString(ConstraintViolationListInterface $violations): string
    {
        $string = '';

        foreach ($violations as $violation) {
            $string .= $violation->getMessage() . "\n";
        }

        return $string;
    }
}
