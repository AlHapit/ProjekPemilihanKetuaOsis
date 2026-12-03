const ctx = document.getElementById("votingChart");

if (ctx) {
  new Chart(ctx, {
    type: "doughnut",
    data: {
      labels: ["Sudah Vote", "Belum Vote"],
      datasets: [
        {
          data: [sudahVote, belumVote],
          backgroundColor: ["#f97316", "#e5e7eb"],
          borderWidth: 0,
        },
      ],
    },
    options: {
      cutout: "78%",
      responsive: true,
      maintainAspectRatio: false,

      plugins: {
        legend: {
          display: false,
        },
      },
    },
  });
}
