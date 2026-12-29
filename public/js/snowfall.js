(function () {
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    var existing = document.getElementById('nifSnowCanvas');
    if (existing) {
        existing.remove();
    }

    var canvas = document.createElement('canvas');
    canvas.id = 'nifSnowCanvas';
    canvas.setAttribute('aria-hidden', 'true');
    canvas.style.cssText = 'position:fixed;inset:0;width:100%;height:100%;pointer-events:none;z-index:9990;display:block;';
    document.body.appendChild(canvas);

    var ctx = canvas.getContext('2d');
    if (!ctx) {
        canvas.remove();
        return;
    }

    // Offscreen sprite: crisp 6-pointed crystalline snowflake
    function buildCrystalSprite(size) {
        var c = document.createElement('canvas');
        c.width = size;
        c.height = size;
        var g = c.getContext('2d');
        var half = size / 2;
        var arm = half * 0.72;

        g.translate(half, half);
        g.strokeStyle = 'rgba(255, 255, 255, 0.96)';
        g.shadowColor = 'rgba(255, 240, 232, 0.75)';
        g.shadowBlur = size * 0.14;
        g.lineCap = 'round';
        g.lineWidth = Math.max(1.2, size * 0.042);

        for (var i = 0; i < 6; i++) {
            g.save();
            g.rotate((Math.PI / 3) * i);
            // Main arm
            g.beginPath();
            g.moveTo(0, 0);
            g.lineTo(0, -arm);
            g.stroke();

            // Outer branches
            var b1 = arm * 0.62;
            var l1 = arm * 0.34;
            g.beginPath();
            g.moveTo(0, -b1);
            g.lineTo(-l1, -b1 - l1 * 0.75);
            g.moveTo(0, -b1);
            g.lineTo(l1, -b1 - l1 * 0.75);
            g.stroke();

            // Inner delicate branches
            var b2 = arm * 0.35;
            var l2 = arm * 0.22;
            g.beginPath();
            g.moveTo(0, -b2);
            g.lineTo(-l2, -b2 - l2 * 0.7);
            g.moveTo(0, -b2);
            g.lineTo(l2, -b2 - l2 * 0.7);
            g.stroke();
            g.restore();
        }

        // Bright center jewel dot
        g.beginPath();
        g.arc(0, 0, Math.max(1.2, size * 0.065), 0, Math.PI * 2);
        g.fillStyle = '#ffffff';
        g.fill();

        return c;
    }

    // Offscreen sprite: soft glowing bokeh snow orb
    function buildBokehSprite(size, innerColor, outerColor) {
        var c = document.createElement('canvas');
        c.width = size;
        c.height = size;
        var g = c.getContext('2d');
        var half = size / 2;
        var grad = g.createRadialGradient(half, half, 0, half, half, half);
        grad.addColorStop(0, innerColor);
        grad.addColorStop(0.32, innerColor);
        grad.addColorStop(0.68, outerColor);
        grad.addColorStop(1, 'rgba(255,255,255,0)');
        g.fillStyle = grad;
        g.fillRect(0, 0, size, size);
        return c;
    }

    // Offscreen sprite: warm champagne-gold 4-point sparkle glint
    function buildSparkleSprite(size) {
        var c = document.createElement('canvas');
        c.width = size;
        c.height = size;
        var g = c.getContext('2d');
        var half = size / 2;

        // Soft warm aura
        var grad = g.createRadialGradient(half, half, 0, half, half, half * 0.75);
        grad.addColorStop(0, 'rgba(255, 245, 224, 0.95)');
        grad.addColorStop(0.35, 'rgba(218, 174, 110, 0.45)');
        grad.addColorStop(1, 'rgba(218, 174, 110, 0)');
        g.fillStyle = grad;
        g.fillRect(0, 0, size, size);

        // 4-point star flare
        g.translate(half, half);
        g.fillStyle = 'rgba(255, 250, 238, 0.98)';
        for (var i = 0; i < 4; i++) {
            g.save();
            g.rotate((Math.PI / 2) * i);
            g.beginPath();
            g.moveTo(0, -half * 0.85);
            g.quadraticCurveTo(half * 0.08, -half * 0.08, half * 0.16, 0);
            g.quadraticCurveTo(half * 0.08, half * 0.08, 0, half * 0.16);
            g.closePath();
            g.fill();
            g.restore();
        }
        return c;
    }

    var crystalSprite = buildCrystalSprite(64);
    var bokehSprite = buildBokehSprite(48, 'rgba(255, 255, 255, 0.92)', 'rgba(244, 228, 232, 0.28)');
    var goldSprite = buildSparkleSprite(40);

    var dpr = Math.min(window.devicePixelRatio || 1, 2);
    var width = 0;
    var height = 0;
    var particles = [];
    var rafId = null;
    var time = 0;

    function createParticle(startAbove) {
        var roll = Math.random();
        var kind = roll < 0.26 ? 'crystal' : (roll < 0.84 ? 'bokeh' : 'gold');
        var size;
        var speedY;
        var opacity;

        if (kind === 'crystal') {
            size = 11 + Math.random() * 14;
            speedY = 0.55 + Math.random() * 0.68;
            opacity = 0.52 + Math.random() * 0.42;
        } else if (kind === 'gold') {
            size = 9 + Math.random() * 10;
            speedY = 0.35 + Math.random() * 0.45;
            opacity = 0.38 + Math.random() * 0.48;
        } else {
            // Soft depth-of-field bokeh flakes (far small -> near large)
            var depth = Math.random();
            size = 4.5 + depth * 11.5;
            speedY = 0.28 + depth * 0.85;
            opacity = 0.2 + depth * 0.52;
        }

        return {
            kind: kind,
            x: Math.random() * width,
            y: startAbove ? -size - Math.random() * (height * 0.3) : Math.random() * height,
            size: size,
            speedY: speedY,
            drift: 0.16 + Math.random() * 0.42,
            swayAmp: 0.3 + Math.random() * 0.85,
            swaySpeed: 0.007 + Math.random() * 0.015,
            phase: Math.random() * Math.PI * 2,
            angle: Math.random() * Math.PI * 2,
            spin: (Math.random() - 0.5) * (kind === 'crystal' ? 0.018 : 0.01),
            twinkleSpeed: 0.02 + Math.random() * 0.035,
            twinklePhase: Math.random() * Math.PI * 2,
            opacity: opacity
        };
    }

    function resize() {
        width = window.innerWidth;
        height = window.innerHeight;
        canvas.width = Math.floor(width * dpr);
        canvas.height = Math.floor(height * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        var target = width < 640 ? 52 : (width < 1100 ? 85 : 120);
        while (particles.length < target) {
            particles.push(createParticle(false));
        }
        if (particles.length > target) {
            particles.length = target;
        }
    }

    function render() {
        time += 0.006;
        var breeze = Math.sin(time) * 0.35 + Math.cos(time * 0.45) * 0.18;
        ctx.clearRect(0, 0, width, height);

        for (var i = 0; i < particles.length; i++) {
            var p = particles[i];
            p.phase += p.swaySpeed;
            p.twinklePhase += p.twinkleSpeed;
            p.angle += p.spin;

            p.y += p.speedY;
            p.x += Math.sin(p.phase) * p.swayAmp + breeze * p.drift;

            if (p.y > height + p.size + 12) {
                particles[i] = createParticle(true);
                p = particles[i];
                p.y = -p.size - 4;
            } else if (p.x > width + p.size + 12) {
                p.x = -p.size;
            } else if (p.x < -p.size - 12) {
                p.x = width + p.size;
            }

            var alpha = p.opacity;
            var drawSize = p.size;
            if (p.kind === 'gold') {
                var twinkle = 0.45 + 0.55 * ((Math.sin(p.twinklePhase) + 1) * 0.5);
                alpha *= twinkle;
                drawSize *= 0.8 + 0.32 * twinkle;
            }

            ctx.save();
            ctx.globalAlpha = Math.max(0.08, Math.min(1, alpha));
            if (p.kind === 'crystal') {
                ctx.translate(p.x, p.y);
                ctx.rotate(p.angle);
                ctx.drawImage(crystalSprite, -drawSize / 2, -drawSize / 2, drawSize, drawSize);
            } else if (p.kind === 'gold') {
                ctx.translate(p.x, p.y);
                ctx.rotate(p.angle * 0.6);
                ctx.drawImage(goldSprite, -drawSize / 2, -drawSize / 2, drawSize, drawSize);
            } else {
                ctx.drawImage(bokehSprite, p.x - drawSize / 2, p.y - drawSize / 2, drawSize, drawSize);
            }
            ctx.restore();
        }

        rafId = window.requestAnimationFrame(render);
    }

    function onVisibility() {
        if (document.hidden) {
            if (rafId !== null) {
                window.cancelAnimationFrame(rafId);
                rafId = null;
            }
        } else if (rafId === null) {
            rafId = window.requestAnimationFrame(render);
        }
    }

    resize();
    window.addEventListener('resize', resize, { passive: true });
    document.addEventListener('visibilitychange', onVisibility);
    rafId = window.requestAnimationFrame(render);
})();
