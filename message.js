

// alert for log out 
const logout = document.getElementById("logoutMsg");

function logOutAlert() {
    alert('Are you sure for log out?');
}
logout.addEventListener('click', logOutAlert);

const PayCart = document.getElementById("pay");
function cartPay() {
    alert("Pay successful!");
    window.location.href = "cart.php";
}
PayCart.addEventListener("click", cartPay);