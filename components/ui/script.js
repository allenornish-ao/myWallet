function OpenDialog(id) {
    document.getElementById(id).showModal();
}

function CloseDialog(id) {
    document.getElementById(id).close();
}

function CaseTransfer() {
    const select_element = document.getElementById("action");
    const div = document.getElementById("transfer");
    if (select_element.value == "transfer") {
        div.style.display = "flex";
    }
    else {
        div.style.display = "none";
    }
}