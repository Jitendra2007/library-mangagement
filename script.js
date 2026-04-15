function validateBookForm() {
    const titleEl = document.getElementById("title");
    const authorEl = document.getElementById("author");
    const priceEl = document.getElementById("price");

    const title = titleEl ? titleEl.value.trim() : "";
    const author = authorEl ? authorEl.value.trim() : "";
    const price = priceEl ? priceEl.value.trim() : "";

    if (!title || !author || !price) {
        alert("All fields are required.");
        return false;
    }

    if (Number(price) < 0 || Number.isNaN(Number(price))) {
        alert("Price must be a valid non-negative number.");
        return false;
    }

    return true;
}

function confirmDelete() {
    return window.confirm("Delete this book?");
}

