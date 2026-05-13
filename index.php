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
    
    <!-- Introduction/Home Page -->
    <div id="homePage" class="min-h-screen flex items-center justify-center p-4">
        <div class="max-w-4xl w-full text-center animate-fade-in">
            <div class="mb-12">
                <svg class="w-20 h-20 text-rose-600 mx-auto mb-6 animate-float" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
                </svg>
                <h1 class="text-6xl md:text-7xl serif text-rose-900 mb-6 font-bold">
                    Last Love Note
                </h1>
                <p class="text-2xl md:text-3xl text-rose-700 italic serif font-light leading-relaxed max-w-3xl mx-auto">
                    "In the arithmetic of love, one plus one equals everything,<br class="hidden md:block">
                    and two minus one equals nothing."
                </p>
                <p class="text-lg text-rose-600 mt-6 serif">
                    — Some names are written in the heart long before they are written here.
                </p>
            </div>

            <div class="mt-16 space-y-6">
                <p class="text-xl text-rose-800 serif max-w-2xl mx-auto leading-relaxed">
                    Create a timeless love letter, woven with poetry and melody,
                    <br>to capture the essence of your affection.
                    <br> {Ayomide built this for YOU}...
                </p>
                <button class="group relative px-12 py-4 bg-gradient-to-r from-rose-500 to-pink-600 text-white text-xl serif rounded-full hover:from-rose-600 hover:to-pink-700 transition-all transform hover:scale-105 shadow-lg hover:shadow-xl">
                    <span class="flex items-center justify-center gap-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                        </svg>
                       <a href='create.php'> Craft Your Love Letter </a>
                    </span>
                </button>
            </div>

            <div class="mt-20 flex justify-center gap-8 text-rose-700">
                <div class="text-center">
                    <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <p class="serif">Poetry</p>
                </div>
                <div class="text-center">
                    <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                    </svg>
                    <p class="serif">Love Songs</p>
                </div>
                <div class="text-center">
                    <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <p class="serif">Memories</p>
                </div>
            </div>
        </div>
    </div>
    

    <!-- Floating Coffee Button -->
<a href="https://www.buymeacoffee.com/yourusername" target="_blank" 
   class="fixed bottom-6 right-6 z-40 group">
    <div class="coffee-float bg-gradient-to-r from-amber-500 to-orange-600 text-white px-6 py-4 rounded-full shadow-2xl hover:shadow-3xl transition-all transform hover:scale-110 flex items-center gap-3">
        <svg class="w-6 h-6 coffee-pulse" fill="currentColor" viewBox="0 0 24 24">
            <path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"/>
        </svg>
        <span class="font-semibold hidden sm:inline">Buy me a coffee</span>
        <span class="font-semibold sm:hidden">☕</span>
    </div>
</a>


