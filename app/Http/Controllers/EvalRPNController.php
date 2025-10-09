<?php

namespace App\Http\Controllers;

class EvalRPNController extends Controller
{
    public function evalRPN()
    {
        $tokens = ['4', '13', '5', '/', '+'];

        function evalRPN($tokens)
        {
            $stack = [];
            foreach ($tokens as $key => $token) {
                if (is_numeric($token)) {
                    array_push($stack, intval($token));
                } else {

                    $a = array_pop($stack);
                    $b = array_pop($stack);

                    switch ($token) {
                        case '+':
                            array_push($stack, intval($a + $b));
                            break;

                        case '-':
                            array_push($stack, intval($a - $b));
                            break;

                        case '*':
                            array_push($stack, intval($a * $b));
                            break;

                        case '/':
                            array_push($stack, intval($a / $b));
                            break;
                    }
                }
            }

            return $stack;
        }

        return evalRPN($tokens);
    }
}
