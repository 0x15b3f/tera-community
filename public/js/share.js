/* Share a place: the phone's own share sheet where there is one, WhatsApp
   otherwise. The button is a real link to a WhatsApp share URL, so sharing
   still works if this file never loads, is blocked, or the browser has no
   share sheet; here we only upgrade it. Loaded on every page, and the click
   is caught at document level so it also works after Livewire navigation. */
(function () {
  function data(el) {
    return {
      title: el.getAttribute('data-share-title') || document.title,
      text: el.getAttribute('data-share-text') || '',
      url: el.getAttribute('data-share-url') || location.href
    };
  }

  function waUrl(d) {
    var message = (d.text ? d.text + '\n' : '') + d.url;
    return 'https://wa.me/?text=' + encodeURIComponent(message);
  }

  document.addEventListener('click', function (event) {
    var node = event.target;
    if (node && node.nodeType === 3) node = node.parentElement;
    var button = node && node.closest ? node.closest('[data-share]') : null;
    if (!button) return;

    var d = data(button);
    var native = window.isSecureContext && typeof navigator.share === 'function';

    if (native) {
      event.preventDefault();
      navigator.share({ title: d.title, text: d.text, url: d.url }).catch(function (error) {
        if (error && error.name === 'AbortError') return;
        window.open(button.getAttribute('href') || waUrl(d), '_blank', 'noopener');
      });
      return;
    }

    // No share sheet (old browser, or plain http where Web Share is not
    // available): a link already points at WhatsApp, so let the browser
    // follow it. Only a button needs the fallback fired by hand.
    if (button.tagName !== 'A') {
      event.preventDefault();
      window.open(waUrl(d), '_blank', 'noopener');
    }
  });
})();
