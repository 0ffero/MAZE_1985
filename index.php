<?php
// Get all JPG files from the pages directory
$jpgFiles = glob('./pages/*.jpg');

// Sort the files (optional)
sort($jpgFiles);

// Store the files in an array for later use
$pages = [];
$pageSizesInBytes = []; // this will be used for the preloader (loading bar)
foreach ($jpgFiles as $file) {
    $pages[] = $file;
    $pageSizesInBytes[] = ['size' => filesize($file), 'file' => $file];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MAZE 1985</title>
    <link rel="stylesheet" href="./css/style.css">
    <script defer src="./js/index.js"></script>
    <script src="./js/fontawesome.js"></script>
    <script src="./js/gsap_3.15.1.min.js"></script>
    <link rel="icon" href="favicon.png" type="image/png">
    <style>
        #enterYourSecretWordContainer, #secretWordMessage {
            position: fixed;
            align-items: center;
            background: rgba(39, 35, 29, 0.95);
            color: white;
            display: flex;
            flex-direction: column;
            font-size: 24px;
            font-variant-caps: small-caps;
            height: 100%;
            justify-content: center;
            left: 50%;
            line-height: 200%;
            padding: 10px;
            text-align: center;
            top: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            z-index: 1010;
        }
        #enterYourSecretWordContainer input {
            border: 1px solid var(--button-colour);
            border-radius: 5px;
            background: #27231d;
            color: white;
            font-size: 24px;
            padding: 10px;
            text-align: center;
            text-transform: uppercase;
        }
        #secretWordContent span {
            display: inline-block;
        }
        #secretWordForm {
            align-items: center;
            display: flex;
            flex-direction: column;
        }
    </style>
</head>
<body class="intro-active">
    <div id="intro">
        <h1>MAZE 1985</h1>
        <p>MAZE is an illustrated puzzle book by Christopher Manson, published in 1985. Explore its rooms, choose your doors, and find your way to the center and back.</p>
        <p>Implementation by offero04, Dec 2026</p>
        <p id="mobileWarning" class="hidden" role="note">The game text can be difficult to read on a phone. For the best experience, play on a desktop.</p>
        <label class="torch-option">
            <input id="torchOption" type="checkbox" aria-describedby="torchOptionHelp">
            Enable torch light
        </label>
        <p id="torchOptionHelp">Move your mouse to illuminate the pages.</p>
        <button id="beginButton" type="button">BEGIN!</button>
    </div>
    <div id="loadingContainer">
        <div id="loadingBar" role="progressbar" aria-label="Loading pages" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
            <div id="loadingBarFill"></div>
        </div>
        <p id="loadingError" role="alert" hidden></p>
        <button id="retryLoading" type="button" hidden>RETRY</button>
    </div>
    <div id="bookContainer"></div>
    <div id="damned"></div>
    <img id="centreMessage" src="./images/center.png" alt="You've reached the center of the maze. Take it all in then find your way back to room 1." aria-hidden="true">
    <div id="controlsContainer">
        <button id="nextPage" onclick="vars.directionButtonClick(this.id)">Next</button>
        <button id="startPageButton" onclick="vars.directionButtonClick(this.id)">START</button>
    </div>
    <div id="pageNumbersOuterContainer" class="hidden">
        <div id="pageNumbersInnerContainer"></div>
    </div>
    <div id="breadcrumbContainer"></div>
    <div id="torchLight"></div>
    <div id="secretWordMessage" class="hidden" role="button" tabindex="0">
        <div id="secretWordContent"></div>
    </div>
    <div id="enterYourSecretWordContainer" class="hidden">
        <form id="secretWordForm">
            <label for="secretWordInput">Secret word</label>
            <input id="secretWordInput" type="text" aria-describedby="secretWordHelp">
            <p id="secretWordHelp">Type the secret word you discovered in the maze.</p>
            <button id="submitSecretWord" type="submit">CHECK</button>
        </form>
        <p id="secretWordFeedback" role="status"></p>
        <button id="continueAfterSecretWord" type="button" hidden>CONTINUE</button>
    </div>
</body>
<script>
    var pages = <?php echo json_encode($jpgFiles); ?>;
    var pageSizesInBytes = <?php echo json_encode($pageSizesInBytes); ?>;
</script>
</html>