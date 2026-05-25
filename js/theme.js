const toggle = document.querySelector('#themeToggle')

if (toggle) {
  if (localStorage.getItem('theme') === 'dark') toggle.textContent = 'Dark'

  toggle.addEventListener('click', function() {
    const dark = document.documentElement.getAttribute('theme') !== 'dark'
    document.documentElement.setAttribute('theme', dark ? 'dark' : 'light')
    localStorage.setItem('theme', dark ? 'dark' : 'light')
    toggle.textContent = dark ? 'Dark' : 'Light'
  })
}
