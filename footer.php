<footer>
    <div class="social-links">
        <a href="https://instagram.com/senin_kullanici_adin" target="_blank"><i class="fab fa-instagram"></i></a>
        <a href="https://github.com/lubrkl" target="_blank"><i class="fab fa-github"></i></a>
        <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin"></i></a>
        <a href="mailto:iletisim@ummetberkeer.com"><i class="fas fa-envelope"></i></a>
    </div>

    <p style="margin-top: 15px;">&copy; <?php echo date("Y"); ?> Ümmet Berke.</p>
</footer>

<button onclick="topFunction()" id="rocketBtn" title="Yukarı Çık">
    <i class="fas fa-rocket"></i>
</button>

<script>
    // Butonu yakala
    let mybutton = document.getElementById("rocketBtn");

    // Sayfa 200px aşağı inince butonu göster
    window.onscroll = function() {scrollFunction()};

    function scrollFunction() {
        if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
            mybutton.style.display = "block";
        } else {
            mybutton.style.display = "none";
        }
    }

    // Butona basınca yukarı kaydır
    function topFunction() {
        // Roket uçuyormuş gibi efekt ver (class ekle)
        mybutton.classList.add("liftoff");
        
        // Yukarı kaydır
        document.body.scrollTop = 0; // Safari için
        document.documentElement.scrollTop = 0; // Chrome, Firefox, IE için
        
        // Animasyon bitince butonu eski haline getir (1 sn sonra)
        setTimeout(function(){
            mybutton.classList.remove("liftoff");
        }, 1000);
    }
</script>

</body>
</html>