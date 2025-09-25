<?php

namespace App\Processing\Transform;

use Jcupitt\Vips;

interface ActionInterface
{
    /**
     * @throws Vips\Exception
     */
    public function __invoke(Context $context): void;
}
