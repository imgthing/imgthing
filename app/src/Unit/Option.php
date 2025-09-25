<?php

namespace App\Unit;

use App\Definition\Bayer;
use App\Definition\Format;
use App\Definition\GravityType;
use App\Definition\ResizingMode;
use App\Definition\SubsampleMode;
use App\Parser\Quality;

readonly class Option extends Value
{
    public function quality(): array
    {
        try {
            return Quality::parse($this->value);
        } catch (\ValueError) {
            throw $this->createException();
        }
    }

    public function format(): Format
    {
        try {
            return Format::from($this->value);
        } catch (\ValueError) {
            throw $this->createException();
        }
    }

    public function subsampleMode(): SubsampleMode
    {
        try {
            return SubsampleMode::from($this->value);
        } catch (\ValueError) {
            throw $this->createException();
        }
    }

    public function resizingType(): ResizingMode
    {
        try {
            return ResizingMode::from($this->value);
        } catch (\ValueError) {
            throw $this->createException();
        }
    }

    public function gravityType(): GravityType
    {
        try {
            return GravityType::from($this->value);
        } catch (\ValueError) {
            throw $this->createException();
        }
    }

    public function bayer(): Bayer
    {
        try {
            return Bayer::from((int)$this->value);
        } catch (\ValueError) {
            throw $this->createException();
        }
    }
}
