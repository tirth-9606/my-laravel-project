/* Server-side Logout */
function logoutUser() {
    window.location.href = "../logout.php";
}

/* Backend Database Session Verification & AboutUs Sync */
window.addEventListener("DOMContentLoaded", async function() {
    const guestButtons = document.getElementById("guestButtons");
    const userSessionDisplay = document.getElementById("userSessionDisplay");
    const sessionUserTxt = document.getElementById("sessionUserTxt");
    const myAppLink = document.getElementById("myApplicationLink");
    const aboutUsDropdown = document.getElementById("aboutUsDropdown");
    const aboutUsSingleLink = document.getElementById("aboutUsSingleLink");

    try {
        const response = await fetch("../save_application.php?action=check_auth");
        const result = await response.json();

        if (result.status === "success") {
            if (guestButtons) guestButtons.style.setProperty("display", "none", "important");
            if (userSessionDisplay) userSessionDisplay.style.setProperty("display", "flex", "important");
            if (sessionUserTxt) sessionUserTxt.textContent = "Welcome, " + (result.username || "User");
            if (myAppLink) myAppLink.style.display = "inline-block";

            // Student Mapping for Direct AboutUs Link
            const usernameToStudentId = {
                "abhay_111": "101",
                "tirth_111": "102",
                "tirth_8170": "102",
                "vishvjitsinh_111": "103"
            };

            const studentId = usernameToStudentId[(result.username || "").toLowerCase()];

            if (studentId) {
                if (aboutUsDropdown) aboutUsDropdown.style.display = "none";
                if (aboutUsSingleLink) {
                    aboutUsSingleLink.style.display = "inline-block";
                    aboutUsSingleLink.href = "../practical2.html?id=" + studentId;
                }
            } else {
                if (aboutUsDropdown) aboutUsDropdown.style.display = "inline-block";
                if (aboutUsSingleLink) aboutUsSingleLink.style.display = "none";
            }
        } else {
            if (guestButtons) guestButtons.style.display = "flex";
            if (userSessionDisplay) userSessionDisplay.style.setProperty("display", "none", "important");
            if (myAppLink) myAppLink.style.display = "none";
            if (aboutUsDropdown) aboutUsDropdown.style.display = "inline-block";
            if (aboutUsSingleLink) aboutUsSingleLink.style.display = "none";
        }
    } catch (e) {
        // Network or Server Error Fallback
        console.warn("Session check request failed:", e);
    }

    /* Welcome Popup Logic (Only once per session) */
    const popup = document.getElementById("welcomePopup");
    const hasVisited = sessionStorage.getItem("site_has_visited_before");

    if (!hasVisited && popup) {
        popup.style.display = "block";
        setTimeout(function() {
            popup.classList.add("hide");
            setTimeout(function() {
                popup.style.display = "none";
            }, 600);
        }, 5000);

        sessionStorage.setItem("site_has_visited_before", "true");
    }
});