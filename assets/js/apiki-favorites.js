(function () {
  if (typeof ApikiFavoritesData === 'undefined') {
    return;
  }

  var buttons = document.querySelectorAll('.apiki-favorites-toggle');

  if (!buttons.length) {
    return;
  }

  function mountButton(button) {
    var postId = parseInt(button.getAttribute('data-post-id'), 10);
    if (!postId) {
      return;
    }

    var feedback = button.parentNode.querySelector('.apiki-favorites-feedback');
    var isFavorited = postId === Number(ApikiFavoritesData.currentPostId)
      ? Boolean(ApikiFavoritesData.isFavorited)
      : false;
    var isLoading = false;

    function setButtonState() {
      button.textContent = isFavorited
        ? ApikiFavoritesData.labels.unfavorite
        : ApikiFavoritesData.labels.favorite;
      button.setAttribute('aria-pressed', isFavorited ? 'true' : 'false');
      button.classList.toggle('is-favorited', isFavorited);
      button.disabled = isLoading;
    }

    function setFeedback(message) {
      if (!feedback) {
        return;
      }

      feedback.textContent = message || '';
    }

    function requestToggle() {
      if (isLoading) {
        return;
      }

      isLoading = true;
      button.textContent = ApikiFavoritesData.labels.loading;
      button.disabled = true;
      setFeedback('');

      var method = isFavorited ? 'DELETE' : 'POST';
      var endpoint = ApikiFavoritesData.restBase + '/' + postId;

      fetch(endpoint, {
        method: method,
        headers: {
          'X-WP-Nonce': ApikiFavoritesData.nonce
        },
        credentials: 'same-origin'
      })
        .then(function (response) {
          if (!response.ok) {
            throw new Error('Request failed');
          }

          return response.json();
        })
        .then(function (data) {
          isFavorited = Boolean(data.favorited);
        })
        .then(function () {
          isLoading = false;
          setButtonState();
        })
        .catch(function () {
          isLoading = false;
          setFeedback(ApikiFavoritesData.labels.error);
          setButtonState();
        });
    }

    button.addEventListener('click', requestToggle);
    setButtonState();
  }

  buttons.forEach(mountButton);
})();
