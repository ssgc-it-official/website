{{--Flame Pointer Script--}}
<!-- Live Animated Flame Mouse Cursor -->
<!-- Live Animated Flame Mouse Cursor -->
<canvas id="flame-spark-cvs" style="position:fixed;inset:0;pointer-events:none;z-index:9998;"></canvas>
<div id="flame-cursor-box"
     style="position:fixed;top:0;left:0;pointer-events:none;z-index:9999;transform-origin:50% 85%;filter:drop-shadow(0 0 12.0px rgba(243,130,24,0.65)) drop-shadow(0 0 24.0px rgba(255,230,0,0.38));">
    <svg width="48" height="66" viewBox="0 0 100 140" fill="none" style="overflow:visible;">
        <defs>
            <linearGradient id="fc-orange" x1="50" y1="15" x2="50" y2="132" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#FF9B26"/>
                <stop offset="45%" stop-color="#F38218"/>
                <stop offset="100%" stop-color="#D96508"/>
            </linearGradient>
            <linearGradient id="fc-yellow" x1="50" y1="52" x2="50" y2="132" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#FFF24D"/>
                <stop offset="60%" stop-color="#FFE600"/>
                <stop offset="100%" stop-color="#FFCC00"/>
            </linearGradient>
            <linearGradient id="fc-blue" x1="50" y1="78" x2="50" y2="132" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#0084E8"/>
                <stop offset="55%" stop-color="#0066B3"/>
                <stop offset="100%" stop-color="#004480"/>
            </linearGradient>
        </defs>
        <path id="fc-p1"
              d="M 50 132 C 25 122, 22 86, 36 58 C 44 43, 53 32, 57 18 C 58 31, 56 42, 62 52 C 76 74, 78 118, 50 132 Z"
              fill="url(#fc-orange)" stroke-linejoin="round"/>
        <path id="fc-p2"
              d="M 50 132 C 31 122, 30 94, 41 72 C 46 62, 51 56, 53 49 C 56 57, 60 63, 64 72 C 73 92, 69 121, 50 132 Z"
              fill="url(#fc-yellow)" stroke-linejoin="round"/>
        <path id="fc-p3"
              d="M 50 132 C 37 123, 37 104, 44 88 C 47 81, 49 77, 51 72 C 53 77, 55 81, 58 88 C 64 104, 63 123, 50 132 Z"
              fill="url(#fc-blue)" stroke-linejoin="round"/>
    </svg>
