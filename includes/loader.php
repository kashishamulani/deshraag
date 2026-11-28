<!-- Preloader -->
<div id="preloader"
    class="fixed inset-0 z-[9999] bg-white flex flex-col items-center justify-center transition-all duration-700 ease-[cubic-bezier(0.85,0,0.15,1)]">
    <div class="relative flex flex-col items-center">
        <!-- Outer Pulsing Ring -->
        <div class="absolute -inset-8 bg-primary/20 rounded-full blur-2xl animate-pulse scale-150"></div>

        <!-- Rotating Brand Frame -->
        <div class="absolute -inset-4 border-2 border-primary/10 border-t-primary rounded-full animate-spin-slow"></div>

        <!-- Central Logo Pop -->
        <div class="relative scale-0 animate-logo-reveal">
            <img src="assets/images/logo/Deshraag Logo-01.webp" alt="Loading..." class="h-32 w-auto object-contain">
        </div>

        <!-- Text Glow -->
        <div class="mt-8 flex flex-col items-center opacity-0 animate-fade-in-up">
            <span class="text-2xl font-display font-black text-dark tracking-tighter uppercase mb-1">Deshraag</span>
            <div class="h-1 w-12 bg-primary rounded-full animate-width-grow"></div>
        </div>
    </div>
</div>

<style>
    @keyframes logo-reveal {
        0% {
            transform: scale(0) rotate(-10deg);
            opacity: 0;
            filter: blur(10px);
        }

        70% {
            transform: scale(1.1) rotate(0deg);
            opacity: 1;
            filter: blur(0px);
        }

        100% {
            transform: scale(1) rotate(0deg);
            opacity: 1;
        }
    }

    @keyframes fade-in-up {
        0% {
            transform: translateY(20px);
            opacity: 0;
        }

        100% {
            transform: translateY(0);
            opacity: 1;
        }
    }

    @keyframes width-grow {
        0% {
            width: 0;
        }

        100% {
            width: 48px;
        }
    }

    .animate-logo-reveal {
        animation: logo-reveal 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
    }

    .animate-fade-in-up {
        animation: fade-in-up 0.4s ease-out 0.2s forwards;
    }

    .animate-spin-slow {
        animation: spin 3s linear infinite;
    }

    .animate-width-grow {
        animation: width-grow 0.8s cubic-bezier(0.85, 0, 0.15, 1) 0.5s forwards;
    }

    #preloader.loaded {
        opacity: 0;
        visibility: hidden;
        transform: translateY(-100%);
    }

    /* Hide scrollbar while preloading */
    body.loading {
        overflow: hidden;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.body.classList.add('loading');
    });

    window.addEventListener('load', () => {
        // Reduced timeout for faster entry
        setTimeout(() => {
            const preloader = document.getElementById('preloader');
            if (preloader) {
                preloader.classList.add('loaded');
                document.body.classList.remove('loading');
            }
        }, 400);
    });
</script>