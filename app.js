/* Created by Tivotal */

let sideMenu = document.querySelectorAll(".nav-link");
sideMenu.forEach((item) => {
  let li = item.parentElement;

  item.addEventListener("click", () => {
    sideMenu.forEach((link) => {
      link.parentElement.classList.remove("active");
    });
    li.classList.add("active");
  });
});

let menuBar = document.querySelector(".menu-btn");
let sideBar = document.querySelector(".sidebar");
menuBar.addEventListener("click", () => {
  sideBar.classList.toggle("hide");
});

let switchMode = document.getElementById("switch-mode");
switchMode.addEventListener("change", (e) => {
  if (e.target.checked) {
    document.body.classList.add("dark");
  } else {
    document.body.classList.remove("dark");
  }
});

let searchFrom = document.querySelector(".content nav form");
let searchBtn = document.querySelector(".search-btn");
let searchIcon = document.querySelector(".search-icon");
searchBtn.addEventListener("click", (e) => {
  if (window.innerWidth < 576) {
    e.preventDefault();
    searchFrom.classList.toggle("show");
    if (searchFrom.classList.contains("show")) {
      searchIcon.classList.replace("fa-search", "fa-times");
    } else {
      searchIcon.classList.replace("fa-times", "fa-search");
    }
  }
});

window.addEventListener("resize", () => {
  if (window.innerWidth > 576) {
    searchIcon.classList.replace("fa-times", "fa-search");
    searchFrom.classList.remove("show");
  }
  if (window.innerWidth < 768) {
    sideBar.classList.add("hide");
  }
});

if (window.innerWidth < 768) {
  sideBar.classList.add("hide");
}


document.getElementById('admin').addEventListener('click', function(event) {
  event.preventDefault();
  loadContent('main_admin.php');
});

document.getElementById('extencao').addEventListener('click', function(event) {
  event.preventDefault();
  loadContent('extencao.php');
});

document.getElementById('myStore').addEventListener('click', function(event) {
  event.preventDefault();
  loadContent('cursos.php');
});

document.getElementById('analytics').addEventListener('click', function(event) {
  event.preventDefault();
  loadContent('arquivos.php');
});

document.getElementById('messagem').addEventListener('click', function(event) {
  event.preventDefault();
  loadContent('mensagens.php');
});

document.getElementById('equipa').addEventListener('click', function(event) {
  event.preventDefault();
  loadContent('equipa.php');
});

document.getElementById('financeiro').addEventListener('click', function(event) {
  event.preventDefault();
  loadContent('financas.php');
});

document.getElementById('relatorio').addEventListener('click', function(event) {
  event.preventDefault();
  loadContent('relatorios_diarios.php');
});

document.getElementById('certificado').addEventListener('click', function(event) {
  event.preventDefault();
  loadContent('certificados_liberados.php');
});

// messgens 
function toggleForm2() {
  const form = document.getElementById('formEnvio');
  form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none';
}

function responderMensagem(id, tipo) {
  document.getElementById('formEnvio').style.display = 'block';
  document.getElementById('destinatario_id').value = id;
  document.getElementById('destinatario_tipo').value = tipo;
}
// fim messagens






function loadContent(page) {
  const contentArea = document.getElementById('content');
  if (!contentArea) return;

  fetch(page)
    .then(response => response.text())
    .then(data => {
      contentArea.innerHTML = data;

      setTimeout(() => {
        inicializarCursos?.();
        inicializarCadastroProfessor?.();
        inicializarCadastroSecretaria?.();
        inicializarFinanceForm?.();
        inicializarLembretes?.();
        inicializarGraficoFinanceiro?.();
        inicializarUploadArquivo?.();

        carregarMensagens?.('recebidas');

        document.querySelectorAll('.tab-btn').forEach(btn => {
          btn.addEventListener('click', () => {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            carregarMensagens?.(btn.dataset.tipo);
          });
        });

        const btnAddSimple = document.getElementById('btn-add-simple');
        if (btnAddSimple) {
          btnAddSimple.addEventListener('click', () => {
            const modal = document.getElementById('modal-form');
            if (modal) modal.style.display = 'flex';
          });
        }

        const formNovaExtensao = document.getElementById('form-nova-extensao');
        if (formNovaExtensao) {
          formNovaExtensao.removeEventListener('submit', handleNovaExtensaoSubmit);
          formNovaExtensao.addEventListener('submit', handleNovaExtensaoSubmit);
        }

      }, 10);
    })
    .catch(error => console.error('Erro ao carregar a página:', error));
}

