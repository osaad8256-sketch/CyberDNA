/* C:\laragon\www\CyberDNA2\resources\css\app.css - نسخة مبسطة */
@import 'tailwindcss/base';
@import 'tailwindcss/components';
@import 'tailwindcss/utilities';

@layer base {
    html {
        font-family: 'Cairo', sans-serif;
        scroll-behavior: smooth;
    }
    body {
        @apply bg-gradient-to-br from-blue-50 via-white to-indigo-50 min-h-screen;
    }
    ::-webkit-scrollbar {
        width: 8px;
    }
    ::-webkit-scrollbar-track {
        @apply bg-gray-100 rounded-full;
    }
    ::-webkit-scrollbar-thumb {
        @apply bg-gradient-to-b from-indigo-500 to-blue-500 rounded-full;
    }
}

@layer components {
    .btn-primary {
        @apply px-6 py-3 bg-gradient-to-r from-indigo-600 to-blue-600 text-white rounded-xl
               hover:shadow-xl hover:scale-105 transition-all duration-300;
    }

    .btn-secondary {
        @apply px-6 py-3 border-2 border-indigo-600 text-indigo-600 rounded-xl
               hover:bg-indigo-600 hover:text-white transition-all duration-300;
    }

    .card-glass {
        @apply bg-white/70 backdrop-blur-md border border-white/30 shadow-xl rounded-3xl p-8
               hover:shadow-2xl transition-all duration-500 hover:-translate-y-1;
    }

    .cyber-badge {
        @apply inline-flex items-center px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-sm;
    }
}

@layer utilities {
    .text-gradient {
        @apply bg-gradient-to-r from-indigo-600 to-blue-600 bg-clip-text text-transparent;
    }
}
