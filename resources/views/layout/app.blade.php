<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Support</title>

    <style>
        :root {
            /* Ubah nilai ini untuk mengatur ukuran. 0.8 = 80% dari ukuran asli */
            --tawk-scale: 0.1; 
        }

        /* Target untuk bubble notifikasi dan jendela chat */
        #tawk-bubble-container, 
        iframe[title*="chat widget"] {
            transform: scale(var(--tawk-scale)) !important;
            transform-origin: bottom right !important; /* Titik acuan penskalaan di pojok kanan bawah */
            transition: transform 0.2s ease-in-out !important;
        }
        
        /* Penyesuaian posisi agar tidak terpotong setelah di-scale */
        #tawk-bubble-container {
            right: 20px !important;
            bottom: 20px !important;
        }
        
        iframe[title*="chat widget"] {
            right: 15px !important;
            bottom: 15px !important;
        }

        /* Penyesuaian untuk layar mobile agar tidak terlalu kecil */
        @media (max-width: 768px) {
            :root {
                --tawk-scale: 0.75; /* Sedikit lebih kecil di mobile */
            }
        }
    </style>

    @yield('styles')
</head>
<body>
    @yield('content')

    @yield('scripts')

    <script type="text/javascript">
        var Tawk_API = Tawk_API || {};
        var Tawk_LoadStart = new Date();
        (function() {
            var s1 = document.createElement("script"),
                s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/68b5f75dc7a94d1923baff61/1j43cshno'; // Ganti dengan ID Anda
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>
    </body>
</html>