// Fora da função, para poder ser reutilizada
function carregarMensagens(tipo) {
  const lista = document.getElementById('mensagens-lista');
  if (!lista) return;

  lista.innerHTML = '<li class="sem-mensagens">🔄 Carregando...</li>';

  fetch('carregar_mensagens.php?tipo=' + tipo)
    .then(response => response.text())
    .then(html => {
      lista.innerHTML = html;

      document.querySelectorAll('.mensagem-item').forEach(el => {
        el.addEventListener('click', () => {
          const id = el.dataset.id;
          fetch(`atualizar_lida.php?id=${id}`);
        });
      });

      document.querySelectorAll('.btn-excluir').forEach(btn => {
        btn.addEventListener('click', (e) => {
          e.stopPropagation();
          const id = btn.dataset.id;
          if (confirm("Deseja excluir esta mensagem?")) {
            fetch(`eliminar_mensagem.php?id=${id}`)
              .then(() => carregarMensagens(document.querySelector('.tab-btn.active').dataset.tipo));
          }
        });
      });
    })
    .catch(() => {
      lista.innerHTML = '<li class="sem-mensagens">❌ Erro ao carregar mensagens.</li>';
    });
}



function inicializarGraficoFinanceiro() {
  const dataContainer = document.getElementById('balance-data');
  if (!dataContainer) return;

  const meses = JSON.parse(dataContainer.dataset.meses);
  const entradas = JSON.parse(dataContainer.dataset.entradas);
  const saidas = JSON.parse(dataContainer.dataset.saidas);
  const receita = JSON.parse(dataContainer.dataset.receita);

  const ctx = document.getElementById('balanceChart').getContext('2d');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: meses,
      datasets: [
        {
          label: 'Entradas',
          data: entradas,
          backgroundColor: 'rgba(75, 192, 192, 0.6)'
        },
        {
          label: 'Saídas',
          data: saidas,
          backgroundColor: 'rgba(255, 99, 132, 0.6)'
        },
        {
          label: 'Receita (Entradas - Saídas)',
          data: receita,
          backgroundColor: 'rgba(54, 162, 235, 0.6)'
        }
      ]
    },
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            callback: value => value.toLocaleString('pt-MZ', {
              style: 'currency',
              currency: 'MZN'
            })
          }
        }
      }
    }
  });
}












