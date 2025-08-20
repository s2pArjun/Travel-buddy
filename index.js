
//for the currency conversion from usd to inr
function convertCurrency(originalCostInUSD, costElementId, currencySelect) {
    const currency = currencySelect.value;
    const costElement = document.getElementById(costElementId);
    const conversionRate = 83; // Update this with the real-time exchange rate if needed

    if (currency === 'usd') {
        costElement.textContent = `$${originalCostInUSD.toFixed(2)} / Per Person`;
    } else if (currency === 'inr') {
        let costInINR = originalCostInUSD * conversionRate;
        costElement.textContent = `₹${costInINR.toFixed(2)} / Per Person`;
    }
}

//for sign up and sign in function
let signup = document.querySelector(".signup");
let login = document.querySelector(".login");
let slider = document.querySelector(".slider");
let formSection = document.querySelector(".form-section");

signup.addEventListener("click", () => {
    slider.classList.add("moveslider");
    formSection.classList.add("form-section-move");
});

login.addEventListener("click", () => {
    slider.classList.remove("moveslider");
    formSection.classList.remove("form-section-move");
});


// for the booking button
// This function will handle the booking process
// This function will handle the booking process
// function handleBooking() {
//     // Make an AJAX request to check the session status in PHP
//     fetch('check_session.php')
//         .then(response => response.json())
//         .then(data => {
//             if (data.loggedin) {
//                 document.getElementById("bookingForm").submit();
//                 // window.location.href = 'book.php';
//             } else {
//                 // Show alert to prompt user to log in
//                 alert("Please log in to book a trip.");
//                 window.location.href = 'signup.php'; // Redirect to login page if needed
//             }
//         })
//         .catch(error => {
//             console.error('Error:', error);
//         });
// }






