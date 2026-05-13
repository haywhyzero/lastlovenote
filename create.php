<?php
session_start();
include 'db.php';
include 'controller.php';

$ip = $_SERVER['REMOTE_ADDR'];

// Check existing record
$stmt = $pdo->prepare("SELECT rate_count, last_request FROM rate_limits WHERE ip = ?");
$stmt->execute([$ip]);
$row = $stmt->fetch();

$limit = 2;
$period = 2592000;

// Fetch tones
$tones = $pdo->query("SELECT * FROM tones")->fetchAll(PDO::FETCH_ASSOC);
// Fetch songs (with file_path)
$songs = $pdo->query("SELECT id, title, artist, file_path FROM songs")->fetchAll(PDO::FETCH_ASSOC);
$error = null; // Initialize error variable
$generated_link = null;

// Check for a session error (e.g., from rate limiting redirect)
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sender   = trim($_POST['fromName']   ?? '');  
    $receiver = trim($_POST['toName']     ?? '');
    $tone_id  = (int)($_POST['emotionalTone'] ?? 0);
    $song_id  = (int)($_POST['loveSong']  ?? 0);
    $custom_line = trim($_POST['custom_line'] ?? '');
    $gender = trim($_POST['recipientGender'] ?? '');

    $randomString = generateRandomString(64);
    $base64_str = $randomString . "lastlovenote";
    $letter_id = substr(base64_encode($base64_str), 0, 10);


    
if ($row) {
    $time_diff = time() - strtotime($row['last_request']);
    if ($time_diff < $period) {
        if ($row['rate_count'] >= $limit) {
            $_SESSION['error'] = "You've reached the limit. Try again later!";
            header("Location: /thelastlovenote/create.php");
            die();
            
        } else {
        $new_count = $row['rate_count'] + 1;
        $pdo->prepare("UPDATE rate_limits SET rate_count = ?, last_request = NOW() WHERE ip = ?")
            ->execute([$new_count, $ip]);
        }
    }
} else {
    // New IP, insert
    $pdo->prepare("INSERT INTO rate_limits (rate_count, last_request, ip) VALUES (1, NOW(), ?)")
        ->execute([$ip]);
}

    // Basic validation
