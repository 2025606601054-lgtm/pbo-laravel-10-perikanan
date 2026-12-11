<?php

namespace App\Interfaces;

use App\Domain\Harvest\CycleSnapshot;
use App\Domain\Harvest\HarvestEstimate;
use DateTimeInterface;

/**
 * Kontrak untuk objek yang mampu mengestimasi hasil panen (Materi 9 - Interface).
 */
interface HarvestEstimatableInterface
{
    public function estimate(CycleSnapshot $cycle, ?DateTimeInterface $today = null): HarvestEstimate;
}
