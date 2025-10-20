<?php

namespace App\Controller\Admin;

use App\Doctrine\DatabaseConnection;
use App\Service\Import\ImportFromPim;
use Doctrine\ORM\EntityManagerInterface;
use RuntimeException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin-cdhcj34df4')]
class AdminController extends AbstractController
{
    #[Route(path: '/', name: 'app_admin_home')]
    public function admin(): Response
    {
        return $this->render('views/admin/index.html.twig');
    }

    #[Route(path: '/import-from-pim', name: 'app_admin_import_pim')]
    public function adminImportFromPim(
        Request $request,
        ImportFromPim $importFromPim,
        EntityManagerInterface $em
    ): Response {
        $mode = $request->get('mode');
        $connection = $em->getConnection();
        if (!$connection instanceof DatabaseConnection) {
            throw new RuntimeException('Wrong connection');
        }
        $databaseName = $connection->getDatabase();
        if ($databaseName === null) {
            throw new RuntimeException('Wrong connection');
        }
        $databaseName = $mode === 'dev' ? sprintf('%s_dev', $databaseName) : $databaseName;
        $connection->selectDatabase($databaseName);

        ($importFromPim)();
        return $this->redirectToRoute('app_admin_home', ['success' => 'ok', 'mode' => $mode]);
    }
}
