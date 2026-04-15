// Função para desenhar o gráfico de barras
function drawBarChart(canvas, data, labelKey = 'mes', valueKey = 'total') {
    const ctx = canvas.getContext('2d');
    const width = canvas.width;
    const height = canvas.height;
    const padding = 40;
    const barWidth = 30;
    const gap = 20;
  
    // Normalizar os dados
    const max = Math.max(...data.map(d => d[valueKey]));
    const scale = (height - padding * 2) / max;
  
    // Desenhar as barras com animação
    data.forEach((item, index) => {
        const barHeight = item[valueKey] * scale;
        const x = padding + index * (barWidth + gap);
        const y = height - padding - barHeight;
  
        ctx.fillStyle = '#3c91e6'; // Cor das barras
        ctx.fillRect(x, y, barWidth, barHeight);
  
        ctx.fillStyle = '#000'; // Cor do texto
        ctx.fillText(item[valueKey], x + 5, y - 5);
        ctx.fillText("M" + item[labelKey], x + 2, height - 10);
    });
  }
  
  // Função para desenhar o gráfico de barras percentuais (Mensalidades)
  function drawBarChartPercentage(canvas, data) {
    const ctx = canvas.getContext('2d');
    const width = canvas.width;
    const height = canvas.height;
    const padding = 40;
    const barWidth = 30;
    const gap = 20;
  
    // Normalizar os dados
    const max = Math.max(...data.map(d => d.pagos));
    const scale = (height - padding * 2) / max;
  
    // Desenhar as barras com animação
    data.forEach((item, index) => {
        const barHeight = item.pagos * scale;
        const x = padding + index * (barWidth + gap);
        const y = height - padding - barHeight;
  
        ctx.fillStyle = '#28a745'; // Cor das barras de pagamentos
        ctx.fillRect(x, y, barWidth, barHeight);
  
        ctx.fillStyle = '#000'; // Cor do texto
        ctx.fillText(item.pagos, x + 5, y - 5);
        ctx.fillText("M" + item.mes, x + 2, height - 10);
    });
  }
  
  // Função para desenhar o gráfico de pizza (Entradas e Saídas)
  function drawPieChart(canvas, entradas, saidas) {
    const ctx = canvas.getContext('2d');
    const centerX = canvas.width / 2;
    const centerY = canvas.height / 2;
    const radius = 100;
    const total = entradas + saidas;
  
    // Calcular os ângulos
    const entradasAngle = (entradas / total) * 2 * Math.PI;
    const saidasAngle = (saidas / total) * 2 * Math.PI;
  
    // Entradas
    ctx.beginPath();
    ctx.fillStyle = '#3c91e6'; // Cor das entradas
    ctx.moveTo(centerX, centerY);
    ctx.arc(centerX, centerY, radius, 0, entradasAngle);
    ctx.fill();
  
    // Saídas
    ctx.beginPath();
    ctx.fillStyle = '#fd7238'; // Cor das saídas
    ctx.moveTo(centerX, centerY);
    ctx.arc(centerX, centerY, radius, entradasAngle, entradasAngle + saidasAngle);
    ctx.fill();
  
    // Legendas
    ctx.fillStyle = '#000';
    ctx.fillText("Entradas", centerX - 50, centerY + radius + 20);
    ctx.fillText("Saídas", centerX + 30, centerY + radius + 20);
  }
  
  // Função para desenhar os gráficos quando a página for carregada
  document.addEventListener("DOMContentLoaded", () => {
    const alunosCanvas = document.getElementById('chartAlunos');
    const mensalidadesCanvas = document.getElementById('chartMensalidades');
    const financeiroCanvas = document.getElementById('chartFinanceiro');
  
    // Dados de exemplo (substitua pelos dados reais do seu PHP)
    const alunosData = [{ mes: 1, total: 20 }, { mes: 2, total: 25 }, { mes: 3, total: 30 }];
    const mensalidadesData = [{ mes: 1, pagos: 15, total: 20 }, { mes: 2, pagos: 18, total: 25 }, { mes: 3, pagos: 22, total: 30 }];
    const financeiroData = { entradas: 15000, saidas: 8000 };
  
    drawBarChart(alunosCanvas, alunosData);  // Gráfico de Alunos por mês
    drawBarChartPercentage(mensalidadesCanvas, mensalidadesData);  // Gráfico de Pagamentos por mês
    drawPieChart(financeiroCanvas, financeiroData.entradas, financeiroData.saidas);  // Gráfico de Entradas/saídas
  });
  