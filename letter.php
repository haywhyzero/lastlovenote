<?php
include 'db.php';

if (!isset($_GET['id'])) {
    die("Invalid letter ID");
}

$letter_id = $_GET['id'];
$stmt = $pdo->prepare("SELECT l.*, t.name as tone_name, s.title as song_title, s.artist as song_artist, s.file_path as song_path 
                      FROM letters l 
                      JOIN tones t ON l.tone_id = t.id 
                      JOIN songs s ON l.song_id = s.id 
                      WHERE l.letter_id = ?");
$stmt->execute([$letter_id]);
$letter = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$letter) {
    die("Letter not found");
}

// Select random poem for tone
$stmt = $pdo->prepare("SELECT template FROM poems WHERE tone_id = ? ORDER BY RAND() LIMIT 1");
$stmt->execute([$letter['tone_id']]);
$poem = $stmt->fetchColumn();

if (!$poem) {
    die("No poem found for this tone");
}

// Replace placeholders
$poem = str_replace(['{sender}', '{receiver}', '{custom_line}'], [$letter['sender'], $letter['receiver'], $letter['custom_line'] ?: ''], $poem);

$date = date('F j, Y', strtotime($letter['created_at']));
$image_path = $letter['image_path'];
$user_poem = is_null($letter['poem']) ? $poem : $letter['poem'];
$gender = $letter['gender'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Last Love Note</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link href='style.css' rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-rose-100 via-pink-50 to-red-100 min-h-screen">
       <!-- Poem/Letter Page -->
    <div id="poemPage" class="min-h-screen flex items-center justify-center p-4">
        <div class="max-w-4xl w-full">
            <div class="mb-6 flex justify-between items-center flex-wrap gap-4">
                <a href="index.php" class="inline-block mb-6 px-6 py-2 bg-rose-600 text-white rounded-full serif hover:bg-rose-700 transition-colors">
                ← Back to Home
            </a>
                
                <button id="musicToggle" onclick="toggleMusic()" 
                    class="px-6 py-2 bg-pink-600 text-white rounded-full serif hover:bg-pink-700 transition-colors flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"></path>
                    </svg>
                    <span id="musicStatus">Pause Music</span>
                </button>
            </div>

            <div class="relative w-full">
                <!-- 1. Static Drop Shadow Layer (Fast, no filter) -->
                <div class="absolute inset-0 rounded-lg z-0" style="box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4);"></div>

                <!-- 2. Burnt Paper Layer (Filtered) -->
                <div class="absolute inset-0 burnt-paper burnt-edge rounded-lg z-0" style="position: absolute; transform: translate3d(0,0,0); backface-visibility: hidden; will-change: transform;"></div>

                <!-- Content Layer: Text sits on top, sharp and lag-free -->
                <div class="relative z-10 p-12">
                    <svg style="position: absolute; width: 0; height: 0; overflow: hidden;">
                        <defs>
                            <filter id="burnt-filter" x="-20%" y="-20%" width="140%" height="140%" color-interpolation-filters="sRGB">
                                <!-- 1. Generate Noise for texture -->
                                <feTurbulence type="fractalNoise" baseFrequency="0.04" numOctaves="2" seed="5" result="noise" />
                                
                                <!-- 2. Displace the paper edges -->
                                <feDisplacementMap in="SourceGraphic" in2="noise" scale="12" xChannelSelector="R" yChannelSelector="G" result="displaced" />
                                
                                <!-- 3. Create Charred/Burnt Edge Effect -->
                                <!-- Dilate the shape to create a border area -->
                                <feMorphology operator="dilate" radius="3" in="displaced" result="dilated" />
                                <!-- Color the border dark brown/black -->
                                <feColorMatrix type="matrix" in="dilated" result="charred"
                                    values="0 0 0 0 0.24 
                                            0 0 0 0 0.12 
                                            0 0 0 0 0.05 
                                            0 0 0 1 0" />
                                <feGaussianBlur in="charred" stdDeviation="1.5" result="charredBlur" />

                                <!-- 4. Composite: Charred edge behind, Paper on top -->
                                <feMerge>
                                    <feMergeNode in="charredBlur" />
                                    <feMergeNode in="displaced" />
                                </feMerge>
                            </filter>
                        </defs>
                    </svg>

                <div id="loadingPoem" class="text-center py-12">
                    <svg class="w-16 h-16 text-rose-600 mx-auto mb-4 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
                    </svg>
                    <p class="text-2xl serif text-rose-900">Crafting your love letter...</p>
                </div>

                <div id="letterContent" class="hidden">
                    <div id="photoDisplay" class="hidden flex justify-center mb-8">
                        <img id="displayedPhoto" class="w-65 h-70 rounded-lg shadow-xl border-4 border-white">
                    </div>

                    <div id="poemText" class="handwritten text-2xl leading-relaxed text-amber-950 whitespace-pre-wrap" style="line-height: 2.2;">
                    </div>

                    <div class="mt-12 flex justify-center gap-4 flex-wrap">
                        <button onclick="readAloud()" id="readButton"
                            class="px-8 py-3 bg-rose-600 text-white rounded-full serif text-lg hover:bg-rose-700 transition-all transform hover:scale-105 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Read Aloud
                        </button>
                        
                        <a href="javascript:window.print()" >
                        <button
                            class="px-8 py-3 bg-pink-600 text-white rounded-full serif text-lg hover:bg-pink-700 transition-all transform hover:scale-105 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                            Download
                        </button>
                        </a>
                    </div>

                    <div class="mt-8 text-center">
                        <svg class="w-8 h-8 text-rose-600 mx-auto animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                </div>
            </div> <!-- End Content Layer -->
        </div> <!-- End Wrapper -->

            <div class="mt-6 text-center text-rose-800 serif italic text-lg">
                "Made with ❤️ for the one who means everything"
            </div>
        </div>
    </div>

        <audio id="backgroundMusic" autoplay loop>
            <source src="<?= $letter['song_path'] ?>" type="audio/mpeg">
        </audio>

    <script>
        const dbData = <?php echo json_encode($user_poem); ?>;
        const date = <?php echo json_encode($date); ?>;
        const imgPath = <?php echo json_encode($image_path); ?>;
        const gender = <?php echo json_encode($gender); ?>;
        let wordSpans = [];

        // console.log(userPoem);
        let isReading = false;
        let musicPlaying = true;
        const music = document.getElementById('backgroundMusic');
        const status = document.getElementById('musicStatus');
        music.volume = 0.25;

        // Fix: Pre-load voices immediately so they are ready when button is clicked
        let availableVoices = [];
        function loadVoices() {
            availableVoices = window.speechSynthesis.getVoices();
        }
        if ('speechSynthesis' in window) {
            loadVoices();
            window.speechSynthesis.onvoiceschanged = loadVoices;
        }

        async function loadLetter() {
            // document.getElementById('homePage').classList.add('hidden');
            // document.getElementById('formPage').classList.add('hidden');
            document.getElementById('poemPage').classList.remove('hidden');
            document.getElementById('loadingPoem').classList.remove('hidden');
            document.getElementById('letterContent').classList.add('hidden');

            // Display photo if exists (from DB path)
            if (imgPath) {
                document.getElementById('photoDisplay').classList.remove('hidden');
                document.getElementById('displayedPhoto').src = imgPath;
            }

            
            await displayPoem(dbData);

            
        }

       
        function displayPoem(poem) {
            const container = document.getElementById('poemText');
            container.innerHTML = '';
            wordSpans = [];
            
            let currentPos = 0;
            // Regex to find words (non-whitespace sequences)
            const words = poem.matchAll(/(\S+)/g);
            
            for (const match of words) {
                const word = match[0];
                const index = match.index;
                
                // Append preceding whitespace (preserves newlines/formatting)
                if (index > currentPos) {
                    container.appendChild(document.createTextNode(poem.substring(currentPos, index)));
                }
                
                // Create span for word
                const span = document.createElement('span');
                span.textContent = word;
                span.className = 'transition-colors duration-200 rounded px-0.5 -mx-0.5';
                container.appendChild(span);
                
                wordSpans.push({ start: index, end: index + word.length, element: span });
                currentPos = index + word.length;
            }
            
            if (currentPos < poem.length) {
                container.appendChild(document.createTextNode(poem.substring(currentPos)));
            }
            
            document.getElementById('loadingPoem').classList.add('hidden');
            document.getElementById('letterContent').classList.remove('hidden');
        }



        function readAloud() {
            const poem = dbData;
            const button = document.getElementById('readButton');
            
            if ('speechSynthesis' in window) {
                // If currently reading, STOP it
                if (isReading) {
                    window.speechSynthesis.cancel();
                    isReading = false;
                    wordSpans.forEach(w => w.element.classList.remove('bg-rose-400', 'text-white'));
                    button.innerHTML = `
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Read Aloud
                    `;
                    return;
                }

                // START READING
                window.speechSynthesis.cancel(); // Safety cancel
                
                // Use pre-loaded voices. If empty, try fetching again.
                let voices = availableVoices;
                if (voices.length === 0) voices = window.speechSynthesis.getVoices();

                let selectedVoice = null;

                // Select voice based on gender
                if (gender === 'male') {
                    selectedVoice = voices.find(voice => 
                        voice.name.includes('Google UK English Male') || 
                        voice.name.includes('Microsoft David') ||
                        voice.name.toLowerCase().includes('male')
                    );
                } else {
                    selectedVoice = voices.find(voice => 
                        voice.name.includes('Google UK English Female') || 
                        voice.name.includes('Microsoft Zira') ||
                        voice.name.toLowerCase().includes('female')
                    );
                }

                const utterance = new SpeechSynthesisUtterance(poem);
                if (selectedVoice) utterance.voice = selectedVoice;
                
                utterance.rate = 0.75;
                utterance.pitch = 1;
                utterance.volume = 1;

                utterance.onboundary = (event) => {
                    if (event.name === 'word') {
                        const charIndex = event.charIndex;
                        wordSpans.forEach(w => w.element.classList.remove('bg-rose-400', 'text-white'));
                        const currentWord = wordSpans.find(w => charIndex >= w.start && charIndex < w.end);
                        if (currentWord) {
                            currentWord.element.classList.add('bg-rose-400', 'text-white');
                        }
                    }
                };

                utterance.onend = () => {
                    wordSpans.forEach(w => w.element.classList.remove('bg-rose-400', 'text-white'));
                    isReading = false;
                    button.innerHTML = `
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Read Aloud
                    `;
                };

                window.speechSynthesis.speak(utterance);
                isReading = true;
                button.innerHTML = `
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Stop Reading
                `;
            } else {
                alert('Text-to-speech is not supported in your browser.');
            }
        }



        function toggleMusic() {

            if (music.paused) {
                music.play();
                status.textContent = 'Pause Music';
            } else {
                music.pause();
                status.textContent = 'Play Music';
            }
        }

    


        window.addEventListener('DOMContentLoaded', function() {
            setTimeout(loadLetter, 5000);
        });
    </script>

</body>


<?php 
        $stmt = $pdo->prepare("
            UPDATE letters 
            SET poem=?
            WHERE letter_id=?
        ");
        $stmt->execute([$user_poem, $letter_id]);

?>
</html>