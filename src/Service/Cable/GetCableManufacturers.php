<?php

namespace App\Service\Cable;

use App\Entity\Cable;
use App\Model\Project\CableManufacturerView;
use App\Repository\CableRepository;

class GetCableManufacturers
{

    public function __construct(private CableRepository $cableRepository)
    {
    }

    /**
     * @return CableManufacturerView[]
     */
    public function __invoke(int $userId): array
    {
        $rows = $this->cableRepository->findManufacturers($userId);
        $manufacturers = array_map(fn (array $row) => new CableManufacturerView($row['manufacturer']), $rows);

        $orders = [
            'Miguélez' => 1,
            'Prysmian' => 2,
            'General Cable' => 3,
            'Top Cable' => 4,
            'Nexans' => 5
        ];
        $allowedManufacturers = array_keys($orders);
        usort($manufacturers, function (CableManufacturerView $a, CableManufacturerView $b) use ($orders) {
            $weightA = $orders[$a->name] ?? 1000;
            $weightB = $orders[$b->name] ?? 1000;
            return $weightA < $weightB ? -1 : 1;
        });
        return [
            ...array_filter($manufacturers, fn (CableManufacturerView $c) => \in_array($c->name, $allowedManufacturers, true)),
            new CableManufacturerView(Cable::USER_CABLES_MANUFACTURER)
        ];
    }
}
