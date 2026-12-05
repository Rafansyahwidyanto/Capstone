@props([
    'class' => 'w-10 h-10 shrink-0'
])

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Logo Perisai GaSPro">
    <defs>
        <!-- Gradients for Dynamic Depth -->
        <linearGradient id="gasproRibbonGrad" x1="10" y1="95" x2="190" y2="95" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#7A0014" />
            <stop offset="25%" stop-color="#C8102E" />
            <stop offset="75%" stop-color="#E52542" />
            <stop offset="100%" stop-color="#7A0014" />
        </linearGradient>
        <linearGradient id="gasproRedShield" x1="100" y1="20" x2="100" y2="185" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#E52542" />
            <stop offset="50%" stop-color="#C8102E" />
            <stop offset="100%" stop-color="#8F051B" />
        </linearGradient>
        <linearGradient id="gasproSwooshRed" x1="55" y1="126" x2="145" y2="126" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#111111" />
            <stop offset="35%" stop-color="#C8102E" />
            <stop offset="100%" stop-color="#E52542" />
        </linearGradient>
        <filter id="shieldShadow" x="10" y="15" width="180" height="180" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
            <feDropShadow dx="0" dy="4" stdDeviation="4" flood-color="#000000" flood-opacity="0.25" />
        </filter>
    </defs>

    <!-- 1. AKSED PITA MERAH HORIZONTAL DI BELAKANG PERISAI (Ribbon Wings) -->
    <!-- Pita Kiri -->
    <path d="M 12 82 L 56 82 L 56 114 L 12 114 L 26 98 Z" fill="#9B0B22" />
    <path d="M 14 84 L 54 84 L 54 112 L 14 112 L 27 98 Z" fill="url(#gasproRibbonGrad)" />
    <!-- Lipatan Bayangan Kiri -->
    <path d="M 54 112 L 64 112 L 54 124 Z" fill="#4A000A" />

    <!-- Pita Kanan -->
    <path d="M 188 82 L 144 82 L 144 114 L 188 114 L 174 98 Z" fill="#9B0B22" />
    <path d="M 186 84 L 146 84 L 146 112 L 186 112 L 173 98 Z" fill="url(#gasproRibbonGrad)" />
    <!-- Lipatan Bayangan Kanan -->
    <path d="M 146 112 L 136 112 L 146 124 Z" fill="#4A000A" />

    <!-- 2. BINGKAI LUAR PERISAI (Outer Dark Charcoal / Black Border) -->
    <g filter="url(#shieldShadow)">
        <path d="M 100 22 
                 C 124 22, 150 20, 156 30 
                 C 158 50, 161 95, 153 125 
                 C 145 152, 122 173, 100 184 
                 C 78 173, 55 152, 47 125 
                 C 39 95, 42 50, 44 30 
                 C 50 20, 76 22, 100 22 Z" 
              fill="#111111" />

        <!-- 3. BINGKAI MERAH PERISAI (Crimson Red Shield Rim) -->
        <path d="M 100 27 
                 C 122 27, 146 25, 151 34 
                 C 153 52, 156 93, 148 121 
                 C 141 146, 120 166, 100 176 
                 C 80 166, 59 146, 52 121 
                 C 44 93, 47 52, 49 34 
                 C 54 25, 78 27, 100 27 Z" 
              fill="url(#gasproRedShield)" />

        <!-- 4. GARIS PEMISAH BINGKAI DALAM (Inner Black Trim) -->
        <path d="M 100 33 
                 C 120 33, 141 31, 145 39 
                 C 147 54, 150 89, 143 115 
                 C 137 138, 118 157, 100 167 
                 C 82 157, 63 138, 57 115 
                 C 50 89, 53 54, 55 39 
                 C 59 31, 80 33, 100 33 Z" 
              fill="#1A1A1A" />

        <!-- 5. LATAR DALAM PUTIH BERSIH (Clean Pure White Shield Interior) -->
        <path d="M 100 37 
                 C 118 37, 137 35, 141 42 
                 C 143 56, 146 87, 139 111 
                 C 133 133, 116 150, 100 160 
                 C 84 150, 67 133, 61 111 
                 C 54 87, 57 56, 59 42 
                 C 63 35, 82 37, 100 37 Z" 
              fill="#FFFFFF" />
    </g>

    <!-- 6. AKSEN ATAS PERISAI (Crest Top Notch Accents) -->
    <path d="M 85 45 L 115 45 L 111 48 L 89 48 Z" fill="#C8102E" opacity="0.8" />
    <circle cx="100" cy="53" r="2.5" fill="#111111" />

    <!-- 7. TULISAN "GaSPro" MERAH DI TENGAH PERISAI DENGAN BENTUK TIPOGRAFI TAJAM -->
    <g transform="translate(100, 96)">
        <!-- "GaSPro" Text Path Rendering for Razor-Sharp Consistency across all browsers -->
        <text x="0" y="5" 
              text-anchor="middle" 
              dominant-baseline="central"
              font-family="'Montserrat', 'Inter', 'Segoe UI', -apple-system, sans-serif" 
              font-size="28" 
              font-weight="900" 
              font-style="italic" 
              letter-spacing="-0.8" 
              fill="#C8102E">
            GaSPro
        </text>
    </g>

    <!-- 8. SWOOSH LENGKUNG DINAMIS MERAH-HITAM DI BAWAH TULISAN "GaSPro" -->
    <!-- Dynamic curved black speed streak -->
    <path d="M 66 116 
             C 80 125, 118 126, 134 113 
             C 124 122, 88 122, 66 116 Z" 
          fill="#111111" />
    <!-- Dynamic primary crimson red swoosh -->
    <path d="M 64 120 
             C 82 131, 120 131, 137 116 
             C 128 127, 88 127, 64 120 Z" 
          fill="url(#gasproSwooshRed)" />
    <!-- Small speed dash under swoosh -->
    <path d="M 88 132 C 96 135, 104 135, 112 132 C 108 134, 92 134, 88 132 Z" fill="#C8102E" />

</svg>
