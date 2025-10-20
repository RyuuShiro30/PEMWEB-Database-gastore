function searchGames() {
  let input = document.getElementById('searchInput').value.toLowerCase();
  let cards = document.getElementsByClassName('card');

  for (let i = 0; i < cards.length; i++) {
    let title = cards[i].querySelector('.card-title').innerText.toLowerCase();
    if (title.includes(input)) {
      cards[i].style.display = 'block';
    } else {
      cards[i].style.display = 'none';
    }
  }
}

function bukaLink(url) {
  window.open(url, '_blank');
}