// Função para enviar formulário de curso (chamada dentro de inicializarCursos)
function enviarFormulario(event) {
  event.preventDefault();
  const form = event.target;
  const formData = new FormData(form);

  fetch('curso_processa.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.text())
  .then(data => {
    const mensagemDiv = document.getElementById('mensagemCadastro');
    mensagemDiv.innerHTML = data;
    mensagemDiv.style.padding = '10px';
    mensagemDiv.style.borderRadius = '8px';
    mensagemDiv.style.backgroundColor = '#d9fbee';
    mensagemDiv.style.color = '#0b6e4f';
    mensagemDiv.style.textAlign = 'center';
    form.reset();
    setTimeout(() => mensagemDiv.innerHTML = '', 5000);
  })
  .catch(error => {
    console.error('Erro no envio do formulário:', error);
    document.getElementById('mensagemCadastro').innerHTML = "<div style='color:red;'>Erro ao enviar o formulário.</div>";
  });
}

function handleNovaExtensaoSubmit(e) {
  e.preventDefault();

  const formData = new FormData(this);

  fetch('extencao_processa.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.text())
  .then(result => {
    document.getElementById('confirmacao').style.display = 'block';
    this.reset();

    // Recarregar lista de extensões automaticamente
    loadContent('extencao.php');
  })
  .catch(error => {
    console.error('Erro ao cadastrar extensão:', error);
  });
}

function filtrarCursos() {
  const termo = document.getElementById('pesquisa').value.toLowerCase();
  document.querySelectorAll('.card-curso').forEach(card => {
    const nome = card.getAttribute('data-nome');
    card.style.display = nome.includes(termo) ? 'block' : 'none';
  });
}

function inicializarCursos() {
  cursoEmEdicao = null;

  // Para evitar múltiplos listeners, remova o antigo antes de adicionar novo
  const pesquisaInput = document.getElementById('pesquisa');
  if (pesquisaInput) {
    pesquisaInput.removeEventListener('keyup', filtrarCursos);
    pesquisaInput.addEventListener('keyup', filtrarCursos);
  }

  const formCadastro = document.getElementById('formCadastroCurso');
  if (formCadastro) {
    formCadastro.removeEventListener('submit', enviarFormulario);
    formCadastro.addEventListener('submit', enviarFormulario);
  }
}






function inicializarCadastroProfessor() {
  const formCadastroProf = document.getElementById('form-cadastro-professor');
  if (!formCadastroProf) return;

  formCadastroProf.removeEventListener('submit', enviarFormularioProfessor);
  formCadastroProf.addEventListener('submit', enviarFormularioProfessor);
}

function enviarFormularioProfessor(event) {
  event.preventDefault();
  console.log('Submit professor ok!');  // DEBUG

  const form = event.target;
  const formData = new FormData(form);

  fetch('cadastro_prof.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.text())
  .then(data => {
    const mensagemDiv = document.getElementById('mensagemCadastro');
    if (!mensagemDiv) {
      console.warn('Elemento mensagemCadastro não encontrado');
      return;
    }
    mensagemDiv.innerHTML = data;
    mensagemDiv.style.padding = '10px';
    mensagemDiv.style.borderRadius = '8px';
    mensagemDiv.style.backgroundColor = '#d9fbee';
    mensagemDiv.style.color = '#0b6e4f';
    mensagemDiv.style.textAlign = 'center';
    form.reset();
    setTimeout(() => mensagemDiv.innerHTML = '', 5000);
  })
  .catch(error => {
    console.error('Erro no envio do formulário:', error);
    const mensagemDiv = document.getElementById('mensagemCadastro');
    if (mensagemDiv) {
      mensagemDiv.innerHTML = "<div style='color:red;'>Erro ao enviar o formulário.</div>";
    }
  });
}



function inicializarCadastroSecretaria() {
  const formCadastroSec = document.querySelector('#form-secretaria form');
  if (!formCadastroSec) return;

  // Remove listener antigo para evitar múltiplos handlers
  formCadastroSec.removeEventListener('submit', enviarFormularioSecretaria);
  formCadastroSec.addEventListener('submit', enviarFormularioSecretaria);
}

function enviarFormularioSecretaria(event) {
  event.preventDefault();
  console.log('Submit secretaria ok!');  // DEBUG

  const form = event.target;
  const formData = new FormData(form);

  fetch('cadastro_secretaria.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.text())
  .then(data => {
    const mensagemDiv = document.getElementById('mensagemCadastroS');
    if (!mensagemDiv) {
      console.warn('Elemento mensagemCadastro não encontrado');
      return;
    }
    mensagemDiv.innerHTML = data;
    mensagemDiv.style.padding = '10px';
    mensagemDiv.style.borderRadius = '8px';
    mensagemDiv.style.backgroundColor = '#d9fbee';
    mensagemDiv.style.color = '#0b6e4f';
    mensagemDiv.style.textAlign = 'center';
    form.reset();
    setTimeout(() => mensagemDiv.innerHTML = '', 5000);
  })
  .catch(error => {
    console.error('Erro no envio do formulário:', error);
    const mensagemDiv = document.getElementById('mensagemCadastroS');
    if (mensagemDiv) {
      mensagemDiv.innerHTML = "<div style='color:red;'>Erro ao enviar o formulário.</div>";
    }
  });
}


function inicializarFinanceForm() {
  const formFinance = document.getElementById('financeForm');
  if (!formFinance) return;

  formFinance.removeEventListener('submit', enviarFormularioFinanceiro);
  formFinance.addEventListener('submit', enviarFormularioFinanceiro);
}

function enviarFormularioFinanceiro(event) {
  event.preventDefault();
  console.log('Submit financeiro ok!'); // DEBUG

  const form = event.target;
  const formData = new FormData(form);

  fetch('adicionar_despesaadmin.php', {
    method: 'POST',
    body: formData,
    credentials: 'include'
  })
  .then(res => res.json())
  .then(data => {
    if (data.status === 'sucesso') {
      const mensagemDiv = document.getElementById('mensagemFinanceiro');
      if (mensagemDiv) {
        mensagemDiv.innerHTML = "Movimentação adicionada com sucesso!";
        mensagemDiv.style.padding = '10px';
        mensagemDiv.style.borderRadius = '8px';
        mensagemDiv.style.backgroundColor = '#d4edda';
        mensagemDiv.style.color = '#155724';
        mensagemDiv.style.textAlign = 'center';
        setTimeout(() => mensagemDiv.innerHTML = '', 4000);
      }

      form.reset();
      carregarMovimentacoes(); // ✅ Atualiza tabela
      loadPage('financas');    // ✅ Recarrega totais
    } else {
      alert(data.mensagem || 'Erro ao adicionar movimentação.');
    }
  })
  .catch(() => {
    alert('Erro ao processar a requisição');
  });
}



function toggleFormArqo() {
    var form = document.getElementById("formContainerarquivo");
    if (form.style.display === "none" || form.style.display === "") {
      form.style.display = "block";
    } else {
      form.style.display = "none";
    }
  }

  function inicializarUploadArquivo() {
  const form = document.getElementById('uploadForm');
  if (!form) return;

  const progressContainer = document.getElementById('progressContainer');
  const progressBar = document.getElementById('progressBar');
  const confirmacao = document.getElementById('confirmacao');

  form.addEventListener('submit', function (e) {
    e.preventDefault();

    const formData = new FormData(form);

    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'upload.php', true); // Sempre envia para upload.php

    xhr.upload.addEventListener('progress', function (e) {
      if (e.lengthComputable) {
        const percent = (e.loaded / e.total) * 100;
        progressContainer.style.display = 'block';
        progressBar.style.width = percent + '%';
      }
    });

    xhr.onload = function () {
      if (xhr.status === 200 && xhr.responseText.trim() === 'ok') {
        confirmacao.style.display = 'block';
        setTimeout(() => {
          confirmacao.style.display = 'none';
        }, 3000);

        form.reset();
        progressContainer.style.display = 'none';
        progressBar.style.width = '0%';

        recarregarListaArquivos();
      } else {
        alert('Erro ao enviar o arquivo.');
      }
    };

    xhr.onerror = function () {
      alert('Erro na conexão com o servidor.');
    };

    xhr.send(formData);
  });
}

function recarregarListaArquivos() {
  fetch('arquivos.php')
    .then(response => response.text())
    .then(data => {
      const parser = new DOMParser();
      const doc = parser.parseFromString(data, 'text/html');
      const novaGrid = doc.querySelector('.file-grid');
      const atualGrid = document.querySelector('.file-grid');
      if (novaGrid && atualGrid) {
        atualGrid.innerHTML = novaGrid.innerHTML;
      }
    })
    .catch(error => console.error('Erro ao recarregar a lista:', error));
}

document.addEventListener('DOMContentLoaded', () => {
  inicializarUploadArquivo();
});


    function filtrarExtensoes() {
    const pesquisa = document.getElementById('pesquisa').value.toLowerCase();
    const cards = document.querySelectorAll('.file-card');

    cards.forEach(card => {
      const descricao = card.querySelector('.descricao').textContent.toLowerCase();
      if (descricao.includes(pesquisa)) {
        card.style.display = '';
      } else {
        card.style.display = 'none';
      }
    });
  }
// function filtrarExtensoes() {
//   const termo = document.getElementById('pesquisa').value.toLowerCase();
//   const cards = document.querySelectorAll('.file-card');

//   cards.forEach(card => {
//     const descricao = card.querySelector('.descricao').textContent.toLowerCase();
//     if (descricao.includes(termo)) {
//       card.style.display = 'flex';
//     } else {
//       card.style.display = 'none';
//     }
//   });
// }


function mostrarFormularioExtensao() {
  const popup = document.getElementById("detalhes-popup");
  const form = document.getElementById("form-extensao");

  // Animação de saída
  popup.classList.add("fade-out");
  setTimeout(() => {
    popup.style.display = "none";
    popup.classList.remove("fade-out");

    // Animação de entrada
    form.style.display = "block";
    form.classList.add("fade-in");
  }, 500);

  carregarCursosNaoRelacionados();
}

function voltarParaDetalhes() {
  const form = document.getElementById("form-extensao1");
  const popup = document.getElementById("detalhes-popup");

  form.classList.add("fade-out");
  setTimeout(() => {
    form.style.display = "none";
    form.classList.remove("fade-out");

    popup.style.display = "block";
    popup.classList.add("fade-in");
  }, 500);
}


function carregarCursosNaoRelacionados() {
  const container = document.getElementById("lista-cursos1");
  const extensaoId = /* pegue dinamicamente, ou use um valor fixo temporário */ 1;

  fetch(`cursos-disponiveis.php?extensao_id=${extensaoId}`)
    .then(res => res.text())
    .then(html => {
      container.innerHTML = html;
    })
    .catch(err => {
      container.innerHTML = "<p>Erro ao carregar cursos.</p>";
    });
}





// inicio extencao 
function toggleForm1() {
  const form = document.getElementById('form-extensao');
  form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none';
}

function toggleForm02() {
  const form = document.getElementById('form-extensao');
  form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none';
}

// function filtrarExtensoes() {
//   const termo = document.getElementById('pesquisa').value.toLowerCase();
//   document.querySelectorAll('.card-extensao').forEach(card => {
//     const nome = card.getAttribute('data-nome');
//     card.style.display = nome.includes(termo) ? 'block' : 'none';
//   });
// }

// Força esconder o formulário no início (caso inline não funcione)

// fim extencao

// cursos

// 
// mostras as dives pequenas
function toggleDropdown(event) {
    event.preventDefault();
    const dropdown = document.getElementById("profileDropdown");
    dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
  }

  function fecharDropdown() {
    document.getElementById("profileDropdown").style.display = "none";
  }

  // Fecha ao clicar fora
  window.addEventListener("click", function (e) {
    const profile = document.querySelector(".profile");
    const dropdown = document.getElementById("profileDropdown");

    if (!profile.contains(e.target) && !dropdown.contains(e.target)) {
      dropdown.style.display = "none";
    }
  });


  function toggleRelatorioPopup(event) {
  event.preventDefault();
  const popup = document.getElementById("relatorio-popup");
  popup.classList.toggle("active");
}








document.getElementById('btn-add-simple').onclick = () => {
  const form = document.getElementById('add-form-inline');
  form.style.display = form.style.display === 'none' ? 'block' : 'none';
};

// Adiciona lembrete via AJAX simples
document.getElementById('inline-add').onclick = () => {
  const value = document.getElementById('inline-input').value;
  if (value.trim() !== "") {
    fetch('inserir_lembrete.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: 'texto=' + encodeURIComponent(value)
    })
    .then(res => res.text())
    .then(() => {
      document.getElementById('inline-input').value = '';
      carregarLembretes();
    });
  }
};

// Adiciona lembrete com formulário modal
document.getElementById('modal-submit').onclick = () => {
  const value = document.getElementById('modal-input').value;
  if (value.trim() !== "") {
    fetch('inserir_lembrete.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: 'texto=' + encodeURIComponent(value)
    })
    .then(res => res.text())
    .then(() => {
      document.getElementById('modal-input').value = '';
      document.getElementById('modal-form').style.display = 'none';
      carregarLembretes();
    });
  }
};

// Inicializar e ligar formulários
function inicializarLembretes() {
  carregarLembretes();

  // Inline
  const formInline = document.getElementById('formLembreteInline');
  if (formInline) {
    formInline.addEventListener('submit', enviarLembrete);
  }

  // Modal
  const formModal = document.getElementById('formLembreteModal');
  if (formModal) {
    formModal.addEventListener('submit', enviarLembrete);
  }
}

// Chamando quando a página estiver pronta
document.addEventListener("DOMContentLoaded", () => {
  inicializarLembretes();
});


function enviarLembrete(event) {
  event.preventDefault();

  const form = event.target;
  const formData = new FormData(form);

  fetch('adicionar_lembrete.php', {
    method: 'POST',
    body: formData
  })
    .then(res => res.json())
    .then(data => {
      if (data.status === 'sucesso') {
        alert('Lembrete adicionado com sucesso!');
        form.reset();
        document.getElementById('modal-form').style.display = 'none';
        carregarLembretes();
      } else {
        alert(data.mensagem || 'Erro ao adicionar lembrete.');
      }
    })
    .catch(err => {
      console.error('Erro real:', err);
      alert('Erro ao processar requisição.');
    });
}

function carregarLembretes() {
  fetch('carregar_lembretes.php')
    .then(res => res.json())
    .then(data => {
      console.log("Lembretes recebidos:", data); // DEBUG

      const list = document.getElementById('todo-list');
      if (!list) {
        console.warn('Elemento #todo-list não encontrado');
        return;
      }

      list.innerHTML = '';

      // Limita a 5 lembretes
      const ultimos5 = data.slice(0, 5);

      ultimos5.forEach(item => {
        // Criar item de lista
        const li = document.createElement('li');
        li.className = item.silenciado == 1 ? 'completed' : 'not-completed';

        // Conteúdo principal do lembrete
        li.innerHTML = `
          <div class="lembrete-texto">
            <p>${item.texto}</p>
            <i class="fas fa-ellipsis-vertical" onclick="toggleMenu(this, ${item.id})"></i>
          </div>
        `;

        // Criar o menu de opções (fora do .lembrete-texto)
        const menu = document.createElement('div');
        menu.className = 'menu-opcoes';
        menu.style.display = 'none';
        menu.setAttribute('data-id', item.id);
        menu.innerHTML = `
          <button onclick="excluir(${item.id})">🗑 Excluir</button>
          <button onclick="silenciar(${item.id})">🔇 Silenciar</button>
        `;

        // Adicionar lembrete e menu à lista
        list.appendChild(li);
        list.appendChild(menu);
      });
    })
    .catch(err => {
      console.error("Erro ao carregar lembretes:", err);
    });
}

function toggleMenu(icon, id) {
  const menus = document.querySelectorAll('.menu-opcoes');
  menus.forEach(menu => {
    if (menu.getAttribute('data-id') == id) {
      menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
    } else {
      menu.style.display = 'none';
    }
  });
}




function excluir(id) {
  fetch('excluir_lembrete.php?id=' + id)
    .then(() => carregarLembretes());
}

function silenciar(id) {
  fetch('silenciar_lembrete.php?id=' + id)
    .then(() => carregarLembretes());
}

// Botão para abrir o form inline
document.getElementById('btn-add-simple').addEventListener('click', () => {
  const formInline = document.getElementById('add-form-inline');
  formInline.style.display = formInline.style.display === 'none' ? 'block' : 'none';
});

// Inicializa na carga
document.addEventListener('DOMContentLoaded', inicializarLembretes);


function toggleForm() {
  const form = document.getElementById('formCurso');
  form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none';
}

function verDetalhesex(tipo, id) {
  fetch(`ver_detalhes_extensao.php?tipo=${tipo}&id=${id}`)
    .then(response => response.text())
    .then(data => {
      document.getElementById("detalhes-conteudo").innerHTML = data;
      document.getElementById("detalhes-popup").style.display = "block";
    });
}

function fecharDetalhes() {
  document.getElementById("detalhes-popup").style.display = "none";
}














// fim cursos


function atualizarContador(qtd) {
  const contador = document.getElementById("numNotificacoes");
  contador.textContent = qtd;
  contador.style.display = qtd > 0 ? "inline-block" : "none";
}

function toggleNotificacoes() {
  const popup = document.getElementById("notificacoesPopup");
  popup.style.display = "flex";

  fetch("notificacoes.php")
    .then(response => response.json())
    .then(data => {
      const lista = document.getElementById("listaNotificacoes");
      lista.innerHTML = "";

      atualizarContador(data.length);

      if (data.length === 0) {
        lista.innerHTML = "<li>Sem novas notificações.</li>";
      } else {
        data.forEach(n => {
          const item = document.createElement("li");
          item.dataset.id = n.id;
          item.innerHTML = `
            <strong>${n.titulo}</strong><br>${n.mensagem}
            <span class="fechar" title="Eliminar notificação">&times;</span>
          `;
          
          // Clicar na notificação → marcar como lida e decrementar
          item.addEventListener("click", function (e) {
            if (e.target.classList.contains("fechar")) return; // Ignorar se clicou no botão fechar
            marcarComoLida(n.id);
            item.remove();
            atualizarContador(document.querySelectorAll("#listaNotificacoes li").length - 1);
          });

          // Botão de eliminar
          item.querySelector(".fechar").addEventListener("click", function () {
            eliminarNotificacao(n.id, item);
          });

          lista.appendChild(item);
        });
      }
    })
    .catch(error => {
      console.error("Erro ao carregar notificações:", error);
    });
}

function fecharNotificacoes() {
  document.getElementById("notificacoesPopup").style.display = "none";
}

function marcarComoLida(id) {
  fetch("marcar_lida.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: "id=" + id
  });
}

