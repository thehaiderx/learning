<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Algorithm Visualizer</title>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/algorithms.js'])
</head>
<body class="antialiased">
    <div id="app" class="p-6">
        <h1 class="text-2xl font-bold mb-4">Algorithm Visualizer</h1>

        <div class="mb-6">
            <h2 class="text-xl font-semibold mb-2">Check Parenthesis</h2>
            <input type="text" id="parenthesisInput" placeholder="Enter parenthesis string" class="border p-2 rounded mr-2">
            <button id="checkParenthesisBtn" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Visualize</button>
            <div id="parenthesisOutput" class="mt-2"></div>

            <div class="mt-4 p-4 border rounded bg-gray-50">
                <h3 class="text-lg font-medium mb-2">Visualization:</h3>
                <div class="flex items-center mb-4">
                    <span class="font-semibold mr-2">Input:</span>
                    <div id="parenthesisInputDisplay" class="flex"></div>
                </div>
                <div class="flex items-center mb-4">
                    <span class="font-semibold mr-2">Stack:</span>
                    <div id="parenthesisStackDisplay" class="flex border p-1 min-h-[30px] min-w-[50px] items-center"></div>
                </div>
                <div class="mb-2">
                    <span class="font-semibold mr-2">Current Char:</span>
                    <span id="parenthesisCurrentChar" class="font-mono"></span>
                </div>
                <div class="mb-2">
                    <span class="font-semibold mr-2">Action:</span>
                    <span id="parenthesisAction" class="font-mono"></span>
                </div>
                <div class="mb-2">
                    <span class="font-semibold mr-2">Result:</span>
                    <span id="parenthesisFinalResult" class="font-bold"></span>
                </div>
            </div>
        </div>

        <div class="mb-6">
            <h2 class="text-xl font-semibold mb-2">Next Greater Element</h2>
            <input type="text" id="ngeInput" placeholder="Enter comma-separated numbers (e.g., 4,5,2,25)" class="border p-2 rounded mr-2">
            <button id="ngeBtn" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Visualize</button>
            <div id="ngeOutput" class="mt-2"></div>

            <div class="mt-4 p-4 border rounded bg-gray-50">
                <h3 class="text-lg font-medium mb-2">Visualization:</h3>
                <div class="flex items-center mb-4">
                    <span class="font-semibold mr-2">Input Array:</span>
                    <div id="ngeInputDisplay" class="flex"></div>
                </div>
                <div class="flex items-center mb-4">
                    <span class="font-semibold mr-2">Stack (Indices):</span>
                    <div id="ngeStackDisplay" class="flex border p-1 min-h-[30px] min-w-[50px] items-center"></div>
                </div>
                <div class="flex items-center mb-4">
                    <span class="font-semibold mr-2">Output Array:</span>
                    <div id="ngeOutputDisplay" class="flex"></div>
                </div>
                <div class="mb-2">
                    <span class="font-semibold mr-2">Current Element:</span>
                    <span id="ngeCurrentElement" class="font-mono"></span>
                </div>
                <div class="mb-2">
                    <span class="font-semibold mr-2">Action:</span>
                    <span id="ngeAction" class="font-mono"></span>
                </div>
                <div class="mb-2">
                    <span class="font-semibold mr-2">Final Result:</span>
                    <span id="ngeFinalResult" class="font-bold"></span>
                </div>
            </div>
        </div>

        <div class="mb-6">
            <h2 class="text-xl font-semibold mb-2">Pyramid</h2>
            <input type="number" id="pyramidRowsInput" placeholder="Enter number of rows" class="border p-2 rounded mr-2">
            <button id="pyramidBtn" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Visualize</button>
            <pre id="pyramidOutput" class="mt-2 bg-gray-100 p-4 rounded"></pre>

            <div class="mt-4 p-4 border rounded bg-gray-50">
                <h3 class="text-lg font-medium mb-2">Visualization:</h3>
                <div id="pyramidDisplay" class="font-mono text-center"></div>
                <div class="mb-2">
                    <span class="font-semibold mr-2">Current Row:</span>
                    <span id="pyramidCurrentRow" class="font-mono"></span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>