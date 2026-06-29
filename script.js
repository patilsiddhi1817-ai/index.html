/* ==========================
   CART SYSTEM
========================== */


let cart = 0;

const cartNumber = document.querySelector(".cart span");

const cartButtons = document.querySelectorAll(
".product-card button"
);


cartButtons.forEach(button=>{

    button.addEventListener("click",()=>{

        cart++;

        cartNumber.innerHTML = cart;

        alert("Product added to cart 🛒");

    });

});





/* ==========================
   WISHLIST
========================== */


const heart = document.querySelector(".fa-heart");


heart.addEventListener("click",()=>{


    heart.classList.toggle("active");


    if(heart.classList.contains("active")){

        heart.style.color="red";

        alert("Added to Wishlist ❤️");

    }

    else{

        heart.style.color="white";

    }


});






/* ==========================
   SEARCH FEATURE
========================== */


const searchIcon =
document.querySelector(".fa-search");


searchIcon.addEventListener("click",()=>{


    let value =
    prompt("Search your shoe");


    let products =
    document.querySelectorAll(".product-card");


    products.forEach(product=>{


        let name =
        product.querySelector("h3").innerText.toLowerCase();



        if(name.includes(value.toLowerCase())){


            product.style.display="block";


        }

        else{


            product.style.display="none";


        }


    });


});







/* ==========================
   DARK MODE
========================== */


let darkMode=false;


const logo =
document.querySelector(".logo");


logo.addEventListener("click",()=>{


darkMode=!darkMode;



if(darkMode){


document.body.style.background="#111";

document.body.style.color="white";



document.querySelectorAll(
".product-card,.category-card,.review-card,.why-box"
)
.forEach(card=>{

card.style.background="#222";
card.style.color="white";

});


logo.innerHTML="PUMA 🌙";


}


else{


document.body.style.background="white";

document.body.style.color="black";


document.querySelectorAll(
".product-card,.category-card,.review-card,.why-box"
)
.forEach(card=>{

card.style.background="white";
card.style.color="black";

});


logo.innerHTML="PUMA";


}


});







/* ==========================
 BACK TO TOP
========================== */


const topBtn =
document.getElementById("topBtn");


window.addEventListener("scroll",()=>{


if(window.scrollY>300){


topBtn.style.display="block";


}

else{


topBtn.style.display="none";


}


});



topBtn.addEventListener("click",()=>{


window.scrollTo({

top:0,

behavior:"smooth"

});


});







/* ==========================
 SCROLL ANIMATION
========================== */


const elements =
document.querySelectorAll(
".product-card,.category-card,.review-card,.why-box,.stat-box"
);



const observer =
new IntersectionObserver(entries=>{


entries.forEach(entry=>{


if(entry.isIntersecting){


entry.target.style.opacity="1";

entry.target.style.transform="translateY(0)";


}


});


});




elements.forEach(el=>{


el.style.opacity="0";

el.style.transform="translateY(50px)";

el.style.transition=".6s";


observer.observe(el);



});






/* ==========================
 CONTACT FORM
========================== */


const form =
document.querySelector(".contact-form form");


if(form){


form.addEventListener("submit",(e)=>{


e.preventDefault();


alert(
"Thank you! Your message has been sent ✨"
);


form.reset();


});


}






/* ==========================
 MOBILE MENU
========================== */


const nav =
document.querySelector(".nav-links");


const menuBtn =
document.createElement("i");


menuBtn.className =
"fas fa-bars menu-btn";


document.querySelector(".navbar")
.appendChild(menuBtn);



menuBtn.style.color="white";

menuBtn.style.fontSize="25px";

menuBtn.style.cursor="pointer";



menuBtn.onclick=()=>{


nav.classList.toggle("show");


};
// LOAD PRODUCTS FROM DATABASE


fetch("products.php")

.then(response=>response.json())

.then(data=>{


console.log(data);



let container =
document.querySelector(".product-grid");


container.innerHTML="";



data.forEach(product=>{


container.innerHTML += `


<div class="product-card">


<img src="${product.image}">


<h3>${product.name}</h3>


<p>₹${product.price}</p>


<div class="rating">
★★★★★
</div>


<button onclick="addCart(${product.id})">
Add to Cart
</button>


</div>


`;


});


});



function addCart(id){

    let formData = new FormData();

    formData.append("product_id", id);


    fetch("add_to_cart.php", {

        method: "POST",
        body: formData

    })

    .then(res => res.text())

    .then(data => {

        alert(data);

    })

    .catch(error => {

        console.log(error);

    });

}
function checkout(){


fetch("checkout.php")

.then(response=>response.text())

.then(data=>{

alert(data);

});


}