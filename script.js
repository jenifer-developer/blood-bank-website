// DOM activate after loard...

document.addEventListener("DOMContentLoaded", function () {
    
    // 1. Emergency Floating Button Redirection (JavaScript Window Location)
    const emergencyBtn = document.getElementById("emergencyFloatingBtn");
    
    if (emergencyBtn) {
        emergencyBtn.addEventListener("click", function () {
            // it is going request.html page after clicking
            window.location.href = "request.html";
        });
    }

});