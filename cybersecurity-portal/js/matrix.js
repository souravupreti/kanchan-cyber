/**
 * Matrix Binary Rain Animation
 * Creates an animated matrix-style background using HTML5 Canvas
 */

class MatrixRain {
    constructor(canvasId) {
        this.canvas = document.getElementById(canvasId);
        if (!this.canvas) return;

        this.ctx = this.canvas.getContext('2d');
        this.canvas.width = window.innerWidth;
        this.canvas.height = window.innerHeight;

        // Matrix characters (binary and katakana)
        this.characters = 'アイウエオカキクケコサシスセソタチツテトナニヌネノハヒフヘホマミムメモヤユヨラリルレロワヲン01';
        this.fontSize = 20;
        this.columns = this.canvas.width / this.fontSize;

        // Initialize drops
        this.drops = [];
        for (let i = 0; i < this.columns; i++) {
            this.drops[i] = Math.random() * this.canvas.height;
        }

        this.animate = this.animate.bind(this);
        this.handleResize = this.handleResize.bind(this);
        window.addEventListener('resize', this.handleResize);
        this.animate();
    }

    handleResize() {
        this.canvas.width = window.innerWidth;
        this.canvas.height = window.innerHeight;
        this.columns = this.canvas.width / this.fontSize;
    }

    animate() {
        // Semi-transparent background for trailing effect
        this.ctx.fillStyle = 'rgba(10, 14, 39, 0.1)';
        this.ctx.fillRect(0, 0, this.canvas.width, this.canvas.height);

        // Random green color with glow effect
        this.ctx.fillStyle = '#00ff41';
        this.ctx.font = `${this.fontSize}px 'Courier New'`;
        this.ctx.shadowColor = 'rgba(0, 255, 65, 0.5)';
        this.ctx.shadowBlur = 10;

        // Draw characters
        for (let i = 0; i < this.drops.length; i++) {
            const char = this.characters.charAt(Math.floor(Math.random() * this.characters.length));
            this.ctx.fillText(char, i * this.fontSize, this.drops[i]);

            // Move character down
            if (this.drops[i] * Math.random() > 0.975) {
                this.drops[i] = 0;
            }
            this.drops[i] += this.fontSize;
        }

        requestAnimationFrame(() => this.animate());
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('matrix-canvas')) {
        new MatrixRain('matrix-canvas');
    }
});
