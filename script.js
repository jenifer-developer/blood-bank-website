// DOM വീണ്ടും ലോഡ് ആയിക്കഴിഞ്ഞാൽ പ്രവർത്തിക്കുന്നു
document.addEventListener("DOMContentLoaded", function () {
    
    // 1. Emergency Floating Button Redirection (JavaScript Window Location)
    const emergencyBtn = document.getElementById("emergencyFloatingBtn");
    
    if (emergencyBtn) {
        emergencyBtn.addEventListener("click", function () {
            // ക്ലിക്ക് ചെയ്യുമ്പോൾ നേരെ request.html പേജിലേക്ക് പോകുന്നു
            window.location.href = "request.html";
        });
    }

});