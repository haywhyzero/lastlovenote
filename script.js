
        // Pass PHP data to JavaScript
        // const serverLetterData = <?= json_encode($view_data); ?>;
        
        let isReading = false;
        let musicPlaying = true;



        // Navigation functions
        function goToHome() {
            document.getElementById('homePage').classList.remove('hidden');
            document.getElementById('formPage').classList.add('hidden');
            document.getElementById('poemPage').classList.add('hidden');
            document.getElementById('generatedLink').classList.add('hidden');
            // Optional: clear form if needed
            document.getElementById('photoPreview').innerHTML = `
                <svg class="w-12 h-12 text-rose-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                </svg>
                <span class="text-rose-600 serif">Click to upload a photo</span>
            `;
            stopMusic();
        }

        function goToForm() {
            document.getElementById('homePage').classList.add('hidden');
            document.getElementById('formPage').classList.remove('hidden');
        }



        // Check URL for letter ID on page load
        window.addEventListener('DOMContentLoaded', function() {
            if (serverLetterData) {
                // If PHP loaded data, show the letter immediately
                loadLetter(serverLetterData);
            } else if (!document.getElementById('generatedLink').classList.contains('hidden')) {
                // If we just submitted the form (link is visible), show the form page
                goToForm();
            }
        });

        async function loadLetter(letterData) {
            // Show poem page
            document.getElementById('homePage').classList.add('hidden');
            document.getElementById('formPage').classList.add('hidden');
            document.getElementById('poemPage').classList.remove('hidden');
            document.getElementById('loadingPoem').classList.remove('hidden');
            document.getElementById('letterContent').classList.add('hidden');

            // Display photo if exists (from DB path)
            if (letterData.image_path) {
                document.getElementById('photoDisplay').classList.remove('hidden');
                document.getElementById('displayedPhoto').src = letterData.image_path;
            }

            // Generate poem with AI
            await generatePoem(letterData);

            // Load music from DB path
            loadMusic(letterData.song_path);
        }

        async function generatePoem(data) {
            const toneDescriptions = {
                // Map tone names from DB if needed, or use generic fallback
                'Warm': "warm, comforting, and cozy - like a gentle embrace",
                'Passionate': "passionate, intense, and fiery - full of deep desire",
                'Gentle': "gentle, tender, and soft - like a whispered promise",
                'Playful': "playful, sweet, and lighthearted - with a touch of joy",
                'Nostalgic': "nostalgic, reflective, and sentimental - cherishing memories",
                'Romantic': "deeply romantic, enchanting, and timeless - classic love"
            };
            
            // Use the tone name from DB
            const toneKey = data.tone_name || 'Romantic';
            const toneDesc = toneDescriptions[toneKey] || toneDescriptions['Romantic'];

            try {
                const response = await fetch("https://api.anthropic.com/v1/messages", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        // "x-api-key": "YOUR_API_KEY_HERE", // Ensure you have your key
                        // "anthropic-version": "2023-06-01"
                    },
                    body: JSON.stringify({
                        model: "claude-sonnet-4-20250514",
                        max_tokens: 1000,
                        messages: [
                            {
                                role: "user",
                                content: `Write a beautiful, heartfelt love poem for ${data.receiver} from ${data.sender}. 

                        The emotional tone should be ${toneDesc}.

                        Make it deeply personal and intimate, as if ${data.sender} is pouring their heart out. Use vivid imagery and metaphors. The poem should be 16-20 lines long, written in a romantic, flowing style.

                        Start with "My Dearest ${data.receiver}," and end with "Forever yours, ${data.sender}".

                        Make it sound handwritten, genuine, and from the heart. This is meant to be treasured forever.`
                            }
                        ],
                    })
                });

                const result = await response.json();
                const poem = result.content.find(item => item.type === "text")?.text || getFallbackPoem(data);
                
                displayPoem(poem);
            } catch (error) {
                console.error('Error generating poem:', error);
                displayPoem(getFallbackPoem(data));
            }
        }

        function getFallbackPoem(data) {
            return `My Dearest ${data.receiver},

                    In the quiet moments when the world fades away,
                    It's your smile that illuminates my darkest day.
                    Your laughter dances like stars across the night,
                    Your presence makes everything feel perfectly right.

                    With every sunrise, my love for you grows anew,
                    Every breath I take whispers thoughts of you.
                    You're the melody that makes my heart sing,
                    The joy and wonder that each moment can bring.

                    In your eyes, I've found my home, my peace,
                    A love so pure, it will never cease.
                    Through every season, every passing year,
                    I'll hold you close and keep you near.

                    You are my today, my tomorrow, my forever true,
                    My heart belongs completely and only to you.

                    Forever yours,
                    ${data.sender}`;
        }

        function displayPoem(poem) {
            document.getElementById('poemText').textContent = poem;
            document.getElementById('loadingPoem').classList.add('hidden');
            document.getElementById('letterContent').classList.remove('hidden');
        }

        function loadMusic(songPath) {
            const audio = document.getElementById('backgroundMusic');
            if (songPath) {
                audio.src = songPath;
                audio.load();
            }
        }

        function toggleMusic() {
            const audio = document.getElementById('backgroundMusic');
            const status = document.getElementById('musicStatus');
            
            if (musicPlaying) {
                audio.pause();
                status.textContent = 'Play Music';
                musicPlaying = false;
            } else {
                audio.play();
                status.textContent = 'Pause Music';
                musicPlaying = true;
            }
        }

        function stopMusic() {
            const audio = document.getElementById('backgroundMusic');
            audio.pause();
            audio.currentTime = 0;
            musicPlaying = false;
            document.getElementById('musicStatus').textContent = 'Play Music';
        }
