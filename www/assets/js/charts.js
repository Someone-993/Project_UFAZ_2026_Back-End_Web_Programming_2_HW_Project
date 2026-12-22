(function () {
  if (!window.Chart || !window.chartData) return;

  const palette = ["#1d4a45", "#8a5a24", "#8d2f24", "#3c5c32", "#6f695f", "#4d6d8a"];

  const makeChart = (id, type, rows, label) => {
    const canvas = document.getElementById(id);
    if (!canvas) return;
    const labels = rows.map((row) => row.label);
    const values = rows.map((row) => row.total);
    new Chart(canvas, {
      type,
      data: {
        labels,
        datasets: [
          {
            label,
            data: values,
            backgroundColor: labels.map((_, index) => palette[index % palette.length]),
            borderColor: "#1d4a45",
            borderWidth: type === "line" ? 2 : 0,
            tension: 0.25,
            fill: false,
          },
        ],
      },
      options: {
        responsive: true,
        plugins: { legend: { display: type !== "bar" && type !== "line" } },
        scales: type === "doughnut" || type === "pie" ? {} : { y: { beginAtZero: true, ticks: { precision: 0 } } },
      },
    });
  };

  makeChart("chart-status", "doughnut", window.chartData.status || [], "Tasks");
  makeChart("chart-priority", "bar", window.chartData.priority || [], "Tasks");
  makeChart("chart-category", "bar", window.chartData.category || [], "Tasks");
  makeChart("chart-month", "line", window.chartData.month || [], "Completed tasks");
})();
