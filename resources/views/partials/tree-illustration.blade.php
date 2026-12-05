<svg class="art-svg" id="hero-tree-svg" viewBox="0 0 380 450" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <defs>
        <linearGradient id="tf" x1="0" x2="1">
            <stop offset="0" stop-color="#fbf4e0"/>
            <stop offset=".6" stop-color="#f0e2c0"/>
            <stop offset="1" stop-color="#dcc795"/>
        </linearGradient>
        <linearGradient id="gl" x1="0" x2="1">
            <stop offset="0" stop-color="#fff" stop-opacity=".75"/>
            <stop offset=".35" stop-color="#fff" stop-opacity=".12"/>
            <stop offset="1" stop-color="#e9d6a8" stop-opacity=".35"/>
        </linearGradient>
        <linearGradient id="sh" x1="0" x2="1">
            <stop offset="0" stop-color="#fff" stop-opacity=".22"/>
            <stop offset=".55" stop-color="#000" stop-opacity="0"/>
            <stop offset="1" stop-color="#000" stop-opacity=".16"/>
        </linearGradient>
        <linearGradient id="gd" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#f3dfa6"/>
            <stop offset=".55" stop-color="#d9b567"/>
            <stop offset="1" stop-color="#b98f45"/>
        </linearGradient>
        <radialGradient id="pl">
            <stop offset="0" stop-color="#fffaf0"/>
            <stop offset=".7" stop-color="#f1e3c3"/>
            <stop offset="1" stop-color="#e2cb98"/>
        </radialGradient>
        <radialGradient id="gw">
            <stop offset="0" stop-color="#fff2c8" stop-opacity=".95"/>
            <stop offset="1" stop-color="#fff2c8" stop-opacity="0"/>
        </radialGradient>
        <radialGradient id="sd">
            <stop offset="0" stop-color="#b08a4a" stop-opacity=".35"/>
            <stop offset="1" stop-color="#b08a4a" stop-opacity="0"/>
        </radialGradient>
        <filter id="bl" x="-100%" y="-100%" width="300%" height="300%">
            <feGaussianBlur stdDeviation="1.6"/>
        </filter>
        <pattern id="dt" width="7" height="7" patternUnits="userSpaceOnUse">
            <circle cx="2" cy="2" r=".9" fill="#8b2230" opacity=".55"/>
            <circle cx="5.5" cy="5.5" r=".9" fill="#8b2230" opacity=".55"/>
        </pattern>
        <g id="arm">
            <path d="M0 0V-13M0-8.5-3.8-12.2M0-8.5 3.8-12.2M0-4.8-2.6-7.4M0-4.8 2.6-7.4M0-12.5-2-14.5M0-12.5 2-14.5"/>
        </g>
        <g id="fk">
            <use href="#arm"/>
            <use href="#arm" transform="rotate(60)"/>
            <use href="#arm" transform="rotate(120)"/>
            <use href="#arm" transform="rotate(180)"/>
            <use href="#arm" transform="rotate(240)"/>
            <use href="#arm" transform="rotate(300)"/>
            <circle r="1.6" fill="currentColor"/>
        </g>
        <g id="as">
            <path d="M0-9V9M-9 0H9M-6.2-6.2 6.2 6.2M6.2-6.2-6.2 6.2"/>
            <path d="M-1.6-1.6H1.6"/>
        </g>
        <path id="sp" d="M0-7Q.9-.9 7 0Q.9.9 0 7Q-.9.9-7 0Q-.9-.9 0-7Z"/>
        <g id="hs">
            <path d="M0 0V-13L9-24L18-13V0Z" fill="#fbf5e6"/>
            <path d="M-2-13H20M9-24V-27"/>
            <path d="M6 0V-7H12V0M3-10H5M13-10H15"/>
        </g>
        <g id="tr">
            <path d="M0 0V-4M0-4-6-4 0-14 6-4ZM0-12-5-12 0-21 5-12Z" fill="#fbf5e6"/>
        </g>
        <linearGradient id="cf">
            <stop offset="0" stop-color="#000"/>
            <stop offset=".1" stop-color="#fff"/>
            <stop offset=".9" stop-color="#fff"/>
            <stop offset="1" stop-color="#000"/>
        </linearGradient>
        <linearGradient id="sk" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#f7eed9" stop-opacity="0"/>
            <stop offset=".55" stop-color="#f1e3c2" stop-opacity=".5"/>
            <stop offset="1" stop-color="#f7e9c8" stop-opacity=".9"/>
        </linearGradient>
        <mask id="cm">
            <rect x="-20" y="0" width="420" height="450" fill="url(#cf)"/>
        </mask>
    </defs>
    <g class="hero-reveal">
        <g id="city" class="tree-scenery" mask="url(#cm)"></g>

        <ellipse cx="190" cy="426" rx="130" ry="13" fill="url(#sd)"/>
        <ellipse cx="190" cy="404" rx="112" ry="16" fill="url(#pl)" stroke="#d3b778" stroke-width="1"/>
        <ellipse cx="190" cy="404" rx="100" ry="12" fill="none" stroke="#e6d3a2" stroke-width=".7"/>
        <ellipse cx="190" cy="270" rx="100" ry="130" fill="url(#gw)" opacity=".55"/>

        <g id="tree"></g>

        <g class="star-orbit-rotor">
            <g class="star-counter-rotor">
                <g class="top-star-group">
                    <circle class="halo" cx="190" cy="140" r="30" fill="url(#gw)"/>
                    <path id="star" fill="url(#gd)" stroke="#b98f45" stroke-width="1.2" stroke-linejoin="round"/>
                    <path id="star2" fill="#fff3c9" opacity=".55"/>
                </g>
            </g>
        </g>

        <rect x="184" y="368" width="12" height="18" fill="#8a6a3d"/>
        <g id="pot"></g>

        <path d="M88 402V204A102 102 0 0 1 292 204V402" fill="url(#gl)" stroke="#d1b374" stroke-width="1.6"/>
        <path d="M97 396V206A93 93 0 0 1 150 122" fill="none" stroke="#fff" stroke-opacity=".85" stroke-width="3.2" stroke-linecap="round"/>
        <path d="M104 330V230" stroke="#fff" stroke-opacity=".6" stroke-width="1.6" stroke-linecap="round"/>
        <path d="M283 380V250" stroke="#d8bf86" stroke-opacity=".5" stroke-width="1.2"/>
        <path d="M88 402Q190 436 292 402" fill="none" stroke="#d3b778" stroke-width="1.4"/>
        <g id="spk" class="tree-scenery"></g>
        <g id="front" class="tree-scenery"></g>
    </g>
</svg>
