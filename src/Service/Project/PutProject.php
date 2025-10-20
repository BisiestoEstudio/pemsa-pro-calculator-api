<?php

namespace App\Service\Project;

use App\Entity\Section;
use App\Entity\SectionCable;
use App\Model\Project\Form\{ProjectForm, SectionForm, SectionCableForm};
use App\Model\Project\SelectedCable;
use App\Repository\ProjectRepository;
use App\Repository\SectionCableRepository;
use App\Repository\SectionRepository;
use App\Service\Cable\FindCable;
use App\Service\Project\Section\CalculateSectionParameters;
use App\Service\Tray\FindTray;
use App\Service\TraySystemIncrementMapper;
use Exception;
use Symfony\Component\Uid\Uuid;
use Throwable;

class PutProject
{

    public function __construct(
        private ProjectRepository $projectRepository,
        private FindProject $findProject,
        private SectionRepository $sectionRepository,
        private FindSection $findSection,
        private CreateSection $createSection,
        private SectionCableRepository $sectionCableRepository,
        private FindSectionCable $findSectionCable,
        private FindCable $findCable,
        private CalculateSectionParameters $calculateSectionParameters,
        private TraySystemIncrementMapper $traySystemIncrementMapper,
        private FindTray $findTray
    ) {
    }

    /**
     * @param SectionForm[] $sectionForms
     */
    public function __invoke(
        string $projectId,
        ProjectForm $projectForm,
        array $sectionForms
    ): int {
        $project = ($this->findProject)($projectId);
        $project->updateFromForm($projectForm);

        $oldSections = $this->sectionRepository->findBy(['projectId' => $project->getId()]);
        foreach ($sectionForms as $sectionForm) {
            if ($sectionForm->id === null) {
                continue;
            }
            if ($sectionForm->traySystemId === null) {
                continue;
            }
            $section = null;
            try {
                $section = ($this->findSection)($sectionForm->id);
            } catch (Throwable) {
                $section = ($this->createSection)(
                    Uuid::v4(),
                    $project->getSafeId(),
                    $sectionForm->traySystemId,
                    $sectionForm->getValidatedCablesPlacement(),
                    $sectionForm->position
                );
            }
            if ($section->getProjectId() !== $project->getId()) {
                throw new Exception('Section does not belong to that project');
            }
            $section->update(
                $sectionForm->name,
                $sectionForm->notes,
                $sectionForm->getValidatedTraySystemId(),
                $sectionForm->finishId,
                $sectionForm->getValidatedLength(),
                $sectionForm->getValidatedDistance(),
                $sectionForm->getValidatedCablesPlacement(),
                $sectionForm->getValidatedExtensionType(),
                $sectionForm->getValidatedExtension(),
                $sectionForm->trayId
            );

            $oldSectionCables = $this->sectionCableRepository->findBy(['sectionId' => $section->getId()]);
            $selectedCables = [];
            foreach ($sectionForm->sectionCableForms as $sectionCableForm) {
                $cableId = $sectionCableForm->cableId;
                $units = $sectionCableForm->units;
                if ($cableId === null) {
                    throw new Exception('cableId is null');
                }
                if ($units === null) {
                    throw new Exception('units is null for cable: ' . $cableId);
                }

                if ($sectionCableForm->id === null) {
                    $sectionCable = new SectionCable($section->getId(), $cableId, $units);
                    $this->sectionCableRepository->add($sectionCable);
                } else {
                    $sectionCable = ($this->findSectionCable)($sectionCableForm->id);

                    if (!$sectionCable->getSectionId()->equals($section->getId())) {
                        throw new Exception('Section cable does not belong to that section');
                    }
                    $sectionCable->updateFromForm($sectionCableForm, $projectForm->hasDeprecatedInfo);
                    $oldSectionCables = array_filter($oldSectionCables, fn (SectionCable $oldSectionCable) => $oldSectionCable->getId() !== $sectionCableForm->id);
                }
                $cable = ($this->findCable)($cableId);
                $selectedCables[] = new SelectedCable($cable, $units);
            }
            foreach ($oldSectionCables as $deletedSectionCable) {
                $this->sectionCableRepository->delete($deletedSectionCable);
            }

            if (\count($selectedCables) > 0) {
                $sectionParameters = ($this->calculateSectionParameters)($section->getExtension(), $selectedCables);
                $section->setMaxDiameter($sectionParameters->maxDiameter);
                $section->setMaxDiameter($sectionParameters->maxDiameter);
                $section->setTotalWeight($sectionParameters->totalWeight);
                $section->setTotalSection($sectionParameters->totalSection);

                if ($section->getTrayId() !== null) {
                    $widthIncrement = ($this->traySystemIncrementMapper)->getWidthIncrementBySystem($section->getTraySystemId());
                    $tray = ($this->findTray)($section->getTrayId());
                    $section->calculateMaxHeight($tray, $sectionParameters, $widthIncrement);
                    $section->calculateLoads($tray);
                }
            }

            $oldSections = array_filter($oldSections, fn (Section $section) => !$section->getId()->equals($sectionForm->id));
        }
        foreach ($oldSections as $deletedSection) {
            $this->sectionRepository->delete($deletedSection);
        }

        $this->projectRepository->save($project);
        return $project->getSafeId();
    }
}
