<?php

namespace App\Service;

class StringManipulationService
{
    public function removeHifen(String $string) {
        $string = str_replace('-', ' ', $string);
        return $string;
    }
}