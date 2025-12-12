(function () {
const slider = document.querySelector('#attorney-testimonials .testimonial-slider');
if ( ! slider ) {
return;
}

const items = Array.from( slider.querySelectorAll('blockquote') );
let current = 0;

function showItem(index) {
items.forEach( ( item, i ) => {
item.classList.toggle( 'active', i === index );
} );
}

setInterval( () => {
current = ( current + 1 ) % items.length;
showItem( current );
}, 5000 );
})();
