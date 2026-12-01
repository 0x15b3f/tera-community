/* Share a place: native share sheet where the phone has one, WhatsApp
   otherwise. Loaded on every page, so it also works after Livewire
   navigation (the click is caught at document level). */
(function () {
  function payload(el) {
    return {
      title: el.getAttribute('data-share-title') || document.title,
      text: el.getAttribute('data-share-text') || '',
      url: el.getAttribute('data-share-url') || location.href
    };
  }

  function fallback(data) {
    var message = (data.text ? data.text + '\n' : '') + data.url;
    window.open('https://wa.me/?text=' + encodeURIComponent(message), '_blank', 'noopener');
  }

  document.addEventListener('click', function (event) {
    var button = event.target.closest ? event.target.closest('[data-share]') : null;
    if (!button) return;
    event.preventDefault();

    var data = payload(button);

    if (navigator.share) {
      navigator.share({ title: data.title, text: data.text, url: data.url }).catch(function (error) {
        if (error && error.name === 'AbortError') return;
        fallback(data);
      });
      return;
    }

    fallback(data);
  });
})();
