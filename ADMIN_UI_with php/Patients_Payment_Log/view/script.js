function togglePopup() {
    let popup = document.getElementById("popup-box");
    popup.style.display = (popup.style.display === "block") ? "none" : "block";
}

function setCurrentDate() {
    let dateField = document.getElementById("dateField");
    let currentDate = new Date().toLocaleString();
    dateField.value = currentDate;
}
