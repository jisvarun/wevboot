
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Wevboot — Site Under Maintenance</title>
<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
  <meta name="description" content="Wevboot is currently undergoing scheduled maintenance. We'll be back shortly." />
  <style>
    :root{
      --bg:#0f1724; /* dark navy */
      --card:#0b1220;
      --accent1:#6EE7B7;
      --accent2:#60A5FA;
      --muted:rgba(255,255,255,0.65);
      --glass:rgba(255,255,255,0.04);
      --radius:18px;
      --max-width:980px;
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      background: radial-gradient(1200px 600px at 10% 10%, rgba(96,165,250,0.08), transparent 6%),
                  radial-gradient(800px 400px at 90% 90%, rgba(110,231,183,0.05), transparent 8%),
                  var(--bg);
      color:#e6eef8;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      display:flex;
      align-items:center;
      justify-content:center;
      padding:32px;
      gap:32px;
    }

    .card{
      width:100%;
      max-width:var(--max-width);
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border-radius:var(--radius);
      padding:40px;
      box-shadow: 0 8px 30px rgba(2,6,23,0.6);
      display:grid;
      grid-template-columns: 1fr 420px;
      gap:32px;
      align-items:center;
      backdrop-filter: blur(6px) saturate(120%);
    }

    @media (max-width:900px){
      .card{grid-template-columns:1fr; padding:28px}
    }

    .left h1{
      margin:0 0 8px 0;
      font-size:28px;
      letter-spacing:-0.4px;
    }
    .left p{margin:0 0 18px 0;color:var(--muted);line-height:1.5}

    .logo{
      display:inline-flex;align-items:center;gap:12px;margin-bottom:18px
    }
    .logo .mark{
      width:48px;height:48px;border-radius:10px;background:linear-gradient(135deg,var(--accent2),var(--accent1));
      display:inline-grid;place-items:center;font-weight:700;color:#05203b;font-size:18px
    }

    .status{
      display:flex;gap:12px;align-items:center;margin-bottom:14px
    }
    .dot{
      width:12px;height:12px;border-radius:50%;background:linear-gradient(180deg,var(--accent1),var(--accent2));box-shadow:0 4px 18px rgba(96,165,250,0.18);
    }
    .eta{color:var(--muted);font-size:13px}

    .countdown{
      display:flex;gap:12px;margin-top:14px
    }
    .countdown .item{
      min-width:68px;background:var(--glass);padding:10px 12px;border-radius:10px;text-align:center
    }
    .countdown .num{font-weight:700;font-size:18px}
    .countdown .lbl{font-size:12px;color:var(--muted);margin-top:4px}

    .right{
      background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      padding:22px;border-radius:14px;border:1px solid rgba(255,255,255,0.03)
    }

    .cta{display:flex;flex-direction:column;gap:12px}
    .cta input[type="email"]{width:100%;padding:12px 14px;border-radius:10px;border:1px solid rgba(255,255,255,0.06);background:transparent;color:inherit}
    .cta button{appearance:none;border:0;padding:12px 14px;border-radius:10px;background:linear-gradient(90deg,var(--accent1),var(--accent2));color:#021029;font-weight:700;cursor:pointer}

    .links{display:flex;gap:12px;flex-wrap:wrap;margin-top:12px}
    .links a{color:var(--muted);text-decoration:none;font-size:13px}

    .social{display:flex;gap:10px;margin-top:14px}
    .social a{display:inline-grid;place-items:center;width:40px;height:40px;border-radius:8px;background:rgba(255,255,255,0.02);text-decoration:none;color:var(--muted)}

    .illustration{display:grid;place-items:center}
    .orb{
      width:220px;height:220px;border-radius:50%;background:conic-gradient(from 120deg at 50% 50%, rgba(96,165,250,0.18), rgba(110,231,183,0.08), rgba(96,165,250,0.12));
      display:grid;place-items:center;border:1px solid rgba(255,255,255,0.02);
      box-shadow: 0 8px 40px rgba(2,6,23,0.6), inset 0 1px 0 rgba(255,255,255,0.02);
    }
    .orb svg{width:140px;height:140px;opacity:0.95}

    footer{margin-top:18px;color:var(--muted);font-size:13px;text-align:center}

    /* subtle floating animation */
    @keyframes floaty {0%{transform:translateY(0)}50%{transform:translateY(-10px)}100%{transform:translateY(0)}}
    .orb{animation:floaty 6s ease-in-out infinite}

    /* tiny pulse for dot */
    @keyframes pulse{0%{transform:scale(1);opacity:1}70%{transform:scale(1.6);opacity:0}100%{opacity:0}}
    .dot::after{content:'';position:absolute;width:28px;height:28px;border-radius:50%;background:linear-gradient(180deg,var(--accent1),var(--accent2));opacity:0.12;transform:translate(-8px,-8px);animation:pulse 2.8s infinite}

    /* form success */
    .success{display:none;padding:12px;border-radius:10px;background:rgba(96,165,250,0.06);color:var(--muted);font-size:14px}
    .show{display:block}

  </style>
</head>
<body>
  <main class="card" role="main" aria-labelledby="maint-title">
    <div class="left">
      <div class="logo">
        <div class="mark">W</div>
        <div>
          <div style="font-weight:700;line-height:1">Wevboot</div>
          <div style="font-size:13px;color:var(--muted);margin-top:2px">Building something better — be right back</div>
        </div>
      </div>

      <div class="status" aria-hidden="true">
        <div class="dot"></div>
        <div>
          <div style="font-weight:700">Under Maintenance</div>
          <div class="eta">Scheduled maintenance — we'll be back soon</div>
        </div>
      </div>

      <h1 id="maint-title">Sorry — we&rsquo;re doing some work on the site</h1>
      <p>We're performing scheduled maintenance. Some features may be unavailable. Thanks for your patience — follow us for updates or leave your email and we'll notify you when we're back online.</p>

      <div class="countdown" aria-hidden="false" id="countdown">
        <div class="item"><div class="num" id="days">0</div><div class="lbl">Days</div></div>
        <div class="item"><div class="num" id="hours">0</div><div class="lbl">Hours</div></div>
        <div class="item"><div class="num" id="minutes">0</div><div class="lbl">Minutes</div></div>
        <div class="item"><div class="num" id="seconds">0</div><div class="lbl">Seconds</div></div>
      </div>

      <div class="links" style="margin-top:18px">
        <a href="/status" aria-label="status page">Status page</a>
        <a href="/contact" aria-label="contact">Contact support</a>
        <a href="mailto:hello@wevboot.com">info@wevboot.com</a>
      </div>

      <footer>© <span id="year"></span> Wevboot — All rights reserved</footer>
    </div>

    <aside class="right">
      <div class="illustration" aria-hidden="true">
        <div class="orb">
          <!-- simple SVG gear -->
          <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 15.5A3.5 3.5 0 1 0 12 8.5a3.5 3.5 0 0 0 0 7z" stroke="rgba(2,6,23,0.75)" stroke-width="0.6" fill="white" />
            <g opacity="0.85">
              <path d="M19.4 13.5c.04-.5.1-1 .1-1.5s-.06-1.02-.1-1.5l2.02-1.58a.5.5 0 0 0 .12-.64l-1.91-3.3a.5.5 0 0 0-.6-.2l-2.38.96a8.12 8.12 0 0 0-1.3-.76L15 2.6a.5.5 0 0 0-.49-.6h-4.02a.5.5 0 0 0-.49.6l-.36 2.04c-.46.18-.9.4-1.31.66L5.4 4.52a.5.5 0 0 0-.6.18l-1.9 3.3a.5.5 0 0 0 .12.64L3.06 9.9c-.05.5-.1 1-.1 1.5s.05 1.02.1 1.5l-2.02 1.58a.5.5 0 0 0-.12.64l1.91 3.3c.14.25.42.36.68.28l2.38-.96c.4.27.85.49 1.31.66l.36 2.04c.05.33.32.57.66.57h4.02c.33 0 .61-.24.66-.57l.36-2.04c.45-.17.9-.39 1.3-.66l2.38.96c.26.08.54-.03.68-.28l1.91-3.3a.5.5 0 0 0-.12-.64L19.4 13.5z" fill="rgba(2,6,23,0.7)"/>
            </g>
          </svg>
        </div>
      </div>

      <div style="margin-top:18px">
        <div style="font-weight:700;margin-bottom:8px">Get notified when we're back</div>
        <form class="cta" id="notifyForm" onsubmit="return false;">
          <input id="email" type="email" placeholder="Your email address" required />
          <button id="submitBtn">Notify me</button>
          <div id="success" class="success">Thanks! We'll email you when we go live.</div>
        </form>

        <div class="social">
          <a href="https://twitter.com/" aria-label="Twitter">T</a>
          <a href="https://facebook.com/" aria-label="Facebook">f</a>
          <a href="https://linkedin.com/" aria-label="LinkedIn">in</a>
        </div>
      </div>
    </aside>
  </main>

  <script>
    // Set copyright year
    document.getElementById('year').textContent = new Date().getFullYear();

    // Simple countdown - edit the date below to your expected ready date
    // Example: set to 3 days from now by default
    const target = new Date();
    target.setDate(target.getDate() + 3);

    function updateCountdown(){
      const now = new Date();
      const diff = Math.max(0, target - now);
      const s = Math.floor(diff/1000)%60;
      const m = Math.floor(diff/1000/60)%60;
      const h = Math.floor(diff/1000/60/60)%24;
      const d = Math.floor(diff/1000/60/60/24);
      document.getElementById('days').textContent = String(d).padStart(2,'0');
      document.getElementById('hours').textContent = String(h).padStart(2,'0');
      document.getElementById('minutes').textContent = String(m).padStart(2,'0');
      document.getElementById('seconds').textContent = String(s).padStart(2,'0');
    }
    updateCountdown();
    setInterval(updateCountdown,1000);

    // Fake subscribe handler (replace with real endpoint)
    document.getElementById('notifyForm').addEventListener('submit', function(e){
      const email = document.getElementById('email').value.trim();
      if(!email) return;
      // TODO: send to your server / mailchimp / endpoint
      document.getElementById('success').classList.add('show');
      document.getElementById('email').value='';
    });

    // Allow button click too
    document.getElementById('submitBtn').addEventListener('click', function(){
      const evt = new Event('submit', {bubbles:true,cancelable:true});
      document.getElementById('notifyForm').dispatchEvent(evt);
    });
  </script>
</body>
</html>