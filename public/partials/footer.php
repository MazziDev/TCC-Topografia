<?php
// Footer parcial (novo)
?>
<footer class="site-footer mt-5" role="contentinfo">
  <div class="container-fluid px-0"> <!-- remove padding lateral -->
    <div class="footer-box rounded-0 p-4 p-md-5"> <!-- sem cantos arredondados -->
      <div class="row g-4 align-items-start">
        <div class="col-lg-7">
          <h2 class="h5 fw-bold mb-3">Topografia</h2>
          <p class="mb-3">
            Levantamentos e medições precisas para projetos, regularizações e obras.
            Atendimento ágil, com responsabilidade técnica (TRT) e foco em resultado.
          </p>
          <ul class="mb-0 small">
            <li>Levantamento com equipamentos de ultima geração, tecnologia e com alta precisão</li>
            <li>Entrega de planta e relatório</li>
            <li>Suporte até a aprovação</li>
          </ul>
        </div>

        <div class="col-lg-5">
          <div class="row g-3">
            <div class="col-6">
              <a class="contact-pill" href="https://facebook.com/seu.usuario" target="_blank" rel="noopener" aria-label="Abrir Facebook">
                <span class="icon" aria-hidden="true">F</span>
                <span>Facebook</span>
              </a>
            </div>
            <div class="col-6">
              <a class="contact-pill" href="https://instagram.com/seu.usuario" target="_blank" rel="noopener" aria-label="Abrir Instagram">
                <span class="icon" aria-hidden="true">IG</span>
                <span>@seu.usuario</span>
              </a>
            </div>
            <div class="col-6">
              <a class="contact-pill" href="https://wa.me/5515999999999?text=Ol%C3%A1%2C%20vim%20pelo%20site%20e%20gostaria%20de%20um%20or%C3%A7amento" target="_blank" rel="noopener" aria-label="Abrir WhatsApp">
                <span class="icon" aria-hidden="true">WPP</span>
                <span>(15) 99999-9999</span>
              </a>
            </div>
            <div class="col-6">
              <a class="contact-pill" href="mailto:topografia@gmail.com?subject=Or%C3%A7amento%20Topografia" aria-label="Enviar e-mail">
                <span class="icon" aria-hidden="true">@</span>
                <span>topografia@gmail.com</span>
              </a>
            </div>
          </div>
        </div>
      </div>

      <hr class="my-4 opacity-75">

      <div class="d-flex flex-column flex-md-row gap-2 justify-content-between align-items-start align-items-md-center">
        <div class="small">
          <strong>TRT:</strong> 000000-0 | <strong>Atendimento:</strong> Seg–Sex, 8h–18h | <strong>Regiões:</strong> Sorocaba e região
        </div>
        <div class="d-flex gap-2">
          <a class="btn btn-dark btn-sm" href="/contato.php">Pedir orçamento</a>
          <a class="btn btn-outline-dark btn-sm" href="https://wa.me/5515999999999?text=Ol%C3%A1%2C%20vim%20pelo%20site%20e%20gostaria%20de%20um%20or%C3%A7amento" target="_blank" rel="noopener">Chamar no WhatsApp</a>
        </div>
      </div>

      <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mt-3 small">
        <span>© <span id="year"></span> Alessandro Topografia & Projetos. Todos os direitos reservados.</span>
        <div class="d-flex gap-3">
          <a href="/politica-privacidade.php" class="link-dark text-decoration-underline">Política de Privacidade</a>
          <a href="/termos.php" class="link-dark text-decoration-underline">Termos de Uso</a>
          <a href="#" class="link-dark text-decoration-underline" onclick="window.scrollTo({top:0,behavior:'smooth'})">Voltar ao topo</a>
        </div>
      </div>
    </div>
  </div>
</footer>
<script>
  document.getElementById('year')?.append(new Date().getFullYear());
</script>