function eliminarNotificacao(id, elemento) {
  fetch("eliminar_notificacao.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: "id=" + id
  }).then(() => {
    elemento.remove();
    atualizarContador(document.querySelectorAll("#listaNotificacoes li").length);
  });
}

document.addEventListener("DOMContentLoaded", () => {
  // Atualiza o número de notificações imediatamente
  atualizarContadorInicial();

  // Atualiza o número de notificações a cada 10 segundos
  setInterval(atualizarContadorInicial, 10000);
});
function atualizarContadorInicial() {
  fetch("notificacoes.php")
    .then(res => res.json())
    .then(data => {
      console.log("Notificações recebidas automaticamente:", data.length);
      atualizarContador(data.length);
    });
} 








function atualizarContadorInicial() {
  fetch("notificacoes.php")
    .then(res => res.json())
    .then(data => atualizarContador(data.length));
}

// fim Notification
// arquivos
const form = document.getElementById('uploadForm');
const formContainer = document.getElementById('formContainerarquivo');
const progressContainer = document.getElementById('progressContainer');
const progressBar = document.getElementById('progressBar');

function toggleFormArq() {
  if (formContainer.style.display === 'none' || formContainer.style.display === '') {
    formContainer.style.display = 'block';
    setTimeout(() => formContainer.style.opacity = '1', 10);
  } else {
    formContainer.style.opacity = '0';
    setTimeout(() => formContainer.style.display = 'none', 300);
  }
}





