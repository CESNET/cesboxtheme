/**
 * SPDX-FileCopyrightText: 2026 CESNET
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize Feather icons
    if (typeof feather !== 'undefined') {
        feather.replace();
    }

    // Hero canvas network animation
    (function() {
        const canvas = document.getElementById('heroCanvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        let width, height;
        let particles = [];
        const PARTICLE_COUNT_DESKTOP = 60;
        const PARTICLE_COUNT_MOBILE = 25;

        function resize() {
            const parent = canvas.parentElement;
            if (!parent) return;
            width = parent.offsetWidth;
            height = parent.offsetHeight;
            canvas.width = width * window.devicePixelRatio;
            canvas.height = height * window.devicePixelRatio;
            canvas.style.width = width + 'px';
            canvas.style.height = height + 'px';
            ctx.scale(window.devicePixelRatio, window.devicePixelRatio);
            initParticles();
        }

        function initParticles() {
            const isMobile = width < 768;
            const count = isMobile ? PARTICLE_COUNT_MOBILE : PARTICLE_COUNT_DESKTOP;
            particles = [];
            for (let i = 0; i < count; i++) {
                particles.push({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    vx: (Math.random() - 0.5) * 0.5,
                    vy: (Math.random() - 0.5) * 0.5,
                    radius: Math.random() * 2 + 1.5,
                    baseAlpha: Math.random() * 0.4 + 0.2,
                    pulseSpeed: Math.random() * 0.02 + 0.01,
                    pulsePhase: Math.random() * Math.PI * 2,
                    hasLabel: !isMobile && Math.random() > 0.75
                });
            }
        }

        function draw() {
            if (!ctx) return;
            ctx.clearRect(0, 0, width, height);
            particles.forEach((p, i) => {
                for (let j = i + 1; j < particles.length; j++) {
                    const p2 = particles[j];
                    const dx = p.x - p2.x;
                    const dy = p.y - p2.y;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    if (dist < 180) {
                        const alpha = (1 - dist / 180) * 0.15;
                        ctx.beginPath();
                        ctx.strokeStyle = 'rgba(0, 161, 222, ' + alpha + ')';
                        ctx.lineWidth = 1;
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(p2.x, p2.y);
                        ctx.stroke();
                    }
                }
            });
            particles.forEach(p => {
                p.x += p.vx;
                p.y += p.vy;
                if (p.x < 0 || p.x > width) p.vx *= -1;
                if (p.y < 0 || p.y > height) p.vy *= -1;
                const now = Date.now() / 1000;
                const alpha = p.baseAlpha + Math.sin(now * p.pulseSpeed * 10 + p.pulsePhase) * 0.1;
                const glowSize = Math.round(p.radius * 5);
                ctx.fillStyle = 'rgba(0, 161, 222, ' + (alpha * 0.2) + ')';
                ctx.fillRect(Math.round(p.x - glowSize / 2), Math.round(p.y - glowSize / 2), glowSize, glowSize);
                const coreSize = Math.round(p.radius * 2.5);
                ctx.fillStyle = 'rgba(0, 161, 222, ' + (alpha + 0.3) + ')';
                ctx.fillRect(Math.round(p.x - coreSize / 2), Math.round(p.y - coreSize / 2), coreSize, coreSize);
            });
            requestAnimationFrame(draw);
        }

        window.addEventListener('resize', resize);
        resize();
        draw();
    })();

    // Footer binary strip
    (function() {
        const footerStrip = document.getElementById('footerBinary');
        function createBars(container) {
            const w = container.offsetWidth || window.innerWidth;
            const numBars = Math.ceil(w / 14);
            if (!container) return;
            let html = '';
            for (let i = 0; i < numBars; i++) {
                const isUp = Math.random() > 0.4;
                const h = isUp ? '100%' : '40%';
                const opacity = isUp ? 0.6 : 0.2;
                const color = isUp ? '#00A1DE' : '#0068A2';
                const dur = (Math.random() * 3 + 2).toFixed(2);
                const delay = (Math.random()).toFixed(2);
                html += '<div style="width:8px;height:' + h + ';background-color:' + color + ';opacity:' + opacity + ';animation: breathe ' + dur + 's infinite ' + delay + 's;"></div>';
            }
            container.innerHTML = html;
        }
        if (footerStrip) {
            createBars(footerStrip);
            window.addEventListener('resize', function() { createBars(footerStrip); });
        }
    })();

    // SVG network graph
    (function() {
        const svg = document.getElementById('networkGraph');
        if (!svg) return;
        const wireframeLayer = svg.getElementById('pixelBackbone');
        const labelsLayer = svg.getElementById('pixelLabels');
        const nodesLayer = svg.getElementById('pixelNodes');
        if (!wireframeLayer || !labelsLayer || !nodesLayer) return;

        const nodes = [
            { x: 500, y: 250, label: 'CesBox', size: 18, type: 'root' },
            { x: 220, y: 140, label: 'Charles Univ.', size: 10 },
            { x: 320, y: 360, label: 'Masaryk Univ.', size: 10 },
            { x: 700, y: 150, label: 'CTU Prague', size: 10 },
            { x: 780, y: 300, label: 'AV ČR', size: 10 },
            { x: 120, y: 280, label: 'VŠB-TUO', size: 8 },
            { x: 600, y: 400, label: 'Mendel Univ.', size: 8 },
            { x: 420, y: 80, label: 'Palacký Univ.', size: 8 },
            { x: 820, y: 420, label: 'ČVUT', size: 8 }
        ];

        let linesHtml = '';
        let nodesHtml = '';
        let labelsHtml = '';

        function createFlowLine(x1, y1, x2, y2, offset) {
            const dur = (3 + Math.random() * 2).toFixed(2);
            return '<line x1="' + x1 + '" y1="' + y1 + '" x2="' + x2 + '" y2="' + y2 + '" stroke="#00A1DE" stroke-width="1" stroke-dasharray="6 8" opacity="0.3">' +
                '<animate attributeName="stroke-dashoffset" from="0" to="-28" dur="' + dur + 's" repeatCount="indefinite" />' +
                '</line>';
        }

        nodes.forEach((node, i) => {
            if (node.type === 'root') return;
            linesHtml += createFlowLine(500, 250, node.x, node.y, i);
            nodes.forEach((other, j) => {
                if (i !== j && Math.random() > 0.7) {
                    linesHtml += createFlowLine(node.x, node.y, other.x, other.y, i + j);
                }
            });
        });

        nodes.forEach(node => {
            const fill = node.type === 'root' ? '#FFFFFF' : '#00A1DE';
            const size = node.size;
            const dur = (Math.random() * 3 + 2).toFixed(2);
            nodesHtml += '<rect x="' + (node.x - size) + '" y="' + (node.y - size) + '" width="' + (size * 2) + '" height="' + (size * 2) + '" fill="' + fill + '" opacity="0.8">' +
                '<animate attributeName="opacity" values="0.6;1;0.6" dur="' + dur + 's" repeatCount="indefinite" />' +
                '</rect>';
            if (node.type === 'root') {
                nodesHtml += '<rect x="' + (node.x - size * 2) + '" y="' + (node.y - size * 2) + '" width="' + (size * 4) + '" height="' + (size * 4) + '" fill="none" stroke="white" stroke-width="1" opacity="0.2">' +
                    '<animate attributeName="opacity" values="0.1;0.3;0.1" dur="4s" repeatCount="indefinite" />' +
                    '</rect>';
            }
            if (node.label) {
                const textY = node.y + (node.size + 15);
                labelsHtml += '<text x="' + node.x + '" y="' + textY + '" text-anchor="middle">' + node.label + '</text>';
            }
        });

        wireframeLayer.innerHTML = linesHtml;
        labelsLayer.innerHTML = labelsHtml;
        nodesLayer.innerHTML = nodesHtml;
    })();

    // Data counter animation
    (function() {
        const counters = document.querySelectorAll('.counter-value');
        if (!counters.length) return;

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = parseInt(entry.target.getAttribute('data-target'));
                    animateValue(entry.target, 0, target, 2000);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(counter => observer.observe(counter));

        function animateValue(obj, start, end, duration) {
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                const easeProgress = 1 - Math.pow(1 - progress, 4);
                const current = Math.floor(easeProgress * (end - start) + start);
                obj.innerHTML = current.toLocaleString();
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                }
            };
            window.requestAnimationFrame(step);
        }
    })();

    // Scroll animations and header behavior
    (function() {
        const header = document.getElementById('header');
        if (header) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            });
        }

        const fadeItems = document.querySelectorAll('.data-counter, section h2, section p');
        if (fadeItems.length) {
            const fadeObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.animation = 'fadeInUp 0.8s ease-out forwards';
                        entry.target.style.opacity = '1';
                    }
                });
            }, { threshold: 0.2 });
            fadeItems.forEach(item => {
                item.style.opacity = '0';
                fadeObserver.observe(item);
            });
        }
    })();
});
