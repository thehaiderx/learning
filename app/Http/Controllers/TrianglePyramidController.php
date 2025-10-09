<?php

namespace App\Http\Controllers;

class TrianglePyramidController extends Controller
{
    public function trianglePyramid()
    {
        function printTriangularTree($rows)
        {
            for ($i = $rows; $i >= 1; $i--) {

                for ($j = 1; $j <= $rows - $i; $j++) {
                    echo '&nbsp;';
                }

                for ($k = 1; $k <= (2 * $i - 1); $k++) {
                    echo '*';
                }

                echo '<br>';
            }
        }

        return printTriangularTree(request()->rows);
    }
}
