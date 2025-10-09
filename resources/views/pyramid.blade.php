<!DOCTYPE html>
<html>
<head>
    <title>Egyptian Pyramid</title>
    <style>
        :root {
            --pyramid-color-light: #d4b88c; /* Lighter sandstone */
            --pyramid-color-dark: #a88a60;  /* Darker sandstone */
            --pyramid-border-color: #8c704a;
            --block-width: 80px;
            --block-height: 50px;
            --animation-duration: 0.8s;
            --animation-delay-multiplier-css: 0.05s; /* Keep for CSS reference if needed */
        }

        body {
            display: flex;
            justify-content: center;
            align-items: flex-end; /* Align to bottom for ground effect */
            min-height: 100vh;
            background: linear-gradient(to bottom, #87ceeb 0%, #e0c69f 50%, #c2a47a 100%); /* Sky to desert gradient */
            margin: 0;
            overflow: hidden;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            perspective: 1500px; /* For overall scene perspective */
        }

        .pyramid-scene {
            position: relative;
            transform-style: preserve-3d;
            transform: rotateX(-15deg) rotateY(0deg); /* Tilt the entire pyramid for better view */
            margin-bottom: 50px; /* Space above ground */
        }

        .pyramid-container {
            display: flex;
            flex-direction: column-reverse; /* Build from bottom up */
            align-items: center;
            transform-style: preserve-3d;
            position: relative;
            z-index: 1;
        }

        .pyramid-row {
            display: flex;
            justify-content: center;
            margin-top: -5px; /* Overlap blocks slightly for tighter fit */
        }

        .pyramid-block {
            width: var(--block-width);
            height: var(--block-height);
            background: linear-gradient(to bottom right, var(--pyramid-color-light), var(--pyramid-color-dark));
            border: 1px solid var(--pyramid-border-color);
            box-shadow:
                inset 0 0 8px rgba(0,0,0,0.4), /* Inner shadow for depth */
                0 5px 15px rgba(0,0,0,0.5); /* Outer shadow */
            position: relative;
            transform-style: preserve-3d;
            transform: translateZ(0); /* Ensure 3D context */
            opacity: 0;
            animation: block-build var(--animation-duration) ease-out forwards;
            cursor: grab;
        }

        .pyramid-block:active {
            cursor: grabbing;
        }

        /* Pseudo-elements for block sides */
        .pyramid-block::before, .pyramid-block::after {
            content: '';
            position: absolute;
            background-color: var(--pyramid-color-dark);
            box-shadow: inset 0 0 5px rgba(0,0,0,0.3);
        }

        .pyramid-block::before { /* Top/Bottom faces */
            width: 100%;
            height: 10px; /* Thickness */
            top: -10px;
            left: 0;
            transform-origin: bottom;
            transform: rotateX(-90deg) translateY(-5px); /* Adjust for perspective */
        }

        .pyramid-block::after { /* Side faces */
            width: 10px; /* Thickness */
            height: 100%;
            top: 0;
            left: -10px;
            transform-origin: right;
            transform: rotateY(90deg) translateX(-5px); /* Adjust for perspective */
        }

        .empty-block {
            width: var(--block-width);
            height: var(--block-height);
            border: 1px dashed rgba(255,255,255,0.3); /* Visual cue for empty slot */
            box-sizing: border-box;
        }

        .empty-block.drag-over {
            background-color: rgba(255,255,255,0.1);
            border: 1px dashed var(--pyramid-color-light);
        }

        .ground-plane {
            position: absolute;
            bottom: 0;
            width: 150%; /* Wider than pyramid */
            height: 200px;
            background: linear-gradient(to top, #c2a47a, #e0c69f); /* Desert ground color */
            transform: rotateX(80deg) translateZ(-100px); /* Flat on the ground */
            transform-origin: bottom center;
            box-shadow: 0 0 50px rgba(0,0,0,0.7); /* Shadow under pyramid */
            z-index: 0;
        }

        /* Animation for blocks */
        @keyframes block-build {
            0% {
                opacity: 0;
                transform: translateY(100px) scale(0.8) rotateX(30deg);
            }
            70% {
                opacity: 1;
                transform: translateY(-10px) scale(1) rotateX(0deg);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1) rotateX(0deg);
            }
        }
    </style>
</head>
<body>
    <div class="pyramid-scene">
        <div class="pyramid-container" id="pyramid-container">
            {{-- Pyramid will be rendered here by JavaScript --}}
        </div>
        <div class="ground-plane"></div>
    </div>

    <script>
        // Pass PHP pyramidData to JavaScript
        window.pyramidData = @json($pyramidData);
        const totalRows = window.pyramidData.length;
        const animationDelayMultiplier = 0.05; // Must match CSS variable for consistency

        let draggedBlockData = null; // To store data of the block being dragged

        function renderPyramid() {
            const container = document.getElementById('pyramid-container');
            container.innerHTML = ''; // Clear existing pyramid

            // Render rows in reverse to build from bottom up visually
            for (let rowIndex = totalRows - 1; rowIndex >= 0; rowIndex--) {
                const rowData = window.pyramidData[rowIndex];
                const pyramidRow = document.createElement('div');
                pyramidRow.classList.add('pyramid-row');

                rowData.forEach((block, blockIndex) => {
                    let element;
                    if (block) {
                        element = document.createElement('div');
                        element.classList.add('pyramid-block');
                        element.setAttribute('draggable', 'true');
                        element.style.animationDelay = `${((totalRows - 1 - rowIndex) * rowData.length + blockIndex) * animationDelayMultiplier}s`;

                        // Drag event listeners for blocks
                        element.addEventListener('dragstart', (e) => {
                            draggedBlockData = { row: rowIndex, col: blockIndex };
                            e.dataTransfer.setData('text/plain', JSON.stringify(draggedBlockData));
                            setTimeout(() => {
                                element.style.opacity = '0.5'; // Hide original block slightly
                            }, 0);
                        });
                        element.addEventListener('dragend', (e) => {
                            element.style.opacity = '1'; // Restore opacity
                        });

                    } else {
                        element = document.createElement('div');
                        element.classList.add('empty-block');
                        // Allow dropping on empty blocks
                        element.addEventListener('dragover', (e) => {
                            e.preventDefault(); // Allow drop
                            element.classList.add('drag-over');
                        });
                        element.addEventListener('dragleave', () => {
                            element.classList.remove('drag-over');
                        });
                        element.addEventListener('drop', (e) => {
                            e.preventDefault();
                            element.classList.remove('drag-over');

                            const targetRow = parseInt(element.dataset.row);
                            const targetCol = parseInt(element.dataset.col);

                            if (draggedBlockData) {
                                // Update pyramidData
                                window.pyramidData[draggedBlockData.row][draggedBlockData.col] = false; // Source becomes empty
                                window.pyramidData[targetRow][targetCol] = true; // Target gets the block

                                renderPyramid(); // Re-render the pyramid
                            }
                        });
                    }
                    element.dataset.row = rowIndex;
                    element.dataset.col = blockIndex;
                    pyramidRow.appendChild(element);
                });
                container.appendChild(pyramidRow);
            }
        }

        // Initial render when the page loads
        document.addEventListener('DOMContentLoaded', renderPyramid);
    </script>
</body>
</html>