// Shared lightweight UI helper for Part 1 copy-to-clipboard buttons
document.addEventListener("click", async (event) => {
  const btn = event.target.closest("[data-copy-target]");
  if (!btn) return;
  const target = document.getElementById(btn.getAttribute("data-copy-target"));
  if (!target) return;

  try {
    await navigator.clipboard.writeText(target.textContent);
    const original = btn.textContent;
    btn.textContent = "Copied!";
    setTimeout(() => {
      btn.textContent = original;
    }, 1500);
  } catch {
    btn.textContent = "Select & Ctrl+C";
  }
});
