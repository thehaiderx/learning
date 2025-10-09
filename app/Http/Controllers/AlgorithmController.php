<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AlgorithmController extends Controller
{
    public function checkParenthesis($parenthesis = '')
    {
        $result = $this->isValidParenthesis($parenthesis);
        return response()->json($result);
    }

    private function isValidParenthesis($parenthesis)
    {
        $mapping = [
            ')' => '(',
            ']' => '[',
            '}' => '{',
        ];

        $stack = [];
        $steps = [];

        for ($i = 0; $i < strlen($parenthesis); $i++) {
            $char = $parenthesis[$i];
            $currentStack = $stack; // Capture current stack state before modification
            $action = '';
            $matched = false;

            if (isset($mapping[$char])) { // Closing bracket
                $topElement = empty($stack) ? null : array_pop($stack);

                if ($mapping[$char] !== $topElement) {
                    $action = 'mismatch';
                    $matched = false;
                    $steps[] = [
                        'char' => $char,
                        'index' => $i,
                        'stack_before' => $currentStack,
                        'stack_after' => $stack,
                        'action' => $action,
                        'top_element' => $topElement,
                        'expected_match' => $mapping[$char],
                        'is_valid_so_far' => false,
                    ];
                    return ['is_valid' => false, 'steps' => $steps];
                } else {
                    $action = 'pop_match';
                    $matched = true;
                }
            } else { // Opening bracket
                array_push($stack, $char);
                $action = 'push';
            }

            $steps[] = [
                'char' => $char,
                'index' => $i,
                'stack_before' => $currentStack,
                'stack_after' => $stack,
                'action' => $action,
                'top_element' => $topElement ?? null, // Only set if pop occurred
                'expected_match' => $mapping[$char] ?? null, // Only set if closing bracket
                'is_valid_so_far' => true, // Assume valid until proven otherwise
            ];
        }

        $is_valid = empty($stack);
        $steps[] = [
            'char' => null,
            'index' => strlen($parenthesis),
            'stack_before' => $stack,
            'stack_after' => $stack,
            'action' => $is_valid ? 'final_valid' : 'final_invalid_stack_not_empty',
            'is_valid_so_far' => $is_valid,
        ];

        return ['is_valid' => $is_valid, 'steps' => $steps];
    }

    public function evalRPN()
    {
        $tokens = ["4", "13", "5", "/", "+"];

        return $this->evaluateRPN($tokens);
    }

    private function evaluateRPN($tokens)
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
                        array_push($stack, intval($b - $a)); // Corrected order for subtraction
                        break;

                    case '*':
                        array_push($stack, intval($a * $b));
                        break;

                    case '/':
                        array_push($stack, intval($b / $a)); // Corrected order for division
                        break;
                }
            }
        }

        return $stack;
    }

    public function nextGreaterElement()
    {
        $nums = [2, 1, 2, 4, 3]; // Example input
        $output = array_fill(0, count($nums), -1);
        $stack = []; // Stores indices of elements
        $steps = [];

        for ($i = 0; $i < count($nums); $i++) {
            $char = $nums[$i];
            $currentStack = $stack; // Capture current stack state

            $steps[] = [
                'index' => $i,
                'char' => $char,
                'stack_before' => $currentStack,
                'action' => 'process_element',
                'output_before' => $output,
            ];

            while (!empty($stack) && $nums[end($stack)] < $char) {
                $poppedIndex = array_pop($stack);
                $output[$poppedIndex] = $char;
                $steps[] = [
                    'index' => $i,
                    'char' => $char,
                    'stack_before' => $currentStack,
                    'stack_after' => $stack,
                    'action' => 'pop_and_assign',
                    'popped_index' => $poppedIndex,
                    'assigned_value' => $char,
                    'output_after' => $output,
                ];
                $currentStack = $stack; // Update current stack state after pop
            }

            array_push($stack, $i);
            $steps[] = [
                'index' => $i,
                'char' => $char,
                'stack_before' => $currentStack,
                'stack_after' => $stack,
                'action' => 'push',
                'pushed_index' => $i,
                'output_after' => $output,
            ];
        }

        // Elements remaining in stack have no greater element
        while (!empty($stack)) {
            $poppedIndex = array_pop($stack);
            $output[$poppedIndex] = -1; // Or keep as -1, depending on desired output
            $steps[] = [
                'index' => null, // No specific input index for remaining stack elements
                'char' => null,
                'stack_before' => $stack, // Stack state before this pop
                'stack_after' => $stack,
                'action' => 'pop_remaining',
                'popped_index' => $poppedIndex,
                'assigned_value' => -1,
                'output_after' => $output,
            ];
        }

        $steps[] = [
            'index' => null,
            'char' => null,
            'stack_before' => $stack,
            'stack_after' => $stack,
            'action' => 'final_result',
            'final_output' => $output,
        ];

        return response()->json(['result' => $output, 'steps' => $steps]);
    }
}