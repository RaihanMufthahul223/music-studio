// main.js
document.addEventListener('DOMContentLoaded', () => {
    // Star Rating Logic
    const stars = document.querySelectorAll('.star-rating i');
    const ratingInput = document.getElementById('rating-input');

    if (stars.length > 0) {
        stars.forEach(star => {
            star.addEventListener('click', function() {
                let value = this.getAttribute('data-value');
                ratingInput.value = value;
                
                // Reset all stars
                stars.forEach(s => {
                    s.classList.remove('fa-solid');
                    s.classList.add('fa-regular');
                });
                
                // Fill up to selected
                for(let i=0; i<value; i++) {
                    stars[i].classList.remove('fa-regular');
                    stars[i].classList.add('fa-solid');
                }
            });
            
            star.addEventListener('mouseover', function() {
                let value = this.getAttribute('data-value');
                stars.forEach((s, index) => {
                    if(index < value) {
                        s.style.color = '#f59e0b'; // warning color
                    } else {
                        s.style.color = '#e2e8f0'; // border color
                    }
                });
            });
            
            star.addEventListener('mouseout', function() {
                let currentValue = ratingInput.value;
                stars.forEach((s, index) => {
                    s.style.color = ''; // reset to CSS
                    if(index < currentValue) {
                        s.classList.remove('fa-regular');
                        s.classList.add('fa-solid');
                    } else {
                        s.classList.remove('fa-solid');
                        s.classList.add('fa-regular');
                    }
                });
            });
        });
    }
});
