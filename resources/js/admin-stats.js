import Chart from "chart.js/auto";

document.addEventListener("DOMContentLoaded", () => {
  const lineEl = document.getElementById("lineChart");
  if (!lineEl) return;

  const labels = window.__stats_labels ?? [];
  const omzet = window.__stats_omzet ?? [];
  const profit = window.__stats_profit ?? [];

  let running = 0;
  const profitCum = profit.map((v) => {
    running += Number(v || 0);
    return running;
});

  new Chart(lineEl, {
    type: "line",
    data: {
      labels,
      datasets: [
        {
          label: "Omzet",
          data: omzet,
          tension: 0.3,
        },
        {
          label: "Profit Akumulatif",
          data: profitCum,
          tension: 0.3,
        },
      ],
    },
  });

  const pieEl = document.getElementById("pieChart");
  if (!pieEl) return;

  const pieLabels = window.__stats_pie_labels ?? [];
  const pieData = window.__stats_pie_data ?? [];

    new Chart(pieEl, {
    type: "pie",
    data: {
        labels: pieLabels,
        datasets: [
        { data: pieData }
        ],
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
        legend: {
            position: "right",
            align: "center",
            labels: {
            boxWidth: 22,
            padding: 14,
            font: {
                size: 23,
                weight: "600",
            },
            },
        },
        },
    },
    });



});
