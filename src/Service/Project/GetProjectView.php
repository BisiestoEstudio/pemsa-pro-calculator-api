<?php

namespace App\Service\Project;

use App\Enum\Locale;
use App\Model\Project\ProjectView;
use App\Model\Project\SectionCableView;
use App\Model\Project\SectionView;
use App\Model\Project\SelectedCable;
use App\Repository\FinishRepository;
use App\Repository\SectionCableRepository;
use App\Repository\SectionRepository;
use App\Service\Cable\FindCable;
use App\Service\Tray\FindTray;
use App\Service\Project\Section\CalculateSectionParameters;
use App\Service\Tray\GetTrayView;
use App\Service\TraySystem\FindTraySystem;
use LogicException;

class GetProjectView
{

    public function __construct(
        private FindCable $findCable,
        private FindProject $findProject,
        private FindTray $findTray,
        private SectionRepository $sectionRepository,
        private SectionCableRepository $sectionCableRepository,
        private FinishRepository $finishRepository,
        private FindTraySystem $findTraySystem,
        private CalculateSectionParameters $calculateSectionParameters,
        private GetTrayView $getTrayView
    ) {
    }

    public function __invoke(int|string $projectId, Locale $locale): ProjectView
    {
        $project = ($this->findProject)($projectId);

        $sections = $this->sectionRepository->findBy([
            'projectId' => $projectId,
        ], [
            'position' => 'ASC',
        ]);
        $sectionViews = [];
        foreach ($sections as $section) {

            $sectionCables = $this->sectionCableRepository->findBy(['sectionId' => $section->getId()]);
            $cablesViews = [];
            $selectedCables = [];
            foreach ($sectionCables as $sectionCable) {
                $cable = ($this->findCable)($sectionCable->getCableId());
                $cablesViews[] = new SectionCableView(
                    $cable->getSafeId(),
                    sprintf('%d', $sectionCable->getId()),
                    $cable->getManufacturer(),
                    $cable->getName(),
                    $cable->getBrand(),
                    $cable->getConductingSection(),
                    $cable->getDiameter(),
                    $cable->getWeight(),
                    $cable->getNotes(),
                    $sectionCable->getUnits(),
                    $sectionCable->hasDeprecatedInfo()
                );
                $selectedCables[] = new SelectedCable($cable, $sectionCable->getUnits());
            }

            $traySystemId = $section->getTraySystemId();
            $system = ($this->findTraySystem)($traySystemId);

            $finishId = $section->getFinishId();
            $finish = $finishId === null ? null : $this->finishRepository->find($finishId);
            if ($finishId !== null && $finish === null) {
                throw new LogicException('This should not happen');
            }

            $sectionParameters = \count($selectedCables) > 0 ? ($this->calculateSectionParameters)(
                $section->getExtension(),
                $selectedCables
            ) : null;

            $trayView = null;
            if ($section->getTrayId() !== null) {
                $tray = ($this->findTray)($section->getTrayId());
                if ($sectionParameters !== null) {
                    $trayView = ($this->getTrayView)($tray->getSafeId(), $locale, $section->getDistance(), $sectionParameters);
                }
            }

            $sectionViews[] = new SectionView(
                $section->getId(),
                $section->getName(),
                $section->getNotes(),
                $section->getLength(),
                $section->getDistance(),
                $section->getExtensionType(),
                $section->getExtension(),
                $section->getTraySystemId(),
                $system->getName()->getTranslation($locale) ?? $system->getReference(),
                $section->getFinishId(),
                $finish?->getName()->getTranslation($locale),
                $section->getCablesPlacement(),
                $section->getTotalSection(),
                $section->getMaxHeight(),
                $section->getTotalWeight(),
                $section->getMaxDiameter(),
                $section->getLoadInSpan(),
                $section->getLoadBySupport(),
                $cablesViews,
                $trayView,
                $section->getPosition()
            );
        }


        return new ProjectView(
            $project->getSafeId(),
            $project->getName(),
            $project->getDescription(),
            $sectionViews,
            $project->hasDeprecatedInfo()
        );
    }
}
