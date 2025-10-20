<?php

namespace App\Service\AppInfo;

use App\Entity\AppInfo;
use App\Repository\AppInfoRepository;

class GetAppInfo
{
    public function __construct(private AppInfoRepository $appInfoRepository)
    {
    }

    public function __invoke(): AppInfo
    {
        $appInfo = $this->appInfoRepository->findAll();
        if (\count($appInfo) === 0) {
            $appInfo = new AppInfo(0);
            $this->appInfoRepository->add($appInfo, true);
            return $appInfo;
        }
        return $appInfo[0];
    }
}
