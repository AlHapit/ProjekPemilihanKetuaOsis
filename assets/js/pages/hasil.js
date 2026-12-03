document.addEventListener("DOMContentLoaded", () => {
  const canvas = document.getElementById("voteChart");

  if (!canvas) return;

  new Chart(canvas, {
    type: "doughnut",
    cutout: "70%",

    data: {
      labels: window.chartLabels,

      datasets: [
        {
          data: window.chartVotes,

          backgroundColor: [
            "#f97316",
            "#2563eb",
            "#16a34a",
            "#dc2626",
            "#9333ea",
            "#f59e0b",
          ],

          borderWidth: 2,
          borderColor: "#ffffff",
        },
      ],
    },

    options: {
      responsive: true,

      plugins: {
        legend: {
          position: "bottom",
        },
      },
    },
  });
});
