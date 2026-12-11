function copiarPix() {
        // Pega o texto, remove espaços em branco extras (incluindo quebras de linha)
        let textoPix = document.getElementById("pix-text").innerText;
        navigator.clipboard.writeText(textoPix).then(() => {
            const status = document.getElementById("copy-status");
            // Esconde o botão e mostra mensagem
            const btn = document.getElementById("copiar-btn");
            if (btn) btn.style.display = "none";
            status.textContent = "Código PIX copiado!";
            setTimeout(() => {
                status.textContent = "";
                if (btn) btn.style.display = "inline-block";
            }, 5000); // 5 segundos
        });        
    }