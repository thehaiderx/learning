<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PyramidController extends Controller
{
    public function trianglePyramid($rows)
    {
        $pyramidData = $this->generatePyramidData($rows);
        return view('pyramid', ['pyramidData' => $pyramidData]);
    }

    private function generatePyramidData($rows)
    {
        $pyramid = [];
        for ($i = 1; $i <= $rows; $i++) {
            $row = [];
            // Add leading spaces (empty blocks)
            for ($j = 0; $j < $rows - $i; $j++) {
                $row[] = false; // Represents an empty space
            }
            // Add pyramid blocks
            for ($k = 0; $k < (2 * $i - 1); $k++) {
                $row[] = true; // Represents a pyramid block
            }
            // Add trailing spaces (empty blocks)
            for ($j = 0; $j < $rows - $i; $j++) {
                $row[] = false; // Represents an empty space
            }
            $pyramid[] = $row;
        }
        return $pyramid;
    }
}