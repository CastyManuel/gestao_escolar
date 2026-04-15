<div class="nav-relatorios" id="nav-relatorios">
  <a href="#" data-tipo="diario" class="active">📆 Diário</a>
  <a href="#" data-tipo="semanal">🗓️ Semanal</a>
  <a href="#" data-tipo="mensal">📅 Mensal</a>
  <a href="#" data-tipo="anual">📈 Anual</a>
</div>

<h2>📊 Relatórios <span id="titulo-tipo">Diário</span></h2>

<div id="main-contente" class="lista-relatorios">
  <!-- Conteúdo AJAX aqui -->
</div>
<script>
function loadContente(tipo) {
  fetch('relatorios_lista.php?tipo=' + tipo)
    .then(response => response.text())
    .then(html => {
      document.querySelector('#main-contente').innerHTML = html;

      // Atualiza active na navegação
      document.querySelectorAll('.nav-relatorios a').forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('data-tipo') === tipo) {
          link.classList.add('active');
        }
      });

      // Atualiza título
      document.querySelector('#titulo-tipo').textContent = tipo.charAt(0).toUpperCase() + tipo.slice(1);
    })
    .catch(error => {
      console.error("Erro ao carregar conteúdo:", error);
    });
}

document.addEventListener('DOMContentLoaded', () => {
  // Delegação de eventos
  document.getElementById('nav-relatorios').addEventListener('click', function (event) {
    if (event.target.tagName === 'A') {
      event.preventDefault();
      const tipo = event.target.getAttribute('data-tipo');
      loadContente(tipo);
    }
  });

  // Carrega conteúdo padrão
  loadContente('diario');
});
</script>
