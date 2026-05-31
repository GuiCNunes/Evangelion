function attachBuyEvents() {
  const buttons = document.querySelectorAll('#products button')
  for (const button of buttons)
    button.addEventListener('click', function(e) {
      const article = e.currentTarget.parentElement
      article.classList.toggle('sale')

      const id = article.getAttribute('data-id')
      console.log(id)

      const name = article.querySelector('h2').textContent
      const price = article.querySelector('.price').textContent
      const quantity = article.querySelector('.quantity').value

      console.log(name, price, quantity)
    })
}

attachBuyEvents()