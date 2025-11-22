<?php include 'header.php'; ?>

<div class="container">
    
    <div class="hero">
        <p style="color: #666; font-size: 1rem; margin-bottom: 0;">Merhaba, ben</p>
        
        <h1 class="gradient-text">ÜMMET BERKE</h1>
        
        <div class="typing-container">
            <span id="typewriter"></span><span style="animation: blink 1s infinite">|</span>
        </div>

        <br>

        <a href="projeler.php" class="btn btn-glow">Projelerimi Gör</a>
        <br><br>
        <a href="hakkimda.php" style="color: #888; font-size: 0.9rem; text-decoration: none; border-bottom: 1px dotted #666;">Daha fazla bilgi</a>
    </div>

    <div class="tech-slider">
        <div class="slide-track">
            <span class="tech-item"><i class="fas fa-code"></i> C# .NET</span>
            <span class="tech-item"><i class="fas fa-database"></i> SQL Server</span>
            <span class="tech-item"><i class="fab fa-docker"></i> Docker</span>
            <span class="tech-item"><i class="fab fa-python"></i> Python</span>
            <span class="tech-item"><i class="fab fa-git-alt"></i> Git & GitHub</span>
            <span class="tech-item"><i class="fab fa-linux"></i> Linux</span>
            
            <span class="tech-item"><i class="fas fa-code"></i> C# .NET</span>
            <span class="tech-item"><i class="fas fa-database"></i> SQL Server</span>
            <span class="tech-item"><i class="fab fa-docker"></i> Docker</span>
            <span class="tech-item"><i class="fab fa-python"></i> Python</span>
            <span class="tech-item"><i class="fab fa-git-alt"></i> Git & GitHub</span>
            <span class="tech-item"><i class="fab fa-linux"></i> Linux</span>
        </div>
    </div>

</div>

<script>
    const textElement = document.getElementById('typewriter');
    const texts = ["Software Developer", "Backend Tutkunu", "Teknoloji Meraklısı"];
    let textIndex = 0;
    let charIndex = 0;
    let isDeleting = false;

    function type() {
        const currentText = texts[textIndex];
        
        if (isDeleting) {
            textElement.textContent = currentText.substring(0, charIndex - 1);
            charIndex--;
        } else {
            textElement.textContent = currentText.substring(0, charIndex + 1);
            charIndex++;
        }

        if (!isDeleting && charIndex === currentText.length) {
            isDeleting = true;
            setTimeout(type, 2000); 
        } else if (isDeleting && charIndex === 0) {
            isDeleting = false;
            textIndex = (textIndex + 1) % texts.length;
            setTimeout(type, 500);
        } else {
            setTimeout(type, isDeleting ? 50 : 100);
        }
    }

    document.addEventListener('DOMContentLoaded', type);
</script>

<style>
    @keyframes blink { 50% { opacity: 0; } }
</style>

<?php include 'footer.php'; ?>