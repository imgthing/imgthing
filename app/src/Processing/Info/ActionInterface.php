<?php

namespace App\Processing\Info;

use Jcupitt\Vips;

interface ActionInterface
{
    /**
     * @throws Vips\Exception
     */
    public function __invoke(Context $context): \Generator;
}