form.addEventListener('submit', function (e) {
  e.preventDefault();

  const xhr = new XMLHttpRequest();
  const formData = new FormData(form);

  xhr.open('POST', '', true);

  xhr.upload.addEventListener('loadstart', () => {
    progressContainer.style.display = 'block';
    progressBar.style.width = '0';
  });

  xhr.upload.addEventListener('progress', (e) => {
    if (e.lengthComputable) {
      const percent = (e.loaded / e.total) * 100;
      progressBar.style.width = percent + '%';
    }
  });

  xhr.onload = () => {
    if (xhr.status === 200) {
      location.reload();
    } else {
      alert('Erro ao enviar!');
    }
  };

  xhr.send(formData);
});
// fim arquivos
//equipa
function toggleFormS() {
  const form = document.getElementById('form-secretaria');
  form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none';
}

function toggleFormP() {
  const form = document.getElementById('form-professor');
  form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none';
}


function toggleFormP() {
  const form = document.getElementById("form-professor");
  form.style.display = form.style.display === "block" ? "none" : "block";
}

function toggleFormS() {
  const form = document.getElementById("form-secretaria");
  form.style.display = form.style.display === "block" ? "none" : "block";
}

function verDetalhes(tipo, id) {
  fetch(`ver_detalhes.php?tipo=${tipo}&id=${id}`)
  .then(response => response.text())
  .then(data => {
      document.getElementById("detalhes-conteudo").innerHTML = data;
      document.getElementById("detalhes-popup").style.display = "block";
  });
}

