document.addEventListener('DOMContentLoaded', () => {
    // Check Parenthesis
    const parenthesisInput = document.getElementById('parenthesisInput');
    const checkParenthesisBtn = document.getElementById('checkParenthesisBtn');
    const parenthesisOutput = document.getElementById('parenthesisOutput');
    const parenthesisInputDisplay = document.getElementById('parenthesisInputDisplay');
    const parenthesisStackDisplay = document.getElementById('parenthesisStackDisplay');
    const parenthesisCurrentChar = document.getElementById('parenthesisCurrentChar');
    const parenthesisAction = document.getElementById('parenthesisAction');
    const parenthesisFinalResult = document.getElementById('parenthesisFinalResult');

    const animateParenthesisCheck = async (input, steps) => {
        parenthesisInputDisplay.innerHTML = '';
        for (let i = 0; i < input.length; i++) {
            const span = document.createElement('span');
            span.textContent = input[i];
            span.classList.add('inline-block', 'w-6', 'h-6', 'text-center', 'leading-6', 'border', 'mr-1');
            parenthesisInputDisplay.appendChild(span);
        }

        parenthesisStackDisplay.innerHTML = '';
        parenthesisCurrentChar.textContent = '';
        parenthesisAction.textContent = '';
        parenthesisFinalResult.textContent = '';

        for (let i = 0; i < steps.length; i++) {
            const step = steps[i];

            // Highlight current character
            Array.from(parenthesisInputDisplay.children).forEach((span, idx) => {
                if (idx === step.index) {
                    span.classList.add('bg-yellow-200');
                } else {
                    span.classList.remove('bg-yellow-200');
                }
            });

            parenthesisCurrentChar.textContent = step.char !== null ? step.char : '-';
            parenthesisAction.textContent = step.action;

            // Update stack display
            parenthesisStackDisplay.innerHTML = '';
            if (step.stack_after && step.stack_after.length > 0) {
                step.stack_after.forEach(item => {
                    const stackItem = document.createElement('span');
                    stackItem.textContent = item;
                    stackItem.classList.add('inline-block', 'w-6', 'h-6', 'text-center', 'leading-6', 'border', 'bg-gray-200', 'mr-1');
                    parenthesisStackDisplay.appendChild(stackItem);
                });
            }

            if (step.action.startsWith('final')) {
                parenthesisFinalResult.textContent = step.is_valid_so_far ? 'Valid' : 'Invalid';
                parenthesisFinalResult.classList.add(step.is_valid_so_far ? 'text-green-600' : 'text-red-600');
            }

            await new Promise(resolve => setTimeout(resolve, 700)); // Delay for animation
        }
    };

    checkParenthesisBtn.addEventListener('click', async () => {
        const input = parenthesisInput.value;
        if (!input) {
            parenthesisOutput.textContent = 'Please enter a string.';
            return;
        }
        parenthesisOutput.textContent = 'Fetching data...';
        try {
            const response = await fetch(`/check_parenthesis/${encodeURIComponent(input)}`);
            const data = await response.json();
            parenthesisOutput.textContent = ''; // Clear fetching message
            if (data.steps) {
                await animateParenthesisCheck(input, data.steps);
            } else {
                parenthesisOutput.textContent = `Error: No steps received. Result: ${data.is_valid ? 'Valid' : 'Invalid'}`;
            }
        } catch (error) {
            console.error('Error checking parenthesis:', error);
            parenthesisOutput.textContent = 'Error during visualization.';
        }
    });

    // Next Greater Element
    const ngeInput = document.getElementById('ngeInput');
    const ngeBtn = document.getElementById('ngeBtn');
    const ngeOutput = document.getElementById('ngeOutput');
    const ngeInputDisplay = document.getElementById('ngeInputDisplay');
    const ngeStackDisplay = document.getElementById('ngeStackDisplay');
    const ngeOutputDisplay = document.getElementById('ngeOutputDisplay');
    const ngeCurrentElement = document.getElementById('ngeCurrentElement');
    const ngeAction = document.getElementById('ngeAction');
    const ngeFinalResult = document.getElementById('ngeFinalResult');

    const animateNGE = async (inputArray, steps) => {
        ngeInputDisplay.innerHTML = '';
        inputArray.forEach(num => {
            const span = document.createElement('span');
            span.textContent = num;
            span.classList.add('inline-block', 'w-8', 'h-8', 'text-center', 'leading-8', 'border', 'mr-1');
            ngeInputDisplay.appendChild(span);
        });

        ngeStackDisplay.innerHTML = '';
        ngeOutputDisplay.innerHTML = '';
        ngeCurrentElement.textContent = '';
        ngeAction.textContent = '';
        ngeFinalResult.textContent = '';

        // Initialize output display with placeholders
        const initialOutput = Array(inputArray.length).fill('-');
        initialOutput.forEach(val => {
            const span = document.createElement('span');
            span.textContent = val;
            span.classList.add('inline-block', 'w-8', 'h-8', 'text-center', 'leading-8', 'border', 'mr-1', 'bg-gray-100');
            ngeOutputDisplay.appendChild(span);
        });

        for (let i = 0; i < steps.length; i++) {
            const step = steps[i];

            // Highlight current element in input array
            Array.from(ngeInputDisplay.children).forEach((span, idx) => {
                if (idx === step.index) {
                    span.classList.add('bg-yellow-200');
                } else {
                    span.classList.remove('bg-yellow-200');
                }
            });

            ngeCurrentElement.textContent = step.char !== null ? step.char : '-';
            ngeAction.textContent = step.action;

            // Update stack display
            ngeStackDisplay.innerHTML = '';
            if (step.stack_after && step.stack_after.length > 0) {
                step.stack_after.forEach(itemIndex => {
                    const stackItem = document.createElement('span');
                    stackItem.textContent = inputArray[itemIndex]; // Display value, not index
                    stackItem.classList.add('inline-block', 'w-8', 'h-8', 'text-center', 'leading-8', 'border', 'bg-blue-200', 'mr-1');
                    ngeStackDisplay.appendChild(stackItem);
                });
            }

            // Update output array display
            if (step.output_after) {
                Array.from(ngeOutputDisplay.children).forEach((span, idx) => {
                    if (step.output_after[idx] !== -1 && step.output_after[idx] !== undefined) {
                        span.textContent = step.output_after[idx];
                        span.classList.add('bg-green-200');
                    } else if (step.output_after[idx] === -1) {
                        span.textContent = '-1';
                        span.classList.add('bg-red-200');
                    }
                });
            }

            if (step.action === 'final_result') {
                ngeFinalResult.textContent = JSON.stringify(step.final_output);
                ngeFinalResult.classList.add('text-green-600');
            }

            await new Promise(resolve => setTimeout(resolve, 700)); // Delay for animation
        }
    };

    ngeBtn.addEventListener('click', async () => {
        const input = ngeInput.value;
        if (!input) {
            ngeOutput.textContent = 'Please enter numbers.';
            return;
        }
        ngeOutput.textContent = 'Fetching data...';
        try {
            const numbersArray = input.split(',').map(Number);
            const response = await fetch(`/next_greater_element?numbers=${encodeURIComponent(input)}`);
            const data = await response.json();
            ngeOutput.textContent = ''; // Clear fetching message
            if (data.steps) {
                await animateNGE(numbersArray, data.steps);
            } else {
                ngeOutput.textContent = `Error: No steps received. Result: ${JSON.stringify(data.result)}`;
            }
        } catch (error) {
            console.error('Error getting next greater element:', error);
            ngeOutput.textContent = 'Error during visualization.';
        }
    });

    // Pyramid
    const pyramidRowsInput = document.getElementById('pyramidRowsInput');
    const pyramidBtn = document.getElementById('pyramidBtn');
    const pyramidOutput = document.getElementById('pyramidOutput');
    const pyramidDisplay = document.getElementById('pyramidDisplay');
    const pyramidCurrentRow = document.getElementById('pyramidCurrentRow');

    const animatePyramid = async (steps) => {
        pyramidDisplay.innerHTML = '';
        pyramidCurrentRow.textContent = '';

        for (let i = 0; i < steps.length; i++) {
            const step = steps[i];

            pyramidCurrentRow.textContent = step.row;

            // Clear and rebuild the pyramid display for each step
            pyramidDisplay.innerHTML = '';
            step.pyramid_so_far.forEach(rowContent => {
                const rowDiv = document.createElement('div');
                rowDiv.textContent = rowContent;
                pyramidDisplay.appendChild(rowDiv);
            });

            await new Promise(resolve => setTimeout(resolve, 700)); // Delay for animation
        }
    };

    pyramidBtn.addEventListener('click', async () => {
        const rows = pyramidRowsInput.value;
        if (!rows || isNaN(rows)) {
            pyramidOutput.textContent = 'Please enter a valid number of rows.';
            return;
        }
        pyramidOutput.textContent = 'Fetching data...';
        try {
            const response = await fetch(`/triangle_pyramid/${parseInt(rows)}`);
            const data = await response.json();
            pyramidOutput.textContent = ''; // Clear fetching message
            if (data.pyramid_steps) {
                await animatePyramid(data.pyramid_steps);
            } else {
                pyramidOutput.textContent = 'Error: No pyramid steps received.';
            }
        } catch (error) {
            console.error('Error generating pyramid:', error);
            pyramidOutput.textContent = 'Error during visualization.';
        }
    });
});