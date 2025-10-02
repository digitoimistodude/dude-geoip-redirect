(function () {
  // Check if toast was already dismissed
  const isDismissed = sessionStorage.getItem('geoip-toast-dismissed');
  const toast = document.getElementById('geoip-toast');

  if (!toast) {
    return;
  }

  // Show toast if not dismissed
  if (!isDismissed) {
    toast.classList.add('show');
  }

  function dismissToast() {
    toast.classList.remove('show');
    sessionStorage.setItem('geoip-toast-dismissed', 'true');
  }

  // Handle dismiss button click
  const dismissButton = toast.querySelector('.geoip-toast-dismiss');
  if (dismissButton) {
    dismissButton.addEventListener('click', () => {
      dismissToast();
    });
  }

  // Handle link click - also dismiss toast
  const link = toast.querySelector('.geoip-toast-link');
  if (link) {
    link.addEventListener('click', () => {
      sessionStorage.setItem('geoip-toast-dismissed', 'true');
    });
  }
}());