<!-- Cookie Consent Popup HTML -->
<div id="cookieConsent" class="fixed bottom-0 left-0 right-0 z-50 p-4 hidden">
    <div class="cookie-popup max-w-4xl mx-auto bg-white rounded-2xl shadow-2xl overflow-hidden">
        <div class="relative bg-gradient-to-r from-rose-500 to-pink-600 p-6 text-white">
            <!-- Decorative hearts -->
            <div class="absolute top-2 right-4 cookie-heart">
                <svg class="w-8 h-8 text-pink-200" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <div class="absolute bottom-2 left-6 cookie-heart" style="animation-delay: 1s;">
                <svg class="w-6 h-6 text-pink-300" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
                </svg>
            </div>
            
            <div class="flex items-center gap-3">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                </svg>
                <div>
                    <h3 class="text-2xl font-bold" style="font-family: 'Playfair Display', serif;">We Value Your Privacy</h3>
                    <p class="text-pink-100 text-sm">Just like your love letters ❤️</p>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <p class="text-gray-700 mb-4 leading-relaxed">
                We use cookies to personalize your love letter experience and remember your preferences. 
                By clicking "Accept", you help us create the most romantic experience possible. 
                Your love stories are safe with us! 🌹
            </p>
            
            <div class="flex flex-col sm:flex-row gap-3">
                <button onclick="acceptCookies()" 
                    class="flex-1 px-6 py-3 bg-gradient-to-r from-rose-500 to-pink-600 text-white rounded-full font-semibold hover:from-rose-600 hover:to-pink-700 transition-all transform hover:scale-105 shadow-lg">
                    ✨ Accept & Continue
                </button>
                
                <button onclick="declineCookies()" 
                    class="flex-1 px-6 py-3 bg-gray-100 text-gray-700 rounded-full font-medium hover:bg-gray-200 transition-colors">
                    Maybe Later
                </button>
                
                <button onclick="toggleCookieDetails()" 
                    class="px-6 py-3 text-rose-600 hover:text-rose-700 font-medium transition-colors">
                    Learn More
                </button>
            </div>
            
            <!-- Cookie Details (Hidden by default) -->
            <div id="cookieDetails" class="hidden mt-4 p-4 bg-gray-50 rounded-lg">
                <h4 class="font-semibold text-gray-800 mb-2">What cookies do we use?</h4>
                <ul class="text-sm text-gray-600 space-y-2">
                    <li class="flex items-start gap-2">
                        <span class="text-rose-500">🍪</span>
                        <span><strong>Essential:</strong> Required for the site to function properly (saving your letters, preferences)</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-rose-500">🍪</span>
                        <span><strong>Analytics:</strong> Help us understand how you use the site to improve your experience</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-rose-500">🍪</span>
                        <span><strong>Personalization:</strong> Remember your tone preferences and favorite songs</span>
                    </li>
                </ul>
                <p class="text-xs text-gray-500 mt-3">
                    We never share your personal information or love letters with third parties. Your privacy is our priority.
                </p>
            </div>
        </div>
    </div>
</div>


<script>
    // Cookie utility functions
    function setCookie(name, value, days) {
        const date = new Date();
        date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
        const expires = "expires=" + date.toUTCString();
        document.cookie = name + "=" + value + ";" + expires + ";path=/";
    }

    function getCookie(name) {
        const nameEQ = name + "=";
        const ca = document.cookie.split(';');
        for(let i = 0; i < ca.length; i++) {
            let c = ca[i];
            while (c.charAt(0) == ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
    }

    // Cookie consent functions
    function showCookieConsent() {
        const consent = getCookie('cookieConsent');
        if (!consent) {
            document.getElementById('cookieConsent').classList.remove('hidden');
        }
    }

    function hideCookieConsent() {
        const popup = document.getElementById('cookieConsent');
        popup.querySelector('.cookie-popup').classList.add('hide');
        setTimeout(() => {
            popup.classList.add('hidden');
        }, 300);
    }

    function acceptCookies() {
        setCookie('cookieConsent', 'accepted', 365); // Cookie lasts 1 year
        hideCookieConsent();
        
        // Optional: Track acceptance with analytics
        console.log('Cookies accepted');
        
        // Optional: Enable analytics or other tracking here
        // Example: gtag('consent', 'update', { 'analytics_storage': 'granted' });
    }

    function declineCookies() {
        setCookie('cookieConsent', 'declined', 30); // Ask again in 30 days
        hideCookieConsent();
        
        console.log('Cookies declined');
        
        // Optional: Disable analytics or tracking here
        // Example: gtag('consent', 'update', { 'analytics_storage': 'denied' });
    }

    function toggleCookieDetails() {
        const details = document.getElementById('cookieDetails');
        if (details.classList.contains('hidden')) {
            details.classList.remove('hidden');
            details.style.animation = 'slideInUp 0.3s ease-out';
        } else {
            details.classList.add('hidden');
        }
    }

    // Show cookie consent on page load
    window.addEventListener('DOMContentLoaded', function() {
        // Delay showing by 1 second for better UX
        setTimeout(showCookieConsent, 1000);
    });
</script>


</body>
</html>