</div>
<script>
    (function () {
        const box = document.getElementById("flame-cursor-box");
        const p1 = document.getElementById("fc-p1"), p2 = document.getElementById("fc-p2"),
            p3 = document.getElementById("fc-p3");
        const cvs = document.getElementById("flame-spark-cvs"), ctx = cvs.getContext("2d");
        const size = 48, hScale = 0.8, flicker = 0.65, wind = 0.7, sparkRate = 0;
        let tx = window.innerWidth * 0.55, ty = window.innerHeight * 0.45;
        let sx = -80, sy = window.innerHeight * 0.85, cx = sx, cy = sy, px = cx, py = cy;
        let bendX = 0, stretchY = 0, t = 0, introP = 0, introOn = true;
        const sparks = [], colors = ["#FF9B26", "#F38218", "#FFE600", "#FFF275", "#38BDF8"];
        const baseY = 132, sY = (y) => baseY - (baseY - y) * hScale, bF = Math.pow(hScale, 0.75);

        function resize() {
            cvs.width = window.innerWidth;
            cvs.height = window.innerHeight;
        }

        window.addEventListener("resize", resize);
        resize();
        window.addEventListener("mousemove", e => {
            tx = e.clientX;
            ty = e.clientY;
        }, {passive: true});

        function loop() {
            t += 0.016;
            if (introOn) {
                introP += 0.018;
                if (introP >= 1) {
                    introP = 1;
                    introOn = false;
                }
                const eOut = 1 - Math.pow(1 - introP, 3);
                const arcY = -Math.sin(introP * Math.PI) * Math.min(180, window.innerHeight * 0.25);
                cx = sx + (tx - sx) * eOut;
                cy = sy + (ty - sy) * eOut + arcY;
            } else {
                cx += (tx - cx) * 0.1;
                cy += (ty - cy) * 0.1;
            }
            const vx = cx - px, vy = cy - py;
            px = cx;
            py = cy;
            const maxB = 34 * wind;
            bendX += (Math.max(-maxB, Math.min(maxB, -vx * 1.45 * wind)) - bendX) * 0.16;
            stretchY += (Math.max(-14, Math.min(24, vy * 0.65)) - stretchY) * 0.16;
            const w1 = Math.sin(t * 7.5) * 4.2 * flicker, w2 = Math.cos(t * 10.2) * 3.0 * flicker,
                w3 = Math.sin(t * 13.5 + 1.2) * 2.2 * flicker;
            p1.setAttribute("d", `M 50 132 C 25 122, ${(22 + bendX * 0.35 * bF + w2).toFixed(1)} ${sY(86).toFixed(1)}, ${(36 + bendX * 0.5 * bF + w3).toFixed(1)} ${sY(58).toFixed(1)} C ${(44 + bendX * 0.75 * bF).toFixed(1)} ${sY(43).toFixed(1)}, ${(53 + bendX * 0.9 * bF).toFixed(1)} ${sY(32).toFixed(1)}, ${(57 + bendX * bF + w1 * 1.25).toFixed(1)} ${(sY(18) - stretchY * 0.5 + w2 * 0.8).toFixed(1)} C ${(58 + bendX * 0.85 * bF).toFixed(1)} ${sY(31).toFixed(1)}, ${(56 + bendX * 0.7 * bF).toFixed(1)} ${sY(42).toFixed(1)}, ${(62 + bendX * 0.55 * bF - w3).toFixed(1)} ${sY(52).toFixed(1)} C ${(78 + bendX * 0.45 * bF - w1 * 0.8).toFixed(1)} ${sY(74).toFixed(1)}, 78 118, 50 132 Z`);
            p2.setAttribute("d", `M 50 132 C 31 122, ${(30 + bendX * 0.28 * bF - w3).toFixed(1)} ${sY(94).toFixed(1)}, ${(41 + bendX * 0.45 * bF + w2 * 0.7).toFixed(1)} ${sY(72).toFixed(1)} C ${(46 + bendX * 0.6 * bF).toFixed(1)} ${sY(62).toFixed(1)}, ${(51 + bendX * 0.68 * bF).toFixed(1)} ${sY(56).toFixed(1)}, ${(53 + bendX * 0.72 * bF + w2 * 1.1).toFixed(1)} ${(sY(49) - stretchY * 0.35 + w1 * 0.6).toFixed(1)} C ${(56 + bendX * 0.62 * bF).toFixed(1)} ${sY(57).toFixed(1)}, ${(60 + bendX * 0.5 * bF).toFixed(1)} ${sY(63).toFixed(1)}, ${(64 + bendX * 0.38 * bF + w3).toFixed(1)} ${sY(72).toFixed(1)} C ${(73 + bendX * 0.3 * bF - w2).toFixed(1)} ${sY(92).toFixed(1)}, 69 121, 50 132 Z`);
            p3.setAttribute("d", `M 50 132 C 37 123, ${(37 + bendX * 0.18 * bF + w3 * 0.5).toFixed(1)} ${sY(104).toFixed(1)}, ${(44 + bendX * 0.3 * bF - w2 * 0.5).toFixed(1)} ${sY(88).toFixed(1)} C ${(47 + bendX * 0.38 * bF).toFixed(1)} ${sY(81).toFixed(1)}, ${(49 + bendX * 0.42 * bF).toFixed(1)} ${sY(77).toFixed(1)}, ${(51 + bendX * 0.45 * bF + w3 * 0.9).toFixed(1)} ${(sY(72) - stretchY * 0.2 + w2 * 0.4).toFixed(1)} C ${(53 + bendX * 0.4 * bF).toFixed(1)} ${sY(77).toFixed(1)}, ${(55 + bendX * 0.34 * bF).toFixed(1)} ${sY(81).toFixed(1)}, ${(58 + bendX * 0.26 * bF + w2 * 0.5).toFixed(1)} ${sY(88).toFixed(1)} C ${(64 + bendX * 0.18 * bF - w3 * 0.5).toFixed(1)} ${sY(104).toFixed(1)}, 63 123, 50 132 Z`);
            const hPx = size * 1.375;
            box.style.transform = `translate3d(${cx - size * 0.5}px, ${cy - hPx * 0.82}px, 0) rotate(${bendX * 0.35}deg)`;
            if (sparkRate > 0 && Math.random() < (sparkRate / 10) * 0.45) {
                sparks.push({
                    x: cx + (Math.random() - 0.5) * 14,
                    y: cy - hPx * 0.35,
                    vx: -vx * 0.15 + (Math.random() - 0.5) * 1.6,
                    vy: -1.5 - Math.random() * 2,
                    s: 1.5 + Math.random() * 2.5,
                    a: 0.95,
                    c: colors[Math.floor(Math.random() * colors.length)]
                });
            }
            ctx.clearRect(0, 0, cvs.width, cvs.height);
            for (let i = sparks.length - 1; i >= 0; i--) {
                const s = sparks[i];
                s.x += s.vx;
                s.y += s.vy;
                s.a -= 0.02;
                if (s.a <= 0) {
                    sparks.splice(i, 1);
                    continue;
                }
                ctx.globalAlpha = s.a;
                ctx.fillStyle = s.c;
                ctx.beginPath();
                ctx.arc(s.x, s.y, s.s, 0, Math.PI * 2);
                ctx.fill();
            }
            requestAnimationFrame(loop);
        }

        loop();
    })();
</script>
{{--Flame Pointer Script Ends--}}
