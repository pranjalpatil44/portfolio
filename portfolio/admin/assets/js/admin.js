// Close modals on overlay click (generic)
document.querySelectorAll('.modal-overlay').forEach(overlay => {
  overlay.addEventListener('click', function(e) {
    if (e.target === this) this.classList.remove('open');
  });
});

// Auto-uppercase abbr field
const abbrInput = document.getElementById('proj-abbr');
if (abbrInput) {
  abbrInput.addEventListener('input', function() {
    this.value = this.value.toUpperCase();
  });
}
