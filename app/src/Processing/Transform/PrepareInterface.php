<?php

namespace App\Processing\Transform;

interface PrepareInterface
{
    public function prepare(Context $context): void;
}
