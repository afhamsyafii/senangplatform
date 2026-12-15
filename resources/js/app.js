import './catalogue';
import './tutorials';
import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();


function scrollToSolutions(){
  const section = document.getElementById("solutions-carousel");

  if(section){
    section.scrollIntoView({
      behavior:"smooth"
    });
  }
}


// SAVE scroll position before leaving page
document.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', function () {
        localStorage.setItem('scrollPosition', window.scrollY);
    });
});

// RESTORE scroll position when page loads
window.addEventListener('load', function () {
    const scrollPosition = localStorage.getItem('scrollPosition');

    if (scrollPosition) {
        window.scrollTo({
            top: parseInt(scrollPosition),
            behavior: 'instant'
        });

        localStorage.removeItem('scrollPosition'); // clean after use
    }
});

// BACK BUTTON FUNCTION
function goBackWithScroll(e) {
    e.preventDefault();

    // go back in history
    window.history.back();
}
