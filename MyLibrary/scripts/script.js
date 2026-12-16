const bookDialog = document.querySelector('.addBookDialog');
const footerP = document.querySelector('footer p');

// Open btn
const addBookBtn = document.getElementById("addBookBtn");

if(addBookBtn){
addBookBtn.addEventListener("click", () => {
  bookDialog.style.display = "block";
})};

// Save button
const newBookForm = document.getElementById("newBookForm");

if (newBookForm){
  newBookForm.addEventListener("submit", (e) => {
  // e.preventDefault();
  // bookDialog.style.display = "none";
})};

// X button
const closeDialogBtn = document.getElementById("closeDialogBtn");

if(closeDialogBtn) {
  closeDialogBtn.addEventListener("click", () => {
  bookDialog.style.display = "none";
})};

// Date
function updateCurrYear() {
  if(!footerP) return;

  const footerYear = document.querySelector('footer p');
  const d = new Date();
  const dateStr = footerYear.textContent;
  let currYear = dateStr.replace('YYYY', d.getFullYear())
  footerYear.textContent = currYear;
}

updateCurrYear();