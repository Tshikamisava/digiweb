<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TheDigiInc - Coming Soon</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --gradient-hero: linear-gradient(135deg, #1e3a8a 0%, #ea580c 100%);
            --text-hero: #ffffff;
            --text-hero-secondary: rgba(255, 255, 255, 0.9);
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        .gradient-hero {
            background: var(--gradient-hero);
            position: relative;
        }
        
        #particles-js {
            position: absolute;
            width: 100%;
            height: 100%;
            background: transparent;
            z-index: 1;
        }
        
        .text-hero-text {
            color: var(--text-hero);
        }
        
        .text-hero-text-secondary {
            color: var(--text-hero-secondary);
        }
    </style>
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
</head>
<body>
    <!-- Particles.js Container -->
    <div id="particles-js" class="absolute inset-0"></div>
    
    <div class="min-h-screen flex items-center justify-center gradient-hero relative z-10">
        <div class="text-center px-6 max-w-4xl mx-auto">
            <!-- Logo Component -->
            <div class="mb-8">
                <div class="inline-flex items-center space-x-4 bg-white rounded-full px-8 py-4 shadow-lg">
                    <!-- Logo Image -->
                    <img src="{{ asset('build/assets/images/logo.png') }}" alt="Digi Inc Logo" class="h-24 w-24"    />
                    <!-- Company Name -->
                    
                </div>
            </div>
            
            <h1 class="text-6xl md:text-7xl font-bold text-hero-text mb-6 leading-tight">
                Something Powerful is Coming 🚀
            </h1>
            
            <p class="text-xl md:text-2xl text-hero-text-secondary mb-12 max-w-2xl mx-auto leading-relaxed">
                Digi Inc is your gateway to tools, insights, and opportunities for digital growth. We're almost ready to launch.
            </p>
            

            
            <!-- Email Capture -->
            <div class="max-w-lg mx-auto">
                <div class="flex space-x-2">
                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your email to get early access"
                        required
                        class="flex-1 px-6 py-4 bg-white rounded-full text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                        form="emailForm"
                    >
                    <button
                        type="submit"
                        class="px-8 py-4 bg-orange-500 text-white font-semibold rounded-full hover:bg-orange-600 transition-all duration-200"
                        form="emailForm"
                    >
                        Notify Me
                    </button>
                </div>
                
                <form action="{{ route('subscribe') }}" method="POST" id="emailForm" class="hidden">
                    @csrf
                </form>
                
                @if(session('success'))
                    <p class="text-green-400 text-sm text-center mt-4">
                        ✅ {{ session('success') }}
                    </p>
                @endif
                
                @if($errors->any())
                    <p class="text-red-400 text-sm text-center mt-4">
                        ❌ {{ $errors->first() }}
                    </p>
                @endif
            </div>
        </div>
    </div>

    <!-- Particles.js Library -->
    
    
    <script>
        // Load particles.js configuration
        particlesJS.load('particles-js', '/js/particlesjs-config.json', function() {
            console.log('Particles.js loaded successfully for Digi Inc');
        });
        
        // Fallback configuration in case the file fails to load
        setTimeout(function() {
            if (typeof window.pJSDom === 'undefined' || window.pJSDom.length === 0) {
                console.log('Loading fallback particles configuration...');
                particlesJS('particles-js', {
                    particles: {
                        number: {
                            value: 164,
                            density: {
                                enable: true,
                                value_area: 800
                            }
                        },
                        color: {
                            value: '#ffffff'
                        },
                        shape: {
                            type: 'circle'
                        },
                        opacity: {
                            value: 0.8,
                            random: false
                        },
                        size: {
                            value: 2,
                            random: true
                        },
                        line_linked: {
                            enable: true,
                            distance: 150,
                            color: '#ffffff',
                            opacity: 0.6,
                            width: 1
                        },
                        move: {
                            enable: true,
                            speed: 3,
                            direction: 'none',
                            random: false,
                            straight: false,
                            out_mode: 'out',
                            bounce: false
                        }
                    },
                    interactivity: {
                        detect_on: 'canvas',
                        events: {
                            onhover: {
                                enable: true,
                                mode: 'grab'
                            },
                            onclick: {
                                enable: true,
                                mode: 'push'
                            },
                            resize: true
                        },
                        modes: {
                            grab: {
                                distance: 400,
                                line_linked: {
                                    opacity: 1
                                }
                            },
                            push: {
                                particles_nb: 4
                            }
                        }
                    },
                    retina_detect: true
                });
            }
        }, 2000);
    </script>
</body>
</html>
