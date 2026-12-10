const bookDialog = document.querySelector('.addBookDialog');

// Open btn
document.getElementById("addBookBtn").addEventListener("click", () => {
  bookDialog.style.display = "block";
});

// Save button
document.getElementById("newBookForm").addEventListener("submit", (e) => {
  e.preventDefault();
  bookDialog.style.display = "none";
});

// X button
document.getElementById("closeDialogBtn").addEventListener("click", () => {
  bookDialog.style.display = "none";
})

// Date
function updateCurrYear() {
  const footerYear = document.querySelector('footer p');
  const d = new Date();
  const dateStr = footerYear.textContent;
  let currYear = dateStr.replace('YYYY', d.getFullYear())
  footerYear.textContent = currYear;
}

updateCurrYear();