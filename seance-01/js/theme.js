const html = document.documentElement;
const toggleBtn = document.getElementById('theme-toggle');

function applyTheme(theme) {
  if (theme === 'dark') {
    html.setAttribute('data-bs-theme', 'dark');
    toggleBtn.textContent = 'Mode clair';
    toggleBtn.setAttribute('aria-pressed', 'true');
  } else {
    html.removeAttribute('data-bs-theme');
    toggleBtn.textContent = 'Mode sombre';
    toggleBtn.setAttribute('aria-pressed', 'false');
  }
}

const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
applyTheme(prefersDark ? 'dark' : 'light');

toggleBtn.addEventListener('click', () => {
  const isDark = html.getAttribute('data-bs-theme') === 'dark';
  applyTheme(isDark ? 'light' : 'dark');
});