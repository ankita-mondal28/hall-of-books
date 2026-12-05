// Opens and closes the sidebar on small screens.

const body = document.body;

document.querySelector('[data-sidebar-toggle]')?.addEventListener('click', () => {
  body.classList.toggle('sidebar-open');
});

document.querySelector('.sidebar-backdrop')?.addEventListener('click', () => {
  body.classList.remove('sidebar-open');
});

document.addEventListener('keydown', (event) => {
  if (event.key === 'Escape') {
    body.classList.remove('sidebar-open');
  }
});
