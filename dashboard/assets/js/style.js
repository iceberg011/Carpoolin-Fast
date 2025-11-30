function showIframe(frameId) {
    const wrappers = document.querySelectorAll('.iframe-wrapper');
    wrappers.forEach(wrapper => {
      wrapper.classList.add('hidden');
    });
    
    const selectedWrapper = document.querySelector(`#${frameId}-frame`).parentNode;
    selectedWrapper.classList.remove('hidden');
    
    const menuItems = document.querySelectorAll('.nav-list li a');
    menuItems.forEach(item => {
      item.classList.remove('active');
    });
    event.target.classList.add('active');
  }
  
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelector('#dashboard-frame').parentNode.classList.remove('hidden');
  });