const bookDialog = document.querySelector('.bookDialog');
const footerP = document.querySelector('footer p');
const titleInput = document.getElementById("bookTitle");
const authorInput = document.getElementById("bookAuthor");
const genreInput = document.getElementById("bookGenre");
const publicationInput = document.getElementById("publication_year");
const notesInput = document.getElementById("bookNotes");
const bookId = document.getElementById("bookId");
const formAction = document.getElementById("formAction");
const bookForm = document.getElementById("bookForm");
const addBookBtn = document.getElementById("addBookBtn");
const saveBtn = document.getElementById("saveNewBookBtn");
const editBtn = document.getElementById("editBookBtn");
const deleteBtn = document.getElementById("deleteBookBtn");
const closeDialogBtn = document.getElementById("closeDialogBtn");

const bookFormFields = [titleInput, authorInput, genreInput, publicationInput, notesInput];

function prefillForm(data){
  titleInput.value = data.title ?? "";
  authorInput.value = data.author ?? "";
  genreInput.value = data.genre ?? "";
  publicationInput.value = data.publication_year ?? "";
  notesInput.value = data.notes ?? "";
  bookId.value = data.id ?? "";
}

function modalMode(mode){
  const lockFields = mode === "view";

  bookFormFields.forEach((field) => {
    field.readOnly = lockFields;
  })

  saveBtn.hidden = lockFields;
  editBtn.hidden = mode !== "view";
  deleteBtn.hidden = mode !== "view";

  formAction.value = mode === "edit" ? "update" : "add";
}

// Event listener for clicked books + ids
const titledSpines = document.querySelectorAll(".titledSpines");

titledSpines.forEach((spine) => {
  spine.addEventListener("click", () => {
  const clickedId = spine.dataset.id;
  const record = booksArray.find(b => String(b.id) === clickedId);
  
  if (!record) return;
  prefillForm(record);
  modalMode("view");
  bookDialog.style.display = "block";
  })
})

// Open btn
if(addBookBtn){
addBookBtn.addEventListener("click", () => {
  bookForm.reset();
  bookId.value = "";

  modalMode("add");
  bookDialog.style.display = "block";
})};

// Edit button
if(editBtn){
  editBtn.addEventListener("click", () => {
    modalMode("edit");
  })
}

// Delete button
if(deleteBtn){
  deleteBtn.addEventListener("click", () => {
    if(!confirm("Delete this book? This action cannot be undone.")) return;
    formAction.value = "delete";
    bookForm.requestSubmit();
  })
}

// Save button
if (bookForm){
  bookForm.addEventListener("submit", (e) => {
  // e.preventDefault();
  // bookDialog.style.display = "none";
})};

// X button
if(closeDialogBtn) {
  closeDialogBtn.addEventListener("click", () => {
  bookDialog.style.display = "none";
  bookForm.reset();
  bookId.value = "";
  modalMode("add");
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

modalMode("add");
updateCurrYear();