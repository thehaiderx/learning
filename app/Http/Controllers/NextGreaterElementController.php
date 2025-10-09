<?php

namespace App\Http\Controllers;

class NextGreaterElementController extends Controller
{
    public function nextGreaterElement()
    {
        $nums = [2, 1, 2, 4, 3];
        $output = [];
        $numsCount = count($nums);

        for ($i = 0; $i < $numsCount; $i++) {
            $found = false;

            for ($j = $i + 1; $j < $numsCount; $j++) {

                if ($nums[$j] > $nums[$i]) {

                    $found = true;
                    $output[] = $nums[$j];
                    break;
                }
            }

            if (! $found) {
                $output[] = -1;
            }
        }

        return $output;
    }
}