function fecharDetalhes() {
  document.getElementById("detalhes-popup").style.display = "none";
}
// fim equipa

// suceesso cadastro

function showSuccessMessage(text = "Cadastro realizado com sucesso!") {
  const box = document.getElementById('successBox');
  const msg = box.querySelector('.success-message');
  msg.innerText = text;
  box.classList.add('show');
  box.classList.remove('hidden');

  setTimeout(() => {
    box.classList.remove('show');
    box.classList.add('hidden');
  }, 10000); // 10 segundos
}



// financas




// relatorio
function carregarRelatorio(tipo) {
    const conteudo = document.getElementById("conteudo-relatorio");
    conteudo.innerHTML = "Carregando relatório...";

    fetch(`?ajax=1&tipo=${tipo}`)
        .then(res => res.text())
        .then(html => {
            conteudo.innerHTML = html;
        })
        .catch(err => {
            console.error(err);
            conteudo.innerHTML = "<p>Erro ao carregar relatório.</p>";
        });
}



// Atualiza hora atual a cada segundo
  function updateTime() {
    const now = new Date();
    const formatted = now.toLocaleTimeString('pt-PT', { hour12: false });
    document.getElementById('currentTime').textContent = `Hora Atual: ${formatted}`;
  }
  setInterval(updateTime, 1000);
  updateTime(); // roda na inicialização

  // Carrossel automático
  const track = document.getElementById('carouselTrack');
  const cards = track.children;
  let index = 0;

  function scrollCarousel() {
    index++;
    if (index > cards.length - 3) { // mostra 3 cards, volta ao início
      index = 0;
    }
    const cardWidth = cards[0].offsetWidth + 15; // largura + gap
    track.style.transform = `translateX(-${index * cardWidth}px)`;
  }

  setInterval(scrollCarousel, 3000); // muda a cada 3 segundos


