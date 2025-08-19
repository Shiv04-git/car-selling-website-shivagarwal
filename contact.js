document.getElementById("contact-form").addEventListener("submit", function(event) {
    event.preventDefault(); // Prevent the form from submitting normally

    // Get form data
    const name = document.getElementById("name").value;
    const email = document.getElementById("email").value;
    const message = document.getElementById("message").value;

    // Simulate sending data (you can replace this with an actual API call)
    setTimeout(() => {
        document.getElementById("response-message").innerHTML = 
            `<p>Thank you, ${name}. Your message has been sent!</p>`;
        document.getElementById("contact-form").reset(); // Reset the form
    }, 1000); // Simulate a delay for the response
});

document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("myButton").addEventListener("click", function () {
        alert("Hello from JavaScript!");
    });
});