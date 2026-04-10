@props(['suffix' => 'default', 'compact' => false])

<svg {{ $attributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 540 160" aria-label="Dream Capture logo" role="img">
    <defs>
        <linearGradient id="cmsNavbarCircle{{ $suffix }}" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" style="stop-color:#4ecfb3;stop-opacity:1" />
            <stop offset="100%" style="stop-color:#3a9fd6;stop-opacity:1" />
        </linearGradient>
    </defs>
    <circle cx="76" cy="80" r="52" fill="url(#cmsNavbarCircle{{ $suffix }})" />
    <text x="76" y="91" font-family="'Arial Rounded MT Bold', 'Nunito', 'Helvetica Neue', Arial, sans-serif"
        font-size="30" font-weight="800" fill="#ffffff" text-anchor="middle" letter-spacing="-1">DC</text>
    @unless($compact)
        <text x="144" y="96" font-family="'Montserrat', 'Poppins', 'Helvetica Neue', Arial, sans-serif"
            font-size="52" font-weight="700" fill="#ffffff" letter-spacing="-1">DreamCapture</text>
    @endunless
</svg>
