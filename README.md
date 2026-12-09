<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 260" width="1000" height="260">
  <defs>
    <linearGradient id="fondo" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#0f172a"/>
      <stop offset="100%" stop-color="#1e1b4b"/>
    </linearGradient>
    <linearGradient id="titulo" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0%" stop-color="#38bdf8"/>
      <stop offset="50%" stop-color="#a78bfa"/>
      <stop offset="100%" stop-color="#f472b6"/>
    </linearGradient>
  </defs>

  <rect width="1000" height="260" fill="url(#fondo)"/>

  <circle cx="120" cy="60" r="70" fill="#38bdf8" opacity="0.15">
    <animateTransform attributeName="transform" type="translate" values="0 0; 40 30; 0 0" dur="8s" repeatCount="indefinite"/>
  </circle>
  <circle cx="880" cy="200" r="90" fill="#f472b6" opacity="0.12">
    <animateTransform attributeName="transform" type="translate" values="0 0; -50 -20; 0 0" dur="10s" repeatCount="indefinite"/>
  </circle>

  <text x="500" y="115" text-anchor="middle" font-family="Segoe UI, Helvetica, Arial, sans-serif" font-size="58" font-weight="700" fill="url(#titulo)">
    E-commerce CI/CD
    <animate attributeName="opacity" values="0;1" dur="1.2s" fill="freeze"/>
  </text>

  <text x="500" y="160" text-anchor="middle" font-family="Segoe UI, Helvetica, Arial, sans-serif" font-size="22" fill="#cbd5e1">
    Laravel 12 · GitHub Actions · Railway
    <animate attributeName="opacity" values="0;0;1" keyTimes="0;0.4;1" dur="2s" fill="freeze"/>
  </text>

  <line x1="0" y1="210" x2="1000" y2="210" stroke="#334155" stroke-width="2"/>
  <rect x="-200" y="207" width="200" height="6" rx="3" fill="#38bdf8">
    <animate attributeName="x" values="-200;1000" dur="3s" repeatCount="indefinite"/>
  </rect>

  <circle cx="850" cy="40" r="7" fill="#22c55e">
    <animate attributeName="opacity" values="1;0.2;1" dur="1.5s" repeatCount="indefinite"/>
  </circle>
  <text x="866" y="46" font-family="Segoe UI, Helvetica, Arial, sans-serif" font-size="16" fill="#94a3b8">Pipeline activo</text>
</svg>
