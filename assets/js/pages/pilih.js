document.addEventListener("DOMContentLoaded", () => {
  const radios = document.querySelectorAll('input[name="candidate_id"]');

  const voteBtn = document.getElementById("voteBtn");

  if (!voteBtn) return;

  voteBtn.disabled = true;

  radios.forEach((radio) => {
    radio.addEventListener("change", () => {
      voteBtn.disabled = false;

      voteBtn.innerHTML = `
        <i class="fa-solid fa-lock-open"></i>
        Konfirmasi Pilihan
      `;
    });
  });
});
