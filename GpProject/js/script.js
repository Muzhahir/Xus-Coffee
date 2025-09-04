

let userBox = document.querySelector('.header .header-2 .user-box');

document.querySelector('#user-btn').onclick = () =>{
   userBox.classList.toggle('active');
   navbar.classList.remove('active');
}

let navbar = document.querySelector('.header .header-2 .navbar');

document.querySelector('#menu-btn').onclick = () =>{
   navbar.classList.toggle('active');
   userBox.classList.remove('active');
}

window.onscroll = () =>{
   userBox.classList.remove('active');
   navbar.classList.remove('active');

   if(window.scrollY > 60){
      document.querySelector('.header .header-2').classList.add('active');
   }else{
      document.querySelector('.header .header-2').classList.remove('active');
   }
}

const signUpButton=document.getElementById('signUpButton');
const signInButton=document.getElementById('signInButton');
const signInForm=document.getElementById('signIn');
const signUpForm=document.getElementById('signup');

signUpButton.addEventListener('click',function(){
    signInForm.style.display="none";
    signUpForm.style.display="block";
})
signInButton.addEventListener('click', function(){
    signInForm.style.display="block";
    signUpForm.style.display="none";
})

// Get values from HTML elements using dataset
var grandTotal = parseFloat(document.getElementById('grand-total').dataset.grandTotal);
var userPoints = parseInt(document.getElementById('user-points').dataset.userPoints);
var pointsValue = 0.10;  // 1 point = RM0.10

function updateDiscount() {
   var points = document.getElementById('redeem-input').value;
   if (points > userPoints) {
      points = userPoints;  // Limit points to available points
   }
   var discount = points * pointsValue;
   var discountedPrice = grandTotal - discount;

   // Ensure the discounted price doesn't go below zero
   if (discountedPrice < 0) {
      discountedPrice = 0;
   }

   // Display the discounted price
   document.getElementById('discounted-price').textContent = 'RM' + discountedPrice.toFixed(2);

   // Update the hidden input for discounted price
   document.getElementById('discounted-price-hidden').value = discountedPrice.toFixed(2);
}

function redeemPoints() {
   var points = document.getElementById('redeem-input').value;
   if (points > userPoints) {
      points = userPoints;  // Limit points to available points
   }
   var discount = points * pointsValue;
   var discountedPrice = grandTotal - discount;

   // Ensure the discounted price doesn't go below zero
   if (discountedPrice < 0) {
      discountedPrice = 0;
   }

   // Display the message and update hidden fields
   document.getElementById('redeem-message').textContent = 'You have redeemed ' + points + ' points.';
   document.getElementById('redeemed-points').value = points;

   return false; // Prevent the form from submitting
}



