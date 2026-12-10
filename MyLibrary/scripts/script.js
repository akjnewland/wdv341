// Add new book dialog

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