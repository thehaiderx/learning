<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckParenthesisController extends Controller
{
    public function checkParenthesis(Request $request)
    {
        function isValidParenthesis($request)
        {
            $parenthesis = $request->parenthesis;

            $mapping = [
                ')' => '(',
                ']' => '[',
                '}' => '{',
            ];

            $stack = [];

            for ($i = 0; $i < strlen($parenthesis); $i++) {
                $char = $parenthesis[$i];

                if (isset($mapping[$char])) {

                    $topElement = empty($stack) ? 2 : array_pop($stack);

                    if ($mapping[$char] !== $topElement) {
                        return false;
                    }
                } else {
                    array_push($stack, $char);
                }
            }

            return empty($stack);
        }

        return var_dump(isValidParenthesis($request));
    }
}
