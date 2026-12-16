let deleteBtns = document.querySelectorAll(".deleteBtns");

if(deleteBtns){
    deleteBtns.forEach((btn) => {
      btn.addEventListener("click", (e) => {
        let eventID = btn.dataset.id;
        if (confirm("Are you sure you want to delete this event?")) {
          window.location.href = "delete-event.php?id=" + eventID;
        } else {
          e.preventDefault();
        }
    });
  });
}