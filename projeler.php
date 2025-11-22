<?php include 'header.php'; ?>

<div class="container">
    <h1 class="gradient-text">Projelerim</h1>
    <p style="color: #aaa; margin-bottom: 40px;">
        Aşağıdaki projeler <strong style="color: #4da6ff;">GitHub</strong> hesabımdan anlık olarak çekilmektedir.
    </p>

    <div class="project-grid" id="repo-container">
        <p id="loading-text" style="color: #666; font-size: 1.2rem;">🚀 Projeler GitHub'dan yükleniyor...</p>
    </div>

    <br><br>
    
    <a href="https://github.com/lubrkl" target="_blank" class="btn btn-glow">
        <i class="fab fa-github"></i> GitHub Profilim
    </a>
</div>

<script>
    // GitHub Kullanıcı Adın
    const username = "lubrkl";
    const container = document.getElementById('repo-container');
    const loadingText = document.getElementById('loading-text');

    // GitHub API'den veriyi çek
    fetch(`https://api.github.com/users/${username}/repos?sort=updated`)
        .then(response => response.json())
        .then(repos => {
            // Yükleniyor yazısını kaldır
            loadingText.style.display = 'none';

            // Her bir depo (repo) için kart oluştur
            repos.forEach(repo => {
                // Forklanmış projeleri gösterme (İstersen bu if'i silebilirsin)
                if (!repo.fork) {
                    
                    // Açıklama yoksa varsayılan metin
                    const description = repo.description ? repo.description : "Bu proje için henüz açıklama girilmemiş. Kodları incelemek için tıklayın.";
                    
                    // Ana dil (C#, PHP vs.) yoksa 'Kod' yaz
                    const language = repo.language ? repo.language : "Kod";

                    // Kart HTML Şablonu
                    const cardHTML = `
                        <div class="project-card">
                            <div class="card-header">
                                <i class="fas fa-code-branch" style="font-size: 2rem; color: #4da6ff;"></i>
                            </div>
                            <h3>${repo.name}</h3>
                            <p>${description}</p>
                            <div class="tech-stack">
                                <span>${language}</span> <span>GitHub</span>
                            </div>
                            <a href="${repo.html_url}" target="_blank" class="project-link">
                                Kodları İncele <i class="fab fa-github"></i>
                            </a>
                        </div>
                    `;

                    // HTML'i kutuya ekle
                    container.innerHTML += cardHTML;
                }
            });
        })
        .catch(error => {
            loadingText.innerText = "⚠️ Projeler yüklenirken bir hata oluştu.";
            console.error('Hata:', error);
        });
</script>

<?php include 'footer.php'; ?>