if (empty($sender) || empty($receiver) || $tone_id <= 0 || $song_id <= 0) {
        $error = "Please fill all required fields.";
} else {
        // Handle image upload
        $image_path = null;
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $filename = uniqid('img_') . '.' . $ext;
            $image_path = $upload_dir . $filename;
            if (!move_uploaded_file($_FILES['photo']['tmp_name'], $image_path)) {
                $image_path = null;
            }
        }

        // poem col will be updated later
    $stmt = $pdo->prepare("
            INSERT INTO letters 
            (sender, receiver, gender, tone_id, song_id, image_path, custom_line, poem, created_at, letter_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, NULL, NOW(), ?)
        ");
        $stmt->execute([$sender, $receiver, $gender, $tone_id, $song_id, $image_path, $custom_line, $letter_id]);

        $generated_link = "http://$_SERVER[HTTP_HOST]/thelastlovenote/letter.php?id=$letter_id";

    }
}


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
            <!-- Form Page -->
    <div id="formPage" class="min-h-screen flex items-center justify-center p-4">
        <div class="max-w-2xl w-full">
            <a href="index.php" class="inline-block mb-6 px-6 py-2 bg-rose-600 text-white rounded-full serif hover:bg-rose-700 transition-colors">
                ← Back to Home
            </a>

            <div class="bg-white/80 backdrop-blur rounded-2xl shadow-2xl p-8 border-4 border-rose-200">
                <h2 class="text-4xl serif text-rose-900 text-center mb-8 font-bold">Create Your Love Letter</h2>
                
                <form id="loveLetterForm" class="space-y-6" method="POST" enctype="multipart/form-data">
                    <div>
                        <label class="block text-rose-900 serif text-lg mb-2 font-semibold">To My Beloved</label>
                        <input type="text" id="toName" name="toName" required placeholder="Their name..." 
                            class="w-full px-4 py-3 rounded-lg border-2 border-rose-300 focus:border-rose-500 focus:outline-none serif text-lg">
                    </div>

                    <div>
                        <label class="block text-rose-900 serif text-lg mb-2 font-semibold">From</label>
                        <input type="text" id="fromName" name="fromName" required placeholder="Your name..." 
                            class="w-full px-4 py-3 rounded-lg border-2 border-rose-300 focus:border-rose-500 focus:outline-none serif text-lg">
                    </div>

                    <div class="flex items-center space-x-6"> 
                    <label class="flex items-center text-rose-900 text-lg font-semibold cursor-pointer">
                        <input type="radio" id="myCheck1" name="recipientGender" value="male" required class="mr-2 h-5 w-5 text-rose-500 focus:ring-rose-300">
                        To Her
                    </label>
                    
                    <label class="flex items-center text-rose-900 text-lg font-semibold cursor-pointer">
                        <input type="radio" id="myCheck2" name="recipientGender" value="female" required class="mr-2 h-5 w-5 text-rose-500 focus:ring-rose-300">
                        To Him
                    </label>
                    </div>

                    <div>
                        <label class="block text-rose-900 serif text-lg mb-2 font-semibold flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                            </svg>
                            Choose Your Love Song
                        </label>
                        <select id="loveSong" name="loveSong" required 
                            class="w-full px-4 py-3 rounded-lg border-2 border-rose-300 focus:border-rose-500 focus:outline-none serif text-lg">
                            <option value="">Select a song...</option>
                           <?php foreach ($songs as $song): ?>
                <option value="<?= $song['id'] ?>"><?= $song['title'] ?>  - <?= $song['artist'] ?></option>
            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-rose-900 serif text-lg mb-2 font-semibold">Emotional Tone</label>
                        <select id="emotionalTone" name="emotionalTone" required 
                            class="w-full px-4 py-3 rounded-lg border-2 border-rose-300 focus:border-rose-500 focus:outline-none serif text-lg">
                            <option value="">Select the feeling...</option>
                             <?php foreach ($tones as $tone): ?>
                <option value="<?= $tone['id'] ?>"><?= $tone['name'] ?></option>
            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-rose-900 serif text-lg mb-2 font-semibold flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Upload a Special Photo (Optional)
                        </label>
                        <input type="file" id="photo" name="photo" accept="image/*" 
                            class="hidden">
                        <label for="photo" 
                            class="flex items-center justify-center w-full px-4 py-8 border-2 border-dashed border-rose-300 rounded-lg cursor-pointer hover:border-rose-500 transition-colors bg-rose-50/50">
                            <div id="photoPreview" class="text-center">
                                <svg class="w-12 h-12 text-rose-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                </svg>
                                <span class="text-rose-600 serif">Click to upload a photo</span>
                            </div>
                        </label>
                    </div>

                    <button type="submit" 
                        class="w-full bg-gradient-to-r from-rose-500 to-pink-600 text-white py-4 rounded-lg serif text-xl hover:from-rose-600 hover:to-pink-700 transition-all transform hover:scale-105 shadow-lg flex items-center justify-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                        </svg>
                        Generate Love Letter
                    </button>
                </form>

                <div id="generatedLink" class="<?= $generated_link ? '' : 'hidden' ?> mt-6 p-4 bg-green-50 border-2 border-green-300 rounded-lg">
                    <p class="text-green-900 serif text-center mb-3 font-semibold">Your last love note is ready!</p>
                    <div class="flex gap-2">
                        <input type="text" id="letterLink" readonly value="<?= htmlspecialchars($generated_link ?? '') ?>"
                            class="flex-1 px-4 py-2 bg-white border border-green-300 rounded-lg serif">
                        <button onclick="copyLink()" 
                            class="px-6 py-2 bg-green-600 text-white rounded-lg serif hover:bg-green-700 transition-colors">
                            Copy Link
                        </button>
                    </div>
                    <a href="<?= htmlspecialchars($generated_link ?? '#') ?>"
                        class="block text-center w-full mt-3 px-6 py-3 bg-rose-600 text-white rounded-lg serif hover:bg-rose-700 transition-colors font-semibold">
                        View Letter →
                    </a>
                </div>
            </div>
        </div>
    </div>
    


    <script>

        const error = <?php echo json_encode($error);?>;
        const ip = <?php echo json_encode($ip); ?>;

        console.log(ip);
        
        // Photo preview
        document.getElementById('photo').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('photoPreview');
                    preview.innerHTML = `<img src="${e.target.result}" class="max-h-32 rounded shadow-lg">`;
                    currentLetterData.photo = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });

        function copyLink() {
            const linkInput = document.getElementById('letterLink');
            linkInput.select();
            document.execCommand('copy');
            alert('Link copied to clipboard!');
        }

        if (error) {
            alert(error);
        }
    </script>


</body>
</html>